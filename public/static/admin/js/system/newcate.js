define(["jquery", "easy-admin", "treetable", "iconPickerFa"], function ($, ea) {

    var table = layui.table,
        treetable = layui.treetable,
        iconPickerFa = layui.iconPickerFa;

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.newcate/index',
        add_url: 'system.newcate/add',
        delete_url: 'system.newcate/delete',
        edit_url: 'system.newcate/edit',
        modify_url: 'system.newcate/modify',
    };

    return {
        /** 列表页 */
        index: function () {

            var renderTable = function () {
                layer.load(2);
                treetable.render({
                    where: {limit: 9999},           // 一次取全量，树表一般不分页
                    treeColIndex: 1,                // 第几列缩进成树
                    treeSpid: 0,                    // 顶级 pid
                    homdPid: 99999999,              // 兼容你们 menu 的字段（可忽略）
                    treeIdName: 'id',
                    treePidName: 'pid',
                    url: ea.url(init.index_url),
                    elem: init.table_elem,
                    id: init.table_render_id,
                    toolbar: '#toolbar',
                    skin: 'line',
                    page: true,
                    limit: 20,
                    limits: [10, 20, 50, 100],

                    // 用 ea.table.formatCols 统一列模板能力（开关/操作等）
                    cols: ea.table.formatCols([[
                        {type: 'checkbox'},
                        {field: 'name', width: 300, title: '分类名称', align: 'left'},
                        {field: 'icon', width: 120, title: '图标', templet: ea.table.icon},
                        {field: 'status', width: 100, title: '状态', templet: ea.table.switch},  // filter: 'status'
                        {field: 'position', width: 100, title: '排序', edit: 'text'},
                        {
                            width: 220,
                            title: '操作',
                            templet: ea.table.tool,
                            operat: [
                                [{
                                    text: '添加下级',
                                    url: init.add_url,
                                    method: 'open',
                                    auth: 'add',
                                    class: 'layui-btn layui-btn-xs layui-btn-normal',
                                }, {
                                    text: '编辑',
                                    url: init.edit_url,
                                    method: 'open',
                                    auth: 'edit',
                                    class: 'layui-btn layui-btn-xs layui-btn-success',
                                }],
                                'delete' // 走 data-treetable-delete 批量或行删
                            ]
                        }
                    ]], init),
                    done: function () {
                        layer.closeAll('loading');
                    }
                });
            };

            renderTable();

            // 刷新树表
            $('body').on('click', '[data-treetable-refresh]', function () {
                renderTable();
            });

            // 批量删除（与 menu.js 完全一致）
            $('body').on('click', '[data-treetable-delete]', function () {
                var tableId = $(this).attr('data-treetable-delete'),
                    url = $(this).attr('data-url');
                tableId = tableId || init.table_render_id;
                url = url != undefined ? ea.url(url) : window.location.href;

                var checkStatus = table.checkStatus(tableId),
                    data = checkStatus.data;

                if (data.length <= 0) {
                    ea.msg.error('请勾选需要删除的数据');
                    return false;
                }
                var ids = [];
                $.each(data, function (i, v) {
                    ids.push(v.id);
                });

                ea.msg.confirm('确定删除？', function () {
                    ea.request.post({
                        url: url,
                        data: { id: ids },
                    }, function (res) {
                        ea.msg.success(res.msg, function () {
                            renderTable();
                        });
                    });
                });
                return false;
            });

            // 即时开关：status
            // 注意：列里用了 ea.table.switch，所以 filter 固定是 'status'
            ea.table.listenSwitch({ filter: 'status', url: init.modify_url });

            // 行内编辑：position
            // 第4个参数传 true，保持与 menu.js 一致（一般表示立即保存）
            ea.table.listenEdit(init, 'currentTable', init.table_render_id, true);

            ea.listen();
        },

        /** 新增页 */
        add: function () {
            // 图标选择器
            $(function () {
                iconPickerFa.render({
                    elem: '#icon',
                    url: PATH_CONFIG.iconLess,
                    limit: 12,
                    click: function (data) {
                        $('#icon').val('fa ' + data.icon);
                    },
                    success: function () {}
                });
            });

            // 表单提交回调（完全复用 menu.js 的回调写法）
            ea.listen(function (data) {
                return data; // 可在此做提交前的字段处理
            }, function (res) {
                ea.msg.success(res.msg, function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    parent.$('[data-treetable-refresh]').trigger("click");
                });
            });
        },

        /** 编辑页 */
        edit: function () {
            $(function () {
                iconPickerFa.render({
                    elem: '#icon',
                    url: PATH_CONFIG.iconLess,
                    limit: 12,
                    click: function (data) {
                        $('#icon').val('fa ' + data.icon);
                    },
                    success: function () {}
                });
            });

            ea.listen(function (data) {
                return data;
            }, function (res) {
                ea.msg.success(res.msg, function () {
                    var index = parent.layer.getFrameIndex(window.name);
                    parent.layer.close(index);
                    parent.$('[data-treetable-refresh]').trigger("click");
                });
            });
        }
    };
});
