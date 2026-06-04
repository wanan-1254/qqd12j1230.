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
                                        <li class="breadcrumb-item active" aria-current="page">代理提卡价格</li>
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
                                    <h3 class="mb-0">代理提卡价格</h3>
                                </div>
                                <div class="col text-right">
                                    <button onclick="htsetdltk()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
<!--                                <div class="col-md-4">-->
<!--                                    <div class="form-group" style="margin-bottom:0;">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">青铜代理</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="dl_qt_cb" placeholder="请输入青铜代理开通价格" value="--><?php //echo $dg['dl_qt_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">倍</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-md-4">-->
<!--                                    <div class="form-group" style="margin-bottom:0;">-->
<!--                                        <div class="input-group">-->
<!--                                            <div class="input-group-prepend">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">白银代理</font></font></span>-->
<!--                                            </div>-->
<!--                                            <input type="text" class="form-control" id="dl_by_cb" placeholder="请输入白银代理开通价格" value="--><?php //echo $dg['dl_by_cb']?><!--">-->
<!--                                            <div class="input-group-append">-->
<!--                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">倍</font></font></span>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
                                <div class="col-md-12">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">钻石代理</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dl_zs_cb"  placeholder="请输入钻石代理开通价格" value="<?php echo $dg['dl_zs_cb']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">倍</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
