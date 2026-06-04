<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}

if($user_login != 1){
    exit("<script language='javascript'>window.location.href='./index.php?mod=login';</script>");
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
                                <h6 class="h2 d-inline-block mb-0">代理中心</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">代理中心</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">生成卡密</li>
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
                            <h3 class="mb-0">生成卡密</h3>
                        </div>
                        <?php
                        if($cxyh['daili'] > 1){
                            ?>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="alert alert-warning fade show" role="alert">
                                        <span class="alert-text">卡密严禁低于限制价格销售，违反规定将被取消代理</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-control-label">挂机项目</label>
                                            <select class="form-control" id="xm">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="form-group">
                                            <label class="form-control-label">挂机时常</label>
                                            <input type="number" class="form-control" id="gjsc" placeholder="请输入挂机时常" value="1">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label class="form-control-label">时间单位</label>
                                            <select class="form-control" id="sjdw">
                                                <option value="1" selected>月</option>
                                                <option value="2">年</option>
                                                <option value="3">永久</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="form-control-label">请选择需要生成的数量</label>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1">
                                                <label class="custom-control-label" for="customRadio1">1张</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2">
                                                <label class="custom-control-label" for="customRadio2">5张</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3">
                                                <label class="custom-control-label text-info" for="customRadio3">50张</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio4" type="radio" value="4">
                                                <label class="custom-control-label text-danger" for="customRadio4">100张</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-primary btn-lg btn-block" onclick="sckm()">生 成 卡 密</button>

                                <ul class="list-group list-group-flush" id="kmsc">
                                </ul>
                            </div>
                            <?php
                        }else{
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">您还不是代理</span>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="h3 mb-0">卡密列表</h5>
                        </div>
                        <div class="card-header py-0">
                            <div class="form-group mb-0">
                                <div class="input-group input-group-lg input-group-flush">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" onclick="kmlist(1)">
                                            <span class="fas fa-search"></span>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" placeholder="请输入需要查询的卡密" id="km">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col">卡密</th>
                                    <th scope="col">类型</th>
                                    <th scope="col">生成时间</th>
                                    <th scope="col">使用时间</th>
                                    <th scope="col">使用者</th>
                                    <th scope="col">状态</th>
                                    <th scope="col">操作</th>
                                </tr>
                                </thead>
                                <tbody class="list" id="kmlist">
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
        document.title = '<?php echo $dg['name']?> - 生成卡密';
        $(function(){
            kmlist(1);
            <?php
            if($cxyh['daili'] > 1){
            ?>
            dgxm();
            <?php
            }
            ?>
        });
        $(document).keyup(function(event){
            if(event.keyCode ==13){
                kmlist(1);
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
        <title><?php echo $dg['name']?> - 生成卡密</title>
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
                                    <h6 class="h2 d-inline-block mb-0">代理中心</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">代理中心</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">生成卡密</li>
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
                                <h3 class="mb-0">生成卡密</h3>
                            </div>
                            <?php
                            if($cxyh['daili'] > 1){
                                ?>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="alert alert-warning fade show" role="alert">
                                            <span class="alert-text">卡密严禁低于限制价格销售，违反规定将被取消代理</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="form-control-label">挂机项目</label>
                                                <select class="form-control" id="xm">
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="form-group">
                                                <label class="form-control-label">挂机时常</label>
                                                <input type="number" class="form-control" id="gjsc" placeholder="请输入挂机时常" value="1">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label class="form-control-label">时间单位</label>
                                                <select class="form-control" id="sjdw">
                                                    <option value="1" selected>月</option>
                                                    <option value="2">年</option>
                                                    <option value="3">永久</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="form-control-label">请选择需要生成的数量</label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1">
                                                    <label class="custom-control-label" for="customRadio1">1张</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2">
                                                    <label class="custom-control-label" for="customRadio2">5张</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3">
                                                    <label class="custom-control-label text-info" for="customRadio3">50张</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio4" type="radio" value="4">
                                                    <label class="custom-control-label text-danger" for="customRadio4">100张</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="sckm()">生 成 卡 密</button>

                                    <ul class="list-group list-group-flush" id="kmsc">
                                    </ul>
                                </div>
                                <?php
                            }else{
                                ?>
                                <div class="card-body text-center">
                                    <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                    <span class=" text-muted">您还不是代理</span>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="h3 mb-0">卡密列表</h5>
                            </div>
                            <div class="card-header py-0">
                                <div class="form-group mb-0">
                                    <div class="input-group input-group-lg input-group-flush">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text" onclick="kmlist(1)">
                                                <span class="fas fa-search"></span>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" placeholder="请输入需要查询的卡密" id="km">
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">卡密</th>
                                        <th scope="col">类型</th>
                                        <th scope="col">生成时间</th>
                                        <th scope="col">使用时间</th>
                                        <th scope="col">使用者</th>
                                        <th scope="col">状态</th>
                                        <th scope="col">操作</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list" id="kmlist">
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
            kmlist(1);
            <?php
            if($cxyh['daili'] > 1){
            ?>
            dgxm();
            <?php
            }
            ?>
        });
        $(document).keyup(function(event){
            if(event.keyCode ==13){
                kmlist(1);
            }
        });
    </script>
    </body>
    </html>
    <?php
}
?>