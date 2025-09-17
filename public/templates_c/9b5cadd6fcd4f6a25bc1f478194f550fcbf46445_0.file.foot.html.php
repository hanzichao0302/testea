<?php
/* Smarty version 4.5.6, created on 2025-09-17 10:04:54
  from '/opt/testea/easyadmin/resources/views/front/foot.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68ca1746cbf314_79872647',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9b5cadd6fcd4f6a25bc1f478194f550fcbf46445' => 
    array (
      0 => '/opt/testea/easyadmin/resources/views/front/foot.html',
      1 => 1758074391,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ca1746cbf314_79872647 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="related">
    <div class="related-con">
        <div class="content-title">联系我们</div>
        <div class="content-title">获取尊享服务</div>
        <div class="content-tips">一对一客户服务</div>
        <div class="related-button" onmouseover="showlx()" onmouseout="hidelx()"> <a href="/contact" >联系我们</a></div>
    </div>

</div>
<div class="footer">
    <div class="shengming">免责声明：我司只负责传奇相关版权授权，不参与被授权方具体经营业务</div>
    <div class="footer-item">
        <div class="footer-logo">
            <div class="footer-name">
                <a class="logos" href="/">
			<!-- <img src="https://i1.douguo.com//upload/banner/1721992026.png"> -->
                      <img src="/static/front/images/cqzd_logo.png">
                </a>
            </div>
            <div class="footer-addr">合肥市高新区柏堰社区服务中心柏堰科技园铭传路213号1号楼4层2142室</div>
        </div>
        <a href="/contact" target="_blank" class="footer-item-other" href="javascript:void(0)">商务合作</a>
        <a href="/contact" target="_blank" class="footer-item-other" href="javascript:void(0)">其他合作</a>
        <a href="/contact" target="_blank" class="footer-item-other" href="javascript:void(0)">售后支持</a>
        <div>
            <div>咨询电话：<span class="telphone">400-187-5678</span></div>
            <div class="footer-tip">周一至周五9:00-18:00       cqzd@ahcqzd.com</div>
        </div>
    </div>
</div>
<div class="bottom">
    <div>安徽传麒智达网络科技有限公司 | <a href="https://beian.miit.gov.cn" target="_blank">皖ICP备2025097171号</a>  <a href="http://xxcx.yjj.beijing.gov.cn/eportal/ui?pageId=763723&exampleId=21c63ac0ac424ccc84aedb5a68f15038" target="_blank" style="display:none;">互联网药品信息许可证：(京)-非经营性-2024-0036</a></div>
</div>

<style>
    .logos{
        width: 86px;
        height: 25px;
        display: block;
    }
    .logos img{
        width: 100%;
    }
    .footer{
        background: rgba(0, 0, 0, 1);
        height: 220px;
        width: 100%;
    }
    .footer-name span{
        display: inline-block;
        font-size: 18px;
        line-height: 27px;
        margin-left: 7px;
    }
    .footer-item-other{
       line-height: 27px;
    }
    .footer-item{
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        width: 1000px;
        margin: 0 auto;
        padding-top: 30px;
        font-size: 12px;
        line-height: 12px;
        color: #fff;
    }
    .footer-addr{
        margin-top: 14px;
    }

    .footer a{
        color: #fff;
    }
    .footer a:hover{
        color: #fff;
    }
    .telphone{
        font-size: 22px;
        line-height: 30px;
    }
    .footer-tip{
        font-size: 10px;
        color: rgba(136, 136, 136, 1);
        line-height: 10px;
        margin-top: 8px;
    }
    .related{
        width: 100%;
        height: 440px;
        background: url("<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
/static/static/wap/xtweb1/relate.png") no-repeat;
        background-size: cover;
        padding-top: 77px;
    }
    .related-con{
        width: 1000px;
        text-align: left;
        margin:0 auto;
    }
    .related-con .content-title{
        text-align: left;
        color: rgba(255, 255, 255, 1);
        margin-top: 20px;
    }
    .related-con .content-tips{
        font-size: 16px;
        line-height: 16px;
        margin-top: 30px;
        color: rgba(255, 255, 255, 1);
    }
    .related-button{
        margin-top:55px;
        color: #fff;
        border: 1px solid #fff;
        padding:16px 0px;
        font-size: 18px;
        line-height: 18px;
        width: 156px;
        text-align: center;
    }
    .related-button a{
        color: #fff;
    }
    .bottom{
        padding:20px 0px;
        text-align: center;
        font-size: 10px;
        line-height: 10px;
        color: rgba(136, 136, 136, 1);
        background: rgba(29, 30, 34, 1);
    }
    .bottom a{
        color: rgba(136, 136, 136, 1);
    }
    .bottom a:hover{
        color: rgba(136, 136, 136, 1);
    }
    .shengming{
        width: 1000px;
        height: 40px;
        margin: 0 auto;
        text-align: center;
        color: #fff;
        line-height: 70px;
        font-size: 16px;
    }
</style>
<?php echo '<script'; ?>
>
    function showlx()
    {
        $('.related-button').css('background','rgba(255, 255, 255, 0.1)')
    }
    function hidelx()
    {
        $('.related-button').css('background','none')
    }
<?php echo '</script'; ?>
>

<?php }
}
