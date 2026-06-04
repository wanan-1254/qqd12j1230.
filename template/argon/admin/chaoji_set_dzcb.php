<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
}elseif($dg['admin_id'] != $cxyh['id']){
    exit("<script language='javascript'>window.location.href='./index.php?mod=home';</script>");
}elseif($dg['type'] != 1){
    exit("<script language='javascript'>window.location.href='./admin.php?mod=home';</script>");
}elseif($dg['id'] != 1000){
    exit("<script language='javascript'>window.location.href='./admin.php?mod=home';</script>");
}

if($_SESSION['pjax'] == "#panel"){
    ?>
    <?php include("./template/argon/admin/nav.php");?>
    <div class="main-content">
        <?php include("./template/argon/admin/nav1.php");?>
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
                                <h6 class="h2 d-inline-block mb-0">超级管理</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">超级管理</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">代理/站点开通成本价格配置</li>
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
            <div class="row justify-content-center">
                <div class="col-lg-8 card-wrapper ct-example">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0">代理/站点成本价格配置</h3>
                                </div>
                                <div class="col text-right">
                                    <button onclick="chaoji_set_dlzdcb()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
<!--                                <div class="col-md-4">-->
<!--                                    <div class="form-group">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">青铜代理</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="qt_dl_jg" placeholder="请输入青铜代理开通成本" value="--><?php //echo $chaoji['qt_dl_jg']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-4">-->
<!--                                    <div class="form-group">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">白银代理</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="by_dl_jg" placeholder="请输入白银代理开通成本" value="--><?php //echo $chaoji['by_dl_jg']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">钻石代理</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="zs_dl_jg"  placeholder="请输入钻石代理开通成本" value="<?php echo $chaoji['zs_dl_jg']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">主 站</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="zz_cb" placeholder="请输入主站开通成本" value="<?php echo $chaoji['zz_cb']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
<!--                                <div class="col-md-3">-->
<!--                                    <div class="form-group" style="margin-bottom:0;">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">普及版分站</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="pj_cb" placeholder="请输入普及版分站开通成本" value="--><?php //echo $chaoji['pj_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-3">-->
<!--                                    <div class="form-group" style="margin-bottom:0;">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">专业版分站</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="zy_cb" placeholder="请输入专业版分站开通成本" value="--><?php //echo $chaoji['zy_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-3">-->
<!--                                    <div class="form-group" style="margin-bottom:0;">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">尊享版分站</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="zx_cb" placeholder="请输入尊享版分站开通成本" value="--><?php //echo $chaoji['zx_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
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
        document.title = '<?php echo $dg['name']?> - 代理/站点开通成本价格配置';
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
        <title><?php echo $dg['name']?> - 代理/站点开通成本价格配置</title>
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
        <?php include("./template/argon/admin/nav.php");?>
        <div class="main-content">
            <?php include("./template/argon/admin/nav1.php");?>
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
                                    <h6 class="h2 d-inline-block mb-0">超级管理</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">超级管理</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">代理/站点开通成本价格配置</li>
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
                <div class="row justify-content-center">
                    <div class="col-lg-8 card-wrapper ct-example">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="mb-0">代理/站点成本价格配置</h3>
                                    </div>
                                    <div class="col text-right">
                                        <button onclick="chaoji_set_dlzdcb()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
<!--                                    <div class="col-md-4">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">青铜代理</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="qt_dl_jg" placeholder="请输入青铜代理开通成本" value="--><?php //echo $chaoji['qt_dl_jg']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-4">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">白银代理</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="by_dl_jg" placeholder="请输入白银代理开通成本" value="--><?php //echo $chaoji['by_dl_jg']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">钻石代理</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="zs_dl_jg"  placeholder="请输入钻石代理开通成本" value="<?php echo $chaoji['zs_dl_jg']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">主 站</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="zz_cb" placeholder="请输入主站开通成本" value="<?php echo $chaoji['zz_cb']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
<!--                                    <div class="col-md-3">-->
<!--                                        <div class="form-group" style="margin-bottom:0;">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">普及版分站</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="pj_cb" placeholder="请输入普及版分站开通成本" value="--><?php //echo $chaoji['pj_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-3">-->
<!--                                        <div class="form-group" style="margin-bottom:0;">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">专业版分站</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="zy_cb" placeholder="请输入专业版分站开通成本" value="--><?php //echo $chaoji['zy_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-3">-->
<!--                                        <div class="form-group" style="margin-bottom:0;">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">尊享版分站</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="zx_cb" placeholder="请输入尊享版分站开通成本" value="--><?php //echo $chaoji['zx_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("./template/argon/admin/script.php");?>
    </body>
    </html>
    <?php
}
?>