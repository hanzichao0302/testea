@include('admin.layout.head')
<div class="layuimini-container">
    <div class="layuimini-main">
        <form id="app-form" class="layui-form layuimini-form" method="post">
            <div class="layui-form-item">
                <label class="layui-form-label required">授权代码（左侧漂浮）</label>
                <div class="layui-input-block">
                    <textarea name="" style="height: 150px;"  placeholder=左侧浮窗" class="layui-textarea">{{ $leftcode }}}</textarea>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label required">授权代码（右侧漂浮）</label>
                <div class="layui-input-block">
                    <textarea name="" style="height: 150px;" placeholder=右侧浮窗" class="layui-textarea">{{ $rightcode }}}</textarea>
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label required">游戏名称</label>
                <div class="layui-input-block">
                    <input type="text" name="game_name" lay-verify="required" class="layui-input" value="{{ $row->game_name ?? '' }}">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">授权域名</label>
                <div class="layui-input-block">
                    <input type="text" name="licence_website" lay-verify="required" class="layui-input" value="{{ $row->licence_website ?? '' }}">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label required">授权等级</label>
                <div class="layui-input-block">
                    <select name="licence_level" lay-verify="required" lay-reqtext="请选择等级">
                        <option value="">授权等级</option>
                        @foreach($licence_levels as $k => $vo)
                            <option value="{{$k}}" @if($row->licence_level==$k) selected @endif>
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
                            <option value="{{$k}}" @if($row->licence_category==$k) selected @endif>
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
                    <input type="text" name="licence_version" lay-verify="required" class="layui-input" value="{{ $row->licence_version ?? '' }}">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">开始日期</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_startday" id="licence_startday" lay-verify="required" class="layui-input" value="{{ $row->licence_startday ?? '' }}">
                </div>
                <label class="layui-form-label required">结束日期</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_endday" id="licence_endday" lay-verify="required" class="layui-input" value="{{ $row->licence_endday ?? '' }}">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">授权编号</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_number" lay-verify="required" class="layui-input" value="{{ $row->licence_number ?? '' }}">
                </div>
                <label class="layui-form-label required">签发日期</label>
                <div class="layui-input-inline">
                    <input type="text" name="sign_date" id="sign_date" lay-verify="required" class="layui-input" value="{{ $row->sign_date ?? '' }}">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">合同编号</label>
                <div class="layui-input-inline">
                    <input type="text" name="contract_number" class="layui-input" value="{{ $row->contract_number ?? '' }}">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">公司名称</label>
                <div class="layui-input-inline">
                    <input type="text" name="company_name" class="layui-input" value="{{ $row->company_name ?? '' }}">
                </div>
                <label class="layui-form-label">授权主体</label>
                <div class="layui-input-inline">
                    <input type="text" name="licence_entity" class="layui-input" value="{{ $row->licence_entity ?? '' }}">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">联系人</label>
                <div class="layui-input-inline">
                    <input type="text" name="contact" class="layui-input" value="{{ $row->contact ?? '' }}">
                </div>
                <label class="layui-form-label">QQ</label>
                <div class="layui-input-inline">
                    <input type="text" name="qq" class="layui-input" value="{{ $row->qq ?? '' }}">
                </div>
                <label class="layui-form-label">电话</label>
                <div class="layui-input-inline">
                    <input type="text" name="mobile" class="layui-input" value="{{ $row->mobile ?? '' }}">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">地址</label>
                <div class="layui-input-inline" style="width:420px;">
                    <input type="text" name="address" class="layui-input" value="{{ $row->address ?? '' }}">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label required">状态</label>
                <div class="layui-input-block">
                    @php $st = (string)($row->status ?? '1'); @endphp
                    <input type="radio" name="status" value="1" title="显示" @if($st==='1') checked @endif>
                    <input type="radio" name="status" value="0" title="不显示" @if($st==='0') checked @endif>
                </div>
            </div>

            <div class="hr-line"></div>
            <div class="layui-form-item text-center">
                <!--
                <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit>保存</button>
                <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
                -->
            </div>
        </form>
    </div>
</div>

<script>
    layui.use(['laydate','jquery'], function(){
        var laydate = layui.laydate, $ = layui.$;
        laydate.render({ elem:'#licence_startday', type:'date', format:'yyyy-MM-dd' });
        laydate.render({ elem:'#licence_endday',   type:'date', format:'yyyy-MM-dd' });
        laydate.render({ elem:'#sign_date',        type:'date', format:'yyyy-MM-dd' });

        ['#licence_startday','#licence_endday','#sign_date'].forEach(function(sel){
            var el = document.querySelector(sel);
            if (el && el.value && el.value.length > 10) el.value = el.value.slice(0, 10);
        });

        /**
        ea.listen(function (data) { return data; }, function (res) {
            ea.msg.success(res.msg || '保存成功', function () {
                var index = parent.layer.getFrameIndex(window.name);
                parent.layer.close(index);
                if (window.parent.layui && window.parent.layui.table) {
                    window.parent.layui.table.reload('currentTableRenderId');
                }
            });
        });
         */
    });
</script>
@include('admin.layout.foot')
