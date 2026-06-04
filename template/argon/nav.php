<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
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
                        <a id="navbar-hysys" class="nav-link <?php if($_SESSION['mod1'] == "home"){echo "active";}else{echo'';}?>" href="#navbar-hysy" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "home"){echo "true";}else{echo"false";}?>" aria-controls="navbar-hysy">
                            <i class="ni ni-shop text-primary"></i>
                            <span class="nav-link-text">欢迎使用</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "home"){echo "show";}else{echo'';}?>" id="navbar-hysy">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./index.php?mod=home" class="nav-link <?php if($_SESSION['mod2'] == "home"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 用户中心 </span>
                                    </a>
                                </li>
                                <?php
                                if($dg['admin_id'] == $cxyh['id']){
                                    ?>
                                    <li class="nav-item">
                                        <a href="javascript:;" onclick="window.location='./admin.php?mod=home'" class="nav-link <?php if($_SESSION['mod2'] == "admin"){echo "active";}else{echo'';}?>">
                                            <span class="sidenav-mini-icon"> Z </span>
                                            <span class="sidenav-normal"> 站长后台 </span>
                                        </a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-dggns" class="nav-link <?php if($_SESSION['mod1'] == "dg"){echo "active";}else{echo'';}?>" href="#navbar-dggn" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "dg"){echo "true";}else{echo"false";}?>" aria-controls="navbar-dggn">
                            <i class="ni ni-spaceship text-orange"></i>
                            <span class="nav-link-text">开通管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "dg"){echo "show";}else{echo'';}?>" id="navbar-dggn">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./index.php?mod=xd" class="nav-link <?php if($_SESSION['mod2'] == "xd"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> X </span>
                                        <span class="sidenav-normal"> 下单代练 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./index.php?mod=qqlist" class="nav-link <?php if($_SESSION['mod2'] == "dg"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> D </span>
                                        <span class="sidenav-normal"> 代练管理 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./index.php?mod=hd" class="nav-link <?php if($_SESSION['mod2'] == "hd"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> H </span>
                                        <span class="sidenav-normal"> 兑换活动 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-czgns" class="nav-link <?php if($_SESSION['mod1'] == "cz"){echo "active";}else{echo'';}?>" href="#navbar-czgn" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "cz"){echo "true";}else{echo"false";}?>" aria-controls="navbar-czgn">
                            <i class="ni ni-cart text-info"></i>
                            <span class="nav-link-text">分销管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "cz"){echo "show";}else{echo'';}?>" id="navbar-czgn">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./index.php?mod=cz" class="nav-link <?php if($_SESSION['mod2'] == "ye"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 余额充值 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./index.php?mod=ktdl" class="nav-link <?php if($_SESSION['mod2'] == "kt"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> D </span>
                                        <span class="sidenav-normal"> 开通代理 </span>
                                    </a>
                                </li>
                                 <?php
                                if ($cxyh['t'] == 0) {
                                ?>
                                <li class="nav-item">
                                    <a href="/index.php?mod=ktfz" class="nav-link <?php if($_SESSION['mod2'] == "fz"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> F </span>
                                        <span class="sidenav-normal"> 开通主站 </span>
                                    </a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-dlzxs" class="nav-link <?php if($_SESSION['mod1'] == "dl"){echo "active";}else{echo'';}?>" href="#navbar-dlzx" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "dl"){echo "true";}else{echo"false";}?>" aria-controls="navbar-dlzx">
                            <i class="ni ni-diamond text-pink"></i>
                            <span class="nav-link-text">卡密管理</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "dl"){echo "show";}else{echo'';}?>" id="navbar-dlzx">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./index.php?mod=sckm" class="nav-link <?php if($_SESSION['mod2'] == "km"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> S </span>
                                        <span class="sidenav-normal"> 生成卡密 </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="./index.php?mod=kmlb" class="nav-link <?php if($_SESSION['mod2'] == "kmlb"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> K </span>
                                        <span class="sidenav-normal"> 卡密列表 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a id="navbar-czjls" class="nav-link <?php if($_SESSION['mod1'] == "jl"){echo "active";}else{echo'';}?>" href="#navbar-czjl" data-toggle="collapse" role="button" aria-expanded="<?php if($_SESSION['mod1'] == "jl"){echo "true";}else{echo"false";}?>" aria-controls="navbar-czjl">
                            <i class="ni ni-align-left-2 text-default"></i>
                            <span class="nav-link-text">操作记录</span>
                        </a>
                        <div class="collapse <?php if($_SESSION['mod1'] == "jl"){echo "show";}else{echo'';}?>" id="navbar-czjl">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="./index.php?mod=yejl" class="nav-link <?php if($_SESSION['mod2'] == "yejl"){echo "active";}else{echo'';}?>">
                                        <span class="sidenav-mini-icon"> Y </span>
                                        <span class="sidenav-normal"> 余额记录 </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:;" onclick="Logout()">
                            <i class="ni ni-user-run text-red"></i>
                            <span class="nav-link-text">注销登录</span>
                        </a>
                    </li>
                </ul>
                <!-- Divider -->
                <hr class="my-3">
                <!-- Heading -->
                <h6 class="navbar-heading p-0 text-muted">
                    <span class="docs-normal">联系售后</span>
                    <span class="docs-mini">L</span>
                </h6>
                <!-- Navigation -->
                <ul class="navbar-nav mb-md-3">
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:;" onclick="shouhou(1)">
                            <i class="ni ni-satisfied"></i>
                            <span class="nav-link-text">售后客服</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:;" onclick="shouhou(2)">
                            <i class="ni ni-favourite-28"></i>
                            <span class="nav-link-text">售后群聊</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>