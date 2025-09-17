<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\common\AdminController;
use App\Http\Services\annotation\ControllerAnnotation;
use App\Http\Services\annotation\NodeAnnotation;
use App\Models\SystemNews;
use App\Models\SystemNewcate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

#[ControllerAnnotation(title: '新闻管理')]
class NewsController extends AdminController
{
    public function initialize()
    {
        parent::initialize();
        $this->model = new SystemNews();
        // 列表默认排序：置顶优先 -> 发布时间 -> id
        $this->order = 'top_weight';
        $this->orderDirection = 'desc';
    }

    /** 列表：返回分页；同时附带分类名 */
    #[NodeAnnotation(title: '列表', auth: true)]
    public function index(): View|JsonResponse
    {
        if (!request()->ajax()) {
            // 分类下拉
            $cats = SystemNewcate::where('is_del', 0)
                ->orderBy('position', 'desc')->orderBy('id')
                ->get(['id','name'])->toArray();
            $cateList = array_map(fn($r) => ['id' => $r['id'], 'title' => $r['name']], $cats);
            $this->assign(['cateList' => $cateList]);
            return $this->fetch();
        }

        // 关键：把非真实字段排除（否则会被当成列去 where）
        [$page, $limit, $where] = $this->buildTableParams(['keyword', 'publish_range']);

        $q = $this->model->where($where);

        // 关键词：标题/副标题/作者
        $kw = trim((string)request('keyword',''));
        if ($kw !== '') {
            $q->where(function($qq) use ($kw) {
                $qq->where('title','like',"%{$kw}%")
                    ->orWhere('subtitle','like',"%{$kw}%")
                    ->orWhere('author','like',"%{$kw}%");
            });
        }

        // 分类
        $cid = (int)request('category_id', 0);
        if ($cid) $q->where('category_id', $cid);

        // 状态（未传时，默认排除已删除）
        $st = request('status', '');
        if ($st !== '' && $st !== null) {
            $q->where('status', (int)$st);
        } else {
            $q->where('status', '<>', -1);
        }

        // 发布时间范围
        if ($range = trim((string)request('publish_range',''))) {
            if (str_contains($range,' - ')) {
                [$b, $e] = explode(' - ', $range, 2);
                $q->where('publish_time','>=',$b)->where('publish_time','<=',$e);
            }
        }

        $count = $q->count();

        // 排序：置顶优先 -> 发布时间 -> id
        $paginator = $q->orderBy('top_weight','desc')
            ->orderBy('publish_time','desc')
            ->orderBy('id','desc')
            ->paginate($limit, ['*'], 'page', $page);

        $items = $paginator->items(); // 模型对象数组

        // 取分类名映射
        $ids = array_values(array_unique(array_map(
            fn($it) => (int)($it['category_id'] ?? $it->category_id),
            $items
        )));
        $catMap = $ids ? SystemNewcate::whereIn('id', $ids)->pluck('name','id')->toArray() : [];

        // 转“纯数组”并附加 category_name（返回给前端更稳妥）
        $data = [];
        foreach ($items as $it) {
            $row = is_array($it) ? $it : $it->toArray();
            $row['category_name'] = $catMap[$row['category_id']] ?? '';
            $data[] = $row;
        }

        return json(['code'=>0,'msg'=>'','count'=>$count,'data'=>$data]);
    }

    /** 新增 */
    #[NodeAnnotation(title: '添加', auth: true)]
    public function add(): View|JsonResponse
    {
        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'title'       => 'required',
                'category_id' => 'required|integer|min:1',
                'status'      => 'required|in:1,0',
            ];
            $v = Validator::make($post, $rules, [
                'title.required' => '标题不能为空',
                'category_id.required' => '请选择分类',
            ]);
            if ($v->fails()) return $this->error($v->errors()->first());

            $params = [
                'create_time' => now()->format('Y-m-d H:i:s'),
            ];

            /**
            if (empty($post['publish_time'])) {
                $post['publish_time'] = date('Y-m-d H:i:s');
                request()->merge(['publish_time' => $post['publish_time']]);
            }
            if (empty($post['subtitle'])) {
                request()->merge(['publish_time' => $post['publish_time']]);
            }
             */

            $defaults = [
                'subtitle' => $post['subtitle'] ?? '',
                'author' => $post['author'] ?? '',
                'source' => $post['source'] ?? '',
                'publish_time' => $post['publish_time'] ?? date('Y-m-d H:i:s'),
                'top_weight' => $post['top_weight'] ?? 0,
            ];
            request()->merge($defaults);

            try {
                $save = insertFields($this->model, $params);
            } catch (\Exception $e) {
                return $this->error('保存失败: '.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $cats = SystemNewcate::where('is_del',0)->orderBy('position','desc')->orderBy('id')->get(['id','name'])->toArray();
        $cateList = array_map(fn($r)=>['id'=>$r['id'],'title'=>$r['name']], $cats);
        $this->assign(['cateList'=>$cateList]);
        return $this->fetch();

    }

    /** 编辑 */
    #[NodeAnnotation(title: '编辑', auth: true)]
    public function edit(): View|JsonResponse
    {
        $id = (int)request('id');
        $row = $this->model->find($id);
        if (!$row) return $this->error('数据不存在');

        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'title'       => 'required',
                'category_id' => 'required|integer|min:1',
                'status'      => 'required|in:1,0,-1',
            ];
            $v = Validator::make($post, $rules);
            if ($v->fails()) return $this->error($v->errors()->first());

            $defaults = [
                'subtitle' => $post['subtitle'] ?? '',
                'author' => $post['author'] ?? '',
                'source' => $post['source'] ?? '',
                'publish_time' => $post['publish_time'] ?? date('Y-m-d H:i:s'),
                'top_weight' => $post['top_weight'] ?? 0,
            ];
            request()->merge($defaults);

            try {
                $save = updateFields($this->model, $row);
            } catch (\Exception $e) {
                return $this->error('保存失败: '.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $cats = SystemNewcate::where('is_del',0)->orderBy('position','desc')->orderBy('id')->get(['id','name'])->toArray();
        $cateList = array_map(fn($r)=>['id'=>$r['id'],'title'=>$r['name']], $cats);
        $this->assign(['row'=>$row,'cateList'=>$cateList]);
        return $this->fetch();
    }

    /** 快改白名单：status / top_weight / view_count */
    #[NodeAnnotation(title: '属性修改', auth: true)]
    public function modify(): JsonResponse
    {
        $field = request('field');
        if (!in_array($field, ['status','top_weight','view_count'], true)) {
            return $this->error('不允许修改该字段');
        }
        return parent::modify();
    }

    /** 删除：逻辑删除 => status = -1 */
    #[NodeAnnotation(title: '删除', auth: true)]
    public function delete(): JsonResponse
    {
        if (!request()->ajax()) return $this->error();
        $id  = request('id');
        $ids = is_array($id) ? $id : [$id];

        try {
            $save = $this->model->whereIn('id', $ids)->update([
                'status'      => -1,
                'update_time' => now(),
            ]);
        } catch (\Exception $e) {
            return $this->error('删除失败: '.$e->getMessage());
        }
        return $save ? $this->success('删除成功') : $this->error('删除失败');
    }
}
