<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
}elseif($dg['admin_id'] != $cxyh['id']){
    exit("<script language='javascript'>window.location.href='./index.php?mod=home';</script>");
}
?>
<nav class="sidenav navbar navbar-vertical  fixed-left  navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
        <!-- Brand -->
        <div class="sidenav-header  d-flex  align-items-center">
            <a class="navbar-brand" href="javascript:void(0)">
                <h2 style="margin-top:8px;"><?php echo $dg['name']?></h2>
            </a>
            <div class=" ml-auto ">
                <div class="sidenav-toggler d-none d-xl-block" data-action="sidenav-unpin" data-target="#sidenav-main">
                    <div class="sidenav-toggler-inner">
                        <i class="sidenav-toggler-line"></i>
                        <i class="sidenav-toggler-line"></i>
                        <i class="sidenav-toggler-line"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar-inner">
            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="sidenav-collapse-main">
                <!-- Nav items -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a id="navbar-hysys" class="nav-link <?php if($_SESSION['mod1'] == "admin"){echo "active";}else{echo'';}?>" href="#navbar-hysy" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "home"){echo "true";}else{echo"false";}?>" aria-controls="navbar-hysy">
                            <i class="ni ni-shop text-primary"></i>
                            <span class="nav-link-text">后台中心</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "admin"){echo "show";}else{echo'';}?>" id="navbar-hysy">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=home" class="nav-link <?php if($_SESSION['mod2'] == "home"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> S </span>
                                        <span class="sidenav-normal"> 后台首页 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="javascript:;" onclick="window.location='./index.php?mod=home'" class="nav-link">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户中心 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-xtszs" class="nav-link <?php if($_SESSION['mod1'] == "xtsz"){echo "active";}else{echo'';}?>" href="#navbar-xtsz" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "xtsz"){echo "true";}else{echo"false";}?>" aria-controls="navbar-xtsz">
                            <i class="fa fa-cog text-danger"></i>
                            <span class="nav-link-text">系统设置</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "xtsz"){echo "show";}else{echo'';}?>" id="navbar-xtsz">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=set_xtsz" class="nav-link <?php if($_SESSION['mod2'] == "fznh"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> W </span>
                                        <span class="sidenav-normal"> 网站信息配置 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <?php
                    if($dg['type'] == 1){
                        ?>
<!--                        <li class="nav-item">-->
<!--                            <a id="navbar-zzszs" class="nav-link --><?php //if($_SESSION['mod1'] == "zz"){echo "active";}else{echo'';}?><!--" href="#navbar-zzsz" data-toggle="collapse" role="button" aria-expanded="--><?php //if($_SESSION['mod1'] == "zz"){echo "true";}else{echo"false";}?><!--" aria-controls="navbar-zzsz">-->
<!--                                <i class="fa fa-cog text-orange"></i>-->
<!--                                <span class="nav-link-text">主站设置</span>-->
<!--                            </a>-->
<!--                            <div class="collapse --><?php //if($_SESSION['mod1'] == "zz"){echo "show";}else{echo'';}?><!--" id="navbar-zzsz">-->
<!--                                <ul class="nav nav-sm flex-column">-->
<!--                                    <li class="nav-item">-->
<!--                                        <a href="./admin.php?mod=set_fznh" class="nav-link --><?php //if($_SESSION['mod2'] == "fznh"){echo "active";}else{echo'';}?><!--">-->
<!--                                            <span class="sidenav-mini-icon"> F </span>-->
<!--                                            <span class="sidenav-normal"> 主站拿货价格 </span>-->
<!--                                        </a>-->
<!--                                    </li>-->
<!--                                </ul>-->
<!--                            </div>-->
<!--                        </li>-->
                        <?php
                    }
                    ?>
                    <li class="nav-item">
                        <a id="navbar-jgszs" class="nav-link <?php if($_SESSION['mod1'] == "jg"){echo "active";}else{echo'';}?>" href="#navbar-jgsz" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "jg"){echo "true";}else{echo"false";}?>" aria-controls="navbar-jgsz">
                            <i class="ni ni-cart text-success"></i>
                            <span class="nav-link-text">价格设置</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "jg"){echo "show";}else{echo'';}?>" id="navbar-jgsz">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=set_dljg" class="nav-link <?php if($_SESSION['mod2'] == "dljg"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> D </span>
                                        <span class="sidenav-normal"> 代理开通价格 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=set_fzjg" class="nav-link <?php if($_SESSION['mod2'] == "fzjg"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> F </span>
                                        <span class="sidenav-normal"> 主站开通价格 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=set_yhdgjg" class="nav-link <?php if($_SESSION['mod2'] == "yhdgjg"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户代挂价格 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=set_dltk" class="nav-link <?php if($_SESSION['mod2'] == "dltk"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> D </span>
                                        <span class="sidenav-normal"> 代理提卡价格 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-news" class="nav-link <?php if($_SESSION['mod1'] == "gg"){echo "active";}else{echo'';}?>" href="#navbar-new" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "gg"){echo "true";}else{echo"false";}?>" aria-controls="navbar-new">
                            <i class="fa fa-bullhorn text-primary"></i>
                            <span class="nav-link-text">公告管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "gg"){echo "show";}else{echo'';}?>" id="navbar-new">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_new" class="nav-link <?php if($_SESSION['mod2'] == "new"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户公告 </span>
                                    </a>
                                </li>
                                <?php
                                if($dg['id'] == 1000){
                                    ?>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=list_new_a" class="nav-link <?php if($_SESSION['mod2'] == "newa"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> H </span>
                                            <span class="sidenav-normal"> 后台公告 </span>
                                        </a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-yhgls" class="nav-link <?php if($_SESSION['mod1'] == "yh"){echo "active";}else{echo'';}?>" href="#navbar-yhgl" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "yh"){echo "true";}else{echo"false";}?>" aria-controls="navbar-yhgl">
                            <i class="fa fa-group text-info"></i>
                            <span class="nav-link-text">用户管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "yh"){echo "show";}else{echo'';}?>" id="navbar-yhgl">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_user" class="nav-link <?php if($_SESSION['mod2'] == "user"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户列表 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-qqgls" class="nav-link <?php if($_SESSION['mod1'] == "qq"){echo "active";}else{echo'';}?>" href="#navbar-qqgl" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "qq"){echo "true";}else{echo"false";}?>" aria-controls="navbar-qqgl">
                            <i class="fa fa-qq text-warning"></i>
                            <span class="nav-link-text">QQ管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "qq"){echo "show";}else{echo'';}?>" id="navbar-qqgl">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_qq" class="nav-link <?php if($_SESSION['mod2'] == "qq"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Q </span>
                                        <span class="sidenav-normal"> QQ列表 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-kmgls" class="nav-link <?php if($_SESSION['mod1'] == "km"){echo "active";}else{echo'';}?>" href="#navbar-kmgl" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "km"){echo "true";}else{echo"false";}?>" aria-controls="navbar-kmgl">
                            <i class="fa fa-credit-card text-pink"></i>
                            <span class="nav-link-text">卡密管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "km"){echo "show";}else{echo'';}?>" id="navbar-kmgl">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_km" class="nav-link <?php if($_SESSION['mod2'] == "kmjl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> K </span>
                                        <span class="sidenav-normal"> 卡密列表 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a id="navbar-sjs" class="nav-link <?php if($_SESSION['mod1'] == "sj"){echo "active";}else{echo'';}?>" href="#navbar-sj" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "sj"){echo "true";}else{echo"false";}?>" aria-controls="navbar-sj">
                            <i class="ni ni-align-left-2 text-default"></i>
                            <span class="nav-link-text">数据管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "sj"){echo "show";}else{echo'';}?>" id="navbar-sj">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_dd" class="nav-link <?php if($_SESSION['mod2'] == "ddjl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户充值订单 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_qqczjl" class="nav-link <?php if($_SESSION['mod2'] == "qqczjl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Q </span>
                                        <span class="sidenav-normal"> QQ操作记录 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_htye" class="nav-link <?php if($_SESSION['mod2'] == "htyejl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> H </span>
                                        <span class="sidenav-normal"> 后台余额记录 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_txjl" class="nav-link <?php if($_SESSION['mod2'] == "txjl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> H </span>
                                        <span class="sidenav-normal"> 后台提现记录 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./admin.php?mod=list_yhye" class="nav-link <?php if($_SESSION['mod2'] == "yhyejl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户余额记录 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="./admin.php?mod=help" class="nav-link <?php if($_SESSION['mod2'] == "help"){echo "active";}else{echo'';}?>">
                            <i class="ni ni-hat-3 text-warning"></i>
                            <span class="nav-link-text">对接文档</span>
                        </a>
                    </li>
                    <?php
                    if($dg['type'] == 1 && $dg['fuchi_bl'] > 0){
                        ?>
                        <li class="nav-item">
                            <a href="./admin.php?mod=zdfc" class="nav-link <?php if($_SESSION['mod2'] == "zdfc"){echo "active";}else{echo'';}?>">
                                <i class="fa fa-birthday-cake text-red"></i>
                                <span class="nav-link-text">[限时活动] 站点扶持</span>
                            </a>
                        </li>
                        <?php
                    }
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:;" onclick="Logout()">
                            <i class="ni ni-user-run text-red"></i>
                            <span class="nav-link-text">注销登录</span>
                        </a>
                    </li>
                </ul>
                <?php
                if($dg['id'] == 1000){
                    ?>
                    <hr class="my-3">
                    <h6 class="navbar-heading p-0 text-muted">
                        <span class="docs-normal">超级管理</span>
                        <span class="docs-mini">C</span>
                    </h6>
                    <ul class="navbar-nav mb-md-3">
                        <li class="nav-item">
                            <a id="navbar-cjs" class="nav-link <?php if($_SESSION['mod1'] == "cj"){echo "active";}else{echo'';}?>" href="#navbar-cj" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "cj"){echo "true";}else{echo"false";}?>" aria-controls="navbar-cj">
                                <i class="fa fa-cogs text-danger"></i>
                                <span class="nav-link-text">超级管理</span>
                            </a>
                            <div class="collapse <?php if($_SESSION['mod1'] == "cj"){echo "show";}else{echo'';}?>" id="navbar-cj">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_zf" class="nav-link <?php if($_SESSION['mod2'] == "zf"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Z </span>
                                            <span class="sidenav-normal"> 支付配置 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_jsy" class="nav-link <?php if($_SESSION['mod2'] == "jsy"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> J </span>
                                            <span class="sidenav-normal"> 极速云配置 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_mail" class="nav-link <?php if($_SESSION['mod2'] == "mail"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Y </span>
                                            <span class="sidenav-normal"> 发信邮箱配置 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_dlcb" class="nav-link <?php if($_SESSION['mod2'] == "dlcb"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> D </span>
                                            <span class="sidenav-normal"> 代理开通成本 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_zdcb" class="nav-link <?php if($_SESSION['mod2'] == "zdcb"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Z </span>
                                            <span class="sidenav-normal"> 站点开通成本 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_dgcb" class="nav-link <?php if($_SESSION['mod2'] == "dgcb"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> X </span>
                                            <span class="sidenav-normal"> 系统代挂成本 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_tx" class="nav-link <?php if($_SESSION['mod2'] == "tx"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Z </span>
                                            <span class="sidenav-normal"> 站点提现配置 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_zzfc" class="nav-link <?php if($_SESSION['mod2'] == "zzfc"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> F </span>
                                            <span class="sidenav-normal"> 扶持活动配置 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_fzhz" class="nav-link <?php if($_SESSION['mod2'] == "fzhz"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> F </span>
                                            <span class="sidenav-normal"> 主站后缀管理 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_zdtx" class="nav-link <?php if($_SESSION['mod2'] == "zdtx"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Z </span>
                                            <span class="sidenav-normal"> 站点提现管理 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_zdgl" class="nav-link <?php if($_SESSION['mod2'] == "zdgl"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Z </span>
                                            <span class="sidenav-normal"> 站点管理 </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./admin.php?mod=chaoji_zhaohui" class="nav-link <?php if($_SESSION['mod2'] == "zhaohui"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> S </span>
                                            <span class="sidenav-normal"> 手动找回账号 </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</nav>