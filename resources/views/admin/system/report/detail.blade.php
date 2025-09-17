@include('admin.layout.head')
<style>
    .detail-wrap { padding: 10px 15px; }
    .detail-row { margin-bottom: 10px; }
    .detail-label { width: 110px; color: #666; display: inline-block; }
    .evi-list img { height: 90px; border:1px solid #eee; border-radius:6px; margin:6px 10px 0 0; padding:3px; cursor: zoom-in; }
    .desc-box { background:#fafafa; padding:10px; border:1px solid #eee; border-radius:6px; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main detail-wrap">

        <div class="detail-row"><span class="detail-label">举报人：</span>{{ e($row->nickname) }}</div>
        <div class="detail-row"><span class="detail-label">联系方式：</span>{{ e($row->contact) }}</div>
        <div class="detail-row"><span class="detail-label">游戏名称：</span>{{ e($row->game_name) }}</div>
        <div class="detail-row"><span class="detail-label">涉及平台：</span>{{ e($row->platform) }}</div>
        <div class="detail-row"><span class="detail-label">举报类型：</span>{{ e($typeText) }}</div>
        <div class="detail-row"><span class="detail-label">创建时间：</span>{{ e($row->create_time) }}</div>

        <div class="detail-row">
            <span class="detail-label">详细描述：</span>
            <div class="desc-box">{!! nl2br(e($row->description)) !!}</div>
        </div>

        <div class="detail-row">
            <span class="detail-label">证据图片：</span>
            @if(empty($evidences))
                <span>-</span>
            @else
                <div class="evi-list" id="evi-photos">
                    @foreach($evidences as $u)
                        <img src="{{ $u }}" alt="evidence">
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>

<script>
    (function () {
        var $ = layui.$, layer = layui.layer;
        // 简单预览：点击图片放大（可选：用 layer.photos）
        if (layer && $('#evi-photos img').length) {
            $('#evi-photos').on('click','img', function(){
                var src = $(this).attr('src');
                var photos = { "title": "证据预览", "data": [] };
                $('#evi-photos img').each(function(){ photos.data.push({src: $(this).attr('src')}); });
                layer.photos({ photos: photos, anim: 5 });
            });
        }
    })();
</script>

@include('admin.layout.foot')
