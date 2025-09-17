<?php
/* Smarty version 4.5.6, created on 2025-09-11 17:32:38
  from '/opt/easyadmin/resources/views/front/notice.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68c29736018da4_36716949',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1d46f11f71b4bd879e0114ff83adbfc441c980d7' => 
    array (
      0 => '/opt/easyadmin/resources/views/front/notice.html',
      1 => 1757328020,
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
function content_68c29736018da4_36716949 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/opt/easyadmin/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
<html>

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
        margin: 10px auto 0px auto;
    }

    .pagination {
        display: flex;
        justify-content: center;
        margin-bottom: 100px;
    }

    .page-item {
        cursor: pointer;
        padding: 0 13px;
        background-color: #016BFD;
        color: #FFFFFF;
        height: 30px;
        border-radius: 6px;
        line-height: 30px;
        margin-right: 10px;
        font-size: 12px;
        font-weight: 400;
    }

    .page-item:hover {
        background-color: #1172fb;
        transform: scale(1.1);
    }


    .details-left img {
        width: 80%;
        margin: 0 auto;
    }
    .content{
        display: flex;
        flex-direction: column;
        width: 1000px;
        margin: 0 auto;
        padding-top: 60px;
    }
    .line{
        display: flex;
        flex-direction: row;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .line-img{
        width: 192px;
        border-radius: 10px;
        overflow: hidden;
    }
    .line-text{
        margin-left: 30px;
        display: flex;
        justify-content: center;
        flex-direction: column;
        width: 70%;
    }
    .line:hover {
        box-shadow: 5px 5px 15px  rgba(69, 115, 244, 0.15);
        background: #fff;
    }
    .content p{
        margin: 1em 0;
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
    .newslist-title{
        font-size: 26px;
        line-height: 30px;
        font-weight: bold;
        color: #3a3a3a;
    }
    .newslist-subtitle{
        color: rgba(75, 85, 99,1);
        font-size: 16px;
        line-height: 16px;
        margin-top: 15px;
        overflow: hidden;
        text-overflow: ellipsis;white-space: nowrap;
    }
    .new-date {
        font-size: 16px;line-height: 16px;color: #666;display: flex;justify-content: center;flex-direction: column;width: 15%;text-align: right;
    }
    .new-cover {
        width: 150px;height: 100px;
    }
</style>

<?php $_smarty_tpl->_subTemplateRender("file:./head.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
$_smarty_tpl->_subTemplateRender("file:./float-menu.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<body>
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

    <div class="content">
        <?php if (!empty($_smarty_tpl->tpl_vars['newsresult']->value)) {?>
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['newsresult']->value, 'item');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
            <div class="line">
                <div class="line-img"><a href="/news/detail/<?php echo $_smarty_tpl->tpl_vars['item']->value['id'];?>
" target="_blank"><img src="<?php echo $_smarty_tpl->tpl_vars['item']->value['cover_image'];?>
" class="new-cover"></a></div>
                <div class="line-text">
                    <a href="/news/detail/<?php echo $_smarty_tpl->tpl_vars['item']->value['id'];?>
" target="_blank"><div class="newslist-title"><?php echo $_smarty_tpl->tpl_vars['item']->value['title'];?>
</div></a>
                    <div class="newslist-subtitle"><?php echo $_smarty_tpl->tpl_vars['item']->value['subtitle'];?>
</div>
                </div>
                <div class="new-date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['item']->value['create_time'],"%Y-%m-%d");?>
</div>
            </div>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        <?php }?>
    </div>
    <div class="gallery-isotope"></div>
    <div class="post-navigation">
        <?php if ($_smarty_tpl->tpl_vars['pages']->value > 1) {?>
        <ul class="pagination">
                        <li class="page-item<?php if (!$_smarty_tpl->tpl_vars['has_prev']->value) {?> disabled<?php }?>">
                <a href="<?php echo $_smarty_tpl->tpl_vars['page_url']->value;?>
?page=1" style="color:#fff;display:block;">首页</a>
            </li>
            <li class="page-item<?php if (!$_smarty_tpl->tpl_vars['has_prev']->value) {?> disabled<?php }?>">
                <a href="<?php echo $_smarty_tpl->tpl_vars['page_url']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['prev_page']->value;?>
" style="color:#fff;display:block;">上一页</a>
            </li>

                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['page_list']->value, 'p');
$_smarty_tpl->tpl_vars['p']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['p']->value) {
$_smarty_tpl->tpl_vars['p']->do_else = false;
?>
            <li class="page-item<?php if ($_smarty_tpl->tpl_vars['p']->value == $_smarty_tpl->tpl_vars['page']->value) {?> active<?php }?>">
                <a href="<?php echo $_smarty_tpl->tpl_vars['page_url']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['p']->value;?>
" style="color:#fff;display:block;"><?php echo $_smarty_tpl->tpl_vars['p']->value;?>
</a>
            </li>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

                        <li class="page-item<?php if (!$_smarty_tpl->tpl_vars['has_next']->value) {?> disabled<?php }?>">
                <a href="<?php echo $_smarty_tpl->tpl_vars['page_url']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['next_page']->value;?>
" style="color:#fff;display:block;">下一页</a>
            </li>
            <li class="page-item<?php if ($_smarty_tpl->tpl_vars['page']->value == $_smarty_tpl->tpl_vars['pages']->value) {?> disabled<?php }?>">
                <a href="<?php echo $_smarty_tpl->tpl_vars['page_url']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['pages']->value;?>
" style="color:#fff;display:block;">尾页</a>
            </li>
        </ul>
        <?php }?>
    </div>
    <!--
    <div class="post-navigation">
        <ul class="pagination">
            <li class="page-item start">首页</li>
            <li class="page-item start">上一页</li>
            <li class="page-item">1</li>
            <li class="page-item">2</li>
            <li class="page-item end">下一页</li>
            <li class="page-item end">尾页</li>
        </ul>
    </div>
    -->
    <?php $_smarty_tpl->_subTemplateRender("file:./foot.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>

</html>

<?php echo '<script'; ?>
>

<?php echo '</script'; ?>
>

<?php }
}
