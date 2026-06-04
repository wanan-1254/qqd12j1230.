<?php
/*
// ==============================
// | 使用本代码请保留此头部信息
// +----------------------------+
// | Author: 末影代挂
// +----------------------------+
// | Domain: m.coybr.cn 
// +----------------------------+
// | Contact QQ: 2715662080
// +----------------------------+
// | Date: 2021年09月01日
// +----------------------------+
// | Version: 1.2
// ==============================
*/
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
}

$qq = daddslashes($_REQUEST['qq']);
$cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (qq='{$qq}' && user='{$cxyh['id']}') limit 1");
if ($cha1){
    $_SESSION['xdqq'] = $cha1['qq'];
    $_SESSION['xdmm'] = $cha1['pass'];
    $_SESSION['xddq'] = $cha1['area'];
    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
    $arr = json_decode($dgapi,true);
    if($arr['ret'] == 0){
        $_SESSION['repz'] = $arr['conf']['re'];
        $_SESSION['htpz'] = $arr['conf']['ht'];
        $DB->query("update 95_qq set zt='{$arr['status']}',nick='{$arr['conf']['nick']}' where id='{$cha1['id']}'");
        $qq_sjh = $arr['number'];
    }
}

if($_SESSION['pjax'] == "#panel"){
    ?>
    <?php include("./template/argon/nav.php");?>
    <div class="main-content">
    <?php include("./template/argon/nav1.php");?>
    <?php
    if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
        ?>
        <div class="header pb-6">
            <div class="container-fluid">
                <div class="header-body">
                    <div class="row align-items-center py-2">

                    </div>
                </div>
            </div>
        </div>
        <?php
    }else{
        ?>
        <div class="header pb-6">
            <div class="container-fluid">
                <div class="header-body">
                    <div class="row align-items-center py-4">
                        <div class="col-lg-6 col-7">
                            <h6 class="h2 d-inline-block mb-0">代练功能</h6>
                            <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                <ol class="breadcrumb breadcrumb-links">
                                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="#">代练功能</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">代练管理</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
    <?php
    if($qq == "" || $qq == null || !$cha1){
        ?>
        <div class="container-fluid mt--6">
            <div class="row justify-content-center">
                <div class="col-lg-8 card-wrapper ct-example">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class="text-muted">代练账号不存在</span><br>
                                <p style="margin-top: 6px;">
                                    <a class="btn  btn-sm btn btn-outline-primary" href="./index.php?mod=xd">去下单</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }elseif($arr['ret'] != 0 || $dgapi == "" || $dgapi == null){
        ?>
        <div class="container-fluid mt--6">
            <div class="row justify-content-center">
                <div class="col-lg-8 card-wrapper ct-example">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class="text-muted">接口请求失败，请刷新重试</span><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }else
    /**if($qq_sjh == "" || $qq_sjh == null || $qq_sjh == 0){
        ?>
        <div class="container-fluid mt--6">
            <div class="row justify-content-center">
                <div class="col-lg-8 card-wrapper ct-example">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class="text-muted">请先绑定手机号后再进行操作</span><br>
                                <p style="margin-top: 6px;">
                                    <a class="btn  btn-sm btn btn-outline-primary" onclick="bdsj_tcc('<?php echo $yz_id;?>');">去绑定</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }else**/
    {
        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
            $txc = '75';
            $nc = '45';
        }else{
            $txc = '80';
            $nc = '55';
        }
        ?>
        <div class="container-fluid mt--6">
            <div class="row justify-content-center">
                <div class="col-lg-8 card-wrapper ct-example">
                    <div class="card qqsetcard" style="margin-top: 28px;">
                        <div class="card-body" style="padding: .6rem;">
                            <div class="row justify-content-center" style="margin-top: -8px;">
                                <div class="col-lg-3 order-lg-2">
                                    <div class="card-profile-image">
                                        <a href="javascript:;">
                                            <img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cha1['qq']?>&s=100" class="rounded-circle" style="width: <?php echo $txc?>px;border: .16rem solid hsla(213, 63%, 44%, 0.15);">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown" style="top: 10px;position: absolute;right: 0px;">
                                <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                    <a class="dropdown-item text-hui" href="javascript:;" onclick="dgjl('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">操作记录</a>
                                    <a class="dropdown-item text-hui" href="javascript:;" onclick="dgrz('<?php echo $cha1['id']?>')">代挂认证</a>
                                    <a class="dropdown-item text-warning" href="javascript:;" onclick="htpz('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">花藤配置</a>
                                    <a class="dropdown-item text-warning" href="javascript:;" id="repz" onclick="repz('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>','<?php echo $_SESSION['repz']?>')">燃鹅配置</a>
                                    <a class="dropdown-item text-warning" href="javascript:;" onclick="xypz('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">心悦配置</a>
                                    <a class="dropdown-item text-danger" href="javascript:;" onclick="ghzh('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">更换账号</a>
                                </div>
                            </div>
                            <div class="text-center" style="margin-top: <?php echo $nc?>px;margin-bottom: 13px;">
                                <span class="badge badge-pill badge-<?php echo qqztcss($arr['status'])?>" style="min-width: 80px;"><?php echo $cha1['qq']?></span>
                            </div>
                            <?php
                            if($arr['level']['data'] != "" || $arr['level']['data'] != null){
                            if($arr['level']['data']['iSVip']  == 1 || $arr['level']['data']['iVip']  == 1) {//是否vip或svip
                            if($arr['level']['data']['iSVip']  == 1){//超会
                                if($arr['level']['data']['iYearVip']  == 1){
                                    ?>
                                    <div class="text-center">
                                        <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/svip/lv/year-svip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                                    </div>
                                    <?php
                                }else{
                                    ?>
                                    <div class="text-center">
                                        <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/svip/lv/svip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                                    </div>
                                    <?php
                                }
                            }elseif($arr['level']['data']['iVip']  == 1){//普会
                            if($arr['level']['data']['iYearVip']  == 1){
                                ?>
                                <div class="text-center">
                                    <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/year-vip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                                </div>
                                <?php
                            }else{
                            ?>
                            <div class="text-center"
                            <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/vip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                        </div>
                        <?php
                        }
                        }
                        }else{
                            if($arr['level']['data']['iVipLevel'] == 1 || $arr['level']['data']['iVipLevel'] == 0){
                                ?>
                                <div class="text-center">
                                    <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/vip1-l2-off.png">
                                </div>
                                <?php
                            }else{
                                ?>
                                <div class="text-center">
                                    <?php echo '<img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/vip'.$arr['level']['data']['iVipLevel'].'-l2-off.png">';?>
                                </div>
                                <?php
                            }
                        }
                        ?>
                        <div class="text-center" style="margin-bottom: 8px;">
                            <?php echo qqdjImg($arr['level']['data']['iQQLevel'])?>
                        </div>
                        <?php

                        }
                        ?>
                        <div class="text-center" style="margin-bottom: 20px;">
                            <span class="text-muted"><?php echo qqztms($arr['status'])?></span><br>
                            <?php
                            if($arr['status'] == 20){
                                ?>
                                <button type="button" class="btn btn-warning btn-sm" onclick="sjhdl('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">
                                    <span class="btn-inner--text">使用手机号登录</span>
                                </button>
                                <?php
                            }
                            ?>
                        </div>
                        <!--按钮-->
                        <div class="text-center">
                            <div class="mt-3">
                                <button type="button" class="btn btn-primary btn-sm" onclick="bg('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">
                                    <span class="btn-inner--icon"><i class="ni ni-check-bold"></i></span>
                                    <span class="btn-inner--text">一键补挂</span>
                                </button>
                                <button type="button" class="btn btn-primary btn-sm" onclick="gxmm(<?php echo $cha1['id']?>)">
                                    <span class="btn-inner--icon"><i class="fa fa-undo" style="top: 1px;"></i></span>
                                    <span class="btn-inner--text">更新密码</span>
                                </button>
                                <button type="button" class="btn btn-primary btn-sm" onclick="xf('<?php echo $cha1['qq']?>','0','<?php echo $cha1['id']?>')">
                                    <span class="btn-inner--icon"><i class="ni ni-cart"></i></span>
                                    <span class="btn-inner--text">下单/续费</span>
                                                                                                </button></br></br>
 
    <!--帮助-->           
                     </div>   

                        <div class="accordion dgbzsbj" id="accordionExample" style="display:none">
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header dgbz" id="gg1" data-toggle="collapse" data-target="#gg1s" aria-expanded="false" aria-controls="collapseOne">
                                    <h5 class="mb-0" style="margin-left: 10px;">开启登录保护挂机教程</h5>
                                </div>
                                <div id="gg1s" class="collapse" aria-labelledby="gg1" data-parent="#accordionExample">
                                    <div class="card-body bznr">
                                        <p>为了更安全的为您挂机，我们建议您开启QQ登录保护。</p>
                                        <p class="bz3">开启登录保护挂机流程如下：</p>
                                        <p>1、打开手机QQ -&gt; 设置 -&gt; 账号安全 -&gt; 开启登录保护。</p>
                                        <p>2、开启后在本页面点击“一键补挂”按钮，进行补挂一次。</p>
                                        <p class="bz3 text-danger">补挂过程中系统会引导您完成登录保护验证，该验证完成一次即可。</p>
                                        <p class="text-danger">本站支持【密保手机短信】和【手机QQ扫码】两种方式验证登录保护。</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header dgbz" id="gg2" data-toggle="collapse" data-target="#gg2s" aria-expanded="false" aria-controls="collapseTwo">
                                    <h5 class="mb-0" style="margin-left: 10px;">【挂机地区】使用说明</h5>
                                </div>
                                <div id="gg2s" class="collapse" aria-labelledby="gg2" data-parent="#accordionExample">
                                    <div class="card-body bznr">
                                        <p>全网首家实现多地区挂机技术的QQ等级挂机平台，支持全国30个地区可选，使用QQ常用地进行挂机可有效防止异地登录冻结，让您挂机的更稳定，更高效。</p>
                                        <p class="bz3 text-hui">注：挂机地区每次更换需要间隔一个小时，更换后请手动补挂一次，以确保QQ可以在新地区正常登录挂机。</p>
                                        <p class="bz3 text-danger">警告：除非下单时选错了地区，否则请不要更换，换错地区将导致QQ出现异地冻结、无法挂机等问题，白白浪费挂机时间。</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header dgbz" id="gg3" data-toggle="collapse" data-target="#gg3s" aria-expanded="false" aria-controls="collapseTwo">
                                    <h5 class="mb-0" style="margin-left: 10px;">【挂机时间】使用说明</h5>
                                </div>
                                <div id="gg3s" class="collapse" aria-labelledby="gg3" data-parent="#accordionExample">
                                    <div class="card-body bznr">
                                        <p>普通代挂网由于技术有限，只能在凌晨挂机，如您凌晨需要使用QQ，代挂会跟您抢登录，造成您无法正常使用，我们已率先实现定时代挂技术，您可以将挂机时间设置到不使用QQ的时间点（默认时间为凌晨12点），系统将在您设定的时间为您代挂。</p>
                                        <p class="bz3 text-hui">注：凌晨00:00 - 早上06:00之间有大量QQ需要排队挂机，如果您将挂机时间设定在该时间段内，系统仅保证在您设定的时间之后进行挂机。（其它时间段可准时）</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header dgbz" id="gg4" data-toggle="collapse" data-target="#gg4s" aria-expanded="false" aria-controls="collapseTwo">
                                    <h5 class="mb-0" style="margin-left: 10px;">QQ可能会冻结保护的说明</h5>
                                </div>
                                <div id="gg4s" class="collapse" aria-labelledby="gg4" data-parent="#accordionExample">
                                    <div class="card-body bznr">
                                        <p>本站已更新最新不冻结挂机技术，挂机登录地区已覆盖全国30个省份，如您的QQ出现异地登录被冻结保护，可能是下单时选错挂机地区导致，请解冻后在本页面更新一次QQ密码即可恢复挂机。</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header dgbz" id="gg5" data-toggle="collapse" data-target="#ggs" aria-expanded="false" aria-controls="collapseTwo">
                                    <h5 class="mb-0" style="margin-left: 10px;">QQ出现冻结保护的解除方法</h5>
                                </div>
                                <div id="ggs" class="collapse" aria-labelledby="gg5" data-parent="#accordionExample">
                                    <div class="card-body bznr">
                                        <p>方法1：打开QQ安全中心APP，按APP内提示指引解除保护。</p>
                                        <p>方法2：登录 <a href="https://aq.qq.com/007" target="_blank" class="text-info">https://aq.qq.com/007</a> 按网页上提示步骤解除保护。</p>
                                        <p>解除保护后在本页面更新一次QQ密码就可以恢复代挂了。</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-fo text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                        <a href="javascript:;" onclick="gjbz2()" class="text-hui">查看挂机帮助</a>
                    </div>
                </div>
                <div class="card qqsetcard">
                    <div class="qh11 qdc qtc">
                        <div class="qw qds1 qbr">
                                <span class="inline" onclick="gxdq('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>','<?php echo $cha1['area']?>')">
                                    <div class="qf13 text-success">
                                        <span id="area"><?php echo gjdq($cha1['area'])?></span>
                                    </div>
                                    <div class="qmt1 text-hui qf13">
                                        <i class="fa fa-map-marker qmr1"></i>
                                        挂机地区
                                    </div>
                                </span>
                        </div>
                        <div class="qw qds1 qbr">
                                <span class="inline" onclick="xggjsj('<?php echo $cha1['id']?>','<?php echo $cha1['qq']?>','<?php echo $cha1['exetm']?>')">
                                    <div class="qf13 text-success">
                                        <span id="exetm"><?php echo $cha1['exetm']?></span>
                                    </div>
                                    <div class="qmt1 text-hui qf13">
                                        <i class="fa fa-clock-o qmr1"></i>
                                        挂机时间
                                    </div>
                                </span>
                        </div>
                        <div class="qw qds1">
                                <span class="inline" onclick="notify('ni ni-bell-55','消息通知','该功能正在努力开发中...','warning','top','right');">
                                    <?php
                                    if($qq_sjh == "" || $qq_sjh == null || $qq_sjh == 0){
                                        echo '<div class="qf13 text-hui"><span>未设置</span></div>';
                                    }else{
                                        if($cha1['sms'] == 0){
                                            echo '<div class="qf13 text-danger"><span>未开启</span></div>';
                                        }elseif($cha1['sms'] == 1){
                                            echo '<div class="qf13 text-success"><span>已开启</span></div>';
                                        }else{
                                            echo '<div class="qf13 text-danger"><span>未知</span></div>';
                                        }
                                    }
                                    ?>
                                    <div class="qmt1 text-hui qf13">
                                        <i class="fa fa-envelope-o qmr1"></i>
                                        短信通知
                                    </div>
                                </span>
                        </div>
                    </div>
                    <div class="card-fo text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                        <a href="javascript:;" class="text-hui">挂机配置，点击可进行设置</a>
                    </div>
                </div>
                <div class="card qqsetcard">
                    <div class="card-hd text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                        <a href="javascript:;" class="text-warning">等级加速功能</a>
                    </div>
                    <!--等级加速功能-->
                    <div class="list-group list-group-flush">
                        <?php
                        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                            foreach ($arr['list'] as $jsxm=>$jsarr){
                                if($jsxm == "pc" ||$jsxm == "gd" || $jsxm == "sq" || $jsxm == "yy" || $jsxm == "zb" || $jsxm == "lw" ||   $jsxm == "ws" ||  $jsxm == "sk" || $jsxm == "qz" || $jsxm == "ad" || $jsxm == "lx" || $jsxm == "sj"){
                                    $enddate = date('Y-m-d H:i:s', $jsarr['time']);
                                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                    $dggnkg = '';
                                    if($jsarr['time'] <= 0){//未下单
                                        $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                                        $dggnkg = '';
                                    }elseif($syts < 1){//已到期
                                        $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                                        $dggnkg = '';
                                    }else{
                                        if($jsarr['status'] == 20 || $jsarr['status'] == 21){
                                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">挂机异常</span>';
                                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($jsarr['status'],$jsxm).'</span></div>';
                                        }else{
                                            if($arr['status'] == 1 && $jsarr['mod'] == 1 && $jsarr['status'] == 0){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$jsxm).'</span>';//等待挂机
                                            }else{
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">'.gnztms($jsarr['status'],$jsxm).'</span>';
                                            }

                                            if($jsxm == 'yd' && $jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                                            }else{
                                                $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $jsarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                                            }
                                        }
                                        if($arr['status'] !=20){
                                            $gnjz = 'disabled';
                                            $onclick = "onclick=\"gnjz()\"";
                                       
                                        }

                                        if($jsarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                            $gnkg = 'checked';
                                            $gnkgs = 0;
                                        }else{
                                            $gnkg = '';
                                            $gnkgs = 1;
                                        }
                                        $dggnkg = '<div style="padding-right: 10px;">
                                                       <label class="custom-toggle">
                                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                                       </label>
                                                   </div>';
                                    }

                                    ?>
                                    <a href="javascript:;" class="list-group-item" id="is<?php echo $jsxm?>">
                                        <div class="row align-items-center">
                                            <div class="col-auto xmtpbj">
                                                <img alt="" src="./assets/argon/img/dg/<?php echo $jsxm?>.png" class="xmimg">
                                            </div>
                                            <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $jsxm?>','<?php echo $cha1['id']?>')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span id="is<?php echo $jsxm?>c"><i class="fa fa-circle text-<?php echo gnztcss($jsarr['status'])?>" style="vertical-align: middle"></i></span>
                                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($jsxm)?></span>
                                                        <span>
                                                        <?php echo $dqzt?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <?php echo $dgfbt;?>
                                            </div>
                                            <?php echo $dggnkg?>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        }else{
                            foreach ($arr['list'] as $jsxm=>$jsarr){
                                if($jsxm == "pc" ||$jsxm == "gd" || $jsxm == "sq" || $jsxm == "yy" || $jsxm == "zb" || $jsxm == "lw" ||   $jsxm == "ws" ||  $jsxm == "sk" || $jsxm == "qz" || $jsxm == "ad" || $jsxm == "lx" || $jsxm == "sj"){
                                    $enddate = date('Y-m-d H:i:s', $jsarr['time']);
                                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                    $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';//项目说明

                                    $dqzt = '';
                                    $jrshuju = '';
                                    if($jsarr['time'] <= 0) {//未下单
                                        $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                                    }elseif($syts < 1) {//已到期
                                        $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                    }else{
                                        if($jsarr['status'] == 20 || $jsarr['status'] == 21){
                                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">挂机异常</span>';
                                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($jsarr['status'],$jsxm).'</span></div>';
                                        }else{
                                            if($arr['status'] == 1 && $jsarr['mod'] == 1 && $jsarr['status'] == 0){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$jsxm).'</span>';//等待挂机
                                            }else{
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">'.gnztms($jsarr['status'],$jsxm).'</span>';
                                            }

                                            if($jsxm == 'yd' && $jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                                            }else{
                                                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                                            }

                                            if($jsxm == 'gj'){
                                                if($jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['gjtime'] != 0 && $jsarr['status'] == 7){
                                                    $gjwcsj = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['gjline']))-strtotime($times))%86400/60);
                                                    if($gjwcsj >= 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">预计：<span class="text-sm text-danger">'.$gjwcsj.'</span> 分钟后完成</span>';
                                                    }
                                                }
                                            }
                                            if($jsxm == 'kj'){
                                                if($jsarr['mod'] == 1 && $arr['status'] == 1){
                                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">访客数：<span class="text-sm text-danger">'.$arr['cache']['qzonenum'].'</span> 人</span>';
                                                }
                                            }
                                        }
                                        $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $jsarr['time']).'</span></p></div>';
                                    }

                                    if($arr['status'] !=1){
                                        $gnjz = 'disabled';
                                        $onclick = "onclick=\"gnjz()\"";
                                    }else{
                                        $gnjz = '';
                                        $onclick = "onclick=\"gnzt('{$cha1['id']}','{$jsxm}')\"";
                                    }

                                    if($jsarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                        $gnkg = 'checked';
                                        $gnkgs = 0;
                                    }else{
                                        $gnkg = '';
                                        $gnkgs = 1;
                                    }
                                    $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';
                                    ?>
                                    <a href="javascript:;" class="list-group-item" id="is<?php echo $jsxm?>">
                                        <div class="row align-items-center">
                                            <div class="col-auto xmtpbj">
                                                <img alt="" src="./assets/argon/img/dg/<?php echo $jsxm?>.png" class="xmimg">
                                            </div>
                                            <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $jsxm?>','<?php echo $cha1['id']?>')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span id="is<?php echo $jsxm?>c"><i class="fa fa-circle text-<?php echo gnztcss($jsarr['status'])?>" style="vertical-align: middle"></i></span>
                                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($jsxm)?></span>
                                                        <span>
                                                                <?php echo $dqzt?>
                                                            </span>
                                                    </div>
                                                </div>
                                                <?php echo $dgfbt;?>
                                            </div>
                                            <div class="col ml--2">
                                                <?php echo $jrshuju;?>
                                            </div>
                                            <div class="col ml--2 gnky">
                                                <?php echo $bt2;?>
                                            </div>
                                            <?php echo $dggnkg?>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
                <div class="card qqsetcard">
                    <div class="card-hd text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                        <a href="javascript:;" class="text-success">签到项目功能</a>
                    </div>
                    <!--签到项目功能-->
                    <div class="list-group list-group-flush">
                        <?php
                        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                            foreach ($arr['list'] as $kzxm=>$kzarr){
                                if($kzxm == "hy" || $kzxm == "dh" || $kzxm == "hz" || $kzxm == "lz" || $kzxm == "lv" || $kzxm == "yq" || $kzxm == "ht" || $kzxm == "sp" || $kzxm == "sw" || $kzxm == "cd" || $kzxm == "ld"){
                                    $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数

                                    if($kzarr['time'] <= 0){//未下单
                                        $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                        $dggnkg = '';
                                        $gnpz ='';
                                    }elseif($syts < 1){//已到期
                                        $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                        $dggnkg = '';
                                        $gnpz ='';
                                    }else{
                                        if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                        }else{
                                            if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';
                                            }else{
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                            }
                                            $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                                        }
                                        if($arr['status'] !=1){
                                            $gnjz = 'disabled';
                                            $onclick = "onclick=\"gnjz()\"";
                                        }else{
                                            $gnjz = '';
                                            $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                        }

                                        if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                            $gnkg = 'checked';
                                            $gnkgs = 0;
                                            $gnpz ='';
                                        }else{
                                            $gnkg = '';
                                            $gnkgs = 1;
                                            $gnpz ='';
                                        }
                                        $dggnkg = '<div style="padding-right: 10px;">
                                                       <label class="custom-toggle">
                                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                                       </label>
                                                   </div>';
                                    }
                                    if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                        $gnico = 'fa fa-cog';
                                    }else{
                                        $gnico = 'fa fa-circle';
                                    }
                                    ?>
                                    <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                        <div class="row align-items-center">
                                            <div class="col-auto xmtpbj">
                                                <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                            </div>
                                            <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i>
                                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                        <span><?php echo $dqzt?></span>
                                                    </div>
                                                </div>
                                                <?php echo $dgfbt;?>
                                            </div>
                                            <?php echo $dggnkg?>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        }else{
                            foreach ($arr['list'] as $kzxm=>$kzarr) {
                                if($kzxm == "hy" || $kzxm == "dh" || $kzxm == "hz" || $kzxm == "lz" || $kzxm == "lv" || $kzxm == "yq" || $kzxm == "ht" || $kzxm == "sp" || $kzxm == "sw" || $kzxm == "cd" || $kzxm == "ld"){
                                    $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                    $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';//项目说明

                                    $dqzt = '';
                                    $jrshuju = '';
                                    if($kzarr['time'] <= 0) {//未下单
                                        $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                                    }elseif($syts < 1) {//已到期
                                        $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                    }else{
                                        if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                        }else{
                                            if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';//等待挂机
                                            }else{
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                            }

                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';

                                            if($kzxm == 're'){
                                                if($kzarr['mod'] == 1 && $arr['status'] == 1){
                                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">已跑：<span class="text-sm text-danger">'.$arr['cache']['ranenum'].'</span> 金币</span>';
                                                }
                                            }
                                            if($kzxm == 'mc'){
                                                if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['mcnexttime'] != 0){
                                                    $mcnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['mcnexttime']))-strtotime($times))%86400/60);
                                                    if($mcnexttime >= 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$mcnexttime.'</span> 分钟后</span>';
                                                    }
                                                }
                                            }
                                            if($kzxm == 'cc'){
                                                if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ccnexttime'] != 0){
                                                    $ccnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['ccnexttime']))-strtotime($times))%86400/60);
                                                    if($ccnexttime >= 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$ccnexttime.'</span> 分钟后</span>';
                                                    }
                                                }
                                            }
                                        }
                                        $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span></p></div>';
                                    }

                                    if($arr['status'] !=1){
                                        $gnjz = 'disabled';
                                        $onclick = "onclick=\"gnjz()\"";
                                    }else{
                                        $gnjz = '';
                                        $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                    }

                                    if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                        $gnkg = 'checked';
                                        $gnkgs = 0;
                                    }else{
                                        $gnkg = '';
                                        $gnkgs = 1;
                                    }
                                    $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';

                                    if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                        $gnico = 'fa fa-cog';
                                    }else{
                                        $gnico = 'fa fa-circle';
                                    }
                                    ?>
                                    <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                        <div class="row align-items-center">
                                            <div class="col-auto xmtpbj">
                                                <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                            </div>
                                            <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span id="is<?php echo $kzxm?>c"><i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i></span>
                                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                        <span>
                                                                <?php echo $dqzt?>
                                                            </span>
                                                    </div>
                                                </div>
                                                <?php echo $dgfbt;?>
                                            </div>
                                            <div class="col ml--2">
                                                <?php echo $jrshuju;?>
                                            </div>
                                            <div class="col ml--2 gnky">
                                                <?php echo $bt2;?>
                                            </div>
                                            <?php echo $dggnkg?>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
                <div class="card qqsetcard">
                    <div class="card-hd text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                        <a href="javascript:;" class="text-danger">扩展项目功能</a>
                    </div>
                    <!--扩展项目功能-->
                    <div class="list-group list-group-flush">
                        <?php
                        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                            foreach ($arr['list'] as $kzxm=>$kzarr){
                                if($kzxm == "mc" || $kzxm == "cc" || $kzxm == "re" || $kzxm == "xy" || $kzxm == "dr" || $kzxm == "ql" || $kzxm == "mg" || $kzxm == "kg" || $kzxm == "qb"){
                                    $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数

                                    if($kzarr['time'] <= 0){//未下单
                                        $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                        $dggnkg = '';
                                        $gnpz ='';
                                    }elseif($syts < 1){//已到期
                                        $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                        $dggnkg = '';
                                        $gnpz ='';
                                    }else{
                                        if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                        }else{
                                            if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';
                                            }else{
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                            }
                                            $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                                        }
                                        if($arr['status'] !=1){
                                            $gnjz = 'disabled';
                                            $onclick = "onclick=\"gnjz()\"";
                                        }else{
                                            $gnjz = '';
                                            $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                        }

                                        if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                            $gnkg = 'checked';
                                            $gnkgs = 0;
                                            $gnpz ='';
                                        }else{
                                            $gnkg = '';
                                            $gnkgs = 1;
                                            $gnpz ='';
                                        }
                                        $dggnkg = '<div style="padding-right: 10px;">
                                                       <label class="custom-toggle">
                                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                                       </label>
                                                   </div>';
                                    }
                                    if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                        $gnico = 'fa fa-cog';
                                    }else{
                                        $gnico = 'fa fa-circle';
                                    }
                                    ?>
                                    <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                        <div class="row align-items-center">
                                            <div class="col-auto xmtpbj">
                                                <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                            </div>
                                            <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i>
                                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                        <span><?php echo $dqzt?></span>
                                                    </div>
                                                </div>
                                                <?php echo $dgfbt;?>
                                            </div>
                                            <?php echo $dggnkg?>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        }else{
                            foreach ($arr['list'] as $kzxm=>$kzarr) {
                                if($kzxm == "mc" || $kzxm == "cc" || $kzxm == "re" || $kzxm == "xy" || $kzxm == "dr" || $kzxm == "ql" || $kzxm == "mg" || $kzxm == "kg" || $kzxm == "qb"){
                                    $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                    $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';//项目说明

                                    $dqzt = '';
                                    $jrshuju = '';
                                    if($kzarr['time'] <= 0) {//未下单
                                        $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                                    }elseif($syts < 1) {//已到期
                                        $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                    }else{
                                        if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                        }else{
                                            if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';//等待挂机
                                            }else{
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                            }

                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';

                                            if($kzxm == 're'){
                                                if($kzarr['mod'] == 1 && $arr['status'] == 1){
                                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">已跑：<span class="text-sm text-danger">'.$arr['cache']['ranenum'].'</span> 金币</span>';
                                                }
                                            }
                                            if($kzxm == 'mc'){
                                                if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['mcnexttime'] != 0){
                                                    $mcnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['mcnexttime']))-strtotime($times))%86400/60);
                                                    if($mcnexttime >= 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$mcnexttime.'</span> 分钟后</span>';
                                                    }
                                                }
                                            }
                                            if($kzxm == 'cc'){
                                                if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ccnexttime'] != 0){
                                                    $ccnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['ccnexttime']))-strtotime($times))%86400/60);
                                                    if($ccnexttime >= 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$ccnexttime.'</span> 分钟后</span>';
                                                    }
                                                }
                                            }
                                        }
                                        $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span></p></div>';
                                    }

                                    if($arr['status'] !=1){
                                        $gnjz = 'disabled';
                                        $onclick = "onclick=\"gnjz()\"";
                                    }else{
                                        $gnjz = '';
                                        $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                    }

                                    if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                        $gnkg = 'checked';
                                        $gnkgs = 0;
                                    }else{
                                        $gnkg = '';
                                        $gnkgs = 1;
                                    }
                                    $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';

                                    if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                        $gnico = 'fa fa-cog';
                                    }else{
                                        $gnico = 'fa fa-circle';
                                    }
                                    ?>
                                    <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                        <div class="row align-items-center">
                                            <div class="col-auto xmtpbj">
                                                <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                            </div>
                                            <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span id="is<?php echo $kzxm?>c"><i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i></span>
                                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                        <span>
                                                                <?php echo $dqzt?>
                                                            </span>
                                                    </div>
                                                </div>
                                                <?php echo $dgfbt;?>
                                            </div>
                                            <div class="col ml--2">
                                                <?php echo $jrshuju;?>
                                            </div>
                                            <div class="col ml--2 gnky">
                                                <?php echo $bt2;?>
                                            </div>
                                            <?php echo $dggnkg?>
                                        </div>
                                    </a>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </div>
                    <div class="card-fo text-center qf0" style="padding: .1rem .1rem;border-top: 0px solid rgba(0, 0, 0, .05);">
                        <a href="javascript:;" class="text-hui">~ 到底了 ~</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <?php
    }
    ?>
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
        document.title = '<?php echo $dg['name']?> - 代练管理';
        <?php
        if($arr['ret'] == 0){
        if($cxyh['sjh'] == "" || $cxyh['sjh'] == null){
            //未绑定
        }else{
        //已绑定
        if($qq_sjh == "" || $qq_sjh == null || $qq_sjh == 0){
        ?>qq_bdsj("<?php echo $cha1['id']?>");<?php
        }
        }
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
        <title><?php echo $dg['name']?> - 代练管理</title>
        <?php include("./template/argon/link.php");?>
        <style type="text/css">
            /* 定义滚动条样式 */
            ::-webkit-scrollbar {
                height: 6px;
            }
            /*定义滑块 内阴影+圆角*/
            ::-webkit-scrollbar-thumb {
                border-radius: 10px;
                box-shadow: inset 0 0 0px rgba(240, 240, 240, 0.5);
                background-color: rgba(0, 0, 0, 0.11);
                /* background-color: rgba(0, 0, 0, 0.1); */
            }
        </style>
    </head>
    <body>
    <div id="panel">
        <?php include("./template/argon/nav.php");?>
        <div class="main-content">
            <?php include("./template/argon/nav1.php");?>
            <?php
            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                ?>
                <div class="header pb-6">
                    <div class="container-fluid">
                        <div class="header-body">
                            <div class="row align-items-center py-2">

                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }else{
                ?>
                <div class="header pb-6">
                    <div class="container-fluid">
                        <div class="header-body">
                            <div class="row align-items-center py-4">
                                <div class="col-lg-6 col-7">
                                    <h6 class="h2 d-inline-block mb-0">代练功能</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">代练功能</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">代练管理</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
            <?php
            if($qq == "" || $qq == null || !$cha1){
                ?>
                <div class="container-fluid mt--6">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 card-wrapper ct-example">
                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class="text-muted">代练账号不存在</span><br>
                                        <p style="margin-top: 6px;">
                                            <a class="btn  btn-sm btn btn-outline-primary" href="./index.php?mod=xd">去下单</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }elseif($arr['ret'] != 0 || $dgapi == "" || $dgapi == null){
                ?>
                <div class="container-fluid mt--6">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 card-wrapper ct-example">
                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class="text-muted">接口请求失败，请刷新重试</span><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }else
            /**if($qq_sjh == "" || $qq_sjh == null || $qq_sjh == 0){
                ?>
                <div class="container-fluid mt--6">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 card-wrapper ct-example">
                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class="text-muted">请先绑定手机号后再进行操作</span><br>
                                        <p style="margin-top: 6px;">
                                            <a class="btn  btn-sm btn btn-outline-primary" onclick="bdsj_tcc('<?php echo $yz_id;?>');">去绑定</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }else
            **/{
            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                $txc = '75';
                $nc = '45';
            }else{
                $txc = '80';
                $nc = '55';
            }
            ?>
            <div class="container-fluid mt--6">
                <div class="row justify-content-center">
                    <div class="col-lg-8 card-wrapper ct-example">
                        <div class="card qqsetcard" style="margin-top: 28px;">
                            <div class="card-body" style="padding: .6rem;">
                                <div class="row justify-content-center" style="margin-top: -8px;">
                                    <div class="col-lg-3 order-lg-2">
                                        <div class="card-profile-image">
                                            <a href="javascript:;">
                                                <img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cha1['qq']?>&s=100" class="rounded-circle" style="width: <?php echo $txc?>px;border: .16rem solid hsla(213, 63%, 44%, 0.15);">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="dropdown" style="top: 10px;position: absolute;right: 0px;">
                                    <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                        <a class="dropdown-item text-hui" href="javascript:;" onclick="dgjl('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">操作记录</a>
                                        <a class="dropdown-item text-hui" href="javascript:;" onclick="dgrz('<?php echo $cha1['id']?>')">代挂认证</a>
                                        <a class="dropdown-item text-warning" href="javascript:;" onclick="htpz('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">花藤配置</a>
                                        <a class="dropdown-item text-warning" href="javascript:;" id="repz" onclick="repz('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>','<?php echo $_SESSION['repz']?>')">燃鹅配置</a>
                                        <a class="dropdown-item text-warning" href="javascript:;" onclick="xypz('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">心悦配置</a>
                                        <a class="dropdown-item text-danger" href="javascript:;" onclick="ghzh('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">更换账号</a>
                                    </div>
                                </div>
                                <div class="text-center" style="margin-top: <?php echo $nc?>px;margin-bottom: 13px;">
                                    <span class="badge badge-pill badge-<?php echo qqztcss($arr['status'])?>" style="min-width: 80px;"><?php echo $cha1['qq']?></span>
                                </div>
                                <?php
                                if($arr['level']['data'] != "" || $arr['level']['data'] != null){
                                if($arr['level']['data']['iSVip']  == 1 || $arr['level']['data']['iVip']  == 1) {//是否vip或svip
                                if($arr['level']['data']['iSVip']  == 1){//超会
                                    if($arr['level']['data']['iYearVip']  == 1){
                                        ?>
                                        <div class="text-center">
                                            <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/svip/lv/year-svip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                                        </div>
                                        <?php
                                    }else{
                                        ?>
                                        <div class="text-center">
                                            <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/svip/lv/svip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                                        </div>
                                        <?php
                                    }
                                }elseif($arr['level']['data']['iVip']  == 1){//普会
                                if($arr['level']['data']['iYearVip']  == 1){
                                    ?>
                                    <div class="text-center">
                                        <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/year-vip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                                    </div>
                                    <?php
                                }else{
                                ?>
                                <div class="text-center"
                                <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/vip<?php echo $arr['level']['data']['iVipLevel']?>-l2-on.png">
                            </div>
                            <?php
                            }
                            }
                            }else{
                                if($arr['level']['data']['iVipLevel'] == 1 || $arr['level']['data']['iVipLevel'] == 0){
                                    ?>
                                    <div class="text-center">
                                        <img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/vip1-l2-off.png">
                                    </div>
                                    <?php
                                }else{
                                    ?>
                                    <div class="text-center">
                                        <?php echo '<img class="qqvipimg" src="//imgcache.gtimg.cn/vipstyle/component/img/nameplate/vip/lv/vip'.$arr['level']['data']['iVipLevel'].'-l2-off.png">';?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                            <div class="text-center" style="margin-bottom: 8px;">
                                <?php echo qqdjImg($arr['level']['data']['iQQLevel'])?>
                            </div>
                            <?php

                            }
                            ?>
                            <div class="text-center" style="margin-bottom: 20px;">
                                <span class="text-muted"><?php echo qqztms($arr['status'])?></span><br>
                                <?php
                                if($arr['status'] == 20){
                                    ?>
                                    <button type="button" class="btn btn-warning btn-sm" onclick="sjhdl('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">
                                        <span class="btn-inner--text">使用手机号登录</span>
                                    </button>
                                    <?php
                                }
                                ?>
                            </div>
                            <!--按钮-->
                            <div class="text-center">
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="bg('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>')">
                                        <span class="btn-inner--icon"><i class="ni ni-check-bold"></i></span>
                                        <span class="btn-inner--text">一键补挂</span>
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="gxmm(<?php echo $cha1['id']?>)">
                                        <span class="btn-inner--icon"><i class="fa fa-undo" style="top: 1px;"></i></span>
                                        <span class="btn-inner--text">更新密码</span>
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="xf('<?php echo $cha1['qq']?>','0','<?php echo $cha1['id']?>')">
                                        <span class="btn-inner--icon"><i class="ni ni-cart"></i></span>
                                        <span class="btn-inner--text">下单/续费</span>
                                                                                                </button></br></br>

    <!--帮助-->           
                     </div>   
                            <div class="accordion dgbzsbj" id="accordionExample" style="display:none">
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header dgbz" id="gg1" data-toggle="collapse" data-target="#gg1s" aria-expanded="false" aria-controls="collapseOne">
                                        <h5 class="mb-0" style="margin-left: 10px;">开启登录保护挂机教程</h5>
                                    </div>
                                    <div id="gg1s" class="collapse" aria-labelledby="gg1" data-parent="#accordionExample">
                                        <div class="card-body bznr">
                                            <p>为了更安全的为您挂机，我们建议您开启QQ登录保护。</p>
                                            <p class="bz3">开启登录保护挂机流程如下：</p>
                                            <p>1、打开手机QQ -&gt; 设置 -&gt; 账号安全 -&gt; 开启登录保护。</p>
                                            <p>2、开启后在本页面点击“一键补挂”按钮，进行补挂一次。</p>
                                            <p class="bz3 text-danger">补挂过程中系统会引导您完成登录保护验证，该验证完成一次即可。</p>
                                            <p class="text-danger">本站支持【密保手机短信】和【手机QQ扫码】两种方式验证登录保护。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header dgbz" id="gg2" data-toggle="collapse" data-target="#gg2s" aria-expanded="false" aria-controls="collapseTwo">
                                        <h5 class="mb-0" style="margin-left: 10px;">【挂机地区】使用说明</h5>
                                    </div>
                                    <div id="gg2s" class="collapse" aria-labelledby="gg2" data-parent="#accordionExample">
                                        <div class="card-body bznr">
                                            <p>全网首家实现多地区挂机技术的QQ等级挂机平台，支持全国30个地区可选，使用QQ常用地进行挂机可有效防止异地登录冻结，让您挂机的更稳定，更高效。</p>
                                            <p class="bz3 text-hui">注：挂机地区每次更换需要间隔一个小时，更换后请手动补挂一次，以确保QQ可以在新地区正常登录挂机。</p>
                                            <p class="bz3 text-danger">警告：除非下单时选错了地区，否则请不要更换，换错地区将导致QQ出现异地冻结、无法挂机等问题，白白浪费挂机时间。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header dgbz" id="gg3" data-toggle="collapse" data-target="#gg3s" aria-expanded="false" aria-controls="collapseTwo">
                                        <h5 class="mb-0" style="margin-left: 10px;">【挂机时间】使用说明</h5>
                                    </div>
                                    <div id="gg3s" class="collapse" aria-labelledby="gg3" data-parent="#accordionExample">
                                        <div class="card-body bznr">
                                            <p>普通代挂网由于技术有限，只能在凌晨挂机，如您凌晨需要使用QQ，代挂会跟您抢登录，造成您无法正常使用，我们已率先实现定时代挂技术，您可以将挂机时间设置到不使用QQ的时间点（默认时间为凌晨12点），系统将在您设定的时间为您代挂。</p>
                                            <p class="bz3 text-hui">注：凌晨00:00 - 早上06:00之间有大量QQ需要排队挂机，如果您将挂机时间设定在该时间段内，系统仅保证在您设定的时间之后进行挂机。（其它时间段可准时）</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header dgbz" id="gg4" data-toggle="collapse" data-target="#gg4s" aria-expanded="false" aria-controls="collapseTwo">
                                        <h5 class="mb-0" style="margin-left: 10px;">QQ可能会冻结保护的说明</h5>
                                    </div>
                                    <div id="gg4s" class="collapse" aria-labelledby="gg4" data-parent="#accordionExample">
                                        <div class="card-body bznr">
                                            <p>本站已更新最新不冻结挂机技术，挂机登录地区已覆盖全国30个省份，如您的QQ出现异地登录被冻结保护，可能是下单时选错挂机地区导致，请解冻后在本页面更新一次QQ密码即可恢复挂机。</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header dgbz" id="gg5" data-toggle="collapse" data-target="#ggs" aria-expanded="false" aria-controls="collapseTwo">
                                        <h5 class="mb-0" style="margin-left: 10px;">QQ出现冻结保护的解除方法</h5>
                                    </div>
                                    <div id="ggs" class="collapse" aria-labelledby="gg5" data-parent="#accordionExample">
                                        <div class="card-body bznr">
                                            <p>方法1：打开QQ安全中心APP，按APP内提示指引解除保护。</p>
                                            <p>方法2：登录 <a href="https://aq.qq.com/007" target="_blank" class="text-info">https://aq.qq.com/007</a> 按网页上提示步骤解除保护。</p>
                                            <p>解除保护后在本页面更新一次QQ密码就可以恢复代挂了。</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-fo text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                            <a href="javascript:;" onclick="gjbz2()" class="text-hui">查看挂机帮助</a>
                        </div>
                    </div>
                    <div class="card qqsetcard">
                        <div class="qh11 qdc qtc">
                            <div class="qw qds1 qbr">
                                <span class="inline" onclick="gxdq('<?php echo $cha1['qq']?>','<?php echo $cha1['id']?>','<?php echo $cha1['area']?>')">
                                    <div class="qf13 text-success">
                                        <span id="area"><?php echo gjdq($cha1['area'])?></span>
                                    </div>
                                    <div class="qmt1 text-hui qf13">
                                        <i class="fa fa-map-marker qmr1"></i>
                                        挂机地区
                                    </div>
                                </span>
                            </div>
                            <div class="qw qds1 qbr">
                                <span class="inline" onclick="xggjsj('<?php echo $cha1['id']?>','<?php echo $cha1['qq']?>','<?php echo $cha1['exetm']?>')">
                                    <div class="qf13 text-success">
                                        <span id="exetm"><?php echo $cha1['exetm']?></span>
                                    </div>
                                    <div class="qmt1 text-hui qf13">
                                        <i class="fa fa-clock-o qmr1"></i>
                                        挂机时间
                                    </div>
                                </span>
                            </div>
                            <div class="qw qds1">
                                <span class="inline" onclick="notify('ni ni-bell-55','消息通知','该功能正在努力开发中...','warning','top','right');">
                                    <?php
                                    if($qq_sjh == "" || $qq_sjh == null || $qq_sjh == 0){
                                        echo '<div class="qf13 text-hui"><span>未设置</span></div>';
                                    }else{
                                        if($cha1['sms'] == 0){
                                            echo '<div class="qf13 text-danger"><span>未开启</span></div>';
                                        }elseif($cha1['sms'] == 1){
                                            echo '<div class="qf13 text-success"><span>已开启</span></div>';
                                        }else{
                                            echo '<div class="qf13 text-danger"><span>未知</span></div>';
                                        }
                                    }
                                    ?>
                                    <div class="qmt1 text-hui qf13">
                                        <i class="fa fa-envelope-o qmr1"></i>
                                        短信通知
                                    </div>
                                </span>
                            </div>
                        </div>
                        <div class="card-fo text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                            <a href="javascript:;" class="text-hui">挂机配置，点击可进行设置</a>
                        </div>
                    </div>
                    <div class="card qqsetcard">
                        <div class="card-hd text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                            <a href="javascript:;" class="text-warning">等级加速功能</a>
                        </div>
                        <!--等级加速功能-->
                        <div class="list-group list-group-flush">
                            <?php
                            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                foreach ($arr['list'] as $jsxm=>$jsarr){
                                    if($jsxm == "pc" ||$jsxm == "gd" || $jsxm == "sq" || $jsxm == "yy" || $jsxm == "zb" || $jsxm == "lw" ||   $jsxm == "ws" ||  $jsxm == "sk" || $jsxm == "qz" || $jsxm == "ad" || $jsxm == "lx" || $jsxm == "sj"){
                                        $enddate = date('Y-m-d H:i:s', $jsarr['time']);
                                        $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                        $dggnkg = '';
                                        if($jsarr['time'] <= 0){//未下单
                                            $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                                            $dggnkg = '';
                                        }elseif($syts < 1){//已到期
                                            $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                                            $dggnkg = '';
                                        }else{
                                            if($jsarr['status'] == 20 || $jsarr['status'] == 21){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">挂机异常</span>';
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($jsarr['status'],$jsxm).'</span></div>';
                                            }else{
                                                if($arr['status'] == 1 && $jsarr['mod'] == 1 && $jsarr['status'] == 0){
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$jsxm).'</span>';//等待挂机
                                                }else{
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">'.gnztms($jsarr['status'],$jsxm).'</span>';
                                                }

                                                if($jsxm == 'yd' && $jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                                                    $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                                                }else{
                                                    $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $jsarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                                                }
                                            }
                                            if($arr['status'] !=1){
                                                $gnjz = 'disabled';
                                                $onclick = "onclick=\"gnjz()\"";
                                            }else{
                                                $gnjz = '';
                                                $onclick = "onclick=\"gnzt('{$cha1['id']}','{$jsxm}')\"";
                                            }

                                            if($jsarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                                $gnkg = 'checked';
                                                $gnkgs = 0;
                                            }else{
                                                $gnkg = '';
                                                $gnkgs = 1;
                                            }
                                            $dggnkg = '<div style="padding-right: 10px;">
                                                       <label class="custom-toggle">
                                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                                       </label>
                                                   </div>';
                                        }

                                        ?>
                                        <a href="javascript:;" class="list-group-item" id="is<?php echo $jsxm?>">
                                            <div class="row align-items-center">
                                                <div class="col-auto xmtpbj">
                                                    <img alt="" src="./assets/argon/img/dg/<?php echo $jsxm?>.png" class="xmimg">
                                                </div>
                                                <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $jsxm?>','<?php echo $cha1['id']?>')">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span id="is<?php echo $jsxm?>c"><i class="fa fa-circle text-<?php echo gnztcss($jsarr['status'])?>" style="vertical-align: middle"></i></span>
                                                            <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($jsxm)?></span>
                                                            <span>
                                                        <?php echo $dqzt?>
                                                        </span>
                                                        </div>
                                                    </div>
                                                    <?php echo $dgfbt;?>
                                                </div>
                                                <?php echo $dggnkg?>
                                            </div>
                                        </a>
                                        <?php
                                    }
                                }
                            }else{
                                foreach ($arr['list'] as $jsxm=>$jsarr){
                                    if($jsxm == "pc" ||$jsxm == "gd" || $jsxm == "sq" || $jsxm == "yy" || $jsxm == "zb" || $jsxm == "lw" ||   $jsxm == "ws" ||  $jsxm == "sk" || $jsxm == "qz" || $jsxm == "ad" || $jsxm == "lx" || $jsxm == "sj"){
                                        $enddate = date('Y-m-d H:i:s', $jsarr['time']);
                                        $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';//项目说明

                                        $dqzt = '';
                                        $jrshuju = '';
                                        if($jsarr['time'] <= 0) {//未下单
                                            $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                                        }elseif($syts < 1) {//已到期
                                            $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                        }else{
                                            if($jsarr['status'] == 20 || $jsarr['status'] == 21){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">挂机异常</span>';
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($jsarr['status'],$jsxm).'</span></div>';
                                            }else{
                                                if($arr['status'] == 1 && $jsarr['mod'] == 1 && $jsarr['status'] == 0){
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$jsxm).'</span>';//等待挂机
                                                }else{
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">'.gnztms($jsarr['status'],$jsxm).'</span>';
                                                }

                                                if($jsxm == 'yd' && $jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                                                    $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                                                }else{
                                                    $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                                                }

                                                if($jsxm == 'gj'){
                                                    if($jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['gjtime'] != 0 && $jsarr['status'] == 7){
                                                        $gjwcsj = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['gjline']))-strtotime($times))%86400/60);
                                                        if($gjwcsj >= 1){
                                                            $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">预计：<span class="text-sm text-danger">'.$gjwcsj.'</span> 分钟后完成</span>';
                                                        }
                                                    }
                                                }
                                                if($jsxm == 'kj'){
                                                    if($jsarr['mod'] == 1 && $arr['status'] == 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">访客数：<span class="text-sm text-danger">'.$arr['cache']['qzonenum'].'</span> 人</span>';
                                                    }
                                                }
                                            }
                                            $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $jsarr['time']).'</span></p></div>';
                                        }

                                        if($arr['status'] !=1){
                                            $gnjz = 'disabled';
                                            $onclick = "onclick=\"gnjz()\"";
                                        }else{
                                            $gnjz = '';
                                            $onclick = "onclick=\"gnzt('{$cha1['id']}','{$jsxm}')\"";
                                        }

                                        if($jsarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                            $gnkg = 'checked';
                                            $gnkgs = 0;
                                        }else{
                                            $gnkg = '';
                                            $gnkgs = 1;
                                        }
                                        $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';
                                        ?>
                                        <a href="javascript:;" class="list-group-item" id="is<?php echo $jsxm?>">
                                            <div class="row align-items-center">
                                                <div class="col-auto xmtpbj">
                                                    <img alt="" src="./assets/argon/img/dg/<?php echo $jsxm?>.png" class="xmimg">
                                                </div>
                                                <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $jsxm?>','<?php echo $cha1['id']?>')">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span id="is<?php echo $jsxm?>c"><i class="fa fa-circle text-<?php echo gnztcss($jsarr['status'])?>" style="vertical-align: middle"></i></span>
                                                            <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($jsxm)?></span>
                                                            <span>
                                                                <?php echo $dqzt?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <?php echo $dgfbt;?>
                                                </div>
                                                <div class="col ml--2">
                                                    <?php echo $jrshuju;?>
                                                </div>
                                                <div class="col ml--2 gnky">
                                                    <?php echo $bt2;?>
                                                </div>
                                                <?php echo $dggnkg?>
                                            </div>
                                        </a>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card qqsetcard">
                        <div class="card-hd text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                            <a href="javascript:;" class="text-success">签到项目功能</a>
                        </div>
                        <!--签到项目功能-->
                        <div class="list-group list-group-flush">
                            <?php
                            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                foreach ($arr['list'] as $kzxm=>$kzarr){
                                    if($kzxm == "hy" || $kzxm == "dh" || $kzxm == "hz" || $kzxm == "lz" || $kzxm == "lv" || $kzxm == "yq" || $kzxm == "ht" || $kzxm == "sp" || $kzxm == "sw" || $kzxm == "cd" || $kzxm == "ld"){
                                        $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                        $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数

                                        if($kzarr['time'] <= 0){//未下单
                                            $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                            $dggnkg = '';
                                            $gnpz ='';
                                        }elseif($syts < 1){//已到期
                                            $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                            $dggnkg = '';
                                            $gnpz ='';
                                        }else{
                                            if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                            }else{
                                                if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';
                                                }else{
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                                }
                                                $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                                            }
                                            if($arr['status'] !=1){
                                                $gnjz = 'disabled';
                                                $onclick = "onclick=\"gnjz()\"";
                                            }else{
                                                $gnjz = '';
                                                $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                            }

                                            if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                                $gnkg = 'checked';
                                                $gnkgs = 0;
                                                $gnpz ='';
                                            }else{
                                                $gnkg = '';
                                                $gnkgs = 1;
                                                $gnpz ='';
                                            }
                                            $dggnkg = '<div style="padding-right: 10px;">
                                                       <label class="custom-toggle">
                                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                                       </label>
                                                   </div>';
                                        }
                                        if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                            $gnico = 'fa fa-cog';
                                        }else{
                                            $gnico = 'fa fa-circle';
                                        }
                                        ?>
                                        <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                            <div class="row align-items-center">
                                                <div class="col-auto xmtpbj">
                                                    <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                                </div>
                                                <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i>
                                                            <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                            <span><?php echo $dqzt?></span>
                                                        </div>
                                                    </div>
                                                    <?php echo $dgfbt;?>
                                                </div>
                                                <?php echo $dggnkg?>
                                            </div>
                                        </a>
                                        <?php
                                    }
                                }
                            }else{
                                foreach ($arr['list'] as $kzxm=>$kzarr) {
                                    if($kzxm == "hy" || $kzxm == "dh" || $kzxm == "hz" || $kzxm == "lz" || $kzxm == "lv" || $kzxm == "yq" || $kzxm == "ht" || $kzxm == "sp" || $kzxm == "sw" || $kzxm == "cd" || $kzxm == "ld"){
                                        $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                        $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';//项目说明

                                        $dqzt = '';
                                        $jrshuju = '';
                                        if($kzarr['time'] <= 0) {//未下单
                                            $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                                        }elseif($syts < 1) {//已到期
                                            $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                        }else{
                                            if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                            }else{
                                                if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';//等待挂机
                                                }else{
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                                }

                                                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';

                                                if($kzxm == 're'){
                                                    if($kzarr['mod'] == 1 && $arr['status'] == 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">已跑：<span class="text-sm text-danger">'.$arr['cache']['ranenum'].'</span> 金币</span>';
                                                    }
                                                }
                                                if($kzxm == 'mc'){
                                                    if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['mcnexttime'] != 0){
                                                        $mcnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['mcnexttime']))-strtotime($times))%86400/60);
                                                        if($mcnexttime >= 1){
                                                            $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$mcnexttime.'</span> 分钟后</span>';
                                                        }
                                                    }
                                                }
                                                if($kzxm == 'cc'){
                                                    if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ccnexttime'] != 0){
                                                        $ccnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['ccnexttime']))-strtotime($times))%86400/60);
                                                        if($ccnexttime >= 1){
                                                            $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$ccnexttime.'</span> 分钟后</span>';
                                                        }
                                                    }
                                                }
                                            }
                                            $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span></p></div>';
                                        }

                                        if($arr['status'] !=1){
                                            $gnjz = 'disabled';
                                            $onclick = "onclick=\"gnjz()\"";
                                        }else{
                                            $gnjz = '';
                                            $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                        }

                                        if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                            $gnkg = 'checked';
                                            $gnkgs = 0;
                                        }else{
                                            $gnkg = '';
                                            $gnkgs = 1;
                                        }
                                        $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';

                                        if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                            $gnico = 'fa fa-cog';
                                        }else{
                                            $gnico = 'fa fa-circle';
                                        }
                                        ?>
                                        <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                            <div class="row align-items-center">
                                                <div class="col-auto xmtpbj">
                                                    <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                                </div>
                                                <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span id="is<?php echo $kzxm?>c"><i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i></span>
                                                            <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                            <span>
                                                                <?php echo $dqzt?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <?php echo $dgfbt;?>
                                                </div>
                                                <div class="col ml--2">
                                                    <?php echo $jrshuju;?>
                                                </div>
                                                <div class="col ml--2 gnky">
                                                    <?php echo $bt2;?>
                                                </div>
                                                <?php echo $dggnkg?>
                                            </div>
                                        </a>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card qqsetcard">
                        <div class="card-hd text-center qf0" style="padding: .1rem .1rem;" id="bzbt">
                            <a href="javascript:;" class="text-danger">扩展项目功能</a>
                        </div>
                        <!--扩展项目功能-->
                        <div class="list-group list-group-flush">
                            <?php
                            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                foreach ($arr['list'] as $kzxm=>$kzarr){
                                    if($kzxm == "mc" || $kzxm == "cc" || $kzxm == "re" || $kzxm == "xy" || $kzxm == "dr" || $kzxm == "ql" || $kzxm == "mg" || $kzxm == "kg" || $kzxm == "qb"){
                                        $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                        $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数

                                        if($kzarr['time'] <= 0){//未下单
                                            $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                            $dggnkg = '';
                                            $gnpz ='';
                                        }elseif($syts < 1){//已到期
                                            $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';
                                            $dggnkg = '';
                                            $gnpz ='';
                                        }else{
                                            if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                            }else{
                                                if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';
                                                }else{
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                                }
                                                $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                                            }
                                            if($arr['status'] !=1){
                                                $gnjz = 'disabled';
                                                $onclick = "onclick=\"gnjz()\"";
                                            }else{
                                                $gnjz = '';
                                                $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                            }

                                            if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                                $gnkg = 'checked';
                                                $gnkgs = 0;
                                                $gnpz ='';
                                            }else{
                                                $gnkg = '';
                                                $gnkgs = 1;
                                                $gnpz ='';
                                            }
                                            $dggnkg = '<div style="padding-right: 10px;">
                                                       <label class="custom-toggle">
                                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                                       </label>
                                                   </div>';
                                        }
                                        if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                            $gnico = 'fa fa-cog';
                                        }else{
                                            $gnico = 'fa fa-circle';
                                        }
                                        ?>
                                        <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                            <div class="row align-items-center">
                                                <div class="col-auto xmtpbj">
                                                    <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                                </div>
                                                <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i>
                                                            <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                            <span><?php echo $dqzt?></span>
                                                        </div>
                                                    </div>
                                                    <?php echo $dgfbt;?>
                                                </div>
                                                <?php echo $dggnkg?>
                                            </div>
                                        </a>
                                        <?php
                                    }
                                }
                            }else{
                                foreach ($arr['list'] as $kzxm=>$kzarr) {
                                    if($kzxm == "mc" || $kzxm == "cc" || $kzxm == "re" || $kzxm == "xy" || $kzxm == "dr" || $kzxm == "ql" || $kzxm == "mg" || $kzxm == "kg" || $kzxm == "qb"){
                                        $enddate = date('Y-m-d H:i:s', $kzarr['time']);
                                        $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';//项目说明

                                        $dqzt = '';
                                        $jrshuju = '';
                                        if($kzarr['time'] <= 0) {//未下单
                                            $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                                        }elseif($syts < 1) {//已到期
                                            $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                                        }else{
                                            if($kzarr['status'] == 20 || $kzarr['status'] == 21){
                                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">挂机异常</span>';
                                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($kzarr['status'],$kzxm).'</span></div>';
                                            }else{
                                                if($arr['status'] == 1 && $kzarr['mod'] == 1 && $kzarr['status'] == 0){
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$kzxm).'</span>';//等待挂机
                                                }else{
                                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($kzarr['status']).'">'.gnztms($kzarr['status'],$kzxm).'</span>';
                                                }

                                                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($kzxm,1).'</span></div>';

                                                if($kzxm == 're'){
                                                    if($kzarr['mod'] == 1 && $arr['status'] == 1){
                                                        $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">已跑：<span class="text-sm text-danger">'.$arr['cache']['ranenum'].'</span> 金币</span>';
                                                    }
                                                }
                                                if($kzxm == 'mc'){
                                                    if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['mcnexttime'] != 0){
                                                        $mcnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['mcnexttime']))-strtotime($times))%86400/60);
                                                        if($mcnexttime >= 1){
                                                            $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$mcnexttime.'</span> 分钟后</span>';
                                                        }
                                                    }
                                                }
                                                if($kzxm == 'cc'){
                                                    if($kzarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ccnexttime'] != 0){
                                                        $ccnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['ccnexttime']))-strtotime($times))%86400/60);
                                                        if($ccnexttime >= 1){
                                                            $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$ccnexttime.'</span> 分钟后</span>';
                                                        }
                                                    }
                                                }
                                            }
                                            $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $kzarr['time']).'</span></p></div>';
                                        }

                                        if($arr['status'] !=1){
                                            $gnjz = 'disabled';
                                            $onclick = "onclick=\"gnjz()\"";
                                        }else{
                                            $gnjz = '';
                                            $onclick = "onclick=\"gnzt('{$cha1['id']}','{$kzxm}')\"";
                                        }

                                        if($kzarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                                            $gnkg = 'checked';
                                            $gnkgs = 0;
                                        }else{
                                            $gnkg = '';
                                            $gnkgs = 1;
                                        }
                                        $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';

                                        if($kzxm == 'ht' || $kzxm == 're' || $kzxm == 'xy'){
                                            $gnico = 'fa fa-cog';
                                        }else{
                                            $gnico = 'fa fa-circle';
                                        }
                                        ?>
                                        <a href="javascript:;" class="list-group-item" id="is<?php echo $kzxm?>">
                                            <div class="row align-items-center">
                                                <div class="col-auto xmtpbj">
                                                    <img alt="" src="./assets/argon/img/dg/<?php echo $kzxm?>.png" class="xmimg">
                                                </div>
                                                <div class="col ml--2" onclick="xf('<?php echo $cha1['qq']?>','<?php echo $kzxm?>','<?php echo $cha1['id']?>')">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span id="is<?php echo $kzxm?>c"><i class="<?php echo $gnico?> text-<?php echo gnztcss($kzarr['status'])?>" style="vertical-align: middle"></i></span>
                                                            <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);"><?php echo dgxm($kzxm)?></span>
                                                            <span>
                                                                <?php echo $dqzt?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <?php echo $dgfbt;?>
                                                </div>
                                                <div class="col ml--2">
                                                    <?php echo $jrshuju;?>
                                                </div>
                                                <div class="col ml--2 gnky">
                                                    <?php echo $bt2;?>
                                                </div>
                                                <?php echo $dggnkg?>
                                            </div>
                                        </a>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                        <div class="card-fo text-center qf0" style="padding: .1rem .1rem;border-top: 0px solid rgba(0, 0, 0, .05);">
                            <a href="javascript:;" class="text-hui">~ 到底了 ~</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    </div>
    </div>
    <?php include("./template/argon/script.php");?>
    <script>
        <?php
        if($arr['ret'] == 0){
        if($cxyh['sjh'] == "" || $cxyh['sjh'] == null){
            //未绑定
        }else{
        //已绑定
        if($qq_sjh == "" || $qq_sjh == null || $qq_sjh == 0){
        ?>qq_bdsj("<?php echo $cha1['id']?>");<?php
        }
        }
        }
        ?>
    </script>
    </body>
    </html>
    <?php
}
?>