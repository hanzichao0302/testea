<?php
/* Smarty version 4.5.6, created on 2025-09-12 22:21:20
  from '/opt/easyadmin/resources/views/front/report.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68c42c60b1c8f3_29474010',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6c245ad07cd0e78f4e30664e673abd4310b1ac37' => 
    array (
      0 => '/opt/easyadmin/resources/views/front/report.html',
      1 => 1757472321,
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
function content_68c42c60b1c8f3_29474010 (Smarty_Internal_Template $_smarty_tpl) {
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
        min-height: 1200px;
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

    /**-----------**/

</style>

<link rel="stylesheet" href="/static/plugs/layui-v2.x/css/layui.css">
<?php $_smarty_tpl->_subTemplateRender("file:./head.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
$_smarty_tpl->_subTemplateRender("file:./float-menu.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<body>
<?php echo '<script'; ?>
 src="/static/plugs/layui-v2.x/layui.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>
    
    layui.use(function(){
        var upload = layui.upload;
        var $ = layui.$;
        var layer = layui.layer;
        var CSRF = $('meta[name="csrf-token"]').attr('content') || '';
        var MAX_KB     = 5120;              // 5MB
        var MAX_NUM    = 5;                // 最多 10 张

        // 预览容器
        var $preview = $('#ID-upload-demo-preview');
        // 让预览容器更适合放多图
        $preview.css({display:'flex', flexWrap:'wrap', gap:'8px', alignItems:'center'});

        // 隐藏字段：保存所有图片 URL（逗号分隔）
        var $hidden = $('#upload_evidence');
        if (!$hidden.length) {
            $hidden = $('<input type="hidden" name="upload_evidence" id="upload_evidence">');
            $preview.after($hidden);
        }
        function syncHidden() {
            var urls = [];
            $preview.find('img').each(function(){
                var src = this.getAttribute('src');
                if (src) urls.push(src);
            });
            $hidden.val(urls.join(','));
        }


        // 渲染
        upload.render({
            elem: '#ID-upload-demo-drag',
            url: '/report/upload', // 实际使用时改成您自己的上传接口即可。
            field: 'file',                    // 后端接收文件的字段名（默认就是 file）
            headers: CSRF ? {'X-CSRF-TOKEN': CSRF} : {},
            accept: 'images',
            acceptMime: 'image/*',
            exts:   'jpg|jpeg|png|gif',
            size:   MAX_KB,
            multiple: true,
            number:   MAX_NUM,
            data: { path: 'report/index' },

            done: function(res){

                var url = (res.data && (res.data.url || res.data.file || res.data.path)) || res.url || res.path;
                var ok  = (res.code === 1 || res.code === 0 || res.status === 'success' || !!url);
                console.log(res);

                if (!ok || !url) {
                    layer.msg(res.msg || '上传失败', {icon: 2});
                    return;
                }

                layer.msg('上传成功');
                // 第一次成功时，把占位的“空 img”删掉
                $preview.removeClass('layui-hide')
                    .find('img[src=""]').remove();

                // ★ 追加一张新图（不覆盖之前的）
                $('<img>', {
                    src: url,
                    css: { maxWidth: '108px', height: '108px', display:'inline-block' }
                }).appendTo($preview);

                // 同步隐藏字段（逗号分隔）
                syncHidden();
            }
        });
    });

    (function () {
        layui.use(['jquery','layer'], function () {
            var $ = layui.$, layer = layui.layer;

            // 读取 CSRF
            var CSRF = $('meta[name="csrf-token"]').attr('content') || '';

            // 证据图片 URL 收集（从隐藏域或预览区取）
            function getEvidenceUrls() {
                // 如果你保留了隐藏域，可先尝试从隐藏域获取
                var hidden = $('#upload_evidence').val();
                if (hidden) {
                    return hidden.split(',').map(function(s){ return s.trim(); }).filter(Boolean);
                }
                // 否则从预览容器采集所有非空 src
                var urls = [];
                $('#ID-upload-demo-preview img').each(function(){
                    var src = this.getAttribute('src') || '';
                    if (src) urls.push(src);
                });
                // 去重
                return urls.filter(function(u, i, a){ return a.indexOf(u) === i; });
            }

            function must(val, msg, $el) {
                if (!val || !String(val).trim()) {
                    layer.msg(msg || '必填项不能为空', {icon: 2});
                    if ($el && $el.length) $el.focus();
                    return false;
                }
                return true;
            }

            var submitting = false;

            // 提交
            window.concat = function () {
                if (submitting) return;

                var nickname    = $('#nickname').val();
                var contact     = $('#contact').val();
                var game_name   = $('#game_name').val();
                var platform    = $('#platform').val();
                var report_type = $('#report_type').val();
                var description = $('#description').val();
                var evidenceArr = getEvidenceUrls();   // ← 数组

                // 必填校验
                if (!must(nickname,   '请填写举报人姓名',      $('#nickname')))   return;
                if (!must(contact,    '请填写联系方式',        $('#contact')))    return;
                if (!must(game_name,  '请填写游戏名称',        $('#game_name')))  return;
                if (!must(platform,   '请填写涉嫌平台/网址',    $('#platform')))   return;
                if (!must(report_type,'请选择举报类型',        $('#report_type'))) return;
                if (!must(description,'请填写详细描述',        $('#description'))) return;

                // 使用 FormData，逐个追加 upload_evidence[]
                var fd = new FormData();
                fd.append('nickname',    nickname);
                fd.append('contact',     contact);
                fd.append('game_name',   game_name);
                fd.append('platform',    platform);
                fd.append('report_type', report_type);
                fd.append('description', description);
                // 关键：数组方式提交
                for (var i = 0; i < evidenceArr.length; i++) {
                    fd.append('upload_evidence[]', evidenceArr[i]);
                }

                submitting = true;
                var loading = layer.load(2, {shade: 0.2});

                $.ajax({
                    url: '/report/addreport',
                    type: 'POST',
                    data: fd,
                    processData: false,     // 用 FormData 必须为 false
                    contentType: false,     // 用 FormData 必须为 false
                    headers: CSRF ? {'X-CSRF-TOKEN': CSRF} : {},
                    success: function (res) {
                        layer.close(loading);
                        submitting = false;
                        var ok = (res && (res.code === 1 || res.code === 0 || res.status === 'success'));
                        if (ok) {
                            layer.msg(res.msg || '提交成功', {icon: 1});
                            // 重置
                            $('#nickname,#contact,#game_name,#platform,#description').val('');
                            $('#report_type').val('');
                            $('#upload_evidence').val('');
                            $('#ID-upload-demo-preview')
                                .addClass('layui-hide')
                                .find('img').not('[src=""]').remove();
                            $('#ID-upload-demo-list').empty(); // 如果有列表容器就清空
                        } else {
                            layer.msg((res && res.msg) || '提交失败', {icon: 2});
                        }
                    },
                    error: function (xhr) {
                        layer.close(loading);
                        submitting = false;
                        var msg = '提交失败';
                        try { msg = (xhr.responseJSON && xhr.responseJSON.message) || msg; } catch(e){}
                        layer.msg(msg, {icon: 2});
                    }
                });
            };
        });
    })();

    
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
                <div class="blist-one-center">
                    <div class="concat-flex">
                        <div class="concat-button concat-has">投诉举报</div>
                        <!--<div class="concat-button">其他合作</div>-->
                    </div>
                        <div class="concat-input">
                        <div class="concat-input-line">
                            <div class="concat-line-label">举报人姓名<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input"><input type="text" value="" placeholder="请输入联系人姓名" id="nickname"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">联系方式<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input"><input type="text" value="" placeholder="请输入手机号码/QQ号码" id="contact"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">游戏名称<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input"><input type="text" value="" placeholder="请输入游戏名称" id="game_name"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">涉嫌网站/服务/平台<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input" style="width: 500px;"><input type="text" style="width: 500px;" value="" placeholder="请输入所有涉嫌侵权的域名或平台链接，支持一次性输入多个相关网址。" id="platform"></div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">举报类型<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input">
                                <select id="report_type" style="width: 300px;line-height: inherit;height: 40px;border: 2px solid rgba(255, 255, 255, 1);background: rgba(255, 255, 255, 1);font-size: 14px;">
                                    <option value="">请选择举报类型</option>
                                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['reporttype']->value, 'label', false, 'code');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['code']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
                                    <option value="<?php echo $_smarty_tpl->tpl_vars['code']->value;?>
"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['label']->value, ENT_QUOTES, 'UTF-8', true);?>
</option>
                                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                                </select>
                            </div>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">详细描述<img src="/static/front/images/redrequire.png"></div>
                            <textarea id="description" name="report_content" class="concat-line-input" style="width: 500px;height: 100px;" placeholder="请详细描述举报内容，侵权等违法信息。" rows="5"></textarea>
                        </div>
                        <div class="concat-input-line">
                            <div class="concat-line-label">证据上传<img src="/static/front/images/redrequire.png"></div>
                            <div class="concat-line-input">
                                <!--
                                <div class="layui-upload-drag" style="display: block;width: 500px;" id="ID-upload-demo-drag">
                                    <i class="layui-icon layui-icon-upload"></i>
                                    <div>点击上传，或将文件拖拽到此处</div>
                                    <div class="layui-hide" id="ID-upload-demo-preview">
                                        <hr> <img src="" alt="上传成功后渲染" style="width: 80px; height: 80px;">
                                    </div>
                                </div>
                                -->
                                <div class="layui-upload-drag" style="display: block;width: 650px;" id="ID-upload-demo-drag">
                                    <i class="layui-icon layui-icon-upload"></i>
                                    <div>点击上传，或将文件拖拽到此处</div>
                                    <div class="layui-hide" id="ID-upload-demo-preview" style="margin-top: 20px;">
                                        <hr> <img src="" alt="上传成功后渲染" style="max-width: 108px;height:108px;">
                                    </div>
                                </div>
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
