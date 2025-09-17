<?php
/* Smarty version 4.5.6, created on 2025-09-17 10:04:54
  from '/opt/testea/easyadmin/resources/views/front/head.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68ca1746c729a7_81836985',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '174769cb6d223e60d6becc8df27d9022dcdbd5e0' => 
    array (
      0 => '/opt/testea/easyadmin/resources/views/front/head.html',
      1 => 1758074391,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ca1746c729a7_81836985 (Smarty_Internal_Template $_smarty_tpl) {
?><head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <title>传麒智达</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="varify-v1" content="baidu-z6YB9Um9kaoKXmFf">
    <meta name="csrf-token" content="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['csrf_token']->value, ENT_QUOTES, 'UTF-8', true);?>
">
    <?php echo '<script'; ?>
 src="http://www.ahxyol.com/assets/xinyu/js/jquery-1.8.3.min.js"><?php echo '</script'; ?>
>
</head>
<link rel="stylesheet" type="text/css" href="http://www.ahxyol.com/assets/xy_new/css/index.css?v=202312071713">

<style>
    body, div, img, dl, dt, dd, ul, ol, li, h1, h2, h3, h4, h5, h6, pre, code, form, fieldset, legend, input, button, textarea, p, a, blockquote, th, td {
        margin: 0;
        padding: 0;
        border: 0;
        outline: 0;
    }
    * {
        box-sizing: border-box;
    }
    .clearfix {
        zoom: 1;
    }
    img {
        display: block; /* 使图片成为块级元素 */
    }
    body {
        background: #fff;
        color: #333;
        font: 12px Noto Sans, "思源黑体";
        min-width: 1000px;
    }
    .pic{
        width:100%;
    }
    a {
        text-decoration: none;
    }
    ol, ul, li {
        list-style: none;
    }
    #header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 99;
        font-weight: bold;
    }

    .header{
        background: #fff;
        box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.08);
    }
    .header-main a{
        color: rgba(255, 255, 255, 1);
    }
    .header-show a{
        color:rgba(25, 36, 79, 1);
    }
    .header-show .nav .first a{
        color: rgba(42, 130, 228, 1);
    }
    .header-show .logo a{
        color:#fff;
    }
    .logo{
        width: 86px;
        height: 25px;
        margin-right: 100px;
    }
    .logo img{
        width: 100%;
    }
    #header .header-main {
        width: 1000px;
        height: 60px;
        padding: 16px 0;
        margin: 0 auto;
        font-size: 14px;
    }
    .header-phone{
        color: rgba(255, 255, 255, 1);
        font-size: 16px;
        font-weight: bold;
        margin-top: 2px;
        margin-left: 12px;
        height: 30px;
        line-height: 26px;
    }
    .header-phoneimg{
        margin-left: 33px;
        display: flex;
        align-items: center;
        width: 14px;
        height: 30px;
    }
    .header-phoneimg img{
        width: 14px;
        height: 17px;
    }
    .left {
        float: left;
    }
    .nav {
        float: left;
        display: inline-block;
    }
    .nav li {
        float: left;
        height: 30px;
        line-height: 30px;
        font-size: 16px;
        padding: 0 15px;
        position: relative;
    }
    .nav .first{
        padding-left: 6px;
    }
    .nav-more{
        background: #fff;
        padding: 0px 32px 22px;
        position: absolute;
        left: -7%;
        font-size: 14px;
        font-weight: 500;
        color: rgba(25, 36, 79, 1);
        line-height: 14px;
        display: none;
    }
    .nav-more a{
        margin-top: 22px;
        display: block;
        color: rgba(25, 36, 79, 1);
        white-space: nowrap;
    }
    .nav-line{
        width: 30px;
        height: 4px;
        background: rgba(42, 130, 228, 1);
    }
</style>

<?php echo '<script'; ?>
 src='https://cp1.douguo.com/static/nweb/js/jquery.js?st=20190421' ><?php echo '</script'; ?>
>
<div id="header" class="">
    <div class="header-main clearfix">
        <a class="logo left" href="/">
		<!-- <img class="topimg" src="https://i1.douguo.com//upload/banner/1726046039.png"/> -->
           <img class="topimg" src="/static/front/images/cqzd_logo.png"/>
        </a>
        <ul class="nav">
            <li><a href="/">主页</a></li>
            <li><a href="/cooperation">授权合作</a></li>
            <li><a href="/license">开区合作</a></li>
            <li><a href="/news">新闻资讯</a></li>
            <li><a href="/notice">维权公告</a></li>
            <li><a href="/report">投诉举报</a></li>
            <li><a href="/contact">联系我们</a></li>
            <!--
            <li onmouseover="onpageshow('nav-about');" onmouseout="onpagehide('nav-about');">
                <a href="javascript:void(0)">关于天天游戏</a>
                <div class="nav-more nav-about" style="left: 9%;">
                    <div class="nav-line" style="width: 55px;"></div>
                    <a href="/website/about">公司介绍</a>
                    <a href="/website/partner">合伙人计划</a>
                </div>
            </li>
            -->
        </ul>
        <a class="left header-phoneimg"><img src="<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
/static/static/wap/xtweb1/phone.png"/></a>
        <a class="left header-phone">400-187-5678</a>
    </div>
</div>

<?php echo '<script'; ?>
>
    var i1 = "<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
"
    $(document).ready(function() {
        var lastScrollTop = 0; // 记录上一次滚动的位置
        $(window).on('scroll', function() {
            var st = $(this).scrollTop(); // 当前滚动条的位置
            // 向下滚动时添加类
            if (st > lastScrollTop) {
                $('#header').addClass('header')
                $('.header-main').addClass('header-show')
                $('.header-phoneimg img').attr('src',i1+"/static/static/wap/xtweb1/phonex.png");
                // $('.topimg').attr('src','/static/front/images/web_logo1.png');
                $('.topimg').attr('src','/static/front/images/cqzd_logo.png');
            }
            // 向上滚动时移除类
            else {
                $('#header').removeClass('header')
                $('.header-main').removeClass('header-show')
                $('.header-phoneimg img').attr('src',i1+"/static/static/wap/xtweb1/phone.png");
                $('.topimg').attr('src','/static/front/images/cqzd_logo.png');
            }
        });
    });
    function onpageshow(type)
    {
        $('.'+type).show();
        var st = $(this).scrollTop(); // 当前滚动条的位置
        if(st==0){
            $('#header').addClass('header')
            $('.header-main').addClass('header-show')
            $('.header-phoneimg img').attr('src',i1+"/static/static/wap/xtweb1/phonex.png");
        }
    }
    function onpagehide(type)
    {
       $('.'+type).hide();
        var st = $(this).scrollTop(); // 当前滚动条的位置
        if(st==0){
            $('#header').removeClass('header')
            $('.header-main').removeClass('header-show')
            $('.header-phoneimg img').attr('src',i1+"/static/static/wap/xtweb1/phone.png");
        }
    }
<?php echo '</script'; ?>
>

<?php }
}
