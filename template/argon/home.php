<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>
");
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
                                <h6 class="h2 d-inline-block mb-0">用户中心</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">控制面板</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">用户中心</li>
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
        <?php
        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
            ?>
            <div class="container-fluid mt--6">
                <div class="row justify-content-center">
                    <div class="col-lg-12 card-wrapper ct-example">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <a href="javascript:;" class="avatar avatar-xl rounded-circle">
                                            <img alt="Image placeholder" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=100" class="qqtx">
                                        </a>
                                    </div>
                                    <div class="col ml--2">
                                        <h4 class="mb-0">
                                            <span class="text-sm text-muted mb-0">[uid：<?php echo $cxyh['id']?>]</span> <a href="javascript:;"><?php echo $cxyh['user']?></a>
                                        </h4>
                                        <p class="text-sm text-muted mb-0">
                                            <?php
                                            if($cxyh['t'] == 1){
                                                echo '网站管理员';
                                            }else{
                                                if($cxyh['daili'] == 2){
                                                    echo '青铜代理';
                                                }elseif($cxyh['daili'] == 3){
                                                    echo '白银代理';
                                                }elseif($cxyh['daili'] == 4){
                                                    echo '钻石代理';
                                                }else{
                                                    echo '注册用户';
                                                }
                                            }
                                            ?>
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <a href="./index.php?mod=cz" class="btn btn-sm btn-primary">余额充值</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="mb-0">我的代练</h3>
                                    </div>
                                    <div class="col text-right">
                                        <a href="./index.php?mod=xd" class="btn btn-sm btn-warning">下单</a>
                                        <a href="javascript:;" onclick="zhqq(2)" class="btn btn-sm btn-danger">找回</a>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-0" style="padding: 0.01rem 0.9rem;">
                                <div class="input-group input-group-lg input-group-flush">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" onclick="sjqqlist(1)">
                                            <span class="fas fa-search"></span>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" placeholder="请输入需要查询代练账号" id="qq">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">头像</th>
                                        <th scope="col">账号</th>
                                        <th scope="col">状态</th>
                                        <th scope="col">操作</th>
                                    </tr>
                                    </thead>
                                    <?php
                                    $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
                                    $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} order by id desc");
                                    $qqsl= $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
                                    ?>
                                    <tbody class="list" id="dllist">
                                    <?php
                                    while($res = $DB->fetch($rs)){
                                        ?>
                                        <tr>
                                            <td scope="row">
                                                <img alt="" style="width: 48px;height: 48px" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $res['qq']?>&s=640" class="qqtx">
                                            </td>
                                            <td><?php echo $res['nick']?></td>
                                            <td><span class="text-<?php echo qqztcss($res['zt'])?>">●</span>
                                                <small><?php echo qqzt($res['zt'])?></small></td>
                                            <td>
                                                <a class="btn btn-sm btn-outline-info" href="./index.php?mod=set&qq=<?php echo $res['qq']?>">
                                                    <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>
                                                </a>
                                                <button class="btn btn-sm btn-outline-warning" type="button" onclick="gxmm(<?php echo $res['id']?>)">
                                                    <span class="btn-inner--icon"><i class="fa fa-undo"></i></span>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" type="button" onclick="qqdel(<?php echo $res['id']?>)">
                                                    <span class="btn-inner--icon"><i class="fa fa-trash"></i></span>
                                                </button>

                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                                <div class="card-body text-center" id="tslist" style="display:none">
                                    <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                    <span class=" text-muted">没有查询到相应记录</span>
                                </div>
                            </div>

                            <div class="card-footer py-4" id="fylist">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item" id="page_s">
                                            <a class="page-link" href="javascript:;"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="javascript:;" id="page">0</a></li>
                                        <li class="page-item" id="page_x">
                                            <a class="page-link" href="javascript:;"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="h3 mb-0">网站公告</h5>
                            </div>
                            <div class="card-body" style="padding: 0rem;height: 247px;overflow: hidden;overflow-y: scroll;border-radius: .375rem;">
                                <div class="list-group list-group-flush">
                                    <?php
                                    $sql = "uid='{$dg['id']}' and zt='1'";
                                    $rs = $DB->query("SELECT * FROM 95_new WHERE {$sql} order by px desc");
                                    $ggsl= $DB->count("SELECT count(*) from 95_new WHERE {$sql}");
                                    if ($ggsl <= 0){
                                        ?>
                                        <div class="text-center">
                                            <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                            <span class="text-muted">管理员还未发布公告</span><br>
                                        </div>
                                        <?php
                                    }else{
                                    while($res = $DB->fetch($rs)){
                                    if($res['text'] == "" || $res['text'] == null){
                                        $wztb = 'ni ni-tag';
                                        $onclick = '';
                                    }elseif($res['text'] != "" || $res['text'] != null){
                                        $wztb = 'fa fa-commenting';
                                        $onclick = "ckwz('{$res['id']}')";
                                    }

                                    ?>
                                    <a href="javascript:;" onclick="<?php echo $onclick;?>" class="list-group-item list-group-item-action" style="padding: 0.8rem 0.8rem;">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <i class="<?php echo $wztb;?> text-<?php echo $res['ys'];?>" style="height: 0.9rem;width: 0.6rem;margin-top: 10px;"></i>
                                            </div>
                                            <div class="col ml--2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <?php
                                                    if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                                        echo '<div style="overflow: hidden;text-overflow:ellipsis;white-space: nowrap;width: 200px;">';
                                                    }else{
                                                        echo '<div>';
                                                    }
                                                    ?>
                                                    <span class="mb-0 text-sm"><?php echo $res['t'];?></span>
                                                </div>
                                                <div class="text-right text-muted">
                                                        <span class="badge badge-pill badge-primary">
                                                                <?php
                                                                if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                                                    echo format_date(strtotime($res['t2']));
                                                                }else{
                                                                    echo $res['t2'];
                                                                }
                                                                ?>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                                </a>
                                <?php
                                }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }else{
            ?>
            <div class="container-fluid mt--6">
                <div class="row card-wrapper">
                    <div class="col-lg-4">
                        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" style="margin-bottom: 30px;">
                            <div class="carousel-inner" style="border-radius: .375rem;">
                                <div class="carousel-item active">
                                    <img class="d-block w-100" src="./assets/argon/img/theme/2.png" alt="First slide" style="height: 81px">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5></h5>
                                        <p>招募站长</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img class="d-block w-100" src="./assets/argon/img/theme/2.png" alt="First slide" style="height: 81px">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5></h5>
                                        <p>招募站长</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img class="d-block w-100" src="./assets/argon/img/theme/2.png" alt="First slide" style="height: 81px">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5></h5>
                                        <p>招募站长</p>
                                    </div>
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>

                        <div class="card card-profile">
                            <div style="overflow:hidden;width: 100%;overflow: hidden;margin: 0 auto;height: 328px;border-radius: .375rem .375rem 3rem 3rem;">
                                <img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=640" alt="Image placeholder" class="card-img-top" style="position: relative;webkit-filter: blur(5px);filter: blur(5px);width: 100%;transition: all 2s;position: relative;cursor: crosshair;transform: scale(1.5);-webkit-user-drag: none;">
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-lg-3 order-lg-2">
                                    <div class="card-profile-image">
                                        <a href="#">
                                            <img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=640" class="rounded-circle">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-header text-center border-0 pt-8 pt-md-4 pb-0 pb-md-4">
                                <div class="d-flex justify-content-between">
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <div class="row">
                                    <div class="col">
                                        <div class="card-profile-stats d-flex justify-content-center">
                                            <div>
                                                <span class="heading"><?php echo $wdqqsl?></span>
                                                <span class="description">QQ数量</span>
                                            </div>
                                            <div>
                                                <span class="heading"><?php echo $wdddsl?></span>
                                                <span class="description">订单数量</span>
                                            </div>
                                            <div>
                                                <span class="heading text-warning"><?php echo $cxyh['price']?></span>
                                                <span class="description">账户余额</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <h5 class="h3">
                                        <span class="font-weight-light">[uid：<?php echo $cxyh['id']?>]</span> <?php echo $cxyh['user']?>
                                    </h5>
                                    <div class="h5 font-weight-300">
                                        <?php
                                        if($cxyh['t'] == 1){
                                            echo '网站管理员';
                                        }else{
                                            if($cxyh['daili'] == 2){
                                                echo '青铜代理';
                                            }elseif($cxyh['daili'] == 3){
                                                echo '白银代理';
                                            }elseif($cxyh['daili'] == 4){
                                                echo '钻石代理';
                                            }else{
                                                echo '注册用户';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8">
                        <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card card-stats">
                                    <!-- Card body -->
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">注册用户</h5>
                                                <span class="h2 font-weight-bold mb-0"><?php echo $zhuceyh?></span>
                                            </div>
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                                                    <i class="ni ni-single-02"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card card-stats">
                                    <!-- Card body -->
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">代理数量</h5>
                                                <span class="h2 font-weight-bold mb-0"><?php echo $dailisl?></span>
                                            </div>
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-gradient-info text-white rounded-circle shadow">
                                                    <i class="ni ni-hat-3"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card card-stats">
                                    <!-- Card body -->
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">代练QQ</h5>
                                                <span class="h2 font-weight-bold mb-0"><?php echo $dgqqsl?></span>
                                            </div>
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-gradient-green text-white rounded-circle shadow">
                                                    <i class="ni ni-spaceship"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-deck" style="height: 600px;">
                            <div class="card">
                                <!-- Card header -->
                                <div class="card-header">
                                    <!-- Title -->
                                    <h5 class="h3 mb-0">最新公告</h5>
                                </div>
                                <!-- Card body -->
                                <div class="card-body" style="height: 300px;overflow: hidden;overflow-y: scroll;">
                                    <?php
                                    $sql = "uid='{$dg['id']}' and (lx='1' && zt='1')";
                                    $rs = $DB->query("SELECT * FROM 95_new WHERE {$sql} order by px desc");
                                    $ggsl= $DB->count("SELECT count(*) from 95_new WHERE {$sql}");
                                    if ($ggsl <= 0){
                                        ?>
                                        <div class="text-center">
                                            <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                            <span class=" text-muted">管理员还没有发布公告</span>
                                        </div>
                                        <?php
                                    }else{
                                        while($res = $DB->fetch($rs)){
                                            ?>
                                            <div class="media media-comment" style="margin-top: 1.3rem;">
                                                <img src="//q1.qlogo.cn/g?b=qq&amp;nk=<?php echo $dg['qq']?>&amp;s=640" class="avatar avatar-lg media-comment-avatar rounded-circle"/>
                                                <div class="media-body">
                                                    <div class="media-comment-text">
                                                        <h6 class="h5 mt-0">
                                                            <font style="vertical-align: inherit">
                                                                <font style="vertical-align: inherit"><?php echo $res['t']?></font>
                                                            </font>
                                                        </h6>
                                                        <p class="text-sm lh-160">
                                                            <font style="vertical-align: inherit">
                                                                <font style="vertical-align: inherit">
                                                                    <?php echo $res['text']?>
                                                                </font>
                                                            </font>
                                                        </p>
                                                        <div class="icon-actions">
                                                            <a href="#" class="like active">
                                                                <i class="fa fa-clock-o"></i>
                                                                <span class="text-muted" style="font-weight: 500;">
                                                                    <font style="vertical-align: inherit">
                                                                        <font style="vertical-align: inherit">
                                                                            <?php echo format_date(strtotime($res['t2']))?>
                                                                        </font>
                                                                    </font>
                                                                </span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h5 class="h3 mb-0">我的代练</h5>
                                </div>
                                <div class="card-body" style="height: 300px;overflow: hidden;overflow-y: scroll;">
                                    <ul class="list-group list-group-flush list my--3">
                                        <?php
                                        $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
                                        $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} order by id desc");
                                        $qqsl= $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
                                        if ($qqsl <= 0){
                                            ?>
                                            <div class="text-center">
                                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                                <span class="text-muted">您还没有下单代练</span><br>
                                                <p style="margin-top: 6px;">
                                                    <a class="btn  btn-sm btn btn-outline-primary" href="./index.php?mod=xd">下单代练</a>
                                                </p>
                                            </div>
                                            <?php
                                        }else{
                                            while($res = $DB->fetch($rs)){
                                                ?>
                                                <li class="list-group-item px-0">
                                                    <div class="row align-items-center">
                                                        <div class="col-auto">
                                                            <a href="#" class="avatar rounded-circle">
                                                                <img alt="" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $res['qq']?>&s=640" class="qqtx">
                                                            </a>
                                                        </div>
                                                        <div class="col ml--2" style="margin-top: -7px;">
                                                            <h4 class="mb-0">
                                                                <a href="javascript:;"><?php echo $res['nick']?></a>
                                                            </h4>
                                                            <span class="text-<?php echo qqztcss($res['zt'])?>">●</span>
                                                            <small><?php echo qqzt($res['zt'])?></small>
                                                        </div>
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-outline-info" href="./index.php?mod=set&qq=<?php echo $res['qq']?>">
                                                                <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>
                                                            </a>
                                                            <button class="btn btn-sm btn-outline-warning" type="button" onclick="gxmm(<?php echo $res['id']?>)">
                                                                <span class="btn-inner--icon"><i class="fa fa-undo"></i></span>
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-danger" type="button" onclick="qqdel(<?php echo $res['id']?>)">
                                                                <span class="btn-inner--icon"><i class="fa fa-trash"></i></span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </li>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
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
        <title><?php echo $dg['name']?> - 用户中心</title>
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
                                    <h6 class="h2 d-inline-block mb-0">用户中心</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">控制面板</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">用户中心</li>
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
            <?php
            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                ?>
                <div class="container-fluid mt--6">
                    <div class="row justify-content-center">
                        <div class="col-lg-12 card-wrapper ct-example">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <a href="javascript:;" class="avatar avatar-xl rounded-circle">
                                                <img alt="Image placeholder" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=100" class="qqtx">
                                            </a>
                                        </div>
                                        <div class="col ml--2">
                                            <h4 class="mb-0">
                                                <span class="text-sm text-muted mb-0">[uid：<?php echo $cxyh['id']?>]</span> <a href="javascript:;"><?php echo $cxyh['user']?></a>
                                            </h4>
                                            <p class="text-sm text-muted mb-0">
                                                <?php
                                                if($cxyh['t'] == 1){
                                                    echo '网站管理员';
                                                }else{
                                                    if($cxyh['daili'] == 2){
                                                        echo '青铜代理';
                                                    }elseif($cxyh['daili'] == 3){
                                                        echo '白银代理';
                                                    }elseif($cxyh['daili'] == 4){
                                                        echo '钻石代理';
                                                    }else{
                                                        echo '注册用户';
                                                    }
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        <div class="col-auto">
                                            <a href="./index.php?mod=cz" class="btn btn-sm btn-primary">充值</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="mb-0">我的代练</h3>
                                        </div>
                                        <div class="col text-right">
                                            <a href="./index.php?mod=xd" class="btn btn-sm btn-warning">下单</a>
                                            <a href="javascript:;" onclick="zhqq(2)" class="btn btn-sm btn-danger">找回</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0" style="padding: 0.01rem 0.9rem;">
                                    <div class="input-group input-group-lg input-group-flush">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text" onclick="sjqqlist(1)">
                                                <span class="fas fa-search"></span>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" placeholder="请输入需要查询代练账号" id="qq">
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table align-items-center table-flush">
                                        <thead class="thead-light">
                                        <tr>
                                            <th scope="col">头像</th>
                                            <th scope="col">账号</th>
                                            <th scope="col">状态</th>
                                            <th scope="col">操作</th>
                                        </tr>
                                        </thead>
                                        <?php
                                        $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
                                        $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} order by id desc");
                                        $qqsl= $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
                                        ?>
                                        <tbody class="list" id="dllist">
                                        <?php
                                        while($res = $DB->fetch($rs)){
                                            ?>
                                            <tr>
                                                <td scope="row">
                                                    <img alt="" style="width: 48px;height: 48px" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $res['qq']?>&s=640" class="qqtx">
                                                </td>
                                                <td><?php echo $res['nick']?></td>
                                                <td><span class="text-<?php echo qqztcss($res['zt'])?>">●</span>
                                                    <small><?php echo qqzt($res['zt'])?></small></td>
                                                <td>
                                                    <a class="btn btn-sm btn-outline-info" href="./index.php?mod=set&qq=<?php echo $res['qq']?>">
                                                        <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-warning" type="button" onclick="gxmm(<?php echo $res['id']?>)">
                                                        <span class="btn-inner--icon"><i class="fa fa-undo"></i></span>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" type="button" onclick="qqdel(<?php echo $res['id']?>)">
                                                        <span class="btn-inner--icon"><i class="fa fa-trash"></i></span>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                    <div class="card-body text-center" id="tslist" style="display:none">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class=" text-muted">没有查询到相应记录</span>
                                    </div>
                                </div>

                                <div class="card-footer py-4" id="fylist">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination justify-content-center">
                                            <li class="page-item" id="page_s">
                                                <a class="page-link" href="javascript:;"><i class="fa fa-angle-left"></i><span class="sr-only">Previous</span></a>
                                            </li>
                                            <li class="page-item active"><a class="page-link" href="javascript:;" id="page">0</a></li>
                                            <li class="page-item" id="page_x">
                                                <a class="page-link" href="javascript:;"><i class="fa fa-angle-right"></i><span class="sr-only">Next</span></a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="h3 mb-0">网站公告</h5>
                                </div>
                                <div class="card-body" style="padding: 0rem;height: 247px;overflow: hidden;overflow-y: scroll;border-radius: .375rem;">
                                    <div class="list-group list-group-flush">
                                        <?php
                                        $sql = "uid='{$dg['id']}' and zt='1'";
                                        $rs = $DB->query("SELECT * FROM 95_new WHERE {$sql} order by px desc");
                                        $ggsl= $DB->count("SELECT count(*) from 95_new WHERE {$sql}");
                                        if ($ggsl <= 0){
                                            ?>
                                            <div class="text-center">
                                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                                <span class="text-muted">管理员还未发布公告</span><br>
                                            </div>
                                            <?php
                                        }else{
                                        while($res = $DB->fetch($rs)){
                                        if($res['text'] == "" || $res['text'] == null){
                                            $wztb = 'ni ni-tag';
                                            $onclick = '';
                                        }elseif($res['text'] != "" || $res['text'] != null){
                                            $wztb = 'fa fa-commenting';
                                            $onclick = "ckwz('{$res['id']}')";
                                        }

                                        ?>
                                        <a href="javascript:;" onclick="<?php echo $onclick;?>" class="list-group-item list-group-item-action" style="padding: 0.8rem 0.8rem;">
                                            <div class="row align-items-center">
                                                <div class="col-auto">
                                                    <i class="<?php echo $wztb;?> text-<?php echo $res['ys'];?>" style="height: 0.9rem;width: 0.6rem;margin-top: 10px;"></i>
                                                </div>
                                                <div class="col ml--2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <?php
                                                        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                                            echo '<div style="overflow: hidden;text-overflow:ellipsis;white-space: nowrap;width: 200px;">';
                                                        }else{
                                                            echo '<div>';
                                                        }
                                                        ?>
                                                        <span class="mb-0 text-sm"><?php echo $res['t'];?></span>
                                                    </div>
                                                    <div class="text-right text-muted">
                                                        <span class="badge badge-pill badge-primary">
                                                                <?php
                                                                if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                                                                    echo format_date(strtotime($res['t2']));
                                                                }else{
                                                                    echo $res['t2'];
                                                                }
                                                                ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                    </a>
                                    <?php
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }else{
                ?>
                <div class="container-fluid mt--6">
                    <div class="row card-wrapper">
                        <div class="col-lg-4">
                            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" style="margin-bottom: 30px;">
                                <div class="carousel-inner" style="border-radius: .375rem;">
                                    <div class="carousel-item active">
                                        <img class="d-block w-100" src="./assets/argon/img/theme/2.png" alt="First slide" style="height: 81px">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5></h5>
                                            <p>招募站长</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block w-100" src="./assets/argon/img/theme/2.png" alt="First slide" style="height: 81px">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5></h5>
                                            <p>招募站长</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block w-100" src="./assets/argon/img/theme/2.png" alt="First slide" style="height: 81px">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5></h5>
                                            <p>招募站长</p>
                                        </div>
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>

                            <div class="card card-profile">
                                <div style="overflow:hidden;width: 100%;overflow: hidden;margin: 0 auto;height: 328px;border-radius: .375rem .375rem 3rem 3rem;">
                                    <img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=640" alt="Image placeholder" class="card-img-top" style="position: relative;webkit-filter: blur(5px);filter: blur(5px);width: 100%;transition: all 2s;position: relative;cursor: crosshair;transform: scale(1.5);-webkit-user-drag: none;">
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-lg-3 order-lg-2">
                                        <div class="card-profile-image">
                                            <a href="#">
                                                <img src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $cxyh['qq']?>&s=640" class="rounded-circle">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-header text-center border-0 pt-8 pt-md-4 pb-0 pb-md-4">
                                    <div class="d-flex justify-content-between">
                                    </div>
                                </div>
                                <div class="card-body pt-0">
                                    <div class="row">
                                        <div class="col">
                                            <div class="card-profile-stats d-flex justify-content-center">
                                                <div>
                                                    <span class="heading"><?php echo $wdqqsl?></span>
                                                    <span class="description">QQ数量</span>
                                                </div>
                                                <div>
                                                    <span class="heading"><?php echo $wdddsl?></span>
                                                    <span class="description">订单数量</span>
                                                </div>
                                                <div>
                                                    <span class="heading text-warning"><?php echo $cxyh['price']?></span>
                                                    <span class="description">账户余额</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <h5 class="h3">
                                            <span class="font-weight-light">[uid：<?php echo $cxyh['id']?>]</span> <?php echo $cxyh['user']?>
                                        </h5>
                                        <div class="h5 font-weight-300">
                                            <?php
                                            if($cxyh['t'] == 1){
                                                echo '网站管理员';
                                            }else{
                                                if($cxyh['daili'] == 2){
                                                    echo '青铜代理';
                                                }elseif($cxyh['daili'] == 3){
                                                    echo '白银代理';
                                                }elseif($cxyh['daili'] == 4){
                                                    echo '钻石代理';
                                                }else{
                                                    echo '注册用户';
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-8">
                            <div class="row">
                                <div class="col-xl-4 col-md-6">
                                    <div class="card card-stats">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="card-title text-uppercase text-muted mb-0">注册用户</h5>
                                                    <span class="h2 font-weight-bold mb-0"><?php echo $zhuceyh?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                                                        <i class="ni ni-single-02"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6">
                                    <div class="card card-stats">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="card-title text-uppercase text-muted mb-0">代理数量</h5>
                                                    <span class="h2 font-weight-bold mb-0"><?php echo $dailisl?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="icon icon-shape bg-gradient-info text-white rounded-circle shadow">
                                                        <i class="ni ni-hat-3"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-md-6">
                                    <div class="card card-stats">
                                        <!-- Card body -->
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="card-title text-uppercase text-muted mb-0">代练QQ</h5>
                                                    <span class="h2 font-weight-bold mb-0"><?php echo $dgqqsl?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="icon icon-shape bg-gradient-green text-white rounded-circle shadow">
                                                        <i class="ni ni-spaceship"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-deck" style="height: 600px;">
                                <div class="card">
                                    <!-- Card header -->
                                    <div class="card-header">
                                        <!-- Title -->
                                        <h5 class="h3 mb-0">最新公告</h5>
                                    </div>
                                    <!-- Card body -->
                                    <div class="card-body" style="height: 300px;overflow: hidden;overflow-y: scroll;">
                                        <?php
                                        $sql = "uid='{$dg['id']}' and (lx='1' && zt='1')";
                                        $rs = $DB->query("SELECT * FROM 95_new WHERE {$sql} order by px desc");
                                        $ggsl= $DB->count("SELECT count(*) from 95_new WHERE {$sql}");
                                        if ($ggsl <= 0){
                                            ?>
                                            <div class="text-center">
                                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                                <span class=" text-muted">管理员还没有发布公告</span>
                                            </div>
                                            <?php
                                        }else{
                                            while($res = $DB->fetch($rs)){
                                                ?>
                                                <div class="media media-comment" style="margin-top: 1.3rem;">
                                                    <img src="//q1.qlogo.cn/g?b=qq&amp;nk=<?php echo $dg['qq']?>&amp;s=640" class="avatar avatar-lg media-comment-avatar rounded-circle"/>
                                                    <div class="media-body">
                                                        <div class="media-comment-text">
                                                            <h6 class="h5 mt-0">
                                                                <font style="vertical-align: inherit">
                                                                    <font style="vertical-align: inherit"><?php echo $res['t']?></font>
                                                                </font>
                                                            </h6>
                                                            <p class="text-sm lh-160">
                                                                <font style="vertical-align: inherit">
                                                                    <font style="vertical-align: inherit">
                                                                        <?php echo $res['text']?>
                                                                    </font>
                                                                </font>
                                                            </p>
                                                            <div class="icon-actions">
                                                                <a href="#" class="like active">
                                                                    <i class="fa fa-clock-o"></i>
                                                                    <span class="text-muted" style="font-weight: 500;">
                                                                    <font style="vertical-align: inherit">
                                                                        <font style="vertical-align: inherit">
                                                                            <?php echo format_date(strtotime($res['t2']))?>
                                                                        </font>
                                                                    </font>
                                                                </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="h3 mb-0">我的代练</h5>
                                    </div>
                                    <div class="card-body" style="height: 300px;overflow: hidden;overflow-y: scroll;">
                                        <ul class="list-group list-group-flush list my--3">
                                            <?php
                                            $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
                                            $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} order by id desc");
                                            $qqsl= $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
                                            if ($qqsl <= 0){
                                                ?>
                                                <div class="text-center">
                                                    <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                                    <span class="text-muted">您还没有下单代练</span><br>
                                                    <p style="margin-top: 6px;">
                                                        <a class="btn  btn-sm btn btn-outline-primary" href="./index.php?mod=xd">下单代练</a>
                                                    </p>
                                                </div>
                                                <?php
                                            }else{
                                                while($res = $DB->fetch($rs)){
                                                    ?>
                                                    <li class="list-group-item px-0">
                                                        <div class="row align-items-center">
                                                            <div class="col-auto">
                                                                <a href="#" class="avatar rounded-circle">
                                                                    <img alt="" src="//q1.qlogo.cn/g?b=qq&nk=<?php echo $res['qq']?>&s=640" class="qqtx">
                                                                </a>
                                                            </div>
                                                            <div class="col ml--2" style="margin-top: -7px;">
                                                                <h4 class="mb-0">
                                                                    <a href="javascript:;"><?php echo $res['nick']?></a>
                                                                </h4>
                                                                <span class="text-<?php echo qqztcss($res['zt'])?>">●</span>
                                                                <small><?php echo qqzt($res['zt'])?></small>
                                                            </div>
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-outline-info" href="./index.php?mod=set&qq=<?php echo $res['qq']?>">
                                                                    <span class="btn-inner--icon"><i class="ni ni-settings-gear-65"></i></span>
                                                                </a>
                                                                <button class="btn btn-sm btn-outline-warning" type="button" onclick="gxmm(<?php echo $res['id']?>)">
                                                                    <span class="btn-inner--icon"><i class="fa fa-undo"></i></span>
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-danger" type="button" onclick="qqdel(<?php echo $res['id']?>)">
                                                                    <span class="btn-inner--icon"><i class="fa fa-trash"></i></span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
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
    
    </body>
    </html>
    <?php
}
?>