<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\common\AdminController;
use App\Http\Services\annotation\ControllerAnnotation;
use App\Http\Services\annotation\NodeAnnotation;
use App\Models\SystemBanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

#[ControllerAnnotation(title: 'Banner管理')]
class BannerController extends AdminController
{
    public function initialize()
    {
        parent::initialize();
        $this->model = new SystemBanner();
        $this->order = 'id';
        $this->orderDirection = 'desc';
    }

    private array $posMap = [
        1 => '首页',
        2 => '授权合作',
        3 => '开区合作',
        4 => '新闻资讯',
        5 => '维权公告',
        6 => '投诉举报',
        7 => '联系我们',
    ];

    #[NodeAnnotation(title: '列表', auth: true)]
    public function index(): View|JsonResponse
    {
        if (!request()->ajax()) {
            // 下拉选项
            $posList = [];
            foreach ($this->posMap as $k=>$v) $posList[] = ['id'=>$k, 'title'=>$v];
            $this->assign(['posList' => $posList, 'posMap' => $this->posMap]);
            return $this->fetch(); // resources/views/admin/system/banner/index.blade.php
        }

        // 仅 position 过滤 + is_delete=0
        [$page, $limit, $where] = $this->buildTableParams();

        $q = $this->model->where($where);

        // 默认只看未删除
        if (request('is_delete', null) === null) {
            $q->where('is_delete', 0);
        }

        // 位置过滤（即使没放到 filter，也兜底处理一下）
        if ($pos = (int)request('position', 0)) {
            $q->where('position', $pos);
        }

        $count = $q->count();
        $items = $q->orderBy($this->order, $this->orderDirection)
            ->paginate($limit, ['*'], 'page', $page)
            ->items();

        // 补充位置文本
        foreach ($items as &$it) {
            $arr = is_array($it) ? $it : $it->toArray();
            $arr['position_text'] = $this->posMap[$arr['position']] ?? (string)$arr['position'];
            $it = $arr;
        }

        return json(['code'=>0,'msg'=>'','count'=>$count,'data'=>$items]);
    }

    #[NodeAnnotation(title: '添加', auth: true)]
    public function add(): View|JsonResponse
    {
        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'position' => 'required|integer|min:1',
                'banner'   => 'required',
            ];
            $v = Validator::make($post, $rules, [
                'position.required' => '请选择位置',
                'banner.required'   => '请上传图片',
            ]);
            if ($v->fails()) return $this->error($v->errors()->first());

            $defaults = [
                'title' => $post['title'] ?? '',
                'subtitle' => $post['subtitle'] ?? '',
                'link' => $post['link'] ?? '',
            ];

            request()->merge($defaults + $post);

            $params = [ 'create_time' => now()->format('Y-m-d H:i:s') ];

            try {
                $save = insertFields($this->model, $params);
            } catch (\Throwable $e) {
                return $this->error('保存失败：'.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $posList = [];
        foreach ($this->posMap as $k=>$v) $posList[] = ['id'=>$k, 'title'=>$v];
        $this->assign(['posList' => $posList]);
        return $this->fetch(); // resources/views/admin/system/banner/add.blade.php
    }

    #[NodeAnnotation(title: '编辑', auth: true)]
    public function edit(): View|JsonResponse
    {
        $id = (int)request('id');
        $row = $this->model->find($id);
        if (!$row) return $this->error('数据不存在');

        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'position' => 'required|integer|min:1',
                'banner'   => 'required',
            ];
            $v = Validator::make($post, $rules);
            if ($v->fails()) return $this->error($v->errors()->first());

            $defaults = [
                'title'    => $post['title']    ?? '',
                'subtitle' => $post['subtitle'] ?? '',
                'link'     => $post['link']     ?? '',
                #'update_time' => date('Y-m-d H:i:s')
            ];
            request()->merge($defaults + $post);

            try {
                $save = updateFields($this->model, $row);
            } catch (\Throwable $e) {
                return $this->error('保存失败：'.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $posList = [];
        foreach ($this->posMap as $k=>$v) $posList[] = ['id'=>$k, 'title'=>$v];
        $this->assign(['row'=>$row, 'posList'=>$posList]);
        return $this->fetch(); // resources/views/admin/system/banner/edit.blade.php
    }
}
