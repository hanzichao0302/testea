<?php
/* Smarty version 4.5.6, created on 2025-09-14 13:20:15
  from '/opt/easyadmin/resources/views/front/contact.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68c6508f54bab4_69397654',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '270b5019ac910d4b6be42780ed994db412a122d9' => 
    array (
      0 => '/opt/easyadmin/resources/views/front/contact.html',
      1 => 1757827202,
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
function content_68c6508f54bab4_69397654 (Smarty_Internal_Template $_smarty_tpl) {
?><html>

<style>
    /*轮播banner*/
    #banner{width:100%;min-width:1000px;position: relative;}
    /*#banner .blist{display: inline-block;position: relative;width: 100%;height: 100%;}*/
    #banner .blist{display: block; position: relative; width: 100%; margin: 0; padding: 0; list-style: none;}
    .relative{
        position: relative;
    }
    .concat-flex{
        width: 460px;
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
    }
    .concat-has{
        background: rgba(42, 130, 228, 1);
        color: rgba(255, 255, 255, 1);
        box-shadow: none;
        border: 2px solid rgba(42, 130, 228, 1);
    }
    .concat-input{
        margin-top: 30px;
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
    .concat-line-label img{
        margin-left: 4px;
        margin-top: 2px;
    }
    .concat-line-input input{
        width: 300px;
        height: 40px;
        background: rgba(255, 255, 255, 1);
        border: 2px solid rgba(255, 255, 255, 1);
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
    .concat-line-input input::placeholder {
        color: #808080;
    }
    /* Webkit 浏览器（如 Chrome 和 Safari）的前缀 */
    .concat-line-input input::-webkit-input-placeholder {
        color: #808080;
    }
    /* Firefox 的前缀 */
    .concat-line-input input:-moz-placeholder { /* 老版本的 Firefox 使用 :-moz-placeholder */
        color: #808080;
    }
    .toast{
        width: 164px;
        height: 40px;
        opacity: 0.6;
        border-radius: 4px;
        background: rgba(0, 0, 0, 1);
        font-size: 16px;
        line-height: 40px;
        color: #fff;
        text-align: center;
        position: absolute;
        top: 60%;
        left: 39%;
        display: none;
    }
    .blist-one{
        background: url("/static/front/images/contact_tiantian.png") no-repeat;
        background-size: cover;
        background-position: center center;
        width: 100%;
    }


    .blist-one-center{
        width: 1000px;
        min-height: 700px;
        margin: 0 auto;
        padding-top: 100px;
    }
    .content-title{
        font-size: 30px;
        line-height: 30px;
        color: rgba(0, 0, 0, 1);
        text-align: center;
    }
    #banner2{width:100%;min-width:1000px;position: relative;}
    #banner2 .blist2{display: inline-block;position: relative;height: 500px;width: 100%;}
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
    .blist-one2{
    
    <?php if (!empty($_smarty_tpl->tpl_vars['bannerres']->value['banner'])) {?>
    background: url('<?php echo rawurlencode((string)$_smarty_tpl->tpl_vars['bannerres']->value['banner']);?>
') no-repeat;
    <?php }?>
    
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
	
	#contact {
		width: 500px;
		margin: 0 auto;s
	}

	#contact_way {
		width: 1350px;
		display: flex;
		margin:0 auto;
		padding-left:110px;
	}
	#contact_title {
		width: 110px;
		height: 37px;
		text-align: center;
		font-size: 26px;
		font-weight: 800;
		color: #000000;
		opacity: 1;
		margin: 0px auto 60px auto;
		padding-top:20px;
	}
	
	 .way_li {
		width: 380px;
		height: 195px;
		// background: #FFFFFF;
		background:#2a82e4;
		box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.25);
		opacity: 1;
		border-radius: 10px;
		display: flex;
		margin-right:20px;
	}
	.way_li img {
		display: block;
		width: 109px;
		height: 109px;
		margin-left: 25px;
		margin-top: 28px;
	}

	.way_li_content p:first-child {
		margin-top: 30px;
		margin-left: 32px;
		margin-bottom: 14px;
		font-size: 22px;
		font-weight: 500;
		//color: #000000;
		color: #ffffff;
		opacity: 1;
	}

	.way_li_content p {
		margin-top: 6px;
	}

	.way_li_content p:not(:first-child) {
		margin-left: 32px;
		font-size: 14px;
		font-weight: 1000;
		// color: #666666;
		color: #ffffff;
		opacity: 1;
	}
</style>

