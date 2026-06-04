<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}
if($user_login == 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=home';</script>");
}
?>
<!DOCTYPE html>
<html>
    
<?php
$background_image = "https://bpic.588ku.com/back_our/20210217/bg/28ae5ee1d925d.jpg";
?>
    <style>
        body {
            background-image: url("<?php echo $background_image; ?>");
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
    <meta name="author" content="Creative Tim">
    <title><?php echo $dg['name']?> - 找回密码</title>
    <meta name="keywords" content="<?php echo $dg['keywords']?>"/>
    <meta name="description" content="<?php echo $dg['description']?>"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
    <link rel="stylesheet" href="../../assets/argon/vendor/nucleo/css/nucleo.css" type="text/css">
    <link rel="stylesheet" href="../../assets/argon/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
    <link rel="stylesheet" href="../../assets/argon/css/argon.css?v=1.2.1" type="text/css">
    <link rel="stylesheet" href="../../assets/argon/vendor/animate.css/animate.min.css">
    <link rel="stylesheet" href="../../assets/argon/vendor/sweetalert2/dist/sweetalert2.min.css">
</head>
<body class="bg-default">
<nav id="navbar-main" class="navbar navbar-horizontal navbar-transparent navbar-main navbar-expand-lg navbar-light">
    <div class="container">
        <h2 class="text-white" style="margin-top:9px;margin-right:30px;"><?php echo $dg['name']?></h2>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-collapse navbar-custom-collapse collapse" id="navbar-collapse">
            <div class="navbar-collapse-header">
                <div class="row">
                    <div class="col-6 collapse-brand">
                        <h2 style="margin-top:4px;"><?php echo $dg['name']?></h2>
                    </div>
                    <div class="col-6 collapse-close">
                        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a href="/index.php?mod=login" class="nav-link">
                        <span class="nav-link-inner--text">登录</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/index.php?mod=reg" class="nav-link">
                        <span class="nav-link-inner--text">注册</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-link-inner--text">找回密码</span>
                    </a>
                </li>
            </ul>
            <hr class="d-lg-none" />
            <ul class="navbar-nav align-items-lg-center ml-lg-auto">
                <li class="nav-item d-none d-lg-block ml-lg-4">
                    <a href="/index.php" class="btn btn-neutral btn-icon">
                        <span class="btn-inner--icon">
                            <i class="ni ni-bold-left mr-2"></i>
                        </span>
                        <span class="nav-link-inner--text">返回到首页</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="main-content">
    <div class="header bg-gradient-primary py-7 py-lg-8 pt-lg-9">
        <div class="container">
            <div class="header-body text-center mb-7">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-6 col-md-8 px-5">
                        <h1 class="text-white">找回密码</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="separator separator-bottom separator-skew zindex-100">
            <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
            </svg>
        </div>
    </div>
    
    
    
    
    <div class="container mt--8 pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-7">
                <div class="card bg-secondary border-0 mb-0">
                    <div class="card-body px-lg-5 py-lg-5">
                        <div class="form-group mb-3">
                            <div class="input-group input-group-merge input-group-alternative">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                </div>
                                <input class="form-control" placeholder="请输入注册时绑定的QQ账号" type="text" id="qq">
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <small class="font-weight-bold">
                                            <font style="vertical-align: inherit;">
                                                <font style="vertical-align: inherit;">@qq.com</font>
                                            </font>
                                        </small>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <div id="captcha"></div>
                        </div>
<!--                        <div class="form-group mb-3">-->
<!--                            <div class="input-group input-group-merge input-group-alternative">-->
<!--                                <div class="input-group-prepend">-->
<!--                                    <span class="input-group-text"><i class="fa fa-image"></i></span>-->
<!--                                </div>-->
<!--                                <input class="form-control" placeholder="请输入验证码" type="text" id="code">-->
<!--                                <div class="input-group-append">-->
<!--                                    <img title="点击刷新" style="margin-top: 3px;margin-right: 3px;" height="40px" src="code.php" id="yzm" onclick="this.src='code.php?+Math.random();'">-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
                        <div class="text-center">
                            <button type="button" class="btn btn-primary" id="reset"><i class="ni ni-send"></i> 找 回 密 码</button>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <a href="/index.php?mod=login" class="text-light"><small>账号登录</small></a>
                    </div>
                    <div class="col-6 text-right">
                        <a href="/index.php?mod=reg" class="text-light"><small>注册账号</small></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../../assets/argon/vendor/jquery/dist/jquery.min.js"></script>
<script src="../../assets/argon/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/argon/vendor/js-cookie/js.cookie.js"></script>
<script src="../../assets/argon/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
<script src="../../assets/argon/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
<script src="../../assets/argon/js/argon.js?v=1.2.1"></script>
<script src="../../assets/argon/vendor/bootstrap-notify/bootstrap-notify.min.js"></script>
<script src="../../assets/argon/js/notify.js"></script>
<script src="../../assets/argon/vendor/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="../../assets/js/gt4.js"></script>
<script>
    initGeetest4({
        captchaId: '<?php echo $yz_id;?>',
        product: 'popup',
        language: "zho",
        riskType:'slide',
        nativeButton:{
            width: '100%'
        }
    },function (captcha) {
        captcha.appendTo("#captcha");
        $("#reset").click(function(){
            var qq = $('#qq').val();
            if (qq == ""){
                return notify("ni ni-bell-55","找回密码","请填写注册时绑定的QQ账号～","danger","top","center");
            }
            var result = captcha.getValidate();
            if (!result) {
                return notify("ni ni-bell-55","找回密码","请先完成验证～","danger","top","center");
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
                    mod: "reset",
                    qq: qq,
                    lot_number: result.lot_number,
                    captcha_output: result.captcha_output,
                    pass_token: result.pass_token,
                    gen_time: result.gen_time
                },
                success: function (a) {
                    swal.close(jz);
                    if(a.code == 0){
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "找回密码",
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
                        return notify("ni ni-bell-55","找回密码",a.msg,"danger","top","center");
                    }
                },
                error:function (){
                    swal.close(jz);
                    captcha.reset();
                    return notify("ni ni-bell-55","找回密码","请联系客服找回！","danger","top","center");
                }
            });
        });
    });
</script>
</body>
</html>