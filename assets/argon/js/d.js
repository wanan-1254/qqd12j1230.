function gbtcc() {
    setTimeout(function(){
        $('#exampleModal').modal('hide');
    },1000);
}
function userset(user,qq) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('用户信息');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">用户名</label>' +
        '    <input type="text" class="form-control form-control-sm" value="'+user+'" disabled>\n' +
        '</div>' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">联系QQ</label>' +
        '    <input type="text" id="qq" class="form-control form-control-sm" value="'+qq+'">\n' +
        '</div>' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">登录密码</label>' +
        '    <input type="text" id="pass" class="form-control form-control-sm" placeholder="不修改为空即可"> \n' +
        '</div>'+
        '<div class="text-center"><button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">放 弃</button><button type="button" onclick="setuser()" class="btn btn-primary btn-sm">修 改</button></div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function ckwz(id) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_newtext',
            id: id
        },
        success: function (a) {
            if(a.code == 0){
                $('#exampleModalLabel').html('公告详情');
                $('#modal-body').html(a.text);
                $('#exampleModal').modal({backdrop:false});
            } else {
                notify("ni ni-bell-55","文章内容",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","文章内容","连接服务器失败！","danger","top","right");
        }
    });
}
function Logout() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "logout"
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "注销登录",
                    message: "退出成功，请稍后..."
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    window.location = "/index.php?mod=login"
                }, 2500);
            } else {
                notify("ni ni-bell-55","注销登录",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","注销登录","连接服务器失败！","danger","top","right");
        }
    });
}
function setuser() {
    var qq = $('#qq').val();
    var pass = $('#pass').val();
    // if(pass == "" || pass == null){
    //     $('#exampleModal').modal('hide')
    //     return;
    // }
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "setuser",
            pass: pass,
            qq: qq
        },
        success: function (a) {
            swal.close(jz);
            gbtcc();
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "用户设置",
                    message: "保存成功，请稍后..."
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                if(!(pass == "" || pass == null)){
                    setTimeout(function() {
                        window.location = "/index.php?mod=login"
                    }, 2500);
                }
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                notify("ni ni-bell-55","用户设置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            gbtcc();
            notify("ni ni-bell-55","用户设置","连接服务器失败！","danger","top","right");
        }
    });
}
function gbtcc() {
    setTimeout(function(){
        $('#exampleModal').modal('hide');
    },1000);
}
function fy(t) {
    if(t == 1){
        notify("ni ni-bell-55","数据列表","当前页面已经是首页","warning","top","right");
    } else if (t == 2){
        notify("ni ni-bell-55","数据列表","当前页面已经是尾页","warning","top","right");
    }
}
function yelist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_ye',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="yelist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="yelist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.t == 1){
                        lx = '收入';
                        lxc = 'success';
                    } else if(item.t == 2){
                        lx = '支出';
                        lxc = 'danger';
                    } else {
                        lx = '未知';
                        lxc = 'danger';
                    }

                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-'+lxc+'"></i><span class="status">'+lx+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info" style="font-weight: 600;">'+item.c3+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui" style="font-weight: 600;">'+item.c1+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.c2+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        item.msg+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });

            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function yhyelist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_yhye',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="yhyelist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="yhyelist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.t == 1){
                        lx = '收入';
                        lxc = 'success';
                    } else if(item.t == 2){
                        lx = '支出';
                        lxc = 'danger';
                    } else {
                        lx = '未知';
                        lxc = 'danger';
                    }

                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-'+lxc+'"></i><span class="status">'+lx+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">['+item.uid+']</span> - <span class="text-success">'+item.user+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info" style="font-weight: 600;">'+item.c3+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui" style="font-weight: 600;">'+item.c1+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.c2+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        item.msg+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });

            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function kmlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_km',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="kmlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="kmlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        css = 'success';
                        zt = '<span class="badge badge-pill badge-'+css+'">未使用</span>';
                        syz = '<span class="text-hui">-</span>';
                    } else if(item.zt == 2){
                        css = 'danger';
                        zt = '<span class="badge badge-pill badge-'+css+'">已使用</span>';
                        syz = '用户：<span class="text-info" style="font-weight: 600;">'+item.syz+'</span><br>QQ：<span class="text-danger" style="font-weight: 600;">'+item.syq+'</span>';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <div class="checklist-item checklist-item-'+css+'">\n' +
                        '            <div class="checklist-info">\n' +
                        '                <h5 class="checklist-title mb-0">'+item.km+'</h5>\n' +
                        '                <span class="text-hui">'+item.lx+'</span>\n' +
                        '            </div>\n' +
                        '        </div>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">['+item.uid+']</span> - <span class="text-success">'+item.user+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        syz+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.scsj+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.sysj+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        zt+
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <button class="btn btn-sm btn-danger" type="button" onclick="kmdel('+item.id+','+a.page+',\'1\')">\n' +
                        '             <span class="btn-inner--icon"><i class="ni ni-basket"></i></span>\n' +
                        '         </button>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function kmdel(id,page,t) {
    if(t == 1){
        var jz = swal({
            title: "请稍后...",
            showConfirmButton: !1
        });
        $.ajax({
            url: './api.php',
            type: 'POST',
            dataType: 'json',
            data: {
                mod: "admin_del_km",
                t: 1,
                id: id
            },
            success: function (a) {
                swal.close(jz);
                if(a.code == 0){
                    notify("ni ni-bell-55","删除卡密",a.msg,"success","top","right");
                    kmlist(page);
                } else {
                    notify("ni ni-bell-55","删除卡密",a.msg,"danger","top","right");
                }
            },
            error:function (){
                swal.close(jz);
                notify("ni ni-bell-55","删除卡密","连接服务器失败！","danger","top","right");
            }
        });
    } else if (t == 2){
        Swal.fire({
            title: "你确定？",
            text: "将会清空站点所有已使用的卡密记录!",
            type: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonClass: "btn btn-danger",
            confirmButtonText: "确定",
            cancelButtonClass: "btn btn-secondary",
            cancelButtonText: "取消"
        }).then((isConfirm) => {
            try {
                if (isConfirm.value) {
                    var jz = swal({
                        title: "请稍后...",
                        showConfirmButton: !1
                    });
                    $.ajax({
                        url: './api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            mod: "admin_del_km",
                            t: 2
                        },
                        success: function (a) {
                            swal.close(jz);
                            if(a.code == 0){
                                notify("ni ni-bell-55","删除卡密",a.msg,"success","top","right");
                                kmlist(1);
                            } else {
                                notify("ni ni-bell-55","删除卡密",a.msg,"danger","top","right");
                            }
                        },
                        error:function (){
                            swal.close(jz);
                            notify("ni ni-bell-55","删除卡密","连接服务器失败！","danger","top","right");
                        }
                    });
                }
                else {

                }
            } catch (e) {

            }
        });
    }
}
function dgjllist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_dgjl',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="dgjllist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="dgjllist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td style="padding-right: 0rem;">\n' +
                        '        <img alt="图片占位符" src="http://q1.qlogo.cn/g?b=qq&amp;nk='+item.qq+'&amp;s=640" class="avatar rounded-circle qqtx">\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <font class="text-muted" style="font-size: 12px;">'+item.nick+'</font><br>\n' +
                        '            <font class="font-weight-bold text-primary" style="font-size: 14px;">'+item.qq+'</font>\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">['+item.uid+']</span> - <span class="text-success">'+item.user+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.msg+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <button class="btn btn-sm btn-danger" type="button" onclick="qqjldel('+item.id+','+a.page+',\'1\')">\n' +
                        '             <span class="btn-inner--icon"><i class="ni ni-basket"></i></span>\n' +
                        '         </button>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function qqjldel(id,page,t) {
    if(t == 1){
        var jz = swal({
            title: "请稍后...",
            showConfirmButton: !1
        });
        $.ajax({
            url: './api.php',
            type: 'POST',
            dataType: 'json',
            data: {
                mod: "admin_del_dgjl",
                t: 1,
                id: id
            },
            success: function (a) {
                swal.close(jz);
                if(a.code == 0){
                    notify("ni ni-bell-55","删除记录",a.msg,"success","top","right");
                    dgjllist(page);
                } else {
                    notify("ni ni-bell-55","删除记录",a.msg,"danger","top","right");
                }
            },
            error:function (){
                swal.close(jz);
                notify("ni ni-bell-55","删除记录","连接服务器失败！","danger","top","right");
            }
        });
    } else if (t == 2){
        Swal.fire({
            title: "你确定？",
            text: "将会清空站点所有的挂机记录吗!",
            type: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonClass: "btn btn-danger",
            confirmButtonText: "确定",
            cancelButtonClass: "btn btn-secondary",
            cancelButtonText: "取消"
        }).then((isConfirm) => {
            try {
                if (isConfirm.value) {
                    var jz = swal({
                        title: "请稍后...",
                        showConfirmButton: !1
                    });
                    $.ajax({
                        url: './api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            mod: "admin_del_dgjl",
                            t: 2
                        },
                        success: function (a) {
                            swal.close(jz);
                            if(a.code == 0){
                                notify("ni ni-bell-55","删除记录",a.msg,"success","top","right");
                                dgjllist(1);
                            } else {
                                notify("ni ni-bell-55","删除记录",a.msg,"danger","top","right");
                            }
                        },
                        error:function (){
                            swal.close(jz);
                            notify("ni ni-bell-55","删除记录","连接服务器失败！","danger","top","right");
                        }
                    });
                }
                else {

                }
            } catch (e) {

            }
        });
    }
}
function ddjllist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_dd',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="ddjllist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="ddjllist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.t == 1){
                        zf = '微信';
                        zfc = 'success';
                    } else if(item.t == 2){
                        zf = '支付宝';
                        zfc = 'info';
                    } else if(item.t == 3){
                        zf = 'QQ钱包';
                        zfc = 'warning';
                    }
                    if(item.zt == 1){
                        zt = '交易失败';
                        ztc = 'warning';
                    } else if(item.zt == 2){
                        zt = '交易成功';
                        ztc = 'success';
                    } else {
                        zt = '未知错误';
                        ztc = 'danger';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td style="padding-right: 0rem;">\n' +
                        '        <span class="text-hui">['+item.uid+']</span> - <span class="text-success">'+item.user+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <a href="javascript:;" class="font-weight-bold">'+item.ddh+'</a>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-'+zfc+'"></i>\n' +
                        '            <span class="status">'+zf+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.price+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <span class="badge badge-pill badge-'+ztc+'">'+zt+'</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function newlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_new',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="newlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="newlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        zt = '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'1\',\''+item.id+'\')"></span></label>';
                    }else{
                        zt = '<label class="custom-toggle"><input type="checkbox" ><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'1\',\''+item.id+'\')"></span></label>';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <i class="fa fa-circle text-success" style="vertical-align: middle;margin-top: -3px;"></i> <font class="font-weight-bold text-primary" style="font-size: 15px;">'+item.t+'</font>\n' +
                        '        </p>\n' +
                        '        <font class="text-hui" style="font-size: 12px;"><xmp style="width: 400px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;margin-bottom: 0;">'+item.text+'</xmp></font>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td id="new_'+item.id+'">\n' +
                                 zt+
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <button class="btn btn-sm btn-outline-primary" type="button" onclick="$.pjax({ url: \'/admin.php?mod=add_new&m_id='+item.id+'\', container: \'#panel\' });">\n' +
                        '             <span class=""><i class="fa fa-edit"></i></span>\n' +
                        '         </button>\n' +
                        '         <button class="btn btn-sm btn-outline-danger" type="button" onclick="newdel(\'1\',\''+item.id+'\')">\n' +
                        '             <span class=""><i class="fa fa-trash-o"></i></span>\n' +
                        '         </button>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function newalist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_newa',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="newalist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="newalist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        zt = '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'2\',\''+item.id+'\')"></span></label>';
                    }else{
                        zt = '<label class="custom-toggle"><input type="checkbox" ><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'2\',\''+item.id+'\')"></span></label>';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <i class="fa fa-circle text-success" style="vertical-align: middle;margin-top: -3px;"></i> <font class="font-weight-bold text-primary" style="font-size: 15px;">'+item.t+'</font>\n' +
                        '        </p>\n' +
                        '        <font class="text-hui" style="font-size: 12px;"><xmp style="width: 400px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;margin-bottom: 0;">'+item.text+'</xmp></font>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td id="new_'+item.id+'">\n' +
                        zt+
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <button class="btn btn-sm btn-outline-primary" type="button" onclick="$.pjax({ url: \'/admin.php?mod=add_new&m_type=2&m_id='+item.id+'\', container: \'#panel\' });">\n' +
                        '             <span class=""><i class="fa fa-edit"></i></span>\n' +
                        '         </button>\n' +
                        '         <button class="btn btn-sm btn-outline-danger" type="button" onclick="newdel(\'2\',\''+item.id+'\')">\n' +
                        '             <span class=""><i class="fa fa-trash-o"></i></span>\n' +
                        '         </button>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function newsetxs(t,id){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_setxs_new",
            t: t,
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                notify("ni ni-bell-55","公告设置",a.msg,"success","top","right");
                $("#new_"+a.id).html(a.html);
            } else {
                notify("ni ni-bell-55","公告设置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","公告设置","连接服务器失败！","danger","top","right");
        }
    });
}
function addnew(t){
    if(t == 2){
        $.pjax({ url: '/admin.php?mod=add_new&m_type=2', container: '#panel' });
    }else{
        $.pjax({ url: '/admin.php?mod=add_new', container: '#panel' });
    }
}
function newdel(t,id){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_del_new",
            t: t,
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "公告操作",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1500);
            } else {
                notify("ni ni-bell-55","公告操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","公告操作","连接服务器失败！","danger","top","right");
        }
    });
}
function userlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_user',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="userlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="userlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.daili == 1){
                        daili = '<span class="badge badge-pill badge-secondary">注册用户</span>';
                    } else if(item.daili == 2){
                        daili = '<span class="badge badge-pill badge-primary">青铜代理</span>';
                    } else if(item.daili == 3){
                        daili = '<span class="badge badge-pill badge-warning">白银代理</span>';
                    } else if(item.daili == 4){
                        daili = '<span class="badge badge-pill badge-info">平台代理</span>';
                    } else {
                        daili = '<span class="badge badge-pill badge-danger">未 知</span>';
                    }
                    if(item.zt == 1){
                        zt = '<span class="badge badge-pill badge-success">正 常</span>';
                    } else if(item.zt == 2){
                        zt = '<span class="badge badge-pill badge-danger">封 禁</span>';
                    } else {
                        zt = '<span class="badge badge-pill badge-danger">未 知</span>';
                    }
                    if(item.smzt == 1){
                        smzt = '<span class="badge badge-pill badge-danger">未实名</span>';
                    } else if(item.smzt == 2){
                        smzt = '<span class="badge badge-pill badge-success">已实名</span>';
                    } else {
                        smzt = '<span class="badge badge-pill badge-danger">未 知</span>';
                    }
                    if(item.sjh == null || item.sjh == ""){
                        sjh = '<span class="badge badge-pill badge-danger">未绑定</span>';
                    }else{
                        sjh = '<span class="text-hui">'+item.sjh+'</span>';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td style="padding-right: 0rem;">\n' +
                        '        <img alt="图片占位符" src="http://q1.qlogo.cn/g?b=qq&amp;nk='+item.qq+'&amp;s=640" class="avatar rounded-circle qqtx">\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <font class="text-muted" style="font-size: 12px;">'+item.id+'</font><br>\n' +
                        '            <font class="font-weight-bold text-primary" style="font-size: 14px;">'+item.user+'</font>\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger">'+item.qq+'</span>\n' +
                        '    </td>\n' +
                        // '    <td>\n' +
                        //          sjh+
                        // '    </td>\n' +
                        '    <td class="text-hui text-sms">\n' +
                        '        <span class="text-info">'+item.price+'</span> 元<br>累计：'+item.leiji+' 元\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                                 daili+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                                 zt+
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <button class="btn btn-sm btn-outline-primary" type="button" onclick="usersets('+item.id+','+a.page+')">\n' +
                        '             <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>\n' +
                        '         </button>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function usersets(id,page) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_list_userset",
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                if(a.daili == 1){
                    daili = '<span class="badge badge-pill badge-secondary">注册用户</span>';
                } else if(a.daili == 2){
                    daili = '<span class="badge badge-pill badge-primary">青铜代理</span>';
                } else if(a.daili == 3){
                    daili = '<span class="badge badge-pill badge-warning">白银代理</span>';
                } else if(a.daili == 4){
                    daili = '<span class="badge badge-pill badge-info">钻石代理</span>';
                } else {
                    daili = '<span class="badge badge-pill badge-danger">未知</span>';
                }
                if(a.zt == 1){
                    zt = '<span class="badge badge-pill badge-success">正 常</span>';
                }  else if(a.zt == 2){
                    zt = '<span class="badge badge-pill badge-danger">禁止登录</span>';
                } else {
                    zt = '<span class="badge badge-pill badge-danger">未知状态</span>';
                }
                $("#modal-body").removeAttr("style");
                $('#exampleModalLabel').html('用户信息 - '+a.user+'');
                $('#modal-body').html('' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-tags text-info" style="margin-right: 15px;"></i>账号UID：<span class="text-danger">'+a.uid+'</span>\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-drivers-license-o text-info" style="margin-right: 13px;"></i>用户名：<span class="text-danger">'+a.user+'</span>\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-qq text-info" style="margin-right: 15px;"></i>绑定QQ：<span class="text-danger">'+a.qq+'</span>\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-qq text-info" style="margin-right: 15px;"></i>挂机数量：<span class="text-primary">'+a.gjsl+'</span> 个\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-money text-info" style="margin-right: 14px;"></i>账户余额：<span class="text-primary">'+a.price+'</span> 元\n' +
                    '        <span style="position: absolute;right: 25px;margin-top: -1px;">\n' +
                    '            <button type="button" onclick="htczyhye(\''+a.uid+'\',\'1\',\''+page+'\')" class="btn btn-outline-primary btn-sm">加款</button>\n' +
                    '            <button type="button" onclick="htczyhye(\''+a.uid+'\',\'2\',\''+page+'\')" class="btn btn-outline-primary btn-sm">扣除</button>\n' +
                    '        </span>\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-gg text-info" style="margin-right: 13px;"></i>累计充值：<span class="text-primary">'+a.leiji+'</span> 元\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-expand text-info" style="margin-right: 18px;"></i>代理等级：'+daili+'\n' +
                    '        <span style="position: absolute;right: 25px;margin-top: -1px;">\n' +
                    '            <button type="button" onclick="htktdl(\''+a.uid+'\',\''+page+'\')" class="btn btn-outline-primary btn-sm">开通</button>\n' +
                    '        </span>\n' +
                    '    </p><hr style="margin-top: 10px;margin-bottom: 10px;border: 0;border-top: 1px dashed #dee5e7;">\n' +
                    '    <p style="margin-bottom: 0rem;">\n' +
                    '        <i class="fa fa-cogs text-info" style="margin-right: 15px;"></i>账号权限：'+zt+'\n' +
                    '        <span style="position: absolute;right: 25px;margin-top: -1px;">\n' +
                    '            <button type="button" onclick="htfjyh(\''+a.uid+'\',\'1\',\''+page+'\')" class="btn btn-outline-primary btn-sm">解除</button>\n' +
                    '            <button type="button" onclick="htfjyh(\''+a.uid+'\',\'2\',\''+page+'\')" class="btn btn-outline-danger btn-sm">封禁</button>\n' +
                    '        </span>\n' +
                    '    </p>\n'
                );
                $('#exampleModal').modal({backdrop:false});
            } else {
                notify("ni ni-bell-55","用户设置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","用户设置","连接服务器失败！","danger","top","right");
        }
    });
}
function fzlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_fz',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fzlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fzlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        zt = '<label class="custom-toggle"><input type="checkbox" ><span class="custom-toggle-slider rounded-circle" onclick="htsetfz(\'2\',\''+item.id+'\',\''+a.page+'\')"></span></label>';
                    }else{
                        zt = '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="htsetfz(\'1\',\''+item.id+'\',\''+a.page+'\')"></span></label>';
                    }
                    if(item.type == 1){
                        type = '<span class="text-danger"><i class="ni ni-tag " style="vertical-align: middle;"></i> 主 站</span>';
                    } else if(item.type == 2){
                        type = '<span class="text-success"><i class="ni ni-tag " style="vertical-align: middle;"></i> 普及版</span>';
                    } else if(item.type == 3){
                        type = '<span class="text-warning"><i class="ni ni-tag " style="vertical-align: middle;"></i> 专业版</span>';
                    } else if(item.type == 4){
                        type = '<span class="text-info"><i class="ni ni-tag " style="vertical-align: middle;"></i> 分站</span>';
                    } else {
                        type = '<span class="text-danger"><i class="ni ni-tag " style="vertical-align: middle;"></i> 未 知</span>';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td style="padding-right: 0rem;">\n' +
                        '        <img alt="图片占位符" src="http://q1.qlogo.cn/g?b=qq&amp;nk='+item.qq+'&amp;s=640" class="avatar rounded-circle qqtx">\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <font class="text-muted" style="font-size: 12px;">'+item.id+' - '+item.name+'</font><br>\n' +
                        '            <font class="font-weight-bold text-primary" style="font-size: 14px;">'+item.u1+'</font>\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            '+type+'<br>\n' +
                        '            <font class="text-muted">'+item.qq+'</font>\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td class="text-hui text-sms">\n' +
                        '        <span class="text-info">'+item.price+'</span> 元<br>累计消费：'+item.leiji+' 元\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td id="'+item.id+'-zt">\n' +
                        zt+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.yh+'</span> <span class="text-hui">位</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.dg+'</span> <span class="text-hui">个</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.dl+'</span> <span class="text-hui">位</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.km+'</span> <span class="text-hui">张</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function htsetfz(t,id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_fz",
            id: id,
            t: t,
            page: page
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "分站操作",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $('#'+a.id+"-zt").html(a.html);
                }, 1000);
            } else {
                notify("ni ni-bell-55","分站操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","分站操作","连接服务器失败！","danger","top","right");
        }
    });
}
function htczyhye(id,t,page) {
    if(t == 1){
        ts = '管理员后台加款';
    } else if(t == 2){
        ts = '管理员后台扣款';
    }
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html(ts);
    $('#modal-body').html('' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">操作金额：</span> ' +
        '        </div>' +
        '        <input type="text" id="je" class="form-control is-invalid">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">事件描述：</span> ' +
        '        </div>' +
        '        <input type="text" id="ms" class="form-control is-invalid" value="'+ts+'">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="htczyhyes(\''+id+'\',\''+t+'\',\''+page+'\')">确 定</button>\n' +
        '</div>\n' +
    '');
    $('#exampleModal').modal({backdrop:false});

}
function htczyhyes(id,t,page) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_userye",
            t: t,
            id: id,
            je: $('#je').val(),
            ms: $('#ms').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                notify("ni ni-bell-55","余额操作",a.msg,"success","top","right");
                userlist(page);
            } else {
                notify("ni ni-bell-55","余额操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","余额操作","连接服务器失败！","danger","top","right");
        }
    });
}
function htdljg() {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_jg_dl",
            t: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            if(a.code == 0){
                $('#dljg').html(a.jg);
            } else {
                notify("ni ni-bell-55","代理价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            notify("ni ni-bell-55","代理价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htktdl(id,page) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('开通/升级代理');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">代理等级</label>\n' +
        '        <div class="row">\n' +
        // '            <div class="custom-control custom-radio jgbj">\n' +
        // '                <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="htdljg()">\n' +
        // '                <label class="custom-control-label text-success" for="customRadio1">青铜代理</label>\n' +
        // '            </div>\n' +
        // '            <div class="custom-control custom-radio jgbj">\n' +
        // '                <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="htdljg()">\n' +
        // '                <label class="custom-control-label text-success" for="customRadio2">白银代理</label>\n' +
        // '            </div>\n' +
        '            <div class="custom-control custom-radio jgbj">\n' +
        '                <input name="custom-radio-1" class="custom-control-input" id="customRadio3" checked="" type="radio" value="3" onclick="htdljg()">\n' +
        '                <label class="custom-control-label text-info" for="customRadio3">钻石代理</label>\n' +
        '            </div>\n' +
        '        </div>\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <span>后台开通价格：</span>\n' +
        '    <span class="text-warning font-weight-600" id="dljg">0.00</span>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="htktdls(\''+id+'\',\''+page+'\')">开 通/升 级</button>\n' +
        '</div>\n' +
        '');
    htdljg();
    $('#exampleModal').modal({backdrop:false});
}
function htktdls(id,page) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_userdl",
            id: id,
            t: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                notify("ni ni-bell-55","开通代理",a.msg,"success","top","right");
                userlist(page);
            } else {
                notify("ni ni-bell-55","开通代理",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","开通代理","连接服务器失败！","danger","top","right");
        }
    });
}
function htfjyh(id,t,page) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_userzt",
            id: id,
            t: t
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                notify("ni ni-bell-55","用户状态操作",a.msg,"success","top","right");
                userlist(page);
            } else {
                notify("ni ni-bell-55","用户状态操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","用户状态操作","连接服务器失败！","danger","top","right");
        }
    });
}
function htsetdljg() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_dljg",
            qtdljg: $('#qtdljg').val(),
            bydljg: $('#bydljg').val(),
            zsdljg: $('#zsdljg').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "代理价格",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                notify("ni ni-bell-55","代理价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代理价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htsetfzjg() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_fzjg",
            zz_cb: $('#zz_cb').val(),
            pj_cb: $('#pj_cb').val(),
            zy_cb: $('#zy_cb').val(),
            zx_cb: $('#zx_cb').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "分站价格",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                notify("ni ni-bell-55","分站价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","分站价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htsetdltk() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_dltk",
            dl_qt_cb: $('#dl_qt_cb').val(),
            dl_by_cb: $('#dl_by_cb').val(),
            dl_zs_cb: $('#dl_zs_cb').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "提卡价格",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                notify("ni ni-bell-55","提卡价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","提卡价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htsetyhdgjg() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_yhdgjg",
            ut_yh_y: $('#ut_yh_y').val(),
            ut_yh_n: $('#ut_yh_n').val(),
            ut_yh_yj: $('#ut_yh_yj').val(),
            dt_yh_y: $('#dt_yh_y').val(),
            dt_yh_n: $('#dt_yh_n').val(),
            dt_yh_yj: $('#dt_yh_yj').val(),
            kz_yh_y: $('#kz_yh_y').val(),
            kz_yh_n: $('#kz_yh_n').val(),
            kz_yh_yj: $('#kz_yh_yj').val(),
			tz_yh_y: $('#tz_yh_y').val(),
            tz_yh_n: $('#tz_yh_n').val(),
            tz_yh_yj: $('#tz_yh_yj').val(),
            zl_yh_y: $('#zl_yh_y').val(),
            zl_yh_n: $('#zl_yh_n').val(),
            zl_yh_yj: $('#zl_yh_yj').val(),
            dx_yh_y: $('#dx_yh_y').val(),
            dx_yh_n: $('#dx_yh_n').val(),
            dx_yh_yj: $('#dx_yh_yj').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "代挂价格",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                notify("ni ni-bell-55","代挂价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代挂价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htsetfznh() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_fznh",
            fz_pj_cb: $('#fz_pj_cb').val(),
            fz_zy_cb: $('#fz_zy_cb').val(),
            fz_zx_cb: $('#fz_zx_cb').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "拿货价格",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                notify("ni ni-bell-55","拿货价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","拿货价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htfcjh(t) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_fc_je",
            t: t
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                if(t == 1){
                    $.notify({
                        icon: "ni ni-bell-55",
                        title: "扶持计划",
                        message: a.msg
                    }, {
                        element: "body",
                        type: "success",
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                    });
                    setTimeout(function() {
                        $.pjax.reload('#panel');
                    }, 1000);
                }else{
                    $('#yxs').html(a.xs);
                    $('#fcbl').html(a.bl);
                    $('#fcje').html(a.fc);
                }
            } else {
                notify("ni ni-bell-55","扶持计划",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","扶持计划","连接服务器失败！","danger","top","right");
        }
    });
}
function htsj_tcc() {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('升级主站');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <span>站点开通价格：</span>\n' +
        '    <span class="text-warning font-weight-600" id="fzjg">0.00</span>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="htsj()">升 级 主 站</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});

    $("#fzjg").html('0.00');
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "sjzzjg",
        },
        success: function (a) {
            if(a.code == 0){
                $("#fzjg").html(a.jg);
            } else {
                notify("ni ni-bell-55","升级主站",a.msg,"danger","top","right");
            }
        },
        error:function (){
            notify("ni ni-bell-55","升级主站","连接服务器失败！","danger","top","right");
        }
    });
}
function htsj() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "htsj",
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                gbtcc();
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "升级主站",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                gbtcc();
                notify("ni ni-bell-55","升级主站",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            gbtcc();
            notify("ni ni-bell-55","升级主站","连接服务器失败！","danger","top","right");
        }
    });
}
function ymxg() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    var qz = $('#ymqz').val();
    var hz = $('#ymhz').val();
    if(qz == "" || qz == null){
        swal.close(jz);
        notify("ni ni-bell-55","域名自助修改","域名不合法","danger","top","right");
        return;
    }
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "ymxg",
            qz: qz,
            hz: hz,
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                gbtcc();
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "域名自助修改",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 2500);
            } else {
                gbtcc();
                notify("ni ni-bell-55","域名自助修改",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            gbtcc();
            notify("ni ni-bell-55","域名自助修改","连接服务器失败！","danger","top","right");
        }
    });
}
function ymxg_tcc() {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('域名自助修改');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">域名前缀</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="ymqz" placeholder="请输入域名前缀" value="">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">域名后缀</span>\n' +
        '        </div>\n' +
        '        <select class="form-control" id="ymhz">\n' +
        '        </select>\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onClick="ymxg()">修 改</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "ymhzlist",
        },
        success: function (a) {
            if(a.code == 0){
                for (let i=0; i<a.list.length; i++) {
                    $('#ymhz').append('<option value="' + a.list[i] + '">' + a.list[i] + '</option>')
                }
            }
        },
        error:function (){
            notify("ni ni-bell-55","域名自助修改","连接服务器失败！","danger","top","right");
        }
    });
}


