<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\common\AdminController;
use App\Http\Services\annotation\ControllerAnnotation;
use App\Http\Services\annotation\NodeAnnotation;
use App\Models\SystemLicenceGame;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

#[ControllerAnnotation(title: '游戏授权管理')]
class LicenceGameController extends AdminController
{
    private $licence_levels = [
        '1' => '黄金',
        '2' => '铂金',
        '3' => '钻石',
        '4' => '星耀',
    ];

    private $licence_categories = [
        '1' => '传奇发布站',
        '2' => '引擎插件',
        '3' => '查询站',
        '4' => '接口系统',
        '5' => 'IDC机房',
        '6' => '赛事合作',
        '7' => '直播合作',
        '8' => '服务平台',
        '9' => '版本库',
    ];

    private $left_code = <<<LEFTCODE
<script>
    document.write('<link href="/static/front/api/apilicenceleft.css" type="text/css" rel="stylesheet" />');
    document.write('<div class="az-contents" style="background:url(/static/front/images/api/licencebackground.gif) no-repeat;"><div class="az-layout"><div class="az-code">%s</div><a class="az-btn" href="/license?authkeys=%s" target="_blank">查询</a></div></div>');
</script>
LEFTCODE;
    private $right_code = <<<RIGHTCODE
<script>
    document.write('<link href="/static/front/api/apilicenceright.css" type="text/css" rel="stylesheet" />');
    document.write('<div class="az-contents" style="background:url(/static/front/images/api/licencebackground.gif) no-repeat;"><div class="az-layout"><div class="az-code">%s</div><a class="az-btn" href="/license?authkeys=%s" target="_blank">查询</a></div></div>');
</script>
RIGHTCODE
;
    public function initialize()
    {
        parent::initialize();
        $this->model = new SystemLicenceGame();
        $this->order = 'id';
        $this->orderDirection = 'desc';
    }

    /** 列表 */
    #[NodeAnnotation(title: '列表', auth: true)]
    public function index(): View|JsonResponse
    {
        if (!request()->ajax()) {
            return $this->fetch(); // 直接渲染 index.blade.php
        }

        [$page, $limit] = [ (int)request('page',1), (int)request('limit',20) ];

        $q = $this->model->where('is_delete', 0);

        // 三个单独搜索：游戏名 / 联系人 / 电话
        $gn = trim((string)request('game_name',''));
        $ct = trim((string)request('contact',''));
        $mb = trim((string)request('mobile',''));
        if ($gn !== '') $q->where('game_name','like',"%{$gn}%");
        if ($ct !== '') $q->where('contact','like',"%{$ct}%");
        if ($mb !== '') $q->where('mobile','like',"%{$mb}%");

        $count = $q->count();
        $list  = $q->orderBy($this->order, $this->orderDirection)
            ->paginate($limit, ['*'], 'page', $page)
            //->items();
            ->toArray();

        // 授权等级
        foreach ($list['data'] as &$v) {
            $v['level_name'] = $this->licence_levels[$v['licence_level']] ?? '';
        }


        return json(['code'=>0,'msg'=>'','count'=>$count,'data'=>$list['data']]);
    }

    /** 添加 */
    #[NodeAnnotation(title: '添加', auth: true)]
    public function add(): View|JsonResponse
    {
        if (request()->ajax()) {
            $post = request()->post();

            $rules = [
                'game_name'        => 'required',
                'licence_website'  => 'required',
                'licence_level'    => 'required',
                'licence_version'  => 'required',
                'licence_startday' => 'required|date',
                'licence_endday'   => 'required|date',
                'sign_date'        => 'required|date',
                // 非必填：contact/qq/mobile/address/status
            ];
            $v = Validator::make($post, $rules, [
                'game_name.required'        => '请填写游戏名称',
                'licence_website.required'  => '请填写授权网站',
                'licence_level.required'    => '请填写授权级别',
                'licence_version.required'  => '请填写授权版本',
                'licence_startday.required' => '请选择授权开始日期',
                'licence_endday.required'   => '请选择授权结束日期',
                'sign_date.required'        => '请选择签发日期',
            ]);
            if ($v->fails()) return $this->error($v->errors()->first());

            $extra = [
                'status'      => isset($post['status']) ? (int)$post['status'] : 1,
                'is_delete'   => 0,
                'create_time' => now()->format('Y-m-d H:i:s'),
                'licence_number' => $this->getLicenceCode(),
                // 不要自己给 update_time 赋 int，交给 DB 的 ON UPDATE CURRENT_TIMESTAMP
            ];

            try {
                $save = insertFields($this->model, $extra); // 使用内置助手保存请求字段
            } catch (\Exception $e) {
                return $this->error('保存失败：'.$e->getMessage());
            }

            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }
        $this->assign(['licence_levels' => $this->licence_levels, 'licence_categories' => $this->licence_categories]);
        return $this->fetch();
    }

