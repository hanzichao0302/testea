<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\front;
use App\Http\Controllers\common\Controller;
use Smarty;
use App\Models\SystemMessage;       // 确保已存在该模型并指向 ea8_system_message
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\SystemBanner;

class ContactController extends Controller {
    private $i1 = "https://i1.douguo.com";
    private $banner_pos = 7;

    public function index() {
        $token = csrf_token();
        $bannerModel = new SystemBanner();
        $banner = $bannerModel->where('is_delete', 0)->where('position', $this->banner_pos)->orderByDesc('id')->first();
        $result = $banner ? $banner->toArray() : [];


        $smarty = new Smarty();
        $smarty->assign('i1',$this->i1);
        $smarty->assign('csrf_token', $token);
        $smarty->assign('bannerres', $result);
        $smarty->display('../resources/views/front/contact.html');
    }

    public function addcontact(Request $request): JsonResponse
    {
        // 只允许 POST
        if (!$request->isMethod('post')) {
            return response()->json(['code' => 0, 'msg' => '非法请求'], 405);
        }

        // 频率限制（按 IP，10 秒一次，可按需调整）
        $limitKey = 'contact:add:' . $request->ip();
        if (Cache::has($limitKey)) {
            return response()->json(['code' => 0, 'msg' => '提交太频繁，请稍后再试']);
        }
        Cache::put($limitKey, 1, now()->addSeconds(10));

        // 取并校验参数
        $input = $request->only(['nickname', 'contact', 'email', 'content']);
        $rules = [
            'nickname' => 'required|string|max:100',
            'contact'  => 'required|string|max:100',
            'email'    => 'required|email|max:255',
            'content'  => 'required|string|max:1000',
        ];
        $messages = [
            'nickname.required' => '请填写联系人姓名',
            'contact.required'  => '请填写联系方式',
            'email.required'    => '请填写联系邮箱',
            'email.email'       => '邮箱格式不正确',
            'content.required'  => '请填写合作意向',
        ];
        $v = Validator::make($input, $rules, $messages);
        if ($v->fails()) {
            return response()->json(['code' => 0, 'msg' => $v->errors()->first()]);
        }

        // 简单清洗
        $data = [
            'nickname'     => trim(strip_tags($input['nickname'])),
            'contact'      => trim(strip_tags($input['contact'])),
            'email'        => trim($input['email']),
            'qq'           => '',                // 留空即可（表结构存在）
            'wechat'       => '',                // 留空即可
            'content'      => trim($input['content']),
            'create_time'  => now()->format('Y-m-d H:i:s'),
            'is_delete'    => 0,
            'is_processed' => 0,
        ];

        try {
            SystemMessage::insert($data);
            return response()->json(['code' => 1, 'msg' => '提交成功']);
        } catch (\Throwable $e) {
            Log::error('Contact add failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['code' => 0, 'msg' => '保存失败，请稍后再试']);
        }
    }
}
