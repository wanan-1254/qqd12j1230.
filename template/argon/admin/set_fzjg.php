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
                                <h6 class="h2 d-inline-block mb-0">价格设置</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">价格设置</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">主站开通价格</li>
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
                                    <h3 class="mb-0">主站开通价格</h3>
                                </div>
                                <div class="col text-right">
                                    <button onclick="htsetfzjg()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
<!--                                --><?php //if ($cxyh['id'] == 1000) { ?>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">主站</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="zz_cb" placeholder="请输入主站开通价格" value="<?php echo $dg['zz_cb']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
<!--                                --><?php //} ?>
<!--                                <div class="col-md-3">-->
<!--                                    <div class="form-group">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">普及版</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="pj_cb" placeholder="请输入普及版主站开通价格" value="--><?php //echo $dg['pj_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-3">-->
<!--                                    <div class="form-group">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">专业版</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="zy_cb"  placeholder="请输入专业版主站开通价格" value="--><?php //echo $dg['zy_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-6">-->
<!--                                    <div class="form-group">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">尊享版</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="zx_cb"  placeholder="请输入尊享版主站开通价格" value="--><?php //echo $dg['zx_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                            </div>
                            <?php //if ($cxyh['id'] == 1000) { ?>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">类型</th>
                                        <th scope="col">成本</th>
                                        <th scope="col">售价</th>
                                        <th scope="col">利润</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list">
                                    <tr>
                                        <td>
                                            <span class="text-danger" style="font-weight: 600;">主 站</span>
                                        </td>
                                        <td>
                                            <span class="text-hui text-sms"><?php echo $chaoji['zz_cb']?> 元</span>
                                        </td>
                                        <td class="text-hui text-sms">
                                            <span class="text-success"><?php echo $dg['zz_cb']?></span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            <span class="text-danger"><?php echo bcsub($dg['zz_cb'],$chaoji['zz_cb'],2);?></span> 元
                                        </td>
                                    </tr>
<!--                                    <tr>-->
<!--                                        <td>-->
<!--                                            <span class="text-success" style="font-weight: 600;">普及版</span>-->
<!--                                        </td>-->
<!--                                        <td>-->
<!--                                            <span class="text-hui text-sms">--><?php //echo $chaoji['pj_cb']?><!-- 元</span>-->
<!--                                        </td>-->
<!--                                        <td class="text-hui text-sms">-->
<!--                                            <span class="text-success">--><?php //echo $dg['pj_cb']?><!--</span> 元-->
<!--                                        </td>-->
<!--                                        <td class="text-hui text-sms">-->
<!--                                            <span class="text-danger">--><?php //echo bcsub($dg['pj_cb'],$chaoji['pj_cb'],2);?><!--</span> 元-->
<!--                                        </td>-->
<!--                                    </tr>-->
<!--                                    <tr>-->
<!--                                        <td>-->
<!--                                            <span class="text-info" style="font-weight: 600;">专业版</span>-->
<!--                                        </td>-->
<!--                                        <td>-->
<!--                                            <span class="text-hui text-sms">--><?php //echo $chaoji['zy_cb']?><!-- 元</span>-->
<!--                                        </td>-->
<!--                                        <td class="text-hui text-sms">-->
<!--                                            <span class="text-success">--><?php //echo $dg['zy_cb']?><!--</span> 元-->
<!--                                        </td>-->
<!--                                        <td class="text-hui text-sms">-->
<!--                                            <span class="text-danger">--><?php //echo bcsub($dg['zy_cb'],$chaoji['zy_cb'],2);?><!--</span> 元-->
<!--                                        </td>-->
<!--                                    </tr>-->
<!--                                    <tr>-->
<!--                                        <td>-->
<!--                                            <span class="text-warning" style="font-weight: 600;">尊享版</span>-->
<!--                                        </td>-->
<!--                                        <td>-->
<!--                                            <span class="text-hui text-sms">--><?php //echo $chaoji['zx_cb']?><!-- 元</span>-->
<!--                                        </td>-->
<!--                                        <td class="text-hui text-sms">-->
<!--                                            <span class="text-success">--><?php //echo $dg['zx_cb']?><!--</span> 元-->
<!--                                        </td>-->
<!--                                        <td class="text-hui text-sms">-->
<!--                                            <span class="text-danger">--><?php //echo bcsub($dg['zx_cb'],$chaoji['zx_cb'],2);?><!--</span> 元-->
<!--                                        </td>-->
<!--                                    </tr>-->
                                    </tbody>
                                </table>
                            </div>
                            <?php //} ?>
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
        document.title = '<?php echo $dg['name']?> - 主站开通价格';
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
        <title><?php echo $dg['name']?> - 主站开通价格</title>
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
                                    <h6 class="h2 d-inline-block mb-0">价格设置</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">价格设置</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">主站开通价格</li>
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
                                        <h3 class="mb-0">主站开通价格</h3>
                                    </div>
                                    <div class="col text-right">
                                        <button onclick="htsetfzjg()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="row">
