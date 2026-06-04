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
        '    <input type="text" class="form-control form-control-sm" value="'+qq+'" disabled>\n' +
        '</div>' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">登录密码</label>' +
        '    <input type="text" id="pass" class="form-control form-control-sm" placeholder="不修改为空即可"> \n' +
        '</div>'+
        '<div class="text-center"><button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">放 弃</button><button type="button" onclick="setuser()" class="btn btn-primary btn-sm">修 改</button></div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function kmxd(t) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('卡密下单');
    $('#modal-body').html('' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">卡密：</span> ' +
        '        </div>' +
        '        <input type="text" id="km" class="form-control is-invalid">\n' +
        '    </div>\n' +
        '</div>'+
        '<div class="text-center">' +
        '    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">放 弃</button>' +
        '    <button type="button" onclick="kmxds('+t+')" class="btn btn-primary btn-sm">确 定</button>' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function gxmm(id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('更新挂机QQ密码');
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
        '    <button type="button" onclick="gxmms('+id+')" class="btn btn-primary btn-sm">确 定</button>' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function bcfzxx(id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('补充站点信息');
    $('#modal-body').html('' +
        '<div class="form-group">' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">名称</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="wzmc" placeholder="请输入网站名称 如：某某代练">\n' +
        '    </div>' +
        '</div>' +
        '<div class="form-group">' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">账号</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="user" placeholder="管理员账号">\n' +
        '    </div>' +
        '</div>' +
        '<div class="form-group">' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">密码</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="pass" placeholder="管理员密码">\n' +
        '    </div>' +
        '</div>' +
        '<div class="form-group">' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">QQ</span>\n' +
        '        </div>\n' +
        '        <input type="text" class="form-control" id="lxqq" placeholder="请输入管理员联系QQ">\n' +
        '    </div>' +
        '</div>' +
        '<div class="text-center"><button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">放 弃</button><button type="button" onclick="bcfzxxs('+id+')" class="btn btn-primary btn-sm">保 存</button></div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function ggtcc() {
    $('#exampleModalLabel').html('网站公告');
    $('#modal-body').html('\n' +
        '<div class="list-group list-group-flush" id="gglist"></div>\n' +
        '<div class="card-footer py-4" id="fylist-g">\n' +
        '   <nav aria-label="Page navigation example">\n' +
        '       <ul class="pagination justify-content-center">\n' +
        '           <li class="page-item" id="page-g_s">\n' +
        '               <a class="page-link" href="javascript:;"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>\n' +
        '           </li>\n' +
        '           <li class="page-item active"><a class="page-link" href="javascript:;" id="page-g">0</a></li>\n' +
        '           <li class="page-item" id="page-g_x">\n' +
        '               <a class="page-link" href="javascript:;"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>\n' +
        '           </li>\n' +
        '       </ul>\n' +
        '    </nav>\n' +
        '</div>\n' +
        '<div class="card-body text-center" id="tslist-g" style="display:none">\n' +
        '    <div class="display-2">' +
        '        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>' +
        '    </div>\n' +
        '    <span class=" text-muted">管理员还未发布公告</span>\n' +
        '</div>\n' +
        '');
    $('#exampleModal').modal({backdrop:false});
    $("#modal-body").css({"padding": "0rem"});
    wzgg(1);
}
function xf(qq,xm,id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 开通或续费');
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
        '</div>' +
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
        '    <span>下单价格：</span>\n' +
        '    <span class="text-warning font-weight-600" id="xdjg">0.00</span> RMB\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yexd(2)">下 单/续 费</button>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-outline-warning btn-lg btn-block" onclick="kmxd(2)">卡 密 下 单</button>\n' +
        '</div>'
    );
    dgxm(xm);
    $('#exampleModal').modal({backdrop:false});
}
function dgjl(qq,id) {
    $('#modal-body').css("padding","0rem");
    $('#exampleModalLabel').html('QQ:'+qq+' 操作记录');
    $('#modal-body').html('' +
        '<div class="table-responsive">\n' +
        '    <table class="table align-items-center table-flush" style="margin-bottom: 0rem;">\n' +
        '        <thead class="thead-light">\n' +
        '            <tr>\n' +
        '                <th scope="col">事件</th>\n' +
        '                <th scope="col">时间</th>\n' +
        '            </tr>\n' +
        '        </thead>\n' +
        '        <tbody class="list" id="dgjllist">\n' +
        '        </tbody>\n' +
        '   </table>\n' +
        '   <div class="card-body text-center" id="tslist" style="display:none">\n' +
        '       <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>\n' +
        '       <span class=" text-muted">没有查询到相应记录</span>\n' +
        '   </div>\n' +
        '</div>\n' +
        '<div class="card-footer py-4" id="fylist">\n' +
        '   <nav aria-label="Page navigation example">\n' +
        '       <ul class="pagination justify-content-center">\n' +
        '           <li class="page-item" id="page_s">\n' +
        '               <a class="page-link" href="javascript:;"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>\n' +
        '           </li>\n' +
        '           <li class="page-item active"><a class="page-link" href="javascript:;" id="page">0</a></li>\n' +
        '           <li class="page-item" id="page_x">\n' +
        '               <a class="page-link" href="javascript:;"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>\n' +
        '           </li>\n' +
        '       </ul>\n' +
        '    </nav>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
    dgjls(1,id);
}
function xggjsj(id,qq,sj) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 修改挂机时间');
    $('#modal-body').html('' +
        '<div class="form-group"><div class="input-group">\n' +
        '    <div class="input-group-prepend">\n' +
        '        <span class="input-group-text">挂机时间</span>\n' +
        '    </div>\n' +
        '    <input type="text" id="gjsj" class="form-control" value="'+sj+'">\n' +
        '</div></div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="gxsjs(\''+id+'\')">修 改 时 间</button>\n' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function bg(qq,id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 补挂或验证');
    $('#modal-body').html('' +
        '<div class="card-body text-center" id="xtdl">\n' +
        '    <div class="display-2">' +
        '        <i class="fa fa-refresh xuanzhuan" aria-hidden="true"></i>' +
        '    </div>\n' +
        '    <span class=" text-muted">系统正在登录中请稍后</span>\n' +
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
    exectask(id,qq);
}
function sjhdl(qq,id){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 手机号登录');
    $('#modal-body').html('' +
        '<div class="form-group text-center">\n' +
        '    <p><span class="text-danger text-sms">使用前请先在 手机QQ -> 设置 -> 手机号码 -> 开启“通过手机号登录”</span></p>\n' +
        '</div>' +
        '<div class="form-group"><div class="input-group">\n' +
        '    <div class="input-group-prepend">\n' +
        '        <span class="input-group-text">手机号</span>\n' +
        '    </div>\n' +
        '    <input type="number" id="sjh" class="form-control" placeholder="请输入QQ绑定的手机号码">\n' +
        '</div></div>'+
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="ghsjh_s('+id+','+qq+')">确 定</button>\n' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
    $.getScript("./assets/js/TCapIframeApi.js");
}
function smyz(id,rwm,qq) {
    $("#modal-body").removeAttr("style");
    $('#modal-body').html('' +
        '<div class="form-group text-center" id="erweima">\n' +
        '</div>\n'+
        '<div class="form-group text-center">\n' +
        '    <p class="text-success" style="font-size: 0.7rem;">请使用QQ手机扫描二维码，并授权<span class="text-danger">通过验证</span></p>'+
        '    <p class="text-hui" style="font-size: 0.7rem;">请在手机QQ登录<span class="text-info">'+qq+'</span>后扫码，其他QQ扫描无效</p>'+
        '</div>\n'+
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yzrwm(\''+id+'\',\''+qq+'\')">' +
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
function dxyz(id,bd,qq) {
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
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="tjyzm(\''+id+'\',\''+qq+'\')">' +
        '        <span class="btn-inner--text">提交验证码</span>'+
        '    </button>' +
        '</div>\n'
    );
}
function gxdq(qq,id,dq) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 修改挂机地区');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">挂机地区</span>\n' +
        '        </div>\n' +
        '        <select class="form-control" id="gjdq">\n' +
        '        </select>\n' +
        '    </div>\n' +
        '</div>' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="gxdqs(\''+id+'\')">修 改 地 区</button>\n' +
        '</div>'
    );
    dgdq(dq);
    $('#exampleModal').modal({backdrop:false});
}
function bdsj_tcc(yz){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('绑定手机号');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group mb-3">\n'+
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">手机号</span>\n' +
        '        </div>\n' +
        '        <input type="number" class="form-control" placeholder="请输入手机号" id="sjh">\n'+
        '        <div class="input-group-append">\n'+
        '               <button class="btn btn-outline-primary" type="button" id="sendsms">发送验证码</button>\n'+
        '        </div>\n'+
        '    </div>\n'+
        '</div>\n'+
        '<div class="form-group">' +
        '    <div class="input-group">\n' +
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">验证码</span>\n' +
        '        </div>\n' +
        '        <input type="number" id="code" class="form-control" placeholder="请输入手机验证码">\n' +
        '    </div>' +
        '</div>\n' +
        '<div class="form-group">' +
        '    <div id="captcha"></div>' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" id="smscode">绑 定</button>\n' +
        '</div>'
    );

    initGeetest4({
        captchaId: yz,
        product: 'popup',
        language: "zho",
        riskType:'slide',
        nativeButton:{
            width: '100%'
        }
    },function (captcha) {
        captcha.appendTo("#captcha");
        $("#sendsms").click(function(){
            var sjh = $('#sjh').val();
            if (sjh == ""){
                return notify("ni ni-bell-55","发送验证","请输入需要绑定的手机号～","danger","top","center");
            }
            var result = captcha.getValidate();
            if (!result) {
                return notify("ni ni-bell-55","发送验证","请先完成验证～","danger","top","center");
            }
            var jz = swal({
                title: "请稍后...",
                showConfirmButton: !1
            });
            $.ajax({
                url: './api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    mod: "sendsms_r",
                    sjh: sjh,
                    lot_number: result.lot_number,
                    captcha_output: result.captcha_output,
                    pass_token: result.pass_token,
                    gen_time: result.gen_time
                },
                success: function (a) {
                    swal.close(jz);
                    if(a.code == 0){
                        captcha.reset();
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "发送验证",
                            message: a.msg
                        }, {
                            element: "body",
                            type: "success",
                            placement: {
                                from: "top",
                                align: "center"
                            },
                            template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        });
                    }else{
                        captcha.reset();
                        return notify("ni ni-bell-55","发送验证",a.msg,"danger","top","center");
                    }
                },
                error:function (){
                    swal.close(jz);
                    captcha.reset();
                    return notify("ni ni-bell-55","发送验证","连接服务器失败～","danger","top","center");
                }
            });
        });

        $("#smscode").click(function(){
            var sjh = $('#sjh').val();
            var code = $('#code').val();
            if (sjh == "" || code == ""){
                return notify("ni ni-bell-55","绑定手机","请输入需要绑定的手机号～","danger","top","center");
            }
            var result = captcha.getValidate();
            if (!result) {
                return notify("ni ni-bell-55","绑定手机","请先完成验证～","danger","top","center");
            }
            var jz = swal({
                title: "请稍后...",
                showConfirmButton: !1
            });
            $.ajax({
                url: './api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    mod: "smscode_r",
                    sjh: sjh,
                    code: code,
                    lot_number: result.lot_number,
                    captcha_output: result.captcha_output,
                    pass_token: result.pass_token,
                    gen_time: result.gen_time
                },
                success: function (a) {
                    swal.close(jz);
                    if(a.code == 0){
                        captcha.reset();
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "绑定手机",
                            message: a.msg
                        }, {
                            element: "body",
                            type: "success",
                            placement: {
                                from: "top",
                                align: "center"
                            },
                            template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        });
                        setTimeout(function() {
                            $.pjax.reload('#panel');
                        }, 2000);
                    }else{
                        captcha.reset();
                        return notify("ni ni-bell-55","绑定手机",a.msg,"danger","top","center");
                    }
                },
                error:function (){
                    swal.close(jz);
                    captcha.reset();

                }
            });
        });
    });

    $('#exampleModal').modal({backdrop:false});
}
function hddh_tcc(page,yz,id){
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('活动兑换');
    $('#modal-body').html('' +
        '<div class="form-group">\n' +
        '    <div class="input-group mb-3">\n'+
        '        <div class="input-group-prepend">\n' +
        '            <span class="input-group-text">QQ</span>\n' +
        '        </div>\n' +
        '        <input type="number" class="form-control" placeholder="请输入需要兑换的QQ账号" id="qq">\n'+
        '    </div>\n'+
        '</div>\n'+
        '<div class="form-group">' +
        '    <div id="captcha"></div>' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" id="hddh">兑 换</button>\n' +
        '</div>'
    );

    initGeetest4({
        captchaId: yz,
        product: 'popup',
        language: "zho",
        riskType:'slide',
        nativeButton:{
            width: '100%'
        }
    },function (captcha) {
        captcha.appendTo("#captcha");
        $("#hddh").click(function(){
            var qq = $('#qq').val();
            if (qq == ""){
                return notify("ni ni-bell-55","活动兑换","请输入需要兑换的QQ账号～","danger","top","right");
            }
            var result = captcha.getValidate();
            if (!result) {
                return notify("ni ni-bell-55","活动兑换","请先完成验证～","danger","top","right");
            }
            var jz = swal({
                title: "请稍后...",
                showConfirmButton: !1
            });
            $.ajax({
                url: './api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    mod: "hddh",
                    qq: qq,
                    id: id,
                    lot_number: result.lot_number,
                    captcha_output: result.captcha_output,
                    pass_token: result.pass_token,
                    gen_time: result.gen_time
                },
                success: function (a) {
                    swal.close(jz);
                    if(a.code == 0){
                        captcha.reset();
                        $('#exampleModal').modal('hide');
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "活动兑换",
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
                            hdlist(page);
                        }, 2500);
                    }else{
                        captcha.reset();
                        return notify("ni ni-bell-55","活动兑换",a.msg,"danger","top","right");
                    }
                },
                error:function (){
                    swal.close(jz);
                    captcha.reset();
                    return notify("ni ni-bell-55","活动兑换","连接服务器失败～","danger","top","right");
                }
            });
        });
    });

    $('#exampleModal').modal({backdrop:false});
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
function shouhou(t) {
    if(t == 1){
        bt = '售后客服';
    } else if(t == 2){
        bt = '售后群聊';
    }

    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "shouhou",
            t: t
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $("#modal-body").removeAttr("style");
                $('#exampleModalLabel').html(bt);
                $('#modal-body').html(a.text);
                $('#exampleModal').modal({backdrop:false});
            } else {
                notify("ni ni-bell-55",bt,a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55",bt,"连接服务器失败！","danger","top","right");
        }
    });
}
function setuser() {
    var pass = $('#pass').val();
    if(pass == "" || pass == null){
        $('#exampleModal').modal('hide')
        return;
    }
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
            pass: pass
        },
        success: function (a) {
            swal.close(jz);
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
                setTimeout(function() {
                    window.location = "/index.php?mod=login"
                }, 2500);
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
function yhcz() {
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
            mod: "yecz",
            je: $('#price').val(),
            t: $("input[name='custom-radio-1']:checked").val()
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
function yhsm() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "yesm",
            t: $("input[name='custom-radio-1']:checked").val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "用户实名",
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
                notify("ni ni-bell-55","用户实名",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","用户实名","连接服务器失败！","danger","top","right");
        }
    });
}
function fy(t) {
    if(t == 1){
        notify("ni ni-bell-55","数据列表","当前页面已经是首页","warning","top","right");
    } else if (t == 2){
        notify("ni ni-bell-55","数据列表","当前页面已经是尾页","warning","top","right");
    }
}
function ddlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'ddlist',
            d: $('#ddh').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#ddlist").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="ddlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="ddlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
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

                    $('#ddlist').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <a href="javascript:;" class="font-weight-bold">'+item.ddh+'</a>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-'+zfc+'"></i>\n' +
                        '            <span class="status">'+zf+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td class="budget">\n' +
                        '        $'+item.price+' CNY\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.t1+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-pill badge-'+ztc+'">'+zt+'</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                    '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#ddlist").html('');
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
function dljg(t) {
    $("#dljg").html('0.00');
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "dljg",
            t: t
        },
        success: function (a) {
            if(a.code == 0){
                $("#dljg").html(a.jg);
            } else {
                notify("ni ni-bell-55","开通代理",a.msg,"danger","top","right");
            }
        },
        error:function (){
            notify("ni ni-bell-55","开通代理","连接服务器失败！","danger","top","right");
        }
    });
}
function fzjg(t) {
    $("#fzjg").html('0.00');
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "fzjg",
            t: t
        },
        success: function (a) {
            if(a.code == 0){
                $("#fzjg").html(a.jg);
            } else {
                notify("ni ni-bell-55","开通分站",a.msg,"danger","top","right");
            }
        },
        error:function (){
            notify("ni ni-bell-55","开通分站","连接服务器失败！","danger","top","right");
        }
    });
}
function ktdl() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "ktdl",
            t: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                notify("ni ni-bell-55","开通代理",a.msg,"success","top","right");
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
function sckm() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "sckm",
            t: $('#xm').val(),
            sc: $('#gjsc').val(),
            dw: $('#sjdw').val(),
            z: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#kmsc').html('');
                notify("ni ni-bell-55","生成卡密",a.msg,"success","top","right");
                $.each(a.data, function(i, item) {
                    $('#kmsc').append('<li class="list-group-item" style="padding:0 0"><div class="checklist-item checklist-item-success"><div class="checklist-info"><h5 class="checklist-title mb-0">'+item.km+'</h5></div></div></li>');
                });
                //kmlist(1);
            } else {
                notify("ni ni-bell-55","生成卡密",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","生成卡密","连接服务器失败！","danger","top","right");
        }
    });
}
function kmlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'kmlist',
            k: $('#km').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#kmlist").html('');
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
                        jz = '';
                    } else if(item.zt == 2){
                        css = 'danger';
                        zt = '<span class="badge badge-pill badge-'+css+'">已使用</span>';
                        jz = 'checklist-item-checked';
                    }

                    $('#kmlist').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <div class="checklist-item checklist-item-'+css+' '+jz+'">' +
                        '            <div class="checklist-info">' +
                        '                <h5 class="checklist-title mb-0">'+item.km+'</h5>' +
                        '            </div>' +
                        '        </div>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-success"></i>\n' +
                        '            <span class="status">'+item.lx+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.scsj+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.sysj+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.syz+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '         '+zt+'\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '         <button class="btn btn-sm btn-danger" type="button" onclick="kmdel('+item.id+','+a.page+')">\n' +
                        '             <span class="btn-inner--icon"><i class="ni ni-basket"></i></span>\n' +
                        '         </button>\n' +
                        '    </td>\n' +
                        '</tr>'
                    );
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#kmlist").html('');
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
function kmdel(id,page) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "kmdel",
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
}
function jcqq() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "jcqq",
            qq: $('#xdqq').val(),
            pass: $('#xdmm').val(),
            dq: $('#diqu').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $("#zxxd").show();
                $("#dyb").hide();
                $("#kmxd").show();
                dgxm();
            } else if(a.code == -4){
                Swal.fire({
                    title: "找回找回！",
                    text: "该QQ账号已在其他用户下单是否找回QQ到当前用户旗下",
                    type: "warning",
                    showCancelButton: !0,
                    buttonsStyling: !1,
                    confirmButtonClass: "btn btn-danger",
                    confirmButtonText: "找回",
                    cancelButtonClass: "btn btn-secondary",
                    cancelButtonText: "算了"
                }).then((isConfirm) => {
                    try {
                        if (isConfirm.value) {
                            zhqq(2);
                        }
                        else {

                        }
                    } catch (e) {

                    }
                });
            }  else {
                notify("ni ni-bell-55","代练下单",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代练下单","连接服务器失败！","danger","top","right");
        }
    });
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
            mod: "dgjg",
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
function yexd(t=1) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "yexd",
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
                    if(t == 2){
                        $('#exampleModal').modal('hide');
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    } else {
                        $.pjax({ url: '/index.php?mod=set&qq='+a.qq+'', container: '#panel' });
                        //window.location = "/index.php?mod=set&qq="+a.qq
                    }
                }, 2500);
            } else if(a.code == -2){
                Swal.fire({
                    title: "余额不足！",
                    text: "当前账户余额不足以本次下单",
                    type: "warning",
                    showCancelButton: !0,
                    buttonsStyling: !1,
                    confirmButtonClass: "btn btn-danger",
                    confirmButtonText: "去充值",
                    cancelButtonClass: "btn btn-secondary",
                    cancelButtonText: "算了"
                }).then((isConfirm) => {
                    try {
                        if (isConfirm.value) {
                            $.pjax({ url: '/index.php?mod=cz', container: '#panel' });
                        }
                        else {

                        }
                    } catch (e) {

                    }
                });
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
function kmxds(t=1) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "kmxd",
            km: $('#km').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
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
                    if(t == 2){
                        $('#exampleModal').modal('hide');
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    } else {
                        $.pjax({ url: '/index.php?mod=set&qq='+a.qq+'', container: '#panel' });
                        //window.location = "/index.php?mod=set&qq="+a.qq
                    }
                    //window.location = "/index.php?mod=set&qq="+a.qq
                }, 2500);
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
function gxmms(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "gxmm",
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
                    $.pjax.reload('#panel');
                    //window.location.reload();
                }, 2500);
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
function qqdel(id) {
    Swal.fire({
        title: "你确定？",
        text: "将会清除该账号的所有操作记录!",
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
                        mod: "qqdel",
                        id: id
                    },
                    success: function (a) {
                        swal.close(jz);
                        if(a.code == 0){
                            $.notify({
                                icon: "ni ni-bell-55",
                                title: "删除代练",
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
                                //window.location.reload();
                            }, 2500);
                        } else {
                            notify("ni ni-bell-55","删除代练",a.msg,"danger","top","right");
                        }
                    },
                    error:function (){
                        swal.close(jz);
                        notify("ni ni-bell-55","删除代练","连接服务器失败！","danger","top","right");
                    }
                });
            }
            else {

            }
        } catch (e) {

        }
    });
}
function yelist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'yelist',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#yelist").html('');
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

                    $('#yelist').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-'+lxc+'"></i><span class="status">'+lx+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-danger">'+item.c3+'</span>\n' +
                        '    </td>\n' +
                        '    <td class="budget">\n' +
                                 item.c1+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-info">'+item.c2+'</span>\n' +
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
function qqlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'qqlist',
            q: $('#qq').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#dllist").html('');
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
                    $('#dllist').append('' +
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
                        '        <button class="btn btn-sm btn-outline-danger" type="button" onclick="qqdel('+item.id+')">\n' +
                        '            <span class="btn-inner--icon"><i class="fa fa-trash"></i></span>\n' +
                        '        </button>\n' +
                        '        <button class="btn btn-sm btn-outline-warning" type="button" onclick="gxmm('+item.id+')">\n' +
                        '            <span class="btn-inner--icon"><i class="fa fa-undo"></i></span>\n' +
                        '        </button>\n' +
                        '        <a class="btn btn-sm btn-outline-info" href="./index.php?mod=set&qq='+item.qq+'">\n' +
                        '            <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>\n' +
                        '        </a>\n' +
                        '    </td>\n' +
                        '</tr>' +
                    '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#dllist").html('');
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
function hdlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'hdlist',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#list").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="hdlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="hdlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    if(item.xm == "ut"){
                        xm = '豪华全套';
                        xmc = 'success';
                    } else if(item.xm == "dt"){
                        xm = '等级套装';
                        xmc = 'warning';
                    } else if(item.xm == "kz"){
                        xm = '签到套装';
                        xmc = 'warning';
                    } else if(item.xm == "zl"){
                        xm = '扩展套装';
                        xmc = 'info';
                    }else{
                        xm = '未知项目';
                        xmc = 'warning';
                    }

                    if(item.unit == "e"){
                        unit = 'x 永久';
                    }else{
                        if(item.unit == "d"){
                            unit = 'x '+item.num+'天';
                        }else if(item.unit == "m"){
                            unit = 'x '+item.num+'月';
                        }else if(item.unit == "y"){
                            unit = 'x '+item.num+'年';
                        }else{
                            unit = '未知';
                        }
                    }

                    if(item.t2 == null || item.t2 == ""){
                        t2 = '-';
                    }else{
                        t2 = item.t2;
                    }


                    if(item.zt == 1){
                        zt = '未兑换';
                        ztc = 'success';
                        dh = '<button class="btn btn-sm btn-outline-success" type="button" onclick="hddh_tcc(\''+page+'\',\''+yzid+'\',\''+item.id+'\')">兑 换</button>';
                    } else if(item.zt == 2){
                        zt = '已兑换';
                        ztc = 'danger';
                        dh = '<span class="text-muted">-</span>';
                    } else {
                        zt = '未知错误';
                        ztc = 'danger';
                        dh = '<span class="text-muted">-</span>';
                    }

                    if(item.dhqq == null || item.dhqq == ""){
                        dhqq = '<span class="text-muted">-</span>';
                    }else{
                        dhqq = '<span class="text-danger">'+item.dhqq+'</span>';
                    }

                    $('#list').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <a href="javascript:;" class="font-weight-bold">'+item.ddh+'</a>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-dot mr-4">\n' +
                        '            <i class="bg-'+xmc+'"></i>\n' +
                        '            <span class="status">'+xm+' '+unit+'</span>\n' +
                        '        </span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.t1+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+t2+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                                 dhqq+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="badge badge-pill badge-'+ztc+'">'+zt+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                                 dh+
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
function sjqqlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'qqlist',
            q: $('#qq').val(),
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#dllist").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="sjqqlist(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="sjqqlist(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#dllist').append('' +
                        '<tr>\n' +
                        '    <td style="padding-right: 0rem;">\n' +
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
                        '    <td class="text-right">\n' +
                        '        <div class="dropdown">\n' +
                        '            <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">\n' +
                        '                <i class="fas fa-ellipsis-v"></i>\n' +
                        '            </a>\n' +
                        '            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow text-hui">\n' +
                        '               <a class="dropdown-item" onclick="qqdel('+item.id+')">删除</a>\n' +
                        '               <a class="dropdown-item" onclick="gxmm('+item.id+')">更新密码</a>\n' +
                        '               <a class="dropdown-item text-hui" href="./index.php?mod=set&qq='+item.qq+'">管理</a>\n' +
                        '            </div>\n' +
                        '        </div>\n' +
                        '    </td>\n' +
                        '</tr>' +
                    '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#dllist").html('');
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
function fzlist(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'ktfzlist',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#fzlist").html('');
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
                    if(item.lx == 1){
                        wzlx = '<span class="badge badge-pill badge-danger">主站</span>';
                    }else if(item.lx == 2){
                        wzlx = '<span class="badge badge-pill badge-info">普及版分站</span>';
                    }else if(item.lx == 3){
                        wzlx = '<span class="badge badge-pill badge-success">专业版分站</span>';
                    }else if(item.lx == 4){
                        wzlx = '<span class="badge badge-pill badge-warning">尊享版分站</span>';
                    }
                    if(item.zt == 1){
                        zt = '<a class="btn btn-outline-info btn-sm" href="http://'+item.url+'" target="_blank">访问首页</a>';
                    }else if(item.zt == 2){
                        zt = '<button type="button" class="btn btn-outline-danger btn-sm" onclick="bcfzxx('+item.id+')">补充信息</button>';
                    }
                    $('#fzlist').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <a href="javascript:;" class="font-weight-bold">'+item.ddh+'</a>\n' +
                        '        </td>\n' +
                        '    <td>\n' +
                        item.name+
                        '    </td>\n' +
                        '    <td>\n' +
                        wzlx+
                        '    </td>\n' +
                        '    <td>\n' +
                        item.url+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '    <td>\n' +
                        zt+
                        '    </td>\n' +
                        '</tr>' +
                    '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#fzlist").html('');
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
function ktfz() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "ktfz",
            qz: $('#ymqz').val(),
            hz: $('#ymhz').val(),
            lx: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                fzlist(1);
                bcfzxx(a.ddh);
            } else {
                notify("ni ni-bell-55","搭建站点",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","搭建站点","连接服务器失败！","danger","top","right");
        }
    });
}
function bcfzxxs(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "bcfzxx",
            id: id,
            wzmc: $('#wzmc').val(),
            user: $('#user').val(),
            pass: $('#pass').val(),
            lxqq: $('#lxqq').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "补充订单",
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
                    fzlist(1);
                }, 2500);
            } else {
                notify("ni ni-bell-55","补充订单",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","补充订单","连接服务器失败！","danger","top","right");
        }
    });
}
function wzgg(page) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'new',
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#gglist").html('');
                $("#page-g").html(a.page);

                if(a.s <= 0){
                    $("#page-g_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page-g_s").html('<a class="page-link" href="javascript:;" onclick="wzgg(\''+a.s+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page-g_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page-g_x").html('<a class="page-link" href="javascript:;" onclick="wzgg(\''+a.x+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#gglist').append('' +
                        '<a href="javascript:;" onclick="ckwz('+item.id+')" class="list-group-item list-group-item-action sjgg">\n' +
                        '    <div class="row align-items-center">\n' +
                        '        <div class="col-auto">\n' +
                        '            <i class="ni ni-tag text-'+item.y+'" style="height: 0.9rem;width: 0.6rem;margin-top: 10px;"></i>\n' +
                        '        </div>\n' +
                        '        <div class="col ml--2">\n' +
                        '            <div class="d-flex justify-content-between align-items-center">\n' +
                        '                <div>\n' +
                        '                    <h4 class="mb-0 text-sm">'+item.t+'</h4>\n' +
                        '                </div>\n' +
                        '                <div class="text-right text-muted">\n' +
                        '                    <small>'+item.time+'</small>\n' +
                        '                </div>\n' +
                        '            </div>\n' +
                        '        </div>\n' +
                        '    </div>\n' +
                        '</a>'+
                    '');
                });
                $("#tslist-g").hide();
                $("#fylist-g").show();
            } else if(a.code == -2){
                $("#gglist").html('');
                $("#fylist-g").hide();
                $("#tslist-g").show();
            } else {
                notify("ni ni-bell-55","数据列表",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","数据列表","连接服务器失败！","danger","top","right");
        }
    });
}
function ckwz(id) {
    $("#modal-body").css({"padding": "0rem"});
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'newtext',
            id: id
        },
        success: function (a) {
            if(a.code == 0){
                $('#exampleModalLabel').html('公告详情');
                $('#modal-body').html('<div class="card-body">'+a.text+'</div>');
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
function gjbz1() {
    $('#bzbt').html('<a href="javascript:;" onclick="gjbz2()" class=" text-muted">查看挂机帮助</a>');
    $("#accordionExample").hide();
}
function gjbz2() {
    $('#bzbt').html('<a href="javascript:;" onclick="gjbz1()" class=" text-muted">收起挂机帮助</a>');
    $("#accordionExample").show();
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
            mod: "gnzt",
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
function gnjz() {
    notify("ni ni-bell-55","功能操作","代挂主状态不正常无法操作","danger","top","right");
}
function dgdq(dq) {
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
            mod: "dgdq"
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.each(a.data, function(i, item) {
                    if(dq == item.dq){
                        dqxz = 'selected';
                    }else{
                        dqxz = '';
                    }
                    $('#gjdq').append('<option value="'+item.dq+'" '+dqxz+'>'+item.name+'</option>');
                });
            } else {
                notify("ni ni-bell-55","代练地区",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代练地区","连接服务器失败！","danger","top","right");
        }
    });
}
function gxdqs(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "xgdjdq",
            id: id,
            dq: $('#gjdq').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "更新地区",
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
                    $('#area').html(a.area);
                }, 2500);
            } else {
                notify("ni ni-bell-55","更新地区",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","更新地区","连接服务器失败！","danger","top","right");
        }
    });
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
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    }, 2500);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                }else if(a.status == '密码错误'){
                    notify("ni ni-bell-55","补挂/验证","密码错误,修改密码后重新提交！","danger","top","right");
                } else if (a.status == '滑块验证'){
                    //gbtcc();
                    console.log(a.cap_cd);
                    sinking.setAid(16)
                    sinking.setUids(id)
                    sinking.setData(qq,id, a.sid, a.cap_cd)
                    var url = sinking.getReferer();
                    sinking.init(submitCaptcha,qq,id,1);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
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
function exectask(id,qq) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "exectask",
            id: id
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
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    }, 2500);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                }else if(a.status == '密码错误'){
                    notify("ni ni-bell-55","补挂/验证","密码错误,修改密码后重新提交！","danger","top","right");
                }else if (a.status == '滑块验证'){
                   // gbtcc();
                    console.log(a.cap_cd);
                    sinking.setAid(16)
                    sinking.setUids(id)
                    sinking.setData(qq,id, a.sid, a.cap_cd)
                    var url = sinking.getReferer();
                    sinking.init(submitCaptcha,qq,id,1);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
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
function querystatus(id,qq) {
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
                id: id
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
                            $.pjax.reload('#panel');
                            //window.location.reload();
                        }, 2500);
                    } else if (a.status == '等待打码'){
                        //$('#modal-body').html('');
                        //querystatus(id,qq);
                    } else if (a.status == '登录验证'){
                        clearInterval(querystatus1);
                        if(a.phone != "" || a.phone != null){
                            dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                        }else{
                            dxyzs = '';
                        }
                        if(a.qrdata != "" || a.qrdata != null){
                            smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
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
function tjyzm(id,qq) {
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
            yzm: dxyzm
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
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    }, 2500);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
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
function yzrwm(id,qq) {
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
            id: id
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
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    }, 2500);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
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
            id: id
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
function gbtcc() {
    setTimeout(function(){
        $('#exampleModal').modal('hide');
    },1000);
}
function gxsjs(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "xgdjsj",
            id: id,
            s: $('#gjsj').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "更新时间",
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
                    $('#exetm').html(a.exetm);
                }, 2500);
            } else {
                notify("ni ni-bell-55","更新时间",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","更新时间","连接服务器失败！","danger","top","right");
        }
    });
}
function dgjls(page,id) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'dgczjl',
            id: id,
            page: page
        },
        success: function (a) {
            if(a.code == 0){
                $("#dgjllist").html('');
                $("#page").html(a.page);

                if(a.s <= 0){
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="fy(\'1\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                } else {
                    $("#page_s").html('<a class="page-link" href="javascript:;" onclick="dgjls(\''+a.s+'\',\''+id+'\')"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>');
                }

                if(a.x <= 0){
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="fy(\'2\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                } else {
                    $("#page_x").html('<a class="page-link" href="javascript:;" onclick="dgjls(\''+a.x+'\',\''+id+'\')"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>');
                }

                $.each(a.data, function(i, item) {
                    $('#dgjllist').append('' +
                        '<tr>\n' +
                        '    <td>\n' +
                        '        <span class="text-success">●</span> '+item.msg+
                        '    </td>\n' +
                        '    <td>\n' +
                        '        <span class="text-muted">'+item.time+'</span>\n' +
                        '    </td>\n' +
                        '</tr>' +
                        '');
                });
                $("#tslist").hide();
                $("#fylist").show();
            } else if(a.code == -2){
                $("#dgjllist").html('');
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
function htpz(qq,id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 燃鹅挂机配置');
    $('#modal-body').html('' +
        '<div class="form-group text-center">\n' +
        '    <p style="margin-bottom: 0rem;"><span class="text-hui text-sms">支持设置一个或多个花种ID，多个ID之间用小数点隔开</span></p>\n' +
        '    <p><span class="text-danger text-sms">注：对花种无要求，留空即可，系统会从可种植的花朵中随机种植</span></p>\n' +
        '</div>' +
        '<div class="form-group">\n' +
        '    <textarea class="form-control" id="ht" rows="3"></textarea>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="gjpz(\'2\',\''+id+'\')">保 存</button>\n' +
        '</div>'
    );
    xyxmlb(id,2);
    $('#exampleModal').modal({backdrop:false});
}
function repz(qq,id,re) {
    if(re == 0){
        re0 = 'checked=""';
    }else{
        re0 = '';
    }
    if(re == 1){
        re1 = 'checked=""';
    }else{
        re1 = '';
    }
    if(re == 2){
        re2 = 'checked=""';
    }else{
        re2 = '';
    }
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 燃鹅挂机配置');
    $('#modal-body').html('' +
        '<div class="form-group text-center">\n' +
        '    <p style="margin-bottom: 0rem;"><span class="text-hui text-sms">本功能完成每天代跑200奖券+每日签到+每天4次看广告抽奖</span></p>\n' +
        '    <p><span class="text-danger text-sms">现已支持自动使用奖券进行抽奖，支持超级抽奖和普通抽奖设置</span></p>\n' +
        '</div>' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">奖券抽奖配置</label>\n' +
        '    <div class="row">\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio1" '+re0+' type="radio" value="0">\n' +
        '            <label class="custom-control-label" for="customRadio1">不使用</label>\n' +
        '        </div>\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio2" '+re1+' type="radio" value="1">\n' +
        '            <label class="custom-control-label" for="customRadio2">超级抽奖</label>\n' +
        '        </div>\n' +
        '        <div class="custom-control custom-radio jgbj">\n' +
        '            <input name="custom-radio-1" class="custom-control-input" id="customRadio3" '+re2+' type="radio" value="2">\n' +
        '            <label class="custom-control-label" for="customRadio3">普通抽奖</label>\n' +
        '        </div>\n' +
        '    </div>\n' +
        '    <span class="text-hui text-center text-sms">（超级抽奖45奖券一次，普通抽奖15奖券一次，默认不使用奖券抽奖）</span>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="gjpz(\'1\',\''+id+'\')">保 存</button>\n' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function gjpz(t,id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "gjpz",
            t: t,
            id: id,
            ht: $('#ht').val(),
            re: $('input:radio[name="custom-radio-1"]:checked').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                if(t == 1){
                    $("#repz").removeAttr("onclick");
                    $("#repz").attr("onclick","repz('"+a.qq+"','"+a.id+"','"+a.re+"');");
                }
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "挂机配置",
                    message: "挂机配置已保存成功"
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

                }, 2500);
            } else {
                notify("ni ni-bell-55","挂机配置",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","挂机配置","连接服务器失败！","danger","top","right");
        }
    });
}
function xypz(qq,id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 心悦挂机配置');
    $('#modal-body').html('' +
        '<div class="form-group text-center">\n' +
        '    <p style="margin-bottom: 0rem;"><span class="text-hui text-sms">每天自动领取各手游心悦APP内的游戏礼包和G分签到</span></p>\n' +
        '    <p><span class="text-danger text-sms">注：需要先在心悦俱乐部APP内手动领取一次游戏礼包</span></p>\n' +
        '</div>' +
        '<div class="list-group list-group-flush" id="xylb">\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="xgxyxm(\''+id+'\')">保 存</button>\n' +
        '</div>'
    );
    xyxmlb(id,1);
    $('#exampleModal').modal({backdrop:false});
}
function xyxmlb(id,t) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'xyxmlb',
            id: id,
            t: t
        },
        success: function (a) {
            if(a.code == 0){
                if(t == 1){
                    $.each(a.data, function(i, item) {
                        if(item.mod == 1){
                            checked = 'checked=""';
                        }else{
                            checked = '';
                        }
                        $('#xylb').append('' +
                            '    <a href="javascript:;" class="list-group-item">\n' +
                            '        <div class="row align-items-center">\n' +
                            '            <div class="col-auto xmtpbj">\n' +
                            '                <img alt="" src="./assets/img/'+item.xm+'.png" class="xmimg">\n' +
                            '            </div>\n' +
                            '            <div class="col ml--2" onclick="">\n' +
                            '                <div class="d-flex justify-content-between align-items-center">\n' +
                            '                    <div>\n' +
                            '                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'+item.name+'</span>\n' +
                            '                    </div>\n' +
                            '                </div>\n' +
                            '            </div>\n' +
                            '            <div>\n' +
                            '                <div class="custom-control custom-checkbox mb-3" style="top: 8px;">\n' +
                            '                    <input class="custom-control-input" type="checkbox" '+checked+' id="xy-'+item.xm+'">\n' +
                            '                    <label class="custom-control-label" for="xy-'+item.xm+'"></label>\n' +
                            '                </div>\n' +
                            '            </div> ' +
                            '        </div>\n' +
                            '    </a>\n' +
                            '');
                    });
                } else {

                    $("#ht").html(a.data);
                }
            }else {
                gbtcc();
                notify("ni ni-bell-55","挂机配置",a.msg,"danger","top","right");
            }
        },
        error: function() {
            gbtcc();
            notify("ni ni-bell-55","挂机配置","连接服务器失败！","danger","top","right");
        }
    });
}
function xgxyxm(id) {
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: 'xyxmsz',
            id: id,
            wzry: $("#xy-wzry").prop("checked"),
            hpjy: $("#xy-hpjy").prop("checked"),
            hlddz: $("#xy-hlddz").prop("checked"),
            qqfc: $("#xy-qqfc").prop("checked"),
            smzh: $("#xy-smzh").prop("checked")
        },
        success: function (a) {
            if(a.code == 0){
                notify("ni ni-bell-55","挂机配置","挂机配置已保存成功","success","top","right");
                $('#exampleModal').modal('hide');
            }else {
                notify("ni ni-bell-55","挂机配置",a.msg,"danger","top","right");
            }
        },
        error: function() {
            notify("ni ni-bell-55","挂机配置","连接服务器失败！","danger","top","right");
        }
    });
}
function zhqq(t) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('找回QQ');
    $('#modal-body').html('' +
        '<div id="zh1"><div class="form-group text-center">\n' +
        '    <p class="text-danger" style="font-size: 0.9rem;">请在此处输入QQ号码和QQ密码找回代挂QQ</p>'+
        '</div>\n'+
        '<div class="form-group"><div class="input-group">\n' +
        '    <div class="input-group-prepend">\n' +
        '        <span class="input-group-text">账号</span>\n' +
        '    </div>\n' +
        '    <input type="text" id="zh" class="form-control" placeholder="请输入下单时填写的QQ账号">\n' +
        '</div></div>\n' +
        '<div class="form-group"><div class="input-group">\n' +
        '    <div class="input-group-prepend">\n' +
        '        <span class="input-group-text">密码</span>\n' +
        '    </div>\n' +
        '    <input type="text" id="pass" class="form-control" placeholder="请输入下单时填写的QQ密码">\n' +
        '</div></div></div>\n' +
        '<div id="zh2" style="display:none">' +
        '    <div class="form-group text-center">\n' +
        '        <p class="text-danger" style="font-size: 0.9rem;">通过验证QQ邮箱找回代挂QQ</p>'+
        '    </div>\n'+
        '    <div class="form-group">' +
        '        <div class="input-group">\n' +
        '            <div class="input-group-prepend">\n' +
        '                <span class="input-group-text">账号</span>\n' +
        '            </div>\n' +
        '            <input type="text" id="yxzh" class="form-control" placeholder="请输入下单时填写的QQ账号">\n' +
        '        </div>' +
        '    </div>\n' +
        '    <div class="form-group">\n' +
        '        <div class="input-group mb-3">\n'+
        '            <div class="input-group-prepend">\n' +
        '                <span class="input-group-text">验证码</span>\n' +
        '            </div>\n' +
        '           <input type="text" class="form-control" placeholder="请输入邮箱验证码" id="code">\n'+
        '           <div class="input-group-append">\n'+
        '               <button class="btn btn-outline-primary" type="button" onclick="getqqyzm()">发送验证码</button>\n'+
        '           </div>\n'+
        '        </div>\n'+
        '    </div>\n'+
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <label class="form-control-label">找回方式</label>\n' +
        '    <div class="row">\n' +
        '        <div class="col-lg-3">\n' +
        '            <div class="custom-control custom-radio">\n' +
        '                <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onClick="zhts(1)">\n' +
        '                <label class="custom-control-label" for="customRadio1">站内找回</label>\n' +
        '            </div>\n' +
        '        </div>\n' +
        '        <div class="col-lg-3">\n' +
        '            <div class="custom-control custom-radio">\n' +
        '                <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onClick="zhts(2)">\n' +
        '                <label class="custom-control-label" for="customRadio2">站外找回</label>\n' +
        '            </div>\n' +
        '        </div>\n' +
        '        <div class="col-lg-4">\n' +
        '            <div class="custom-control custom-radio">\n' +
        '                <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3" onClick="zhts(3)">\n' +
        '                <label class="custom-control-label" for="customRadio3">站外找回(邮箱)</label>\n' +
        '            </div>\n' +
        '        </div>\n' +
        '    </div>\n' +
        '</div>\n' +
        '<div class="form-group">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="zhqqs('+t+')">找 回 账 号</button>\n' +
        '</div>\n' +
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <p class="text-danger" style="font-size: 0.8rem;margin-bottom:0;" id="zhts">下单时提示QQ已在其他账号下单，可以在本页面将代挂转移到当前账号下进行使用。</p>'+
        '</div>\n'
    );
    $('#exampleModal').modal({backdrop:false});
}
function zhts(t){
    $('#zhts').html('');
    if(t == 1){
        $("#zh1").show();
        $("#zh2").hide();
        $('#zhts').html('下单时提示QQ已在其他账号下单，可以在本页面将代挂转移到当前账号下进行使用。');
    }else if(t == 2){
        $("#zh1").show();
        $("#zh2").hide();
        $('#zhts').html('如果您在旧版本系统中下单过可使用此方式找回账号。');
    }else if(t == 3){
        $("#zh1").hide();
        $("#zh2").show();
        $('#zhts').html('如果您在旧版本系统中下单过可使用此方式找回账号。');
    }else{
        $('#zhts').html('未知的方式');
    }
}
function getqqyzm(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "getcode",
            yxzh: $('#yxzh').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                notify("ni ni-bell-55","发送邮件",a.msg,"success","top","right");
            } else {
                notify("ni ni-bell-55","发送邮件",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","发送邮件","连接服务器失败！","danger","top","right");
        }
    });
}
function zhqqs(t) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "zhqq",
            qq: $('#zh').val(),
            pass: $('#pass').val(),
            yxzh: $('#yxzh').val(),
            code: $('#code').val(),
            t: $("input[name='custom-radio-1']:checked").val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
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
                    if(t == 1){
                        qqlist(1);
                    } else {
                        $.pjax({ url: '/index.php?mod=qqlist', container: '#panel' });
                        //window.location = "/index.php?mod=qqlist"
                    }
                }, 2500);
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
function dgrz(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "dgrz",
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $("#modal-body").removeAttr("style");
                $('#exampleModalLabel').html('代挂认证');
                $('#modal-body').html('' +
                    '<div class="form-group" style="margin-bottom:10px;">\n' +
                    '    <span class="text-danger text-sms">电脑：右键图片另存为，手机：长按图片保存到手机</span>\n' +
                    '</div>\n' +
                    '<div class="form-group" style="margin-bottom:0;">\n' +
                    '    <img src="'+a.data+'" style="width: 100%;"/>\n' +
                    '</div>'
                );
                $('#exampleModal').modal({backdrop:false});
            } else {
                notify("ni ni-bell-55","代挂认证",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","代挂认证","连接服务器失败！","danger","top","right");
        }
    });
}
function smrz() {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "get_sm",
            xm: $('#xm').val(),
            zjhm: $('#zjhm').val(),
            zjlx: $('#zjlx').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $("#smrz").hide();
                if ((navigator.userAgent.match(/(iPhone|iPod|Android|ios|iOS|iPad|Backerry|WebOS|Symbian|Windows Phone|Phone)/i))) {
                    $("#smrz_ks").show();
                    $("#smrz_ks").html('<a class="btn btn-primary btn-lg btn-block" href="alipays://platformapi/startapp?appId=20000067&url='+encodeURIComponent(a.certifyurl)+'">点击打开支付宝实名</a>');
                }else{
                    $("#smrz_sm").show();
                    $("#erweima").qrcode({
                        width: 300,
                        height:300,
                        text: a.certifyurl,
                        foreground: "#aaa1ff" //前景颜色
                    });
                }

                queryrzjg = setInterval(function(){
                    $.ajax({
                        url: './api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            mod: "queryrzjg",
                            token: a.token
                        },
                        success: function (a) {
                            if(a.code == 0){
                                clearInterval(queryrzjg);
                                if ((navigator.userAgent.match(/(iPhone|iPod|Android|ios|iOS|iPad|Backerry|WebOS|Symbian|Windows Phone|Phone)/i))) {
                                    $("#smrz_ks").html('<div class="card-body text-center"><div class="display-2"><i class="fa fa-check-circle-o" aria-hidden="true"></i></div><span class=" text-muted">已完成实名认证</span></div>');
                                }else{
                                    $("#smrz_sm").html('<div class="card-body text-center"><div class="display-2"><i class="fa fa-check-circle-o" aria-hidden="true"></i></div><span class=" text-muted">已完成实名认证</span></div>');
                                }
                            }
                            // else{
                            //     if ((navigator.userAgent.match(/(iPhone|iPod|Android|ios|iOS|iPad|Backerry|WebOS|Symbian|Windows Phone|Phone)/i))) {
                            //         $("#smrz_ks").html('<div class="card-body text-center"><div class="display-2"><i class="fa fa-times-circle-o" aria-hidden="true"></i></div><span class=" text-muted">认证未通过</span></div>');
                            //     }else{
                            //         $("#smrz_sm").html('<div class="card-body text-center"><div class="display-2"><i class="fa fa-times-circle-o" aria-hidden="true"></i></div><span class=" text-muted">认证未通过</span></div>');
                            //     }
                            // }
                        },
                        error:function (){
                            if ((navigator.userAgent.match(/(iPhone|iPod|Android|ios|iOS|iPad|Backerry|WebOS|Symbian|Windows Phone|Phone)/i))) {
                                $("#smrz_ks").html('<div class="card-body text-center"><div class="display-2"><i class="fa fa-times-circle-o" aria-hidden="true"></i></div><span class=" text-muted">连接服务器失败</span></div>');
                            }else{
                                $("#smrz_sm").html('<div class="card-body text-center"><div class="display-2"><i class="fa fa-times-circle-o" aria-hidden="true"></i></div><span class=" text-muted">连接服务器失败</span></div>');
                            }
                        }
                    });
                }, 5000);
            } else {
                notify("ni ni-bell-55","实名认证",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","实名认证","连接服务器失败！","danger","top","right");
        }
    });
}
function smzf(){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "smzf"
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "实名认证",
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
                notify("ni ni-bell-55","实名认证",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","实名认证","连接服务器失败！","danger","top","right");
        }
    });
}
function ghzh(qq,id) {
    $("#modal-body").removeAttr("style");
    $('#exampleModalLabel').html('QQ:'+qq+' 更换挂机账号');
    $('#modal-body').html('' +
        '<div class="form-group text-center">\n' +
        '    <p style="margin-bottom: 0rem;"><span class="text-hui text-sms">已更换过一次后，不支持再次更换</span></p>\n' +
        '    <p><span class="text-danger text-sms">下单时间已超过24小时，不再支持更换QQ号码</span></p>\n' +
        '</div>' +
        '<div class="form-group has-danger">\n' +
        '    <div class="input-group input-group-merge">\n' +
        '        <div class="input-group-prepend">' +
        '            <span class="input-group-text">账号：</span> ' +
        '        </div>' +
        '        <input type="text" id="qq" class="form-control is-invalid">\n' +
        '    </div>\n' +
        '</div>'+
        '<div class="form-group" style="margin-bottom:0;">\n' +
        '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="ghzhs('+id+')">更 换</button>\n' +
        '</div>'
    );
    $('#exampleModal').modal({backdrop:false});
}
function ghzhs(id) {
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "changeqq",
            id: id,
            qq: $('#qq').val()
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "更换账号",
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
                    //window.location.reload();
                }, 2500);
            } else {
                notify("ni ni-bell-55","更换账号",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);
            notify("ni ni-bell-55","更换账号","连接服务器失败！","danger","top","right");
        }
    });
}
function qq_bdsj(id){
    var jz = swal({
        title: "请稍后...",
        showConfirmButton: !1
    });
    $.ajax({
        url: './api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            mod: "bdsj_qq",
            id: id
        },
        success: function (a) {
            swal.close(jz);
            if(a.code == 0){
                $('#exampleModal').modal('hide');
                $.notify({
                    icon: "ni ni-bell-55",
                    title: "绑定手机",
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
                    //window.location.reload();
                }, 2500);
            } else {
                notify("ni ni-bell-55","绑定手机",a.msg,"danger","top","right");
            }
        },
        error:function (){
            swal.close(jz);

        }
    });
}
function ghsjh_s(id,qq){
    if($('#sjh').val() == null || $('#sjh').val() == ""){
        return notify("ni ni-bell-55","手机号登录","手机号不能为空！","danger","top","right");
    }
    capInit(
        "",
        {
            type:"popup",
            callback:function(t){
                console.log(t);
                if(t.ret==0){
                    var jz = swal({
                        title: "请稍后...",
                        showConfirmButton: !1
                    });
                    $.ajax({
                        url: './api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            mod: "phonelogin",
                            id: id,
                            sjh: $('#sjh').val(),
                            randstr: t.randstr,
                            ticket: t.ticket
                        },
                        success: function (a) {
                            swal.close(jz);
                            if(a.code == 0){
                                $('#modal-body').html('' +
                                    '<div class="form-group"><div class="input-group">\n' +
                                    '    <div class="input-group-prepend">\n' +
                                    '        <span class="input-group-text">验证码</span>\n' +
                                    '    </div>\n' +
                                    '    <input type="number" id="yzm" class="form-control" placeholder="请输入手机验证码">\n' +
                                    '</div></div>'+
                                    '<div class="form-group" style="margin-bottom:0;">\n' +
                                    '    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="tjyzm_d(\''+id+'\',\''+qq+'\')">确 定</button>\n' +
                                    '</div>'
                                );
                            } else {
                                notify("ni ni-bell-55","手机号登录",a.msg,"danger","top","right");
                            }
                        },
                        error:function (){
                            swal.close(jz);
                            notify("ni ni-bell-55","手机号登录","连接服务器失败！","danger","top","right");
                        }
                    });
                }
            },
            showHeader:false,
            capcd:""
        }
    );
}
function tjyzm_d(id,qq){
    var dxyzm_d = $('#yzm').val();
    if(dxyzm_d == "" || dxyzm_d == null){
        return notify("ni ni-bell-55","手机号登录","验证码不能为空！","danger","top","right");
    }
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
            mod: "phonecode",
            id: id,
            yzm: dxyzm_d
        },
        success: function (a) {
            if(a.code == 0){
                if(a.status == '登录成功'){
                    gbtcc();
                    $.notify({
                        icon: "ni ni-bell-55",
                        title: "手机号登录",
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
                        $.pjax.reload('#panel');
                        //window.location.reload();
                    }, 2500);
                } else if (a.status == '等待打码'){
                    querystatus(id,qq);
                } else if (a.status == '登录验证'){
                    if(a.phone != "" || a.phone != null){
                        dxyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="dxyz(\''+id+'\',\''+a.phone+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-envelope-o" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用短信验证</span></button></div>';
                    }else{
                        dxyzs = '';
                    }
                    if(a.qrdata != "" || a.qrdata != null){
                        smyzs = '<div class="form-group"><button type="button" class="btn btn-primary btn-lg btn-block" onclick="smyz(\''+id+'\',\''+a.qrdata+'\',\''+qq+'\')"><span class="btn-inner--icon"><i class="fa fa-barcode" style="top: -0.1px;"></i></span><span class="btn-inner--text">使用扫码验证</span></button></div>';
                    }else{
                        smyzs = '';
                    }
                    $('#modal-body').html(dxyzs+smyzs);
                } else {
                    gbtcc();
                    notify("ni ni-bell-55","手机号登录","登录失败，请稍后重试","danger","top","right");
                }
            } else {
                gbtcc();
                notify("ni ni-bell-55","手机号登录",a.msg,"danger","top","right");
            }
        },
        error:function (){
            gbtcc();
            notify("ni ni-bell-55","手机号登录","连接服务器失败！","danger","top","right");
        }
    });
}