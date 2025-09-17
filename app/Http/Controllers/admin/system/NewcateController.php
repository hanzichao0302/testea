<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\common\AdminController;
use App\Http\Services\annotation\ControllerAnnotation;
use App\Http\Services\annotation\NodeAnnotation;
use App\Models\SystemNewcate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

#[ControllerAnnotation(title: '新闻分类')]
class NewcateController extends AdminController
{
    public function initialize()
    {
        parent::initialize();
        $this->model = new SystemNewcate();
        // 默认排序：越大越靠前（你表里 position 即排序）
        $this->order = 'position';
        $this->orderDirection = 'desc';
    }

    // 列表（覆盖：自动过滤 is_del=0，并附带父类名）
    #[NodeAnnotation(title: '列表', auth: true)]
    public function index(): View|JsonResponse
    {
        if (!request()->ajax()) {
            $starttime = microtime( true);
            // 下拉：父级分类（用于页面上的“筛选/新增时选择上级”）
            $all = $this->model->notDeleted()->orderBy('position','desc')->orderBy('id','asc')
                ->get(['id','pid','name'])->toArray();
            $this->assign(['pidOptions' => $this->flatWithPrefix($all)]);
            $endtime = microtime( true);
            #var_dump($endtime - $starttime);
            return $this->fetch();
        }

        [$page,$limit,$where] = $this->buildTableParams();
        $where[] = ['is_del','=',0];

        $q = $this->model->where($where);

        $count = $q->count();
        $list  = $q->orderBy($this->order,$this->orderDirection)
            ->orderBy('id','desc')
            ->paginate($limit, ['*'], 'page', $page)
            ->items();

        // 附带父类名
        if (!empty($list)) {
            $ids = array_unique(array_column($list,'pid'));
            $parents = $this->model->whereIn('id',$ids)->pluck('name','id')->toArray();
            foreach ($list as &$it) {
                $it['parent_name'] = $it['pid'] ? ($parents[$it['pid']] ?? '') : '顶级';
            }
        }

        return json(['code'=>0,'msg'=>'','count'=>$count,'data'=>$list]);
    }

    #[NodeAnnotation(title: '添加', auth: true)]
    public function add(): View|JsonResponse
    {
        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'name'     => 'required',
                'pid'      => 'required|integer|min:0',
                'position' => 'nullable|integer',
                'status'   => 'required|in:0,1',
            ];
            $v = Validator::make($post, $rules, [
                'name.required' => '分类名称不能为空',
            ]);
            if ($v->fails()) return $this->error($v->errors()->first());

            // 默认值：未删除 + 创建时间（如需）
            $params = [
                'is_del'      => 0,
                'create_time' => now()->format('Y-m-d H:i:s'),
                'icon'        => ''
            ];

            try {
                $save = insertFields($this->model, $params);
            } catch (\Exception $e) {
                return $this->error('保存失败: '.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $all = $this->model->notDeleted()->orderBy('position','desc')->orderBy('id')->get(['id','pid','name'])->toArray();
        $pidMenuList = array_map(function($r){
            return ['id'=>$r['id'], 'title'=>$r['name']];
        }, $all);
        // add():
        $this->assign([
            'id' => request('id', 0),      // 可选：从某分类下新增时的预选
            'pidMenuList' => $pidMenuList,
        ]);
        return $this->fetch();
    }

    #[NodeAnnotation(title: '编辑', auth: true)]
    public function edit(): View|JsonResponse
    {
        $id = (int)request('id', 0);
        $row = $this->model->find($id);
        if (!$row || $row->is_del) return $this->error('数据不存在');

        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'name'     => 'required',
                'pid'      => 'required|integer|min:0',
                'position' => 'nullable|integer',
                'status'   => 'required|in:0,1',
            ];
            $v = Validator::make($post, $rules);
            if ($v->fails()) return $this->error($v->errors()->first());

            // 父级不能是自身或其子孙
            if (isset($post['pid']) && $this->isDescendant((int)$post['pid'], $id)) {
                return $this->error('父级不能为自身或其子孙');
            }
            $default =['icon' => ''];
            try {
                $save = updateFields($this->model, $row, $default);
            } catch (\Exception $e) {
                return $this->error('保存失败: '.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $all = $this->model->notDeleted()->orderBy('position','desc')->orderBy('id')->get(['id','pid','name'])->toArray();

        /** 转换成 menu 风格的下拉数据：id + title */
        $pidMenuList = array_map(function($r){
            return ['id'=>$r['id'], 'title'=>$r['name']];
        }, $all);

        $this->assign([
            'row' => $row,
            'pidMenuList' => $pidMenuList,
        ]);
        return $this->fetch();
    }

    // 白名单：仅允许快速改 status / position
    #[NodeAnnotation(title: '属性修改', auth: true)]
    public function modify(): JsonResponse
    {
        $field = request('field');
        if (!in_array($field, ['status','position'], true)) {
            return $this->error('不允许修改该字段');
        }
        return parent::modify();
    }

    // 逻辑删除：置 is_del=1；有子分类时禁止删除
    #[NodeAnnotation(title: '删除', auth: true)]
    public function delete(): JsonResponse
    {
        if (!request()->ajax()) return $this->error();

        $id  = request('id');
        $ids = is_array($id) ? $id : [$id];

        // 子分类保护
        $hasChildren = $this->model->notDeleted()->whereIn('pid', $ids)->count() > 0;
        if ($hasChildren) return $this->error('请先删除子分类');

        try {
            $save = $this->model->whereIn('id',$ids)->update([
                'is_del'      => 1,
                'update_time' => now(),
            ]);
        } catch (\Exception $e) {
            return $this->error('删除失败: '.$e->getMessage());
        }
        return $save ? $this->success('删除成功') : $this->error('删除失败');
    }

    // ----------------- 辅助：树与下拉 -----------------
    private function buildTree(array $rows, int $rootPid=0): array
    {
        $map=[]; $tree=[];
        foreach ($rows as $r) { $r['children']=[]; $map[$r['id']]=$r; }
        foreach ($map as $id=>&$node) {
            $pid=(int)$node['pid'];
            if ($pid===$rootPid) { $tree[]=&$node; }
            elseif (isset($map[$pid])) { $map[$pid]['children'][]=&$node; }
        }
        return $tree;
    }

    private function isDescendant(int $pid, int $id): bool
    {
        if ($pid===0) return false;
        if ($pid===$id) return true;
        $p = $this->model->find($pid);
        return $p ? $this->isDescendant((int)$p->pid, $id) : false;
    }

    private function flatWithPrefix(array $rows, int $rootPid=0, int $level=0, ?int $excludeId=null): array
    {
        $tree = $this->buildTree($rows, $rootPid);
        $out=[]; $this->walk($tree,$out,$level,$excludeId);
        return $out;
    }
    private function walk(array $nodes, array &$out, int $level, ?int $excludeId)
    {
        foreach ($nodes as $n) {
            if ($excludeId && $n['id']===$excludeId) continue;
            $prefix = $level? str_repeat('│  ',$level-1).'└─ ' : '';
            $out[] = ['id'=>$n['id'],'name'=>$prefix.$n['name']];
            if (!empty($n['children'])) $this->walk($n['children'],$out,$level+1,$excludeId);
        }
    }
}
