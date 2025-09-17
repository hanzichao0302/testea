@include('admin.layout.head')
<style>
    .tips { color:#999; margin-left:10px; }
    .thumb { max-height:120px; border:1px solid #eee; border-radius:6px; padding:4px; {{ empty($row->banner ?? '') ? 'display:none;' : '' }} }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">
        <form id="app-form" class="layui-form layuimini-form" method="post">
            @csrf

            <div class="layui-form-item">
                <label class="layui-form-label required">位置</label>
                <div class="layui-input-block">
                    <select name="position" lay-verify="required" lay-reqtext="请选择位置">
                        <option value="">请选择位置</option>
                        @foreach($posList as $vo)
                            <option value="{{$vo['id']}}" @if(($row->position ?? 0) == $vo['id']) selected @endif>
                                {{ $vo['title'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">标题</label>
                <div class="layui-input-block">
                    <input type="text" name="title" class="layui-input" maxlength="255"
                           value="{{ $row->title ?? '' }}" placeholder="可选">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">副标题</label>
                <div class="layui-input-block">
                    <input type="text" name="subtitle" class="layui-input" maxlength="2000"
                           value="{{ $row->subtitle ?? '' }}" placeholder="可选">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label">跳转链接</label>
                <div class="layui-input-block">
                    <input type="text" name="link" class="layui-input" maxlength="1000"
                           value="{{ $row->link ?? '' }}" placeholder="https://... 可选">
                </div>
            </div>

            {{-- 图片上传 --}}
            <div class="layui-form-item">
                <label class="layui-form-label required">图片</label>
                <div class="layui-input-inline" style="width: 320px;">
                    <input type="text" name="banner" id="banner" class="layui-input" lay-verify="required"
                           value="{{ $row->banner ?? '' }}" placeholder="图片URL（上传后自动填充）">
                </div>
                <div class="layui-input-inline">
                    <button type="button" class="layui-btn" id="btnUploadBanner">
                        <i class="fa fa-upload"></i> 选择图片
                    </button>
                    <button type="button" class="layui-btn layui-btn-primary" id="btnClearBanner">清空</button>
                </div>
                <div class="layui-form-mid layui-word-aux tips">建议图片宽度 1920px。</div>
            </div>

            <div class="layui-form-item">
                <div class="layui-input-block">
                    <img id="bannerPreview" class="thumb" src="{{ $row->banner ?? '' }}" alt="预览">
                </div>
            </div>

            <div class="hr-line"></div>
            <div class="layui-form-item text-center">
                <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit>保存</button>
                <button type="reset"  class="layui-btn layui-btn-primary layui-btn-sm">重置</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var $ = layui.$, upload = layui.upload;

        upload.render({
            elem: '#btnUploadBanner',
            url: '{{ $adminUploadUrl }}',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            accept: 'images',
            exts: 'jpg|jpeg|png|gif|webp',
            size: 4096,
            data: { path: 'banner' },
            done: function (res) {
                var ok  = (res.code === 1 || res.code === 0 || res.status === 'success');
                var url = (res.data && (res.data.file || res.data.url || res.data.path)) || res.url || res.path || '';
                if (ok && url) {
                    $('#banner').val(url);
                    $('#bannerPreview').attr('src', url).show();
                    layer.msg('上传成功');
                } else {
                    layer.msg(res.msg || '上传失败', {icon: 2});
                }
            },
            error: function () { layer.msg('上传失败', {icon: 2}); }
        });

        $('#btnClearBanner').on('click', function () {
            $('#banner').val('');
            $('#bannerPreview').attr('src','').hide();
        });

        if (window.ea && typeof ea.listen === 'function') {
            ea.listen(function (data) { return data; }, function (res) {
                ea.msg.success(res.msg || '保存成功', function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    if (parent.$ && parent.$('#btnRefresh').length) parent.$('#btnRefresh').trigger('click');
                    else if (window.parent.layui && window.parent.layui.table) window.parent.layui.table.reload('currentTableRenderId');
                });
            });
        }
    })();
</script>

@include('admin.layout.foot')
