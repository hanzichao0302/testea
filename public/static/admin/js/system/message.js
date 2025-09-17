define(["jquery", "easy-admin"], function ($, ea) {

    var table = layui.table;
    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.message/index',
        detail_url: 'system.message/detail',
        modify_url: 'system.message/modify',   // 处理状态修改
    };

    return {
        index: function () {
            ea.table.render({
                init: init,
                url: ea.url(init.index_url),
                where: (window.MESSAGE_BUILD_WHERE ? window.MESSAGE_BUILD_WHERE() : {}),
                // toolbar: ['refresh'],
                defaultToolbar: [],
                toolbar: ['refresh'],
                search: false,
                page: true,
                limit: 20,
                limits: [15, 30, 50, 100],
                cols: ea.table.formatCols([[
                    {type: 'checkbox'},
                    {field: 'id', width: 80, title: 'ID', sort: true},
                    {field: 'nickname', width: 140, title: '姓名'},
                    {field: 'contact', width: 160, title: '联系方式'},
                    {field: 'email', width: 180, title: '邮箱'},
                    {field: 'qq', width: 120, title: 'QQ号'},
                    {field: 'wechat', width: 120, title: '微信号'},
                    // 处理状态开关（自定义模板以设置文案）
                    {
                        field: 'is_processed',
                        width: 120,
                        title: '处理状态',
                        templet: function (d) {
                            var checked = String(d.is_processed) === '1' ? 'checked' : '';
                            return '<input type="checkbox" lay-skin="switch" lay-filter="is_processed" ' +
                                // ★ value 作为“行 ID”（适配你这版 listenSwitch）
                                'value="'+ d.id +'" ' +
                                // ★ 告诉后端改哪个字段
                                'data-field="is_processed" ' +
                                checked +
                                ' lay-text="已处理|未处理">';
                        }
                    },
                    {field: 'create_time', width: 170, title: '创建时间'},
                    {width: 100, title: '操作', templet: ea.table.tool, operat: [
                            [{
                                text: '查看',
                                url: init.detail_url,
                                method: 'open',
                                auth: 'detail',
                                class: 'layui-btn layui-btn-xs',
                            }]
                        ]},
                ]], init),
            });

            // 监听处理状态开关
            ea.table.listenSwitch({ filter: 'is_processed', url: init.modify_url });

            ea.listen();
        },

        detail: function () {
            ea.listen();
        }
    };
});
