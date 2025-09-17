@include('admin.layout.head')
<style>
    .layui-btn:not(.layui-btn-lg):not(.layui-btn-sm):not(.layui-btn-xs){
        height:34px;line-height:34px;padding:0 8px;
    }
    .search-bar .layui-form-item{margin-bottom:10px;}
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        <div class="layui-form search-bar">
            <div class="layui-inline">
                <input class="layui-input" id="game_name" placeholder="按游戏名称搜索">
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
    // 组装 where（配合 Curd::index）
    window.LICENCE_BUILD_WHERE = function() {
        var el = document.getElementById('game_name');
        var kw = el ? (el.value || '').trim() : '';
        var filter = {}, op = {};
        if (kw) {
            // EasyAdmin 通用模糊匹配
            filter.game_name = kw;
            op.game_name = '%*%';
        }
        return { filter: JSON.stringify(filter), op: JSON.stringify(op) };
    };

    // 搜索/重置按钮只触发表格 reload
    (function(){
        var table = layui.table, $ = layui.$;
        $('#btnSearch').on('click', function () {
            table.reload('currentTableRenderId', {
                where: window.LICENCE_BUILD_WHERE(),
                page: {curr: 1}
            });
        });
        $('#btnReset').on('click', function () {
            $('#game_name').val('');
            table.reload('currentTableRenderId', {
                where: window.LICENCE_BUILD_WHERE(),
                page: {curr: 1}
            });
        });
    })();
</script>

@include('admin.layout.foot')