<!--                        <div class="col-lg-4">-->
<!--                            <div class="card">-->
<!--                                <div class="card-header border-0">-->
<!--                                    <div class="row align-items-center">-->
<!--                                        <div class="col">-->
<!--                                            <h3 class="mb-0">青铜代理提卡价格</h3>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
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
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">豪华全套</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(2,'ut',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'ut',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',1,'y'),dlcbjg(2,'ut',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(2,'ut',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'ut',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',3,'y'),dlcbjg(2,'ut',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'ut',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'ut',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',1,'n'),dlcbjg(2,'ut',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'ut',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'ut',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',1,'yj'),dlcbjg(2,'ut',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">等级套装</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(2,'dt',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dt',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',1,'y'),dlcbjg(2,'dt',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(2,'dt',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dt',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',3,'y'),dlcbjg(2,'dt',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'dt',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dt',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',1,'n'),dlcbjg(2,'dt',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'dt',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dt',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',1,'yj'),dlcbjg(2,'dt',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">签到套装</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(2,'kz',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'kz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',1,'y'),dlcbjg(2,'kz',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(2,'kz',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'kz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',3,'y'),dlcbjg(2,'kz',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'kz',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'kz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',1,'n'),dlcbjg(2,'kz',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'kz',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'kz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',1,'yj'),dlcbjg(2,'kz',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">签到扩展</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(2,'tz',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'tz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',1,'y'),dlcbjg(2,'tz',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(2,'tz',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'tz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',3,'y'),dlcbjg(2,'tz',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'tz',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'tz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',1,'n'),dlcbjg(2,'tz',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'tz',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'tz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',1,'yj'),dlcbjg(2,'tz',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">扩展套装</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(2,'zl',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'zl',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',1,'y'),dlcbjg(2,'zl',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(2,'zl',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'zl',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',3,'y'),dlcbjg(2,'zl',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'zl',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'zl',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',1,'n'),dlcbjg(2,'zl',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'zl',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'zl',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',1,'yj'),dlcbjg(2,'zl',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">单 项</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(2,'dx',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dx',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',1,'y'),dlcbjg(2,'dx',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(2,'dx',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dx',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',3,'y'),dlcbjg(2,'dx',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'dx',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dx',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',1,'n'),dlcbjg(2,'dx',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'dx',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(2,'dx',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',1,'yj'),dlcbjg(2,'dx',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        </tbody>-->
<!--                                    </table>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="col-lg-4">-->
<!--                            <div class="card">-->
<!--                                <div class="card-header border-0">-->
<!--                                    <div class="row align-items-center">-->
<!--                                        <div class="col">-->
<!--                                            <h3 class="mb-0">白银代理提卡价格</h3>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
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
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">豪华全套</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(3,'ut',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'ut',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',1,'y'),dlcbjg(3,'ut',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(3,'ut',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'ut',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',3,'y'),dlcbjg(3,'ut',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'ut',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'ut',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',1,'n'),dlcbjg(3,'ut',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'ut',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'ut',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',1,'yj'),dlcbjg(3,'ut',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">等级套装</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(3,'dt',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dt',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',1,'y'),dlcbjg(3,'dt',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(3,'dt',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dt',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',3,'y'),dlcbjg(3,'dt',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'dt',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dt',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',1,'n'),dlcbjg(3,'dt',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'dt',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dt',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',1,'yj'),dlcbjg(3,'dt',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">签到套装</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(3,'kz',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'kz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',1,'y'),dlcbjg(3,'kz',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(3,'kz',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'kz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',3,'y'),dlcbjg(3,'kz',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'kz',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'kz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',1,'n'),dlcbjg(3,'kz',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'kz',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'kz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',1,'yj'),dlcbjg(3,'kz',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">签到扩展</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(3,'tz',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'tz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',1,'y'),dlcbjg(3,'tz',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(3,'tz',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'tz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',3,'y'),dlcbjg(3,'tz',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'tz',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'tz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',1,'n'),dlcbjg(3,'tz',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'tz',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'tz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',1,'yj'),dlcbjg(3,'tz',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">扩展套装</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(3,'zl',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'zl',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',1,'y'),dlcbjg(3,'zl',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(3,'zl',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'zl',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',3,'y'),dlcbjg(3,'zl',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'zl',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'zl',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',1,'n'),dlcbjg(3,'zl',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'zl',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'zl',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',1,'yj'),dlcbjg(3,'zl',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        <tr>-->
<!--                                            <td style="padding-right: 0rem;">-->
<!--                                                <span class="text-primary" style="font-weight: 600;">单 项</span>-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-success">--><?php //echo dlcbjg(3,'dx',1,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dx',1,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',1,'y'),dlcbjg(3,'dx',1,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-info">--><?php //echo dlcbjg(3,'dx',3,'y');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dx',3,'y',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',3,'y'),dlcbjg(3,'dx',3,'y',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'dx',1,'n');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dx',1,'n',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',1,'n'),dlcbjg(3,'dx',1,'n',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'dx',1,'yj');?><!--</span> 元<br>-->
<!--                                                成本：<span>--><?php //echo dlcbjg(3,'dx',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',1,'yj'),dlcbjg(3,'dx',1,'yj',2),2);?><!--</span> 元-->
<!--                                            </td>-->
<!--                                        </tr>-->
<!--                                        </tbody>-->
<!--                                    </table>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header border-0">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="mb-0">钻石代理提卡价格</h3>
                                        </div>
                                    </div>
                                </div>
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
                                            <td style="padding-right: 0rem;">
                                                <span class="text-primary" style="font-weight: 600;">豪华全套</span>
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-success"><?php echo dlcbjg(4,'ut',1,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'ut',1,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'ut',1,'y'),dlcbjg(4,'ut',1,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-info"><?php echo dlcbjg(4,'ut',3,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'ut',3,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'ut',3,'y'),dlcbjg(4,'ut',3,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-warning"><?php echo dlcbjg(4,'ut',1,'n');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'ut',1,'n',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'ut',1,'n'),dlcbjg(4,'ut',1,'n',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-danger"><?php echo dlcbjg(4,'ut',1,'yj');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'ut',1,'yj',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'ut',1,'yj'),dlcbjg(4,'ut',1,'yj',2),2);?></span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-right: 0rem;">
                                                <span class="text-primary" style="font-weight: 600;">等级套装</span>
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-success"><?php echo dlcbjg(4,'dt',1,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dt',1,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dt',1,'y'),dlcbjg(4,'dt',1,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-info"><?php echo dlcbjg(4,'dt',3,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dt',3,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dt',3,'y'),dlcbjg(4,'dt',3,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-warning"><?php echo dlcbjg(4,'dt',1,'n');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dt',1,'n',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dt',1,'n'),dlcbjg(4,'dt',1,'n',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-danger"><?php echo dlcbjg(4,'dt',1,'yj');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dt',1,'yj',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dt',1,'yj'),dlcbjg(4,'dt',1,'yj',2),2);?></span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-right: 0rem;">
                                                <span class="text-primary" style="font-weight: 600;">签到套装</span>
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-success"><?php echo dlcbjg(4,'kz',1,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'kz',1,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'kz',1,'y'),dlcbjg(4,'kz',1,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-info"><?php echo dlcbjg(4,'kz',3,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'kz',3,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'kz',3,'y'),dlcbjg(4,'kz',3,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-warning"><?php echo dlcbjg(4,'kz',1,'n');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'kz',1,'n',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'kz',1,'n'),dlcbjg(4,'kz',1,'n',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-danger"><?php echo dlcbjg(4,'kz',1,'yj');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'kz',1,'yj',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'kz',1,'yj'),dlcbjg(4,'kz',1,'yj',2),2);?></span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-right: 0rem;">
                                                <span class="text-primary" style="font-weight: 600;">签到扩展</span>
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-success"><?php echo dlcbjg(4,'tz',1,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'tz',1,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'tz',1,'y'),dlcbjg(4,'tz',1,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-info"><?php echo dlcbjg(4,'tz',3,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'tz',3,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'tz',3,'y'),dlcbjg(4,'tz',3,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-warning"><?php echo dlcbjg(4,'tz',1,'n');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'tz',1,'n',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'tz',1,'n'),dlcbjg(4,'tz',1,'n',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-danger"><?php echo dlcbjg(4,'tz',1,'yj');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'tz',1,'yj',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'tz',1,'yj'),dlcbjg(4,'tz',1,'yj',2),2);?></span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-right: 0rem;">
                                                <span class="text-primary" style="font-weight: 600;">扩展套装</span>
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-success"><?php echo dlcbjg(4,'zl',1,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'zl',1,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'zl',1,'y'),dlcbjg(4,'zl',1,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-info"><?php echo dlcbjg(4,'zl',3,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'zl',3,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'zl',3,'y'),dlcbjg(4,'zl',3,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-warning"><?php echo dlcbjg(4,'zl',1,'n');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'zl',1,'n',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'zl',1,'n'),dlcbjg(4,'zl',1,'n',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-danger"><?php echo dlcbjg(4,'zl',1,'yj');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'zl',1,'yj',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'zl',1,'yj'),dlcbjg(4,'zl',1,'yj',2),2);?></span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding-right: 0rem;">
                                                <span class="text-primary" style="font-weight: 600;">单 项</span>
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-success"><?php echo dlcbjg(4,'dx',1,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dx',1,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dx',1,'y'),dlcbjg(4,'dx',1,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-info"><?php echo dlcbjg(4,'dx',3,'y');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dx',3,'y',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dx',3,'y'),dlcbjg(4,'dx',3,'y',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-warning"><?php echo dlcbjg(4,'dx',1,'n');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dx',1,'n',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dx',1,'n'),dlcbjg(4,'dx',1,'n',2),2);?></span> 元
                                            </td>
                                            <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                提卡：<span class="text-danger"><?php echo dlcbjg(4,'dx',1,'yj');?></span> 元<br>
                                                成本：<span><?php echo dlcbjg(4,'dx',1,'yj',2);?></span> 元<br>
                                                利润：<span><?php echo bcsub(dlcbjg(4,'dx',1,'yj'),dlcbjg(4,'dx',1,'yj',2),2);?></span> 元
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
        document.title = '<?php echo $dg['name']?> - 代理提卡价格';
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
        <title><?php echo $dg['name']?> - 代理提卡价格</title>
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
                                            <li class="breadcrumb-item active" aria-current="page">代理提卡价格</li>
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
                                        <h3 class="mb-0">代理提卡价格</h3>
                                    </div>
                                    <div class="col text-right">
                                        <button onclick="htsetdltk()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
<!--                                    <div class="col-md-4">-->
<!--                                        <div class="form-group" style="margin-bottom:0;">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">青铜代理</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="dl_qt_cb" placeholder="请输入青铜代理开通价格" value="--><?php //echo $dg['dl_qt_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">倍</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                    <div class="col-md-4">-->
<!--                                        <div class="form-group" style="margin-bottom:0;">-->
<!--                                            <div class="input-group">-->
<!--                                                <div class="input-group-prepend">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">白银代理</font></font></span>-->
<!--                                                </div>-->
<!--                                                <input type="text" class="form-control" id="dl_by_cb" placeholder="请输入白银代理开通价格" value="--><?php //echo $dg['dl_by_cb']?><!--">-->
<!--                                                <div class="input-group-append">-->
<!--                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">倍</font></font></span>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
                                    <div class="col-md-12">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">钻石代理</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dl_zs_cb"  placeholder="请输入钻石代理开通价格" value="<?php echo $dg['dl_zs_cb']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">倍</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
<!--                            <div class="col-lg-4">-->
<!--                                <div class="card">-->
<!--                                    <div class="card-header border-0">-->
<!--                                        <div class="row align-items-center">-->
<!--                                            <div class="col">-->
<!--                                                <h3 class="mb-0">青铜代理提卡价格</h3>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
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
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">豪华全套</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(2,'ut',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'ut',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',1,'y'),dlcbjg(2,'ut',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(2,'ut',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'ut',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',3,'y'),dlcbjg(2,'ut',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'ut',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'ut',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',1,'n'),dlcbjg(2,'ut',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'ut',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'ut',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'ut',1,'yj'),dlcbjg(2,'ut',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">等级套装</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(2,'dt',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dt',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',1,'y'),dlcbjg(2,'dt',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(2,'dt',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dt',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',3,'y'),dlcbjg(2,'dt',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'dt',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dt',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',1,'n'),dlcbjg(2,'dt',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'dt',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dt',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dt',1,'yj'),dlcbjg(2,'dt',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">签到套装</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(2,'kz',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'kz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',1,'y'),dlcbjg(2,'kz',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(2,'kz',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'kz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',3,'y'),dlcbjg(2,'kz',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'kz',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'kz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',1,'n'),dlcbjg(2,'kz',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'kz',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'kz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'kz',1,'yj'),dlcbjg(2,'kz',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">签到扩展</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(2,'tz',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'tz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',1,'y'),dlcbjg(2,'tz',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(2,'tz',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'tz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',3,'y'),dlcbjg(2,'tz',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'tz',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'tz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',1,'n'),dlcbjg(2,'tz',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'tz',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'tz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'tz',1,'yj'),dlcbjg(2,'tz',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">扩展套装</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(2,'zl',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'zl',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',1,'y'),dlcbjg(2,'zl',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(2,'zl',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'zl',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',3,'y'),dlcbjg(2,'zl',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'zl',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'zl',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',1,'n'),dlcbjg(2,'zl',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'zl',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'zl',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'zl',1,'yj'),dlcbjg(2,'zl',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">单 项</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(2,'dx',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dx',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',1,'y'),dlcbjg(2,'dx',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(2,'dx',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dx',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',3,'y'),dlcbjg(2,'dx',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(2,'dx',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dx',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',1,'n'),dlcbjg(2,'dx',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(2,'dx',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(2,'dx',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(2,'dx',1,'yj'),dlcbjg(2,'dx',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            </tbody>-->
<!--                                        </table>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="col-lg-4">-->
<!--                                <div class="card">-->
<!--                                    <div class="card-header border-0">-->
<!--                                        <div class="row align-items-center">-->
<!--                                            <div class="col">-->
<!--                                                <h3 class="mb-0">白银代理提卡价格</h3>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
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
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">豪华全套</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(3,'ut',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'ut',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',1,'y'),dlcbjg(3,'ut',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(3,'ut',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'ut',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',3,'y'),dlcbjg(3,'ut',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'ut',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'ut',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',1,'n'),dlcbjg(3,'ut',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'ut',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'ut',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'ut',1,'yj'),dlcbjg(3,'ut',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">等级套装</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(3,'dt',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dt',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',1,'y'),dlcbjg(3,'dt',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(3,'dt',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dt',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',3,'y'),dlcbjg(3,'dt',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'dt',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dt',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',1,'n'),dlcbjg(3,'dt',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'dt',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dt',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dt',1,'yj'),dlcbjg(3,'dt',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">签到套装</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(3,'kz',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'kz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',1,'y'),dlcbjg(3,'kz',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(3,'kz',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'kz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',3,'y'),dlcbjg(3,'kz',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'kz',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'kz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',1,'n'),dlcbjg(3,'kz',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'kz',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'kz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'kz',1,'yj'),dlcbjg(3,'kz',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">签到扩展</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(3,'tz',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'tz',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',1,'y'),dlcbjg(3,'tz',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(3,'tz',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'tz',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',3,'y'),dlcbjg(3,'tz',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'tz',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'tz',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',1,'n'),dlcbjg(3,'tz',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'tz',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'tz',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'tz',1,'yj'),dlcbjg(3,'tz',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">扩展套装</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(3,'zl',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'zl',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',1,'y'),dlcbjg(3,'zl',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(3,'zl',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'zl',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',3,'y'),dlcbjg(3,'zl',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'zl',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'zl',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',1,'n'),dlcbjg(3,'zl',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'zl',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'zl',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'zl',1,'yj'),dlcbjg(3,'zl',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            <tr>-->
<!--                                                <td style="padding-right: 0rem;">-->
<!--                                                    <span class="text-primary" style="font-weight: 600;">单 项</span>-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-success">--><?php //echo dlcbjg(3,'dx',1,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dx',1,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',1,'y'),dlcbjg(3,'dx',1,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-info">--><?php //echo dlcbjg(3,'dx',3,'y');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dx',3,'y',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',3,'y'),dlcbjg(3,'dx',3,'y',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-warning">--><?php //echo dlcbjg(3,'dx',1,'n');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dx',1,'n',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',1,'n'),dlcbjg(3,'dx',1,'n',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">-->
<!--                                                    提卡：<span class="text-danger">--><?php //echo dlcbjg(3,'dx',1,'yj');?><!--</span> 元<br>-->
<!--                                                    成本：<span>--><?php //echo dlcbjg(3,'dx',1,'yj',2);?><!--</span> 元<br>-->
<!--                                                    利润：<span>--><?php //echo bcsub(dlcbjg(3,'dx',1,'yj'),dlcbjg(3,'dx',1,'yj',2),2);?><!--</span> 元-->
<!--                                                </td>-->
<!--                                            </tr>-->
<!--                                            </tbody>-->
<!--                                        </table>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header border-0">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h3 class="mb-0">钻石代理提卡价格</h3>
                                            </div>
                                        </div>
                                    </div>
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
                                                <td style="padding-right: 0rem;">
                                                    <span class="text-primary" style="font-weight: 600;">豪华全套</span>
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-success"><?php echo dlcbjg(4,'ut',1,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'ut',1,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'ut',1,'y'),dlcbjg(4,'ut',1,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-info"><?php echo dlcbjg(4,'ut',3,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'ut',3,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'ut',3,'y'),dlcbjg(4,'ut',3,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-warning"><?php echo dlcbjg(4,'ut',1,'n');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'ut',1,'n',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'ut',1,'n'),dlcbjg(4,'ut',1,'n',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-danger"><?php echo dlcbjg(4,'ut',1,'yj');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'ut',1,'yj',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'ut',1,'yj'),dlcbjg(4,'ut',1,'yj',2),2);?></span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-right: 0rem;">
                                                    <span class="text-primary" style="font-weight: 600;">等级套装</span>
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-success"><?php echo dlcbjg(4,'dt',1,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dt',1,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dt',1,'y'),dlcbjg(4,'dt',1,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-info"><?php echo dlcbjg(4,'dt',3,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dt',3,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dt',3,'y'),dlcbjg(4,'dt',3,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-warning"><?php echo dlcbjg(4,'dt',1,'n');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dt',1,'n',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dt',1,'n'),dlcbjg(4,'dt',1,'n',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-danger"><?php echo dlcbjg(4,'dt',1,'yj');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dt',1,'yj',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dt',1,'yj'),dlcbjg(4,'dt',1,'yj',2),2);?></span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-right: 0rem;">
                                                    <span class="text-primary" style="font-weight: 600;">签到套装</span>
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-success"><?php echo dlcbjg(4,'kz',1,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'kz',1,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'kz',1,'y'),dlcbjg(4,'kz',1,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-info"><?php echo dlcbjg(4,'kz',3,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'kz',3,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'kz',3,'y'),dlcbjg(4,'kz',3,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-warning"><?php echo dlcbjg(4,'kz',1,'n');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'kz',1,'n',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'kz',1,'n'),dlcbjg(4,'kz',1,'n',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-danger"><?php echo dlcbjg(4,'kz',1,'yj');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'kz',1,'yj',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'kz',1,'yj'),dlcbjg(4,'kz',1,'yj',2),2);?></span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-right: 0rem;">
                                                    <span class="text-primary" style="font-weight: 600;">签到扩展</span>
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-success"><?php echo dlcbjg(4,'tz',1,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'tz',1,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'tz',1,'y'),dlcbjg(4,'tz',1,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-info"><?php echo dlcbjg(4,'tz',3,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'tz',3,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'tz',3,'y'),dlcbjg(4,'tz',3,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-warning"><?php echo dlcbjg(4,'tz',1,'n');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'tz',1,'n',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'tz',1,'n'),dlcbjg(4,'tz',1,'n',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-danger"><?php echo dlcbjg(4,'tz',1,'yj');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'tz',1,'yj',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'tz',1,'yj'),dlcbjg(4,'tz',1,'yj',2),2);?></span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-right: 0rem;">
                                                    <span class="text-primary" style="font-weight: 600;">扩展套装</span>
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-success"><?php echo dlcbjg(4,'zl',1,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'zl',1,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'zl',1,'y'),dlcbjg(4,'zl',1,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-info"><?php echo dlcbjg(4,'zl',3,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'zl',3,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'zl',3,'y'),dlcbjg(4,'zl',3,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-warning"><?php echo dlcbjg(4,'zl',1,'n');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'zl',1,'n',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'zl',1,'n'),dlcbjg(4,'zl',1,'n',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-danger"><?php echo dlcbjg(4,'zl',1,'yj');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'zl',1,'yj',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'zl',1,'yj'),dlcbjg(4,'zl',1,'yj',2),2);?></span> 元
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-right: 0rem;">
                                                    <span class="text-primary" style="font-weight: 600;">单 项</span>
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-success"><?php echo dlcbjg(4,'dx',1,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dx',1,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dx',1,'y'),dlcbjg(4,'dx',1,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-info"><?php echo dlcbjg(4,'dx',3,'y');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dx',3,'y',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dx',3,'y'),dlcbjg(4,'dx',3,'y',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-warning"><?php echo dlcbjg(4,'dx',1,'n');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dx',1,'n',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dx',1,'n'),dlcbjg(4,'dx',1,'n',2),2);?></span> 元
                                                </td>
                                                <td class="text-hui text-sms" style="padding-right: 0rem;padding-left: 0rem;">
                                                    提卡：<span class="text-danger"><?php echo dlcbjg(4,'dx',1,'yj');?></span> 元<br>
                                                    成本：<span><?php echo dlcbjg(4,'dx',1,'yj',2);?></span> 元<br>
                                                    利润：<span><?php echo bcsub(dlcbjg(4,'dx',1,'yj'),dlcbjg(4,'dx',1,'yj',2),2);?></span> 元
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
    <?php include("./template/argon/admin/script.php");?>
    </body>
    </html>
    <?php
}
?>