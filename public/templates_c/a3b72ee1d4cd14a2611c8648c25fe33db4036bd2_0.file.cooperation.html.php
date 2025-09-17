<?php
/* Smarty version 4.5.6, created on 2025-09-13 13:46:31
  from '/opt/easyadmin/resources/views/front/cooperation.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68c50537a6d615_32727708',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a3b72ee1d4cd14a2611c8648c25fe33db4036bd2' => 
    array (
      0 => '/opt/easyadmin/resources/views/front/cooperation.html',
      1 => 1757588315,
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
function content_68c50537a6d615_32727708 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/opt/easyadmin/vendor/smarty/smarty/libs/plugins/modifier.count.php','function'=>'smarty_modifier_count',),));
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
        width: 1200px;
        margin: 40px auto 44px auto;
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

    :root{
        /* 按你站点风格改这几个变量 */
        --brand: #0d6efd;
        --text: #222;
        --muted: #6b7280;
        --bg: #ffffff;
        --card: #f8fafc;
        --border: #e5e7eb;

        /* 顶部如果有固定头部（如 80px 高的 navbar），这里设置偏移 */
        --header-offset: 96px;

        /* 布局尺寸 */
        --toc-w: 240px;
        --content-max: 1000px;
        --gap: 24px;
        --radius: 10px;
        --shadow: 0 1px 2px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.06);
    }

    html { scroll-behavior: smooth; } /* 原生平滑滚动 */

    body{
        margin:0;
        color:var(--text);
        background:var(--bg);
        font: 16px/1.6 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Helvetica,Arial,"PingFang SC","Noto Sans CJK SC","Microsoft YaHei",sans-serif;
    }

    /* 容器：仅代表页面“中间部分” */
    .coop-wrap{
    // max-width: var(--content-max);
        margin-inline: auto;
        padding: 40px 20px;
        display: grid;
        grid-template-columns: minmax(200px, var(--toc-w)) 1fr;
        gap: var(--gap);
        width:1200px;
        // background-color: #88c4ca;
    }

    /* 左侧目录（锚点） */
    .toc{
        position: sticky;
        top: calc(var(--header-offset) + 16px); /* 贴住视口，避开头部 */
        align-self: start;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 12px;
        width: 200px;
    }
    .toc h3{
        margin: 6px 8px 8px;
        font-size: 14px;
        font-weight: 600;
        color: var(--muted);
        text-align: center;
    }
    .toc nav a{
        display: block;
        padding: 10px 12px;
        margin: 4px 0;
        border-radius: 8px;
        color: inherit;
        text-decoration: none;
        border: 1px solid transparent;
        text-align: center;
        font-size: 18px;
    }
    .toc nav a:hover{
        background: #f3f4f6;
    }
    .toc nav a[aria-current="true"]{
        background: rgba(13,110,253,.08);
        border-color: rgba(13,110,253,.25);
        color: var(--brand);
        font-weight: 600;
        position: relative;
        font-size: 18px;
    }
    .toc nav a[aria-current="true"]::before{
        content:"";
        position:absolute;
        left:-12px; top:8px; bottom:8px;
        width:4px; border-radius:4px;
        background: var(--brand);
        font-size: 18px;
    }
    .toc nav a[aria-current="true"],
    .toc nav a.is-active {
        background: rgba(13,110,253,.08);
        border-color: rgba(13,110,253,.25);
        color: var(--brand);
        font-weight: 600;
        position: relative;
        font-size: 18px;
    }

    /* 右侧内容区 */
    .content section{
        background: var(--card);
        border:1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 24px;
        margin-bottom: 20px;
        width: 900px;

        /* 防止跳转后标题被固定头部遮住 */
        scroll-margin-top: calc(var(--header-offset) + 20px);
    }
    .content h2{
        margin: 0 0 12px 0;
        font-size: 22px;
    }
    .content p{ margin: 10px 0; color:#374151; }
    .badge{
        display:inline-block; font-size:12px; padding:3px 8px; border-radius:999px;
        background:#eef2ff; color:#3730a3; border:1px solid #e0e7ff;
    }

    /* 移动端：目录收顶，横向滚动 */
    @media (max-width: 1000px){
        .coop-wrap{
            grid-template-columns: 1fr;
        }
        .toc{
            position: sticky;
            top: calc(var(--header-offset) + 8px);
            overflow:auto;
            white-space: nowrap;
            display: flex;
            gap: 8px;
            padding: 10px;
            text-align: center;
        }
        .toc h3{ display:none; }
        .toc nav{ display:flex; gap:8px; }
        .toc nav a{ white-space:nowrap; margin:0; }
        .toc nav a[aria-current="true"]::before{ display:none; text-align: center;}
    }

    /* 容器：固定卡片宽度，自动多列换行 */
    .flow-grid{
        display: flex;
        flex-wrap: wrap;
        /* 用负外边距抵消最后一列的右边距，让右侧对齐整齐 */
        margin-right: -50px;
    }

    /* 卡片：固定 180×70，内容垂直居中，左对齐 */
    .flow-card{
        width: 250px;
        height: 85px;
        background: #fff;
        border: 1px solid var(--border, #e5e7eb);
        border-radius: 8px;
        box-shadow: var(--shadow, 0 1px 2px rgba(0,0,0,.04));
        padding: 10px 12px;
        margin: 0 40px 20px 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;

        /* 视觉小优化：悬停与可点击状态 */
        transition: box-shadow .2s ease, transform .06s ease;
    }
    .flow-card:hover,
    .flow-card:focus-visible{
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
        background: rgba(42, 130, 228, 1);
        color: #fff;              /* 让所有文字继承为白色 */
        outline: none;            /* 去默认轮廓（可按需保留） */
    }
    .flow-card:active{
        transform: translateY(1px);
    }

    /* 两行文字的尺寸与样式 */
    .flow-card .l1{
        font-size: var(--flow-title-size);
        font-weight: 600;
        line-height: 1.2;
        word-break: break-all;   /* URL 长时自动换行 */
    }
    .flow-card .l2{
        margin-top: 4px;
        font-size: var(--flow-sub-size);
        line-height: 1.2;
        color: #4b5563; /* 略淡 */
    }
    .flow-card .l1,
    .flow-card .l2{
        display: block;   /* 让 text-align 生效更稳定 */
        width: 100%;      /* 多行换行时以卡片宽度为参照 */
        text-align: center;
        color: inherit;
        font-size: 14px;
    }

    .flow-card .card-link{
        display: flex;
        width: 100%;
        height: 100%;
        padding: 10px 12px;          /* 原先 .flow-card 的内边距挪到这里 */
        border-radius: inherit;
        flex-direction: column;
        justify-content: center;
        align-items: center;         /* 让 l1/l2 居中 */
        text-align: center;
        text-decoration: none;
        color: inherit;              /* 文字颜色跟随父级/状态 */
    }

    /* 悬停 & 键盘聚焦：蓝底白字（与你之前的交互一致） */
    .flow-card .card-link:hover,
    .flow-card .card-link:focus-visible{
        background: rgba(42,130,228,1);
        color: #fff;
        outline: none;
    }
</style>


<body>
    <?php $_smarty_tpl->_subTemplateRender("file:./head.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
    <!--
    <div class="main-top">
        <img src="<?php echo $_smarty_tpl->tpl_vars['bannerres']->value['banner'];?>
" style="width: 100%;">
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
        <main class="coop-wrap" id="cooperation">
            <!-- 左侧锚点目录 -->
            <aside class="toc" aria-label="授权类目">
                <h3>授权类目</h3>
                <nav id="tocNav">
                    <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['licenceGameList']->value)) {?>
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['licenceGameList']->value, 'cate', false, 'cid');
$_smarty_tpl->tpl_vars['cate']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cid']->value => $_smarty_tpl->tpl_vars['cate']->value) {
$_smarty_tpl->tpl_vars['cate']->do_else = false;
?>
                    <a href="#sec-<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['cid']->value, ENT_QUOTES, 'UTF-8', true);?>
"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['cate']->value['name'], ENT_QUOTES, 'UTF-8', true);?>
</a>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                    <?php }?>
                    <!--
                    <a href="#sec-2">资质要求</a>
                    <a href="#sec-3">支持与服务</a>
                    <a href="#sec-4">常见问答</a>
                    <a href="#sec-5">联系我们</a>
                    -->
                </nav>
            </aside>

            <!-- 右侧内容 -->
            <div class="content">
                <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['licenceGameList']->value)) {?>
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['licenceGameList']->value, 'cate', false, 'cid');
$_smarty_tpl->tpl_vars['cate']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cid']->value => $_smarty_tpl->tpl_vars['cate']->value) {
$_smarty_tpl->tpl_vars['cate']->do_else = false;
?>
                <section id="sec-<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['cid']->value, ENT_QUOTES, 'UTF-8', true);?>
