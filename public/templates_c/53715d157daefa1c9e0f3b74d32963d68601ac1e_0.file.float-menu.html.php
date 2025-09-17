<?php
/* Smarty version 4.5.6, created on 2025-09-17 10:04:54
  from '/opt/testea/easyadmin/resources/views/front/float-menu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68ca1746c97f49_62887034',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '53715d157daefa1c9e0f3b74d32963d68601ac1e' => 
    array (
      0 => '/opt/testea/easyadmin/resources/views/front/float-menu.html',
      1 => 1758074391,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ca1746c97f49_62887034 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- 右侧漂浮：PC 版（纯 HTML） -->
<div class="float_menu">
    <div class="bubble">
        <!-- 授权联系 -->
        <a class="btn" href="/contact" title="授权联系" aria-label="授权联系">
            <img class="icon" src="/static/front/images/qq.png" alt="">
            <p>授权联系</p>
        </a>

        <!-- 关注公众号（触发区） -->
        <div class="btn wx-trigger" title="关注公众号" aria-label="关注公众号">
            <img class="icon" src="/static/front/images/wx.png" alt="">
            <p>关注公众号</p>
        </div>
        <!-- 二维码面板（必须紧跟在 .wx-trigger 后面，方便用 + 选择器 hover 展示） -->
        <div class="wx-panel" role="dialog" aria-label="公众号二维码">
            <img src="/imgs/QRcode.jpg" alt="微信二维码">
        </div>

        <!-- 返回顶部 -->
        <button type="button" class="btn btn-top" title="返回顶部" aria-label="返回顶部"
                onclick="window.scrollTo(0,0)">
            <img class="icon" src="/static/front/images/top.png" alt="">
        </button>
    </div>
</div>

<style>
    /* 固定在右侧中部 */
    .float_menu{
        position: fixed; right: 16px; top: 35%;
        z-index: 2147483000; /* 足够高，避免被挡住 */
    }
    /* 胶囊背景容器 */
    .float_menu .bubble{
        position: relative;
        width: 80px; min-height: 200px; padding-top: 13px;
        border-radius: 50px;
        background: rgba(126,81,175,.5);
        box-shadow: 0 2px 6px rgba(0,0,0,.2);
        display: flex; flex-direction: column; align-items: center;
    }
    /* 按钮通用样式 */
    .float_menu .btn{
        width: 100%; height: 70px;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        border: 0; background: transparent; color: #fff; cursor: pointer; text-decoration: none;
    }
    .float_menu .btn.btn-top{ height: 32px; }
    .float_menu .icon{ width: 18px; display: block; }
    .float_menu .btn p{ margin: 0; color: #fff; font-size: 10px; line-height: 27px; }

    /* 二维码层：默认隐藏，放在触发块左侧 */
    .float_menu .wx-panel{
        position: absolute; top: 45px; right: 84px;
        width: 120px; height: 120px;
        background: #fff; border-radius: 8px; box-shadow: 0 6px 16px rgba(0,0,0,.15);
        padding: 6px; display: none; align-items: center; justify-content: center;
    }
    .float_menu .wx-panel img{
        width: 100%; height: 100%; object-fit: cover; border-radius: 6px;
    }

    /* 关键：PC 上用 hover 展示二维码
       注意：.wx-panel 必须紧跟 .wx-trigger，才能用 + 选择器 */
    .float_menu .wx-trigger:hover + .wx-panel,
    .float_menu .wx-panel:hover{
        display: flex;
    }
</style>
<?php }
}