function htcz_tcc(qq,wx,zfb) {
    qqs='';
    wxs='';
    zfbs='';
    if(wx == 1){
        wxs='<option value="1">微信</option>';
    }
    if(zfb == 1){
        zfbs='<option value="2">支付宝</option>';
    }
    if(qq == 1){
        qqs='<option value="3">QQ钱包</option>';
    }
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('后台余额充值');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">充值金额</span>\n' +
        '        </div>\n' +
        '        <input type="number" class="form-control" id="price" placeholder="请输入充值金额" value="10">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">支付方式</span>\n' +
        '        </div>\n' +
        '        <select class="form-control" id="zffs">\n' +
        wxs+
        zfbs+
        qqs+
        '        </select>\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onClick="htcz()">充 值</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function htcz() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    var price = $('#price').val();
    if(price == "" || price == null || price < 0.1){
        swal.close(jz);
        notify("ni ni-bell-55","余额充值","充值金额不合法","danger","top","right");
        return;
    }
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_yecz",
            je: $('#price').val(),
            t: $('#zffs').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "余额充值",
                    message: "订单创建成功，正在发起支付..."
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    window.location = a.url;
                }, 2500);
            } else {
                notify("ni ni-bell-55","余额充值",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","余额充值","连接服务器失败！","danger","top","right");
        }
    });
}
function httx_tcc(z,s){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('后台余额提现');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">提现金额</span>\n' +
        '        </div>\n' +
        '        <input type="number" class="form-control" id="tx_je" placeholder="请输入提现金额" value="'+z+'">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">提现姓名</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="tx_sm" placeholder="请输入支付宝姓名">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">提现账号</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="tx_zh" placeholder="请输入支付宝账号">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onClick="httx()">提 现 (手续费：'+s+' %)</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function httx(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_htyetx",
            tx_je: $('#tx_je').val(),
            tx_zh: $('#tx_zh').val(),
            tx_sm: $('#tx_sm').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "后台提现",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    gbtcc();
                    $.pjax({ url: '/admin.php?mod=list_txjl', container: '#panel' });
                }, 2000);
            } else {
                notify("ni ni-bell-55","后台提现",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","后台提现","连接服务器失败！","danger","top","right");
        }
    });
}
function httxlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_txjl',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="httxlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="httxlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        zt = '<span class="badge badge-pill badge-warning">等待处理</span>';
                    } else  if (item.zt == 2){
                        zt = '<span class="badge badge-pill badge-success">提现完成</span>';
                    } else  if (item.zt == 3){
                        zt = '<span class="badge badge-pill badge-danger">提现驳回</span>';
                    } else {
                        zt = '<span class="badge badge-pill badge-warning">未知状态</span>';
                    }

                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="text-info" style="font-weight: 600;">'+item.tx_je+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.tx_bl+' %</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.tx_sxf+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-success" style="font-weight: 600;">'+item.tx_dz+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.tx_zh+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.tx_sm+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.t2+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        zt+
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function czkey(){
    Swal.fire({
        title: "温馨提示",
        text: "您确定要生成新的对接密钥?",
        type: "warning",
        showCancelButton: !0,
        buttonsStyling: !1,
        confirmButtonClass: "btn btn-danger",
        confirmButtonText: "确定",
        cancelButtonClass: "btn btn-secondary",
        cancelButtonText: "取消"
    }).then((isConfirm) => {
        try {
            if (isConfirm.value) {
                var jz = swal({
                    title: "请稍后...",
                    showConfirmButton: !1
                });
                $.ajax({
                    url: './api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        mod: "admin_set_apikey"
                    },
                    success: function (a) {
                        swal.close(jz);
                        if(a.code == 0){
                            $.notify({
                                icon: "ni ni-bell-55",
                                title: "重置密钥",
                                message: a.msg
                            }, {
                                element: "body",
                                type: "success",
                                placement: {
                                    from: "top",
                                    align: "right"
                                },
                                template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                            });
                            setTimeout(function() {
                                $('#djmy').html(a.key);
                            }, 1000);
                        } else {
                            notify("ni ni-bell-55","重置密钥",a.msg,"danger","top","right");
                        }
                    },
                    error:function (){
                        swal.close(jz);
                        notify("ni ni-bell-55","重置密钥","连接服务器失败！","danger","top","right");
                    }
                });
            }
            else {

            }
        } catch (e) {

        }
    });
}

function qqlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'admin_list_qq',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="qqlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="qqlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <img alt="图片占位符" src="http://q1.qlogo.cn/g?b=qq&nk='+item.qq+'&s=640" class="avatar rounded-circle qqtx">\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <font class="text-muted" style="font-size: 12px;">'+item.nick+'</font><br>\n' +
                        '            <font class="font-weight-bold text-primary" style="font-size: 14px;">'+item.qq+'</font class="font-weight-bold">\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-'+item.ztc+'">●</span>\n' +
                        '        <small>'+item.zt+'</small>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        item.dq+
                        '    </td>\n' +
                        '    <td>\n' +
                        item.exetm+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">['+item.uid+']</span> - <span class="text-success">'+item.user+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <button class="btn btn-sm btn-outline-warning" type="button" onclick="qqpass_tcc('+item.id+','+item.qq+','+a.page+')">\n' +
                        '            <span class="btn-inner--icon"><i class="fa fa-undo"></i></span>\n' +
                        '        </button>\n' +
                        '        <button class="btn btn-sm btn-outline-success" type="button" onclick="qqshop_tcc('+item.id+','+item.qq+','+a.page+')">\n' +
                        '            <span class="btn-inner--icon"><i class="ni ni-cart"></i></span>\n' +
                        '        </button>\n' +
                        '        <button class="btn btn-sm btn-outline-info" type="button" onclick="qqset_tcc('+item.id+','+item.qq+','+a.page+')">\n' +
                        '            <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>\n' +
                        '        </button>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function qqpass_tcc(id,qq,page) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+',更新密码');
    $('#modal-body').html('' +
        '<div class="form-group text-center" style="margin-bottom: 0.5rem;">\n' +
        '    <small>注意区分密码大小写，密码错误会导致系统无法登录QQ，无法为您挂机</small>\n' +
        '</div>' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">密码：</span> ' +
        '        </div>' +
        '        <input type="text" id="pass" class="form-control is-invalid">\n' +
        '    </div>\n' +
        '</div>'+
        '<div class="text-center">' +
        '    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">放 弃</button>' +
        '    <button type="button" onclick="qqpass('+id+','+page+')" class="btn btn-primary btn-sm">确 定</button>' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function qqpass(id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_qqpass",
            id: id,
            pass: $('#pass').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "更新密码",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    qqlist(page);
                }, 1000);
            } else {
                notify("ni ni-bell-55","更新密码",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","更新密码","连接服务器失败！","danger","top","right");
        }
    });
}
function qqshop_tcc(id,qq,page){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+',开通或续费');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">项目</span>\n' +
        '        </div>\n' +
        '        <select class="form-control" id="xm">\n' +
        '        </select>\n' +
        '    </div>\n' +
        '    <span class="text-danger" style="font-size: 80%;margin-top: .25rem;" id="ms"></span>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">下单时长</label>\n' +
        '    <div class="row">\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="dgjg()">\n' +
        '            <label class="custom-control-label" for="customRadio1">1个月</label>\n' +
        '        </div>\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="dgjg()">\n' +
        '            <label class="custom-control-label" for="customRadio2">3个月</label>\n' +
        '        </div>\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3" onclick="dgjg()">\n' +
        '            <label class="custom-control-label text-info" for="customRadio3">12个月</label>\n' +
        '        </div>\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio4" type="radio" value="4" onclick="dgjg()">\n' +
        '            <label class="custom-control-label text-danger" for="customRadio4">永久</label>\n' +
        '        </div>\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <span>后台下单价格：</span>\n' +
        '    <span class="text-warning font-weight-600" id="xdjg">0.00</span> <span class="text-hui" style="font-size: 80%;">RMB</span>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="htxd('+id+','+page+')">下 单/续 费</button>\n' +
        '</div>\n'
    );
    dgxm();
    $('#exampleModal').modal({backdrop:false});
}
function dgxm(xm) {
    $('#xm').html('');
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "dgxm"
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.each(a.data, function(i, item) {
                    if(xm == item.xm){
                        xmxz = 'selected';
                    }else{
                        xmxz = '';
                    }
                    $('#xm').append('<option value="'+item.xm+'" ms="'+item.msg+'" '+xmxz+'>['+item.lx+'] - '+item.name+'</option>');
                });
                $(document).ready(function(){
                    $("#xm").change(function(){
                        var selected=$(this).children('option:selected').attr("ms");
                        $('#ms').html(selected);
                        dgjg();
                    });
                });
                $('#ms').html($("#xm").find("option:selected").attr("ms"));
                dgjg();
            } else {
                notify("ni ni-bell-55","代练项目",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代练项目","连接服务器失败！","danger","top","right");
        }
    });
}
function dgjg() {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_dg_jg",
            xm: $('#xm').val(),
            sc: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            if(a.code == 0){
                $('#xdjg').html(a.jg);
            } else {
                notify("ni ni-bell-55","项目价格",a.msg,"danger","top","right");
            }
        },
        error:function (){
            notify("ni ni-bell-55","项目价格","连接服务器失败！","danger","top","right");
        }
    });
}
function htxd(id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_dg_xd",
            id: id,
            xm: $('#xm').val(),
            sc: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "代练下单",
                    message: "下单成功，请稍后..."
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $('#exampleModal').modal('hide');
                    qqlist(page);
                }, 1000);
            } else {
                notify("ni ni-bell-55","代练下单",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代练下单","连接服务器失败！","danger","top","right");
        }
    });
}
function qqset_tcc(id,qq,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_dg_qq",
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $("#modal-body").removeAttr("style");
                $('#exampleModalLabel').html('QQ：'+qq+',代练配置');
                $('#modal-body').html(''+
                    '<div class="row align-items-center">'+
                    '    <div class="col-auto">'+
                    '        <a href="javascript:;">'+
                    '            <img class="avatar rounded-circle qqtx" src="//q1.qlogo.cn/g?b=qq&amp;nk='+a.qq+'&amp;s=100">'+
                    '        </a>'+
                    '    </div>'+
                    '    <div class="col ml--2">'+
                    '        <h4 class="mb-0">'+
                    '           <span class="text-'+a.qqztc+'">●</span> <a href="javascript:;">'+a.nick+'</a>'+
                    '        </h4>'+
                    '        <p class="text-muted mb-0" style="font-size: 12px;">'+a.qqztms+'</p>'+
                    '    </div>'+
                    '    <div class="col-auto">'+
                    '        <button type="button" class="btn btn-sm btn-primary" onclick="qqyz_tcc('+id+','+qq+','+page+')">一键补挂</button>'+
                    '    </div>'+
                    '</div><hr style="margin-top: 0.6rem;margin-bottom: 0.1rem;">' +
                    '<div class="nav-wrapper">\n' +
                    '    <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="tabs-icons-text" role="tablist">\n' +
                    '        <li class="nav-item">\n' +
                    '            <a class="nav-link mb-sm-3 mb-md-0 active" id="tabs-icons-text-1-tab" data-toggle="tab" href="#tabs-icons-text-1" role="tab" aria-controls="tabs-icons-text-1" aria-selected="true">加速项目</a>\n' +
                    '        </li>\n' +
                    '        <li class="nav-item">\n' +
                    '            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-2-tab" data-toggle="tab" href="#tabs-icons-text-2" role="tab" aria-controls="tabs-icons-text-2" aria-selected="false">签到项目</a>\n' +
                    '        </li>\n' +
                    '        <li class="nav-item">\n' +
                    '            <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-3-tab" data-toggle="tab" href="#tabs-icons-text-3" role="tab" aria-controls="tabs-icons-text-3" aria-selected="false">扩展项目</a>\n' +
                    '        </li>\n' +
                    '    </ul>\n' +
                    '</div>\n' +
                    '<div class="card shadow" style="margin-bottom: 0px;">\n' +
                    '    <div class="card-body" style="padding: 0rem;">\n' +
                    '        <div class="tab-content" id="myTabContent">\n' +
                    '            <div class="tab-pane fade show active" id="tabs-icons-text-1" role="tabpanel" aria-labelledby="tabs-icons-text-1-tab">\n' +
                    '                <div class="list-group list-group-flush" id="dj_list"></div>'+
                    '            </div>\n' +
                    '            <div class="tab-pane fade" id="tabs-icons-text-2" role="tabpanel" aria-labelledby="tabs-icons-text-2-tab">\n' +
                    '                <div class="list-group list-group-flush" id="qd_list"></div>'+
                    '            </div>\n' +
                    '            <div class="tab-pane fade" id="tabs-icons-text-3" role="tabpanel" aria-labelledby="tabs-icons-text-3-tab">\n' +
                    '                <div class="list-group list-group-flush" id="kz_list"></div>'+
                    '            </div>\n' +
                    '        </div>\n' +
                    '    </div>\n' +
                    '</div>'
                );
                $('#exampleModal').modal({backdrop:false});

                $.each(a.dj_list, function(i, item) {
                    $('#dj_list').append('' +
                        '<a href="javascript:;" class="list-group-item" id="is'+item.xm+'" style="padding: .3rem 1rem;">\n' +
                        '    <div class="row align-items-center">\n' +
                        '        <div class="col-auto xmtpbj">\n' +
                        '            <img alt="" src="./assets/argon/img/dg/'+item.xm+'.png" class="xmimg">\n' +
                        '        </div>\n' +
                        '        <div class="col ml--2">\n' +
                        '             <div class="d-flex justify-content-between align-items-center">\n' +
                        '                 <div>\n' +
                        '                     <span id="is'+item.xm+'c"><i class="fa fa-circle text-'+item.gnc+'" style="vertical-align: middle"></i></span>\n' +
                        '                     <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'+item.name+'</span>\n' +
                        '                     <span>'+item.dgzt+'</span>\n' +
                        '                 </div>\n' +
                        '             </div>\n' +
                                      item.dgfbt+
                        '        </div>\n' +
                                 item.dggnkg+
                        '    </div>\n' +
                        '</a>'
                    );
                });

                $.each(a.qd_list, function(i, item) {
                    $('#qd_list').append('' +
                        '<a href="javascript:;" class="list-group-item" id="is'+item.xm+'" style="padding: .3rem 1rem;">\n' +
                        '    <div class="row align-items-center">\n' +
                        '        <div class="col-auto xmtpbj">\n' +
                        '            <img alt="" src="./assets/argon/img/dg/'+item.xm+'.png" class="xmimg">\n' +
                        '        </div>\n' +
                        '        <div class="col ml--2">\n' +
                        '             <div class="d-flex justify-content-between align-items-center">\n' +
                        '                 <div>\n' +
                        '                     <span id="is'+item.xm+'c"><i class="fa fa-circle text-'+item.gnc+'" style="vertical-align: middle"></i></span>\n' +
                        '                     <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'+item.name+'</span>\n' +
                        '                     <span>'+item.dgzt+'</span>\n' +
                        '                 </div>\n' +
                        '             </div>\n' +
                        item.dgfbt+
                        '        </div>\n' +
                        item.dggnkg+
                        '    </div>\n' +
                        '</a>'
                    );
                });

                $.each(a.kz_list, function(i, item) {
                    $('#kz_list').append('' +
                        '<a href="javascript:;" class="list-group-item" id="is'+item.xm+'" style="padding: .3rem 1rem;">\n' +
                        '    <div class="row align-items-center">\n' +
                        '        <div class="col-auto xmtpbj">\n' +
                        '            <img alt="" src="./assets/argon/img/dg/'+item.xm+'.png" class="xmimg">\n' +
                        '        </div>\n' +
                        '        <div class="col ml--2">\n' +
                        '             <div class="d-flex justify-content-between align-items-center">\n' +
                        '                 <div>\n' +
                        '                     <span id="is'+item.xm+'c"><i class="fa fa-circle text-'+item.gnc+'" style="vertical-align: middle"></i></span>\n' +
                        '                     <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'+item.name+'</span>\n' +
                        '                     <span>'+item.dgzt+'</span>\n' +
                        '                 </div>\n' +
                        '             </div>\n' +
                        item.dgfbt+
                        '        </div>\n' +
                        item.dggnkg+
                        '    </div>\n' +
                        '</a>'
                    );
                });
            } else {
                notify("ni ni-bell-55","代练项目",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代练项目","连接服务器失败！","danger","top","right");
        }
    });
}
function gnjz() {
    notify("ni ni-bell-55","功能操作","代挂主状态不正常无法操作","danger","top","right");
}
function gnzt(id,xm) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_dg_set",
            id: id,
            xm: xm
        },
        success: function (a) {
            swal.close(jz);
            $("#is"+xm).html('');
            if(a.code == 0){

            } else {
                notify("ni ni-bell-55","功能操作",a.msg,"danger","top","right");
            }
            $("#is"+xm).html(a.html);
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","功能操作","连接服务器失败！","danger","top","right");
        }
    });
}
function qqyz_tcc(id,qq,page){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+',补挂或验证');
    $('#modal-body').html('' +
        '<div class="card-body text-center" id="xtdl">\n' +
        '    <div class="display-2">' +
        '        <i class="fa fa-refresh xuanzhuan" aria-hidden="true"></i>' +
        '    </div>\n' +
        '    <span class=" text-muted">系统正在登录中请稍后</span>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
    exectask(id,qq,page);
}

