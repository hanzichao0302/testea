<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\front;
use App\Http\Controllers\common\Controller;
use Smarty;
use App\Models\SystemBanner;
use App\Models\SystemLicenceGame;
class CooperationController extends Controller {
    private $i1 = "https://i1.douguo.com";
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

    private $banner_pos = 2;
    public function index() {
        $token = csrf_token();
        $bannerModel = new SystemBanner();

        $banner = $bannerModel->where('is_delete', 0)->where('position', $this->banner_pos)->orderByDesc('id')->first();
        $result = $banner->toArray() ?? [];

        // 查询所有类目授权的列表
        $licenceGameModel = new SystemLicenceGame();
        $cats = array_map('intval', array_keys($this->licence_categories));
        $q = $licenceGameModel->where('is_delete', 0)->where('status', 1)->whereIn('licence_category', $cats)->get();
        $list = $q ? $q->toArray() : [];

        $licenceGameList = [];
        foreach ($this->licence_categories as $k => $v) {
            $licenceGameList[$k] = [
                'name' => $v,
                'list' => []
            ];
        }

        if ($list) {
            foreach ($list as $k => $v) {
                $licenceGameList[$v['licence_category']]['list'][] = $v;
            }
        }
        #echo '<pre>';
        #var_dump($licenceGameList);exit;




        $smarty = new Smarty();
        $smarty->assign('i1',$this->i1);
        $smarty->assign('bannerres', $result);
        $smarty->assign('csrf_token', $token);
        $smarty->assign('licenceGameList', $licenceGameList);
        $smarty->display('../resources/views/front/cooperation.html');
    }
}