<!--                                        --><?php //if ($cxyh['id'] == 1000) { ?>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">主站</font></font></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="zz_cb" placeholder="请输入主站开通价格" value="<?php echo $dg['zz_cb']?>">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
<!--                                        --><?php //} ?>
<!--                                    <div class="col-md-3">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">普及版</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="pj_cb" placeholder="请输入普及版主站开通价格" value="--><?php //echo $dg['pj_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-3">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">专业版</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="zy_cb"  placeholder="请输入专业版主站开通价格" value="--><?php //echo $dg['zy_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-6">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">尊享版</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="zx_cb"  placeholder="请输入尊享版主站开通价格" value="--><?php //echo $dg['zx_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
                                </div>
                                <?php //if ($cxyh['id'] == 1000) { ?>
                                <div class="table-responsive">
                                    <table class="table align-items-center table-flush">
                                        <thead class="thead-light">
                                        <tr>
                                            <th scope="col">类型</th>
                                            <th scope="col">成本</th>
                                            <th scope="col">售价</th>
                                            <th scope="col">利润</th>
                                        </tr>
                                        </thead>
                                        <tbody class="list">
                                            <tr>
                                                <td>
                                                    <span class="text-danger" style="font-weight: 600;">主 站</span>
                                                </td>
                                                <td>
                                                    <span class="text-hui text-sms"><?php echo $chaoji['zz_cb']?> 元</span>
                                                </td>
                                                <td class="text-hui text-sms">
                                                    <span class="text-success"><?php echo $dg['zz_cb']?></span> 元
                                                </td>
                                                <td class="text-hui text-sms">
                                                    <span class="text-danger"><?php echo bcsub($dg['zz_cb'],$chaoji['zz_cb'],2);?></span> 元
                                                </td>
                                            </tr>
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                                <span class="text-success" style="font-weight: 600;">普及版</span>-->
<!--                                            </td>-->
<!--                                            <td>-->
<!--                                                <span class="text-hui text-sms">--><?php //echo $chaoji['pj_cb']?><!-- 元</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms">-->
<!--                                                <span class="text-success">--><?php //echo $dg['pj_cb']?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms">-->
<!--                                                <span class="text-danger">--><?php //echo bcsub($dg['pj_cb'],$chaoji['pj_cb'],2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                                <span class="text-info" style="font-weight: 600;">专业版</span>-->
<!--                                            </td>-->
<!--                                            <td>-->
<!--                                                <span class="text-hui text-sms">--><?php //echo $chaoji['zy_cb']?><!-- 元</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms">-->
<!--                                                <span class="text-success">--><?php //echo $dg['zy_cb']?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms">-->
<!--                                                <span class="text-danger">--><?php //echo bcsub($dg['zy_cb'],$chaoji['zy_cb'],2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                                <span class="text-warning" style="font-weight: 600;">尊享版</span>-->
<!--                                            </td>-->
<!--                                            <td>-->
<!--                                                <span class="text-hui text-sms">--><?php //echo $chaoji['zx_cb']?><!-- 元</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms">-->
<!--                                                <span class="text-success">--><?php //echo $dg['zx_cb']?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms">-->
<!--                                                <span class="text-danger">--><?php //echo bcsub($dg['zx_cb'],$chaoji['zx_cb'],2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
                                        </tbody>
                                    </table>
                                </div>
                                <?php //} ?>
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