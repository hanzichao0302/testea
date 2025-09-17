<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\common\Controller;
use Smarty;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Http\Services\UploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\SystemReport;
use App\Models\SystemBanner;


class ReportController extends FrontController {
    private $i1 = "https://i1.douguo.com";
    // 举报类型映射
    private $reporttype = [
        1 => '无授权运行',
        2 => '涉嫌欺诈',
        3 => '涉毒违法',
        4 => '其他违规',
    ];
    private $banner_pos = 6;
    public function index() {

        $token = csrf_token();
        $bannerModel = new SystemBanner();

        $banner = $bannerModel->where('is_delete', 0)->where('position', $this->banner_pos)->orderByDesc('id')->first();
        $result = $banner ? $banner->toArray() : [];

        $smarty = new Smarty();
        $smarty->assign('i1',$this->i1);
        $smarty->assign('reporttype',$this->reporttype);
        $smarty->assign('csrf_token', $token);
        $smarty->assign('bannerres', $result);
        $smarty->display('../resources/views/front/report.html');
    }

    public function upload() {
        if (request()->method() != 'POST') return $this->error();
        $type         = request()->input('type', '');
        $data         = [
            'upload_type' => request()->post('upload_type', ''),
            'file'        => request()->file($type == 'editor' ? 'upload' : 'file'),
        ];
        $uploadConfig = sysconfig('upload');
        empty($data['upload_type']) && $data['upload_type'] = $uploadConfig['upload_type'];
        $rules     = [
            'upload_type' => ['required', Rule::in(explode(',', $uploadConfig['upload_allow_type']))],
            'file'        => 'required',
        ];
        $validator = Validator::make($data, $rules, [
            'upload_type' => '指定上传类型有误',
            'file'        => '文件不能为空',
        ]);
        if ($validator->fails()) {
            return $this->error($validator->errors()->first());
        }
        $file = $type == 'editor' ? request()->upload : request()->file;
        if (!in_array($file->extension(), explode(',', $uploadConfig['upload_allow_ext']))) {
            return $this->error('上传文件类型不在允许范围');
        }
        $uploadConfig['upload_allow_size'] = 10485760;

        if ($file->getSize() > $uploadConfig['upload_allow_size']) {
            return $this->error('文件大小超过预设值');
        }
        // todo 临时调整文件大小
        $upload_type = $uploadConfig['upload_type'];
        try {
            $upload = UploadService::instance()->setConfig($uploadConfig)->$upload_type($file, $type);
        }catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
        $code = $upload['code'] ?? 0;
        if ($code == 0) {
            return $this->error($upload['data'] ?? '');
        }else {
            return $type == 'editor' ? json(
                [
                    'error'    => ['message' => '上传成功', 'number' => 201,],
                    'fileName' => '',
                    'uploaded' => 1,
                    'url'      => $upload['data']['url'] ?? '',
                ]
            ) : $this->success('上传成功', $upload['data'] ?? '');
        }
    }

    public function addreport(Request $request): JsonResponse
    {
        if (!$request->isMethod('post')) {
            return response()->json(['code' => -1, 'msg' => '非法请求'], 405);
        }

        // 基础校验
        $v = Validator::make($request->all(), [
            'nickname'     => 'required|string|max:200',
            'contact'      => 'required|string|max:200',
            'game_name'    => 'required|string|max:200',
            'platform'     => 'required|string|max:500',
            'report_type'  => 'required|integer|in:1,2,3,4',
            'description'  => 'required|string|max:2000',
            // 证据为数组，每个元素是 URL（或路径）字符串
            'upload_evidence'   => 'array',
            'upload_evidence.*' => 'string|max:3000',
        ], [
            'nickname.required'    => '请填写举报人姓名',
            'contact.required'     => '请填写联系方式',
            'game_name.required'   => '请填写游戏名称',
            'platform.required'    => '请填写涉嫌平台/网址',
            'report_type.required' => '请选择举报类型',
            'description.required' => '请填写详细描述',
        ]);

        if ($v->fails()) {
            return response()->json(['code' => 0, 'msg' => $v->errors()->first()]);
        }

        // 证据数组处理（去空、去重、长度保护）
        $evidenceArr = $request->input('upload_evidence', []);
        if (!is_array($evidenceArr)) {
            $evidenceArr = [$evidenceArr];
        }
        $evidenceArr = array_values(array_unique(array_filter(array_map('trim', $evidenceArr))));
        // 防止超长（字段 varchar(3000)）：按长度截断
        $evidenceStr = json_encode($evidenceArr);
        if (mb_strlen($evidenceStr) > 3000) {
            $evidenceStr = mb_substr($evidenceStr, 0, 3000);
        }

        try {
            $report              = new SystemReport();
            $report->nickname    = trim($request->input('nickname', ''));
            $report->contact     = trim($request->input('contact', ''));
            $report->game_name   = trim($request->input('game_name', ''));
            $report->platform    = trim($request->input('platform', ''));
            $report->report_type = (int)$request->input('report_type', 1);
            // description 是 varchar(2000)，再保险截断
            $report->description = mb_substr(trim($request->input('description', '')), 0, 2000);
            $report->upload_evidence = $evidenceStr;
            $report->is_delete   = 0;
            $report->create_time = now()->format('Y-m-d H:i:s');  // 列类型是 datetime

            $save = $report->save();

            if ($save) {
                return response()->json(['code' => 1, 'msg' => '提交成功']);
            }
            return response()->json(['code' => 0, 'msg' => '提交失败']);
        } catch (\Throwable $e) {
            return response()->json(['code' => 0, 'msg' => '提交失败：' . $e->getMessage()]);
        }
    }
}
