<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\front;
use App\Http\Controllers\common\Controller;
use Smarty;
use App\Models\SystemBanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\SystemLicenceGame;

class LicenseController extends Controller {
    private $i1 = "https://i1.douguo.com";

    private $banner_pos = 3;

    public function index(Request $request) {
        $token = csrf_token();
        $bannerModel = new SystemBanner();

        $banner = $bannerModel->where('is_delete', 0)->where('position', $this->banner_pos)->orderByDesc('id')->first();
        $result = $banner ? $banner->toArray() : [];

        // 2) 处理授权查询参数 authkeys
        $licence_data   = [];
        $licence_number = trim((string)$request->query('authkeys', ''));

        if ($licence_number !== '') {

            // 如果数据库里存的是 IP00001 这种，而用户也可能输 00001，就在这里补齐
            // 如果你的库里已经兼容两种格式，可以删除这段
            // if (preg_match('/^\d+$/', $normalized)) {
            //     $normalized = 'IP' . str_pad($normalized, 5, '0', STR_PAD_LEFT);
            // }

            $row = SystemLicenceGame::query()
                ->where('is_delete', 0)
                ->where('licence_number', $licence_number)
                ->orderByDesc('id')
                ->first();

            if ($row) {
                $licence_data = $row->toArray();
                // 有图片就给模板一个地址（可改成从配置读取）
                $licence_data['licence_image'] = '/static/front/images/licence_background.png';
                $licence_data['sucmsg']        = '查询成功';
            } else {
                $licence_data = ['errmsg' => '未查询到授权信息'];
            }
        }

        #var_dump($licence_data);


        $smarty = new Smarty();
        $smarty->assign('i1',$this->i1);
        $smarty->assign('bannerres', $result);
        $smarty->assign('csrf_token', $token);
        $smarty->assign('licence_data', $licence_data ? : []);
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
