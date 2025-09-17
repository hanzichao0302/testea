define(["jquery", "easy-admin"], function ($, ea) {

    var table = layui.table;

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.banner/index',
        add_url: 'system.banner/add',
        edit_url: 'system.banner/edit',
    };

    return {
        index: function () {
            ea.table.render({
                init: init,
                url: ea.url(init.index_url),
                where: (window.BANNER_BUILD_WHERE ? window.BANNER_BUILD_WHERE() : {}),
                defaultToolbar: [],      // 去掉筛选列/导出/打印
                toolbar: ['refresh', 'add'], // 仅刷新 + 新增
                search: false,           // 顶部筛选用 Blade 提供
                page: true,
                limit: 20,
                limits: [10, 20, 50, 100],
                cols: ea.table.formatCols([[
                    {type: 'checkbox'},
                    {field: 'id', width: 80, title: 'ID', sort: true},
                    {field: 'position_text', width: 110, title: '位置'},
                    {field: 'title', minWidth: 160, title: '标题'},
                    {field: 'subtitle', minWidth: 200, title: '副标题'},
                    {
                        field: 'link', minWidth: 180, title: '跳转链接', templet: function (d) {
                            if (!d.link) return '';
                            var esc = (d.link || '').replace(/"/g,'&quot;');
                            return '<a href="'+ esc +'" target="_blank">'+ esc +'</a>';
                        }
                    },
                    {
                        field: 'banner', width: 120, title: '图片', templet: function (d) {
                            if (!d.banner) return '';
                            var esc = (d.banner || '').replace(/"/g,'&quot;');
                            return '<img class="thumb" src="'+ esc +'" alt="banner">';
                        }
                    },
                    {field: 'create_time', width: 170, title: '创建时间', sort: true},
                    {
                        width: 120,
                        title: '操作',
                        templet: ea.table.tool,
                        operat: [[{
                            text: '编辑',
                            url: init.edit_url,
                            method: 'open',
                            auth: 'edit',
                            class: 'layui-btn layui-btn-xs'
                        }]]
                    }
                ]], init),
                done: function () {
                    // 保险移除 Layui 默认工具条(某些版本内部可能再加一次)
                    var $tool = $('.layui-table-tool');
                    $tool.find('[lay-event="LAYTABLE_COLS"],[lay-event="LAYTABLE_EXPORT"],[lay-event="LAYTABLE_PRINT"]').remove();
                }
            });

            ea.listen();
        },

        add: function () { ea.listen(); },
        edit: function () { ea.listen(); }
    };
});
