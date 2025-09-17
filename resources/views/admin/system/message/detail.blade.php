@include('admin.layout.head')
<style>
    .detail-wrap { padding: 10px 15px; }
    .detail-row { margin-bottom: 10px; }
    .detail-label { width: 110px; color: #666; display: inline-block; }
    .desc-box { background:#fafafa; padding:10px; border:1px solid #eee; border-radius:6px; }
</style>

<div class="layuimini-container">
    <div class="layuimini-main detail-wrap">

        <div class="detail-row"><span class="detail-label">姓名：</span>{{ e($row->nickname) }}</div>
        <div class="detail-row"><span class="detail-label">联系方式：</span>{{ e($row->contact) }}</div>
        <div class="detail-row"><span class="detail-label">邮箱：</span>{{ e($row->email) }}</div>
        <div class="detail-row"><span class="detail-label">QQ号：</span>{{ e($row->qq) }}</div>
        <div class="detail-row"><span class="detail-label">微信号：</span>{{ e($row->wechat) }}</div>
        <div class="detail-row"><span class="detail-label">创建时间：</span>{{ e($row->create_time) }}</div>

        <div class="detail-row">
            <span class="detail-label">留言内容：</span>
            <div class="desc-box">{!! nl2br(e($row->content)) !!}</div>
        </div>

    </div>
</div>

@include('admin.layout.foot')
