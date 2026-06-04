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
                                <h6 class="h2 d-inline-block mb-0">对接文档</h6>
                                <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                    <ol class="breadcrumb breadcrumb-links">
                                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="#">对接文档</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">对接文档</li>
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
        <?php
        if ($dg['api_qx'] == 0){
            ?>
            <div class="container-fluid mt--6">
                <div class="row justify-content-center">
                    <div class="col-lg-8 card-wrapper ct-example">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                    <span class="text-muted">无权限,开通请联系超级管理员</span><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }else{
            ?>
            <div class="container-fluid mt--6">
                <div class="row justify-content-center">
                    <div class="col-lg-8 card-wrapper ct-example">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="mb-0">对接密钥</h3>
                                    </div>
                                    <div class="col text-right">
                                        <button onclick="czkey()" class="btn btn-sm btn-primary">重置密钥</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <span class="text-success">●</span>
                                <span class="text-danger" id="djmy"><?php echo $dg['api_key']?></span>
                                <hr>
                                请求地址：<span class="text-warning"><?php echo $http."://".$_SERVER['HTTP_HOST']?>/api/api.php</span><br>
                                请求方式：POST/GET<br>
                                数据格式：JSON<br>
                                字符编码：UTF-8
                            </div>
                        </div>

                        <div class="accordion" id="accordionExample">
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_1" data-toggle="collapse" data-target="#api_1_s" aria-expanded="false" aria-controls="api_1_s">
                                    <h5 class="mb-0 text-danger">公共请求参数</h5>
                                </div>
                                <div id="api_1_s" class="collapse" aria-labelledby="api_1" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">所有API接口均需要携带公共请求参数</span>
                                        <table class="table table-b">
                                            <thead>
                                            <tr>
                                                <th>字段名</th>
                                                <th>变量名</th>
                                                <th>必填</th>
                                                <th>类型</th>
                                                <th>示例值</th>
                                                <th>描述</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td>接入KEY</td>
                                                <td>key</td>
                                                <td>是</td>
                                                <td>String(32)</td>
                                                <td>45e4cf2eb033ea7d90207571c6b2e029</td>
                                                <td>上方的对接密钥</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <br/>
                                        <span class="text-sm">错误码</span>
                                        <table class="mt1 table table-b f2"><thead><tr><th>状态码</th><th>错误说明</th></tr></thead><tbody><tr><td>-1000</td><td>非法请求</td></tr><tr><td>-2000</td><td>提交参数不完整</td></tr><tr><td>-3000</td><td>无权限</td></tr><tr><td>-4000</td><td>验证失败</td></tr><tr><td>-5000</td><td>接口类型不存在</td></tr><tr><td>-6000</td><td>接口返回内容异常</td></tr></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_2" data-toggle="collapse" data-target="#api_2_s" aria-expanded="false" aria-controls="api_2_s">
                                    <h5 class="mb-0">1# 查询代挂信息 [query]</h5>
                                </div>
                                <div id="api_2_s" class="collapse" aria-labelledby="api_2" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b">
                                            <thead>
                                            <tr>
                                                <th>字段名</th>
                                                <th>变量名</th>
                                                <th>必填</th>
                                                <th>类型</th>
                                                <th>示例值</th>
                                                <th>描述</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td>接口类型</td>
                                                <td>mod</td>
                                                <td>是</td>
                                                <td>String</td>
                                                <td>query</td>
                                                <td>此API固定值</td>
                                            </tr>
                                            <tr>
                                                <td>QQ号码</td>
                                                <td>qq</td>
                                                <td>是</td>
                                                <td>Int</td>
                                                <td>123456</td>
                                                <td>代挂的QQ号码</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <br/>
                                        <span class="text-sm">返回结果</span>
                                        <table class="table table-b">
                                            <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead>
                                            <tr> <td>状态码</td> <td>ret</td> <td>Int</td> <td>0</td> <td>0值为成功，其它值为失败</td> </tr>
                                            <tr> <td>信息描述</td> <td>msg</td> <td>String</td> <td>OK</td> <td></td> </tr>
                                            <tr> <td>QQid</td> <td>qid</td> <td>Int</td> <td>1000</td> <td>QQ在平台内的唯一ID</td> </tr>
                                            <tr> <td>QQ号码</td> <td>qq</td> <td>Int</td> <td>123456</td> <td>代挂的QQ号码</td> </tr>
                                            <tr> <td>代挂主状态</td> <td>status</td> <td>Int</td> <td>1</td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-default">点此查看</a></td> </tr>
                                            <tr> <td>上次执行时间</td> <td>last</td> <td>String</td> <td>1609315458</td> <td>上次代挂的挂机时间</td> </tr>
                                            <tr> <td>下次可执行时间</td> <td>next</td> <td>String</td> <td>1609315458</td> <td>下次可调用”exectask“接口的时间</td> </tr>
                                            <tr> <td>剩余天数</td> <td>expire</td> <td>Int</td> <td>30</td> <td>距离全部功能到期的剩余天数</td> </tr>
                                            <tr> <td>挂机配置</td> <td>conf</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-conf">点此查看</a></td> </tr>
                                            <tr> <td>挂机缓存</td> <td>cache</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-cache">点此查看</a></td> </tr>
                                            <tr> <td>功能列表</td> <td>list</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list">点此查看</a></td> </tr>
                                            <tr> <td>QQ等级信息</td> <td>level</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-level">点此查看</a></td> </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_3" data-toggle="collapse" data-target="#api_3_s" aria-expanded="false" aria-controls="api_3_s">
                                    <h5 class="mb-0">2# 更新挂机密码 [update]</h5>
                                </div>
                                <div id="api_3_s" class="collapse" aria-labelledby="api_3" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>update</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr><tr><td>QQ密码</td><td>pass</td><td>是</td><td>String(32)</td><td>45e4cf2eb033ea7d90207571c6b2e029</td><td>QQ密码的md5加密值</td></tr></tbody></table>
                                        <br/>
                                        <span class="text-sm">返回结果</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_4" data-toggle="collapse" data-target="#api_4_s" aria-expanded="false" aria-controls="api_4_s">
                                    <h5 class="mb-0">3# 功能开挂控制 [operate]</h5>
                                </div>
                                <div id="api_4_s" class="collapse" aria-labelledby="api_4" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>operate</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr><tr><td>操作项目</td><td>xm</td><td>是</td><td>String</td><td>ut</td><td>要操作的功能代号</td></tr><tr><td>更改状态</td><td>status</td><td>是</td><td>Int</td><td>1</td><td>0自动，1开启功能，2关闭功能</td></tr></tbody></table>
                                        <br/>
                                        <span class="text-sm">返回结果</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_5" data-toggle="collapse" data-target="#api_5_s" aria-expanded="false" aria-controls="api_5_s">
                                    <h5 class="mb-0">4# 手动提交挂机接口 [exectask]</h5>
                                </div>
                                <div id="api_5_s" class="collapse" aria-labelledby="api_5" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-danger">补挂、验证设备锁均通过该接口进行</span><br>
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>exectask</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                        <br>
                                        <span class="text-sm">返回结果</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr><tr><td>信息描述</td><td>message</td><td>String</td><td>success</td><td></td></tr><tr><td>执行状态</td><td>status</td><td>String</td><td>登录成功</td><td>典型代表值：登录成功、滑块验证、等待打码、登录验证<br>其它值均属于登录失败</td></tr><tr><td>滑块参数</td><td>sid</td><td>String</td><td>591...529</td><td>用于前端处理滑块的参数，status状态为“滑块验证”时返回</td></tr><tr><td>滑块参数</td><td>cap_cd</td><td>String</td><td>rd3...SiQ**</td><td>用于前端处理滑块的参数，status状态为“滑块验证”时返回</td></tr><tr><td>密保手机</td><td>phone</td><td>String</td><td>181******77</td><td>status状态为“登录验证”时返回</td></tr><tr><td>二维码内容</td><td>qrdata</td><td>String</td><td>https://ti.qq.com/...</td><td>请使用本字段值生成二维码供用户扫码，status状态为“登录验证”时返回</td></tr><tr><td>下次可操作时间</td><td>next</td><td>String</td><td>1609315458</td><td>ret为-2501时返回该值，表示下次可调用”exectask“接口的时间</td></tr></tbody></table>
                                        <br>
                                        <span class="text-sm">错误码</span>
                                        <table class="table table-b"><thead><tr><th>状态码</th><th>错误说明</th><th>解决方案</th></tr></thead><tbody><tr><td>-2500</td><td>提交失败</td><td>请直接重试</td></tr><tr><td>-2501</td><td>操作频繁</td><td>稍后再试，两次操作间隔时间不能太短</td></tr><tr><td>-2502</td><td>服务器维护中</td><td>等待维护结束后再使用</td></tr></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_6" data-toggle="collapse" data-target="#api_6_s" aria-expanded="false" aria-controls="api_6_s">
                                    <h5 class="mb-0">5# 查询手动挂机状态接口 [querystatus]</h5>
                                </div>
                                <div id="api_6_s" class="collapse" aria-labelledby="api_6" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>querystatus</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                        <br>
                                        <span class="text-sm">返回结果</span><br>
                                        <span class="text-danger">请参考 手动提交挂机接口 的返回参数</span>
                                        <br><br>
                                        <span class="text-sm">错误码</span>
                                        <table class="table table-b"><thead><tr><th>状态码</th><th>错误说明</th><th>解决方案</th></tr></thead><tbody><tr><td>-2510</td><td>查询失败</td><td>请稍后重试</td></tr><tr><td>-2511</td><td>未查询到任务</td><td>请重新提交后再查询</td></tr></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_7" data-toggle="collapse" data-target="#api_7_s" aria-expanded="false" aria-controls="api_7_s">
                                    <h5 class="mb-0">6# 发送短信验证码接口 [sendsms]</h5>
                                </div>
                                <div id="api_7_s" class="collapse" aria-labelledby="api_7" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>sendsms</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                        <br>
                                        <span class="text-sm">返回结果</span>
                                        <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>状态码</td> <td>ret</td> <td>Int</td> <td>0</td> <td>0值为成功，其它值为失败</td> </tr> <tr> <td>信息描述</td> <td>message</td> <td>String</td> <td>success</td> <td></td> </tr> </tbody> </table>
                                        <br>
                                        <span class="text-sm">错误码</span>
                                        <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>错误说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>-2520</td> <td>请求失败</td> <td>非验证状态无法请求该接口</td> </tr> <tr> <td>-2521</td> <td>发送短信失败</td> <td>请重试或检查QQ当日发送量是否达到上限</td> </tr> </tbody> </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_8" data-toggle="collapse" data-target="#api_8_s" aria-expanded="false" aria-controls="api_8_s">
                                    <h5 class="mb-0">7# 提交短信验证码接口 [smscode]</h5>
                                </div>
                                <div id="api_8_s" class="collapse" aria-labelledby="api_8" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>smscode</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr><tr><td>验证码</td><td>code</td><td>是</td><td>Int</td><td>123456</td><td>6位数的短信验证码</td></tr></tbody></table>
                                        <br>
                                        <span class="text-sm">返回结果</span><br>
                                        <span class="text-danger">请参考 手动提交挂机接口 的返回参数</span>
                                        <br><br>
                                        <span class="text-sm">错误码</span>
                                        <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>错误说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>-2530</td> <td>请求失败</td> <td>非验证状态无法请求该接口</td> </tr> <tr> <td>-2531</td> <td>验证码格式不正确</td> <td>请检查提交的验证码参数，验证码应该为6位数字</td> </tr> <tr> <td>-2532</td> <td>验证码已超时</td> <td>请稍后重试</td> </tr> <tr> <td>-2533</td> <td>提交失败</td> <td>请稍后重试</td> </tr> </tbody> </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card" style="margin-bottom: 5px;">
                                <div class="card-header" id="api_9" data-toggle="collapse" data-target="#api_9_s" aria-expanded="false" aria-controls="api_9_s">
                                    <h5 class="mb-0">8# 验证二维码扫码状态 [qrcode]</h5>
                                </div>
                                <div id="api_9_s" class="collapse" aria-labelledby="api_9" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>qrcode</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                        <br>
                                        <span class="text-sm">返回结果</span><br>
                                        <span class="text-danger">请参考 手动提交挂机接口 的返回参数</span>
                                        <br><br>
                                        <span class="text-sm">错误码</span>
                                        <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>错误说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>-2550</td> <td>请求失败</td> <td>非验证状态无法请求该接口</td> </tr> <tr> <td>-2551</td> <td>操作失败</td> <td>请稍后重试</td> </tr> <tr> <td>-2552</td> <td>尚未完成扫码验证</td> <td>提示用户扫码并通过授权后再提交</td> </tr> <tr> <td>-2553</td> <td>操作超时</td> <td>请稍后重试</td> </tr> </tbody> </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header" id="api_10" data-toggle="collapse" data-target="#api_10_s" aria-expanded="false" aria-controls="api_10_s">
                                    <h5 class="mb-0 text-warning">9# 获取挂机项目列表接口 [item]</h5>
                                </div>
                                <div id="api_10_s" class="collapse" aria-labelledby="api_10" data-parent="#accordionExample">
                                    <div class="card-body">
                                        <span class="text-sm">请求参数</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>item</td><td>此API固定值</td></tr></tbody></table><br>
                                        <span class="text-sm">返回结果</span>
                                        <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr><tr><td>信息描述</td><td>message</td><td>String</td><td>success</td><td></td></tr><tr><td>项目列表</td><td>data</td><td>Array</td><td></td><td>key=&gt;value数组，key项目代号，value内容参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-item">点此查看</a></td></tr></tbody></table>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">代挂主状态参数参考（status）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>0</td> <td>已过期</td> <td>请续费代挂</td> </tr> <tr> <td>1</td> <td>正常</td> <td></td> </tr> <tr> <td>2</td> <td>初始化</td> <td>调用“exectask”接口手动执行<br>QQ首次下单时代挂默认为此状态，手动执行QQ登录成功即完成初始化</td> </tr> <tr> <td>10</td> <td>登录保护</td> <td>调用“exectask”接口进行验证</td> </tr> <tr> <td>11</td> <td>密码错误</td> <td>调用“update”接口更新新密码</td> </tr> <tr> <td>12</td> <td>账号冻结</td> <td>调用“update”接口更新密码解除</td> </tr> <tr> <td>13</td> <td>账号被回收</td> <td>检查QQ号码是否错误，调用“update”接口恢复状态</td> </tr> <tr> <td>14</td> <td>靓号过期</td> <td>给QQ靓号续费后调用“update”接口恢复状态</td> </tr> <tr> <td>20</td> <td>其它异常</td> <td>调用“update”接口恢复状态<br>PS:建议调用“exectask”接口进行手动挂机，登录成功后自动解除</td> </tr> <tr> <td>30</td> <td>对接暂停</td> <td>请开启对接的接入状态</td> </tr> <tr> <td>50</td> <td>黑名单</td> <td>请在控制台进行解除</td> </tr> <tr> <td>60</td> <td>系统级黑名单</td> <td>无法解除，系统拒绝该QQ使用代挂。</td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-conf" tabindex="-1" role="dialog" aria-labelledby="modal-conf" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">挂机配置参数参考（conf）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>标识ID</td> <td>xid</td> <td>Int</td> <td>0</td> <td>下单时提交的xid参数</td> </tr> <tr> <td>QQ密码</td> <td>pass</td> <td>String(32)</td> <td>45e4cf2eb033ea7d90207571c6b2e029</td> <td>QQ密码的md5加密值</td> </tr> <tr> <td>QQ昵称</td> <td>nick</td> <td>String</td> <td>pony</td> <td>QQ昵称</td> </tr> <tr> <td>挂机地区</td> <td>area</td> <td>String</td> <td>gd</td> <td>QQ挂机地区参数</td> </tr> <tr> <td>挂机时间</td> <td>exetm</td> <td>String</td> <td>00:00</td> <td>QQ每天的挂机时间</td> </tr> <tr> <td>功能配置</td> <td>ht</td> <td>String</td> <td>10051</td> <td>花藤代养功能设置的花种ID</td> </tr> <tr> <td>功能配置</td> <td>re</td> <td>String</td> <td>0</td> <td>燃鹅代挂功能的配置参数</td> </tr> <tr> <td>功能配置</td> <td>xy</td> <td>Array</td> <td></td> <td>心悦礼包功能的配置参数<br>key=&gt;value格式的数组列表，key为游戏代号<br>value 里面的name为游戏名称，mod为开关状态<br>mod=1开启，mod=0关闭</td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-cache" tabindex="-1" role="dialog" aria-labelledby="modal-cache" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">挂机缓存参数参考（cache）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>sqtime</td> <td>String</td> <td>1609315458</td> <td>手机QQ当天首次挂机登录的时间，未登录时值为0</td> </tr> <tr> <td>pctime</td> <td>String</td> <td>1609315458</td> <td>电脑QQ当天首次挂机登录的时间，未登录时值为0</td> </tr> <tr> <td>gjtime</td> <td>String</td> <td>1609315458</td> <td>电脑管家当天首次挂机登录的时间，未登录时值为0</td> </tr> <tr> <td>sqline</td> <td>String</td> <td>1609315458</td> <td>手机在线功能预计完成加速的时间<br><font class="hui">注：由于手Q需要连续在线，此预测时间<br>容易受到用户自己登录影响，可酌情使用。</font></td> </tr> <tr> <td>pcline</td> <td>String</td> <td>1609315458</td> <td>电脑在线功能预计完成加速的时间</td> </tr> <tr> <td>gjline</td> <td>String</td> <td>1609315458</td> <td>电脑管家功能预计完成加速的时间</td> </tr> <tr> <td>qzonenum</td> <td>String</td> <td>11</td> <td>空间访客功能当天刷的访客数</td> </tr> <tr> <td>ydlimit</td> <td>Int</td> <td>0</td> <td>运动加速是否达到月8次上限</td> </tr> <tr> <td>mcnexttime</td> <td>String</td> <td>1609315458</td> <td>超级萌宠代养下次执行时间</td> </tr> <tr> <td>mcdeviant</td> <td>String</td> <td>0</td> <td>此值为1时表示QQ单项好友过多，超级萌宠抓捕任务无法完成<br>调用“update”、“operate”、“exectask”等接口均可解除该状态</td> </tr> <tr> <td>ccnexttime</td> <td>String</td> <td>1609315458</td> <td>厘米萌宠代养下次执行时间</td> </tr> <tr> <td>ranenum</td> <td>String</td> <td>20125</td> <td>燃鹅代玩功能当日已代跑的金币数量</td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-list" tabindex="-1" role="dialog" aria-labelledby="modal-list" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">功能列表 value内容参考（list）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>开关状态</td> <td>mod</td> <td>Int</td> <td>1</td> <td>功能的开关状态，1开启、0关闭</td> </tr> <tr> <td>到期时间</td> <td>time</td> <td>String</td> <td>1609315458</td> <td>功能的到期时间，未下单返回0值，免费功能返回null值</td> </tr> <tr> <td>功能状态</td> <td>status</td> <td>Int</td> <td>0</td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list-status">点此查看</a></td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-level" tabindex="-1" role="dialog" aria-labelledby="modal-level" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">QQ等级信息参数参考（level）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>数据类型</td> <td>type</td> <td>Int</td> <td>1</td> <td>1代表完整QQ等级信息，0为简版QQ等级信息<br>完整版QQ等级信息需要在QQ挂机登录成功后才会有</td> </tr> <tr> <td>缓存时间</td> <td>time</td> <td>String</td> <td>1609315458</td> <td>当前QQ等级信息获取时间</td> </tr> <tr> <td>等级数据</td> <td>data</td> <td>Array</td> <td></td> <td>腾讯接口返回的QQ等级数据（原样保存）</td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-list-status" tabindex="-1" role="dialog" aria-labelledby="modal-list-status" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">功能状态参考（status）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b">
                                <thead>
                                <tr>
                                    <th>状态码</th>
                                    <th>状态描述</th>
                                    <th>详细说明</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>不挂机</td>
                                    <td>代挂主状态不正常或功能被手动暂停</td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>功能维护</td>
                                    <td>等待维护结束自动恢复</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>挂机跳过</td>
                                    <td>系统多次尝试后依然无法完成挂机</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>功能定时中</td>
                                    <td>定时时间到了会自动挂机</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>等待挂机</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>已提交挂机</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>正在挂机</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>运行中</td>
                                    <td>此状态萌宠独有（超级萌宠和厘米萌宠）</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>已完成挂机</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>已完成加速</td>
                                    <td>
                                        此状态由系统根据当天QQ等级数据判断而来，只在等级加<br />速类功能中存在，显示此状态则表示该功能一定完成了加速
                                    </td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td>功能异常</td>
                                    <td>
                                        <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list-status-1">
                                            点此查看对应异常详细说明
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>21</td>
                                    <td>功能异常</td>
                                    <td>
                                        <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list-status-2">
                                            点此查看对应异常详细说明
                                        </a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-list-status-1" tabindex="-1" role="dialog" aria-labelledby="modal-list-status-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">功能异常参考 (20)</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>功能</th> <th>详细说明</th> </tr> </thead> <tbody> <tr> <td>空间访客 (kj)</td> <td>QQ空间无法访问</td> </tr> <tr> <td>运动加速 (yd)</td> <td>运动无法正常同步步数</td> </tr> <tr> <td>厘米加速 (cm)</td> <td>没有厘米秀好友</td> </tr> <tr> <td>会员成长 (hy)</td> <td>QQ没有开通会员</td> </tr> <tr> <td>大会成长 (dh)</td> <td>QQ没有开通大会员</td> </tr> <tr> <td>黄钻成长 (hz)</td> <td>QQ没有开通黄钻</td> </tr> <tr> <td>蓝钻成长 (lz)</td> <td>QQ没有开通蓝钻</td> </tr> <tr> <td>超级萌宠 (mc)</td> <td>萌宠被封（进小黑屋了）</td> </tr> <tr> <td>视频签到 (sp)</td> <td>QQ没有开通视频会员</td> </tr> <tr> <td>视频任务 (sw)</td> <td>QQ没有开通视频会员</td> </tr> <tr> <td>情侣空间 (ql)</td> <td>QQ没有开通情侣空间</td> </tr> <tr> <td>乐斗礼包 (ld)</td> <td>QQ没有注册Q宠大乐斗</td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-list-status-2" tabindex="-1" role="dialog" aria-labelledby="modal-list-status-2" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">功能异常参考 (21)</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>功能</th> <th>详细说明</th> </tr> </thead> <tbody> <tr> <td>蓝钻成长 (lz)</td> <td>没有携带蓝钻宝宝</td> </tr> <tr> <td>超级萌宠 (mc)</td> <td>运行被暂停，QQ在其它网站也下单了超级萌宠，系统只保持其中一个运行。</td> </tr> <tr> <td>厘米萌宠 (cc)</td> <td>运行被暂停，QQ在其它网站也下单了厘米萌宠，系统只保持其中一个运行。</td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal-item" tabindex="-1" role="dialog" aria-labelledby="modal-item" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                    <div class="modal-content" style="width:2000px">
                        <div class="modal-header">
                            <h6 class="modal-title" id="modal-title-default">挂机项目 value内容参考（data）</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>项目名称</td> <td>name</td> <td>String</td> <td>电脑在线</td> <td></td> </tr> <tr> <td>项目分类</td> <td>type</td> <td>String</td> <td>1</td> <td>1套装、2等级挂机功能、3扩展功能、4免费功能</td> </tr> <tr> <td>是否可以下单</td> <td>xd</td> <td>Int</td> <td>1</td> <td>1可以下单、0不可以下单</td> </tr> <tr> <td>是否维护</td> <td>wh</td> <td>Int</td> <td>0</td> <td>1维护中、0未维护</td> </tr> <tr> <td>包含项目</td> <td>xms</td> <td>Array</td> <td>["pc","sq","xz"..."ws","wl"]</td> <td>套装里面包含的项目</td> </tr> <tr> <td>项目描述</td> <td>msg</td> <td>String</td> <td>电脑挂QQ2小时/加速0.5天</td> <td></td> </tr> </tbody> </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>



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
        document.title = '<?php echo $dg['name']?> - 对接文档';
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
        <title><?php echo $dg['name']?> - 对接文档</title>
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
            hr {
                width: 100%;
                overflow: hidden;
                margin: 17px 0;
                border: 0;
                border-top: 1px dashed #dee5e7;
            }
            .table.table-b td, .table.table-b th {
                border: 1px solid #e7e8e8;
            }
            .table>tbody>tr>td, .table>tfoot>tr>td {
                padding: 12px 15px;
                line-height: 1;
                border-top: 1px solid #eaeff0;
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
                                    <h6 class="h2 d-inline-block mb-0">对接文档</h6>
                                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                                        <ol class="breadcrumb breadcrumb-links">
                                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#">对接文档</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">对接文档</li>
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
            <?php
            if ($dg['api_qx'] == 0){
                ?>
                <div class="container-fluid mt--6">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 card-wrapper ct-example">
                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="display-2"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                        <span class="text-muted">无权限,开通请联系超级管理员</span><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }else{
                ?>
                <div class="container-fluid mt--6">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 card-wrapper ct-example">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="mb-0">对接密钥</h3>
                                        </div>
                                        <div class="col text-right">
                                            <button onclick="czkey()" class="btn btn-sm btn-primary">重置密钥</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <span class="text-success">●</span>
                                    <span class="text-danger" id="djmy"><?php echo $dg['api_key']?></span>
                                    <hr>
                                    请求地址：<span class="text-warning"><?php echo $http."://".$_SERVER['HTTP_HOST']?>/api/api.php</span><br>
                                    请求方式：POST/GET<br>
                                    数据格式：JSON<br>
                                    字符编码：UTF-8
                                </div>
                            </div>

                            <div class="accordion" id="accordionExample">
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_1" data-toggle="collapse" data-target="#api_1_s" aria-expanded="false" aria-controls="api_1_s">
                                        <h5 class="mb-0 text-danger">公共请求参数</h5>
                                    </div>
                                    <div id="api_1_s" class="collapse" aria-labelledby="api_1" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">所有API接口均需要携带公共请求参数</span>
                                            <table class="table table-b">
                                                <thead>
                                                <tr>
                                                    <th>字段名</th>
                                                    <th>变量名</th>
                                                    <th>必填</th>
                                                    <th>类型</th>
                                                    <th>示例值</th>
                                                    <th>描述</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>接入KEY</td>
                                                    <td>key</td>
                                                    <td>是</td>
                                                    <td>String(32)</td>
                                                    <td>45e4cf2eb033ea7d90207571c6b2e029</td>
                                                    <td>上方的对接密钥</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <br/>
                                            <span class="text-sm">错误码</span>
                                            <table class="mt1 table table-b f2"><thead><tr><th>状态码</th><th>错误说明</th></tr></thead><tbody><tr><td>-1000</td><td>非法请求</td></tr><tr><td>-2000</td><td>提交参数不完整</td></tr><tr><td>-3000</td><td>无权限</td></tr><tr><td>-4000</td><td>验证失败</td></tr><tr><td>-5000</td><td>接口类型不存在</td></tr><tr><td>-6000</td><td>接口返回内容异常</td></tr></tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_2" data-toggle="collapse" data-target="#api_2_s" aria-expanded="false" aria-controls="api_2_s">
                                        <h5 class="mb-0">1# 查询代挂信息 [query]</h5>
                                    </div>
                                    <div id="api_2_s" class="collapse" aria-labelledby="api_2" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b">
                                                <thead>
                                                <tr>
                                                    <th>字段名</th>
                                                    <th>变量名</th>
                                                    <th>必填</th>
                                                    <th>类型</th>
                                                    <th>示例值</th>
                                                    <th>描述</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>接口类型</td>
                                                    <td>mod</td>
                                                    <td>是</td>
                                                    <td>String</td>
                                                    <td>query</td>
                                                    <td>此API固定值</td>
                                                </tr>
                                                <tr>
                                                    <td>QQ号码</td>
                                                    <td>qq</td>
                                                    <td>是</td>
                                                    <td>Int</td>
                                                    <td>123456</td>
                                                    <td>代挂的QQ号码</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <br/>
                                            <span class="text-sm">返回结果</span>
                                            <table class="table table-b">
                                                <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead>
                                                <tr> <td>状态码</td> <td>ret</td> <td>Int</td> <td>0</td> <td>0值为成功，其它值为失败</td> </tr>
                                                <tr> <td>信息描述</td> <td>msg</td> <td>String</td> <td>OK</td> <td></td> </tr>
                                                <tr> <td>QQid</td> <td>qid</td> <td>Int</td> <td>1000</td> <td>QQ在平台内的唯一ID</td> </tr>
                                                <tr> <td>QQ号码</td> <td>qq</td> <td>Int</td> <td>123456</td> <td>代挂的QQ号码</td> </tr>
                                                <tr> <td>代挂主状态</td> <td>status</td> <td>Int</td> <td>1</td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-default">点此查看</a></td> </tr>
                                                <tr> <td>上次执行时间</td> <td>last</td> <td>String</td> <td>1609315458</td> <td>上次代挂的挂机时间</td> </tr>
                                                <tr> <td>下次可执行时间</td> <td>next</td> <td>String</td> <td>1609315458</td> <td>下次可调用”exectask“接口的时间</td> </tr>
                                                <tr> <td>剩余天数</td> <td>expire</td> <td>Int</td> <td>30</td> <td>距离全部功能到期的剩余天数</td> </tr>
                                                <tr> <td>挂机配置</td> <td>conf</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-conf">点此查看</a></td> </tr>
                                                <tr> <td>挂机缓存</td> <td>cache</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-cache">点此查看</a></td> </tr>
                                                <tr> <td>功能列表</td> <td>list</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list">点此查看</a></td> </tr>
                                                <tr> <td>QQ等级信息</td> <td>level</td> <td>Array</td> <td></td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-level">点此查看</a></td> </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_3" data-toggle="collapse" data-target="#api_3_s" aria-expanded="false" aria-controls="api_3_s">
                                        <h5 class="mb-0">2# 更新挂机密码 [update]</h5>
                                    </div>
                                    <div id="api_3_s" class="collapse" aria-labelledby="api_3" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>update</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr><tr><td>QQ密码</td><td>pass</td><td>是</td><td>String(32)</td><td>45e4cf2eb033ea7d90207571c6b2e029</td><td>QQ密码的md5加密值</td></tr></tbody></table>
                                            <br/>
                                            <span class="text-sm">返回结果</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr></tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_4" data-toggle="collapse" data-target="#api_4_s" aria-expanded="false" aria-controls="api_4_s">
                                        <h5 class="mb-0">3# 功能开挂控制 [operate]</h5>
                                    </div>
                                    <div id="api_4_s" class="collapse" aria-labelledby="api_4" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>operate</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr><tr><td>操作项目</td><td>xm</td><td>是</td><td>String</td><td>ut</td><td>要操作的功能代号</td></tr><tr><td>更改状态</td><td>status</td><td>是</td><td>Int</td><td>1</td><td>0自动，1开启功能，2关闭功能</td></tr></tbody></table>
                                            <br/>
                                            <span class="text-sm">返回结果</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr></tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_5" data-toggle="collapse" data-target="#api_5_s" aria-expanded="false" aria-controls="api_5_s">
                                        <h5 class="mb-0">4# 手动提交挂机接口 [exectask]</h5>
                                    </div>
                                    <div id="api_5_s" class="collapse" aria-labelledby="api_5" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-danger">补挂、验证设备锁均通过该接口进行</span><br>
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>exectask</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                            <br>
                                            <span class="text-sm">返回结果</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr><tr><td>信息描述</td><td>message</td><td>String</td><td>success</td><td></td></tr><tr><td>执行状态</td><td>status</td><td>String</td><td>登录成功</td><td>典型代表值：登录成功、滑块验证、等待打码、登录验证<br>其它值均属于登录失败</td></tr><tr><td>滑块参数</td><td>sid</td><td>String</td><td>591...529</td><td>用于前端处理滑块的参数，status状态为“滑块验证”时返回</td></tr><tr><td>滑块参数</td><td>cap_cd</td><td>String</td><td>rd3...SiQ**</td><td>用于前端处理滑块的参数，status状态为“滑块验证”时返回</td></tr><tr><td>密保手机</td><td>phone</td><td>String</td><td>181******77</td><td>status状态为“登录验证”时返回</td></tr><tr><td>二维码内容</td><td>qrdata</td><td>String</td><td>https://ti.qq.com/...</td><td>请使用本字段值生成二维码供用户扫码，status状态为“登录验证”时返回</td></tr><tr><td>下次可操作时间</td><td>next</td><td>String</td><td>1609315458</td><td>ret为-2501时返回该值，表示下次可调用”exectask“接口的时间</td></tr></tbody></table>
                                            <br>
                                            <span class="text-sm">错误码</span>
                                            <table class="table table-b"><thead><tr><th>状态码</th><th>错误说明</th><th>解决方案</th></tr></thead><tbody><tr><td>-2500</td><td>提交失败</td><td>请直接重试</td></tr><tr><td>-2501</td><td>操作频繁</td><td>稍后再试，两次操作间隔时间不能太短</td></tr><tr><td>-2502</td><td>服务器维护中</td><td>等待维护结束后再使用</td></tr></tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_6" data-toggle="collapse" data-target="#api_6_s" aria-expanded="false" aria-controls="api_6_s">
                                        <h5 class="mb-0">5# 查询手动挂机状态接口 [querystatus]</h5>
                                    </div>
                                    <div id="api_6_s" class="collapse" aria-labelledby="api_6" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>querystatus</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                            <br>
                                            <span class="text-sm">返回结果</span><br>
                                            <span class="text-danger">请参考 手动提交挂机接口 的返回参数</span>
                                            <br><br>
                                            <span class="text-sm">错误码</span>
                                            <table class="table table-b"><thead><tr><th>状态码</th><th>错误说明</th><th>解决方案</th></tr></thead><tbody><tr><td>-2510</td><td>查询失败</td><td>请稍后重试</td></tr><tr><td>-2511</td><td>未查询到任务</td><td>请重新提交后再查询</td></tr></tbody></table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_7" data-toggle="collapse" data-target="#api_7_s" aria-expanded="false" aria-controls="api_7_s">
                                        <h5 class="mb-0">6# 发送短信验证码接口 [sendsms]</h5>
                                    </div>
                                    <div id="api_7_s" class="collapse" aria-labelledby="api_7" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>sendsms</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                            <br>
                                            <span class="text-sm">返回结果</span>
                                            <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>状态码</td> <td>ret</td> <td>Int</td> <td>0</td> <td>0值为成功，其它值为失败</td> </tr> <tr> <td>信息描述</td> <td>message</td> <td>String</td> <td>success</td> <td></td> </tr> </tbody> </table>
                                            <br>
                                            <span class="text-sm">错误码</span>
                                            <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>错误说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>-2520</td> <td>请求失败</td> <td>非验证状态无法请求该接口</td> </tr> <tr> <td>-2521</td> <td>发送短信失败</td> <td>请重试或检查QQ当日发送量是否达到上限</td> </tr> </tbody> </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_8" data-toggle="collapse" data-target="#api_8_s" aria-expanded="false" aria-controls="api_8_s">
                                        <h5 class="mb-0">7# 提交短信验证码接口 [smscode]</h5>
                                    </div>
                                    <div id="api_8_s" class="collapse" aria-labelledby="api_8" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>smscode</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr><tr><td>验证码</td><td>code</td><td>是</td><td>Int</td><td>123456</td><td>6位数的短信验证码</td></tr></tbody></table>
                                            <br>
                                            <span class="text-sm">返回结果</span><br>
                                            <span class="text-danger">请参考 手动提交挂机接口 的返回参数</span>
                                            <br><br>
                                            <span class="text-sm">错误码</span>
                                            <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>错误说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>-2530</td> <td>请求失败</td> <td>非验证状态无法请求该接口</td> </tr> <tr> <td>-2531</td> <td>验证码格式不正确</td> <td>请检查提交的验证码参数，验证码应该为6位数字</td> </tr> <tr> <td>-2532</td> <td>验证码已超时</td> <td>请稍后重试</td> </tr> <tr> <td>-2533</td> <td>提交失败</td> <td>请稍后重试</td> </tr> </tbody> </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card" style="margin-bottom: 5px;">
                                    <div class="card-header" id="api_9" data-toggle="collapse" data-target="#api_9_s" aria-expanded="false" aria-controls="api_9_s">
                                        <h5 class="mb-0">8# 验证二维码扫码状态 [qrcode]</h5>
                                    </div>
                                    <div id="api_9_s" class="collapse" aria-labelledby="api_9" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>qrcode</td><td>此API固定值</td></tr><tr><td>QQ号码</td><td>qq</td><td>是</td><td>Int</td><td>123456</td><td>代挂的QQ号码</td></tr></tbody></table>
                                            <br>
                                            <span class="text-sm">返回结果</span><br>
                                            <span class="text-danger">请参考 手动提交挂机接口 的返回参数</span>
                                            <br><br>
                                            <span class="text-sm">错误码</span>
                                            <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>错误说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>-2550</td> <td>请求失败</td> <td>非验证状态无法请求该接口</td> </tr> <tr> <td>-2551</td> <td>操作失败</td> <td>请稍后重试</td> </tr> <tr> <td>-2552</td> <td>尚未完成扫码验证</td> <td>提示用户扫码并通过授权后再提交</td> </tr> <tr> <td>-2553</td> <td>操作超时</td> <td>请稍后重试</td> </tr> </tbody> </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header" id="api_10" data-toggle="collapse" data-target="#api_10_s" aria-expanded="false" aria-controls="api_10_s">
                                        <h5 class="mb-0 text-warning">9# 获取挂机项目列表接口 [item]</h5>
                                    </div>
                                    <div id="api_10_s" class="collapse" aria-labelledby="api_10" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <span class="text-sm">请求参数</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>必填</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>接口类型</td><td>mod</td><td>是</td><td>String</td><td>item</td><td>此API固定值</td></tr></tbody></table><br>
                                            <span class="text-sm">返回结果</span>
                                            <table class="table table-b"><thead><tr><th>字段名</th><th>变量名</th><th>类型</th><th>示例值</th><th>描述</th></tr></thead><tbody><tr><td>状态码</td><td>ret</td><td>Int</td><td>0</td><td>0值为成功，其它值为失败</td></tr><tr><td>信息描述</td><td>message</td><td>String</td><td>success</td><td></td></tr><tr><td>项目列表</td><td>data</td><td>Array</td><td></td><td>key=&gt;value数组，key项目代号，value内容参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-item">点此查看</a></td></tr></tbody></table>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">代挂主状态参数参考（status）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>状态码</th> <th>说明</th> <th>解决方案</th> </tr> </thead> <tbody> <tr> <td>0</td> <td>已过期</td> <td>请续费代挂</td> </tr> <tr> <td>1</td> <td>正常</td> <td></td> </tr> <tr> <td>2</td> <td>初始化</td> <td>调用“exectask”接口手动执行<br>QQ首次下单时代挂默认为此状态，手动执行QQ登录成功即完成初始化</td> </tr> <tr> <td>10</td> <td>登录保护</td> <td>调用“exectask”接口进行验证</td> </tr> <tr> <td>11</td> <td>密码错误</td> <td>调用“update”接口更新新密码</td> </tr> <tr> <td>12</td> <td>账号冻结</td> <td>调用“update”接口更新密码解除</td> </tr> <tr> <td>13</td> <td>账号被回收</td> <td>检查QQ号码是否错误，调用“update”接口恢复状态</td> </tr> <tr> <td>14</td> <td>靓号过期</td> <td>给QQ靓号续费后调用“update”接口恢复状态</td> </tr> <tr> <td>20</td> <td>其它异常</td> <td>调用“update”接口恢复状态<br>PS:建议调用“exectask”接口进行手动挂机，登录成功后自动解除</td> </tr> <tr> <td>30</td> <td>对接暂停</td> <td>请开启对接的接入状态</td> </tr> <tr> <td>50</td> <td>黑名单</td> <td>请在控制台进行解除</td> </tr> <tr> <td>60</td> <td>系统级黑名单</td> <td>无法解除，系统拒绝该QQ使用代挂。</td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-conf" tabindex="-1" role="dialog" aria-labelledby="modal-conf" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">挂机配置参数参考（conf）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>标识ID</td> <td>xid</td> <td>Int</td> <td>0</td> <td>下单时提交的xid参数</td> </tr> <tr> <td>QQ密码</td> <td>pass</td> <td>String(32)</td> <td>45e4cf2eb033ea7d90207571c6b2e029</td> <td>QQ密码的md5加密值</td> </tr> <tr> <td>QQ昵称</td> <td>nick</td> <td>String</td> <td>pony</td> <td>QQ昵称</td> </tr> <tr> <td>挂机地区</td> <td>area</td> <td>String</td> <td>gd</td> <td>QQ挂机地区参数</td> </tr> <tr> <td>挂机时间</td> <td>exetm</td> <td>String</td> <td>00:00</td> <td>QQ每天的挂机时间</td> </tr> <tr> <td>功能配置</td> <td>ht</td> <td>String</td> <td>10051</td> <td>花藤代养功能设置的花种ID</td> </tr> <tr> <td>功能配置</td> <td>re</td> <td>String</td> <td>0</td> <td>燃鹅代挂功能的配置参数</td> </tr> <tr> <td>功能配置</td> <td>xy</td> <td>Array</td> <td></td> <td>心悦礼包功能的配置参数<br>key=&gt;value格式的数组列表，key为游戏代号<br>value 里面的name为游戏名称，mod为开关状态<br>mod=1开启，mod=0关闭</td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-cache" tabindex="-1" role="dialog" aria-labelledby="modal-cache" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">挂机缓存参数参考（cache）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>sqtime</td> <td>String</td> <td>1609315458</td> <td>手机QQ当天首次挂机登录的时间，未登录时值为0</td> </tr> <tr> <td>pctime</td> <td>String</td> <td>1609315458</td> <td>电脑QQ当天首次挂机登录的时间，未登录时值为0</td> </tr> <tr> <td>gjtime</td> <td>String</td> <td>1609315458</td> <td>电脑管家当天首次挂机登录的时间，未登录时值为0</td> </tr> <tr> <td>sqline</td> <td>String</td> <td>1609315458</td> <td>手机在线功能预计完成加速的时间<br><font class="hui">注：由于手Q需要连续在线，此预测时间<br>容易受到用户自己登录影响，可酌情使用。</font></td> </tr> <tr> <td>pcline</td> <td>String</td> <td>1609315458</td> <td>电脑在线功能预计完成加速的时间</td> </tr> <tr> <td>gjline</td> <td>String</td> <td>1609315458</td> <td>电脑管家功能预计完成加速的时间</td> </tr> <tr> <td>qzonenum</td> <td>String</td> <td>11</td> <td>空间访客功能当天刷的访客数</td> </tr> <tr> <td>ydlimit</td> <td>Int</td> <td>0</td> <td>运动加速是否达到月8次上限</td> </tr> <tr> <td>mcnexttime</td> <td>String</td> <td>1609315458</td> <td>超级萌宠代养下次执行时间</td> </tr> <tr> <td>mcdeviant</td> <td>String</td> <td>0</td> <td>此值为1时表示QQ单项好友过多，超级萌宠抓捕任务无法完成<br>调用“update”、“operate”、“exectask”等接口均可解除该状态</td> </tr> <tr> <td>ccnexttime</td> <td>String</td> <td>1609315458</td> <td>厘米萌宠代养下次执行时间</td> </tr> <tr> <td>ranenum</td> <td>String</td> <td>20125</td> <td>燃鹅代玩功能当日已代跑的金币数量</td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-list" tabindex="-1" role="dialog" aria-labelledby="modal-list" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">功能列表 value内容参考（list）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>开关状态</td> <td>mod</td> <td>Int</td> <td>1</td> <td>功能的开关状态，1开启、0关闭</td> </tr> <tr> <td>到期时间</td> <td>time</td> <td>String</td> <td>1609315458</td> <td>功能的到期时间，未下单返回0值，免费功能返回null值</td> </tr> <tr> <td>功能状态</td> <td>status</td> <td>Int</td> <td>0</td> <td>详细值参考 <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list-status">点此查看</a></td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-level" tabindex="-1" role="dialog" aria-labelledby="modal-level" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">QQ等级信息参数参考（level）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>数据类型</td> <td>type</td> <td>Int</td> <td>1</td> <td>1代表完整QQ等级信息，0为简版QQ等级信息<br>完整版QQ等级信息需要在QQ挂机登录成功后才会有</td> </tr> <tr> <td>缓存时间</td> <td>time</td> <td>String</td> <td>1609315458</td> <td>当前QQ等级信息获取时间</td> </tr> <tr> <td>等级数据</td> <td>data</td> <td>Array</td> <td></td> <td>腾讯接口返回的QQ等级数据（原样保存）</td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-list-status" tabindex="-1" role="dialog" aria-labelledby="modal-list-status" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">功能状态参考（status）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b">
                                    <thead>
                                    <tr>
                                        <th>状态码</th>
                                        <th>状态描述</th>
                                        <th>详细说明</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>0</td>
                                        <td>不挂机</td>
                                        <td>代挂主状态不正常或功能被手动暂停</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>功能维护</td>
                                        <td>等待维护结束自动恢复</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>挂机跳过</td>
                                        <td>系统多次尝试后依然无法完成挂机</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>功能定时中</td>
                                        <td>定时时间到了会自动挂机</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>等待挂机</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>已提交挂机</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td>正在挂机</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td>运行中</td>
                                        <td>此状态萌宠独有（超级萌宠和厘米萌宠）</td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td>已完成挂机</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>11</td>
                                        <td>已完成加速</td>
                                        <td>
                                            此状态由系统根据当天QQ等级数据判断而来，只在等级加<br />速类功能中存在，显示此状态则表示该功能一定完成了加速
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>20</td>
                                        <td>功能异常</td>
                                        <td>
                                            <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list-status-1">
                                                点此查看对应异常详细说明
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>21</td>
                                        <td>功能异常</td>
                                        <td>
                                            <a href="javascript:;" class="text-info" data-toggle="modal" data-target="#modal-list-status-2">
                                                点此查看对应异常详细说明
                                            </a>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-list-status-1" tabindex="-1" role="dialog" aria-labelledby="modal-list-status-1" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">功能异常参考 (20)</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>功能</th> <th>详细说明</th> </tr> </thead> <tbody> <tr> <td>空间访客 (kj)</td> <td>QQ空间无法访问</td> </tr> <tr> <td>运动加速 (yd)</td> <td>运动无法正常同步步数</td> </tr> <tr> <td>厘米加速 (cm)</td> <td>没有厘米秀好友</td> </tr> <tr> <td>会员成长 (hy)</td> <td>QQ没有开通会员</td> </tr> <tr> <td>大会成长 (dh)</td> <td>QQ没有开通大会员</td> </tr> <tr> <td>黄钻成长 (hz)</td> <td>QQ没有开通黄钻</td> </tr> <tr> <td>蓝钻成长 (lz)</td> <td>QQ没有开通蓝钻</td> </tr> <tr> <td>超级萌宠 (mc)</td> <td>萌宠被封（进小黑屋了）</td> </tr> <tr> <td>视频签到 (sp)</td> <td>QQ没有开通视频会员</td> </tr> <tr> <td>视频任务 (sw)</td> <td>QQ没有开通视频会员</td> </tr> <tr> <td>情侣空间 (ql)</td> <td>QQ没有开通情侣空间</td> </tr> <tr> <td>乐斗礼包 (ld)</td> <td>QQ没有注册Q宠大乐斗</td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-list-status-2" tabindex="-1" role="dialog" aria-labelledby="modal-list-status-2" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">功能异常参考 (21)</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>功能</th> <th>详细说明</th> </tr> </thead> <tbody> <tr> <td>蓝钻成长 (lz)</td> <td>没有携带蓝钻宝宝</td> </tr> <tr> <td>超级萌宠 (mc)</td> <td>运行被暂停，QQ在其它网站也下单了超级萌宠，系统只保持其中一个运行。</td> </tr> <tr> <td>厘米萌宠 (cc)</td> <td>运行被暂停，QQ在其它网站也下单了厘米萌宠，系统只保持其中一个运行。</td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modal-item" tabindex="-1" role="dialog" aria-labelledby="modal-item" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
                        <div class="modal-content" style="width:2000px">
                            <div class="modal-header">
                                <h6 class="modal-title" id="modal-title-default">挂机项目 value内容参考（data）</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-b"> <thead> <tr> <th>字段名</th> <th>变量名</th> <th>类型</th> <th>示例值</th> <th>描述</th> </tr> </thead> <tbody> <tr> <td>项目名称</td> <td>name</td> <td>String</td> <td>电脑在线</td> <td></td> </tr> <tr> <td>项目分类</td> <td>type</td> <td>String</td> <td>1</td> <td>1套装、2等级挂机功能、3扩展功能、4免费功能</td> </tr> <tr> <td>是否可以下单</td> <td>xd</td> <td>Int</td> <td>1</td> <td>1可以下单、0不可以下单</td> </tr> <tr> <td>是否维护</td> <td>wh</td> <td>Int</td> <td>0</td> <td>1维护中、0未维护</td> </tr> <tr> <td>包含项目</td> <td>xms</td> <td>Array</td> <td>["pc","sq","xz"..."ws","wl"]</td> <td>套装里面包含的项目</td> </tr> <tr> <td>项目描述</td> <td>msg</td> <td>String</td> <td>电脑挂QQ2小时/加速0.5天</td> <td></td> </tr> </tbody> </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>



        </div>
    </div>
    <?php include("./template/argon/admin/script.php");?>
    </body>
    </html>
    <?php
}
?>