function submitCaptcha(t){
    var id = t.uidss;
    var qq = t.uqq;
    var page = t.upage;
       $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "submitCaptcha",
            id: t.uidss,
            t:1,
            randStr: t.randstr,
            ticket: t.ticket
        },
        success: function (a) {
            if(a.code == 0){
                if(a.status == '登录成功'){
                    gbtcc();
                    $.notify({
                        icon: "ni ni-bell-55",
                        title: "补挂/验证",
                        message: '登录成功，请稍后...'
                    }, {
                        element: "body",
                        type: "success",
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                    });
                    setTimeout(function() {
                        qqlist(page);
                    }, 2000);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq,page);
                } else if (a.status == '滑块验证'){
                    // gbtcc();
                    console.log(a.cap_cd);
                    sinking.setAid(16)
                    sinking.setUids(id)
                    sinking.setData(qq,t.uidss, a.sid, a.cap_cd)
                    var url = sinking.getReferer();
                    sinking.init(submitCaptcha,qq,id,page);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
                    }else{
                        smyzs = '';
                    }
                    $('#modal-body').html(dxyzs+smyzs);
                } else {
                    notify("ni ni-bell-55","补挂/验证","登录失败，请稍后重试","danger","top","right");
                }
            } else {
                gbtcc();
                notify("ni ni-bell-55","补挂/验证",a.msg,"danger","top","right");
            }
        },
        error:function (){
            gbtcc();
            notify("ni ni-bell-55","补挂/验证","连接服务器失败！","danger","top","right");
        }
    });
}


