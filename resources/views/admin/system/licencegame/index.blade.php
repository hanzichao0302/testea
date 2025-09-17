@include('admin.layout.head')
<style>
    .layui-btn:not(.layui-btn-lg):not(.layui-btn-sm):not(.layui-btn-xs){
        height:34px;line-height:34px;padding:0 8px;
    }
    .search-bar .layui-form-item{margin-bottom:10px;}
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        <!-- 顶部搜索：游戏名称 / 联系人 / 电话 -->
        <div class="layui-form search-bar">
            <div class="layui-inline">
                <input class="layui-input" id="game_name" placeholder="按游戏名称搜索">
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="contact" placeholder="按联系人搜索">
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="mobile" placeholder="按电话搜索">
            </div>
            <div class="layui-inline">
                <button class="layui-btn layui-btn-sm" id="btnSearch"><i class="fa fa-search"></i> 搜索</button>
                <button class="layui-btn layui-btn-primary layui-btn-sm" id="btnReset">重置</button>
            </div>
        </div>

        <table id="currentTable" class="layui-table layui-hide"
               data-auth-add="{{auths('system.licencegame/add')}}"
               data-auth-edit="{{auths('system.licencegame/edit')}}"
               data-auth-delete="{{auths('system.licencegame/delete')}}"
               lay-filter="currentTable">
        </table>
    </div>
</div>

<script>
    // 由顶部三个输入框拼 where
    window.LICENCE_BUILD_WHERE = function() {
        var g = (document.getElementById('game_name')?.value || '').trim();
        var c = (document.getElementById('contact')?.value || '').trim();
        var m = (document.getElementById('mobile')?.value || '').trim();

        // 后端手动解析，这里直接把原值传过去即可
        return { game_name: g, contact: c, mobile: m };
    };

    (function () {
        var table = layui.table, $ = layui.$;
        $('#btnSearch').on('click', function () {
            table.reload('currentTableRenderId', { where: window.LICENCE_BUILD_WHERE(), page:{curr:1} });
        });
        $('#btnReset').on('click', function () {
            $('#game_name').val(''); $('#contact').val(''); $('#mobile').val('');
            table.reload('currentTableRenderId', { where: window.LICENCE_BUILD_WHERE(), page:{curr:1} });
        });
    })();

    // ea.table.listenSwitch({ filter: 'status', url: init.modify_url });
</script>

@include('admin.layout.foot')
