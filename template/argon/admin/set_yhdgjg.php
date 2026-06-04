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
                                        <li class="breadcrumb-item active" aria-current="page">用户代挂价格</li>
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
                                    <h3 class="mb-0">用户代挂价格</h3>
                                </div>
                                <div class="col text-right">
                                    <button onclick="htsetyhdgjg()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">豪华全套</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="ut_yh_y" placeholder="请输入豪华全套开通价格" value="<?php echo $dg['ut_yh_y']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">豪华全套</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="ut_yh_n" placeholder="请输入豪华全套开通价格" value="<?php echo $dg['ut_yh_n']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">豪华全套</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="ut_yh_yj"  placeholder="请输入豪华全套开通价格" value="<?php echo $dg['ut_yh_yj']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">等级套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dt_yh_y" placeholder="请输入等级套装开通价格" value="<?php echo $dg['dt_yh_y']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">等级套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dt_yh_n" placeholder="请输入等级套装开通价格" value="<?php echo $dg['dt_yh_n']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">等级套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dt_yh_yj"  placeholder="请输入等级套装开通价格" value="<?php echo $dg['dt_yh_yj']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="kz_yh_y" placeholder="请输入签到套装开通价格" value="<?php echo $dg['kz_yh_y']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="kz_yh_n" placeholder="请输入签到套装开通价格" value="<?php echo $dg['kz_yh_n']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="kz_yh_yj"  placeholder="请输入签到套装开通价格" value="<?php echo $dg['kz_yh_yj']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到扩展</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="tz_yh_y"  placeholder="请输入签到扩展开通价格" value="<?php echo $dg['tz_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到扩展</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="tz_yh_n"  placeholder="请输入签到扩展开通价格" value="<?php echo $dg['tz_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到扩展</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="tz_yh_yj"  placeholder="请输入签到扩展开通价格" value="<?php echo $dg['tz_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">扩展套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="zl_yh_y" placeholder="请输入扩展套装开通价格" value="<?php echo $dg['zl_yh_y']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">扩展套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="zl_yh_n" placeholder="请输入扩展套装开通价格" value="<?php echo $dg['zl_yh_n']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">扩展套装</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="zl_yh_yj"  placeholder="请输入扩展套装开通价格" value="<?php echo $dg['zl_yh_yj']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">单 项</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dx_yh_y" placeholder="请输入单项开通价格" value="<?php echo $dg['dx_yh_y']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">单 项</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dx_yh_n" placeholder="请输入单项开通价格" value="<?php echo $dg['dx_yh_n']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">单 项</font></font></span>
                                            </div>
                                            <input type="text" class="form-control" id="dx_yh_yj" placeholder="请输入单项开通价格" value="<?php echo $dg['dx_yh_yj']?>">
                                            <div class="input-group-append">
                                                <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tc f2 hui mt1"><i class="icon icon-warn"></i><i class="icon icon-warn"></i><i class="icon icon-warn"></i> 注意：禁止将拿货价格信息向用户展示，或公布到网上任何公开的地方</div>
                            <div class="tc f2 hui mt1 pb5"><i class="icon icon-tag"></i> 注意：表示最低限制售价，请勿低于该价格销售，共同维护市场环境（举报邮箱：999424@163.com）</div>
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
                                            <span class="text-primary" style="font-weight: 600;">豪华全套</span>
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-success"><?php echo $dg['ut_yh_y']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'ut',1,'y',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['ut_yh_y'],dlcbjg(1,'ut',1,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">7.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-info"><?php echo bcmul($dg['ut_yh_y'],3,2)?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'ut',3,'y',2);?> 元<br>
                                            利润：<?php echo bcsub(bcmul($dg['ut_yh_y'],3,2),dlcbjg(1,'ut',3,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">18.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-warning"><?php echo $dg['ut_yh_n']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'ut',1,'n',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['ut_yh_n'],dlcbjg(1,'ut',1,'n',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">48.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-danger"><?php echo $dg['ut_yh_yj']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'ut',1,'yj',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['ut_yh_yj'],dlcbjg(1,'ut',1,'yj',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">149.00</span> 元
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="text-primary" style="font-weight: 600;">等级套装</span>
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-success"><?php echo $dg['dt_yh_y']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dt',1,'y',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['dt_yh_y'],dlcbjg(1,'dt',1,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">3.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-info"><?php echo bcmul($dg['dt_yh_y'],3,2)?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dt',3,'y',2);?> 元<br>
                                            利润：<?php echo bcsub(bcmul($dg['dt_yh_y'],3,2),dlcbjg(1,'dt',3,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">9.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-warning"><?php echo $dg['dt_yh_n']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dt',1,'n',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['dt_yh_n'],dlcbjg(1,'dt',1,'n',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">28.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-danger"><?php echo $dg['dt_yh_yj']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dt',1,'yj',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['dt_yh_yj'],dlcbjg(1,'ut',1,'yj',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">78.00</span> 元
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="text-primary" style="font-weight: 600;">签到套装</span>
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-success"><?php echo $dg['kz_yh_y']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'kz',1,'y',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['kz_yh_y'],dlcbjg(1,'kz',1,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">3.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-info"><?php echo bcmul($dg['kz_yh_y'],3,2)?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'kz',3,'y',2);?> 元<br>
                                            利润：<?php echo bcsub(bcmul($dg['kz_yh_y'],3,2),dlcbjg(1,'kz',3,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">9.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-warning"><?php echo $dg['kz_yh_n']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'kz',1,'n',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['kz_yh_n'],dlcbjg(1,'kz',1,'n',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">28.80</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-danger"><?php echo $dg['kz_yh_yj']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'kz',1,'yj',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['kz_yh_yj'],dlcbjg(1,'kz',1,'yj',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">78.00</span> 元
                                        </td>
                                    </tr>
									<tr>
                                            <td>
                                                <span class="text-primary" style="font-weight: 600;">签到扩展</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['tz_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['tz_yh_y'],dlcbjg(1,'tz',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">3.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['tz_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['tz_yh_y'],3,2),dlcbjg(1,'tz',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">9.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['tz_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['tz_yh_n'],dlcbjg(1,'tz',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">30.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['tz_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['tz_yh_yj'],dlcbjg(1,'tz',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">78.00</span> 元
                                            </td>
                                        </tr>
                                    <tr>
                                        <td>
                                            <span class="text-primary" style="font-weight: 600;">扩展套装</span>
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-success"><?php echo $dg['zl_yh_y']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'zl',1,'y',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['zl_yh_y'],dlcbjg(1,'zl',1,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">2.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-info"><?php echo bcmul($dg['zl_yh_y'],3,2)?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'zl',3,'y',2);?> 元<br>
                                            利润：<?php echo bcsub(bcmul($dg['zl_yh_y'],3,2),dlcbjg(1,'zl',3,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">6.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-warning"><?php echo $dg['zl_yh_n']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'zl',1,'n',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['zl_yh_n'],dlcbjg(1,'zl',1,'n',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">19.20</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-danger"><?php echo $dg['zl_yh_yj']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'zl',1,'yj',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['zl_yh_yj'],dlcbjg(1,'zl',1,'yj',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">58.00</span> 元
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="text-primary" style="font-weight: 600;">单 项</span>
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-success"><?php echo $dg['dx_yh_y']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dx',1,'y',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['dx_yh_y'],dlcbjg(1,'dx',1,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">1.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-info"><?php echo bcmul($dg['dx_yh_y'],3,2)?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dx',3,'y',2);?> 元<br>
                                            利润：<?php echo bcsub(bcmul($dg['dx_yh_y'],3,2),dlcbjg(1,'dx',3,'y',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">3.00</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-warning"><?php echo $dg['dx_yh_n']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dx',1,'n',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['dx_yh_n'],dlcbjg(1,'dx',1,'n',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">9.60</span> 元
                                        </td>
                                        <td class="text-hui text-sms">
                                            售价：<span class="text-danger"><?php echo $dg['dx_yh_yj']?></span> 元<br>
                                            成本：<?php echo dlcbjg(1,'dx',1,'yj',2);?> 元<br>
                                            利润：<?php echo bcsub($dg['dx_yh_yj'],dlcbjg(1,'dx',1,'yj',2),2);?> 元<br>
                                            最低限制：<span class="text-danger">36.00</span> 元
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
        document.title = '<?php echo $dg['name']?> - 用户代挂价格';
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
        <title><?php echo $dg['name']?> - 用户代挂价格</title>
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
                                            <li class="breadcrumb-item active" aria-current="page">用户代挂价格</li>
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
                                        <h3 class="mb-0">用户代挂价格</h3>
                                    </div>
                                    <div class="col text-right">
                                        <button onclick="htsetyhdgjg()" class="btn btn-sm btn-primary">保 存 设 置</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">豪华全套</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="ut_yh_y" placeholder="请输入豪华全套开通价格" value="<?php echo $dg['ut_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">豪华全套</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="ut_yh_n" placeholder="请输入豪华全套开通价格" value="<?php echo $dg['ut_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">豪华全套</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="ut_yh_yj"  placeholder="请输入豪华全套开通价格" value="<?php echo $dg['ut_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">等级套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dt_yh_y" placeholder="请输入等级套装开通价格" value="<?php echo $dg['dt_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">等级套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dt_yh_n" placeholder="请输入等级套装开通价格" value="<?php echo $dg['dt_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">等级套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dt_yh_yj"  placeholder="请输入等级套装开通价格" value="<?php echo $dg['dt_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="kz_yh_y" placeholder="请输入签到套装开通价格" value="<?php echo $dg['kz_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="kz_yh_n" placeholder="请输入签到套装开通价格" value="<?php echo $dg['kz_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="kz_yh_yj"  placeholder="请输入签到套装开通价格" value="<?php echo $dg['kz_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到扩展</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="tz_yh_y"  placeholder="请输入签到扩展开通价格" value="<?php echo $dg['tz_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到扩展</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="tz_yh_n"  placeholder="请输入签到扩展开通价格" value="<?php echo $dg['tz_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">签到扩展</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="tz_yh_yj"  placeholder="请输入签到扩展开通价格" value="<?php echo $dg['tz_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">扩展套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="zl_yh_y" placeholder="请输入扩展套装开通价格" value="<?php echo $dg['zl_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">扩展套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="zl_yh_n" placeholder="请输入扩展套装开通价格" value="<?php echo $dg['zl_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">扩展套装</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="zl_yh_yj"  placeholder="请输入扩展套装开通价格" value="<?php echo $dg['zl_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">单 项</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dx_yh_y" placeholder="请输入单项开通价格" value="<?php echo $dg['dx_yh_y']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/月</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">单 项</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dx_yh_n" placeholder="请输入单项开通价格" value="<?php echo $dg['dx_yh_n']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/年</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">单 项</font></font></span>
                                                </div>
                                                <input type="text" class="form-control" id="dx_yh_yj" placeholder="请输入单项开通价格" value="<?php echo $dg['dx_yh_yj']?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">元/永久</font></font></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
<div class="tc f2 hui mt1"><i class="icon icon-warn"></i><i class="icon icon-warn"></i><i class="icon icon-warn"></i> 注意：禁止将拿货价格信息向用户展示，或公布到网上任何公开的地方</div>
                            <div class="tc f2 hui mt1 pb5"><i class="icon icon-tag"></i> 注意：表示最低限制售价，请勿低于该价格销售，共同维护市场环境（举报邮箱：999424@163.com）</div>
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
                                                <span class="text-primary" style="font-weight: 600;">豪华全套</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['ut_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'ut',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['ut_yh_y'],dlcbjg(1,'ut',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">7.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['ut_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'ut',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['ut_yh_y'],3,2),dlcbjg(1,'ut',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">18.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['ut_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'ut',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['ut_yh_n'],dlcbjg(1,'ut',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">48.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['ut_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'ut',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['ut_yh_yj'],dlcbjg(1,'ut',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">149.00</span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="text-primary" style="font-weight: 600;">等级套装</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['dt_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dt',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['dt_yh_y'],dlcbjg(1,'dt',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">3.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['dt_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dt',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['dt_yh_y'],3,2),dlcbjg(1,'dt',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">9.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['dt_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dt',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['dt_yh_n'],dlcbjg(1,'dt',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">28.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['dt_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dt',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['dt_yh_yj'],dlcbjg(1,'ut',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">78.00</span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="text-primary" style="font-weight: 600;">签到套装</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['kz_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'kz',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['kz_yh_y'],dlcbjg(1,'kz',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">3.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['kz_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'kz',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['kz_yh_y'],3,2),dlcbjg(1,'kz',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">9.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['kz_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'kz',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['kz_yh_n'],dlcbjg(1,'kz',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">28.80</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['kz_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'kz',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['kz_yh_yj'],dlcbjg(1,'kz',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">78.00</span> 元
                                            </td>
                                        </tr>
										<tr>
                                            <td>
                                                <span class="text-primary" style="font-weight: 600;">签到扩展</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['tz_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['tz_yh_y'],dlcbjg(1,'tz',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">3.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['tz_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['tz_yh_y'],3,2),dlcbjg(1,'tz',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">9.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['tz_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['tz_yh_n'],dlcbjg(1,'tz',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">28.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['tz_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'tz',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['tz_yh_yj'],dlcbjg(1,'tz',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">78.00</span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="text-primary" style="font-weight: 600;">扩展套装</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['zl_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'zl',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['zl_yh_y'],dlcbjg(1,'zl',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">2.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['zl_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'zl',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['zl_yh_y'],3,2),dlcbjg(1,'zl',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">6.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['zl_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'zl',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['zl_yh_n'],dlcbjg(1,'zl',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">19.20</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['zl_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'zl',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['zl_yh_yj'],dlcbjg(1,'zl',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">58.00</span> 元
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="text-primary" style="font-weight: 600;">单 项</span>
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-success"><?php echo $dg['dx_yh_y']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dx',1,'y',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['dx_yh_y'],dlcbjg(1,'dx',1,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">1.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-info"><?php echo bcmul($dg['dx_yh_y'],3,2)?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dx',3,'y',2);?> 元<br>
                                                利润：<?php echo bcsub(bcmul($dg['dx_yh_y'],3,2),dlcbjg(1,'dx',3,'y',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">3.00</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-warning"><?php echo $dg['dx_yh_n']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dx',1,'n',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['dx_yh_n'],dlcbjg(1,'dx',1,'n',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">9.60</span> 元
                                            </td>
                                            <td class="text-hui text-sms">
                                                售价：<span class="text-danger"><?php echo $dg['dx_yh_yj']?></span> 元<br>
                                                成本：<?php echo dlcbjg(1,'dx',1,'yj',2);?> 元<br>
                                                利润：<?php echo bcsub($dg['dx_yh_yj'],dlcbjg(1,'dx',1,'yj',2),2);?> 元<br>
                                                最低限制：<span class="text-danger">36.00</span> 元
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
    <?php include("./template/argon/admin/script.php");?>
    </body>
    </html>
    <?php
}
?>