function exectask(id,qq,page){
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "exectask",
            id: id,
            t: 1
        },
        success: function (a) {
            if(a.code == 0){
                if(a.status == '登录成功'){
                    gbtcc();
                    $.notify({
                        icon: "ni ni-bell-55",
                        title: "补挂/验证",
                        message: '登录成功，请稍后...'
                    }, {
                        element: "body",
                        type: "success",
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                    });
                    setTimeout(function() {
                        qqlist(page);
                    }, 2000);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq,page);
                }else if(a.status == '密码错误'){
                    notify("ni ni-bell-55","补挂/验证","密码错误,修改密码后重新提交！","danger","top","right");
                } else if (a.status == '滑块验证'){
                    // gbtcc();
                    console.log(a.cap_cd);
                    sinking.setAid(16)
                    sinking.setUids(id)
                    sinking.setData(qq,id, a.sid, a.cap_cd)
                    var url = sinking.getReferer();
                    sinking.init(submitCaptcha,qq,id,page);
                    
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
                    }else{
                        smyzs = '';
                    }
                    $('#modal-body').html(dxyzs+smyzs);
                } else {
                    notify("ni ni-bell-55","补挂/验证","登录失败，请稍后重试","danger","top","right");
                }
            } else {
                gbtcc();
                notify("ni ni-bell-55","补挂/验证",a.msg,"danger","top","right");
            }
        },
        error:function (){
            gbtcc();
            notify("ni ni-bell-55","补挂/验证","连接服务器失败！","danger","top","right");
        }
    });
}


