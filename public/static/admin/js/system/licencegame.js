define(["jquery", "easy-admin"], function ($, ea) {
    var table = layui.table;

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.licencegame/index',
        add_url: 'system.licencegame/add',
        delete_url: 'system.licencegame/delete',
        edit_url: 'system.licencegame/edit',
        modify_url: 'system.licencegame/modify',
        showcode: 'system.licencegame/showcode',
    };

    return {
        index: function () {
            ea.table.render({
                init: init,
                url: ea.url(init.index_url),
                where: (window.LICENCE_BUILD_WHERE ? window.LICENCE_BUILD_WHERE() : {}),
                defaultToolbar: [],          // 去掉 筛选/打印/导出
                toolbar: [
                    'refresh',
                    [{
                        text: '添加授权',
                        url: init.add_url,
                        method: 'open',
                        auth: 'add',
                        class: 'layui-btn layui-btn-normal layui-btn-sm'
                    }],
                    'delete'
                ],
                search: false,                // 顶部筛选由 Blade 提供
                cols: ea.table.formatCols([[
                    {type:'checkbox'},
                    {field:'id', width:80, title:'ID', sort:true},
                    {field:'game_name', minWidth:180, title:'游戏名称'},
                    // {field:'licence_website', minWidth:200, title:'授权网站'},
                    {field:'level_name', width:100, title:'授权级别'},
                    {field:'licence_number', width:190, title:'授权号'},
                    {field:'licence_startday', width:120, title:'开始日期'},
                    {field:'licence_endday', width:120, title:'结束日期'},
                    //{field:'licence_number', width:140, title:'授权编号'},
                    {field:'sign_date', width:120, title:'签发日期'},
                    {field:'contact', width:120, title:'联系人'},
                    {field:'mobile', width:130, title:'电话'},
                    {
                        field:'status', width:120, title:'状态',
                        templet: function (d) {
                            var checked = String(d.status) === '1' ? 'checked' : '';
                            return '<input type="checkbox" lay-skin="switch" lay-filter="status" ' +
                                'value="'+ d.id +'" data-field="status" '+ checked +
                                ' lay-text="显示|隐藏">';
                        }
                    },
                    {width:220, title:'操作', templet: ea.table.tool, operat: [
                            [{
                                text: '编辑',
                                url: init.edit_url,
                                method: 'open',
                                auth: 'edit',
                                class: 'layui-btn layui-btn-xs layui-btn-success',
                            }],
                            [{
                                text: '授权代码',
                                url: init.showcode,
                                method: 'open',
                                auth: 'showcode',
                                class: 'layui-btn layui-btn-xs layui-btn-success',
                            }],
                            'delete'
                        ]},
                ]], init),
                page: true,
                limit: 20,
                limits: [10, 20, 50, 100],
            });

            // 监听状态开关
            ea.table.listenSwitch({ filter: 'status', url: init.modify_url });

            ea.listen();
        },

        add: function () {
            ea.listen(function (data) { return data; }, function (res) {
                ea.msg.success(res.msg || '保存成功', function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    if (window.parent.layui && window.parent.layui.table) {
                        window.parent.layui.table.reload('currentTableRenderId');
                    }
                });
            });
        },

        edit: function () {
            ea.listen(function (data) { return data; }, function (res) {
                ea.msg.success(res.msg || '保存成功', function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    if (window.parent.layui && window.parent.layui.table) {
                        window.parent.layui.table.reload('currentTableRenderId');
                    }
                });
            });
        },
        showcode: function () {
            ea.listen(function (data) { return data; }, function (res) {
                ea.msg.success(res.msg || '保存成功', function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    if (window.parent.layui && window.parent.layui.table) {
                        window.parent.layui.table.reload('currentTableRenderId');
                    }
                });
            });
        }
    };
});
