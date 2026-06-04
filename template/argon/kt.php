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
                                <h6 class="h2 d-inline-block mb-0">充值功能</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">充值功能</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">开通代理</li>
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
                            <h3 class="mb-0">开通代理</h3>
                        </div>
                        <?php
                        if($dg['daili'] == 1){
                            ?>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="alert alert-warning fade show" role="alert">
                                        <span class="alert-text">开通代理可以低价生成代练下单卡密，如果有大量QQ需要代练，推荐开通代理后，使用代理卡密下单可获得大幅度的优惠，同时你也可以将代练卡密售卖给他人赚取丰厚利润。</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">请选择需要开通的代理等级</label>
                                    <div class="row">
<!--                                        <div class="col-lg-12">-->
<!--                                            <div class="custom-control custom-radio">-->
<!--                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="dljg(1)">-->
<!--                                                <label class="custom-control-label text-primary" for="customRadio1">青铜代理</label>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="col-lg-12">-->
<!--                                            <div class="custom-control custom-radio">-->
<!--                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="dljg(2)">-->
<!--                                                <label class="custom-control-label text-danger" for="customRadio2">白银代理</label>-->
<!--                                            </div>-->
<!--                                        </div>-->
                                        <div class="col-lg-12">
                                            <div class="custom-control custom-radio">
                                                <input name="custom-radio-1" class="custom-control-input" id="customRadio3" checked="" type="radio" value="3"  onclick="dljg(3)">
                                                <label class="custom-control-label text-success" for="customRadio3">平台代理</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <span>代理开通价格：</span>
                                    <span class="text-warning font-weight-600" id="dljg">0.00</span>
                                </div>
                                <button type="button" class="btn btn-primary btn-lg btn-block" onclick="ktdl()">开 通 代 理</button>
                            </div>
                            <?php
                        }else{
                            ?>
                            <div class="card-body text-center">
                                <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <span class=" text-muted">暂时不能开通代理，通道已关闭</span>
                            </div>
                            <?php
                        }
                        ?>

                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordion" id="accordionExample">