<?php $_smarty_tpl->_subTemplateRender("file:./head.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
$_smarty_tpl->_subTemplateRender("file:./float-menu.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<link rel="stylesheet" href="/static/plugs/layui-v2.x/css/layui.css">
<body>
<?php echo '<script'; ?>
 src="/static/plugs/layui-v2.x/layui.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>
    
    layui.use(['jquery','layer'], function () {
        var $ = layui.$, layer = layui.layer;
        var CSRF = $('meta[name="csrf-token"]').attr('content') || '';
        var submitting = false;

        // 全局函数，供 onclick="concat()" 调用
        window.concat = function () {
            if (submitting) return;

            var nickname = $('#nickname').val().trim();
            var contact  = $('#contact').val().trim();
            var email    = $('#email').val().trim();
            var content  = $('#content').val().trim();

            // —— 基础校验 ——
            if (!nickname) { layer.msg('请填写联系人姓名', {icon:2}); $('#nickname').focus(); return; }
            if (!contact)  { layer.msg('请填写联系方式',   {icon:2}); $('#contact').focus();  return; }
            if (!email)    { layer.msg('请填写联系邮箱',   {icon:2}); $('#email').focus();    return; }
            var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRe.test(email)) { layer.msg('邮箱格式不正确', {icon:2}); $('#email').focus(); return; }
            if (!content)  { layer.msg('请填写合作意向',   {icon:2}); $('#content').focus();  return; }

            // —— 组装数据（FormData 便于后续扩展文件上传等） ——
            var fd = new FormData();
            fd.append('nickname', nickname);
            fd.append('contact',  contact);
            fd.append('email',    email);
            fd.append('content',  content);

            submitting = true;
            var loading = layer.load(2, {shade: 0.2});

            $.ajax({
                url: '/contact/addcontact',
                type: 'POST',
                data: fd,
                processData: false,       // FormData 必须 false
                contentType: false,       // FormData 必须 false
                headers: CSRF ? {'X-CSRF-TOKEN': CSRF} : {},
                success: function (res) {
                    layer.close(loading);
                    submitting = false;
                    var ok = res && (res.code === 1 || res.code === 0 || res.status === 'success');
                    if (ok) {
                        layer.msg(res.msg || '提交成功', {icon:1});
                        // 重置表单
                        $('#nickname,#contact,#email,#content').val('');
                    } else {
                        layer.msg((res && res.msg) || '提交失败', {icon:2});
                    }
                },
                error: function (xhr) {
                    layer.close(loading);
                    submitting = false;
                    var msg = '提交失败';
                    try { msg = (xhr.responseJSON && xhr.responseJSON.message) || msg; } catch (e) {}
                    layer.msg(msg, {icon:2});
                }
            });
        };
    });
    
<?php echo '</script'; ?>
>
<?php if (!empty($_smarty_tpl->tpl_vars['bannerres']->value['banner'])) {?>
<div id="banner2" class="relative">
    <div class="banner">
        <ul class="blist2">
            <li class="blist-one2">
                <div class="blist-one-max">
                    <div class="blist-title">
                        <?php if (!empty($_smarty_tpl->tpl_vars['bannerres']->value['title'])) {?>
                        <?php echo $_smarty_tpl->tpl_vars['bannerres']->value['title'];?>

                        <?php }?>
                    </div>
                    <div class="blist-tips">
                        <?php if (!empty($_smarty_tpl->tpl_vars['bannerres']->value['subtitle'])) {?>
                        <?php echo $_smarty_tpl->tpl_vars['bannerres']->value['subtitle'];?>

                        <?php }?>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>
<?php }?>
<div id="banner" class="relative">
    <div class="banner">
        <ul class="blist">
            <li class="blist-one">
			<div id="contact_title">联系人</div>
			<div id="contact_way">
				<div class="way_li">
					<img src="http://www.ahxyol.com/uploads/20220120/63ec51408b9f794fc89df49865fddb4a.png">
					<div class="way_li_content">
						<p>授权客服部</p>
						<p>授权客服①号:2851573990</p>
						<p>授权客服②号:2851573993</p>
						<p>授权客服③号:2885523704</p>
						<p>授权客服④号:2851215766</p>
					</div>
				</div>
				<div class="way_li">
					<img src="http://www.ahxyol.com/uploads/20220120/133ce6cbb8c221afdd9c4a9a29215668.png">
					<div class="way_li_content">
						<p>授权业务部</p>
						<p>授权部-乘风:2355886580</p>
						<p>授权部-大树:2355886581</p>
					</div>
				</div>
				<div class="way_li">
					<img src="http://www.ahxyol.com/uploads/20220120/427aee3f01baea0881c60052c1b37e03.png">
					<div class="way_li_content">
						<p>官方交流群</p>
						<p>官方QQ交流群:693900834</p>
					</div>
				</div>
			</div>

                <div class="blist-one-center">
                    <div class="concat-flex">
                        <div class="concat-button concat-has">商务合作</div>
                        <!--<div class="concat-button">其他合作</div>-->
                    </div>
                    <div class="concat-input">
                        <div class="concat-input-line">
                            <div class="concat-line-label">联系人<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input"><input type="text" value="" placeholder="请输入联系人姓名" id="nickname"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">联系方式<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input"><input type="text" value="" placeholder="请输入手机号/QQ号" id="contact"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">联系邮箱<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input"><input type="text" value="" placeholder="请输入联系人邮箱" id="email"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">合作意向<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input">
                                <textarea id="content" name="content" class="concat-line-input" style="width: 500px;height: 100px;" placeholder="请简单描述您的合作意向" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label"></div>
                            <div class="concat-line-input" onclick="concat()"><button>提交</button></div>
                        </div>
                        <div class="toast">
                            提交成功
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:./foot.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>
</html>

<?php }
}