function querystatus(id,qq,page) {
    $('#modal-body').html('');
    $('#modal-body').html('' +
        '<div class="card-body text-center" id="xtdl">\n' +
        '    <div class="display-2">' +
        '        <i class="fa fa-refresh xuanzhuan" aria-hidden="true"></i>' +
        '    </div>\n' +
        '    <span class=" text-muted">系统正在登录中请稍后</span>\n' +
        '</div>\n'
    );
    querystatus1 = setInterval(function(){
        $('#modal-body').html('');
        $('#modal-body').html('' +
            '<div class="card-body text-center" id="xtdl">\n' +
            '    <div class="display-2">' +
            '        <i class="fa fa-refresh xuanzhuan" aria-hidden="true"></i>' +
            '    </div>\n' +
            '    <span class=" text-muted">系统正在登录中请稍后</span>\n' +
            '</div>\n'
        );
        $.ajax({
            url: './api.php',
            type: 'POST',
            dataType: 'json',
            data: {
                mod: "querystatus",
                id: id,
                t: 1
            },
            success: function (a) {
                if(a.code == 0){
                    if(a.status == '登录成功'){
                        gbtcc();
                        clearInterval(querystatus1);
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "补挂/验证",
                            message: '登录成功，请稍后...'
                        }, {
                            element: "body",
                            type: "success",
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        });
                        setTimeout(function() {
                            qqlist(page);
                        }, 2000);
                    } else if (a.status == '等待打码'){
                        //$('#modal-body').html('');
                        //querystatus(id,qq);
                    } else if (a.status == '登录验证'){
                        clearInterval(querystatus1);
                        if(a.phone != "" || a.phone != null){
                            dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                        }else{
                            dxyzs = '';
                        }
                        if(a.qrdata != "" || a.qrdata != null){
                            smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
                        }else{
                            smyzs = '';
                        }
                        $('#modal-body').html(dxyzs+smyzs);
                    } else {
                        clearInterval(querystatus1);
                        gbtcc();
                        notify("ni ni-bell-55","补挂/验证","登录失败，请稍后重试","danger","top","right");
                    }
                } else {
                    clearInterval(querystatus1);
                    gbtcc();
                    notify("ni ni-bell-55","补挂/验证",a.msg,"danger","top","right");
                }
            },
            error:function (){
                clearInterval(querystatus1);
                gbtcc();
                notify("ni ni-bell-55","补挂/验证","连接服务器失败！","danger","top","right");
            }
        });
    }, 5000);
}
function smyz(id,rwm,qq,page) {
    $("#modal-body").removeAttr("style");
    $('#modal-body').html('' +
        '<div class="form-group text-center" id="erweima">\n' +
        '</div>\n'+
        '<div class="form-group text-center">\n' +
        '    <p class="text-success" style="font-size: 0.7rem;">请使用QQ手机扫描二维码，并授权<span class="text-danger">通过验证</span></p>'+
        '    <p class="text-hui" style="font-size: 0.7rem;">请在手机QQ登录<span class="text-info">'+qq+'</span>后扫码，其他QQ扫描无效</p>'+
        '</div>\n'+
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yzrwm(\''+id+'\',\''+qq+'\',\''+page+'\')">' +
        '        <span class="btn-inner--text">我已完成授权，立即登录</span>'+
        '    </button>' +
        '</div>\n'
    );
    $("#erweima").qrcode({
        width: 200,
        height:200,
        text: rwm,
        foreground: "#aaa1ff" //前景颜色
    });
}
function dxyz(id,bd,qq,page) {
    $("#modal-body").removeAttr("style");
    $('#modal-body').html('' +
        '<div class="text-center text-hui">QQ绑定手机号码：'+bd+'</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group mb-3">\n'+
        '       <input type="text" class="form-control" placeholder="请输入验证码" id="dxyzm">\n'+
        '       <div class="input-group-append">\n'+
        '           <button class="btn btn-outline-primary" type="button" onclick="getzym(\''+id+'\')">发送验证码</button>\n'+
        '       </div>\n'+
        '    </div>\n'+
        '</div>\n'+
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="tjyzm(\''+id+'\',\''+qq+'\',\''+page+'\')">' +
        '        <span class="btn-inner--text">提交验证码</span>'+
        '    </button>' +
        '</div>\n'
    );
}
function tjyzm(id,qq,page) {
    var dxyzm = $('#dxyzm').val();
    $('#modal-body').html('' +
        '<div class="card-body text-center" id="xtdl">\n' +
        '    <div class="display-2">' +
        '        <i class="fa fa-refresh xuanzhuan" aria-hidden="true"></i>' +
        '    </div>\n' +
        '    <span class=" text-muted">系统正在登录中请稍后</span>\n' +
        '</div>\n'
    );
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "smscode",
            id: id,
            yzm: dxyzm,
            t: 1
        },
        success: function (a) {
            if(a.code == 0){
                if(a.status == '登录成功'){
                    gbtcc();
                    $.notify({
                        icon: "ni ni-bell-55",
                        title: "补挂/验证",
                        message: '登录成功，请稍后...'
                    }, {
                        element: "body",
                        type: "success",
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                    });
                    setTimeout(function() {
                        qqlist(page);
                    }, 2000);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
                    }else{
                        smyzs = '';
                    }
                    $('#modal-body').html(dxyzs+smyzs);
                } else {
                    gbtcc();
                    notify("ni ni-bell-55","补挂/验证","登录失败，请稍后重试","danger","top","right");
                }
            } else {
                gbtcc();
                notify("ni ni-bell-55","发送短信",a.msg,"danger","top","right");
            }
        },
        error:function (){
            gbtcc();
            notify("ni ni-bell-55","发送短信","连接服务器失败！","danger","top","right");
        }
    });
}
function yzrwm(id,qq,page) {
    $('#modal-body').html('' +
        '<div class="card-body text-center" id="xtdl">\n' +
        '    <div class="display-2">' +
        '        <i class="fa fa-refresh xuanzhuan" aria-hidden="true"></i>' +
        '    </div>\n' +
        '    <span class=" text-muted">系统正在登录中请稍后</span>\n' +
        '</div>\n'
    );
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "qrcode",
            id: id,
            t: 1
        },
        success: function (a) {
            if(a.code == 0){
                if(a.status == '登录成功'){
                    gbtcc();
                    $.notify({
                        icon: "ni ni-bell-55",
                        title: "补挂/验证",
                        message: '登录成功，请稍后...'
                    }, {
                        element: "body",
                        type: "success",
                        placement: {
                            from: "top",
                            align: "right"
                        },
                        template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                    });
                    setTimeout(function() {
                        qqlist(page);
                    }, 2000);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\',\''+page+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
                    }else{
                        smyzs = '';
                    }
                    $('#modal-body').html(dxyzs+smyzs);
                } else {
                    gbtcc();
                    notify("ni ni-bell-55","补挂/验证","登录失败，请稍后重试","danger","top","right");
                }
            } else {
                gbtcc();
                notify("ni ni-bell-55","发送短信",a.msg,"danger","top","right");
            }
        },
        error:function (){
            gbtcc();
            notify("ni ni-bell-55","发送短信","连接服务器失败！","danger","top","right");
        }
    });
}
function getzym(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "sendsms",
            id: id,
            t: 1
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                notify("ni ni-bell-55","发送短信",a.msg,"success","top","right");
            } else {
                notify("ni ni-bell-55","发送短信",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","发送短信","连接服务器失败！","danger","top","right");
        }
    });
}

