@include('admin.layout.head')
<div class="layuimini-container">
    <form id="app-form" class="layui-form layuimini-form">

        <div class="layui-form-item">
            <label class="layui-form-label required">游戏名称</label>
            <div class="layui-input-block">
                <input type="text" name="game_name" class="layui-input" lay-verify="required" value="{{ $row->game_name ?? '' }}">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label">授权网站</label>
            <div class="layui-input-block">
                <input type="text" name="licence_website" class="layui-input" value="{{ $row->licence_website ?? '' }}">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label">授权级别</label>
            <div class="layui-input-inline">
                <input type="text" name="licence_level" class="layui-input" value="{{ $row->licence_level ?? '' }}">
            </div>
            <label class="layui-form-label">授权版本</label>
            <div class="layui-input-inline">
                <input type="text" name="licence_version" class="layui-input" value="{{ $row->licence_version ?? '' }}">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label required">开始日期</label>
            <div class="layui-input-inline">
                <input type="text" name="licence_startday" id="licence_startday" class="layui-input" lay-verify="required" value="{{ $row->licence_startday ?? '' }}">
            </div>
            <label class="layui-form-label required">结束日期</label>
            <div class="layui-input-inline">
                <input type="text" name="licence_endday" id="licence_endday" class="layui-input" lay-verify="required" value="{{ $row->licence_endday ?? '' }}">
            </div>
            <label class="layui-form-label">签发日期</label>
            <div class="layui-input-inline">
                <input type="text" name="sign_date" id="sign_date" class="layui-input" value="{{ $row->sign_date ?? '' }}">
            </div>
        </div>

        <div class="layui-form-item">
            <label class="layui-form-label">授权编号</label>
            <div class="layui-input-block">
                <input type="text" name="licence_number" class="layui-input" value="{{ $row->licence_number ?? '' }}">
            </div>
        </div>

        <div class="hr-line"></div>
        <div class="layui-form-item text-center">
            <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit>保存</button>
            <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
        </div>
    </form>
</div>

<script>
    (function(){
        var laydate = layui.laydate;
        if(laydate){
            laydate.render({elem:'#licence_startday', type:'date'});
            laydate.render({elem:'#licence_endday',   type:'date'});
            laydate.render({elem:'#sign_date',        type:'date'});
        }
        if(window.ea && typeof ea.listen==='function'){
            ea.listen(function(data){ return data; }, function(res){
                ea.msg.success(res.msg || '保存成功', function(){
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    if(window.parent.layui && window.parent.layui.table){
                        window.parent.layui.table.reload('currentTableRenderId');
                    }
                });
            });
        }
    })();
</script>
@include('admin.layout.foot')
