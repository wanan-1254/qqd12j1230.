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
                                <h6 class="h2 d-inline-block mb-0">系统设置</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">系统设置</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">网站信息配置</li>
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
                                    <h3 class="mb-0">网站信息配置</h3>
                                </div>
                                <div class="col text-right">
                                    <button onclick="chaoji_set_wzxx()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站名称</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="name" placeholder="入：某某代挂" value="<?php echo $dg['name']?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">管理员QQ</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="qq"  placeholder="请输入管理员QQ" value="<?php echo $dg['qq']?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站标题</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="title" placeholder="请输入网站标题" value="<?php echo $dg['title']?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站关键字</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="keywords"  placeholder="请输入网站关键字" value="<?php echo $dg['keywords']?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站描述</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="description"  placeholder="请输入网站描述" value="<?php echo $dg['description']?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">系统模板</font></font></span>
                                            </div>
                                            <select class="form-control" id="mb">
                                                <option value="1" <?php if($dg['mb'] == 1){echo'selected="selected"';}else{echo'';}?>>系统模板</option>
                                                 <option value="2" <?php if($dg['mb'] == 2){echo'selected="selected"';}else{echo'';}?>>系统模板</option>
                                            </select>
                                        
                                        </div>
                                    </div>
                                </div>
<!--<div class="col-md-6">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">极验ID</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="jy_id" placeholder="请输入极验ID" value="--><?php //echo $dg['jy_id']?><!--">-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-6">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">极验KEY</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="jy_key"  placeholder="请输入极验KEY" value="--><?php //echo $dg['jy_key']?><!--">-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">用户注册</font></font></span>
                                            </div>
                                            <select class="form-control" id="zhuce">
                                                <option value="1" <?php if($dg['zhuce'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                <option value="2" <?php if($dg['zhuce'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">代挂下单</font></font></span>
                                            </div>
                                            <select class="form-control" id="xd">
                                                <option value="1" <?php if($dg['xd'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                <option value="2" <?php if($dg['xd'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">代理开通</font></font></span>
                                            </div>
                                            <select class="form-control" id="daili">
                                                <option value="1" <?php if($dg['daili'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                <option value="2" <?php if($dg['daili'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">站点开通</font></font></span>
                                            </div>
                                            <select class="form-control" id="ktfz">
                                                <option value="1" <?php if($dg['ktfz'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                <option value="2" <?php if($dg['ktfz'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <label class="form-control-label">售后客服</label>
                                        <textarea class="form-control" id="shouhou1" rows="9"><?php echo $dg['shouhou1']?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <label class="form-control-label">售后群聊</label>
                                        <textarea class="form-control" id="shouhou2" rows="9"><?php echo $dg['shouhou2']?></textarea>
                                    </div>
                                </div>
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
        document.title = '<?php echo $dg['name']?> - 网站信息配置';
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
        <title><?php echo $dg['name']?> - 网站信息配置</title>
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
                                    <h6 class="h2 d-inline-block mb-0">系统设置</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">系统设置</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">网站信息配置</li>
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
                                        <h3 class="mb-0">网站信息配置</h3>
                                    </div>
                                    <div class="col text-right">
                                        <button onclick="chaoji_set_wzxx()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站名称</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="name" placeholder="入：某某代挂" value="<?php echo $dg['name']?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">管理员QQ</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="qq"  placeholder="请输入管理员QQ" value="<?php echo $dg['qq']?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站标题</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="title" placeholder="请输入网站标题" value="<?php echo $dg['title']?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站关键字</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="keywords"  placeholder="请输入网站关键字" value="<?php echo $dg['keywords']?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">网站描述</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="description"  placeholder="请输入网站描述" value="<?php echo $dg['description']?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">系统模板</font></font></span>
                                                </div>
                                                <select class="form-control" id="mb">
                                                <option value="1" <?php if($dg['mb'] == 1){echo'selected="selected"';}else{echo'';}?>>系统模板</option>
                                                
                                                </select>
                                            </div>
                                        </div>
                                    </div>
<!--                                    <div class="col-md-6">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">极验ID</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="jy_id" placeholder="请输入极验ID" value="--><?php //echo $dg['jy_id']?><!--">-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-6">-->
<!--                                        <div class="form-group">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">极验KEY</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="jy_key"  placeholder="请输入极验KEY" value="--><?php //echo $dg['jy_key']?><!--">-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">用户注册</font></font></span>
                                                </div>
                                                <select class="form-control" id="zhuce">
                                                    <option value="1" <?php if($dg['zhuce'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                    <option value="2" <?php if($dg['zhuce'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">代挂下单</font></font></span>
                                                </div>
                                                <select class="form-control" id="xd">
                                                    <option value="1" <?php if($dg['xd'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                    <option value="2" <?php if($dg['xd'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">代理开通</font></font></span>
                                                </div>
                                                <select class="form-control" id="daili">
                                                    <option value="1" <?php if($dg['daili'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                    <option value="2" <?php if($dg['daili'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">站点开通</font></font></span>
                                                </div>
                                                <select class="form-control" id="ktfz">
                                                    <option value="1" <?php if($dg['ktfz'] == 1){echo'selected="selected"';}else{echo'';}?>>开启</option>
                                                    <option value="2" <?php if($dg['ktfz'] == 2){echo'selected="selected"';}else{echo'';}?>>关闭</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <label class="form-control-label">售后客服</label>
                                            <textarea class="form-control" id="shouhou1" rows="9"><?php echo $dg['shouhou1']?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <label class="form-control-label">售后群聊</label>
                                            <textarea class="form-control" id="shouhou2" rows="9"><?php echo $dg['shouhou2']?></textarea>
                                        </div>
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