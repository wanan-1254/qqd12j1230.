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
                                <h6 class="h2 d-inline-block mb-0">充值功能</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">充值功能</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">余额充值</li>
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
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="h3 mb-0">余额充值</h5>
                        </div>
                        <div class="card-body">
                            <div style="margin-bottom: 0.5rem;">
                                <span>当前余额：</span>
                                <span class="text-warning font-weight-600"><?php echo $cxyh['price']?></span>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="je">金额</span>
                                    </div>
                                    <input type="number" class="form-control" id="price" placeholder="请输入需要充值的金额">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">支付方式</label>
                                <div class="row">
                                    <?php
                                    if($chaoji['wx_zf'] == 1){
                                        ?>
                                        <div class="col-lg-4">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1">
                                                <label class="custom-control-label" for="customRadio1">微信</label>
                                            </div>
                                        </div>
                                        <?php
                                    }

                                    if($chaoji['zfb_zf'] == 1){
                                        if($chaoji['wx_zf'] == 2){
                                            $mrzf = 'checked=""';
                                        }
                                        ?>
                                        <div class="col-lg-4">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio2" <?php echo $mrzf?> type="radio" value="2">
                                                <label class="custom-control-label" for="customRadio2">支付宝</label>
                                            </div>
                                        </div>
                                        <?php
                                    }

                                    if($chaoji['qq_zf'] == 1){
                                        if($chaoji['wx_zf'] == 2 && $chaoji['zfb_zf'] == 2){
                                            $mrzf = 'checked=""';
                                        }
                                        ?>
                                        <div class="col-lg-4">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio3" <?php echo $mrzf?> type="radio" value="3">
                                                <label class="custom-control-label" for="customRadio3">QQ钱包</label>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yhcz()">充 值</button>
                        </div>
                    </div>

                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="h3 mb-0">订单列表</h5>
                        </div>
                        <div class="card-header py-0">
                            <div class="form-group mb-0">
                                <div class="input-group input-group-lg input-group-flush">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" onclick="ddlist(1)">
                                            <span class="fas fa-search"></span>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" placeholder="请输入需要查询的订单号" id="ddh">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col">订单号</th>
                                    <th scope="col">支付方式</th>
                                    <th scope="col">充值金额</th>
                                    <th scope="col">时间</th>
                                    <th scope="col">状态</th>
                                </tr>
                                </thead>
                                <tbody class="list" id="ddlist">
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
        document.title = '<?php echo $dg['name']?> - 余额充值';
        $(function(){
            ddlist(1);
        });
        $(document).keyup(function(event){
            if(event.keyCode ==13){
                ddlist(1);
            }
        });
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
        <title><?php echo $dg['name']?> - 余额充值</title>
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
                                    <h6 class="h2 d-inline-block mb-0">充值功能</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">充值功能</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">余额充值</li>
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
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="h3 mb-0">余额充值</h5>
                            </div>
                            <div class="card-body">
                                <div style="margin-bottom: 0.5rem;">
                                    <span>当前余额：</span>
                                    <span class="text-warning font-weight-600"><?php echo $cxyh['price']?></span>
                                </div>

                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="je">金额</span>
                                        </div>
                                        <input type="number" class="form-control" id="price" placeholder="请输入需要充值的金额">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label">支付方式</label>
                                    <div class="row">
                                        <?php
                                        if($chaoji['wx_zf'] == 1){
                                            ?>
                                            <div class="col-lg-4">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1">
                                                    <label class="custom-control-label" for="customRadio1">微信</label>
                                                </div>
                                            </div>
                                            <?php
                                        }

                                        if($chaoji['zfb_zf'] == 1){
                                            if($chaoji['wx_zf'] == 2){
                                                $mrzf = 'checked=""';
                                            }
                                            ?>
                                            <div class="col-lg-4">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio2" <?php echo $mrzf?> type="radio" value="2">
                                                    <label class="custom-control-label" for="customRadio2">支付宝</label>
                                                </div>
                                            </div>
                                            <?php
                                        }

                                        if($chaoji['qq_zf'] == 1){
                                            if($chaoji['wx_zf'] == 2 && $chaoji['zfb_zf'] == 2){
                                                $mrzf = 'checked=""';
                                            }
                                            ?>
                                            <div class="col-lg-4">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio3" <?php echo $mrzf?> type="radio" value="3">
                                                    <label class="custom-control-label" for="customRadio3">QQ钱包</label>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary btn-lg btn-block" onclick="yhcz()">充 值</button>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="h3 mb-0">订单列表</h5>
                            </div>
                            <div class="card-header py-0">
                                <div class="form-group mb-0">
                                    <div class="input-group input-group-lg input-group-flush">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text" onclick="ddlist(1)">
                                                <span class="fas fa-search"></span>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" placeholder="请输入需要查询的订单号" id="ddh">
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">订单号</th>
                                        <th scope="col">支付方式</th>
                                        <th scope="col">充值金额</th>
                                        <th scope="col">时间</th>
                                        <th scope="col">状态</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list" id="ddlist">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("./template/argon/script.php");?>
    <script>
        $(function(){
            ddlist(1);
        });
        $(document).keyup(function(event){
            if(event.keyCode ==13){
                ddlist(1);
            }
        });
    </script>
    </body>
    </html>
    <?php
}
?>