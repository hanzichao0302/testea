// public/admin/js/system/news.js
define(["jquery", "easy-admin"], function ($, ea) {

    var table  = layui.table;
    var laydate = layui.laydate;

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.news/index',
        add_url: 'system.news/add',
        delete_url: 'system.news/delete',
        edit_url: 'system.news/edit',
        modify_url: 'system.news/modify',
    };

    function cateNameById(id) {
        var map = window.CATE_MAP || {};
        return map[String(id)] || '';
    }

    return {
        index: function () {
            if (laydate && document.getElementById('publish_range')) {
                laydate.render({ elem: '#publish_range', type: 'datetime', range: true });
            }

            ea.table.render({
                init: init,
                url: ea.url(init.index_url),
                where: (window.NEWS_BUILD_WHERE ? window.NEWS_BUILD_WHERE() : {}),
                // 关掉内置筛选列/打印/导出
                defaultToolbar: [],
                // 顶部工具栏：只保留刷新（自定义“发布新闻”建议放到 Blade 顶部筛选区域里做一个按钮）
                toolbar: ['refresh'],
                search: false,
                cols: ea.table.formatCols([[
                    // 如需批量删除，请取消注释下一行
                    // {type: 'checkbox'},
                    {field: 'id', width: 80, title: 'ID', sort: true},
                    {field: 'title', minWidth: 220, title: '标题'},
                    {field: 'category_id', width: 140, title: '分类',
                        templet: function (d) { return cateNameById(d.category_id); }},
                    {field: 'top_weight', width: 110, title: '置顶权重', edit: 'text'},
                    {field: 'view_count', width: 110, title: '阅读量',   edit: 'text'},
                    {field: 'publish_time', width: 165, title: '发布时间'},
                    {field: 'update_time',  width: 165, title: '更新时间'},
                    {width: 180, title: '操作', templet: ea.table.tool, operat: [
                            [{
                                text: '编辑',
                                url: init.edit_url,
                                method: 'open',
                                auth: 'edit',
                                class: 'layui-btn layui-btn-xs layui-btn-success',
                            }],
                            'delete'
                        ]}
                ]], init),
                page: true,
                limit: 20,
                limits: [10, 20, 50, 100],
            });

            // ★ 如保留 'delete'，需要勾选列；否则建议删掉上面 operat 里的 'delete'
            $('body').on('click', '[data-table-delete]', function () {
                var tableId = $(this).attr('data-table-delete') || init.table_render_id;
                var url = ea.url($(this).attr('data-url') || init.delete_url);
                var checkStatus = table.checkStatus(tableId), data = checkStatus.data;
                if (data.length <= 0) { ea.msg.error('请勾选需要删除的数据'); return false; }
                var ids = data.map(function(v){ return v.id; });
                ea.msg.confirm('确定删除？', function () {
                    ea.request.post({ url: url, data: { id: ids } }, function (res) {
                        ea.msg.success(res.msg, function () {
                            layui.table.reload(init.table_render_id);
                        });
                    });
                });
                return false;
            });

            // 行内编辑：top_weight / view_count
            ea.table.listenEdit(init, 'currentTable', init.table_render_id, true);

            ea.listen();
        },

        // 新增页
        add: function () {
            if (laydate && document.getElementById('publish_time')) {
                laydate.render({ elem: '#publish_time', type: 'datetime' });
            }
            ea.listen(function (data) { return data; }, function (res) {
                var P = window.parent;
                var where = {};
                if (P && typeof P.NEWS_BUILD_WHERE === 'function') {
                    where = P.NEWS_BUILD_WHERE() || {};
                }
                ea.msg.success(res.msg || '保存成功', function () {
                    try {
                        if (P && P.layui && P.layui.table) {
                            P.layui.table.reload('currentTableRenderId', { where: where, page: { curr: 1 } });
                        }
                    } catch (e) { console.warn(e); }
                    try {
                        var index = P.layer.getFrameIndex(window.name);
                        P.layer.close(index);
                    } catch (e) {}
                });
            });
        },

        // 编辑页
        edit: function () {
            if (laydate && document.getElementById('publish_time')) {
                laydate.render({ elem: '#publish_time', type: 'datetime' });
            }
            ea.listen(function (data) { return data; }, function (res) {
                var P = window.parent;
                var where = {};
                if (P && typeof P.NEWS_BUILD_WHERE === 'function') {
                    where = P.NEWS_BUILD_WHERE() || {};
                }
                ea.msg.success(res.msg || '保存成功', function () {
                    try {
                        if (P && P.layui && P.layui.table) {
                            P.layui.table.reload('currentTableRenderId', { where: where, page: { curr: 1 } });
                        }
                    } catch (e) { console.warn(e); }
                    try {
                        var index = P.layer.getFrameIndex(window.name);
                        P.layer.close(index);
                    } catch (e) {}
                });
            });
        }
    };
});