<!--                        <div class="card">-->
<!--                            <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">-->
<!--                                <h5 class="mb-0">青铜代理提卡价格</h5>-->
<!--                            </div>-->
<!--                            <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">-->
<!--                                <div class="table-responsive">-->
<!--                                    <table class="table align-items-center table-flush">-->
<!--                                        <thead class="thead-light">-->
<!--                                        <tr>-->
<!--                                            <th scope="col">项目</th>-->
<!--                                            <th scope="col">1个月</th>-->
<!--                                            <th scope="col">3个月</th>-->
<!--                                            <th scope="col">12个月</th>-->
<!--                                            <th scope="col">永久</th>-->
<!--                                        </tr>-->
<!--                                        </thead>-->
<!--                                        <tbody class="list">-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">豪华全套</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">等级套装</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到套装</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到扩展</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">扩展套装</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">单项</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        </tbody>-->
<!--                                    </table>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="card">-->
<!--                            <div class="card-header" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">-->
<!--                                <h5 class="mb-0">白银代理提卡价格</h5>-->
<!--                            </div>-->
<!--                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">-->
<!--                                <div class="table-responsive">-->
<!--                                    <table class="table align-items-center table-flush">-->
<!--                                        <thead class="thead-light">-->
<!--                                        <tr>-->
<!--                                            <th scope="col">项目</th>-->
<!--                                            <th scope="col">1个月</th>-->
<!--                                            <th scope="col">3个月</th>-->
<!--                                            <th scope="col">12个月</th>-->
<!--                                            <th scope="col">永久</th>-->
<!--                                        </tr>-->
<!--                                        </thead>-->
<!--                                        <tbody class="list">-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">豪华全套</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">等级套装</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到套装</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到扩展</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">扩展套装</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">单项</span>-->
<!--                                            </span>-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                            <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        </tbody>-->
<!--                                    </table>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
                        <div class="card">
                            <div class="card-header" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                <h5 class="mb-0">平台代理提卡价格</h5>
                            </div>
                            <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordionExample">
                                <div class="table-responsive">
                                    <table class="table align-items-center table-flush">
                                        <thead class="thead-light">
                                        <tr>
                                            <th scope="col">项目</th>
                                            <th scope="col">1个月</th>
                                            <th scope="col">3个月</th>
                                            <th scope="col">12个月</th>
                                            <th scope="col">永久</th>
                                        </tr>
                                        </thead>
                                        <tbody class="list">
                                        <tr>
                                            <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">豪华全套</span>
                                            </span>
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',1,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',3,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',1,'n');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',1,'yj');
                                                ?>
                                            </span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">等级套装</span>
                                            </span>
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',1,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',3,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',1,'n');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',1,'yj');
                                                ?>
                                            </span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">签到套装</span>
                                            </span>
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',1,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',3,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',1,'n');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',1,'yj');
                                                ?>
                                            </span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">签到扩展</span>
                                            </span>
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',1,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',3,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',1,'n');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',1,'yj');
                                                ?>
                                            </span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">扩展套装</span>
                                            </span>
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',1,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',3,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',1,'n');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',1,'yj');
                                                ?>
                                            </span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">单项</span>
                                            </span>
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',1,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',3,'y');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',1,'n');
                                                ?>
                                            </span> 元
                                            </td>
                                            <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',1,'yj');
                                                ?>
                                            </span> 元
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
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
        document.title = '<?php echo $dg['name']?> - 开通代理';
        <?php
        if($dg['daili'] == 1){
        ?>
        $(function(){
            dljg(3);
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
        <title><?php echo $dg['name']?> - 开通代理</title>
        <?php include("./template/argon/link.php");?>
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
                                            <li class="breadcrumb-item active" aria-current="page">开通代理</li>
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
                                <h3 class="mb-0">开通代理</h3>
                            </div>
                            <?php
                            if($dg['daili'] == 1){
                                ?>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="alert alert-warning fade show" role="alert">
                                            <span class="alert-text">开通代理可以低价生成代练下单卡密，如果有大量QQ需要代练，推荐开通代理后，使用代理卡密下单可获得大幅度的优惠，同时你也可以将代练卡密售卖给他人赚取丰厚利润。</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-control-label">请选择需要开通的代理等级</label>
                                        <div class="row">
<!--                                            <div class="col-lg-12">-->
<!--                                                <div class="custom-control custom-radio">-->
<!--                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio1" checked="" type="radio" value="1" onclick="dljg(1)">-->
<!--                                                    <label class="custom-control-label text-primary" for="customRadio1">青铜代理</label>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                            <div class="col-lg-12">-->
<!--                                                <div class="custom-control custom-radio">-->
<!--                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio2" type="radio" value="2" onclick="dljg(2)">-->
<!--                                                    <label class="custom-control-label text-danger" for="customRadio2">白银代理</label>-->
<!--                                                </div>-->
<!--                                            </div>-->
                                            <div class="col-lg-12">
                                                <div class="custom-control custom-radio">
                                                    <input name="custom-radio-1" class="custom-control-input" id="customRadio3" checked="" type="radio" value="3"  onclick="dljg(3)">
                                                    <label class="custom-control-label text-success" for="customRadio3">平台代理</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <span>代理开通价格：</span>
                                        <span class="text-warning font-weight-600" id="dljg">0.00</span>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="ktdl()">开 通 代 理</button>
                                </div>
                                <?php
                            }else{
                                ?>
                                <div class="card-body text-center">
                                    <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                    <span class=" text-muted">暂时不能开通代理，通道已关闭</span>
                                </div>
                                <?php
                            }
                            ?>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="accordion" id="accordionExample">
<!--                            <div class="card">-->
<!--                                <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">-->
<!--                                    <h5 class="mb-0">青铜代理提卡价格</h5>-->
<!--                                </div>-->
<!--                                <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">-->
<!--                                    <div class="table-responsive">-->
<!--                                        <table class="table align-items-center table-flush">-->
<!--                                            <thead class="thead-light">-->
<!--                                            <tr>-->
<!--                                                <th scope="col">项目</th>-->
<!--                                                <th scope="col">1个月</th>-->
<!--                                                <th scope="col">3个月</th>-->
<!--                                                <th scope="col">12个月</th>-->
<!--                                                <th scope="col">永久</th>-->
<!--                                            </tr>-->
<!--                                            </thead>-->
<!--                                            <tbody class="list">-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">豪华全套</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'ut',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">等级套装</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dt',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到套装</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'kz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到扩展</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'tz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">扩展套装</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'zl',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">单项</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(2,'dx',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            </tbody>-->
<!--                                        </table>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="card">-->
<!--                                <div class="card-header" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">-->
<!--                                    <h5 class="mb-0">白银代理提卡价格</h5>-->
<!--                                </div>-->
<!--                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">-->
<!--                                    <div class="table-responsive">-->
<!--                                        <table class="table align-items-center table-flush">-->
<!--                                            <thead class="thead-light">-->
<!--                                            <tr>-->
<!--                                                <th scope="col">项目</th>-->
<!--                                                <th scope="col">1个月</th>-->
<!--                                                <th scope="col">3个月</th>-->
<!--                                                <th scope="col">12个月</th>-->
<!--                                                <th scope="col">永久</th>-->
<!--                                            </tr>-->
<!--                                            </thead>-->
<!--                                            <tbody class="list">-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">豪华全套</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'ut',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">等级套装</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dt',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到套装</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'kz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">签到扩展</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'tz',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">扩展套装</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'zl',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td>-->
<!--                                            <span class="badge badge-dot mr-4">-->
<!--                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>-->
<!--                                                <span class="status">单项</span>-->
<!--                                            </span>-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',1,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',3,'y');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',1,'n');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                                <td class="budget">-->
<!--                                            <span class="text-muted">-->
<!--                                                --><?php
//                                                echo dlcbjg(3,'dx',1,'yj');
//                                                ?>
<!--                                            </span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            </tbody>-->
<!--                                        </table>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
                            <div class="card">
                                <div class="card-header" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                    <h5 class="mb-0">平台代理提卡价格</h5>
                                </div>
                                <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordionExample">
                                    <div class="table-responsive">
                                        <table class="table align-items-center table-flush">
                                            <thead class="thead-light">
                                            <tr>
                                                <th scope="col">项目</th>
                                                <th scope="col">1个月</th>
                                                <th scope="col">3个月</th>
                                                <th scope="col">12个月</th>
                                                <th scope="col">永久</th>
                                            </tr>
                                            </thead>
                                            <tbody class="list">
                                            <tr>
                                                <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">豪华全套</span>
                                            </span>
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',1,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',3,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',1,'n');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'ut',1,'yj');
                                                ?>
                                            </span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">等级套装</span>
                                            </span>
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',1,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',3,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',1,'n');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dt',1,'yj');
                                                ?>
                                            </span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">签到套装</span>
                                            </span>
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',1,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',3,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',1,'n');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'kz',1,'yj');
                                                ?>
                                            </span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">签到扩展</span>
                                            </span>
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',1,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',3,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',1,'n');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'tz',1,'yj');
                                                ?>
                                            </span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">扩展套装</span>
                                            </span>
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',1,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',3,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',1,'n');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'zl',1,'yj');
                                                ?>
                                            </span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                            <span class="badge badge-dot mr-4">
                                                <i class="ni ni-tag text-info" style="height: 0.9rem;width: 0.6rem;"></i>
                                                <span class="status">单项</span>
                                            </span>
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',1,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',3,'y');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',1,'n');
                                                ?>
                                            </span> 元
                                                </td>
                                                <td class="budget">
                                            <span class="text-muted">
                                                <?php
                                                echo dlcbjg(4,'dx',1,'yj');
                                                ?>
                                            </span> 元
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
        if($dg['daili'] == 1){
        ?>
        $(function(){
            dljg(3);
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