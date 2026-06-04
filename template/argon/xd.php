<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
}

if($_SESSION['pjax'] == "#panel"){
    ?>
    <?php include("./template/argon/nav.php");?>
    <div class="main-content">
        <?php include("./template/argon/nav1.php");?>
        <div class="header pb-6">
            <div class="container-fluid">
                <div class="header-body">
                    <?php
                    if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                        ?>
                        <div class="row align-items-center py-4" style="padding-bottom: 0rem !important;">
                        </div>
                        <?php
                    }else{
                        ?>
                        <div class="row align-items-center py-4">
                            <div class="col-lg-6 col-7">
                                <h6 class="h2 d-inline-block mb-0">代练功能</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">代练功能</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">下单代练</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header ">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0">下单代练</h3>
                                </div>
                                <div class="col text-right" id="kmxd" style="display:none;">
                                    <a href="javascript:;" class="btn btn-sm btn-warning" onclick="kmxd()">使用卡密下单</a>
                                </div>
                            </div>
                        </div>
                        <?php
                        if($dg['xd'] == 1){
                            ?>
                            <div class="card-body">
                            <div class="alert alert-warning fade show" role="alert">
                                        <p><br><marquee style="color:red; font-size:large"><img src="http://m.coybr.cn/qq.png" width="20px" height="20px">2023-03-12通知：  由于目前违规养号过多，暂时暂停16级以下小号挂机，3月12号之前下单的正常挂，之后下单的将不再自动挂机，请在您的网站上明确告知用户16级以下小号不要下单。（后续系统将通过更新在技术层面上阻断违规养号行为，届时可允许正常小号挂机。）</marquee></p>

                                    </div>
                                <div id="dyb">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">账号</span>
                                            </div>
                                            <input type="text" class="form-control" id="xdqq" placeholder="请输入代练账号">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">密码</span>
                                            </div>
                                            <input type="text" class="form-control" id="xdmm" placeholder="请输入代练密码">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">地区</span>
                                            </div>
                                            <select class="form-control" id="diqu">
                                                <?php
                                                $url = "https://apis.map.qq.com/ws/location/v1/ip?ip={$u_ip}&key=YNFBZ-N5BRV-ZCJPS-USFGL-BSMHZ-YZFNZ";
                                                $res = get_curl($url);
                                                $arr = json_decode($res,true);
                                                $diqu = $arr['result']['ad_info']['province'];
                                                ?>
                                                <?php foreach($areaconf as $area=>$name): ?>
                                                    <option value="<?=$area?>" <?php if($diqu == $name){echo"selected";}else{echo"";}?>><?=$name?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="text-danger" style="font-size: 80%;margin-top: .25rem;">此位置来自于系统自动定位，如定位错误请自行选择</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="jcqq()">下 一 步</button>
                                </div>

                                <div id="zxxd" style="display:none">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">项目</span>
                                            </div>
                                            <select class="form-control" id="xm">
                                            </select>
                                        </div>
                                        <span class="text-danger" style="font-size: 80%;margin-top: .25rem;" id="ms"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-control-label">下单时长</label>
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="dgjg()">
                                                    <label class="custom-control-label" for="customRadio1">1个月</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="dgjg()">
                                                    <label class="custom-control-label" for="customRadio2">3个月</label>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3" onclick="dgjg()">
                                                    <label class="custom-control-label text-info" for="customRadio3">12个月</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio4" type="radio" value="4" onclick="dgjg()">
                                                    <label class="custom-control-label text-danger" for="customRadio4">永久</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <span>下单价格：</span>
                                        <span class="text-warning font-weight-600" id="xdjg">0.00</span> RMB
                                    </div>
                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yexd()">下 单 代 练</button>
                                </div>
                            </div>
                            <?php
                        }else{
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">暂时不能下单代练，通道已关闭</span>
                            </div>
                            <?php
                        }
                        ?>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <h5 class="mb-0">全套项目以及各挂机功能说明</h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body">
                                    <style type="text/css">
                                        .lan, a.lan {
                                            color: hsl(220,80%,60%);
                                        }
                                        .f4 {
                                            font-size: 14px;
                                        }
                                        b, strong, .bold {
                                            font-weight: 600;
                                        }
                                        .hong, a.hong {
                                            color: hsl(0,90%,65%);
                                        }
                                        .mr3 {
                                            margin-right: 15px;
                                        }
                                        .f5 {
                                            font-size: 16px;
                                        }
                                        b, strong, .bold {
                                            font-weight: 600;
                                        }
                                        .fen, a.fen {
                                            color: hsl(330,90%,65%);
                                        }
                                        .ml3 {
                                            margin-left: 15px;
                                        }
                                        .hei, a.hei {
                                            color: hsl(230,10%,20%);
                                        }
                                        .dl {
                                            justify-content: flex-start!important;
                                        }
                                        .mt5 {
                                            margin-top: 25px;
                                        }
                                        .hui, a.hui {
                                            color: hsl(210,7%,60%);
                                        }
                                        .f0, .f1, .f2 {
                                            font-size: 12px;
                                        }
                                        .ds, div {
                                            flex-shrink: 0;
                                        }
                                        .mt3 {
                                            margin-top: 15px;
                                        }
                                        .cheng, a.cheng {
                                            color: hsl(32,90%,53%);
                                        }
                                        .hei, a.hei {
                                            color: hsl(230,10%,20%);
                                        }
                                        .lv, a.lv {
                                            color: hsl(130,60%,50%);
                                        }
                                        .fen, a.fen {
                                            color: hsl(330,90%,65%);
                                        }
                                        .mt10 {
                                            margin-top: -10px;
                                        }
                                        .mt20 {
                                            margin-top: -20px;
                                        }
                                        .mt6 {
                                            margin-top: 30px;
                                        }
                                        .f3 {
                                            font-size: 13px;
                                        }
                                        .hong, a.hong {
                                            color: hsl(0,90%,65%);
                                        }
                                        .mt6 {
                                            margin-top: 30px;
                                        }
                                        .f4 {
                                            font-size: 14px;
                                        }
                                    </style>
                                    <p class="mt3 f4 lan mt10"><font class="f5 hong bold mr3">等级套装</font> 包含下面第<font class="f5 fen bold ml3 mr3">01 ~ 09</font>的代练功能</p>
                                    <p class="mt3 f4 lan mt10"><font class="f5 hong bold mr3">签到套装</font> 包含下面第<font class="f5 fen bold ml3 mr3">10 ~ 19</font>的代练功能</p>
                                    <p class="mt3 f4 lan mt10"><font class="f5 hong bold mr3">扩展套装</font> 包含下面第<font class="f5 fen bold ml3 mr3">20 ~ 25</font>的代练功能</p>
                                    <p class="f4 lan mt10"><font class="f5 hong bold mr3">豪华全套</font> 包含 [等级套装] + [签到套装] + [扩展套装] 所有功能</p>
                                    <p class="f4 hei dl bold">全套代练是本站推出的优惠组合，比单项下单更便宜，推荐下单全套代练</p>
                                    <p class="mt3 f4 fen dl bold">7月新代练功能【听歌加速】已上线，欢迎下单体验更快的代练升级速度</p>
                                    <p class="mt5 f4 bold lan">平台目前支持的代练功能：</p>
                                    <div class="hui">
                                        <div class="row">
                                            <div class="col-lg-5">
                                                <p class="mt10 f2"><font class="cheng mr3 f2">01、 电脑在线</font>电脑在线2小时 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">02、 手机在线</font>手机在线6小时 +1.0天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">03、 薇视代看</font>代看薇视视频三分钟 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">04、 日签打卡</font>完成日签卡打卡任务 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">05、 空间说说</font>完成空间发说说任务 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">06、 添加好友</font>完成添加好友任务 最大+2.0天(做至上限)</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">07、 连续登录</font>完成每日连续登录任务 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">08、 发小世界</font>发布一条内容到小世界 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">09、 听歌加速</font>在音乐APP听歌30分钟 +0.5天</p>
                                            </div>
                                            <div class="col-lg-7">
                                                </div>
                                                 </div>
                                                <p class="mt20 f2"><font class="f2 lv mr3">10、 会员成长</font>SVIP6级年费以上用户，每月SVIP成长值840点左右</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">11、 大会成长</font>大会员成长值，签到+访客+点赞，每日15点成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">12、 黄钻签到</font>黄钻每日签到+公众号签到+打卡，每日7点成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">13、 蓝钻签到</font>蓝钻每日领取两次成长值4+4，每日共8点成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3 ">14、 绿钻签到</font>绿钻会员每日签到获得（1-50）随机绿钻成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">15、 音乐签到</font>QQ音乐APP活动中心签到/打卡/听歌2小时/PC签到等</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">16、 空间花藤</font>空间花藤4项代养、摘果、吃肥、领取登录礼包等</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">17、 视频签到</font>腾讯视频VIP会员每日两次随机签到（1~99）V力值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">18、 视频任务</font>完成视频任务观看\>下载\赠片\弹幕，每日40V力值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">19、 乐斗签到</font>自动完成QQ空间Q宠大乐斗每日签到、领取礼包等</p>
                                                <p class="mt10 f2"><font class="f2 fen mr3">20、 心悦礼包</font>领取心悦俱乐部APP热门手游礼包、G分签到等</p>
                                                 </div>
                                                <p class="mt20 f2"><font class="f2 fen mr3">21、 达人补登</font>每日帮你领取1张达人补登卡（需自行使用）</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">22、 情侣空间</font>情侣空间恩爱值代领任务，每月2100以上恩爱值</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">23、 游戏中心</font>每日完成游戏中心日常任务获得游戏币和活跃值</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">24、 全名K歌 </font>每日完成全名K歌小程序任务中心签到领取鲜花</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">25、 QBOX任务</font>完成QBOX小游戏每日任务领取大量胡萝卜</p>
                                     <div class="col-lg-7">
                                         </div>
                                    <p class="mt20 f4 hong">本平台为全网独家实时挂机系统，所有代练功能下单秒挂，全部支持开启设备锁代练，每天不限制时间、不限制次数，可随时在平台内上号挂机，全网首家多地区挂机技术，实现无异常不冻结，欢迎体验。用户退单邮件邮箱:999424@163.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
        ?>
        <div id="preloader" style="display:none">
            <div id="loader"></div>
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="border-bottom: 2px solid hsl(231deg 71% 63%);">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="gbtcc">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="modal-body">
                        ...
                    </div>
                    <!--            <div class="modal-footer" id="modal-footer">-->
                    <!---->
                    <!--            </div>-->
                </div>
            </div>
        </div>
        <?php
    }else{

    }
    ?>
    
    <script>
        document.title = '<?php echo $dg['name']?> - 下单代练';
        <?php
        if($cxyh['sm_key'] == "" || $cxyh['sm_key'] == null){
        ?>
        /*Swal.fire({
            title: "实名认证",
            text: "为防止恶意违法用户利用本系统，请先为账号完成实名认证",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonClass: "btn btn-danger",
            confirmButtonText: "去实名",
            cancelButtonClass: "btn btn-secondary",
            cancelButtonText: "退出登录"
        }).then((isConfirm) => {
            try {
                if (isConfirm.value) {
                    $.pjax({ url: '/index.php?mod=smrz', container: '#panel' });
                }
                else {
                    Logout();
                }
            } catch (e) {

            }
        });*/
        <?php
        }
        ?>
    </script>
    <?php
}else{
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
        <meta name="author" content="Creative Tim">
        <title><?php echo $dg['name']?> - 下单代练</title>
        <link rel="icon" href="../../assets/argon/img/brand/favicon.png" type="image/png">
        <?php include("./template/argon/link.php");?>
    </head>
    <body>
    <div id="panel">
        <?php include("./template/argon/nav.php");?>
        <div class="main-content" >
            <?php include("./template/argon/nav1.php");?>
            <div class="header pb-6">
            <div class="container-fluid">
                <div class="header-body">
                    <?php
                    if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                        ?>
                        <div class="row align-items-center py-4" style="padding-bottom: 0rem !important;">
                        </div>
                        <?php
                    }else{
                        ?>
                        <div class="row align-items-center py-4">
                            <div class="col-lg-6 col-7">
                                <h6 class="h2 d-inline-block mb-0">代练功能</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">代练功能</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">下单代练</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
            <div class="container-fluid mt--6">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header ">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0">下单代练</h3>
                                </div>
                                <div class="col text-right" id="kmxd" style="display:none;">
                                    <a href="javascript:;" class="btn btn-sm btn-warning" onclick="kmxd()">使用卡密下单</a>
                                </div>
                            </div>
                        </div>
                        <?php
                       if($dg['xd'] == 1){
                            ?>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="alert alert-warning fade show" role="alert">
                                        <p><br><marquee style="color:red; font-size:large"><img src="http://m.coybr.cn/qq.png" width="20px" height="20px">2023-03-12通知：  由于目前违规养号过多，暂时暂停16级以下小号挂机，3月12号之前下单的正常挂，之后下单的将不再自动挂机，请在您的网站上明确告知用户16级以下小号不要下单。（后续系统将通过更新在技术层面上阻断违规养号行为，届时可允许正常小号挂机。）</marquee></p>

                                    </div>
                                </div>
                                <div id="dyb">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">账号</span>
                                            </div>
                                            <input type="text" class="form-control" id="xdqq" placeholder="请输入代练账号">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">密码</span>
                                            </div>
                                            <input type="text" class="form-control" id="xdmm" placeholder="请输入代练密码">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">地区</span>
                                            </div>
                                            <select class="form-control" id="diqu">
                                                <?php
                                                $url = "https://apis.map.qq.com/ws/location/v1/ip?ip={$u_ip}&key=YNFBZ-N5BRV-ZCJPS-USFGL-BSMHZ-YZFNZ";
                                                $res = get_curl($url);
                                                $arr = json_decode($res,true);
                                                $diqu = $arr['result']['ad_info']['province'];
                                                ?>
                                                <?php foreach($areaconf as $area=>$name): ?>
                                                    <option value="<?=$area?>" <?php if($diqu == $name){echo"selected";}else{echo"";}?>><?=$name?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="text-danger" style="font-size: 80%;margin-top: .25rem;">此位置来自于系统自动定位，如定位错误请自行选择</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="jcqq()">下 一 步</button>
                                </div>

                                <div id="zxxd" style="display:none">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">项目</span>
                                            </div>
                                            <select class="form-control" id="xm">
                                            </select>
                                        </div>
                                        <span class="text-danger" style="font-size: 80%;margin-top: .25rem;" id="ms"></span>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-control-label">下单时长</label>
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="dgjg()">
                                                    <label class="custom-control-label" for="customRadio1">1个月</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="dgjg()">
                                                    <label class="custom-control-label" for="customRadio2">3个月</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3" onclick="dgjg()">
                                                    <label class="custom-control-label text-info" for="customRadio3">12个月</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio4" type="radio" value="4" onclick="dgjg()">
                                                    <label class="custom-control-label text-danger" for="customRadio4">永久</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <span>下单价格：</span>
                                        <span class="text-warning font-weight-600" id="xdjg">0.00</span> RMB
                                    </div>
                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yexd()">下 单 代 练</button>
                                </div>
                            </div>
                            <?php
                        }else{
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">暂时不能下单代练，通道已关闭</span>
                            </div>
                            <?php
                        }
                        ?>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <h5 class="mb-0">全套项目以及各挂机功能说明</h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body">
                                    <style type="text/css">
                                        .lan, a.lan {
                                            color: hsl(220,80%,60%);
                                        }
                                        .f4 {
                                            font-size: 14px;
                                        }
                                        b, strong, .bold {
                                            font-weight: 600;
                                        }
                                        .hong, a.hong {
                                            color: hsl(0,90%,65%);
                                        }
                                        .mr3 {
                                            margin-right: 15px;
                                        }
                                        .f5 {
                                            font-size: 16px;
                                        }
                                        b, strong, .bold {
                                            font-weight: 600;
                                        }
                                        .fen, a.fen {
                                            color: hsl(330,90%,65%);
                                        }
                                        .ml3 {
                                            margin-left: 15px;
                                        }
                                        .hei, a.hei {
                                            color: hsl(230,10%,20%);
                                        }
                                        .dl {
                                            justify-content: flex-start!important;
                                        }
                                        .mt5 {
                                            margin-top: 25px;
                                        }
                                        .hui, a.hui {
                                            color: hsl(210,7%,60%);
                                        }
                                        .f0, .f1, .f2 {
                                            font-size: 12px;
                                        }
                                        .ds, div {
                                            flex-shrink: 0;
                                        }
                                        .mt3 {
                                            margin-top: 15px;
                                        }
                                        .cheng, a.cheng {
                                            color: hsl(32,90%,53%);
                                        }
                                        .hei, a.hei {
                                            color: hsl(230,10%,20%);
                                        }
                                        .lv, a.lv {
                                            color: hsl(130,60%,50%);
                                        }
                                        .fen, a.fen {
                                            color: hsl(330,90%,65%);
                                        }
                                        .mt10 {
                                            margin-top: -10px;
                                        }
                                        .mt20 {
                                            margin-top: -20px;
                                        }
                                        .mt6 {
                                            margin-top: 30px;
                                        }
                                        .f3 {
                                            font-size: 13px;
                                        }
                                        .hong, a.hong {
                                            color: hsl(0,90%,65%);
                                        }
                                        .mt6 {
                                            margin-top: 30px;
                                        }
                                        .f4 {
                                            font-size: 14px;
                                        }
                             </style>
                                    <p class="mt3 f4 lan mt10"><font class="f5 hong bold mr3">等级套装</font> 包含下面第<font class="f5 fen bold ml3 mr3">01 ~ 09</font>的代练功能</p>
                                    <p class="mt3 f4 lan mt10"><font class="f5 hong bold mr3">签到套装</font> 包含下面第<font class="f5 fen bold ml3 mr3">10 ~ 19</font>的代练功能</p>
                                    <p class="mt3 f4 lan mt10"><font class="f5 hong bold mr3">扩展套装</font> 包含下面第<font class="f5 fen bold ml3 mr3">20 ~ 25</font>的代练功能</p>
                                    <p class="f4 lan mt10"><font class="f5 hong bold mr3">豪华全套</font> 包含 [等级套装] + [签到套装] + [扩展套装] 所有功能</p>
                                    <p class="f4 hei dl bold">全套代练是本站推出的优惠组合，比单项下单更便宜，推荐下单全套代练</p>
                                    <p class="mt3 f4 fen dl bold">7月新代练功能【听歌加速】已上线，欢迎下单体验更快的代练升级速度</p>
                                    <p class="mt5 f4 bold lan">平台目前支持的代练功能：</p>
                                    <div class="hui">
                                        <div class="row">
                                            <div class="col-lg-5">
                                                <p class="mt10 f2"><font class="cheng mr3 f2">01、 电脑在线</font>电脑在线2小时 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">02、 手机在线</font>手机在线6小时 +1.0天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">03、 薇视代看</font>代看薇视视频三分钟 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">04、 日签打卡</font>完成日签卡打卡任务 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">05、 空间说说</font>完成空间发说说任务 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">06、 添加好友</font>完成添加好友任务 最大+2.0天(做至上限)</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">07、 连续登录</font>完成每日连续登录任务 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">08、 发小世界</font>发布一条内容到小世界 +0.5天</p>
                                                <p class="mt20 f2"><font class="cheng mr3 f2">09、 听歌加速</font>在音乐APP听歌30分钟 +0.5天</p>
                                            </div>
                                            <div class="col-lg-7">
                                                </div>
                                                 </div>
                                                <p class="mt20 f2"><font class="f2 lv mr3">10、 会员成长</font>SVIP6级年费以上用户，每月SVIP成长值840点左右</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">11、 大会成长</font>大会员成长值，签到+访客+点赞，每日15点成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">12、 黄钻签到</font>黄钻每日签到+公众号签到+打卡，每日7点成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">13、 蓝钻签到</font>蓝钻每日领取两次成长值4+4，每日共8点成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3 ">14、 绿钻签到</font>绿钻会员每日签到获得（1-50）随机绿钻成长值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">15、 音乐签到</font>QQ音乐APP活动中心签到/打卡/听歌2小时/PC签到等</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">16、 空间花藤</font>空间花藤4项代养、摘果、吃肥、领取登录礼包等</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">17、 视频签到</font>腾讯视频VIP会员每日两次随机签到（1~99）V力值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">18、 视频任务</font>完成视频任务观看\>下载\赠片\弹幕，每日40V力值</p>
                                                <p class="mt20 f2"><font class="f2 lv mr3">19、 乐斗签到</font>自动完成QQ空间Q宠大乐斗每日签到、领取礼包等</p>
                                                <p class="mt10 f2"><font class="f2 fen mr3">20、 心悦礼包</font>领取心悦俱乐部APP热门手游礼包、G分签到等</p>
                                                 </div>
                                                <p class="mt20 f2"><font class="f2 fen mr3">21、 达人补登</font>每日帮你领取1张达人补登卡（需自行使用）</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">22、 情侣空间</font>情侣空间恩爱值代领任务，每月2100以上恩爱值</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">23、 游戏中心</font>每日完成游戏中心日常任务获得游戏币和活跃值</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">24、 全名K歌 </font>每日完成全名K歌小程序任务中心签到领取鲜花</p>
                                                <p class="mt20 f2"><font class="f2 fen mr3">25、 QBOX任务</font>完成QBOX小游戏每日任务领取大量胡萝卜</p>
                                     <div class="col-lg-7">
                                         </div>
                                    <p class="mt20 f4 hong">本平台为全网独家实时挂机系统，所有代练功能下单秒挂，全部支持开启设备锁代练，每天不限制时间、不限制次数，可随时在平台内上号挂机，全网首家多地区挂机技术，实现无异常不冻结，欢迎体验。用户退单邮件邮箱:999424@163.com</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <?php include("./template/argon/script.php");?>
    <script>
        <?php
        if($cxyh['sm_key'] == "" || $cxyh['sm_key'] == null){
            ?>
        /*Swal.fire({
            title: "实名认证",
            text: "为防止恶意违法用户利用本系统，请先为账号完成实名认证",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonClass: "btn btn-danger",
            confirmButtonText: "去实名",
            cancelButtonClass: "btn btn-secondary",
            cancelButtonText: "退出登录"
        }).then((isConfirm) => {
            try {
                if (isConfirm.value) {
                    $.pjax({ url: '/index.php?mod=smrz', container: '#panel' });
                }
                else {
                    Logout();
                }
            } catch (e) {

            }
        });*/
        <?php
        }
        ?>
    </script>
    </body>
    </html>
    <?php
}
?>