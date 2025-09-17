@include('admin.layout.head')
<div class="layuimini-container">
    <div class="layuimini-main">
        <form id="app-form" class="layui-form layuimini-form" method="post">
            @csrf

            <div class="layui-form-item">
                <label class="layui-form-label required">游戏名称</label>
                <div class="layui-input-block">
                    <input type="text" name="game_name" lay-verify="required" lay-reqtext="请输入游戏名称" class="layui-input">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">游戏域名</label>
                <div class="layui-input-block">
                    <input type="text" name="licence_website" lay-verify="required" lay-reqtext="请输入授权网站" class="layui-input" placeholder="示例：https://xxx.com">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label required">授权等级</label>
                <div class="layui-input-block">
                    <select name="licence_level" lay-verify="required" lay-reqtext="请选择等级">
                        <option value="">授权等级</option>
                        @foreach($licence_levels as $k => $vo)
                            <option value="{{$k}}" @if(old('licence_level')==$k) selected @endif>
                                {{ html_entity_decode($vo) }}
                            </option>
                        @endforeach
                    </select>
                    <tip>选择授权等级。</tip>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label required">授权分类</label>
                <div class="layui-input-block">
                    <select name="licence_category" lay-verify="required" lay-reqtext="请选择分类">
                        <option value="">授权分类</option>
                        @foreach($licence_categories as $k => $vo)
                            <option value="{{$k}}" @if(old('licence_level')==$k) selected @endif>
                                {{ html_entity_decode($vo) }}
                            </option>
                        @endforeach
                    </select>
                    <tip>选择授权分类。</tip>
                </div>
            </div>


            <div class="layui-form-item">
                <label class="layui-form-label required">授权版本</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_version" lay-verify="required" lay-reqtext="请输入授权版本" class="layui-input" placeholder="如：v1.0">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">开始日期</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_startday" id="licence_startday" lay-verify="required" class="layui-input" placeholder="YYYY-MM-DD">
                </div>
                <label class="layui-form-label required">结束日期</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_endday" id="licence_endday" lay-verify="required" class="layui-input" placeholder="YYYY-MM-DD">
                </div>
            </div>

            <div class="layui-form-item">
                <!--
                <label class="layui-form-label required">授权编号</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_number" lay-verify="required" lay-reqtext="请输入授权编号" class="layui-input" placeholder="如：IP00001">
                </div>
                -->
                <label class="layui-form-label required">签发日期</label>
                <div class="layui-input-inline">
                    <input type="text" name="sign_date" id="sign_date" lay-verify="required" class="layui-input" placeholder="YYYY-MM-DD">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">合同编号</label>
                <div class="layui-input-inline">
                    <input type="text" name="contract_number" class="layui-input">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">公司名称</label>
                <div class="layui-input-inline">
                    <input type="text" name="company_name" class="layui-input">
                </div>
                <label class="layui-form-label">授权主体</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_entity" class="layui-input">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">联系人</label>
                <div class="layui-input-inline">
                    <input type="text" name="contact" class="layui-input">
                </div>
                <label class="layui-form-label">QQ</label>
                <div class="layui-input-inline">
                    <input type="text" name="qq" class="layui-input">
                </div>
                <label class="layui-form-label">电话</label>
                <div class="layui-input-inline">
                    <input type="text" name="mobile" class="layui-input">
                </div>
            </div>


            <div class="layui-form-item">
                <label class="layui-form-label">联系地址</label>
                <div class="layui-input-block">
                    <input type="text" name="address" class="layui-input">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">状态</label>
                <div class="layui-input-block">
                    <input type="radio" name="status" value="1" title="显示">
                    <input type="radio" name="status" value="0" title="不显示" checked>
                </div>
            </div>

            <div class="hr-line"></div>
            <div class="layui-form-item text-center">
                <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit>保存</button>
                <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
            </div>
        </form>
    </div>
</div>

<script>
    layui.use(['laydate','jquery'], function(){
        var laydate = layui.laydate, $ = layui.$;
        laydate.render({ elem:'#licence_startday', type:'date' });
        laydate.render({ elem:'#licence_endday',   type:'date' });
        laydate.render({ elem:'#sign_date',        type:'date' });

        if (window.ea && typeof ea.listen === 'function') {
            ea.listen(function (data) { return data; }, function (res) {
                ea.msg.success(res.msg || '保存成功', function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    if (window.parent.layui && window.parent.layui.table) {
                        window.parent.layui.table.reload('currentTableRenderId');
                    }
                });
            });
        }
    });
</script>
@include('admin.layout.foot')
