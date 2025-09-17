@include('admin.layout.head')
<style>
    .layui-btn:not(.layui-btn-lg ):not(.layui-btn-sm):not(.layui-btn-xs) {
        height: 34px; line-height: 34px; padding: 0 8px;
    }
    .search-bar .layui-form-item { margin-bottom: 10px; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        <div class="layui-form search-bar">
            <div class="layui-inline">
                <input class="layui-input" id="nickname" placeholder="姓名">
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="contact" placeholder="联系方式">
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="qq" placeholder="QQ号">
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="wechat" placeholder="微信号">
            </div>
            <div class="layui-inline">
                <button class="layui-btn layui-btn-sm" id="btnSearch"><i class="fa fa-search"></i> 搜索</button>
                <button class="layui-btn layui-btn-primary layui-btn-sm" id="btnReset">重置</button>
            </div>
        </div>

        {{-- 列表表格 --}}
        <table id="currentTable" class="layui-table layui-hide"
               data-auth-modify="{{ auths('system.message/modify') }}"
               lay-filter="currentTable"></table>

    </div>
</div>

<script type="text/html" id="rowBar">
    <button class="layui-btn layui-btn-xs"
            data-open="system.message/detail?id=@{{ d.id }}" data-title="留言详情">查看</button>
</script>

<script>
    (function () {
        var table = layui.table, $ = layui.$;

        window.MESSAGE_BUILD_WHERE = function () {
            var filter = { is_delete: 0 }, op = { is_delete: '=' };

            var v;
            v = $('#nickname').val().trim(); if (v) filter.nickname = v;  // LIKE
            v = $('#contact').val().trim();  if (v) filter.contact  = v;  // LIKE
            v = $('#qq').val().trim();       if (v) filter.qq       = v;  // LIKE
            v = $('#wechat').val().trim();   if (v) filter.wechat   = v;  // LIKE

            // 这里不写 op，buildTableParams() 会对这些字段用默认的 LIKE '%val%'
            return {
                filter: JSON.stringify(filter),
                op:     JSON.stringify(op)
            };
        };

        $('#btnSearch').on('click', function () {
            table.reload('currentTableRenderId', { where: window.MESSAGE_BUILD_WHERE(), page: {curr:1} });
        });

        $('#btnReset').on('click', function () {
            $('#nickname,#contact,#qq,#wechat').val('');
            table.reload('currentTableRenderId', { where: window.MESSAGE_BUILD_WHERE(), page: {curr:1} });
        });

        $('#btnRefresh').on('click', function () {
            layui.table.reload('currentTableRenderId');
        });
    })();
</script>
@include('admin.layout.foot')
