@include('admin.layout.head')
<style>
    .layui-btn:not(.layui-btn-lg ):not(.layui-btn-sm):not(.layui-btn-xs) {
        height: 34px; line-height: 34px; padding: 0 8px;
    }
    .search-bar .layui-form-item { margin-bottom: 10px; }
    .thumb { height: 40px; border:1px solid #eee; border-radius:4px; padding:2px; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        {{-- 顶部筛选：仅位置 --}}
        <div class="layui-form search-bar">
            <div class="layui-inline">
                <select id="position">
                    <option value="">全部位置</option>
                    @foreach($posList as $vo)
                        <option value="{{$vo['id']}}">{{ $vo['title'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="layui-inline">
                <button class="layui-btn layui-btn-sm" id="btnSearch"><i class="fa fa-search"></i> 搜索</button>
                <button class="layui-btn layui-btn-primary layui-btn-sm" id="btnReset">重置</button>
            </div>
        </div>

        {{-- 列表表格 --}}
        <table id="currentTable" class="layui-table layui-hide"
               data-auth-add="{{ auths('system.banner/add') }}"
               data-auth-edit="{{ auths('system.banner/edit') }}"
               lay-filter="currentTable"></table>
    </div>
</div>

{{-- 工具栏仅刷新（用内置 refresh 按钮） --}}

{{-- 行操作 --}}
<script type="text/html" id="rowBar">
    <button class="layui-btn layui-btn-xs {if !auths('system.banner/edit')}layui-hide{/if}"
            data-open="system.banner/edit?id=@{{ d.id }}" data-title="编辑">编辑</button>
</script>

{{-- 位置映射（给前端展示用） --}}
<script>
    window.POS_MAP = @json($posMap ?? []);
</script>

{{-- 组装 where & 绑定按钮 --}}
<script>
    (function () {
        var table = layui.table, $ = layui.$;

        window.BANNER_BUILD_WHERE = function () {
            var filter = { is_delete: 0 }, op = { is_delete: '=' };
            var pos = $('#position').val();
            if (pos) { filter.position = pos; op.position = '='; }

            return { filter: JSON.stringify(filter), op: JSON.stringify(op) };
        };

        $('#btnSearch').on('click', function () {
            table.reload('currentTableRenderId', { where: window.BANNER_BUILD_WHERE(), page: {curr:1} });
        });
        $('#btnReset').on('click', function () {
            $('#position').val('');
            table.reload('currentTableRenderId', { where: window.BANNER_BUILD_WHERE(), page: {curr:1} });
        });
    })();
</script>

@include('admin.layout.foot')
