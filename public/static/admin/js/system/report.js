define(["jquery", "easy-admin"], function ($, ea) {

    var table = layui.table;
    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.report/index',
        detail_url: 'system.report/detail',
        modify_url: 'system.report/modify',
    };

    return {
        index: function () {
            ea.table.render({
                init: init,
                url: ea.url(init.index_url),
                where: (window.REPORT_BUILD_WHERE ? window.REPORT_BUILD_WHERE() : {}),
                defaultToolbar: [],
                toolbar: ['refresh'],
                search: false,          // 筛选在 Blade 中
                cols: ea.table.formatCols([[
                    {type: 'checkbox'},
                    {field: 'id', width: 80, title: 'ID', sort: true},
                    {field: 'nickname', width: 140, title: '举报人'},
                    {field: 'contact', width: 160, title: '联系方式'},
                    {field: 'game_name', minWidth: 160, title: '游戏名称'},
                    {field: 'platform', minWidth: 140, title: '涉及平台'},
                    {field: 'report_type_text', width: 110, title: '类型'},
                    //{field: 'upload_count', width: 100, title: '证据数', templet: function(d){
                    //        return '<span class="layui-badge layui-bg-gray">'+ (d.upload_count||0) +'</span>';
                    //    }},
                    {
                        field: 'is_processed',
                        width: 120,
                        title: '处理状态',
                        templet: function (d) {
                            var checked = String(d.is_processed) === '1' ? 'checked' : '';
                            return '<input type="checkbox" lay-skin="switch" lay-filter="is_processed" ' +
                                'value="'+ d.id +'" data-field="is_processed" '+ checked +
                                ' lay-text="已处理|未处理">';
                        }
                    },
                    //{field: 'description_short', minWidth: 200, title: '描述'},
                    {field: 'create_time', width: 170, title: '举报时间'},
                    {width: 120, title: '操作', templet: ea.table.tool, operat: [
                            [{
                                text: '查看',
                                url: init.detail_url,
                                method: 'open',
                                auth: 'detail',
                                class: 'layui-btn layui-btn-xs',
                            }]
                        ]},
                ]], init),
                page: true,
                limit: 20,
                limits: [10, 20, 50, 100],
            });

            // ★ 监听处理状态开关（filter 用字段名）
            ea.table.listenSwitch({ filter: 'is_processed', url: init.modify_url });

            ea.listen();
        },

        // 详情页无需额外逻辑，这里留空
        detail: function () {
            ea.listen();
        }
    };
});
