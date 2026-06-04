<!--


                                         
                                   .. .vr       
                                 qBMBBBMBMY     
                                8BBBBBOBMBMv    
                              iMBMM5vOY:BMBBv        
              .r,             OBM;   .: rBBBBBY     
              vUL             7BB   .;7. LBMMBBM.   
             .@Wwz.           :uvir .i:.iLMOMOBM..  
              vv::r;             iY. ...rv,@arqiao. 
               Li. i:             v:.::::7vOBBMBL.. 
               ,i7: vSUi,         :M7.:.,:u08OP. .  
                 .N2k5u1ju7,..     BMGiiL7   ,i,i.  
                  :rLjFYjvjLY7r::.  ;v  vr... rE8q;.:,, 
                 751jSLXPFu5uU@guohezou.,1vjY2E8@Yizero.    
                 BB:FMu rkM8Eq0PFjF15FZ0Xu15F25uuLuu25Gi.   
               ivSvvXL    :v58ZOGZXF2UUkFSFkU1u125uUJUUZ,   
             :@kevensun.      ,iY20GOXSUXkSuS2F5XXkUX5SEv.  
         .:i0BMBMBBOOBMUi;,        ,;8PkFP5NkPXkFqPEqqkZu.  
       .rqMqBBMOMMBMBBBM .           @kexianli.S11kFSU5q5   
     .7BBOi1L1MM8BBBOMBB..,          8kqS52XkkU1Uqkk1kUEJ   
     .;MBZ;iiMBMBMMOBBBu ,           1OkS1F1X5kPP112F51kU   
       .rPY  OMBMBBBMBB2 ,.          rME5SSSFk1XPqFNkSUPZ,.
              ;;JuBML::r:.:.,,        SZPX0SXSP5kXGNP15UBr.
                  L,    :@huhao.      :MNZqNXqSqXk2E0PSXPE .
              viLBX.,,v8Bj. i:r7:,     2Zkqq0XXSNN0NOXXSXOU 
            :r2. rMBGBMGi .7Y, 1i::i   vO0PMNNSXXEqP@Secbone.
            .i1r. .jkY,    vE. iY....  20Fq0q5X5F1S2F22uuv1M;
                            孩子又来偷源码了啊
-->
<?php
if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
	$logos = 'width: 300%;height: 100%;';
	$foot = 'font-size: 40px;';
	$ms = 'font-size: 26px;';
	$anniu = 'font-size: 30px';
	$FirstBlock__item = 'width: 380px;';
	$FirstBlock__iteminner = 'left: -380px;width: 380px;';
	$nav_a = 'font-size: 40px;';
	$nav = 'margin-top: 30px;';
}else{
	$logos = '';
	$foot = '';
	$ms = '';
	$anniu = '';
	$FirstBlock__item = 'width: 310px;';
	$FirstBlock__iteminner = 'left: -310px;width: 310px;';
	$nav_a = 'font-size: 13px;';
    $nav = '';
}

$end_date = "2021-08-01";

$start_time = strtotime($time);
$end_time = strtotime($end_date);
$days = abs(($start_time - $end_time) / 86400);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title><?php echo $dg['title']?></title>
    <meta name="keywords" content="<?php echo $dg['keywords']?>">
    <meta name="description" content="<?php echo $dg['description']?>">
    <meta name="viewport" content="width=1300">
    <link rel="icon" type="image/png" href="../../assets/argon/img/brand/favicon.png">
    <link rel="stylesheet" href='../../assets/argon/index_1/css/style.css' type="text/css" />
