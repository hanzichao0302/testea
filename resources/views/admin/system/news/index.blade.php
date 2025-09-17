@include('admin.layout.head')
<style>
    .layui-btn:not(.layui-btn-lg ):not(.layui-btn-sm):not(.layui-btn-xs) {
        height: 34px;
        line-height: 34px;
        padding: 0 8px;
    }
    .search-bar .layui-form-item { margin-bottom: 10px; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        <!-- 顶部筛选 -->
        <div class="layui-form search-bar">
            <div class="layui-inline">
                <input class="layui-input" id="keyword" placeholder="标题">
            </div>
            <div class="layui-inline">
                <select id="category_id">
                    <option value="">全部分类</option>
                    @foreach($cateList as $vo)
                        <option value="{{$vo['id']}}">{{ html_entity_decode($vo['title']) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="layui-inline">
                <select id="status">
                    <option value="">全部状态</option>
                    <option value="1">发布</option>
                    <option value="0">草稿</option>
                    <option value="-1">删除</option>
                </select>
            </div>
            <div class="layui-inline">
                <input class="layui-input" id="publish_range" placeholder="发布时间范围">
            </div>
            <div class="layui-inline">
                <button class="layui-btn layui-btn-sm" id="btnSearch"><i class="fa fa-search"></i> 搜索</button>
            </div>
        </div>

        <div class="layui-inline">
            <button class="layui-btn layui-btn-normal layui-btn-sm {if !auths('system.news/add')}layui-hide{/if}"
                    data-open="system.news/add" data-title="发布新闻">
                <i class="fa fa-plus"></i> 发布新闻
            </button>
        </div>

        <!-- 列表表格 -->
        <table id="currentTable" class="layui-table layui-hide"
               data-auth-add="{{auths('system.news/add')}}"
               data-auth-edit="{{auths('system.news/edit')}}"
               data-auth-delete="{{auths('system.news/delete')}}"
               lay-filter="currentTable">
        </table>
    </div>
</div>


<!-- 行操作 -->
<script type="text/html" id="rowBar">
    <button class="layui-btn layui-btn-xs {if !auths('system.news/edit')}layui-hide{/if}"
            data-open="system.news/edit?id=@{{ d.id }}" data-title="编辑">编辑</button>
    <button class="layui-btn layui-btn-danger layui-btn-xs {if !auths('system.news/delete')}layui-hide{/if}"
            data-action="delete" data-id="@{{ d.id }}">删除</button>
</script>

<script>
    // 分类下拉映射：{id: '分类名'}
    window.CATE_MAP = {
        @foreach($cateList as $vo)
        "{{ $vo['id'] }}": "{{ addslashes($vo['title']) }}",
        @endforeach
    };
</script>

@include('admin.layout.foot')
