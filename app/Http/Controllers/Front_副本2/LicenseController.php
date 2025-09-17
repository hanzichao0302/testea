<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\common\Controller;
use Smarty;
use App\Models\SystemBanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\SystemLicenceGame;

class LicenseController extends Controller {
    private $i1 = "https://i1.douguo.com";

    private $banner_pos = 3;

    public function index() {
        $token = csrf_token();
        $bannerModel = new SystemBanner();

        $banner = $bannerModel->where('is_delete', 0)->where('position', $this->banner_pos)->orderByDesc('id')->first();
        $result = $banner->toArray() ?? [];

        $smarty = new Smarty();
        $smarty->assign('i1',$this->i1);
        $smarty->assign('bannerres', $result);
        $smarty->assign('csrf_token', $token);
        $smarty->display('../resources/views/front/license.html');
    }

    public function query(Request $request)
    {
        $code = trim((string)$request->input('licence_number', ''));
        if ($code === '') {
            return response()->json(['code' => 0, 'msg' => '编码不能为空']);
        }

        $codeUpper = strtoupper($code);

        $q = SystemLicenceGame::query()->where('is_delete', 0);

        if (preg_match('/[A-Z]/', $codeUpper)) {
            // 含字母：当作完整编号精确匹配
            $q->where('licence_number', $codeUpper);
        } else {
            // 纯数字：按“尾部匹配”找（兼容前缀）
            $q->where('licence_number', 'like', '%' . $code);
        }

        $row = $q->orderByDesc('id')->first();
        if (!$row) {
            return response()->json(['code' => 0, 'msg' => '未查询到相关授权']);
        }

        $data = [
            'id'               => $row->id,
            'game_name'        => $row->game_name,
            'licence_website'  => $row->licence_website,
            'licence_level'    => $row->licence_level,
            'licence_version'  => $row->licence_version,
            'licence_startday' => $row->licence_startday, // date
            'licence_endday'   => $row->licence_endday,   // date
            'licence_number'   => $row->licence_number,
            'sign_date'        => $row->sign_date,        // date
            'licence_image'    => '/static/front/images/licence_background.png',
        ];

        return response()->json(['code' => 1, 'msg' => 'ok', 'data' => $data]);
    }
}
