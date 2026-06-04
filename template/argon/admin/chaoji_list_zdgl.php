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
                                        <li class="breadcrumb-item active" aria-current="page">站点管理</li>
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
                <div class="col-lg-12 card-wrapper ct-example">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0">站点列表</h3>
                                </div>
                                <div class="col text-right">

                                </div>
                            </div>
                        </div>
                        <div class="card-header py-0">
                            <div class="form-group mb-0">
                                <div class="input-group input-group-lg input-group-flush">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" onclick="chaoji_list_fz(1)">
                                            <span class="fas fa-search"></span>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control" placeholder="请输入需要查询的站点UID" id="s">
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                <tr>
                                    <th scope="col">头像</th>
                                    <th scope="col">UID/名称/域名</th>
                                    <th scope="col">类型/QQ</th>
                                    <th scope="col">后台余额</th>
                                    <th scope="col">开通时间</th>
                                    <th scope="col">封禁</th>
                                    <th scope="col">接口权限</th>
                                    <th scope="col">扶持</th>
                                    <th scope="col">用户数量</th>
                                    <th scope="col">代挂数量</th>
                                    <th scope="col">代理数量</th>
                                    <th scope="col">卡密数量</th>
                                </tr>
                                </thead>
                                <tbody class="list" id="list">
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
        document.title = '<?php echo $dg['name']?> - 站点管理';
        $(function(){
            chaoji_list_fz(1);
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
        <title><?php echo $dg['name']?> - 站点管理</title>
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
                                            <li class="breadcrumb-item active" aria-current="page">站点管理</li>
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
                    <div class="col-lg-12 card-wrapper ct-example">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="mb-0">站点列表</h3>
                                    </div>
                                    <div class="col text-right">

                                    </div>
                                </div>
                            </div>
                            <div class="card-header py-0">
                                <div class="form-group mb-0">
                                    <div class="input-group input-group-lg input-group-flush">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text" onclick="chaoji_list_fz(1)">
                                                <span class="fas fa-search"></span>
                                            </div>
                                        </div>
                                        <input type="text" class="form-control" placeholder="请输入需要查询的站点UID" id="s">
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">头像</th>
                                        <th scope="col">UID/名称/域名</th>
                                        <th scope="col">类型/QQ</th>
                                        <th scope="col">后台余额</th>
                                        <th scope="col">开通时间</th>
                                        <th scope="col">封禁</th>
                                        <th scope="col">接口权限</th>
                                        <th scope="col">扶持</th>
                                        <th scope="col">用户数量</th>
                                        <th scope="col">代挂数量</th>
                                        <th scope="col">代理数量</th>
                                        <th scope="col">卡密数量</th>
                                    </tr>
                                    </thead>
                                    <tbody class="list" id="list">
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
    <?php include("./template/argon/admin/script.php");?>
    <script>
        $(function(){
            chaoji_list_fz(1);
        });
    </script>
    </body>
    </html>
    <?php
}
?>