</head>
<body id="PageTop">
<div class="wrap">
    <header class="Header clear">
        <nav class="Nav" style="<?php echo $nav?>">
            <ul>
                <li><a href="/" style="<?php echo $nav_a?>"><span>首页</span><div class="Nav__line"></div></a></li>
                <li><a class="js-page-transition" data-page-slug="mission" href="#" style="<?php echo $nav_a?>"><span>网站介绍</span><div class="Nav__line"></div></a></li>
                <li><a class="js-page-transition" data-page-slug="action" href="#" style="<?php echo $nav_a?>"><span>功能介绍</span><div class="Nav__line"></div></a></li>
                <li><a class="js-page-transition" data-page-slug="solution" href="#" style="<?php echo $nav_a?>"><span>网站优势</span><div class="Nav__line"></div></a></li>
                <li><a class="js-page-transition" data-page-slug="recruit" href="#" style="<?php echo $nav_a?>"><span>合作方案</span><div class="Nav__line"></div></a></li>
                <li><a class="js-page-transition" data-page-slug="company" href="#" style="<?php echo $nav_a?>"><span>最新加入</span><div class="Nav__line"></div></a></li>
            </ul>
        </nav>
    </header>
    <div class="Container">
        <div class="Container__inner">
            <!-- =====================
                主引导
            =====================-->
            <article id="JsFirstBlock" class="FirstBlock"><div class="FirstBlock__inner">
                    <h2 class="FirstBlock__logo"><span><img src="../../assets/argon/index_1/img/logo.png" width="545" height="44"></span></h2>
                    <ul class="FirstBlock__items">
                        <li class="FirstBlock__item" style="<?php echo $FirstBlock__item?>"><div class="FirstBlock__item-inner" style="<?php echo $FirstBlock__iteminner?>">
                                <h3><img src="../../assets/argon/index_1/img/mission.png" width="123" height="20"></h3>
                                <p style="<?php echo $ms?>">welcome you<br>欢迎使用<?php echo $dg['name']?><br>价格合理，服务我们更周到</p>
                                <a style="<?php echo $anniu?>" href="./index.php?mod=login" class="smoothing" data-page-slug="mission">立即登录</a>
                            </div></li>
                        <li class="FirstBlock__item" style="<?php echo $FirstBlock__item?>"><div class="FirstBlock__item-inner" style="<?php echo $FirstBlock__iteminner?>">
                                <h3><img src="../../assets/argon/index_1/img/action.png" width="140" height="20"></h3>
                                <p style="<?php echo $ms?>">欢迎加入<br>有你更加精彩<br>代练我们更专业</p>
                                <a style="<?php echo $anniu?>" href="./index.php?mod=reg" class="smoothing" data-page-slug="action">立即注册</a>
                            </div></li>
                        <?php
                        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){

                        }else{
                            ?>
                            <li class="FirstBlock__item" style="<?php echo $FirstBlock__item?>"><div class="FirstBlock__item-inner" style="<?php echo $FirstBlock__iteminner?>">
                                    <h3><img src="../../assets/argon/index_1/img/solution.png" width="153" height="20"></h3>
                                    <p style="<?php echo $ms?>">体验不一样的快感<br>保证用户资料的安全性<br>您的选择就是对我们最大的信任</p>
                                    <a style="<?php echo $anniu?>" href="./index.php?mod=home" class="smoothing" data-page-slug="solution">立即进入</a>
                                </div></li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
            </article>

            <!-- =====================
                网站介绍
            =====================-->
            <article id="JsMissionBlock" class="Mission Box">
                <div class="Box__cell is-left">
                    <div class="Box__inner">
                        <p style="font-size: 40px;margin-bottom: -20px;">网站介绍 - <?php echo $dg['name']?></p>
                        <p class="text-hui" style="font-size: 20px;">致广大用户和代理</p>
                        <hr>
                        <div class="Box__section">
                            <p>
                                代练是帮助你QQ等级加速升级，每天帮你完成等级加速任务，服务器每天帮你挂机，免去自己手动的麻烦，本站拥有自主的独家代练系统，可保障所有用户稳定完成加速任务。
                                本站为全网独家实时挂机系统，所有代练功能下单秒挂，全部支持开启设备锁代练，每天不限制时间、不限制次数，可随时在平台内上号挂机，全网首家多地区挂机技术，实现无异常不冻结，欢迎体验。
                            </p>
                        </div>
                    </div>
                </div>
            </article>

            <!-- =====================
                功能介绍
            =====================-->
            <article id="JsActionBlock" class="Action Box">
                <div class="Box__cell is-left">
                    <div class="Box__inner text-center">
                        <p style="font-size: 40px;margin-bottom: -20px;">功能介绍 - <?php echo $dg['name']?></p>
                        <p class="text-hui" style="font-size: 20px;">多样化的设计 人性化管理 因为我们够专业！服务够周到！长久经营服务大众！去除您的顾虑！排除您的烦恼！</p>
                        <hr>
                        <section class="Box__section Action__seven">
                            <ul>
                                <li><img src="../../assets/argon/index_1/img/action-positive.png" height="5" width="160"></li>
                                <li><img src="../../assets/argon/index_1/img/action-pleasent.png" height="5" width="160"></li>
                                <li><img src="../../assets/argon/index_1/img/action-flexible.png" height="5" width="160"></li>
                                <li><img src="../../assets/argon/index_1/img/action-harmony.png" height="5" width="160"></li>
                                <li><img src="../../assets/argon/index_1/img/action-sincere.png" height="5" width="160"></li>
                                <li><img src="../../assets/argon/index_1/img/action-fine.png" height="5" width="160"></li>
                                <li><img src="../../assets/argon/index_1/img/action-elegence.png" height="5" width="160"></li>
                            </ul>
                        </section>

                        <section class="Box__section">
                            <div class="t-v">
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/pc.png" >
                                    <p class="hei f5">电脑在线</p>
                                    <p class="mt3 f3 hui">电脑挂QQ2小时/加速0.5天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/sq.png" >
                                    <p class="hei f5">手机在线</p>
                                    <p class="mt3 f3 hui">手机挂QQ6小时/加速1.0天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/xz.png" >
                                    <p class="hei f5">勋章加速</p>
                                    <p class="mt3 f3 hui">点亮勋章墙图标/加速0.2天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/gj.png" >
                                    <p class="hei f5">管家加速</p>
                                    <p class="mt3 f3 hui">管家挂机30分钟/加速0.2天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/sy.png" >
                                    <p class="hei f5">手游加速</p>
                                    <p class="mt3 f3 hui">玩10分钟QQ手游/加速0.2天</p>
                                </div>
                            </div>
                            <div class="mt3 t-v">
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/yd.png" >
                                    <p class="hei f5">运动加速</p>
                                    <p class="mt3 f3 hui">步行满5000步/加速0.2天 (月限8次)</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/kj.png" >
                                    <p class="hei f5">空间访客</p>
                                    <p class="mt3 f3 hui">空间刷10个访客/加速0.5天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/ws.png" >
                                    <p class="hei f5">微视加速</p>
                                    <p class="mt3 f3 hui">微视看视频30分钟/加速0.5天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/cm.png" >
                                    <p class="hei f5">厘米加速</p>
                                    <p class="mt3 f3 hui">厘米秀每天70活跃度/加速0.2天</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/hy.png" >
                                    <p class="hei f5">会员成长</p>
                                    <p class="mt3 f3 hui">SVIP6级年费以上用户，每月SVIP成长值840点左右</p>
                                </div>
                            </div>
                            <div class="mt3 t-v">
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/dh.png" >
                                    <p class="hei f5">大会成长</p>
                                    <p class="mt3 f3 hui">大会员签到\访客\点赞\师徒\分享，每日25点成长值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/hz.png" >
                                    <p class="hei f5">黄钻成长</p>
                                    <p class="mt3 f3 hui">黄钻每日签到+公众号签到+打卡，每日7点成长值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/lz.png" >
                                    <p class="hei f5">蓝钻成长</p>
                                    <p class="mt3 f3 hui">蓝钻每日领取两次成长值4+4，每日共8点成长值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/ht.png" >
                                    <p class="hei f5">空间花藤</p>
                                    <p class="mt3 f3 hui">空间花藤4项代养、摘果、吃肥、领取登录礼包等</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/mc.png" >
                                    <p class="hei f5">超级萌宠</p>
                                    <p class="mt3 f3 hui">超级萌宠全自动代养，每月SVIP成长值300点左右</p>
                                </div>
                            </div>
                            <div class="mt3 t-v">
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/sp.png" >
                                    <p class="hei f5">视频签到</p>
                                    <p class="mt3 f3 hui">腾讯视频VIP会员每日一次随机签到（1~99）V力值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/sw.png" >
                                    <p class="hei f5">视频任务</p>
                                    <p class="mt3 f3 hui">二次签到+观看\下载\赠片\弹幕任务，每日40V力值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/dr.png" >
                                    <p class="hei f5">达人补登</p>
                                    <p class="mt3 f3 hui">每日自动帮你领取1张QQ达人补登卡（需自行使用）</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/ql.png" >
                                    <p class="hei f5">情侣空间</p>
                                    <p class="mt3 f3 hui">情侣空间恩爱值代领任务，每月1500以上恩爱值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/cd.png" >
                                    <p class="hei f5">厘米签到</p>
                                    <p class="mt3 f3 hui">厘米世界每日超级签到，每月SVIP成长值150点</p>
                                </div>
                            </div>
                            <div class="mt3 t-v">
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/cc.png" >
                                    <p class="hei f5">厘米萌宠</p>
                                    <p class="mt3 f3 hui">厘米萌宠全自动代养，领取黄钻及黄钻成长值等奖励</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/re.png" >
                                    <p class="hei f5">燃鹅代玩</p>
                                    <p class="mt3 f3 hui">燃鹅向前冲游戏代玩，获得奖券可兑换SVIP及成长值</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/xy.png" >
                                    <p class="hei f5">心悦礼包</p>
                                    <p class="mt3 f3 hui">自动领取心悦俱乐部APP热门手游礼包、G分签到等</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/sk.png" >
                                    <p class="hei f5">手Q打卡</p>
                                    <p class="mt3 f3 hui">每日自动完成手机QQ打卡任务</p>
                                </div>
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/ld.png" >
                                    <p class="hei f5">乐斗礼包</p>
                                    <p class="mt3 f3 hui">自动领取Q宠大乐斗每日礼包</p>
                                </div>
                            </div>
                            <div class="mt3 t-v">
                                <div class="w h19 p2">
                                    <img class="w13 h13" src="../../assets/argon/img/dg/yq.png" >
                                    <p class="hei f5">音乐签到</p>
                                    <p class="mt3 f3 hui">自动完成QQ音乐APP活动中心签到</p>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </article>

            <!-- =====================
                优势
            =====================-->
            <article id="JsSolutionBlock" class="Solution Box">
                <div class="Box__cell is-right">
                    <div class="Box__inner text-center">
                        <p style="font-size: 40px;margin-bottom: -20px;">我们的优势 - <?php echo $dg['name']?></p>
                        <p class="text-hui" style="font-size: 20px;">布式系统架构，全国部署服务器，完美避免QQ异地登陆冻结，稳定代练</p>
                        <hr>
                        <div class="Box__section">
                            <dl>
                                <dt>
                                    <img src="../../assets/argon/index_1/img/icon_sms.png" height="100">
                                    <br> 稳定使用
                                </dt>
                                <dd class="text-hui">
                                    QQ状态码过期提醒/不怕意外/1秒响应/实时反馈/稳定高效
                                </dd>
                            </dl>
                            <dl>
                                <dt>
                                    <img src="../../assets/argon/index_1/img/icon_verify_code.png" height="100">
                                    <br> 离线托管
                                </dt>
                                <dd class="text-hui">
                                    不管你在上班、上学、外出游玩、无需挂机/每日稳定加速等级
                                </dd>
                            </dl>
                            <dl>
                                <dt>
                                    <img src="../../assets/argon/index_1/img/icon_global_sms.png" height="100">
                                    <br> 分布式架构
                                </dt>
                                <dd class="text-hui">
                                    分布式监控系统/24小时不间断/服务器秒级切换/完美放手托管
                                </dd>
                            </dl>
                            <dl>
                                <dt>
                                    <img src="../../assets/argon/index_1/img/icon_gprs.png" height="100">
                                    <br> 节省流量
                                </dt>
                                <dd class="text-hui">
                                    不用下载任何软件/不挂机、电脑、手机、平板都可使用/免除流量
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </article>

            <!-- =====================
                加入
            =====================-->
            <article id="JsCompanyBlock" class="Company Box is-left">
                <div class="Box__cell is-left">
                    <div class="Box__inner text-center">
                        <p style="font-size: 40px;margin-bottom: -20px;">TA们都在使用 - <?php echo $dg['name']?></p>
                        <p class="text-hui" style="font-size: 20px;">运营<?php echo $days?>天，我们已有<span class="text-danger"><?php echo $zhuceyh?></span>位用户和<span class="text-danger"><?php echo $dgqqsl?></span>个代练QQ</p>
                        <hr>
                        <div class="Box__section clear">
                            <?php
                            $rs = $DB->query("SELECT * FROM 95_qq WHERE 1 order by id desc limit 12");
                            while($res = $DB->fetch($rs)){
                                ?>
                                <a href="javascript:;">
                                    <img class="qqlogo" src="//q2.qlogo.cn/headimg_dl?bs=qq&amp;dst_uin=<?php echo $res['qq']?>&amp;src_uin=<?php echo $res['qq']?>&amp;fid=<?php echo $res['qq']?>&amp;spec=100&amp;url_enc=0&amp;referer=bu_interface&amp;term_type=PC" width="80px" height="80px">
                                </a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </article>

            <!-- =====================
               合作方案
            =====================-->
            <article id="JsRecruitBlock" class="Box Recruit">
                <div class="Box__cell is-center">
                    <div class="Box__inner">
                        <div class="Box__section">
                            <p style="font-size: 40px;margin-bottom: -20px;"><?php echo $dg['name']?>合作方案</p>
                            <p class="text-hui" style="font-size: 20px;">诚邀各地能人赞助或加盟，，我们将于网络形式力于专业、守信、创新，诚信的合作，合作主要内容就是当前QQ代练平台，以及后续的网络事业，我们合作双赢，共享市场，用实力打造品质，诚信统领市场，铸造经典品牌，共享繁荣市场。</p>
                            <p>
                                <img src="../../assets/argon/index_1/img/tt.gif" height="50">
                            </p>
                        </div>
                    </div>
                </div>
            </article>

        </div>
    </div>
    <footer class="Footer clear">
        <p class="Footer__copy"><small style="<?php echo $foot?>">© <?php echo $dg['name']?></p>
    </footer>
</div>
<canvas id="jsCanvas" class="canvas" width="1200" height="500"></canvas>
<script src="../../assets/argon/index_1/js/jquery.min.js"></script>
<script src="../../assets/argon/index_1/js/velocity.min.js"></script>
<script src="../../assets/argon/index_1/js/velocity.ui.min.js"></script>
<script src="../../assets/argon/index_1/js/easeljs-0.7.1.min.js"></script>
<script src="../../assets/argon/index_1/js/tweenjs-0.6.0.min.js"></script>
<script src="../../assets/argon/index_1/js/Mao.min.js"></script>
</body>
</html> 
<!--


                                         
                                   .. .vr       
                                 qBMBBBMBMY     
                                8BBBBBOBMBMv    
                              iMBMM5vOY:BMBBv        
              .r,             OBM;   .: rBBBBBY     
              vUL             7BB   .;7. LBMMBBM.   
             .@Wwz.           :uvir .i:.iLMOMOBM..  
              vv::r;             iY. ...rv,@arqiao. 
               Li. i:             v:.::::7vOBBMBL.. 
               ,i7: vSUi,         :M7.:.,:u08OP. .  
                 .N2k5u1ju7,..     BMGiiL7   ,i,i.  
                  :rLjFYjvjLY7r::.  ;v  vr... rE8q;.:,, 
                 751jSLXPFu5uU@guohezou.,1vjY2E8@Yizero.    
                 BB:FMu rkM8Eq0PFjF15FZ0Xu15F25uuLuu25Gi.   
               ivSvvXL    :v58ZOGZXF2UUkFSFkU1u125uUJUUZ,   
             :@kevensun.      ,iY20GOXSUXkSuS2F5XXkUX5SEv.  
         .:i0BMBMBBOOBMUi;,        ,;8PkFP5NkPXkFqPEqqkZu.  
       .rqMqBBMOMMBMBBBM .           @kexianli.S11kFSU5q5   
     .7BBOi1L1MM8BBBOMBB..,          8kqS52XkkU1Uqkk1kUEJ   
     .;MBZ;iiMBMBMMOBBBu ,           1OkS1F1X5kPP112F51kU   
       .rPY  OMBMBBBMBB2 ,.          rME5SSSFk1XPqFNkSUPZ,.
              ;;JuBML::r:.:.,,        SZPX0SXSP5kXGNP15UBr.
                  L,    :@huhao.      :MNZqNXqSqXk2E0PSXPE .
              viLBX.,,v8Bj. i:r7:,     2Zkqq0XXSNN0NOXXSXOU 
            :r2. rMBGBMGi .7Y, 1i::i   vO0PMNNSXXEqP@Secbone.
            .i1r. .jkY,    vE. iY....  20Fq0q5X5F1S2F22uuv1M;
                          孩子又来偷源码了啊
-->
