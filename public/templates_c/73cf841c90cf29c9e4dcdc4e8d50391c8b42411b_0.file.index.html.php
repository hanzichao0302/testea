<?php
/* Smarty version 4.5.6, created on 2025-09-17 10:04:54
  from '/opt/testea/easyadmin/resources/views/front/index.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_68ca1746c0af09_20525640',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '73cf841c90cf29c9e4dcdc4e8d50391c8b42411b' => 
    array (
      0 => '/opt/testea/easyadmin/resources/views/front/index.html',
      1 => 1758074391,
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
function content_68ca1746c0af09_20525640 (Smarty_Internal_Template $_smarty_tpl) {
?><html>

<style>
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
    .content{
        margin-top: 80px;
    }
    .analysis{
        background: rgba(247, 252, 254, 1);padding-top: 99px;margin-top: 100px;
    }
    .content-title{
        font-size: 30px;
        line-height: 30px;
        color: rgba(0, 0, 0, 1);
        text-align: center;
    }
    .content-text{
        font-size: 16px;
        line-height: 24px;
        color: rgba(104, 110, 122, 1);
        text-align: center;
        margin-top: 30px;
    }
    .content-img{
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        width: 1000px;
        margin: 48px auto 0px;
    }
    .zhuli{
        width: 100%;
        background: url('<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
/static/static/wap/xtweb1/zhuli.png') no-repeat;
        height: 900px;
        background-size: cover;
    }
    .zhuli-con{
        margin: 0 auto;
        width: 1000px;
        font-size: 30px;

        line-height: 30px;
        color: rgba(255, 255, 255, 1);
    }
    .zhuli-title{
        text-align: center;
        padding-top: 120px;
    }
    .zhuli-img{
        margin-top:105px;
        display: flex;
        padding:0px 40px;
        justify-content: space-between;
        flex-direction: row;
    }
    .zhuli-img img{
        width: 116px;
    }
	.zhuli-img a {
		padding-top: 32px;
		font-size: 24px;
		text-align: center;
		color: #fff;
	}
    .zhuli-line{
        height: 1px;
        background: rgba(255, 255, 255, 1);
        margin-top: 22px;
        position: relative;
    }
    .zhuli-line-act{
        background: rgba(255, 255, 255, 1);
        width: 200px;
        height: 4px;
        position: absolute;
        top: -4px;
        left: 0%;
    }
    .zhuti-desc{
        margin-top: 160px;
        text-align: left;
    }
    .zhuti-tip{
        width: 607px;
        font-size: 16px;
        line-height: 24px;
        margin-top: 30px;
    }
    .content-partner{
        width: 1000px;
        margin:54px auto 65px;
    }
    .content-partner img{
        width: 100%;
        margin-top: 34px;
    }

    .content-img-choose{
        width: 126px;
        margin-top: 26px;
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
    .analysis-img{
        width: 960px;
        padding-bottom: 14px;
    }
    .leftchoose-tips{
        font-size: 26px;
        line-height: 26px;
        color: rgba(255, 255, 255, 1);
        position: absolute;
        left: 30px;
        bottom: 11%;
    }
    html { scroll-behavior: smooth; }

	#authorization_document {
		width: 100%;
		height: 891px;
		background-color: #F8F8F8;
		/*background: linear-gradient(180deg, #FDF9F3 0%, #f7d1d2 100%);*/
	}
	#authorization_document_banner {
		margin-top: 60px;
		margin-bottom: -10px
	}

	#authorization_document_title {
		width: 120px;
		margin: 0 auto;
		padding-top: 80px;
		font-size: 26px;
		font-weight: 800;
		color: #000000;
	}
	#carousel {
		height: 566px;
		position: relative;
		z-index: 2;
		margin-top: 20px;
		transform-style: preserve-3d;
		perspective: 800px
	}
	#carousel img {
		position: absolute;
		left: 54%;
		top: 50%;
		margin-left: -252px;
		transition: transform .5s ease-in-out;
		box-shadow: 8px 8px 20px rgba(0, 0, 0, .2);
		cursor: pointer;
		width: 400px;
		height: 566px;
		border-radius: 10px;
		opacity: 0;
	}
    .about-us-p {
        letter-spacing: -0.01em;
        line-height: 20px;
        text-indent: 2em;
        margin-bottom: 10px;
        --tw-text-opacity: 1;
        color: rgba(0,0,0,var(--tw-text-opacity));
        font-weight: 400;
        font-size:14px;
    }
    .about-us-des {
        width: 1164px;
        height: 150px;
        position: absolute;
        top:360px;margin-left: 13px;
        --tw-shadow:0 10px 15px -3px rgba(0, 0, 0, 0.1),0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --tw-bg-opacity:1;
        box-shadow: var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow);
        padding: 1rem;
        background-color: rgba(255,255,255,var(--tw-bg-opacity));
        grid-template-columns: repeat(3,minmax(0,1fr));
        display: grid;
    }
    .about-us-create {
        text-align: center;
        padding: 1rem;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        display: flex;
    }
    .about-us-create-one{
        font-size: 39px;
        font-weight: 500;
        color: rgba(42, 130, 228, 1);
        line-height: 2rem;

    }
    .about-us-create-two {
        color: rgba(42, 130, 228, 1);
        margin-top: 21px;
        font-size: 24px;
        letter-spacing: 0;
        line-height: 1.25rem;
        font-weight: 400;
    }