function chaoji_money(){
    $('#kfzye').html("00.00");
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_money"
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#kfzye').html(a.money);
            } else {
                notify("ni ni-bell-55","开发者余额",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","开发者余额","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_zf(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_zf",
            wx_pz: $('#wx_pz').val(),
            qq_pz: $('#qq_pz').val(),
            zfb_pz: $('#zfb_pz').val(),
            wx_zf: $('#wx_zf').val(),
            qq_zf: $('#qq_zf').val(),
            zfb_zf: $('#zfb_zf').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "支付配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","支付配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","支付配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_jsy(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_jsy",
            jsy_api: $('#jsy_api').val(),
            jsy_pid: $('#jsy_pid').val(),
            jsy_key: $('#jsy_key').val(),
            sm_api: $('#sm_api').val(),
            sm_id: $('#sm_id').val(),
            sm_key: $('#sm_key').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "极速云配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","极速云配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","极速云配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_dlzdcb(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_dlzdcb",
            qt_dl_jg: $('#qt_dl_jg').val(),
            by_dl_jg: $('#by_dl_jg').val(),
            zs_dl_jg: $('#zs_dl_jg').val(),
            zz_cb: $('#zz_cb').val(),
            pj_cb: $('#pj_cb').val(),
            zy_cb: $('#zy_cb').val(),
            zx_cb: $('#zx_cb').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "代理/站点成本配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","代理/站点成本配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代理/站点成本配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_dgcb(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_dgcb",
            ut_cb_y: $('#ut_cb_y').val(),
            ut_cb_n: $('#ut_cb_n').val(),
            ut_cb_yj: $('#ut_cb_yj').val(),
            dt_cb_y: $('#dt_cb_y').val(),
            dt_cb_n: $('#dt_cb_n').val(),
            dt_cb_yj: $('#dt_cb_yj').val(),
            kz_cb_y: $('#kz_cb_y').val(),
            kz_cb_n: $('#kz_cb_n').val(),
            kz_cb_yj: $('#kz_cb_yj').val(),
			tz_cb_y: $('#tz_cb_y').val(),
            tz_cb_n: $('#tz_cb_n').val(),
            tz_cb_yj: $('#tz_cb_yj').val(),
            zl_cb_y: $('#zl_cb_y').val(),
            zl_cb_n: $('#zl_cb_n').val(),
            zl_cb_yj: $('#zl_cb_yj').val(),
            dx_cb_y: $('#dx_cb_y').val(),
            dx_cb_n: $('#dx_cb_n').val(),
            dx_cb_yj: $('#dx_cb_yj').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "代挂成本配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","代挂成本配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代挂成本配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_zzfc(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fuchi",
            fc_sm: $('#fc_sm').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "扶持计划配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","扶持计划配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","扶持计划配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_wzxx(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "admin_set_xt",
            name: $('#name').val(),
            qq: $('#qq').val(),
            title: $('#title').val(),
            keywords: $('#keywords').val(),
            description: $('#description').val(),
            mb: $('#mb').val(),
            zhuce: $('#zhuce').val(),
            xd: $('#xd').val(),
            daili: $('#daili').val(),
            ktfz: $('#ktfz').val(),
            shouhou1: $('#shouhou1').val(),
            shouhou2: $('#shouhou2').val(),
            jy_id: $('#jy_id').val(),
            jy_key: $('#jy_key').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "网站信息配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","网站信息配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","网站信息配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_fztx(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fztx",
            tx_zd: $('#tx_zd').val(),
            tx_sxf: $('#tx_sxf').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "提现配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","提现配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","提现配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_list_fzhz(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'chaoji_list_fzhz',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_fzhz(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_fzhz(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-warning"></i><span class="status">'+item.hz+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <button class="btn btn-sm btn-danger" type="button" onclick="chaoji_del_fzhz(\''+item.id+'\',\''+a.page+'\')">\n' +
                        '            <span class="btn-inner--icon"><i class="ni ni-basket"></i></span>\n' +
                        '        </button>\n' +
                        '    </td>\n'+
                        '</tr>'
                    );
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_add_fzhz_tcc(){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('添加分站后缀');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">后缀</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="hz" placeholder="请输入后缀 入：baidu.com">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onClick="chaoji_add_fzhz()">添 加</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function chaoji_del_fzhz(id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fzhz",
            t: 2,
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "删除后缀",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    chaoji_list_fzhz(page);
                }, 1000);
            } else {
                notify("ni ni-bell-55","删除后缀",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","删除后缀","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_add_fzhz(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fzhz",
            t: 1,
            hz: $('#hz').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "添加后缀",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    gbtcc();
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","添加后缀",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","添加后缀","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_list_tx(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'chaoji_list_txjl',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_tx(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_tx(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        zt = '<span class="badge badge-pill badge-warning">等待处理</span>';
                    } else  if (item.zt == 2){
                        zt = '<span class="badge badge-pill badge-success">提现完成</span>';
                    } else  if (item.zt == 3){
                        zt = '<span class="badge badge-pill badge-danger">提现驳回</span>';
                    } else {
                        zt = '<span class="badge badge-pill badge-warning">未知状态</span>';
                    }

                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">['+item.uid+']</span> - <span class="text-success">'+item.name+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info" style="font-weight: 600;">'+item.tx_je+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.tx_bl+' %</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger" style="font-weight: 600;">'+item.tx_sxf+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-success" style="font-weight: 600;">'+item.tx_dz+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.tx_zh+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.tx_sm+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.t2+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        zt+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <button class="btn btn-sm btn-outline-success" type="button" onclick="chaoji_set_tx(\'2\',\''+item.id+'\',\''+a.page+'\')">\n' +
                        '            <span class="btn-inner--icon">完成</span>\n' +
                        '        </button>\n'+
                        '        <button class="btn btn-sm btn-outline-danger" type="button" onclick="chaoji_set_tx(\'3\',\''+item.id+'\',\''+a.page+'\')">\n' +
                        '            <span class="btn-inner--icon">驳回</span>\n' +
                        '        </button>\n'+
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_tx(t,id,page){
    if(t == 2){
        text = '确定后该条记录将无法变更操作,是否需要继续?';
    } else if(t == 3){
        text = '该操作将会退款至所属站点后台,是否需要继续?';
    }
    Swal.fire({
        title: "操作提示！",
        text: text,
        type: "warning",
        showCancelButton: !0,
        buttonsStyling: !1,
        confirmButtonClass: "btn btn-danger",
        confirmButtonText: "确定",
        cancelButtonClass: "btn btn-secondary",
        cancelButtonText: "取消"
    }).then((isConfirm) => {
        try {
            if (isConfirm.value) {
                var jz = swal({
                    title: "请稍后...",
                    showConfirmButton: !1
                });
                $.ajax({
                    url: './api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        mod: "chaoji_set_tx",
                        id: id,
                        t: t
                    },
                    success: function (a) {
                        swal.close(jz);
                        if(a.code == 0){
                            $.notify({
                                icon: "ni ni-bell-55",
                                title: "提现操作",
                                message: a.msg
                            }, {
                                element: "body",
                                type: "success",
                                placement: {
                                    from: "top",
                                    align: "right"
                                },
                                template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                            });
                            setTimeout(function() {
                                chaoji_list_tx(page);
                            }, 1000);
                        } else {
                            notify("ni ni-bell-55","提现操作",a.msg,"danger","top","right");
                        }
                    },
                    error:function (){
                        swal.close(jz);
                        notify("ni ni-bell-55","提现操作","连接服务器失败！","danger","top","right");
                    }
                });
            }
            else {

            }
        } catch (e) {

        }
    });
}
function chaoji_list_fz(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'chaoji_list_fz',
            s: $('#s').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_fz(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_fz(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.zt == 1){
                        zt = '<label class="custom-toggle"><input type="checkbox" ><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz(\'2\',\''+item.id+'\',\''+a.page+'\')"></span></label>';
                    }else{
                        zt = '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz(\'1\',\''+item.id+'\',\''+a.page+'\')"></span></label>';
                    }
                    if(item.apiqx == 0){
                        apiqx = '<label class="custom-toggle"><input type="checkbox" ><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz_api(\'1\',\''+item.id+'\',\''+a.page+'\')"></span></label>';
                    }else{
                        apiqx = '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz_api(\'0\',\''+item.id+'\',\''+a.page+'\')"></span></label>';
                    }
                    if(item.type == 1){
                        type = '<span class="text-danger"><i class="ni ni-tag " style="vertical-align: middle;"></i> 主 站</span>';
                    } else if(item.type == 2){
                        type = '<span class="text-success"><i class="ni ni-tag " style="vertical-align: middle;"></i> 普及版</span>';
                    } else if(item.type == 3){
                        type = '<span class="text-warning"><i class="ni ni-tag " style="vertical-align: middle;"></i> 专业版</span>';
                    } else if(item.type == 4){
                        type = '<span class="text-info"><i class="ni ni-tag " style="vertical-align: middle;"></i> 分站</span>';
                    } else {
                        type = '<span class="text-danger"><i class="ni ni-tag " style="vertical-align: middle;"></i> 未 知</span>';
                    }
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td style="padding-right: 0rem;">\n' +
                        '        <img alt="图片占位符" src="http://q1.qlogo.cn/g?b=qq&amp;nk='+item.qq+'&amp;s=640" class="avatar rounded-circle qqtx">\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            <font class="text-muted" style="font-size: 12px;">'+item.id+' - '+item.name+'</font><br>\n' +
                        '            <font class="font-weight-bold text-primary" style="font-size: 14px;">'+item.u1+'</font>\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <p style="font-size: 0.1rem;font-weight: 100;line-height: 1.5;margin-bottom: 0rem;">\n' +
                        '            '+type+'<br>\n' +
                        '            <font class="text-muted">'+item.qq+'</font>\n' +
                        '        </p>\n' +
                        '    </td>\n' +
                        '    <td class="text-hui text-sms">\n' +
                        '        <span class="text-info">'+item.price+'</span> 元 <a href="javascript:;" onclick="chaoji_set_fzyecz_tcc(\'1\',\''+item.id+'\',\''+a.page+'\')" class="text-success">加款</a> <a href="javascript:;" onclick="chaoji_set_fzyecz_tcc(\'2\',\''+item.id+'\',\''+a.page+'\')" class="text-danger">扣款</a><br>累计消费：'+item.leiji+' 元\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-hui">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td id="'+item.id+'-zt">\n' +
                        zt+
                        '    </td>\n' +
                        '    <td id="'+item.id+'-qx">\n' +
                        apiqx+
                        '    </td>\n' +
                        '    <td>\n' +
                        item.fuchi_bl+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.yh+'</span> <span class="text-hui">位</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.dg+'</span> <span class="text-hui">个</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.dl+'</span> <span class="text-hui">位</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info font-weight-bold">'+item.km+'</span> <span class="text-hui">张</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_fzyecz_tcc(t,id,page){
    if(t == 1){
        ts = '超级后台加款';
    } else if(t == 2){
        ts = '超级后台扣款';
    }
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('站点ID：'+id+' - '+ts);
    $('#modal-body').html('' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">操作金额：</span> ' +
        '        </div>' +
        '        <input type="text" id="je" class="form-control is-invalid">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">事件描述：</span> ' +
        '        </div>' +
        '        <input type="text" id="ms" class="form-control is-invalid" value="'+ts+'">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="chaoji_set_fzyecz(\''+id+'\',\''+t+'\',\''+page+'\')">确 定</button>\n' +
        '</div>\n' +
        '');
    $('#exampleModal').modal({backdrop:false});
}
function chaoji_set_fzyecz(id,t,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_setzdye",
            t: t,
            id: id,
            je: $('#je').val(),
            ms: $('#ms').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                notify("ni ni-bell-55","余额操作",a.msg,"success","top","right");
                chaoji_list_fz(page);
            } else {
                notify("ni ni-bell-55","余额操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","余额操作","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_fz(t,id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fz",
            id: id,
            t: t,
            page: page
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "站点操作",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $('#'+a.id+"-zt").html(a.html);
                }, 1000);
            } else {
                notify("ni ni-bell-55","站点操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","站点操作","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_fz_api(t,id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fz_api_qx",
            id: id,
            t: t,
            page: page
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "站点操作",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $('#'+a.id+"-qx").html(a.html);
                }, 1000);
            } else {
                notify("ni ni-bell-55","站点操作",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","站点操作","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_fzfc_tcc(t,id,page){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('修改扶持倍率['+id+']');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">扶持倍率</span>\n' +
        '        </div>\n' +
        '        <input type="number" class="form-control" id="fuchi_bl" placeholder="填0则关闭该站点扶持功能" value="'+t+'">\n' +
        '        <div class="input-group-append">\n' +
        '            <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">%</font></font></span>\n' +
        '        </div>'+
        '    </div>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onClick="chaoji_set_fzfc(\''+id+'\',\''+page+'\')">保 存</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function chaoji_set_fzfc(id,page){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_fc",
            id: id,
            fc: $('#fuchi_bl').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "站点扶持",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    gbtcc();
                    chaoji_list_fz(page);
                }, 1500);
            } else {
                notify("ni ni-bell-55","站点扶持",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","站点扶持","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_set_mail(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_set_mail",
            mail_zh: $('#mail_zh').val(),
            mail_pass: $('#mail_pass').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "邮箱配置",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","邮箱配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","邮箱配置","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_zhaohui(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_jsyzh",
            uid: $('#uid').val(),
            qq: $('#qq').val(),
            xid: $('#xid').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "找回账号",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","找回账号",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","找回账号","连接服务器失败！","danger","top","right");
        }
    });
}

