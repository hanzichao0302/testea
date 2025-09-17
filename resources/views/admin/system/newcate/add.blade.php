@include('admin.layout.head')
<style>
    .layui-iconpicker-body.layui-iconpicker-body-page .hide { display: none; }
</style>
<link rel="stylesheet" href="/static/plugs/lay-module/autocomplete/autocomplete.css?v={$version}" media="all">

<div class="layuimini-container">
    <form id="app-form" class="layui-form layuimini-form">

        <div class="layui-form-item layui-row layui-col-xs12">
            <label class="layui-form-label required">上级分类</label>
            <div class="layui-input-block">
                <select name="pid">
                    <option value="0">顶级</option>
                    @foreach($pidMenuList as $vo)
                        <option value="{{$vo['id']}}">{{ html_entity_decode($vo['title']) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label required">分类名称</label>
            <div class="layui-input-block">
                <input type="text" name="name" class="layui-input" lay-verify="required"
                       lay-reqtext="请输入分类名称" placeholder="请输入分类名称" value="">
                <tip>填写分类名称。</tip>
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label">图标</label>
            <div class="layui-input-block">
                <input type="text" id="icon" name="icon" class="layui-input" placeholder="icon 类名或图片URL" value="">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label">排序</label>
            <div class="layui-input-block">
                <input type="number" name="position" lay-reqtext="排序不能为空" placeholder="请输入数字，越大越靠前"
                       value="0" class="layui-input">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label required">状态</label>
            <div class="layui-input-block">
                <input type="radio" name="status" value="1" title="启用" checked>
                <input type="radio" name="status" value="0" title="禁用">
            </div>
        </div>

        <div class="hr-line"></div>
        <div class="layui-form-item text-center">
            <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit>确认</button>
            <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
        </div>
    </form>
</div>

@include('admin.layout.foot')