    /** 编辑 */
    #[NodeAnnotation(title: '编辑', auth: true)]
    public function edit(): View|JsonResponse
    {
        $id  = (int)request('id', 0);
        $row = $this->model->find($id);
        if (!$row || $row->is_delete) return $this->error('数据不存在');
        //var_dump($row);exit;

        if (request()->ajax()) {
            $post = request()->post();
            $rules = [
                'game_name'        => 'required',
                'licence_website'  => 'required',
                'licence_level'    => 'required',
                'licence_version'  => 'required',
                'licence_startday' => 'required|date',
                'licence_endday'   => 'required|date',
                'licence_number'   => 'required',
                'sign_date'        => 'required|date',
            ];
            $v = Validator::make($post, $rules);
            if ($v->fails()) return $this->error($v->errors()->first());

            try {
                $save = updateFields($this->model, $row);
            } catch (\Exception $e) {
                return $this->error('保存失败：'.$e->getMessage());
            }
            return $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $this->assign(['row' => $row, 'licence_levels' => $this->licence_levels, 'licence_categories' => $this->licence_categories]);
        return $this->fetch();
    }

    /** 快捷修改：仅允许 status */
    #[NodeAnnotation(title: '属性修改', auth: true)]
    public function modify(): JsonResponse
    {
        $field = request('field');
        if (!in_array($field, ['status'], true)) {
            return $this->error('不允许修改该字段');
        }
        return parent::modify();
    }

    /** 删除 => 逻辑删除 */
    #[NodeAnnotation(title: '删除', auth: true)]
    public function delete(): JsonResponse
    {
        if (!request()->ajax()) return $this->error();
        $id  = request('id');
        $ids = is_array($id) ? $id : [$id];

        try {
            $save = $this->model->whereIn('id', $ids)->update([
                'is_delete'   => 1,
                'update_time' => now(),
            ]);
        } catch (\Exception $e) {
            return $this->error('删除失败：'.$e->getMessage());
        }
        return $save ? $this->success('删除成功') : $this->error('删除失败');
    }

    #[NodeAnnotation(title: '查看授权代码', auth: true)]
    public function showcode(): View|JsonResponse
    {
        $id  = (int)request('id', 0);
        $row = $this->model->find($id);
        if (!$row || $row->is_delete) return $this->error('数据不存在');

        $leftcode = sprintf($this->left_code, $row->licence_number, $row->licence_number);
        $rightcode = sprintf($this->right_code, $row->licence_number, $row->licence_number);

        $this->assign(
            [
                'row' => $row,
                'licence_levels' => $this->licence_levels,
                'licence_categories' => $this->licence_categories,
                'leftcode'  => $leftcode,
                'rightcode' => $rightcode,
            ]
        );
        return $this->fetch();
    }

    private function getLicenceCode()
    {
        // 编码可以改成  cqzd+年月日+6位随机的数字
        $leftcode = 'CQZD' . date('Ymd') . rand(100000, 999999);
        // 查询是否已存在
        $rightcode = SystemLicenceGame::where('licence_number', '=', (string)$leftcode)->count();
        while ($rightcode > 0) {
            $rightcode = SystemLicenceGame::where('licence_number', '=', (string)$leftcode)->count();
            if ($rightcode > 0) {
                $leftcode = 'CQZD' . date('Ymd') . rand(100000, 999999);
            }
        }
        return $leftcode;
    }
}
