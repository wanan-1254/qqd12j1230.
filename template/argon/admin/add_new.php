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

if($m_type == 2){//后台公告
    $gg1 = 2;
    if($m_id == 0 || $m_id == ""){//添加
        $gg2 = 1;
    }else{//修改
        $gg2 = 2;
        $cha1 = $DB->get_row("select * from 95_admin_new where id='{$m_id}' limit 1");
        if(!$cha1){
            exit("<script language='javascript'>window.location.href='./admin.php?mod=home';</script>");
        }if($dg['id'] != 1000 && $cxyh['id'] != 1000){
            exit("<script language='javascript'>window.location.href='./admin.php?mod=home';</script>");
        }else{

        }
    }
}else{//用户公告
    $gg1 = 1;
    if($m_id == 0 || $m_id == ""){//添加
        $gg2 = 1;

    }else{//修改
        $gg2 = 2;
        $cha1 = $DB->get_row("select * from 95_new where id='{$m_id}' and uid='{$dg['id']}' limit 1");
        if(!$cha1){
            exit("<script language='javascript'>window.location.href='./admin.php?mod=home';</script>");
        }else{

        }
    }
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
                                <h6 class="h2 d-inline-block mb-0">公告管理</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">公告管理</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">添加公告</li>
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
                                    <h3 class="mb-0">添加公告</h3>
                                </div>
                                <div class="col text-right">

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">状态</span>
                                            </div>
                                            <select class="form-control" id="xszt">
                                                <?php
                                                if($gg2 == 2){
                                                    ?>
                                                    <option value="1" <?php if($cha1['zt'] == 1){echo 'selected';}else{echo'';}?>>显示</option>
                                                    <option value="2" <?php if($cha1['zt'] == 2){echo 'selected';}else{echo'';}?>>隐藏</option>
                                                    <?php
                                                }else{
                                                    ?>
                                                    <option value="1">显示</option>
                                                    <option value="2">隐藏</option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">位置</span>
                                            </div>
                                            <select class="form-control" id="xswz">
                                                <?php
                                                if($gg1 == 2){
                                                    ?>
                                                    <option value="1">用户中心</option>
                                                    <?php
                                                    if($dg['type'] == 1){
                                                        ?><option value="2" selected>后台中心</option><?php
                                                    }
                                                    ?>
                                                    <?php
                                                }else{
                                                    ?>
                                                    <option value="1" selected>用户中心</option>
                                                    <?php
                                                    if($dg['type'] == 1){
                                                        ?><option value="2">后台中心</option><?php
                                                    }
                                                    ?>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">色调</span>
                                            </div>
                                            <select class="form-control" id="ggsd">
                                                <?php
                                                if($gg2 == 2){
                                                    ?>
                                                    <option value="success" <?php if($cha1['ys'] == "success"){echo 'selected';}else{echo'';}?>>绿色</option>
                                                    <option value="danger" <?php if($cha1['ys'] == "danger"){echo 'selected';}else{echo'';}?>>红色</option>
                                                    <option value="warning" <?php if($cha1['ys'] == "warning"){echo 'selected';}else{echo'';}?>>橙色</option>
                                                    <option value="info" <?php if($cha1['ys'] == "info"){echo 'selected';}else{echo'';}?>>青色</option>
                                                    <option value="primary" <?php if($cha1['ys'] == "primary"){echo 'selected';}else{echo'';}?>>蓝色</option>
                                                    <?php
                                                }else{
                                                    ?>
                                                    <option value="success">绿色</option>
                                                    <option value="danger">红色</option>
                                                    <option value="warning">橙色</option>
                                                    <option value="info">青色</option>
                                                    <option value="primary">蓝色</option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">排序</span>
                                            </div>
                                            <?php
                                            if($gg2 == 2){
                                                ?>
                                                <input type="text" class="form-control" id="px" value="<?php echo $cha1['px']?>">
                                                <?php
                                            }else{
                                                ?>
                                                <input type="text" class="form-control" id="px" value="1">
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">标题</span>
                                    </div>
                                    <?php
                                    if($gg2 == 2){
                                        if($gg1 == 1){
                                            ?>
                                            <input type="text" class="form-control" id="bt" placeholder="请输入公告标题" value="<?php echo $cha1['t']?>">
                                            <?php
                                        }else{
                                            ?>
                                            <input type="text" class="form-control" id="bt" placeholder="请输入公告标题" value="<?php echo $cha1['bt']?>">
                                            <?php
                                        }
                                    }else{
                                        ?>
                                        <input type="text" class="form-control" id="bt" placeholder="请输入公告标题">
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <div id="ggnr"></div>
                            </div>
                            <div class="form-group" style=" margin-bottom: 0;">
                                <?php
                                if($gg1 == 2){//后台
                                    if($gg2 == 2){//修改
                                        echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="bcgg(\'2\',\''.$cha1['id'].'\')">保 存 公 告</button>';
                                    }else{//添加
                                        echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="fbgg(2)">发 布 公 告</button>';
                                    }
                                }else{//用户
                                    if($gg2 == 2){//修改
                                        echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="bcgg(\'1\',\''.$cha1['id'].'\')">保 存 公 告</button>';
                                    }else{//添加
                                        echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="fbgg(1)">发 布 公 告</button>';
                                    }
                                }
                                ?>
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
        document.title = '<?php echo $dg['name']?> - 添加公告';

        jQuery.getScript("/assets/js/wangEditor.min.js", function(data, status, jqxhr) {
            const E = window.wangEditor
            editor = new E('#ggnr')
            editor.create()

            <?php
            if($gg2 == 2){
            ?>
            editor.txt.html('<?php echo $cha1['text']?>')
            <?php
            }
            ?>
        });

        function fbgg(t){
           var jz = swal({
               title: "请稍后...",
               showConfirmButton: !1
           });
           $.ajax({
               url: './api.php',
               type: 'POST',
               dataType: 'json',
               data: {
                   mod: "admin_add_new",
                   t: t,
                   xszt: $('#xszt').val(),
                   ggsd: $('#ggsd').val(),
                   bt: $('#bt').val(),
                   nr: editor.txt.html(),
                   px: $('#px').val()
               },
               success: function (a) {
                   swal.close(jz);
                   if(a.code == 0){
                       $.notify({
                           icon: "ni ni-bell-55",
                           title: "公告操作",
                           message: a.msg
                       }, {
                           element: "body",
                           type: "success",
                           placement: {
                               from: "top",
                               align: "right"
                           },
                           template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                       });
                       setTimeout(function() {
                           if(a.t == 1){
                               $.pjax({ url: '/admin.php?mod=list_new', container: '#panel' });
                           }else if(a.t == 2){
                               $.pjax({ url: '/admin.php?mod=list_new_a', container: '#panel' });
                           }
                       }, 2500);
                   } else {
                       notify("ni ni-bell-55","公告操作",a.msg,"danger","top","right");
                   }
               },
               error:function (){
                   swal.close(jz);
                   notify("ni ni-bell-55","公告操作","连接服务器失败！","danger","top","right");
               }
           });
        }
        function bcgg(t,id){
           var jz = swal({
               title: "请稍后...",
               showConfirmButton: !1
           });
           $.ajax({
               url: './api.php',
               type: 'POST',
               dataType: 'json',
               data: {
                   mod: "admin_set_new",
                   t: t,
                   id: id,
                   xszt: $('#xszt').val(),
                   ggsd: $('#ggsd').val(),
                   bt: $('#bt').val(),
                   nr: editor.txt.html(),
                   px: $('#px').val()
               },
               success: function (a) {
                   swal.close(jz);
                   if(a.code == 0){
                       $.notify({
                           icon: "ni ni-bell-55",
                           title: "公告操作",
                           message: a.msg
                       }, {
                           element: "body",
                           type: "success",
                           placement: {
                               from: "top",
                               align: "right"
                           },
                           template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                       });
                       setTimeout(function() {
                           if(a.t == 1){
                               $.pjax({ url: '/admin.php?mod=list_new', container: '#panel' });
                           }else if(a.t == 2){
                               $.pjax({ url: '/admin.php?mod=list_new_a', container: '#panel' });
                           }
                       }, 2500);
                   } else {
                       notify("ni ni-bell-55","公告操作",a.msg,"danger","top","right");
                   }
               },
               error:function (){
                   swal.close(jz);
                   notify("ni ni-bell-55","公告操作","连接服务器失败！","danger","top","right");
               }
           });
        }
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
        <title><?php echo $dg['name']?> - 添加公告</title>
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



            .w-e-toolbar {
                border-top-left-radius: 5px;
                border-top-right-radius: 5px;
            }
            .w-e-text-container {
                border-bottom-left-radius: 5px;
                border-bottom-right-radius: 5px;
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
                                    <h6 class="h2 d-inline-block mb-0">公告管理</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">公告管理</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">添加公告</li>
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
                                        <h3 class="mb-0">添加公告</h3>
                                    </div>
                                    <div class="col text-right">

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">状态</span>
                                                </div>
                                                <select class="form-control" id="xszt">
                                                    <?php
                                                    if($gg2 == 2){
                                                        ?>
                                                        <option value="1" <?php if($cha1['zt'] == 1){echo 'selected';}else{echo'';}?>>显示</option>
                                                        <option value="2" <?php if($cha1['zt'] == 2){echo 'selected';}else{echo'';}?>>隐藏</option>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <option value="1">显示</option>
                                                        <option value="2">隐藏</option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">位置</span>
                                                </div>
                                                <select class="form-control" id="xswz">
                                                    <?php
                                                    if($gg1 == 2){
                                                        ?>
                                                        <option value="1">用户中心</option>
                                                        <?php
                                                        if($dg['type'] == 1){
                                                            ?><option value="2" selected>后台中心</option><?php
                                                        }
                                                        ?>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <option value="1" selected>用户中心</option>
                                                        <?php
                                                        if($dg['type'] == 1){
                                                            ?><option value="2">后台中心</option><?php
                                                        }
                                                        ?>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">色调</span>
                                                </div>
                                                <select class="form-control" id="ggsd">
                                                    <?php
                                                    if($gg2 == 2){
                                                        ?>
                                                        <option value="success" <?php if($cha1['ys'] == "success"){echo 'selected';}else{echo'';}?>>绿色</option>
                                                        <option value="danger" <?php if($cha1['ys'] == "danger"){echo 'selected';}else{echo'';}?>>红色</option>
                                                        <option value="warning" <?php if($cha1['ys'] == "warning"){echo 'selected';}else{echo'';}?>>橙色</option>
                                                        <option value="info" <?php if($cha1['ys'] == "info"){echo 'selected';}else{echo'';}?>>青色</option>
                                                        <option value="primary" <?php if($cha1['ys'] == "primary"){echo 'selected';}else{echo'';}?>>蓝色</option>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <option value="success">绿色</option>
                                                        <option value="danger">红色</option>
                                                        <option value="warning">橙色</option>
                                                        <option value="info">青色</option>
                                                        <option value="primary">蓝色</option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">排序</span>
                                                </div>
                                                <?php
                                                if($gg2 == 2){
                                                    ?>
                                                    <input type="text" class="form-control" id="px" value="<?php echo $cha1['px']?>">
                                                    <?php
                                                }else{
                                                    ?>
                                                    <input type="text" class="form-control" id="px" value="1">
                                                    <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">标题</span>
                                        </div>
                                        <?php
                                        if($gg2 == 2){
                                            if($gg1 == 1){
                                                ?>
                                                <input type="text" class="form-control" id="bt" placeholder="请输入公告标题" value="<?php echo $cha1['t']?>">
                                                <?php
                                            }else{
                                                ?>
                                                <input type="text" class="form-control" id="bt" placeholder="请输入公告标题" value="<?php echo $cha1['bt']?>">
                                                <?php
                                            }
                                        }else{
                                            ?>
                                            <input type="text" class="form-control" id="bt" placeholder="请输入公告标题">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div id="ggnr"></div>
                                </div>
                                <div class="form-group" style=" margin-bottom: 0;">
                                    <?php
                                    if($gg1 == 2){//后台
                                        if($gg2 == 2){//修改
                                            echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="bcgg(\'2\',\''.$cha1['id'].'\')">保 存 公 告</button>';
                                        }else{//添加
                                            echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="fbgg(2)">发 布 公 告</button>';
                                        }
                                    }else{//用户
                                        if($gg2 == 2){//修改
                                            echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="bcgg(\'1\',\''.$cha1['id'].'\')">保 存 公 告</button>';
                                        }else{//添加
                                            echo '<button type="button" class="btn btn-primary btn-lg btn-block" onclick="fbgg(1)">发 布 公 告</button>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("./template/argon/admin/script.php");?>
    <script>
        const E = window.wangEditor
        editor = new E('#ggnr')
        editor.create()

        <?php
    if($gg2 == 2){
        ?>
        editor.txt.html('<?php echo $cha1['text']?>')
        <?php
    }
        ?>

        function fbgg(t){
            var jz = swal({
                title: "请稍后...",
                showConfirmButton: !1
            });
            $.ajax({
                url: './api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    mod: "admin_add_new",
                    t: t,
                    xszt: $('#xszt').val(),
                    ggsd: $('#ggsd').val(),
                    bt: $('#bt').val(),
                    nr: editor.txt.html(),
                    px: $('#px').val()
                },
                success: function (a) {
                    swal.close(jz);
                    if(a.code == 0){
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "公告操作",
                            message: a.msg
                        }, {
                            element: "body",
                            type: "success",
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        });
                        setTimeout(function() {
                            if(a.t == 1){
                                $.pjax({ url: '/admin.php?mod=list_new', container: '#panel' });
                            }else if(a.t == 2){
                                $.pjax({ url: '/admin.php?mod=list_new_a', container: '#panel' });
                            }
                        }, 2500);
                    } else {
                        notify("ni ni-bell-55","公告操作",a.msg,"danger","top","right");
                    }
                },
                error:function (){
                    swal.close(jz);
                    notify("ni ni-bell-55","公告操作","连接服务器失败！","danger","top","right");
                }
            });
        }
        function bcgg(t,id){
            var jz = swal({
                title: "请稍后...",
                showConfirmButton: !1
            });
            $.ajax({
                url: './api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    mod: "admin_set_new",
                    t: t,
                    id: id,
                    xszt: $('#xszt').val(),
                    ggsd: $('#ggsd').val(),
                    bt: $('#bt').val(),
                    nr: editor.txt.html(),
                    px: $('#px').val()
                },
                success: function (a) {
                    swal.close(jz);
                    if(a.code == 0){
                        $.notify({
                            icon: "ni ni-bell-55",
                            title: "公告操作",
                            message: a.msg
                        }, {
                            element: "body",
                            type: "success",
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            template: '<div data-notify="container" class="alert alert-dismissible alert-{0} alert-notify" role="alert"><span class="alert-icon" data-notify="icon"></span> <div class="alert-text"</div> <span class="alert-title" data-notify="title">{1}</span> <span data-notify="message">{2}</span></div><button type="button" class="close" data-notify="dismiss" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        });
                        setTimeout(function() {
                            if(a.t == 1){
                                $.pjax({ url: '/admin.php?mod=list_new', container: '#panel' });
                            }else if(a.t == 2){
                                $.pjax({ url: '/admin.php?mod=list_new_a', container: '#panel' });
                            }
                        }, 2500);
                    } else {
                        notify("ni ni-bell-55","公告操作",a.msg,"danger","top","right");
                    }
                },
                error:function (){
                    swal.close(jz);
                    notify("ni ni-bell-55","公告操作","连接服务器失败！","danger","top","right");
                }
            });
        }
    </script>
    </body>
    </html>
    <?php
}
?>