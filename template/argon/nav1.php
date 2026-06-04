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
?>
<nav class="navbar navbar-top navbar-expand navbar-light bg-secondary border-bottom">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form action="./index.php?mod=set" method="post" class="navbar-search navbar-search-dark form-inline mr-sm-3" id="navbar-search-main" >
                <div class="form-group mb-0">
                    <div class="input-group input-group-alternative input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                        <input class="form-control" placeholder="请输入需要查询的QQ账号" type="text" name="qq">
                    </div>
                </div>
                <button type="button" class="close" data-action="search-close" data-target="#navbar-search-main" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </form>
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
                <li class="nav-item d-sm-none">
                    <a class="nav-link" href="#" data-action="search-show" data-target="#navbar-search-main">
                        <i class="ni ni-zoom-split-in"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="./index.php?mod=xd" role="button">
                        <i class="ni ni-cart"></i>
                    </a>
                </li>
                <?php
                if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                    ?>
                    <!--<li class="nav-item dropdown">
                        <a class="nav-link" onclick="ggtcc()" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ni ni-bell-55"></i>
                        </a>
                    </li>-->
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="./index.php?mod=qqlist" role="button">
                            <i class="fa fa-qq"></i>
                        </a>
                    </li>
                    <?php
                }
                ?>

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