function chaoji_add_zf_tcc(){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('添加支付对接');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">对接域名</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="djym" placeholder="例：http://*****/">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">商户ID</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="shid" placeholder="请输入商户ID">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">商户KEY</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="shkey" placeholder="请输入商户KEY">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">备注信息</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="bz" placeholder="不填为空即可">\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div className="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onClick="chaoji_add_zf()">添 加</button>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function chaoji_add_zf(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "chaoji_addzf",
            djym: $('#djym').val(),
            shid: $('#shid').val(),
            shkey: $('#shkey').val(),
            bz: $('#bz').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "添加支付对接",
                    message: a.msg
                }, {
                    element: "body",
                    type: "success",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                });
                setTimeout(function() {
                    gbtcc();
                    $.pjax.reload('#panel');
                }, 1000);
            } else {
                notify("ni ni-bell-55","添加后缀",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","添加后缀","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_list_zf(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'chaoji_list_zf',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_zf(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="chaoji_list_zf(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-warning"></i><span class="status">'+item.ym+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <span class="status">'+item.did+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <span class="status">'+item.dkey+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <span class="status">'+item.bz+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <button class="btn btn-sm btn-danger" type="button" onclick="chaoji_del_zf(\''+item.id+'\',\''+a.page+'\')">\n' +
                        '            <span class="btn-inner--icon"><i class="ni ni-basket"></i></span>\n' +
                        '        </button>\n' +
                        '    </td>\n'+
                        '</tr>'
                    );
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#list").html('');
                $("#fylist").hide();
                $("#tslist").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function chaoji_del_zf(id,page){
    Swal.fire({
        title: "删除对接",
        text: "删除后可能会造成支付异常请谨慎操作！",
        showCancelButton: !0,
        buttonsStyling: !1,
        confirmButtonClass: "btn btn-danger",
        confirmButtonText: "确定",
        cancelButtonClass: "btn btn-secondary",
        cancelButtonText: "取消"
    }).then((isConfirm) => {
        try {
            if (isConfirm.value) {
                var jz = swal({
                    title: "请稍后...",
                    showConfirmButton: !1
                });
                $.ajax({
                    url: './api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        mod: "chaoji_del_zf",
                        id: id
                    },
                    success: function (a) {
                        swal.close(jz);
                        if(a.code == 0){
                            $.notify({
                                icon: "ni ni-bell-55",
                                title: "删除支付",
                                message: a.msg
                            }, {
                                element: "body",
                                type: "success",
                                placement: {
                                    from: "top",
                                    align: "right"
                                },
                                template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                            });
                            setTimeout(function() {
                                chaoji_list_zf(page);
                            }, 1000);
                        } else {
                            notify("ni ni-bell-55","删除支付",a.msg,"danger","top","right");
                        }
                    },
                    error:function (){
                        swal.close(jz);
                        notify("ni ni-bell-55","删除后缀","连接服务器失败！","danger","top","right");
                    }
                });
            }
            else {

            }
        } catch (e) {

        }
    });
}