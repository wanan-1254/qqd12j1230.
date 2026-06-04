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
                                        <li class="breadcrumb-item active" aria-current="page">开通主站</li>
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
                            <h5 class="h3 mb-0">开通主站</h5>
                        </div>
                        <?php
                        if($dg['ktfz'] == 1){
                            ?>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="alert alert-warning fade show" role="alert">
                                        <span class="alert-text">全无需建站技术，一键搭建与本站完全相同的代练网站，自己做站长，无需服务器，赠送二级域名，可进入网站控制后台，可自定义网站名称、公告、等内容，拥有自己的用户管理体系，可极低的价格为用户开通代理等，拥有更低的代练成本价格，可快速赚取丰厚利润。</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="form-control-label">域名前缀</label>
                                            <input type="text" class="form-control" id="ymqz" placeholder="请输入域名前缀">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="form-control-label">域名后缀</label>
                                            <select class="form-control" id="ymhz">
                                                <?php
                                                $rs = $DB->query("SELECT * FROM 95_hz WHERE 1 order by id desc");
                                                while($res = $DB->fetch($rs)){
                                                    ?>
                                                    <option value="<?php echo $res['hz']?>"><?php echo $res['hz']?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">请选择需要开通的类型</label>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="fzjg(1)">
                                                <label class="custom-control-label text-danger" for="customRadio1">[主站] 旗舰版</label>
                                            </div>
                                        </div>
<!--                                        <div class="col-lg-12">-->
<!--                                            <div class="custom-control custom-radio">-->
<!--                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="fzjg(2)" checked="">-->
<!--                                                <label class="custom-control-label text-success" for="customRadio2">[分站] 普及版</label>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="col-lg-12">-->
<!--                                            <div class="custom-control custom-radio">-->
<!--                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3"  onclick="fzjg(3)">-->
<!--                                                <label class="custom-control-label text-success" for="customRadio3">[分站] 专业版</label>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="col-lg-12">-->
<!--                                            <div class="custom-control custom-radio">-->
<!--                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio4" checked="" type="radio" value="4"  onclick="fzjg(4)">-->
<!--                                                <label class="custom-control-label text-success" for="customRadio4">[分站] 尊享版</label>-->
<!--                                            </div>-->
<!--                                        </div>-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <span>站点开通价格：</span>
                                    <span class="text-warning font-weight-600" id="fzjg">0.00</span>
                                </div>
                                <button type="button" class="btn btn-primary btn-lg btn-block" onclick="ktfz()">开 通 站 点</button>
                            </div>
                            <?php
                        }else{
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">暂时不能开通主站，通道已关闭</span>
                            </div>
                            <?php
                        }
                        ?>
                    </div>

                </div>
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header border-0">
                            <h5 class="h3 mb-0">我已搭建的主站</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col">订单号</th>
                                    <th scope="col">名称</th>
                                    <th scope="col">类型</th>
                                    <th scope="col">域名</th>
                                    <th scope="col">时间</th>
                                    <th scope="col">操作</th>
                                </tr>
                                </thead>
                                <tbody class="list" id="fzlist">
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
        document.title = '<?php echo $dg['name']?> - 开通主站';
        <?php
        if($dg['ktfz'] == 1){
        ?>
        $(function(){
            fzjg(1);
            fzlist(1);
        });
        <?php
        }else{
        ?>
        $(function(){
            fzlist(1);
        });
        <?php
        }
        ?>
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
        <title><?php echo $dg['name']?> - 开通主站</title>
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
                                            <li class="breadcrumb-item active" aria-current="page">开通主站</li>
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
                                <h5 class="h3 mb-0">开通主站</h5>
                            </div>
                            <?php
                            if($dg['ktfz'] == 1){
                                ?>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="alert alert-warning fade show" role="alert">
                                            <span class="alert-text">全无需建站技术，一键搭建与本站完全相同的代练网站，自己做站长，无需服务器，赠送二级域名，可进入网站控制后台，可自定义网站名称、公告、等内容，拥有自己的用户管理体系，可极低的价格为用户开通代理等，拥有更低的代练成本价格，可快速赚取丰厚利润。</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label class="form-control-label">域名前缀</label>
                                                <input type="text" class="form-control" id="ymqz" placeholder="请输入域名前缀">
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="form-control-label">域名后缀</label>
                                                <select class="form-control" id="ymhz">
                                                    <?php
                                                    $rs = $DB->query("SELECT * FROM 95_hz WHERE 1 order by id desc");
                                                    while($res = $DB->fetch($rs)){
                                                        ?>
                                                        <option value="<?php echo $res['hz']?>"><?php echo $res['hz']?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-control-label">请选择需要开通的类型</label>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="fzjg(1)">
                                                    <label class="custom-control-label text-danger" for="customRadio1">[主站] 旗舰版</label>
                                                </div>
                                            </div>
<!--                                            <div class="col-lg-12">-->
<!--                                                <div class="custom-control custom-radio">-->
<!--                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="fzjg(2)" checked="">-->
<!--                                                    <label class="custom-control-label text-success" for="customRadio2">[分站] 普及版</label>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                            <div class="col-lg-12">-->
<!--                                                <div class="custom-control custom-radio">-->
<!--                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio3" type="radio" value="3"  onclick="fzjg(3)">-->
<!--                                                    <label class="custom-control-label text-success" for="customRadio3">[分站] 专业版</label>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                            <div class="col-lg-12">-->
<!--                                                <div class="custom-control custom-radio">-->
<!--                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio4" checked="" type="radio" value="4"  onclick="fzjg(4)">-->
<!--                                                    <label class="custom-control-label text-success" for="customRadio4">[分站] 尊享版</label>-->
<!--                                                </div>-->
<!--                                            </div>-->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <span>站点开通价格：</span>
                                        <span class="text-warning font-weight-600" id="fzjg">0.00</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="ktfz()">开 通 站 点</button>
                                </div>
                                <?php
                            }else{
                                ?>
                                <div class="card-body text-center">
                                    <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                    <span class=" text-muted">暂时不能开通主站，通道已关闭</span>
                                </div>
                                <?php
                            }
                            ?>
                        </div>

                    </div>
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header border-0">
                                <h5 class="h3 mb-0">我已搭建的主站</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">订单号</th>
                                        <th scope="col">名称</th>
                                        <th scope="col">类型</th>
                                        <th scope="col">域名</th>
                                        <th scope="col">时间</th>
                                        <th scope="col">操作</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list" id="fzlist">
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
        <?php
        if($dg['ktfz'] == 1){
        ?>
        $(function(){
            fzjg(1);
            fzlist(1);
        });
        <?php
        }else{
        ?>
        $(function(){
            fzlist(1);
        });
        <?php
        }
        ?>
    </script>
    </body>
    </html>
    <?php
}
?>