">
                    <h2><?php echo htmlspecialchars((string)(($tmp = $_smarty_tpl->tpl_vars['cate']->value['name'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp), ENT_QUOTES, 'UTF-8', true);?>
 <span class="badge">金牌</span></h2>

                    <div class="flow-grid" role="list" aria-label="授权合作">
                        <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['cate']->value['list'])) {?>
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['cate']->value['list'], 'item');
$_smarty_tpl->tpl_vars['item']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['item']->value) {
$_smarty_tpl->tpl_vars['item']->do_else = false;
?>
                        <div class="flow-card" role="listitem">
                            <a class="card-link"
                               href="<?php echo (($tmp = $_smarty_tpl->tpl_vars['item']->value['licence_website'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="<?php echo htmlspecialchars((string)(($tmp = $_smarty_tpl->tpl_vars['item']->value['game_name'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp), ENT_QUOTES, 'UTF-8', true);?>
">
                                <span class="l1"><?php echo htmlspecialchars((string)(($tmp = $_smarty_tpl->tpl_vars['item']->value['licence_website'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp), ENT_QUOTES, 'UTF-8', true);?>
</span>
                                <span class="l2"><?php echo htmlspecialchars((string)(($tmp = $_smarty_tpl->tpl_vars['item']->value['game_name'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp), ENT_QUOTES, 'UTF-8', true);?>
</span>
                            </a>
                        </div>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                        <?php } else { ?>
                        <div class="flow-card" role="listitem" style="display: none;">
                            <span class="l2">暂无数据</span>
                        </div>
                        <?php }?>
                    </div>
                </section>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                <?php }?>

                <!--
                <section id="sec-3">
                    <h2>支持与服务</h2>
                    <p>技术、合规、运营支持等……</p>
                </section>

                <section id="sec-4">
                    <h2>常见问答</h2>
                    <p>FAQ 示例……</p>
                </section>

                <section id="sec-5">
                    <h2>联系我们</h2>
                    <p>联系邮箱、地址等……</p>
                </section>
                -->
            </div>
        </main>
    </div>
    <!--
    <div class="post-navigation">
        <ul class="pagination">
            <li class="page-item start" onclick="prev()">首页</li>
            <li class="page-item start" onclick="prev()">上一页</li>
            <li class="page-item" onclick="prev()">1</li>
            <li class="page-item" onclick="next()">2</li>
            <li class="page-item end" onclick="next()">下一页</li>
            <li class="page-item end" onclick="next()">尾页</li>
        </ul>
    </div>
    -->
    <div class="details-box">
    </div>
    <?php $_smarty_tpl->_subTemplateRender("file:./foot.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>

</html>

<?php echo '<script'; ?>
>
    (function(){
        const nav = document.querySelector('#tocNav');
        if (!nav) return;

        // 兼容 #id 和 /path#id 两种写法
        const links = [...nav.querySelectorAll('a[href*="#"]')];
        if (!links.length) return;

        const getHash = (href) => {
            const s = (href || '').toString();
            const i = s.indexOf('#');
            return (i >= 0) ? s.slice(i) : null; // 例如 '#sec-1'
        };

        // 收集右侧 section
        const sections = links
            .map(a => {
                const h = getHash(a.getAttribute('href'));
                return h ? document.querySelector(h) : null;
            })
            .filter(Boolean);

        // 自动识别右侧是否为独立滚动容器（如 .content 有滚动条）
        const content = document.querySelector('.content');
        const isScrollable = (el) => {
            if (!el) return false;
            const cs = getComputedStyle(el);
            const canScroll = /(auto|scroll)/.test(cs.overflowY);
            return canScroll && el.scrollHeight > el.clientHeight;
        };
        const scroller = isScrollable(content) ? content : window;

        // 顶部固定头部偏移（来自你的 CSS 变量）
        const headerOffsetPx = parseFloat(
            getComputedStyle(document.documentElement).getPropertyValue('--header-offset')
        ) || 0;

        function setActive(link){
            links.forEach(l => { l.classList.remove('is-active'); l.removeAttribute('aria-current'); });
            if (link){ link.classList.add('is-active'); link.setAttribute('aria-current', 'true'); }
        }

        function scrollToTarget(target){
            if (scroller === window){
                const top = target.getBoundingClientRect().top + window.pageYOffset - headerOffsetPx - 12;
                window.scrollTo({ top, behavior: 'smooth' });
            } else {
                // 独立容器内部滚动：按容器自身坐标计算
                const tRect = target.getBoundingClientRect();
                const sRect = scroller.getBoundingClientRect();
                const current = scroller.scrollTop;
                const top = (tRect.top - sRect.top) + current - 12; // 容器内通常无需 header 偏移
                scroller.scrollTo({ top, behavior: 'smooth' });
            }
        }

        // 点击：立刻高亮 + 平滑滚动 + 更新地址栏 hash
        links.forEach(a => {
            a.addEventListener('pointerdown', () => setActive(a)); // 立刻有视觉反馈
            a.addEventListener('click', (e) => {
                const hash = getHash(a.getAttribute('href'));
                const target = hash && document.querySelector(hash);
                if (!target) return; // 没找到对应 id，直接放过
                e.preventDefault();
                setActive(a);
                scrollToTarget(target);
                history.pushState(null, '', hash);
            });
        });

        // 浏览器前进/后退时，同步左侧高亮
        window.addEventListener('hashchange', () => {
            const link = links.find(l => getHash(l.getAttribute('href')) === location.hash);
            if (link) setActive(link);
        });

        // 初始：按 hash 或默认第一个
        window.addEventListener('load', () => {
            const init = links.find(l => getHash(l.getAttribute('href')) === location.hash) || links[0];
            if (init) setActive(init);
        });
    })();
<?php echo '</script'; ?>
>

<?php }
}
