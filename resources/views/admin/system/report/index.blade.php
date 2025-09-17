@include('admin.layout.head')
<style>
    .layui-btn:not(.layui-btn-lg ):not(.layui-btn-sm):not(.layui-btn-xs) {
        height: 34px; line-height: 34px; padding: 0 8px;
    }
    .search-bar .layui-form-item { margin-bottom: 10px; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        {{-- 顶部筛选：关键词 / 举报类型 / 时间范围 --}}
        <div class="layui-form search-bar">
            <div class="layui-inline">
                <input class="layui-input" id="keyword" placeholder="姓名 / 联系方式 / 游戏名 / 平台">
            </div>
            <div class="layui-inline">
                <select id="report_type">
                    <option value="">举报类型</option>
                    @foreach($typeMap as $k=>$v)
                        <option value="{{$k}}">{{$v}}</option>
                    @endforeach
                </select>
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="date_range" placeholder="举报时间">
            </div>
            <div class="layui-inline">
                <button class="layui-btn layui-btn-sm" id="btnSearch"><i class="fa fa-search"></i> 搜索</button>
                <button class="layui-btn layui-btn-primary layui-btn-sm" id="btnReset">重置</button>
            </div>
        </div>

        {{-- 列表表格 --}}
        <table id="currentTable" class="layui-table layui-hide"
               data-auth-modify="{{ auths('system.report/modify') }}"
               lay-filter="currentTable"></table>

    </div>
</div>

{{-- 行操作栏 --}}
<script type="text/html" id="rowBar">
    <button class="layui-btn layui-btn-xs"
            data-open="system.report/detail?id=@{{ d.id }}" data-title="举报详情">查看</button>
</script>

{{-- 筛选参数构建 & 绑定事件 --}}
<script>
    (function () {
        var laydate = layui.laydate, table = layui.table, $ = layui.$;

        if (laydate) laydate.render({ elem: '#date_range', type: 'datetime', range: true });

        window.REPORT_BUILD_WHERE = function () {
            var filter = {}, op = {};
            var kw  = $('#keyword').val().trim();
            var rt  = $('#report_type').val();
            var dr  = $('#date_range').val();

            // 真实列（is_delete 默认 0）
            filter.is_delete = 0; op.is_delete = '=';

            if (rt) { filter.report_type = rt; op.report_type = '='; }

            return {
                filter: JSON.stringify(filter),
                op:     JSON.stringify(op),
                keyword: kw,
                date_range: dr
            };
        };

        $('#btnSearch').on('click', function () {
            table.reload('currentTableRenderId', { where: window.REPORT_BUILD_WHERE(), page: {curr:1} });
        });

        $('#btnReset').on('click', function () {
            $('#keyword').val(''); $('#report_type').val(''); $('#date_range').val('');
            table.reload('currentTableRenderId', { where: window.REPORT_BUILD_WHERE(), page: {curr:1} });
        });

        $('#btnRefresh').on('click', function () {
            layui.table.reload('currentTableRenderId');
        });
    })();
</script>

@include('admin.layout.foot')
