@include('admin.layout.head')
<link rel="stylesheet" href="/static/plugs/lay-module/treetable-lay/treetable.css?v={$version}" media="all">
<style>
    .layui-btn:not(.layui-btn-lg ):not(.layui-btn-sm):not(.layui-btn-xs) {
        height: 34px;
        line-height: 34px;
        padding: 0 8px;
    }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">
        <table id="currentTable" class="layui-table layui-hide"
               data-auth-add="{{auths('system.newcate/add')}}"
               data-auth-edit="{{auths('system.newcate/edit')}}"
               data-auth-delete="{{auths('system.newcate/delete')}}"
               lay-filter="currentTable">
        </table>
    </div>
</div>

<script type="text/html" id="toolbar">
    <button class="layui-btn layui-btn-sm layuimini-btn-primary" data-treetable-refresh>
        <i class="fa fa-refresh"></i>
    </button>
    <button class="layui-btn layui-btn-normal layui-btn-sm {if !auths('system.newcate/add')}layui-hide{/if}"
            data-open="system.newcate/add" data-title="添加分类">
        <i class="fa fa-plus"></i> 添加
    </button>
    <button class="layui-btn layui-btn-sm layui-btn-danger {if !auths('system.newcate/delete')}layui-hide{/if}"
            data-url="system.newcate/delete" data-treetable-delete="currentTableRenderId">
        <i class="fa fa-trash-o"></i> 删除
    </button>
</script>

{{-- 行操作按钮模板（可按需在 JS 里引用 lay-event="edit|del"） --}}
<script type="text/html" id="rowBar">
    <button class="layui-btn layui-btn-xs {if !auths('system.newcate/edit')}layui-hide{/if}"
            data-open="system.newcate/edit?id=@{{ d.id }}" data-title="编辑分类">编辑</button>
    <button class="layui-btn layui-btn-danger layui-btn-xs {if !auths('system.newcate/delete')}layui-hide{/if}"
            data-action="delete" data-id="@{{ d.id }}">删除</button>
</script>

@include('admin.layout.foot')
