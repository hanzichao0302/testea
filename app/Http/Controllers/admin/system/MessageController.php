<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\common\AdminController;
use App\Http\Services\annotation\ControllerAnnotation;
use App\Http\Services\annotation\NodeAnnotation;
use App\Models\SystemMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

#[ControllerAnnotation(title: '留言记录')]
class MessageController extends AdminController
{
    public function initialize()
    {
        parent::initialize();
        $this->model = new SystemMessage();
        $this->order = 'id';
        $this->orderDirection = 'desc';
    }

    #[NodeAnnotation(title: '列表', auth: true)]
    public function index(): View|JsonResponse
    {
        if (!request()->ajax()) {
            return $this->fetch(); // resources/views/admin/system/message/index.blade.php
        }

        [$page, $limit, $where] = $this->buildTableParams();

        $q = $this->model->where($where);

        $count = $q->count();
        $items = $q->orderBy($this->order, $this->orderDirection)
            ->paginate($limit, ['*'], 'page', $page)
            ->items();

        // 补充简短内容
        $data = [];
        foreach ($items as $it) {
            $row = is_array($it) ? $it : $it->toArray();
            $row['content_short'] = mb_strimwidth((string)$row['content'], 0, 80, '…', 'UTF-8');
            $data[] = $row;
        }

        return json(['code'=>0,'msg'=>'','count'=>$count,'data'=>$data]);
    }

    #[NodeAnnotation(title: '详情', auth: true)]
    public function detail(): View|JsonResponse
    {
        $id = (int)request('id');
        $row = $this->model->find($id);
        if (!$row) return $this->error('数据不存在');

        $this->assign(['row' => $row]);
        return $this->fetch(); // resources/views/admin/system/message/detail.blade.php
    }

    // 只允许改处理状态
    #[NodeAnnotation(title: '处理状态修改', auth: true)]
    public function modify(): JsonResponse
    {
        if (request('field') !== 'is_processed') {
            return $this->error('仅允许修改处理状态');
        }
        return parent::modify(); // 复用 Curd::modify()，接收 id/field/value
    }
}
