<?php

// app/Http/Controllers/Front/HomeController.php
namespace App\Http\Controllers\front;
use App\Http\Controllers\common\Controller;
use http\Env\Request;
use Smarty;
use App\Models\SystemBanner;
use App\Models\SystemNews;

class NewsController extends Controller {
    private $i1 = "https://i1.douguo.com";
    private $banner_pos = 4;

    private $category_id = 3;

    public function index() {
        $token = csrf_token();

        // ===== Banner =====
        $bannerModel = new SystemBanner();
        $banner = $bannerModel->where('is_delete', 0)
            ->where('position', $this->banner_pos) // 确保 $this->banner_pos 已在构造或属性里设置
            ->orderByDesc('id')
            ->first();
        $bannerres = $banner ? $banner->toArray() : [];

        // ===== 新闻列表 + 分页 =====
        $newsModel = new SystemNews();
        $page  = max(1, (int)request()->input('page', 1));  // 当前页
        $limit = 5;                                        // 每页条数

        // 基础查询
        $q = SystemNews::query()
            ->select(['id','title','subtitle','cover_image','create_time','publish_time'])
            ->where('status', 1);

        // 如果有分类限制（假设 $this->category_id 由控制器/构造注入）
        if (!empty($this->category_id)) {
            $q->where('category_id', (int)$this->category_id);
        }

        // 统计总数
        $total = (clone $q)->count();

        // 计算总页数，防止除零
        $pages = max(1, (int)ceil($total / $limit));
        // 页码矫正（防止越界）
        if ($page > $pages) $page = $pages;

        // 取列表
        $list = (clone $q)
            ->orderByDesc('top_weight')
            ->orderByDesc('id')
            ->offset(($page - 1) * $limit)
            ->limit($limit)
            ->get();

        $newsresult = $list ? $list->toArray() : [];

        // ===== 组装分页 UI 所需变量 =====
        $hasPrev   = $page > 1;
        $hasNext   = $page < $pages;
        $prevPage  = $hasPrev ? $page - 1 : 1;
        $nextPage  = $hasNext ? $page + 1 : $pages;

        // 简单页码列表（当前页左右各 2 个）
        $start = max(1, $page - 2);
        $end   = min($pages, $page + 2);
        $pageList = range($start, $end);

        // 当前 URL（不带 query），用于拼接 ?page=
        $pageUrl = request()->url();

        // ===== 输出到 Smarty =====
        $smarty = new \Smarty();
        $smarty->assign('i1', $this->i1);
        $smarty->assign('csrf_token', $token);
        $smarty->assign('bannerres', $bannerres);
        $smarty->assign('newsresult', $newsresult);

        // 分页参数
        $smarty->assign('page', $page);
        $smarty->assign('pages', $pages);
        $smarty->assign('total', $total);
        $smarty->assign('limit', $limit);
        $smarty->assign('has_prev', $hasPrev);
        $smarty->assign('has_next', $hasNext);
        $smarty->assign('prev_page', $prevPage);
        $smarty->assign('next_page', $nextPage);
        $smarty->assign('page_list', $pageList);
        $smarty->assign('page_url', $pageUrl);

        $smarty->display('../resources/views/front/news.html');
    }

    public function detail(int $id) {
        $token = csrf_token();

        // ===== Banner =====
        $bannerModel = new SystemBanner();
        $banner = $bannerModel->where('is_delete', 0)
            ->where('position', $this->banner_pos) // 确保 $this->banner_pos 已在构造或属性里设置
            ->orderByDesc('id')
            ->first();
        $bannerres = $banner ? $banner->toArray() : [];

        if ($id <= 0) {
            // todo  跳转 404
        }

        #var_dump($bannerres);
        $newsModel = new SystemNews();
        $news = $newsModel->where('id', $id)
            ->where('status', 1)
            ->first();

        $newsdetail = $news ? $news->toArray() : [];

        #var_dump($newsdetail);


        $smarty = new \Smarty();
        $smarty->assign('i1', $this->i1);
        $smarty->assign('csrf_token', $token);
        $smarty->assign('bannerres', $bannerres);
        $smarty->assign('newsdetail', $newsdetail);
        $smarty->display('../resources/views/front/newsdetail.html');
    }
}
