<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
}
?>
<nav class="navbar navbar-top navbar-expand navbar-light bg-secondary border-bottom">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav align-items-center  ml-md-auto ">
                <li class="nav-item d-xl-none">
                    <!-- Sidenav toggler -->
                    <div class="pr-3 sidenav-toggler sidenav-toggler-light" data-action="sidenav-pin" data-target="#sidenav-main">
                        <div class="sidenav-toggler-inner">
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                            <i class="sidenav-toggler-line"></i>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="./admin.php?mod=list_qq" role="button">
                        <i class="fa fa-qq"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="./admin.php?mod=list_user" role="button">
                        <i class="fa fa-group"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="./admin.php?mod=list_km" role="button">
                        <i class="fa fa-credit-card"></i>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav align-items-center  ml-auto ml-md-0 ">
                <li class="nav-item dropdown">
                    <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="media align-items-center">
                  <span class="avatar avatar-sm rounded-circle">
                    <img alt="Image placeholder" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=640">
                  </span>
                            <div class="media-body  ml-2  d-none d-lg-block">
                                <span class="mb-0 text-sm  font-weight-bold"><?php echo $cxyh['user']?></span>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu  dropdown-menu-right ">
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">欢迎登录!</h6>
                        </div>
                        <a href="javascript:;" onclick="userset('<?php echo $cxyh['user']?>','<?php echo $cxyh['qq']?>')" class="dropdown-item">
                            <i class="ni ni-settings-gear-65"></i>
                            <span>用户设置</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:;" onclick="Logout()" class="dropdown-item">
                            <i class="ni ni-user-run"></i>
                            <span>注销登录</span>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>