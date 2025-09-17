<?php
/* Smarty version 4.5.6, created on 2025-09-14 13:01:54
  from '/opt/easyadmin/resources/views/front/license.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68c64c428c6e42_18775513',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3f65ea9ce33eed11815ba6b6c21f5649e2ea0f1e' => 
    array (
      0 => '/opt/easyadmin/resources/views/front/license.html',
      1 => 1757826111,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./head.html' => 1,
    'file:./float-menu.html' => 1,
    'file:./foot.html' => 1,
  ),
),false)) {
function content_68c64c428c6e42_18775513 (Smarty_Internal_Template $_smarty_tpl) {
?><html>

<style>
    .main-top {
        /* height: 500px; */
        width: 100%;
    }

    .gallery-isotope {
        display: -webkit-box;
        display: -webkit-flex;
        display: -ms-flexbox;
        display: flex;
        -webkit-flex-wrap: wrap;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        width: 1000px;
        margin: 55px auto 44px auto;
        min-height: 400px;
    }

    .gallery-item {
        width: 25%;
        margin-bottom: 55px;
        text-align: center;
    }

    .gallery-item .product-details {
        padding-top: 16px;
    }

    .gallery-item p a {
        font-size: 18px;
        font-weight: 500;
        color: #19244F;
    }

    .gallery-item img {
        width: 60%;
        margin: 0 auto;
    }

    .details-left img {
        width: 80%;
        margin: 0 auto;
    }

    .foot-nav {
        width: 1000px;
        height: 73px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 auto;
    }
    .foot-nav div{
        color: #19244F;
        cursor: pointer;
    }
    .foot-nav div:hover{
        color: #2A81E4;
    }
    /*轮播banner*/
    #banner{width:100%;min-width:1000px;position: relative;}
    #banner .blist{display: inline-block;position: relative;height: 500px;width: 100%;}
    .relative{
        position: relative;
    }
    .blist-title{
        line-height: 40px;
        color: rgba(255, 255, 255, 1);
        font-size: 40px;
        padding-top: 180px;
        padding-left: 40px;
        text-align: center;
    }
    .blist-tips{
        line-height: 28px;
        color: rgba(255, 255, 255, 1);
        margin-top: 40px;
        padding-left: 40px;
        font-size: 28px;
        text-align: center;
    }
    .blist-one{
        background: url("<?php echo $_smarty_tpl->tpl_vars['bannerres']->value['banner'];?>
") no-repeat ;
        background-size: cover;
        background-position: center center;
        width: 100%;
        height: 100%;
    }
    .blist-one-max{
        width: 1000px;
        margin: 0 auto;
        height: 100%;
    }

    .concat-flex{
        width: 1000px;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }
    .concat-button{
        background: rgba(255, 255, 255, 1);
        border: 2px solid rgba(255, 255, 255, 1);
        box-shadow: 0px 0px 2px  rgba(0, 0, 0, 0.1);
        width: 210px;
        height: 60px;
        text-align: center;
        line-height: 60px;
        color: rgba(42, 130, 228, 1);
        font-size: 20px;
        margin-left: 395px;
    }
    .concat-has{
        background: rgba(42, 130, 228, 1);
        color: rgba(255, 255, 255, 1);
        box-shadow: none;
        border: 2px solid rgba(42, 130, 228, 1);
    }
    .concat-input-line{
        display: flex;
        flex-direction: row;
        width: 850px;
        margin-top: 25px;
    }
    .concat-line-label{
        width: 200px;
        font-size: 16px;
        line-height: 40px;
        color: rgba(0, 0, 0, 1);
        display: flex;
        flex-direction: row;
        align-items: center;
    }
    .concat-line-input input{
        width: 300px;
        height: 40px;
        background: rgba(255, 255, 255, 1);
        border: 2px solid rgba(42, 130, 228, 1);
        box-shadow: 0px 0px 2px  rgba(0, 0, 0, 0.1);
        padding:10px;
        font-size: 14px;
    }

    .concat-line-input button{
        width: 300px;
        height: 40px;
        line-height: 40px;
        text-align: center;
        color: #fff;
        background: rgba(42, 130, 228, 1);
        box-shadow: 5px 5px 15px  rgba(69, 115, 244, 0.15);
    }
</style>


<body>
<?php echo '<script'; ?>
>
    document.write('<link href="/static/front/api/apilicenceleft.css" type="text/css" rel="stylesheet" />');
    document.write('<div class="az-contents" style="background:url(/static/front/images/api/cqzd_licencebackground.jpg) no-repeat;"><div class="az-layout"><div class="az-code"></div><a class="az-btn" href="/license?authkeys=IP16805" target="_blank">查询</a></div></div>');
<?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
>
        function getCSRF() {
            var m = document.querySelector('meta[name="csrf-token"]');
            if (m && m.content) return m.content;

            var hid = document.getElementById('csrf_token');
            if (hid && hid.value) return hid.value;

            var m2 = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
            if (m2) return decodeURIComponent(m2[1]);

            return '';
        }
    <?php echo '</script'; ?>
>
    <?php $_smarty_tpl->_subTemplateRender("file:./head.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <!--
    <div class="main-top">
        <img src="https://i1.douguo.com//upload/banner/1725506747.png" style="width: 100%;">
    </div>
    -->
    <?php $_smarty_tpl->_subTemplateRender("file:./float-menu.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <div id="banner" class="relative">
        <div class="banner">
            <ul class="blist">
                <li class="blist-one">
                    <div class="blist-one-max">
                        <div class="blist-title"><?php echo $_smarty_tpl->tpl_vars['bannerres']->value['title'];?>
</div>
                        <div class="blist-tips"><?php echo $_smarty_tpl->tpl_vars['bannerres']->value['subtitle'];?>
</div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="gallery-isotope">
        <div class="concat-flex">
            <div class="concat-button concat-has">正版查询</div>
        </div>

        <div id="licence_img" style="width: 850px;height: auto;margin-top: 50px;margin-bottom: 80px;margin-left: 75px;">
            <?php if ((($tmp = $_smarty_tpl->tpl_vars['licence_data']->value['licence_image'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp)) {?>
            <img src="<?php echo rawurlencode((string)$_smarty_tpl->tpl_vars['licence_data']->value['licence_image']);?>
" style="display:block;width:100%;height:auto;margin:0 auto;">
            <?php }?>
            <?php if ((($tmp = $_smarty_tpl->tpl_vars['licence_data']->value['errmsg'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp)) {?>
            <p style="height: 50px;font-size: 25px;text-align: center;color:red;"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['licence_data']->value['errmsg'], ENT_QUOTES, 'UTF-8', true);?>
</p>
            <?php }?>
        </div>


        <div>
            <div class="concat-input-line">
                <div class="concat-line-label">编码查询：<img src="/static/front/images/redrequire.png"></div>
                <div class="concat-line-input" style="width: 500px;">
                    <input type="text" style="width: 500px;margin-left: 50px;" value="" placeholder="请输入IP 编码查询（例：IP00001或输入00001）。" id="licence_number">
                </div>
            </div>
            <div class="concat-input-line">
                <div class="concat-line-label"></div>
                <div class="concat-line-input"></div>
            </div>
            <div class="concat-input-line">
                <div class="concat-line-label"></div>
                <div class="concat-line-input" onclick="concat()"><button style="margin-left: 140px;">提交</button></div>
            </div>
        </div>
    </div>
    <div class="post-navigation">
    </div>
    <div class="details-box">
    </div>
    <?php $_smarty_tpl->_subTemplateRender("file:./foot.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <?php echo '<script'; ?>
 src="/static/plugs/layui-v2.x/layui.js"><?php echo '</script'; ?>
>
    
    <?php echo '<script'; ?>
>
        function renderLicence(data) {
            var $box = $('#licence_img');

            // 先清空容器
            $box.empty();

            // 如果后端返回了 licence_image，就插入图片；否则保留背景色
            if (data && data.licence_image) {
                // 插入一张自适应的图片，最大不超过容器
                $('<img>', {
                    src: data.licence_image,
                    alt: '授权证书',
                    css: {
                        maxWidth: '100%',
                        maxHeight: '100%',
                        display: 'block',
                        margin: '0 auto',        // 水平居中
                        objectFit: 'contain'     // 保持比例不裁剪
                    }
                }).appendTo($box);
                return;
            }
            // 失败
            var msg = (data && (data.errmsg || data.message)) ? String(data.errmsg || data.message) : '未查询到授权信息';
            $('<p>', {
                text: msg,           // 用 text 避免 XSS
                css: {
                    height: '50px',
                    lineHeight: '50px',
                    fontSize: '25px',
                    textAlign: 'center',
                    color: 'red',
                    margin: 0
                }
            }).appendTo($box);

            // 如果你还想把其它字段显示到页面，这里也可以一并处理
            // 例如：$('#game_name').text(data.game_name || '');
        }

        layui.use(['jquery','layer'], function () {
            var $ = layui.$, layer = layui.layer;

            // 点击“提交”时会调用
            window.concat = function () {
                var code = ($('#licence_number').val() || '').trim();
                if (!code) {
                    layer.msg('请输入编码', {icon:2});
                    $('#licence_number').focus();
                    return;
                }

                // var CSRF = $('meta[name="csrf-token"]').attr('content') || '';
                var CSRF = getCSRF();
                var loading = layer.load(2, {shade: 0.2});

                $.ajax({
                    url: '/licence/query',
                    type: 'POST',
                    data: { licence_number: code },
                    headers: CSRF ? {'X-CSRF-TOKEN': CSRF} : {},
                    success: function (res) {
                        layer.close(loading);
                        submitting = false;

                        var ok = res && (res.code === 1 || res.code === 0 || res.status === 'success');
                        if (!ok) {
                            layer.msg((res && res.msg) || '查询失败', {icon: 2});
                            renderLicence({}); // 清空
                            return;
                        }

                        // 渲染证书和其它字段
                        renderLicence(res.data || {});

                        layer.msg(res.msg || '查询成功', {icon: 1});
                    },
                    error: function (xhr) {
                        layer.close(loading);
                        var msg = '查询失败';
                        try { msg = (xhr.responseJSON && xhr.responseJSON.message) || msg; } catch(e){}
                        layer.msg(msg, {icon:2});
                    }
                });
            };

            function esc(s){return String(s||'').replace(/[&<>"']/g,function(m){return({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])});}
        });
    <?php echo '</script'; ?>
>
    
</body>

</html>
<?php }
}
