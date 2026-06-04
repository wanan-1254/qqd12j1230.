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
                                <h6 class="h2 d-inline-block mb-0">后台中心</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">后台中心</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">后台首页</li>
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
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="h3 mb-0">站点信息</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <p>
                                        <i class="fa fa-tags text-success" style="margin-right: 15px;"></i>站点标识：<span class="text-danger"><?php echo $dg['id']?></span>
                                    </p>
                                    <p>
                                        <i class="fa fa-vcard text-info" style="margin-right: 15px;"></i>站点名称：<span class="text-danger"><?php echo $dg['name']?></span>
                                    </p>
                                    <p>
                                        <?php
                                        if($dg['type'] == 1){
                                            $wzlx = '主站';
                                            $wzlxc = 'danger';
                                        }elseif($dg['type'] == 2){
                                            $wzlx = '普及版主站';
                                            $wzlxc = 'success';
                                        }elseif($dg['type'] == 3){
                                            $wzlx = '专业版主站';
                                            $wzlxc = 'info';
                                        }elseif($dg['type'] == 4){
                                            $wzlx = '尊享版主站';
                                            $wzlxc = 'primary';
                                        }
                                        ?>
                                        <i class="fa fa-diamond text-danger" style="margin-right: 15px;"></i>站点类型：<span class="text-<?php echo $wzlxc?>"><i class="fa fa-trophy"></i> <?php echo $wzlx?></span>
                                        <?php
                                        if($dg['type'] != 1){

                                        ?>
                                            <span style="position: absolute;right: 0px;margin-top: -2px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="htsj_tcc()">升级主站</button>
                                            </span>
                                        <?php
                                        }
                                        ?>
                                    </p>
                                    <p>
                                        <i class="fa fa-money text-primary" style="margin-right: 15px;"></i>后台余额：<span class="text-danger" style="font-weight: 600;"><?php echo $dg['price']?></span> 元
                                            <span style="position: absolute;right: 0px;margin-top: 20px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="htcz_tcc('<?php echo $chaoji['qq_zf']?>','<?php echo $chaoji['wx_zf']?>','<?php echo $chaoji['zfb_zf']?>')">充值</button>
                                                 </span>
                                                  <span style="position: absolute;right: 0px;margin-top: -20px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="httx_tcc('<?php echo $chaoji['tx_zd']?>','<?php echo $chaoji['tx_sxf']?>')">提现</button>
                                            </span>
                                    </p>
                                    <p style="margin-bottom: 0rem;">
                                        <?php
                                        $rs2=$DB->query("SELECT * FROM 95_htyejl where uid='{$dg['id']}' and t='2'");
                                        $price3=0;
                                        while($res2 = $DB->fetch($rs2)){
                                            $price3+=$res2['c3'];
                                        }
                                        ?>
                                        <i class="fa fa-gg text-warning" style="margin-right: 15px;"></i>累计消费：<span class="text-danger" style="font-weight: 600;"><?php echo number_format($price3,2,".","");?></span> 元
                                    </p>
                                </div>
                                   <div class="col-lg-6">
                                    <p>
                                        <i class="fa fa-chain-broken text-info" style="margin-right: 15px;"></i>站点域名：<span class="text-danger"><?php echo $dg['u1']?></span>
                                        <span style="position: absolute;right: 0px;margin-top: -2px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="ymxg_tcc()">修改</button>
                                        </span></br>
                                        <i class="fa fa-chain-broken text-info" style="margin-right: 15px;"></i>备用域名：<span class="text-danger"><?php echo $dg['u2']?></span>
                                        </span>
                                    </p>
                                    <p>
                                        <i class="fa fa-clock-o text-danger" style="margin-right: 15px;"></i>创建时间：<span class="text-success"><?php echo $dg['t2']?></span>
                                    </p>
                                    <p>
                             <i class="fa fa-vcard text-info"style="margin-right: 15px;"></i>对接申请：</span>
                                        <a class="btn btn-sm btn-primary" href="http://qm.qq.com/cgi-bin/qm/qr?_wv=1027&k=KxKDRtx1ZVTFnsilER3BtUCB8u9YFRD7&authKey=FHMCPgA0VNo0Jh4IchIkQ7Qp2xKaKz68ofFOJFX%2FYMvKicpOzdSsCnYzM3M%2BZlzV&noverify=0&group_code=865864511">申请对接码</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="h3 mb-0">后台公告</h5>
                        </div>
                        <div class="card-body" style="padding: 0rem;height: 247px;overflow: hidden;overflow-y: scroll;border-radius: .375rem;">
                            <div class="list-group list-group-flush">
                                <?php
                                $sql = "zt='1'";
                                $rs = $DB->query("SELECT * FROM 95_admin_new WHERE {$sql} order by px desc");
                                $ggsl= $DB->count("SELECT count(*) from 95_admin_new WHERE {$sql}");
                                if ($ggsl <= 0){
                                    ?>
                                    <div class="text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class="text-muted">还未发布后台公告</span><br>
                                    </div>
                                    <?php
                                }else{
                                while($res = $DB->fetch($rs)){
                                if($res['t'] == 1){
                                    $wztb = 'ni ni-tag';
                                    $onclick = '';
                                }elseif($res['t'] == 2){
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
                                                <span class="mb-0 text-sm"><?php echo $res['bt'];?></span>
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
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">后台余额记录 TOP5</h3>
                            </div>
                            <div class="col text-right">
                                <a href="./admin.php?mod=list_yhye" class="btn btn-sm btn-warning">更多</a>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <?php
                        $sql_htyejl = "uid='{$dg['id']}'";
                        $rs_htyejl = $DB->query("SELECT * FROM 95_htyejl WHERE {$sql_htyejl} order by id desc limit 5");
                        $sl_htyejl= $DB->count("SELECT count(*) from 95_htyejl WHERE {$sql_htyejl}");
                        ?>
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                            <tr>
                                <th scope="col">类型</th>
                                <th scope="col">金额</th>
                                <th scope="col">操作前</th>
                                <th scope="col">操作后</th>
                                <th scope="col">事件</th>
                                <th scope="col">时间</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            while($res_htyejl = $DB->fetch($rs_htyejl)){
                                if ($res_htyejl['t'] == 1){
                                    $bg = 'success';
                                    $bt= '收入';
                                }else{
                                    $bg = 'danger';
                                    $bt= '支出';
                                }
                                ?>
                                <tr>
                                    <td>
                                                <span class="badge badge-dot mr-4">
                                                    <i class="bg-<?php echo $bg;?>"></i><span class="status"><?php echo $bt;?></span>
                                                </span>
                                    </td>
                                    <td>
                                        <span class="text-info" style="font-weight: 600;"><?php echo $res_htyejl['c3'];?></span>
                                    </td>
                                    <td>
                                        <span class="text-hui" style="font-weight: 600;"><?php echo $res_htyejl['c1'];?></span>
                                    </td>
                                    <td>
                                        <span class="text-danger" style="font-weight: 600;"><?php echo $res_htyejl['c2'];?></span>
                                    </td>
                                    <td>
                                        <span class="text-hui"><?php echo $res_htyejl['ms'];?></span>
                                    </td>
                                    <td>
                                        <span class="text-hui"><?php echo format_date(strtotime($res_htyejl['t2']))?></span>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                        <?php
                        if($sl_htyejl <= 0){
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">没有查询到相应记录</span>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">卡密使用记录 TOP5</h3>
                            </div>
                            <div class="col text-right">
                                <a href="./admin.php?mod=list_km" class="btn btn-sm btn-warning">更多</a>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <?php
                        $sql_kmsyjl = "uid='{$dg['id']}' and zt='2'";
                        $rs_kmsyjl = $DB->query("SELECT * FROM 95_km WHERE {$sql_kmsyjl} order by t3 desc limit 5");
                        $sl_kmsyjl= $DB->count("SELECT count(*) from 95_km WHERE {$sql_kmsyjl}");
                        ?>
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                            <tr>
                                <th scope="col">卡密</th>
                                <th scope="col">使用者</th>
                                <th scope="col">时间</th>
                            </tr>
                            </thead>
                            <?php
                            while($res_kmsyjl = $DB->fetch($rs_kmsyjl)){
                                if($res_kmsyjl['dw'] == 1){
                                    $kmlx = dgxm($res_kmsyjl['lx']).' x '.$res_kmsyjl['sc'].'月';
                                }elseif($res_kmsyjl['dw'] == 2){
                                    $kmlx = dgxm($res_kmsyjl['lx']).' x '.$res_kmsyjl['sc'].'年';
                                }elseif($res_kmsyjl['dw'] == 3){
                                    $kmlx = dgxm($res_kmsyjl['lx']).' x 永久';
                                }
                                ?>
                                <tr>
                                    <td>
                                        <div class="checklist-item checklist-item-danger">
                                            <div class="checklist-info">
                                                <h5 class="checklist-title mb-0"><?php echo $res_kmsyjl['km'];?></h5>
                                                <span class="text-hui"><?php echo $kmlx;?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        用户：<span class="text-info" style="font-weight: 600;"><?php echo $res_kmsyjl['syz'];?></span><br>
                                        QQ：<span class="text-danger" style="font-weight: 600;"><?php echo $res_kmsyjl['yzq'];?></span>
                                    </td>
                                    <td>
                                        <span class="text-hui"><?php echo format_date(strtotime($res_kmsyjl['t4']))?></span>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                        <?php
                        if($sl_kmsyjl <= 0){
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">没有查询到相应记录</span>
                            </div>
                            <?php
                        }
                        ?>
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
        document.title = '<?php echo $dg['name']?> - 后台中心';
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
        <title><?php echo $dg['name']?> - 后台中心</title>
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
                                    <h6 class="h2 d-inline-block mb-0">后台中心</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">后台中心</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">后台首页</li>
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
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="h3 mb-0">站点信息</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <p>
                                            <i class="fa fa-tags text-success" style="margin-right: 15px;"></i>站点标识：<span class="text-danger"><?php echo $dg['id']?></span>
                                        </p>
                                        <p>
                                            <i class="fa fa-vcard text-info" style="margin-right: 15px;"></i>站点名称：<span class="text-danger"><?php echo $dg['name']?></span>
                                        </p>
                                        <p>
                                            <?php
                                            if($dg['type'] == 1){
                                                $wzlx = '主站';
                                                $wzlxc = 'danger';
                                            }elseif($dg['type'] == 2){
                                                $wzlx = '普及版主站';
                                                $wzlxc = 'success';
                                            }elseif($dg['type'] == 3){
                                                $wzlx = '专业版主站';
                                                $wzlxc = 'info';
                                            }elseif($dg['type'] == 4){
                                                $wzlx = '尊享版主站';
                                                $wzlxc = 'primary';
                                            }
                                            ?>
                                            <i class="fa fa-diamond text-danger" style="margin-right: 15px;"></i>站点类型：<span class="text-<?php echo $wzlxc?>"><i class="fa fa-trophy"></i> <?php echo $wzlx?></span>
                                            <?php
                                            if($dg['type'] != 1){

                                                ?>
                                                <span style="position: absolute;right: 0px;margin-top: -2px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="htsj_tcc()">升级主站</button>
                                            </span>
                                                <?php
                                            }
                                            ?>
                                        </p>
                                        <p>
                                             <i class="fa fa-money text-primary" style="margin-right: 15px;"></i>后台余额：<span class="text-danger" style="font-weight: 600;"><?php echo $dg['price']?></span> 元
                                            </br><span style="position: absolute;right: 0px;margin-top: 20px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="htcz_tcc('<?php echo $chaoji['qq_zf']?>','<?php echo $chaoji['wx_zf']?>','<?php echo $chaoji['zfb_zf']?>')">充值</button>
                                                 </span>
                                                  <span style="position: absolute;right: 0px;margin-top: -20px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="httx_tcc('<?php echo $chaoji['tx_zd']?>','<?php echo $chaoji['tx_sxf']?>')">提现</button>
                                            </span>
                                        <p style="margin-bottom: 0rem;">
                                            <?php
                                            $rs2=$DB->query("SELECT * FROM 95_htyejl where uid='{$dg['id']}' and t='2'");
                                            $price3=0;
                                            while($res2 = $DB->fetch($rs2)){
                                                $price3+=$res2['c3'];
                                            }
                                            ?>
                                            <i class="fa fa-gg text-warning" style="margin-right: 15px;"></i>累计消费：<span class="text-danger" style="font-weight: 600;"><?php echo number_format($price3,2,".","");?></span> 元
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                    <p>
                                          <i class="fa fa-chain-broken text-info" style="margin-right: 15px;"></i>站点域名：<span class="text-danger"><?php echo $dg['u1']?></span>
                                        <span style="position: absolute;right: 0px;margin-top: -2px;">
                                                 <button type="button" class="btn btn-outline-primary btn-sm" onclick="ymxg_tcc()">修改</button>
                                        </span></br>
                                        <i class="fa fa-chain-broken text-info" style="margin-right: 15px;"></i>备用域名：<span class="text-danger"><?php echo $dg['u2']?></span>
                                        </span>
                                    </p>
                                    <p>
                                        <i class="fa fa-clock-o text-danger" style="margin-right: 15px;"></i>创建时间：<span class="text-success"><?php echo $dg['t2']?></span>
                                    </p>
                                             <p>
                             <i class="fa fa-vcard text-info" style="margin-right: 15px;"></i>对接申请：</span>
                                        <a class="btn btn-sm btn-primary" href="http://qm.qq.com/cgi-bin/qm/qr?_wv=1027&k=KxKDRtx1ZVTFnsilER3BtUCB8u9YFRD7&authKey=FHMCPgA0VNo0Jh4IchIkQ7Qp2xKaKz68ofFOJFX%2FYMvKicpOzdSsCnYzM3M%2BZlzV&noverify=0&group_code=865864511">申请对接码</a>
                                    </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="h3 mb-0">后台公告</h5>
                            </div>
                            <div class="card-body" style="padding: 0rem;height: 247px;overflow: hidden;overflow-y: scroll;border-radius: .375rem;">
                                <div class="list-group list-group-flush">
                                    <?php
                                    $sql = "zt='1'";
                                    $rs = $DB->query("SELECT * FROM 95_admin_new WHERE {$sql} order by px desc");
                                    $ggsl= $DB->count("SELECT count(*) from 95_admin_new WHERE {$sql}");
                                    if ($ggsl <= 0){
                                        ?>
                                        <div class="text-center">
                                            <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                            <span class="text-muted">还未发布后台公告</span><br>
                                        </div>
                                        <?php
                                    }else{
                                        while($res = $DB->fetch($rs)){
                                            if($res['t'] == 1){
                                                $wztb = 'ni ni-tag';
                                                $onclick = '';
                                            }elseif($res['t'] == 2){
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
                                                                <span class="mb-0 text-sm"><?php echo $res['bt'];?></span>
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
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header border-0">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="mb-0">后台余额记录 TOP5</h3>
                                    </div>
                                    <div class="col text-right">
                                        <a href="./admin.php?mod=list_yhye" class="btn btn-sm btn-warning">更多</a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <?php
                                $sql_htyejl = "uid='{$dg['id']}'";
                                $rs_htyejl = $DB->query("SELECT * FROM 95_htyejl WHERE {$sql_htyejl} order by id desc limit 5");
                                $sl_htyejl= $DB->count("SELECT count(*) from 95_htyejl WHERE {$sql_htyejl}");
                                ?>
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">类型</th>
                                        <th scope="col">金额</th>
                                        <th scope="col">操作前</th>
                                        <th scope="col">操作后</th>
                                        <th scope="col">事件</th>
                                        <th scope="col">时间</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    while($res_htyejl = $DB->fetch($rs_htyejl)){
                                        if ($res_htyejl['t'] == 1){
                                            $bg = 'success';
                                            $bt= '收入';
                                        }else{
                                            $bg = 'danger';
                                            $bt= '支出';
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <span class="badge badge-dot mr-4">
                                                    <i class="bg-<?php echo $bg;?>"></i><span class="status"><?php echo $bt;?></span>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-info" style="font-weight: 600;"><?php echo $res_htyejl['c3'];?></span>
                                            </td>
                                            <td>
                                                <span class="text-hui" style="font-weight: 600;"><?php echo $res_htyejl['c1'];?></span>
                                            </td>
                                            <td>
                                                <span class="text-danger" style="font-weight: 600;"><?php echo $res_htyejl['c2'];?></span>
                                            </td>
                                            <td>
                                                <span class="text-hui"><?php echo $res_htyejl['ms'];?></span>
                                            </td>
                                            <td>
                                                <span class="text-hui"><?php echo format_date(strtotime($res_htyejl['t2']))?></span>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                                <?php
                                if($sl_htyejl <= 0){
                                    ?>
                                    <div class="card-body text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class=" text-muted">没有查询到相应记录</span>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header border-0">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="mb-0">卡密使用记录 TOP5</h3>
                                    </div>
                                    <div class="col text-right">
                                        <a href="./admin.php?mod=list_km" class="btn btn-sm btn-warning">更多</a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <?php
                                $sql_kmsyjl = "uid='{$dg['id']}' and zt='2'";
                                $rs_kmsyjl = $DB->query("SELECT * FROM 95_km WHERE {$sql_kmsyjl} order by t3 desc limit 5");
                                $sl_kmsyjl= $DB->count("SELECT count(*) from 95_km WHERE {$sql_kmsyjl}");
                                ?>
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light">
                                    <tr>
                                        <th scope="col">卡密</th>
                                        <th scope="col">使用者</th>
                                        <th scope="col">时间</th>
                                    </tr>
                                    </thead>
                                    <?php
                                    while($res_kmsyjl = $DB->fetch($rs_kmsyjl)){
                                        if($res_kmsyjl['dw'] == 1){
                                            $kmlx = dgxm($res_kmsyjl['lx']).' x '.$res_kmsyjl['sc'].'月';
                                        }elseif($res_kmsyjl['dw'] == 2){
                                            $kmlx = dgxm($res_kmsyjl['lx']).' x '.$res_kmsyjl['sc'].'年';
                                        }elseif($res_kmsyjl['dw'] == 3){
                                            $kmlx = dgxm($res_kmsyjl['lx']).' x 永久';
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="checklist-item checklist-item-danger">
                                                    <div class="checklist-info">
                                                        <h5 class="checklist-title mb-0"><?php echo $res_kmsyjl['km'];?></h5>
                                                        <span class="text-hui"><?php echo $kmlx;?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                用户：<span class="text-info" style="font-weight: 600;"><?php echo $res_kmsyjl['syz'];?></span><br>
                                                QQ：<span class="text-danger" style="font-weight: 600;"><?php echo $res_kmsyjl['yzq'];?></span>
                                            </td>
                                            <td>
                                                <span class="text-hui"><?php echo format_date(strtotime($res_kmsyjl['t4']))?></span>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </table>
                                <?php
                                if($sl_kmsyjl <= 0){
                                    ?>
                                    <div class="card-body text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class=" text-muted">没有查询到相应记录</span>
                                    </div>
                                    <?php
                                }
                                ?>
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