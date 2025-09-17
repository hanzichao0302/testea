<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\common\Controller;
use Smarty;
use App\Models\SystemBanner;
class CooperationController extends Controller {
    private $i1 = "https://i1.douguo.com";

    private $banner_pos = 2;
    public function index() {
        $token = csrf_token();
        $bannerModel = new SystemBanner();

        $banner = $bannerModel->where('is_delete', 0)->where('position', $this->banner_pos)->orderByDesc('id')->first();
        $result = $banner->toArray() ?? [];

        $smarty = new Smarty();
        $smarty->assign('i1',$this->i1);
        $smarty->assign('bannerres', $result);
        $smarty->assign('csrf_token', $token);
        $smarty->display('../resources/views/front/cooperation.html');
    }
}
