@include('admin.layout.head')

{{-- wangEditor v5 样式（本地优先，失败走 CDN） --}}
<link rel="stylesheet" href="/static/plugs/wangEditor/dist/style.css?v={{ $version }}"
      onerror="this.onerror=null;this.href='https://cdn.jsdelivr.net/npm/@wangeditor/editor@5.1.23/dist/css/style.css'">

{{-- wangEditor 脚本（本地 v5，加载失败则降级到 v4 CDN） --}}
<script src="/static/plugs/wangEditor/dist/index.js?v={{ $version }}"
        onerror="this.onerror=null;this.src='https://cdn.jsdelivr.net/npm/wangeditor@4.7.15/dist/wangEditor.min.js'"></script>

<style>
    .layui-btn:not(.layui-btn-lg ):not(.layui-btn-sm):not(.layui-btn-xs) {
        height: 34px; line-height: 34px; padding: 0 8px;
    }
    .layuimini-main { position: relative; }
    .layui-form-item .layui-input-inline.cover-ctrls { width: auto; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main">

        <form id="app-form" class="layui-form layuimini-form" method="post">
            @csrf

            {{-- 标题 --}}
            <div class="layui-form-item">
                <label class="layui-form-label required">标题</label>
                <div class="layui-input-block">
                    <input type="text" name="title" class="layui-input"
                           lay-verify="required" lay-reqtext="请输入标题"
                           placeholder="请输入新闻标题"
                           value="{{ $row->title ?? '' }}">
                    <tip>填写新闻标题。</tip>
                </div>
            </div>

            {{-- 副标题 --}}
            <div class="layui-form-item">
                <label class="layui-form-label">副标题</label>
                <div class="layui-input-block">
                    <input type="text" name="subtitle" class="layui-input"
                           placeholder="可选，副标题"
                           value="{{ $row->subtitle ?? '' }}">
                </div>
            </div>

            {{-- 分类 --}}
            <div class="layui-form-item">
                <label class="layui-form-label required">分类</label>
                <div class="layui-input-block">
                    <select name="category_id" lay-verify="required" lay-reqtext="请选择分类">
                        <option value="">请选择分类</option>
                        @foreach($cateList as $vo)
                            <option value="{{$vo['id']}}"
                                    @if(($row->category_id ?? 0) == $vo['id']) selected @endif>
                                {{ html_entity_decode($vo['title']) }}
                            </option>
                        @endforeach
                    </select>
                    <tip>选择新闻分类。</tip>
                </div>
            </div>

            {{-- 状态 --}}
            <div class="layui-form-item">
                <label class="layui-form-label required">状态</label>
                <div class="layui-input-block">
                    @php $st = (string)($row->status ?? '1'); @endphp
                    <input type="radio" name="status" value="1" title="发布" @if($st==='1') checked @endif>
                    <input type="radio" name="status" value="0" title="草稿" @if($st==='0') checked @endif>
                    <input type="radio" name="status" value="-1" title="删除" @if($st==='-1') checked @endif>
                </div>
            </div>

            {{-- 作者 / 来源 --}}
            <div class="layui-form-item">
                <label class="layui-form-label">作者</label>
                <div class="layui-input-inline" style="width:220px;">
                    <input type="text" name="author" class="layui-input" placeholder="作者"
                           value="{{ $row->author ?? '' }}">
                </div>
                <label class="layui-form-label">来源</label>
                <div class="layui-input-inline" style="width:220px;">
                    <input type="text" name="source" class="layui-input" placeholder="来源"
                           value="{{ $row->source ?? '' }}">
                </div>
            </div>

            {{-- 封面图：上传 + 预览 --}}
            <div class="layui-form-item">
                <label class="layui-form-label">封面图</label>
                <div class="layui-input-inline" style="width: 320px;">
                    <input type="text" name="cover_image" id="cover_image" class="layui-input"
                           placeholder="图片URL（上传后自动填充）"
                           value="{{ $row->cover_image ?? '' }}">
                </div>
                <div class="layui-input-inline cover-ctrls">
                    <button type="button" class="layui-btn" id="btnUploadCover">
                        <i class="fa fa-upload"></i> 选择图片
                    </button>
                    <button type="button" class="layui-btn layui-btn-primary" id="btnClearCover">清空</button>
                </div>
                <div class="layui-form-mid layui-word-aux">尺寸：150 x 100，支持jpg/png/gif，≤ 10MB。</div>
            </div>

            <div class="layui-form-item">
                <div class="layui-input-block">
                    <img id="coverPreview"
                         src="{{ $row->cover_image ?? '' }}"
                         alt="封面预览"
                         style="max-height:120px;border:1px solid #eee;padding:4px;border-radius:6px;{{ empty($row->cover_image ?? '') ? 'display:none;' : '' }}">
                </div>
            </div>

            {{-- 发布时间 / 置顶权重 / 阅读量 --}}
            <div class="layui-form-item">
                <label class="layui-form-label">发布时间</label>
                <div class="layui-input-inline" style="width:220px;">
                    <input type="text" name="publish_time" id="publish_time" class="layui-input"
                           placeholder="YYYY-MM-DD HH:mm:ss"
                           value="{{ $row->publish_time ?? '' }}">
                </div>
                <label class="layui-form-label">置顶权重</label>
                <div class="layui-input-inline" style="width:140px;">
                    <input type="number" name="top_weight" class="layui-input" placeholder="0"
                           value="{{ $row->top_weight ?? 0 }}">
                </div>
                <label class="layui-form-label">阅读量</label>
                <div class="layui-input-inline" style="width:140px;">
                    <input type="number" name="view_count" class="layui-input" placeholder="0"
                           value="{{ $row->view_count ?? 0 }}">
                </div>
            </div>

            {{-- 正文：富文本（v5 需要单独 toolbar 容器） --}}
            <div class="layui-form-item layui-form-text">
                <label class="layui-form-label required">正文</label>
                <div class="layui-input-block">
                    <div id="contentToolbar" style="border:1px solid #e6e6e6;border-bottom:0;border-radius:4px 4px 0 0;"></div>
                    <div id="contentEditor" style="border:1px solid #e6e6e6;border-radius:4px;"></div>
                    <textarea name="content" id="content" class="layui-textarea" style="display:none;">{!! $row->content ?? '' !!}</textarea>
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

{{-- 分类映射（若其它脚本需要） --}}
<script>
    window.CATE_MAP = {
        @foreach($cateList as $vo)
        "{{ $vo['id'] }}": @json($vo['title'])@if(! $loop->last),@endif
        @endforeach
    };
</script>

<script>
    (function () {
        var $ = layui.$, upload = layui.upload, laydate = layui.laydate;
        var UP_URL = '{{ $adminUploadUrl }}';
        var CSRF   = '{{ csrf_token() }}';

        // 封面图上传
        upload.render({
            elem: '#btnUploadCover',
            url: UP_URL,
            headers: {'X-CSRF-TOKEN': CSRF},
            accept: 'images',
            exts: 'jpg|jpeg|png|gif|webp',
            size: 10240,                                // KB（10MB；需要更大同步放开 Nginx/PHP/后端校验）
            data: { path: 'news/cover' },
            done: function (res) {
                var ok  = (res.code === 1 || res.code === 0 || res.status === 'success');
                var url = (res.data && (res.data.file || res.data.url || res.data.path)) || res.url || res.path || '';
                if (ok && url) {
                    $('#cover_image').val(url);
                    $('#coverPreview').attr('src', url).show();
                    layer.msg('上传成功');
                } else {
                    layer.msg(res.msg || '上传失败', {icon: 2});
                }
            },
            error: function () { layer.msg('上传失败', {icon: 2}); }
        });

        $('#btnClearCover').on('click', function () {
            $('#cover_image').val('');
            $('#coverPreview').attr('src', '').hide();
        });

        // 发布时间
        if (document.getElementById('publish_time') && laydate) {
            laydate.render({ elem: '#publish_time', type: 'datetime' });
        }

        // 富文本初始化：优先 v5，自适配 v4，失败降级 textarea
        (function initEditor() {
            var E = window.wangEditor || window.wangeditor;
            var initialHtml = document.getElementById('content') ? document.getElementById('content').value : '';

            // v5：有 createEditor
            if (E && typeof E.createEditor === 'function') {
                var editor = E.createEditor({
                    selector: '#contentEditor',
                    html: initialHtml || '',
                    config: {
                        placeholder: '请输入正文…',
                        MENU_CONF: {
                            uploadImage: {
                                maxFileSize: 2 * 1024 * 1024,     // 2MB（需要更大可改）
                                allowedFileTypes: ['image/*'],
                                async customUpload(file, insertFn) {
                                    var fd = new FormData();
                                    fd.append('file', file);
                                    fd.append('path', 'news/content');
                                    $.ajax({
                                        url: UP_URL,
                                        type: 'POST',
                                        headers: {'X-CSRF-TOKEN': CSRF},
                                        data: fd,
                                        processData: false,
                                        contentType: false,
                                        success: function (res) {
                                            var ok  = (res.code === 1 || res.code === 0 || res.status === 'success');
                                            var url = (res.data && (res.data.file || res.data.url || res.data.path)) || res.url || res.path || '';
                                            if (ok && url) insertFn(url);
                                            else layer.msg(res.msg || '上传失败', {icon: 2});
                                        },
                                        error: function () { layer.msg('上传失败', {icon: 2}); }
                                    });
                                }
                            }
                        }
                    }
                });
                E.createToolbar({
                    editor: editor,
                    selector: '#contentToolbar',
                });

                function syncV5(){ document.getElementById('content').value = editor.getHtml(); }
                syncV5();
                editor.on('change', syncV5);
                window.NEWS_EDITOR = editor;

                // v4：构造函数
            } else if (typeof E === 'function') {
                try {
                    var editor4 = new E('#contentEditor');
                    editor4.config.zIndex = 100;
                    editor4.config.placeholder = '请输入正文…';
                    editor4.config.height = 400;
                    editor4.config.uploadImgServer  = UP_URL;
                    editor4.config.uploadFileName   = 'file';
                    editor4.config.uploadImgHeaders = {'X-CSRF-TOKEN': CSRF};
                    editor4.config.uploadImgParams  = { path: 'news/content' };
                    editor4.config.uploadImgMaxSize = 2 * 1024 * 1024;
                    editor4.config.menus = [
                        'head','bold','italic','underline','strikeThrough','foreColor','backColor',
                        'link','list','justify','quote','image','table','code','undo','redo'
                    ];
                    editor4.config.onchange = function (html) {
                        document.getElementById('content').value = html;
                    };
                    editor4.create();
                    // v4 时隐藏 v5 预留的 toolbar，并恢复边框
                    $('#contentToolbar').hide();
                    $('#contentEditor').css({ borderTop: '1px solid #e6e6e6', borderRadius: '4px' });

                    document.getElementById('content').value = editor4.txt.html();
                    window.NEWS_EDITOR = editor4;
                } catch (e) {
                    console.warn('wangEditor v4 init failed', e);
                    $('#content').show(); $('#contentEditor').hide(); $('#contentToolbar').hide();
                }

                // 未加载：降级
            } else {
                console.warn('未检测到 wangEditor，降级 textarea');
                $('#content').show(); $('#contentEditor').hide(); $('#contentToolbar').hide();
            }

            // EasyAdmin 提交兜底同步
            if (window.ea && typeof ea.listen === 'function') {
                ea.listen(function (data) {
                    if (window.NEWS_EDITOR) {
                        if (typeof window.NEWS_EDITOR.getHtml === 'function') {
                            $('#content').val(window.NEWS_EDITOR.getHtml());     // v5
                        } else if (window.NEWS_EDITOR.txt) {
                            $('#content').val(window.NEWS_EDITOR.txt.html());    // v4
                        }
                    }
                    return data;
                }, function (res) {
                    ea.msg.success(res.msg || '保存成功', function () {
                        var index = parent.layer.getFrameIndex(window.name);
                        parent.layer.close(index);
                        if (parent.$ && parent.$('#btnRefresh').length) {
                            parent.$('#btnRefresh').trigger('click');
                        } else if (window.parent.layui && window.parent.layui.table) {
                            window.parent.layui.table.reload('currentTableRenderId');
                        }
                    });
                });
            }
        })();
    })();
</script>

@include('admin.layout.foot')