</style>

<body>
<?php $_smarty_tpl->_subTemplateRender("file:./head.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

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
<section style="padding: 50px 0 110px 0;">
    <div style="width: 1400px;margin-top: 100px;position: relative;margin: 0 auto;display: flex;">
        <div style="padding: 1rem;width: 60%">
            <div style="width: 100px;margin-left: 36px;margin-bottom: 33px;">
                <div style="font-size: 24px;color: rgba(42, 130, 228, 1);letter-spacing: 0;line-height: 1.5;font-weight: 500;">关于我们</div>
                <div style="width: 40px;height:2px;background-color: rgba(42, 130, 228, 1);margin-left: 26px;"></div>
                <div style="font-size: 14px;color:rgba(42, 130, 228, 1);letter-spacing: 0.3em;line-height: 1.5;font-weight: 400;">About Us</div>
            </div>
            <div style="width: 836px;height: 240px;border-radius: 20px;padding: 1rem;--tw-shadow:0 10px 15px -3px rgba(0, 0, 0, 0.1),0 4px 6px -2px rgba(0, 0, 0, 0.05);box-shadow: var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow);">
                <p class="about-us-p">经传奇IP授权RENAISSANCE INVESTMENT MANAGEMENT LIMITED （以下简称 RENAISSANCE Ltd.）有权在中国大陆地区独占性地对授权作品的简体中文版网络客户端游戏进行开发、发行、运营和广告宣传并基于授权作品开发、运营、管理相关衍生游戏等，针对授权作品的侵权游戏及侵权方,RENAISSANCE Ltd.有权采取必要的措施，并有权将前述权利分授权给第三人。授权方福建扑满信息技术有限公司经RENAISSANCE Ltd.授权，且经传奇IP确认，获得上述权利，且有权将上述权利分授权给第三人。</p>
                <p class="about-us-p">2021年5月5日，福建扑满信息技术有限公司将部分权利分授权给予安徽鑫昱网络信息咨询有限公司。</p>
                <p class="about-us-p">鑫昱的众多业务都与客户互联网业务的发展息息相关，成为受客户信赖和喜爱的诚信企业，是我们不变的愿景。我们致力于提供优质、安全的产品和服务，主动发掘客户的潜在需求；我们以开放的方式激励更多人参与创新，将新技术与卓越的商业模式相结合，不断创造出动人心弦的惊喜；我们高度重视客户体验和他们的意见，不断完善客户关系管理体系，与客户共同成长，并将这一过程视为成就卓越的价值所在。</p>
            </div>
        </div>
        <div style="border-radius: 20px;width: 430px;height: 480px;background: url(/static/front/images/about-back.jpg) no-repeat center / auto 100%;margin-top: 25px;position: absolute;left: 1018px;">
        </div>
        <div class="about-us-des">
            <div class="about-us-create">
                <p class="about-us-create-one">2021年</p>
                <p class="about-us-create-two">企业成立于</p>
            </div>
            <div class="about-us-create">
                <p class="about-us-create-one">1000<span style="color: #C04848">+</span></p>
                <p class="about-us-create-two">维权案例</p>
            </div>
            <div class="about-us-create">
                <p class="about-us-create-one">80<span style="color: #C04848">+</span></p>
                <p class="about-us-create-two">战略合作律所与机构</p>
            </div>
        </div>
    </div>
</section>

<div id="authorization_document">
    <div id="authorization_document_title">
        <span>授权文件</span>
    </div>
    <div id="authorization_document_banner">
        <div id="carousel">
            <img src="http://www.ahxyol.com/uploads/20241115/9dbdf8bc4e9284f7cfe1ec664dcae2e1.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/9dbdf8bc4e9284f7cfe1ec664dcae2e1.png">
            <img src="http://www.ahxyol.com/uploads/20241115/9b95ed067246a75acd770821370d5910.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/9b95ed067246a75acd770821370d5910.png">
            <img src="http://www.ahxyol.com/uploads/20241115/cde5a2f080a5db2ee9e4e2f37244a18b.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/cde5a2f080a5db2ee9e4e2f37244a18b.png">
            <img src="http://www.ahxyol.com/uploads/20241115/6e599df4341b4180cfd47f4d9af6039f.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/6e599df4341b4180cfd47f4d9af6039f.png">
            <img src="http://www.ahxyol.com/uploads/20241115/640b1c6309d5bee58b9228bc555fd264.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/640b1c6309d5bee58b9228bc555fd264.png">
            <img src="http://www.ahxyol.com/uploads/20241115/7771495d6cc72a139b03613cbe166419.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/7771495d6cc72a139b03613cbe166419.png">
            <img src="http://www.ahxyol.com/uploads/20241115/59290324380231a9b391bb4e25087aec.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/59290324380231a9b391bb4e25087aec.png">
            <img src="http://www.ahxyol.com/uploads/20241115/1cc759a35c98c3b1ac31ded069b2c189.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/1cc759a35c98c3b1ac31ded069b2c189.png">
            <img src="http://www.ahxyol.com/uploads/20241115/f53f2bfbc02511add98245a8d16f10cf.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/f53f2bfbc02511add98245a8d16f10cf.png">
            <img src="http://www.ahxyol.com/uploads/20241115/202b79811c1a954f0320cb2bc572a83c.png" onclick="onTan(this)" title="" alt="" data-url="http://www.ahxyol.com/uploads/20241115/202b79811c1a954f0320cb2bc572a83c.png">
        </div>
    </div>
</div>

<div class="content" style="margin-bottom:50px;display:none;">
    <div class="content-title">游戏+AI</div>
    <div class="content-text">游戏也成为AI理想的训练场，用于测试强化学习等算法。游戏与AI的结合，正推动双方共同进化。</div>
    <div class="content-img">
        <div class="relative leftchoose">
            <img style="width:634px;" src="https://i1.douguo.com/upload/banner/1718959823.png"/>
            <div class="leftchoose-tips">智能电视</div>
        </div>
        <div  class="relative rightchoose">
            <img style="width:340px;" src="https://i1.douguo.com//upload/banner/1718959899.png"/>
            <div class="leftchoose-tips">游戏内容赋能</div>
        </div>
    </div>
</div>
<div class="content  analysis" style="display:none;">
    <div class="content-title">AI数据平台</div>
    <div class="content-text">基于人工智能技术的系统，旨在提供个性化的游戏服务。它通过综合考虑用户特征、偏好和游戏需求，生成
        <br>适合用户的游戏定量的规划方案。系统利用娱乐成分信息处理和科学信息处理，分析游戏中的娱乐性，并生成游戏
        <br>成分，并根据用户特征提供诊断报告，帮助用户实现健康娱乐目标。</div>
    <div class="content-img analysis-img">
        <img class="pic" src="<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
/static/static/wap/xtweb1/aidata.png"/>
    </div>
</div>
<div class="zhuli">
    <div class="zhuli-con">
        <div class="zhuli-title">业务范围</div>
        <div class="zhuli-img">
            <a href="javascript:void(0)" onmouseover="zhuli(1)"><img src="/static/front/images/cqzd_zhuli1.png"/>产品授权</a>
            <a href="javascript:void(0)" onmouseover="zhuli(2)"><img src="/static/front/images/cqzd_zhuli2.png"/>开区授权</a>
            <a href="javascript:void(0)" onmouseover="zhuli(3)"><img src="/static/front/images/cqzd_zhuli3.png"/>广告授权</a>
        </div>
        <div class="zhuli-line">
            <div class="zhuli-line-act"></div>
        </div>
        <div class="zhuti-desc">产品授权</div>
        <div class="zhuti-tip">致力于提供优质、安全的产品。</div>
    </div>
</div>
<div  class="content" style="margin-top: 100px;display:none;">
    <div class="content-title">众多企业选择</div>
    <div class="content-partner">
        <img src="<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
/static/static/wap/xtweb1/partner1.png"/>
    </div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:./foot.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>

<?php echo '<script'; ?>
 type="text/javascript" src="http://www.ahxyol.com/assets/xy_new/js/slider.js"><?php echo '</script'; ?>
>
</html>

<?php echo '<script'; ?>
>

    $(function () {
        $('#carousel').carousel({
            curDisplay: 0, //默认索引
            autoPlay: true, //是否自动播放
            interval: 3000 //间隔时间
        });

        $('.ct:gt(0)').hide();   //内容大于0的隐藏    gt(0) 大于0

        var bt = $('#new_centre_content ul li');

        bt.hover(function () {

            $(this).addClass('off').siblings().removeClass('off');   //当前元素添加class 同级元素移除class
        });
        bt.click(function () {

            $(this).addClass('on').siblings().removeClass();

            //将标题的索引跟内容索引联系起来
            var content_index = bt.index(this);
            //内容切换
            $('.ct').eq(bt.index(this)).show()
                .siblings().hide();


        });

    });

    function onTan(item) {
        var imgHtml = '<img src="' + $(item).attr('src') + '" alt="" style="width: 630px;height: 860px;margin: 0 auto">';
        // console.log(imgHtml);

        layer.open({
            type: 1,
            shade: 0.8,
            offset: 'auto',
            area: ['35%', '100%'],  // area: [width + 'px',height+'px']  //原图显示
            shadeClose: true,
            scrollbar: false,
            title: "图片预览", //不显示标题
            content: imgHtml, //捕获的元素，注意：最好该指定的元素要存放在body最外层，否则可能被其它的相对元素所影响
            cancel: function () {
                //layer.msg('捕获就是从页面已经存在的元素上，包裹layer的结构', { time: 5000, icon: 6 });
            }
        });
    }


<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
>
    var i1 = "<?php echo $_smarty_tpl->tpl_vars['i1']->value;?>
"
    $('.leftchoose').hover(
        function(){
            $(".leftchoose .leftchoose-tips").append('<img src="'+i1+'/static/static/wap/xtweb1/choose.png" class="content-img-choose"/>')
        },
        function(){
            $(".content-img-choose").remove();
        }
    )
    $('.rightchoose').hover(
        function(){
            $(".rightchoose .leftchoose-tips").append('<img src="'+i1+'/static/static/wap/xtweb1/choose.png" class="content-img-choose"/>')
        },
        function(){
            $(".content-img-choose").remove();
        }
    )
    function zhuli(type)
    {
        if(type==2){
            $('.zhuli-line-act').css('left', '40%');
            $('.zhuti-desc').html('开区授权')
            $('.zhuti-tip').html('新技术与卓越的商业模式结合。')

        }else if(type==3){
            $('.zhuli-line-act').css('left', '80%');
            $('.zhuti-desc').html('广告授权代理')
            $('.zhuti-tip').html('高度重视客户的体验与意见。')
        }else{
            $('.zhuli-line-act').css('left', '0%');
            $('.zhuti-desc').html('产品授权')
            $('.zhuti-tip').html('致力于提供优质、安全的产品。')
        }

    }
<?php echo '</script'; ?>
>

<?php }
}
