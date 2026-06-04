<?php
include("./95dg/95dg.php");
$mod = isset($_REQUEST['mod']) ? $_REQUEST['mod'] :0;
if($mod){
    if ($mod == "reg"){
        $user = daddslashes($_REQUEST['user']);
        $pass = daddslashes($_REQUEST['pass']);
        $qq = daddslashes($_REQUEST['qq']);

        $lot_number = daddslashes($_REQUEST['lot_number']);
        $captcha_output = daddslashes($_REQUEST['captcha_output']);
        $pass_token = daddslashes($_REQUEST['pass_token']);
        $gen_time = daddslashes($_REQUEST['gen_time']);

        if($user == "" || $pass == "" || $qq == "" || $lot_number == "" || $captcha_output == "" || $pass_token == "" || $gen_time == ""){
            $result=array("code"=>-2000,"msg"=>"参数不完整");
        }else{
            $sign_token = hash_hmac('sha256', $lot_number, $yz_key);
            $data = get_curl($yz_server,"lot_number={$lot_number}&captcha_output={$captcha_output}&pass_token={$pass_token}&gen_time={$gen_time}&captcha_id={$yz_id}&sign_token={$sign_token}");
            $arr = json_decode($data,true);
            if($arr['result'] == "success"){
                $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and user='{$user}' limit 1");
                $cha2 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and qq='{$qq}' limit 1");
                if(mb_strlen($user,'UTF8') < 6 || mb_strlen($user,'UTF8') > 15){
                    $result = array("code"=>-2,"msg"=>"用户名只能是6-15位的字母和数字");
                }elseif(mb_strlen($pass,'UTF8') < 6 || mb_strlen($pass,'UTF8') > 15){
                    $result = array("code"=>-3,"msg"=>"密码只能是6-15位的字母和数字");
                }elseif(mb_strlen($qq,'UTF8') < 5 || mb_strlen($qq,'UTF8') > 10){
                    $result = array("code"=>-4,"msg"=>"QQ账号不合法");
                }elseif(preg_match("/[\x7f-\xff]/", $user) || preg_match("/[\x7f-\xff]/", $pass) || preg_match("/[\x7f-\xff]/", $qq)){
                    $result = array("code"=>-5,"msg"=>"账号/密码/QQ不能存在中文");
                }elseif($cha1){
                    $result = array("code"=>-6,"msg"=>"该用户名已被注册");
                }elseif($cha2){
                    $result = array("code"=>-7,"msg"=>"该QQ已被绑定");
                }elseif($dg['zhuce'] == 2){
                    $result = array("code"=>-8,"msg"=>"站点已关闭新用户注册");
                }else{
                    $DB->query("insert into `95_user` (`uid`,`user`,`pass`,`qq`,`t1`,`t2`) values ('{$dg['id']}','{$user}','{$pass}','{$qq}','{$time}','{$times}')");
                    $result = array("code"=>0,"msg"=>"注册成功");
                }
            }else{
                $result=array("code"=>-1,"msg"=>"验证失败，请重试");
            }
        }
        exit(json_encode($result));
    }//注册
    elseif($mod == "login"){
        $user = daddslashes($_REQUEST['user']);
        $pass = daddslashes($_REQUEST['pass']);
        $lot_number = daddslashes($_REQUEST['lot_number']);
        $captcha_output = daddslashes($_REQUEST['captcha_output']);
        $pass_token = daddslashes($_REQUEST['pass_token']);
        $gen_time = daddslashes($_REQUEST['gen_time']);
        if($user == "" || $pass == "" || $lot_number == "" || $captcha_output == "" || $pass_token == "" || $gen_time == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }else{
            $sign_token = hash_hmac('sha256', $lot_number, $yz_key);
            $data = get_curl($yz_server,"lot_number={$lot_number}&captcha_output={$captcha_output}&pass_token={$pass_token}&gen_time={$gen_time}&captcha_id={$yz_id}&sign_token={$sign_token}");
            $arr = json_decode($data,true);
            if(true){
                $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and user='{$user}' limit 1");
                if($cha1){
                    if($cha1['pass'] != $pass){
                        $result = array("code"=>-3,"msg"=>"账号或密码错误");
                    }elseif($cha1['zt'] == 2){
                        $result = array("code"=>-4,"msg"=>"该用户已被禁止登录");
                    }else{
                        $result = array("code"=>0,"msg"=>"登录成功");

                        $jiami = md5("{$cha1['id']}||{$cha1['user']}||{$cha1['pass']}||{$dg['miyao']}");
                        setcookie('dg_tk',$jiami,time()+7*24*3600,'/');
                        setcookie('dg_id',$cha1['id'],time()+7*24*3600,'/');
                    }
                }else{
                    $result = array("code"=>-2,"msg"=>"用户不存在");
                }
            }else{
                $result=array("code"=>-1,"msg"=>"验证失败，请重试");
            }
        }
        exit(json_encode($result));
    }//登录
    elseif($mod == "reset"){
        $qq = daddslashes($_REQUEST['qq']);

        $lot_number = daddslashes($_REQUEST['lot_number']);
        $captcha_output = daddslashes($_REQUEST['captcha_output']);
        $pass_token = daddslashes($_REQUEST['pass_token']);
        $gen_time = daddslashes($_REQUEST['gen_time']);

        if($qq == "" || $lot_number == "" || $captcha_output == "" || $pass_token == "" || $gen_time == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }else{
            $sign_token = hash_hmac('sha256', $lot_number, $yz_key);
            $data = get_curl($yz_server,"lot_number={$lot_number}&captcha_output={$captcha_output}&pass_token={$pass_token}&gen_time={$gen_time}&captcha_id={$yz_id}&sign_token={$sign_token}");
            $arr = json_decode($data,true);
            if($arr['result'] == "success"){
                $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and qq='{$qq}' limit 1");
                if(!$cha1){
                    $result = array("code"=>-2,"msg"=>"用户不存在");
                }else{
                    if($_SESSION['time_1'] == "" || $_SESSION['time_1'] == null){
                        $yjnr = '[uid：'.$cha1['id'].']'.$cha1['user'].'，您的登录密码为：'.$cha1['pass'];
                        $data = sendMail(''.$cha1['qq'].'@qq.com','找回密码',$yjnr);
                        if($data == true){
                            $result = array("code"=>0,"msg"=>"密码已发送到邮箱请查收邮件");
                            unset( $_SESSION['yzm']);
                            $_SESSION['time_1'] = $times;
                        }else{
                            $result = array("code"=>-3,"msg"=>"验证码发送失败");
                        }
                    }//首次跑码
                    else{
                        $minute = floor((strtotime($times)-strtotime($_SESSION['time_1']))%86400/60);
                        if($minute <= 0){
                            $result = array("code"=>-4,"msg"=>"请勿频繁操作,一分钟后再试");
                        }else{
                            $yjnr = '[uid：'.$cha1['id'].']'.$cha1['user'].'，您的登录密码为：'.$cha1['pass'];
                            $data = sendMail(''.$cha1['qq'].'@qq.com','找回密码',$yjnr);
                            if($data == true){
                                $result = array("code"=>0,"msg"=>"密码已发送到邮箱请查收邮件");
                                unset( $_SESSION['yzm']);
                                $_SESSION['time_1'] = $times;
                            }else{
                                $result = array("code"=>-3,"msg"=>"验证码发送失败");
                            }
                        }
                    }
                }
            }else{
                $result=array("code"=>-1,"msg"=>"验证失败，请重试");
            }
        }
        exit(json_encode($result));
    }//找回密码
    elseif($mod == "setuser"){
        $qq = daddslashes($_REQUEST['qq']);
        $pass = daddslashes($_REQUEST['pass']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }

        if(!empty($pass)) {
            if(mb_strlen($pass,'UTF8') < 6 || mb_strlen($pass,'UTF8') > 15){
                $result = array("code"=>-1,"msg"=>"密码只能是6-15位的字母和数字");
            }elseif(preg_match("/[\x7f-\xff]/", $pass)){
                $result = array("code"=>-1,"msg"=>"密码只能是6-15位的字母和数字");
            }elseif($pass == $cxyh['pass']){
                $result = array("code"=>-2,"msg"=>"新密码不能与旧密码相同");
            }else{
                $DB->query("update 95_user set pass='{$pass}' where id='{$cxyh['id']}'");
                setcookie("dg_tk",'',time() - 3600,'/');
                setcookie("dg_id",'',time() - 3600,'/');
            }
        }
        $DB->query("update 95_user set qq='{$qq}' where id='{$cxyh['id']}'");
        $result = array("code"=>0,"msg"=>"修改成功");

        exit(json_encode($result));
    }//修改登录密码
    elseif($mod == "logout"){
        $result = array("code"=>0,"msg"=>"退出成功");
        setcookie("dg_tk",'',time() - 3600,'/');
        setcookie("dg_id",'',time() - 3600,'/');
        exit(json_encode($result));
    }//注销登录
    elseif($mod == "yecz"){
        $je = daddslashes($_REQUEST['je']);
        $t = daddslashes($_REQUEST['t']);
        $ddh = genRequestSn();
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($je == "" || $t == "") {
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($je < 0.1){
            $result = array("code" => -1, "msg" => "充值金额不能低于0.1元");
        }else{
            $DB->query("insert into `95_dd` (`uid`,`user`,`ddh`,`t`,`price`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$ddh}','{$t}','{$je}','{$times}')");
            $zfurl = "{$http}://{$_SERVER['HTTP_HOST']}/api.php?mod=zf&ddh={$ddh}";
            $result = array("code" => 0,"msg"=>"订单创建成功，正在发起支付...","url"=>$zfurl);
        }
        exit(json_encode($result));
    }//余额充值
    elseif($mod == 'htsj'){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
//            $ktsj = $DB->get_row("select * from 95_data where id=1000");
//            $yhcb = $ktsj['zz_cb'];
            $htcb = $chaoji['zz_cb'];
            if($dg['price'] < $htcb){
                $result = array("code" => -5, "msg" => "后台余额不足");
            }else{
//                $js1 = bcsub($cxyh['price'],$yhcb,2);
                $js2 = bcsub($dg['price'],$htcb,2);
                $js3 = bcsub($yhcb,$htcb,2);
                $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js2}','{$htcb}','用户：{$cxyh['user']}，升级到主站，后台成本：{$htcb}','{$time}','{$times}')");
//                $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js1}','{$yhcb}','升级到主站','{$time}','{$times}')");
//                $DB->query("update 95_user set price='{$js1}' where id='{$cxyh['id']}'");//用户扣费
                $DB->query("update 95_data set price='{$js2}', type ='1' where id='{$dg['id']}'");//后台扣费和升级
                $result = array("code" => 0,"msg"=>"升级成功");
            }
        }
        exit(json_encode($result));
    }//后台升级主站
    elseif($mod == "yesm"){
        $t = daddslashes($_REQUEST['t']);
        $ddh = genRequestSn();
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($cxyh['sm_zt'] != 0 || $cxyh['sm_key'] != null){
            $result = array("code"=>-1,"msg"=>"已支付过了，请直接认证");
        }else{
            $DB->query("insert into `95_smdd` (`uid`,`user`,`ddh`,`t`,`price`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$ddh}','{$t}','{$chaoji['sm_jg']}','{$times}')");
            $zfurl = "{$http}://{$_SERVER['HTTP_HOST']}/api.php?mod=sm&ddh={$ddh}";
            $result = array("code" => 0,"msg"=>"订单创建成功，正在发起支付...","url"=>$zfurl);
        }
        exit(json_encode($result));
    }//实名1----停止使用
    elseif($mod == "zf"){
        $ddh = daddslashes($_REQUEST['ddh']);
        $cha1 = $DB->get_row("select * from 95_dd where uid='{$dg['id']}' and (ddh='{$ddh}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            exit(tz('未登录'));
        }elseif($ddh == "") {
            exit(tz('参数不完整'));
        }elseif(!$cha1){
            exit(tz('订单不存在'));
        }elseif($cha1['zt'] == 2){
            exit(tz('该订单已交易完成'));
        }
        require_once("./lib/epay_submit.class.php");
        $notify_url = "{$http}://{$_SERVER['HTTP_HOST']}/notify_url.php";
        $return_url = "{$http}://{$_SERVER['HTTP_HOST']}/return_url.php";
        $name = "[{$dg['id']}]站点，[{$cxyh['id']}]用户，充值余额：{$cha1['price']}~(充值前余额：{$cxyh['price']})";
        if($cha1['t'] == 1){
            $zffs = 'wxpay';
            $cha_zf_pz = $DB->get_row("select * from 95_zf where id='{$chaoji['wx_pz']}' limit 1");
            if($cha_zf_pz){
                $alipay_config['partner']		= $cha_zf_pz['did'];
                $alipay_config['key']			= $cha_zf_pz['dkey'];
                $alipay_config['sign_type']     = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['transport']     = $http;
                $alipay_config['apiurl']        = $cha_zf_pz['ym'];
            }else{
                exit(tz('未配置支付信息'));
            }
        }elseif($cha1['t'] == 2){
            $zffs = 'alipay';
            $cha_zf_pz = $DB->get_row("select * from 95_zf where id='{$chaoji['zfb_pz']}' limit 1");
            if($cha_zf_pz){
                $alipay_config['partner']		= $cha_zf_pz['did'];
                $alipay_config['key']			= $cha_zf_pz['dkey'];
                $alipay_config['sign_type']     = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['transport']     = $http;
                $alipay_config['apiurl']        = $cha_zf_pz['ym'];
            }else{
                exit(tz('未配置支付信息'));
            }
        }elseif($cha1['t'] == 3){
            $zffs = 'qqpay';
            $cha_zf_pz = $DB->get_row("select * from 95_zf where id='{$chaoji['qq_pz']}' limit 1");
            if($cha_zf_pz){
                $alipay_config['partner']		= $cha_zf_pz['did'];
                $alipay_config['key']			= $cha_zf_pz['dkey'];
                $alipay_config['sign_type']     = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['transport']     = $http;
                $alipay_config['apiurl']        = $cha_zf_pz['ym'];
            }else{
                exit(tz('未配置支付信息'));
            }
        }else{
            exit(tz('非法操作'));
        }
        $parameter = array(
            "pid" => trim($alipay_config['partner']),
            "type" => $zffs,
            "notify_url"	=> $notify_url,
            "return_url"	=> $return_url,
            "out_trade_no"	=> $cha1['ddh'],
            "name"	=> $name,
            "money"	=> $cha1['price'],
            "sitename"	=> $dg['name']
        );
        $alipaySubmit = new AlipaySubmit($alipay_config);
        $html_text = $alipaySubmit->buildRequestForm($parameter);
        echo $html_text;
    }//发起支付
    elseif($mod == "sm"){
        $ddh = daddslashes($_REQUEST['ddh']);
        $cha1 = $DB->get_row("select * from 95_smdd where uid='{$dg['id']}' and (ddh='{$ddh}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            exit(tz('未登录'));
        }elseif($ddh == "") {
            exit(tz('参数不完整'));
        }elseif(!$cha1){
            exit(tz('订单不存在'));
        }elseif($cha1['zt'] == 2){
            exit(tz('该订单已交易完成'));
        }
        require_once("./lib/epay_submit.class.php");
        $notify_url = "{$http}://{$_SERVER['HTTP_HOST']}/notify_url_sm.php";
        $return_url = "{$http}://{$_SERVER['HTTP_HOST']}/return_url_sm.php";
        $name = "[{$dg['id']}]站点，[{$cxyh['id']}]用户验证";
        if($cha1['t'] == 1){
            $zffs = 'wxpay';
        }elseif($cha1['t'] == 2){
            $zffs = 'alipay';
        }elseif($cha1['t'] == 3){
            $zffs = 'qqpay';
        }else{
            exit(tz('非法操作'));
        }
        $parameter = array(
            "pid" => trim($alipay_config['partner']),
            "type" => $zffs,
            "notify_url"	=> $notify_url,
            "return_url"	=> $return_url,
            "out_trade_no"	=> $cha1['ddh'],
            "name"	=> $name,
            "money"	=> $cha1['price'],
            "sitename"	=> $dg['name']
        );
        $alipaySubmit = new AlipaySubmit($alipay_config);
        $html_text = $alipaySubmit->buildRequestForm($parameter);
        echo $html_text;
    }//发起实名支付----停止使用
    elseif($mod == "smzf"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($cxyh['sm_zt'] == 1){
            $result = array("code"=>-1,"msg"=>"您已支付过实名费用,无需再次支付");
        }elseif($cxyh['sm_key'] != "" || $cxyh['sm_key'] != null){
            $result = array("code"=>-2,"msg"=>"已实名");
        }elseif($cxyh['price'] < $chaoji['sm_jg']){
            $result = array("code" => -3, "msg" => "余额不足，请先充值");
        }elseif($dg['price'] < $chaoji['sm_jg']){
            $result = array("code" => -4, "msg" => "后台余额不足，请联系网站管理员");
        }else{
            $js1 = bcsub($dg['price'],$chaoji['sm_jg'],2);
            $js2 = bcsub($cxyh['price'],$chaoji['sm_jg'],2);
            $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','1','{$dg['price']}','{$js1}','{$chaoji['sm_jg']}','用户：{$cxyh['user']}，实名认证','{$time}','{$times}')");
            $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js2}','{$chaoji['sm_jg']}','实名认证','{$time}','{$times}')");
            $DB->query("update 95_user set price='{$js2}',sm_zt='1' where id='{$cxyh['id']}'");//用户扣费
            $DB->query("update 95_data set price='{$js1}' where id='{$dg['id']}'");//后台扣费
            $result = array("code"=>0,"msg"=>"支付成功");
        }
        exit(json_encode($result));
    }
    elseif($mod == "get_sm"){
        $xm = daddslashes($_REQUEST['xm']);
        $zjhm = daddslashes($_REQUEST['zjhm']);
        $zjlx = daddslashes($_REQUEST['zjlx']);
        $hm = md5($zjhm);
        if($zjlx == 1){
            $zjlxs = 'IDENTITY_CARD';
        }elseif($zjlx == 2){
            $zjlxs = 'HOME_VISIT_PERMIT_HK_MC';
        }elseif($zjlx == 3){
            $zjlxs = 'HOME_VISIT_PERMIT_TAIWAN';
        }elseif($zjlx == 4){
            $zjlxs = 'RESIDENCE_PERMIT_HK_MC';
        }elseif($zjlx == 5){
            $zjlxs = 'RESIDENCE_PERMIT_TAIWAN';
        }
        $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and (sm_hm='{$hm}' && sm_key!=null) limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($xm == "" || $zjhm == "" || $zjlx == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($cxyh['sm_zt'] != 1){
            $result = array("code" => -3, "msg" => "请先支付");
        }elseif($zjlx < 1 || $zjlx > 5){
            $result = array("code" => -1, "msg" => "证件类型不存在");
        }elseif($cha1){
            $result = array("code" => -2, "msg" => "该实名信息已被其他用户绑定");
        }else{
            $dgapi = get_curl($chaoji['sm_api'],"pid={$chaoji['sm_id']}&key={$chaoji['sm_key']}&mod=certify&cert_name={$xm}&cert_no={$zjhm}&cert_type={$zjlxs}&biz_code=SMART_FACE&return_url={$http}://{$_SERVER['HTTP_HOST']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $sm_xm = md5($xm);
                $sm_hm = md5($zjhm);
                $DB->query("update 95_user set sm_xm='{$sm_xm}',sm_hm='{$sm_hm}',sm_tk='{$arr['token']}' where id='{$cxyh['id']}'");
                $result = array("code"=>0,"msg"=>"请求成功","token"=>$arr['token'],"certifyurl"=>$arr['certifyurl']);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//发起实名请求
    elseif($mod == "queryrzjg"){
        $token = daddslashes($_REQUEST['token']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($token == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $dgapi = get_curl($chaoji['sm_api'],"pid={$chaoji['sm_id']}&key={$chaoji['sm_key']}&mod=query&token={$token}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $sm_xm = md5($arr['cert_name']);
                $sm_hm = md5($arr['cert_no']);
                $sm_key = $arr['smkey'];
                if($arr['passed'] == "T"){
                    $DB->query("update 95_user set sm_xm='{$sm_xm}',sm_hm='{$sm_hm}',sm_key='{$sm_key}',sm_zt='1' where id='{$cxyh['id']}'");
                    $result = array("code"=>0,"msg"=>"认证成功","data"=>$dgapi);
                }else{
                    $result = array("code"=>-1,"msg"=>"认证未通过","data"=>$dgapi);
                }
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//查询认证结果
    elseif($mod == "ddlist"){
        $d = daddslashes($_REQUEST['d']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            if($d == "" || $d == null){
                $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and (user='{$cxyh['id']}' && ddh='{$d}')";
            }
            $numrows = $DB->count("SELECT count(*) from 95_dd WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到订单记录");
            }else{

                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_dd WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        'ddh'=>$res['ddh'],
                        't'=>$res['t'],
                        'price'=>$res['price'],
                        't1'=>$res['t1'],
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//订单列表
    elseif($mod == "yelist"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_yhyejl WHERE uid='{$dg['id']}' and user='{$cxyh['id']}'");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到余额记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_yhyejl WHERE uid='{$dg['id']}' and user='{$cxyh['id']}' order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        't'=>$res['t'],
                        'c1'=>$res['c1'],
                        'c2'=>$res['c2'],
                        'c3'=>$res['c3'],
                        'msg'=>$res['ms'],
                        'time'=>$res['t2']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//余额记录列表
    elseif($mod == "qqlist"){
        $q = daddslashes($_REQUEST['q']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            if($q == "" || $q == null){
                $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and (user='{$cxyh['id']}' && qq='{$q}')";
            }
            $numrows = $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到相关记录");
            }else{
                $pagesize = 6;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        'qq'=>$res['qq'],
                        'nick'=>$res['nick'],
                        'ztc'=>qqztcss($res['zt']),
                        'zt'=>qqzt($res['zt']),
                        'dq'=>gjdq($res['area']),
                        'exetm'=>$res['exetm'],
                        'time'=>$res['t2']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//挂机列表
    elseif($mod == "hdlist"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
            $numrows = $DB->count("SELECT count(*) from 95_hd WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到相关记录");
            }else{
                $pagesize = 6;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_hd WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        'ddh'=>$res['mid'],
                        'xm'=>$res['xm'],
                        'num'=>$res['num'],
                        'unit'=>$res['unit'],
                        't1'=>$res['t1'],
                        't2'=>$res['t2'],
                        'zt'=>$res['zt'],
                        'dhqq'=>$res['dhqq']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//活动兑换列表
    elseif($mod == "shouhou"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == "" || $t < 1 || $t > 2){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            if($t == 1){
                if($dg['shouhou1'] == "" || $dg['shouhou1'] == null){
                    $result = array("code" => -1, "msg" => "管理员还未设置售后信息");
                }else{
                    $result = array("code" => 0, "text" => $dg['shouhou1']);
                }
            }elseif($t == 2){
                if($dg['shouhou2'] == "" || $dg['shouhou2'] == null){
                    $result = array("code" => -1, "msg" => "管理员还未设置售后信息");
                }else{
                    $result = array("code" => 0, "text" => $dg['shouhou2']);
                }
            }
        }
        exit(json_encode($result));
    }//售后信息
    elseif($mod == "ktfz"){
        $qz = daddslashes($_REQUEST['qz']);
        $hz = daddslashes($_REQUEST['hz']);
        $lx = daddslashes($_REQUEST['lx']);
        $djym = $qz.'.'.$hz;
        $cah1 = $DB->get_row("select * from 95_data where (u1='{$djym}' or u2='{$djym}') limit 1");
        $cah3 = $DB->get_row("select * from 95_fzdd where url='{$djym}' limit 1");
        $cah2 = $DB->get_row("select * from 95_hz where hz='{$hz}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($qz == "" || $hz == "" || $lx == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($dg['ktfz'] != 1){
            $result = array("code" => -1, "msg" => "分站开通功能暂时已关闭");
        }elseif($cah1 || $cah3){
            $result = array("code" => -2, "msg" => "域名已存在请更换后再试");
        }elseif($lx < 1 || $lx > 4){
            $result = array("code" => -3, "msg" => "网站类型不存在");
        }else{
            if($lx == 1){
                $yhcb = $dg['zz_cb'];
                $htcb = $chaoji['zz_cb'];
                $bt = '主站';
            }elseif($lx == 2){
                $yhcb = $dg['pj_cb'];
                $htcb = $chaoji['pj_cb'];
                $bt = '普及版分站';
            }elseif($lx == 3){
                $yhcb = $dg['zy_cb'];
                $htcb = $chaoji['zy_cb'];
                $bt = '专业版分站';
            }elseif($lx == 4){
                $yhcb = $dg['zx_cb'];
                $htcb = $chaoji['zx_cb'];
                $bt = '尊享版分站';
            }
            if($cxyh['price'] < $yhcb){
                $result = array("code" => -4, "msg" => "余额不足");
            }elseif($dg['price'] < $htcb){
                $result = array("code" => -5, "msg" => "后台余额不足");
            }else{
                $js1 = bcsub($cxyh['price'],$yhcb,2);
                $js2 = bcsub($dg['price'],$htcb,2);
                $js3 = bcsub($yhcb,$htcb,2);
                $ddh = genRequestSn();
                $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js2}','{$htcb}','用户：{$cxyh['user']}，搭建{$bt}，后台成本：{$htcb}，用户成本：{$yhcb}，利润：{$js3}','{$time}','{$times}')");
                $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js1}','{$yhcb}','搭建{$bt}','{$time}','{$times}')");
                $DB->query("update 95_user set price='{$js1}' where id='{$cxyh['id']}'");//用户扣费
                $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");//后台扣费
                $id = $DB->insert("insert into `95_fzdd` (`uid`,`user`,`ddh`,`lx`,`url`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$ddh}','{$lx}','{$djym}','{$time}','{$times}')");

                $cah1 = $DB->get_row("select * from 95_fzdd where uid='{$dg['id']}' and (user='{$cxyh['id']}' && id='{$id}') limit 1");
                $miyao = getkm(32);
                $cjwz = $DB->insert("insert into `95_data` (`sjzz_id`,`ktsj_id`,`type`,`name`,`qq`,`u1`,`miyao`,`t1`,`t2`) values ('{$dg['sjzz_id']}','{$dg['id']}','{$cah1['lx']}','{$qz}','{$cxyh['qq']}','{$cah1['url']}','{$miyao}','{$time}','{$times}')");
                $cjyh = $DB->insert("insert into `95_user` (`uid`,`t`,`user`,`pass`,`qq`,`price`,`t1`,`t2`,`sm_zt`,`sm_xm`,`sm_hm`,`sm_key`,`sm_tk`) values ('{$cjwz}','1','{$cxyh['user']}','{$cxyh['pass']}','{$cxyh['qq']}','{$js1}','{$time}','{$times}','{$cxyh['sm_zt']}','{$cxyh['sm_xm']}','{$cxyh['sm_hm']}','{$cxyh['sm_key']}','{$cxyh['sm_tk']}')");
                $DB->query("delete from 95_user where id = " . $cxyh['id']);
                $DB->query("update 95_data set admin_id='{$cjyh}' where id='{$cjwz}'");
                $DB->query("update 95_fzdd set zt='1',did='{$cjwz}' where id='{$cah1['id']}'");

                $result = array("code"=>0,"msg"=>"搭建成功","ddh"=>$ddh, "url"=> $cah1['url']);
            }
        }
        exit(json_encode($result));
    }//搭建站点
    elseif($mod == "ktfzlist"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_fzdd WHERE uid='{$dg['id']}' and user='{$cxyh['id']}'");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到相关记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_fzdd WHERE uid='{$dg['id']}' and user='{$cxyh['id']}' order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    if($res['zt'] == 1){
                        $cxname = $DB->get_row("select * from 95_data where id='{$res['did']}' limit 1");
                        $name = $cxname['name'];
                    }elseif($res['zt'] == 2){
                        $name = '-';
                    }

                    $data[]=array(
                        'id'=>$res['id'],
                        'ddh'=>$res['ddh'],
                        'name'=>$name,
                        'lx'=>$res['lx'],
                        'url'=>$res['url'],
                        'time'=>$res['t2'],
                        'zt'=>$res['zt'],
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//我已搭建的分站列表
    elseif($mod == "bcfzxx"){
        $id = daddslashes($_REQUEST['id']);
        $wzmc = daddslashes($_REQUEST['wzmc']);
        $user = daddslashes($_REQUEST['user']);
        $pass = daddslashes($_REQUEST['pass']);
        $lxqq = daddslashes($_REQUEST['lxqq']);
        $cah1 = $DB->get_row("select * from 95_fzdd where uid='{$dg['id']}' and (user='{$cxyh['id']}' && id='{$id}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $wzmc == "" || $user == "" || $pass == "" || $lxqq == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(mb_strlen($user,'UTF8') < 6 || mb_strlen($user,'UTF8') > 15){
            $result = array("code"=>-1,"msg"=>"用户名只能是6-15位的字母和数字");
        }elseif(mb_strlen($pass,'UTF8') < 6 || mb_strlen($pass,'UTF8') > 15){
            $result = array("code"=>-2,"msg"=>"密码只能是6-15位的字母和数字");
        }elseif(mb_strlen($lxqq,'UTF8') < 5 || mb_strlen($lxqq,'UTF8') > 11){
            $result = array("code"=>-3,"msg"=>"QQ账号不合法");
        }elseif(preg_match("/[\x7f-\xff]/", $user) || preg_match("/[\x7f-\xff]/", $pass) || preg_match("/[\x7f-\xff]/", $lxqq)){
            $result = array("code"=>-4,"msg"=>"账号/密码/QQ不能存在中文");
        }elseif(!$cah1){
            $result = array("code"=>-5,"msg"=>"订单不存在");
        }else{
            $miyao = getkm(32);
            $cjwz = $DB->insert("insert into `95_data` (`sjzz_id`,`ktsj_id`,`type`,`name`,`qq`,`u1`,`miyao`,`t1`,`t2`) values ('{$dg['sjzz_id']}','{$dg['id']}','{$cah1['lx']}','{$wzmc}','{$lxqq}','{$cah1['url']}','{$miyao}','{$time}','{$times}')");
            $cjyh = $DB->insert("insert into `95_user` (`uid`,`t`,`user`,`pass`,`qq`,`t1`,`t2`,`sm_zt`,`sm_xm`,`sm_hm`,`sm_key`,`sm_tk`) values ('{$cjwz}','1','{$user}','{$pass}','{$lxqq}','{$time}','{$times}','{$cxyh['sm_zt']}','{$cxyh['sm_xm']}','{$cxyh['sm_hm']}','{$cxyh['sm_key']}','{$cxyh['sm_tk']}')");
            $DB->query("update 95_data set admin_id='{$cjyh}' where id='{$cjwz}'");
            $DB->query("update 95_fzdd set zt='1',did='{$cjwz}' where id='{$cah1['id']}'");
            $result = array("code"=>0,"msg"=>"保存成功");
        }
        exit(json_encode($result));
    }//补充分站信息
    elseif($mod == "zhqq"){
        $qq = daddslashes($_REQUEST['qq']);
        $pass = daddslashes($_REQUEST['pass']);
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整[1]");
        }elseif($t < 1 || $t > 3){
            $result = array("code" => -1, "msg" => "找回方式不存在");
        }else{
            if($t == 1){
                $cahqq = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
                if($qq == "" || $pass == ""){
                    $result = array("code" => -2000, "msg" => "参数不完整[2]");
                }elseif(!$cahqq){
                    $result = array("code" => -2, "msg" => "该QQ账号还未下单代练");
                }elseif($cahqq['user'] == $cxyh['id']){
                    $result = array("code" => -3, "msg" => "该QQ账号已在当前用户旗下");
                }elseif($cahqq['pass'] != $pass){
                    $result = array("code" => -4, "msg" => "账号或密码错误");
                }else{
                    $DB->query("update 95_qq set user='{$cxyh['id']}' where id='{$cahqq['id']}'");
                    $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到当前列表");
                }
            }
            elseif($t == 2){
                if($qq == "" || $pass == ""){
                    $result = array("code" => -2000, "msg" => "参数不完整[3]");
                }else{
                    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&xid=1376&qq={$qq}");
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        if($arr['status'] == 0){
                            $result = array("code" => -5, "msg" => "此账号在旧版本系统中已到期不支持找回,请通过本站直接下单代挂");
                        }elseif($arr['status'] == 1 || $arr['status'] == 2  || $arr['status'] == 10  || $arr['status'] == 11  || $arr['status'] == 12  || $arr['status'] == 13  || $arr['status'] == 14  || $arr['status'] == 20){
                            $mmjm = md5($pass);
                            if($mmjm != $arr['conf']['pass']){
                                $result = array("code" => -4, "msg" => "账号或密码错误");
                            }else{
                                $cahqq = $DB->get_row("select * from 95_qq where qq='{$qq}' limit 1");
                                if($cahqq){
                                    if($cahqq['user'] == $cxyh['id']){
                                        $result = array("code" => -3, "msg" => "该QQ账号已在当前用户旗下");
                                    }else{
                                        if($cahqq['uid'] == $dg['id']){//本站
                                            $DB->query("update 95_qq set user='{$cxyh['id']}' where id='{$cahqq['id']}'");
                                            $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到当前列表");
                                        }else{
                                            $DB->query("update 95_qq set uid='{$dg['id']}',user='{$cxyh['id']}' where id='{$cahqq['id']}'");
                                            $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到当前列表");
                                        }
                                    }
                                }else{
                                    $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`exetm`,`t1`,`t2`,`zt`) values ('{$dg['id']}','{$cxyh['id']}','{$arr['qid']}','{$arr['conf']['nick']}','{$arr['qq']}','{$pass}','{$arr['conf']['area']}','{$arr['conf']['exetm']}','{$time}','{$times}','{$arr['status']}')");
                                    $result = array("code" => 0, "msg" => "QQ：{$arr['qq']}已找回到当前列表");
                                }
                            }
                        }else{
                            $result = array("code" => -6, "msg" => "该账号状态异常无法找回");
                        }
                    }elseif($arr['ret'] == -2003){
                        $result = array("code" => -7, "msg" => "数据不存在");
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }
            }
            elseif($t == 3){
                $yxzh = daddslashes($_REQUEST['yxzh']);
                $code = daddslashes($_REQUEST['code']);
                if($yxzh == "" || $code == ""){
                    $result = array("code" => -2000, "msg" => "参数不完整[4]");
                }elseif($code != $_SESSION['yxyzm']){
                    $result = array("code" => -8, "msg" => "验证码错误");
                }else{
                    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&xid=1376&qq={$yxzh}");
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        if($arr['status'] == 0){
                            $result = array("code" => -5, "msg" => "此账号在旧版本系统中已到期不支持找回,请通过本站直接下单代挂");
                        }elseif($arr['status'] == 1 || $arr['status'] == 2  || $arr['status'] == 10  || $arr['status'] == 11  || $arr['status'] == 12  || $arr['status'] == 13  || $arr['status'] == 14  || $arr['status'] == 20){
                            $cahqq = $DB->get_row("select * from 95_qq where qq='{$yxzh}' limit 1");
                            if($cahqq){
                                if($cahqq['user'] == $cxyh['id']){
                                    $result = array("code" => -3, "msg" => "该QQ账号已在当前用户旗下");
                                }else{
                                    if($cahqq['uid'] == $dg['id']){//本站
                                        $DB->query("update 95_qq set user='{$cxyh['id']}' where id='{$cahqq['id']}'");
                                        $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到当前列表");
                                    }else{
                                        $DB->query("update 95_qq set uid='{$dg['id']}',user='{$cxyh['id']}' where id='{$cahqq['id']}'");
                                        $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到当前列表");
                                    }
                                }
                            }else{
                                $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`exetm`,`t1`,`t2`,`zt`) values ('{$dg['id']}','{$cxyh['id']}','{$arr['qid']}','{$arr['conf']['nick']}','{$arr['qq']}','{$pass}','{$arr['conf']['area']}','{$arr['conf']['exetm']}','{$time}','{$times}','{$arr['status']}')");
                                $result = array("code" => 0, "msg" => "QQ：{$arr['qq']}已找回到当前列表");
                            }
                        }else{
                            $result = array("code" => -6, "msg" => "该账号状态异常无法找回");
                        }
                    }elseif($arr['ret'] == -2003){
                        $result = array("code" => -7, "msg" => "数据不存在");
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }
            }
            else{
                $result=array("code"=>-1000,"msg"=>"非法请求");
            }
        }
        exit(json_encode($result));
    }//找回账号
    elseif($mod == "getcode"){
        $yxzh = daddslashes($_REQUEST['yxzh']);
        $cah1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (user='{$cxyh['id']}' && qq='{$yxzh}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($yxzh == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($cah1){
            $result = array("code" => -1, "msg" => "此账号已在您的列表，无需找回");
        }else{
            $_SESSION['yxyzm'] = getcode(6);
            $yjnr = '验证码：'.$_SESSION['yxyzm'];
            $data = sendMail(''.$yxzh.'@qq.com','账号找回',$yjnr);
            if($data == true){
                $result = array("code"=>0,"msg"=>"验证码发送成功，请留意QQ消息");
            }else{
                $result = array("code"=>-2,"msg"=>"验证码发送失败");
            }
        }
        exit(json_encode($result));
    }
    elseif($mod == "sendsms_r"){
        $sjh = daddslashes($_REQUEST['sjh']);

        $lot_number = daddslashes($_REQUEST['lot_number']);
        $captcha_output = daddslashes($_REQUEST['captcha_output']);
        $pass_token = daddslashes($_REQUEST['pass_token']);
        $gen_time = daddslashes($_REQUEST['gen_time']);

        if($user_login != 1){
            $result = array("code" => -3000,"msg"=>"未登录");
        }elseif($sjh == "" || $lot_number == "" || $captcha_output == "" || $pass_token == "" || $gen_time == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($cxyh['sjh'] != null || $cxyh['sjh'] != ""){
            $result = array("code" => -2, "msg" => "您已绑定手机号");
        }else{
            $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and sjh='{$sjh}' limit 1");
            if($cha1){
                $result = array("code" => -3, "msg" => "该手机号已被其他用户绑定");
            }else{
                $sign_token = hash_hmac('sha256', $lot_number, $yz_key);
                $data = get_curl($yz_server,"lot_number={$lot_number}&captcha_output={$captcha_output}&pass_token={$pass_token}&gen_time={$gen_time}&captcha_id={$yz_id}&sign_token={$sign_token}");
                $arr = json_decode($data,true);
                if($arr['result'] == "success"){
                    $dgapi = get_curl(str_ireplace('daigua', 'sms', $chaoji['jsy_api']),"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=sendsms&phone={$sjh}&userip=".get_client_ip());
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $result = array("code"=> 0,"msg"=>"验证码发送成功，请留意手机短信");
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }else{
                    $result=array("code"=>-1,"msg"=>"验证失败，请重试");
                }
            }
        }
        exit(json_encode($result));
    }//手机号认证请求-发送验证吗
    elseif($mod == "smscode_r"){
        $sjh = daddslashes($_REQUEST['sjh']);
        $code = daddslashes($_REQUEST['code']);

        $lot_number = daddslashes($_REQUEST['lot_number']);
        $captcha_output = daddslashes($_REQUEST['captcha_output']);
        $pass_token = daddslashes($_REQUEST['pass_token']);
        $gen_time = daddslashes($_REQUEST['gen_time']);

        if($user_login != 1){
            $result = array("code" => -3000,"msg"=>"未登录");
        }elseif($sjh == "" || $code == "" || $lot_number == "" || $captcha_output == "" || $pass_token == "" || $gen_time == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($cxyh['sjh'] != null || $cxyh['sjh'] != ""){
            $result = array("code" => -2, "msg" => "您已绑定手机号");
        }else{
            $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and sjh='{$sjh}' limit 1");
            if($cha1){
                $result = array("code" => -3, "msg" => "该手机号已被其他用户绑定");
            }else{
                $sign_token = hash_hmac('sha256', $lot_number, $yz_key);
                $data = get_curl($yz_server,"lot_number={$lot_number}&captcha_output={$captcha_output}&pass_token={$pass_token}&gen_time={$gen_time}&captcha_id={$yz_id}&sign_token={$sign_token}");
                $arr = json_decode($data,true);
                if($arr['result'] == "success"){
                    $dgapi = get_curl(str_ireplace('daigua', 'sms', $chaoji['jsy_api']),"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=smscode&phone={$sjh}&code={$code}");
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $result = array("code"=> 0,"msg"=>"绑定成功");
                        $DB->query("update 95_user set sjh='{$sjh}' where id='{$cxyh['id']}'");
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }else{
                    $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                }
            }
        }
        exit(json_encode($result));
    }//手机号认证请求-提交验证吗
    /*elseif($mod == "bdsj_qq"){
        $id = daddslashes($_REQUEST['id']);

        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
            if(!$cha1){
                $result = array("code"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&number={$cxyh['sjh']}");
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $result = array("code"=>0,"msg"=>"手机号绑定成功");
                }else{
                    $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                }
            }
        }
        exit(json_encode($result));
    }*///自动绑定手机号-首次进入页面
    elseif($mod == "hddh"){
        $id = daddslashes($_REQUEST['id']);
        $qq = daddslashes($_REQUEST['qq']);

        $lot_number = daddslashes($_REQUEST['lot_number']);
        $captcha_output = daddslashes($_REQUEST['captcha_output']);
        $pass_token = daddslashes($_REQUEST['pass_token']);
        $gen_time = daddslashes($_REQUEST['gen_time']);

        if($user_login != 1){
            $result = array("code" => -3000,"msg"=>"未登录");
        }elseif($id == "" || $qq == "" || $lot_number == "" || $captcha_output == "" || $pass_token == "" || $gen_time == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $sign_token = hash_hmac('sha256', $lot_number, $yz_key);
            $data = get_curl($yz_server,"lot_number={$lot_number}&captcha_output={$captcha_output}&pass_token={$pass_token}&gen_time={$gen_time}&captcha_id={$yz_id}&sign_token={$sign_token}");
            $arr = json_decode($data,true);
            if($arr['result'] == "success"){
                $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
                $cha2 = $DB->get_row("select * from 95_hd where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
                if(!$cha1){
                    $result = array("code" => -1, "msg" => "该QQ未在本站下单不能参与此兑换活动");
                }elseif(!$cha2){
                    $result = array("code" => -2, "msg" => "订单不存在");
                }elseif($cha2['zt'] != 1){
                    $result = array("code" => -3, "msg" => "订单不存在或已被兑换");
                }elseif($cha2['zt'] == 1){
                    if($cha2['unit'] == "e"){
                        $dhdw = '永久';
                    }elseif($cha2['unit'] == "d"){
                        $dhdw = $cha2['num'].'天';
                    }elseif($cha2['unit'] == "m"){
                        $dhdw = $cha2['num'].'月';
                    }elseif($cha2['unit'] == "y"){
                        $dhdw = $cha2['num'].'年';
                    }else{
                        $dhdw = '未知';
                    }
                    $sp_name = dgxm($cha2['xm'])." x ".$dhdw;

                    $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qid={$cha1['qid']}&xm={$cha2['xm']}&num={$cha2['num']}&unit={$cha2['unit']}&rid={$cha2['rid']}");
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $DB->query("update 95_hd set zt='2',t2='{$times}',dhqq='{$cha1['qq']}',dhyh='{$cha1['user']}' where id='{$cha2['id']}'");
                        $cha3 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$cha1['user']}' limit 1");
                        $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','1','{$dg['price']}','0','0','用户：{$cxyh['user']}，QQ：{$qq}兑换，{$sp_name}','{$time}','{$times}')");
                        $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['user']}','2','{$cha3['price']}','0','0','QQ：{$qq}兑换，{$sp_name}','{$time}','{$times}')");
                        $result = array("code"=>0,"msg"=>"兑换成功");
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }else{
                    $result = array("code" => -4, "msg" => "未知的订单状态");
                }
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//活动兑换

    elseif($mod == "dljg"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            if($t == 1){
                $result = array("code" => 0, "jg" => $dg['qt_dl_jg']);
            }elseif($t == 2){
                $result = array("code" => 0, "jg" => $dg['by_dl_jg']);
            }elseif($t == 3){
                $result = array("code" => 0, "jg" => $dg['zs_dl_jg']);
            }else{
                $result = array("code" => -1, "msg" => "非法操作");
            }
        }
        exit(json_encode($result));
    }//代理价格查询
    elseif($mod == "ktdl"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 1 || $t > 3){
            $result = array("code" => -1, "msg" => "代理等级不存在");
        }else{
            if($t == 1){
                $yhjg = $dg['qt_dl_jg'];
                $cbjg = $chaoji['qt_dl_jg'];
                $dlname = '青铜代理';
                $dlt = 2;
            }elseif($t == 2){
                $yhjg = $dg['by_dl_jg'];
                $cbjg = $chaoji['by_dl_jg'];
                $dlname = '白银代理';
                $dlt = 3;
            }elseif($t == 3){
                $yhjg = $dg['zs_dl_jg'];
                $cbjg = $chaoji['zs_dl_jg'];
                $dlname = '钻石代理';
                $dlt = 4;
            }

            if($cxyh['price'] < $yhjg){
                $result = array("code" => -2, "msg" => "余额不足，请先充值");
            }elseif($dg['price'] < $cbjg){
                $result = array("code" => -3, "msg" => "后台余额不足，请联系售后");
            }else{
                $js1 = bcsub($cxyh['price'],$yhjg,2);
                $js2 = bcsub($dg['price'],$cbjg,2);
                if($cxyh['daili'] != 1){//已经是代理
                    if($t == 1){
                        if($cxyh['daili'] >= 2){
                            $result = array("code" => -4, "msg" => "不能降级或已是最高等级代理[1]");
                            exit(json_encode($result));
                        }
                    }elseif($t == 2){
                        if($cxyh['daili'] >= 3){
                            $result = array("code" => -4, "msg" => "不能降级或已是最高等级代理[2]");
                            exit(json_encode($result));
                        }
                    }elseif($t == 3){
                        if($cxyh['daili'] == 4){
                            $result = array("code" => -4, "msg" => "不能降级或已是最高等级代理[3]");
                            exit(json_encode($result));
                        }
                    }

                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js2}','{$cbjg}','用户：{$cxyh['user']}，升级{$dlname}','{$time}','{$times}')");
                    $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js1}','{$yhjg}','升级{$dlname}','{$time}','{$times}')");
                    $DB->query("update 95_user set price='{$js1}',daili='{$dlt}' where id='{$cxyh['id']}'");
                    $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");
                    $result = array("code" => 0, "msg" => "已升级到，{$dlname}");

                }else{
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js2}','{$cbjg}','用户：{$cxyh['user']}，开通{$dlname}','{$time}','{$times}')");
                    $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js1}','{$yhjg}','开通{$dlname}','{$time}','{$times}')");
                    $DB->query("update 95_user set price='{$js1}',daili='{$dlt}' where id='{$cxyh['id']}'");
                    $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");
                    $result = array("code" => 0, "msg" => "成功开通，{$dlname}");
                }
            }
        }
        exit(json_encode($result));
    }//开通代理
    elseif($mod == "sckm"){
        $t = daddslashes($_REQUEST['t']);
        $sc = daddslashes($_REQUEST['sc']);
        $dw = daddslashes($_REQUEST['dw']);
        $z = daddslashes($_REQUEST['z']);
        if($z == 1){
            $scsl = 1;
        }elseif($z == 2){
            $scsl = 5;
        }elseif($z == 3){
            $scsl = 50;
        }elseif($z == 4){
            $scsl = 100;
        }else{
            $scsl = 1;
        }
        $numrows = $DB->count("SELECT count(*) from 95_km WHERE uid='{$dg['id']}' and (user='{$cxyh['id']}' && zt='1')");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == "" || $sc == "" || $dw == "" || $z == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($cxyh['daili'] <= 1){
            $result = array("code" => -1, "msg" => "您还不是代理无法生成卡密");
        }elseif($sc < 1 || $sc > 12){
            $result = array("code" => -2, "msg" => "时长不能低于1超过12");
        }elseif($dw < 1 || $dw > 3){
            $result = array("code" => -3, "msg" => "错误的时长单位");
        }elseif($z < 1 || $z > 4){
            $result = array("code" => -4, "msg" => "生成数量不合法");
        }elseif($numrows >= 5000000){
            $result = array("code" => -5, "msg" => "当前账户未使用的卡密已达5000000张上限");
        }else{
            $data = array();
            if($t == "ut"){//豪华全套
                $qzhui = 'HHQT-';
            }elseif($t == "dt"){//等级套装
                $qzhui = 'DJTZ-';
            }elseif($t == "kz"){//签到套装
                $qzhui = 'QDTZ-';
            }elseif($t == "zl"){//扩展套装
                $qzhui = 'KZTZ-';
            }elseif($t == "tz"){//签到扩展
                $qzhui = 'QDTS-';
            }elseif($t == "pc" ||$t == "yy" || $t == "sq" || $t == "xz" || $t == "gj" || $t == "sy" || $t == "yd" || $t == "kj" || $t == "ws" || $t == "cm" || $t == "hy" || $t == "dh" || $t == "hz" || $t == "lz" || $t == "ht" || $t == "mc" || $t == "sp" || $t == "sw" || $t == "dr" || $t == "ql" || $t == "cd" || $t == "cc" || $t == "re" || $t == "xy" || $t == "lv" || $t == "mg" || $t == "kg" || $t == "sj"){
                $qzhui = 'DX-';
            }else{
                $qzhui = 'DX-';
            }

            for ($x=1; $x<=$scsl; $x++) {
                $kami = $qzhui.getkm(16);
                $DB->query("insert into `95_km` (`uid`,`user`,`km`,`lx`,`sc`,`dw`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$kami}','{$t}','{$sc}','{$dw}','{$time}','{$times}')");
                $data[] = array('km'=>$kami);
            }

            $result=array("code"=>0,"msg"=>"成功生成{$scsl}张卡密","data"=>$data);
        }
        exit(json_encode($result));
    }//生成卡密
    elseif($mod == "kmlist"){
        $k = daddslashes($_REQUEST['k']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            if($k == "" || $k == null){
                $sql = "uid='{$dg['id']}' and user='{$cxyh['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and (user='{$cxyh['id']}' && km='{$k}')";
            }
            $numrows = $DB->count("SELECT count(*) from 95_km WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到卡密记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_km WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    if($res['dw'] == 1){
                        $kmlx = dgxm($res['lx']).' x '.$res['sc'].'月';
                    }elseif($res['dw'] == 2){
                        $kmlx = dgxm($res['lx']).' x '.$res['sc'].'年';
                    }elseif($res['dw'] == 3){
                        $kmlx = dgxm($res['lx']).' x 永久';
                    }

                    if($res['zt'] == 1){
                        $sysj = '-';
                        $syz = '-';
                    }elseif($res['zt'] == 2){
                        $sysj = format_date(strtotime($res['t4']));
                        $syz = '用户：'.$res['syz'].'，QQ：'.$res['yzq'];
                    }

                    $data[]=array(
                        'id'=>$res['id'],
                        'km'=>$res['km'],
                        'lx'=>$kmlx,
                        'scsj'=>format_date(strtotime($res['t2'])),
                        'sysj'=>$sysj,
                        'syz'=>$syz,
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//卡密列表
    elseif($mod == "kmdel"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_km where uid='{$dg['id']}' and (user='{$cxyh['id']}' && id='{$id}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($cxyh['daili'] <= 1){
            $result = array("code"=>-1,"msg"=>"您还不是代理无法操作");
        }elseif($id == "" || !$cha1){
            $result = array("code"=>-2,"msg"=>"卡密不存在");
        }else{
            $DB->query("DELETE FROM 95_km WHERE id='{$cha1['id']}'");
            $result = array("code"=>0,"msg"=>"删除成功");
        }
        exit(json_encode($result));
    }//删除卡密

    elseif($mod == "jcqq"){
        $qq = daddslashes($_REQUEST['qq']);
        $pass = daddslashes($_REQUEST['pass']);
        $dq = daddslashes($_REQUEST['dq']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($qq == "" || $pass == "" || $dq == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(preg_match("/[\x7f-\xff]/", $qq) || preg_match("/[\x7f-\xff]/", $pass)){
            $result = array("code"=>-1,"msg"=>"账号或密码不能存在中文");
        }elseif(mb_strlen($qq,'UTF8') < 5 || mb_strlen($qq,'UTF8') > 10){
            $result = array("code"=>-2,"msg"=>"账号不合法");
        }elseif(mb_strlen($pass,'UTF8') < 5 || mb_strlen($pass,'UTF8') > 30){
            $result = array("code"=>-3,"msg"=>"密码不合法");
        }else{
            if($cha1){//系统存在此账号
                if($cha1['user'] != $cxyh['id']){
                    $result = array("code"=>-4,"msg"=>"该账号已被其他用户下单，使用找回QQ功能可同步到当前用户");
                }else{
                    $result = array("code"=>0,"msg"=>"ok");
                    $_SESSION['xdqq'] = $qq;
                    $_SESSION['xdmm'] = $pass;
                    $_SESSION['xddq'] = $dq;
                }
            }else{//新添加
                $result = array("code"=>0,"msg"=>"ok");
                $_SESSION['xdqq'] = $qq;
                $_SESSION['xdmm'] = $pass;
                $_SESSION['xddq'] = $dq;
            }
        }
        exit(json_encode($result));
    }//检测下单
    elseif($mod == "dgxm"){
        $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=item");
        $arr = json_decode($dgapi,true);
        if($arr['ret'] == 0){
            $data = array();
            foreach ($arr['data'] as $xm=>$arr1){
                if($arr1['xd'] == 1 && $arr1['wh'] == 0){
                    if($arr1['type'] == 1){
                        if($xm == 'ut'){
                            $lx = '包含全部项目';
                        }elseif($xm == 'dt'){
                            $lx = '包含QQ等级项目';
                        }elseif($xm == 'kz'){
                            $lx = '包含签到项目';
                        }elseif($xm == 'zl'){
                            $lx = '包含扩展项目';
                        }elseif($xm == 'tz'){
                            $lx = '包含签到和扩展项目';
                        }else{
                            $lx = '未知';
                        }
                    }elseif($arr1['type'] == 2){
                        $lx = 'QQ等级';
                    }elseif($arr1['type'] == 3){
                        $lx = '签到项目';
                    }elseif($arr1['type'] == 4){
                        $lx = '扩展项目';
                    }else{
                        $lx = '未知';
                    }
                    $data[] = array('xm'=>$xm,'name'=>$arr1['name'],'lx'=>$lx,'msg'=>$arr1['msg']);
                }


            }
            $result = array("code"=>0,"msg"=>"ok","data"=>$data);
        }else{
            $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
        }
        exit(json_encode($result));
    }//获取项目
    elseif($mod == "dgdq"){
        $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=area");
        $arr = json_decode($dgapi,true);
        if($arr['ret'] == 0){
            $data = array();
            foreach ($arr['data'] as $dq=>$arr1){
                if($arr1['stop'] == 0){
                    $data[] = array('dq'=>$dq,'name'=>$arr1['name']);
                }
            }
            $result = array("code"=>0,"msg"=>"ok","data"=>$data);
        }else{
            $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
        }
        exit(json_encode($result));
    }//获取地区
    elseif($mod == "dgjg"){
        $xm = daddslashes($_REQUEST['xm']);
        $sc = daddslashes($_REQUEST['sc']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($xm == "" || $sc == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($sc < 1 || $sc > 4){
            $result = array("code"=>-1,"msg"=>"下单时长不合法");
        }else{
            $sclx = xdsc($sc);

            if($sc == 1){//1月
                $jg = $dg[''.xmms($xm).'_yh_'.$sclx.''];//用户售价
            }elseif($sc == 2){//3月
                $jg = bcmul($dg[''.xmms($xm).'_yh_'.$sclx.''],3,2);//用户售价
            }elseif($sc == 3){//1年
                $jg = $dg[''.xmms($xm).'_yh_'.$sclx.''];//用户售价
            }elseif($sc == 4){//永久
                $jg = $dg[''.xmms($xm).'_yh_'.$sclx.''];//用户售价
            }

            $result = array("code"=>0,"jg"=>$jg);
        }
        exit(json_encode($result));
    }//代挂价格返回
    elseif($mod == "fzjg"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == "" || $t == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($t < 1 || $t > 4){
            $result = array("code"=>-1,"msg"=>"分站类型不存在");
        }else{
            if($t == 1){//主站
                $jg = $dg['zz_cb'];
            }elseif($t == 2){//普及
                $jg = $dg['pj_cb'];
            }elseif($t == 3){//专业
                $jg = $dg['zy_cb'];
            }elseif($t == 4){//尊享
                $jg = $dg['zx_cb'];
            }
            $result = array("code"=>0,"jg"=>$jg);
        }
        exit(json_encode($result));
    }//分站价格返回
    elseif($mod == 'ymhzlist') {
        $rs = $DB->query("SELECT * FROM 95_hz WHERE 1 order by id desc");
        $l = array();
        while($res = $DB->fetch($rs)) {
            $l[] = $res['hz'];
        }
        exit(json_encode(array('code' =>0, 'list' => $l)));
    }// 域名后缀列表
    elseif($mod == 'ymxg') {
        $qz = daddslashes($_REQUEST['qz']);
        $hz = daddslashes($_REQUEST['hz']);
        $djym = $qz.'.'.$hz;
        $cah1 = $DB->get_row("select * from 95_data where (u1='{$djym}' or u2='{$djym}') limit 1");
        $cah3 = $DB->get_row("select * from 95_fzdd where url='{$djym}' and zt=1 limit 1");
        $cah2 = $DB->get_row("select * from 95_hz where hz='{$hz}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($qz == "" || $hz == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($cah1 || $cah3) {
            $result = array("code" => -2, "msg" => "域名已存在请更换后再试");
        }else {
            $DB->query("update 95_data set u1='{$djym}' where id='{$dg['id']}'");
            $result = array("code"=>0,"msg"=>'域名修改成功');
        }
        exit(json_encode($result));
    }// 分站域名自助修改
    elseif($mod == "sjzzjg"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
//            $ktsj = $DB->get_row("select * from 95_data where id=1000");
//            $result = array("code"=>0,"jg"=>$ktsj['zz_cb']);
            $result = array("code"=>0,"jg"=>$chaoji['zz_cb']);
        }
        exit(json_encode($result));
    }//分站价格返回
    elseif($mod == "yexd"){
        $qq = $_SESSION['xdqq'];
        $pass = $_SESSION['xdmm'];
        $dq = $_SESSION['xddq'];
        $xm = daddslashes($_REQUEST['xm']);
        $sc = daddslashes($_REQUEST['sc']);
        $spxdmc = dgxm($xm).' X '.xddw($sc);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
        $qqsl = $DB->count("SELECT count(*) from 95_qq WHERE uid='{$dg['id']}' and user='{$cxyh['id']}'");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['xd'] != 1){
            $result = array("code"=>-1,"msg"=>"管理员已关闭下单通道");
        }elseif($xm == "" || $sc == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($qqsl >= 50){
			$result = array("code"=>-6,"msg"=>"代练数量已达上限");
		}
        /*elseif($cxyh['sm_key'] == "" || $cxyh['sm_key'] == null){
			$result = array("code"=>-7,"msg"=>"请先实名后再添加代练");
		}*/
        /*elseif($cxyh['sjh'] == null || $cxyh['sjh'] == ""){
            $result = array("code"=>-7,"msg"=>"请先绑定手机号后再续费或下单");
        }*/
        elseif($sc < 1 || $sc > 4){
            $result = array("code"=>-4,"msg"=>"下单时长不合法");
        }else{
            $sclx = xdsc($sc);
            if($dg['type'] != 1){
                $cha2 = $DB->get_row("select * from 95_data where id='{$dg['sjzz_id']}' limit 1");//分站取顶级主站信息
            }
            if($sc == 1){//1月
                $cheng = 1;
                $xddw = 'm';
            }elseif($sc == 2){//3月
                $cheng = 3;
                $xddw = 'm';
            }elseif($sc == 3){//1年
                $cheng = 1;
                $xddw = 'y';
            }elseif($sc == 4){//永久
                $cheng = 1;
                $xddw = 'e';
            }
            $yhjg = bcmul($dg[''.xmms($xm).'_yh_'.$sclx.''],$cheng,2);//出售给的用户价格
            if($dg['type'] == 1){
                $htcb = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cheng,2);//主站后台成本
            }else{
                if($dg['type'] == 2){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_pj_cb'],2);//普及分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }elseif($dg['type'] == 3){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_zy_cb'],2);//专业分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }elseif($dg['type'] == 4){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_zx_cb'],2);//尊享分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }
                $cjcb = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cheng,2);//顶级主站的成本
                $fzcb = $htcb;//分站的后台成本
                $zzlr = bcsub($htcb,$cjcb,2);//分站反主站成本利润
            }

            if($cxyh['price'] < $yhjg){
                $result = array("code"=>-2,"msg"=>"余额不足请先充值");
                exit(json_encode($result));
            }elseif($dg['price'] < $htcb){
                $result = array("code"=>-3,"msg"=>"后台余额不足，请联系售后");
                exit(json_encode($result));
            }else{
                $js1 = bcsub($cxyh['price'],$yhjg,2);//用户
                $js2 = bcsub($dg['price'],$htcb,2);//后台

                if($cha1){//系统存在此账号
                    if($cha1['user'] != $cxyh['id']){
                        $result = array("code"=>-5,"msg"=>"该账号已被其他用户下单，使用找回QQ功能可同步到当前用户");
                        exit(json_encode($result));
                    }else{
                        if($cha1){//续费
                            $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qid={$cha1['qid']}&xm={$xm}&num={$cheng}&unit={$xddw}");
                        }else{
                            $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qq={$qq}&xid=1376&pass=".md5($pass)."&area={$dq}&xm={$xm}&num={$cheng}&unit={$xddw}");
                        }

                        $arr = json_decode($dgapi,true);
                        if($arr['ret'] == 0){
                            $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','2','{$dg['price']}','{$js2}','{$htcb}','用户：{$cxyh['user']}，QQ：{$qq}下单，{$spxdmc}','{$time}','{$times}')");
                            $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js1}','{$yhjg}','QQ：{$qq}下单，{$spxdmc}','{$time}','{$times}')");
                            $DB->query("update 95_user set price='{$js1}' where id='{$cxyh['id']}'");//用户扣费
                            $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");//后台扣费
                            if($dg['type'] != 1){
                                if($zzlr >= 0.01){
                                    $js3 = bcadd($cha2['price'],$zzlr,2);//分站反利润给主站
                                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$cha2['id']}','1','{$cha2['price']}','{$js3}','{$zzlr}','站点[{$dg['id']}]下单代挂返利({$spxdmc})，主站成本：{$cjcb}，分站成本：{$fzcb}，获得利润：{$zzlr}','{$time}','{$times}')");
                                    $DB->query("update 95_data set price='{$js3}' where id='{$cha2['id']}'");
                                }
                            }

                            if($cha1){//续费
                                $DB->query("update 95_qq set nick='{$arr['data']['conf']['nick']}',zt='{$arr['data']['status']}' where id='{$cha1['id']}'");
                            }else{
                                $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`zt`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$arr['qid']}','{$arr['data']['conf']['nick']}','{$qq}','{$pass}','{$dq}','{$arr['data']['status']}','{$time}','{$times}')");
                            }

                            $result = array("code"=>0,"msg"=>"下单成功","qq"=>$qq);

                            if($arr['doing'] != []){
                                $hd_ddh = $arr['rid'];//极速云订单号
                                $zd_ddh = genRequestSn();//站点订单号
                                $lyqq = $qq;//来源qq
                                $zs_xm = $arr['doing']['xm'];//赠送项目
                                $zs_sc = $arr['doing']['num'];//赠送时常
                                $zs_sc_dw = $arr['doing']['unit'];//赠送时常单位

                                $DB->query("insert into `95_hd` (`uid`,`user`,`rid`,`mid`,`qqs`,`xm`,`num`,`unit`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$hd_ddh}','{$zd_ddh}','{$qq}','{$zs_xm}','{$zs_sc}','{$zs_sc_dw}','{$times}')");
                            }//存在赠送订单
                        }else{
                            $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                        }
                    }
                }else{//新添加
                    if($cha1){//续费
                        $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qid={$cha1['qid']}&xm={$xm}&num={$cheng}&unit={$xddw}");
                    }else{
                        $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qq={$qq}&xid=1376&pass=".md5($pass)."&area={$dq}&xm={$xm}&num={$cheng}&unit={$xddw}");
                    }

                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','2','{$dg['price']}','{$js2}','{$htcb}','用户：{$cxyh['user']}，QQ：{$qq}下单，{$spxdmc}','{$time}','{$times}')");
                        $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','2','{$cxyh['price']}','{$js1}','{$yhjg}','QQ：{$qq}下单，{$spxdmc}','{$time}','{$times}')");
                        $DB->query("update 95_user set price='{$js1}' where id='{$cxyh['id']}'");//用户扣费
                        $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");//后台扣费
                        if($dg['type'] != 1){
                            if($zzlr >= 0.01){
                                $js3 = bcadd($cha2['price'],$zzlr,2);//分站反利润给主站
                                $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$cha2['id']}','1','{$cha2['price']}','{$js3}','{$zzlr}','站点[{$dg['id']}]下单代挂返利({$spxdmc})，主站成本：{$cjcb}，分站成本：{$fzcb}，获得利润：{$zzlr}','{$time}','{$times}')");
                                $DB->query("update 95_data set price='{$js3}' where id='{$cha2['id']}'");
                            }
                        }

                        if($cha1){//续费
                            $DB->query("update 95_qq set nick='{$arr['data']['conf']['nick']}',zt='{$arr['data']['status']}' where id='{$cha1['id']}'");
                        }else{
                            $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`zt`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$arr['qid']}','{$arr['data']['conf']['nick']}','{$qq}','{$pass}','{$dq}','{$arr['data']['status']}','{$time}','{$times}')");
                        }

                        $result = array("code"=>0,"msg"=>"下单成功","qq"=>$qq);

                        if($arr['doing'] != []){
                            $hd_ddh = $arr['rid'];//极速云订单号
                            $zd_ddh = genRequestSn();//站点订单号
                            $lyqq = $qq;//来源qq
                            $zs_xm = $arr['doing']['xm'];//赠送项目
                            $zs_sc = $arr['doing']['num'];//赠送时常
                            $zs_sc_dw = $arr['doing']['unit'];//赠送时常单位
                            $DB->query("insert into `95_hd` (`uid`,`user`,`rid`,`mid`,`qqs`,`xm`,`num`,`unit`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$hd_ddh}','{$zd_ddh}','{$qq}','{$zs_xm}','{$zs_sc}','{$zs_sc_dw}','{$times}')");
                            
                        }//存在赠送订单
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }

            }

        }
        exit(json_encode($result));
    }//余额下单
    elseif($mod == "kmxd"){
        $km = daddslashes($_REQUEST['km']);
        $qq = $_SESSION['xdqq'];
        $pass = $_SESSION['xdmm'];
        $dq = $_SESSION['xddq'];
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
        $cha2 = $DB->get_row("select * from 95_km where uid='{$dg['id']}' and (zt='1' && km='{$km}') limit 1");
        $cha3 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$cha2['user']}' limit 1");
		$qqsl = $DB->count("SELECT count(*) from 95_qq WHERE uid='{$dg['id']}' and user='{$cxyh['id']}'");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['xd'] != 1){
            $result = array("code"=>-1,"msg"=>"管理员已关闭下单通道");
        }elseif($km == "" || !$cha2){
            $result = array("code"=>-2,"msg"=>"卡密不存在或已被使用");
        }elseif($qqsl >= 50){
			$result = array("code"=>-6,"msg"=>"代练数量已达上限");
		}
        // elseif($cxyh['sjh'] == null || $cxyh['sjh'] == ""){
        //     $result = array("code"=>-7,"msg"=>"请先绑定手机号后再续费或下单");
        // }
        /*elseif($cxyh['sm_key'] == "" || $cxyh['sm_key'] == null){
			$result = array("code"=>-7,"msg"=>"请先实名后再添加代练");
		}*/
        elseif(!$cha3){
            $result = array("code"=>-3,"msg"=>"该卡密所属代理不存在");
        }elseif($cha3['daili'] == 1){
            $result = array("code"=>-4,"msg"=>"该卡密所属代理已被取消权限，旗下卡密无法使用");
        }else{
            if($cha2['dw'] == 1){//月
                $xddw = 'm';//下单时间单位
                $xdsc = $cha2['sc'];//下单时长
                $dw = 'y';
                $mcdw = $xdsc.'个月';
            }elseif($cha2['dw'] == 2){//年
                $xddw = 'y';//下单时间单位
                $xdsc = $cha2['sc'];//下单时长
                $dw = 'n';
                $mcdw = $xdsc.'年';
            }elseif($cha2['dw'] == 3){//永久
                $xddw = 'e';//下单时间单位
                $xdsc = 1;//下单时长
                $dw = 'yj';
                $mcdw = '永久';
            }

            $spxdmc = dgxm($cha2['lx']).' X '.$mcdw;

            $dlcb = dlcbjg($cha3['daili'],xmms($cha2['lx']),$xdsc,$dw);//代理成本价格

            if($dg['type'] == 1){
                $htcb = bcmul($chaoji[''.xmms($cha2['lx']).'_cb_'.$dw.''],$xdsc,2);//主站后台成本
            }else{
                $cha4 = $DB->get_row("select * from 95_data where id='{$dg['sjzz_id']}' limit 1");//分站取顶级主站信息
                if($dg['type'] == 2){
                    $htcb1 = bcmul($chaoji[''.xmms($cha2['lx']).'_cb_'.$dw.''],$cha2['fz_pj_cb'],2);//普及分站后台成本
                    $htcb = bcmul($htcb1,$xdsc,2);
                }elseif($dg['type'] == 3){
                    $htcb1 = bcmul($chaoji[''.xmms($cha2['lx']).'_cb_'.$dw.''],$cha2['fz_zy_cb'],2);//专业分站后台成本
                    $htcb = bcmul($htcb1,$xdsc,2);
                }elseif($dg['type'] == 4){
                    $htcb1 = bcmul($chaoji[''.xmms($cha2['lx']).'_cb_'.$dw.''],$cha2['fz_zx_cb'],2);//尊享分站后台成本
                    $htcb = bcmul($htcb1,$xdsc,2);
                }

                $cjcb = bcmul($chaoji[''.xmms($cha2['lx']).'_cb_'.$dw.''],$xdsc,2);//顶级主站的成本
                $fzcb = $htcb;//分站的后台成本
                $zzlr = bcsub($htcb,$cjcb,2);//分站反主站成本利润
            }

            if($cha3['price'] < $dlcb){
                $result = array("code"=>-4,"msg"=>"该卡密所属代理余额不足无法使用，请联系卡商");
                exit(json_encode($result));
            }elseif($dg['price'] < $htcb){
                $result = array("code"=>-5,"msg"=>"后台余额不足，请联系网站售后");
                exit(json_encode($result));
            }else{
                $js1 = bcsub($cha3['price'],$dlcb,2);//代理
                $js2 = bcsub($dg['price'],$htcb,2);//后台

                if($cha1) {//系统存在此账号
                    if ($cha1['user'] != $cxyh['id']) {
                        $result = array("code" => -5, "msg" => "该账号已被其他用户下单，使用找回QQ功能可同步到当前用户");
                        exit(json_encode($result));
                    }else{
                        if($cha1){//续费
                            $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qid={$cha1['qid']}&xm={$cha2['lx']}&num={$xdsc}&unit={$xddw}");
                        }else{
                            $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qq={$qq}&xid=1376&pass=".md5($pass)."&area={$dq}&xm={$cha2['lx']}&num={$xdsc}&unit={$xddw}");
                        }
                        $arr = json_decode($dgapi,true);
                        if($arr['ret'] == 0){
                            $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','2','{$dg['price']}','{$js2}','{$htcb}','用户：{$cxyh['user']}，QQ：{$qq}卡密下单，{$spxdmc}','{$time}','{$times}')");
                            $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha3['id']}','2','{$cha3['price']}','{$js1}','{$dlcb}','QQ：{$qq}卡密下单，{$spxdmc}','{$time}','{$times}')");
                            $DB->query("update 95_user set price='{$js1}' where id='{$cha3['id']}'");//用户扣费
                            $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");//后台扣费
                            if($dg['type'] != 1){
                                if($zzlr >= 0.01){
                                    $js3 = bcadd($cha4['price'],$zzlr,2);//分站反利润给主站
                                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$cha4['id']}','1','{$cha4['price']}','{$js3}','{$zzlr}','站点[{$dg['id']}]下单代挂返利({$spxdmc})，主站成本：{$cjcb}，分站成本：{$fzcb}，获得利润：{$zzlr}','{$time}','{$times}')");
                                    $DB->query("update 95_data set price='{$js3}' where id='{$cha4['id']}'");
                                }
                            }

                            if($cha1){//续费
                                $DB->query("update 95_qq set nick='{$arr['data']['conf']['nick']}',zt='{$arr['data']['status']}' where id='{$cha1['id']}'");
                            }else{
                                $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`zt`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$arr['qid']}','{$arr['data']['conf']['nick']}','{$qq}','{$pass}','{$dq}','{$arr['data']['status']}','{$time}','{$times}')");
                            }

                            $result = array("code"=>0,"msg"=>"卡密下单成功","qq"=>$qq);

                            $DB->query("update 95_km set zt='2',t3='{$time}',t4='{$times}',syz='{$cxyh['user']}',yzq='{$qq}' where id='{$cha2['id']}'");

                            if($arr['doing'] != []){
                                $hd_ddh = $arr['rid'];//极速云订单号
                                $zd_ddh = genRequestSn();//站点订单号
                                $lyqq = $qq;//来源qq
                                $zs_xm = $arr['doing']['xm'];//赠送项目
                                $zs_sc = $arr['doing']['num'];//赠送时常
                                $zs_sc_dw = $arr['doing']['unit'];//赠送时常单位

                                $DB->query("insert into `95_hd` (`uid`,`user`,`rid`,`mid`,`qqs`,`xm`,`num`,`unit`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$hd_ddh}','{$zd_ddh}','{$qq}','{$zs_xm}','{$zs_sc}','{$zs_sc_dw}','{$times}')");
                            }//存在赠送订单
                        }else{
                            $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                        }
                    }
                }else{
                    if($cha1){//续费
                        $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qid={$cha1['qid']}&xm={$cha2['lx']}&num={$xdsc}&unit={$xddw}");
                    }else{
                        $dgapi = get_curl($chaoji['jsy_api'],"wid=94323474&pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qq={$qq}&xid=1376&pass=".md5($pass)."&area={$dq}&xm={$cha2['lx']}&num={$xdsc}&unit={$xddw}");
                    }
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','2','{$dg['price']}','{$js2}','{$htcb}','用户：{$cxyh['user']}，QQ：{$qq}卡密下单，{$spxdmc}','{$time}','{$times}')");
                        $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha3['id']}','2','{$cha3['price']}','{$js1}','{$dlcb}','QQ：{$qq}卡密下单，{$spxdmc}','{$time}','{$times}')");
                        $DB->query("update 95_user set price='{$js1}' where id='{$cha3['id']}'");//用户扣费
                        $DB->query("update 95_data set price='{$js2}' where id='{$dg['id']}'");//后台扣费
                        if($dg['type'] != 1){
                            if($zzlr >= 0.01){
                                $js3 = bcadd($cha4['price'],$zzlr,2);//分站反利润给主站
                                $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$cha4['id']}','1','{$cha4['price']}','{$js3}','{$zzlr}','站点[{$dg['id']}]下单代挂返利({$spxdmc})，主站成本：{$cjcb}，分站成本：{$fzcb}，获得利润：{$zzlr}','{$time}','{$times}')");
                                $DB->query("update 95_data set price='{$js3}' where id='{$cha4['id']}'");
                            }
                        }

                        if($cha1){//续费
                            $DB->query("update 95_qq set nick='{$arr['data']['conf']['nick']}',zt='{$arr['data']['status']}' where id='{$cha1['id']}'");
                        }else{
                            $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`zt`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$arr['qid']}','{$arr['data']['conf']['nick']}','{$qq}','{$pass}','{$dq}','{$arr['data']['status']}','{$time}','{$times}')");
                        }

                        $result = array("code"=>0,"msg"=>"卡密下单成功","qq"=>$qq);

                        $DB->query("update 95_km set zt='2',t3='{$time}',t4='{$times}',syz='{$cxyh['user']}',yzq='{$qq}' where id='{$cha2['id']}'");

                        if($arr['doing'] != []){
                            $hd_ddh = $arr['rid'];//极速云订单号
                            $zd_ddh = genRequestSn();//站点订单号
                            $lyqq = $qq;//来源qq
                            $zs_xm = $arr['doing']['xm'];//赠送项目
                            $zs_sc = $arr['doing']['num'];//赠送时常
                            $zs_sc_dw = $arr['doing']['unit'];//赠送时常单位

                            $DB->query("insert into `95_hd` (`uid`,`user`,`rid`,`mid`,`qqs`,`xm`,`num`,`unit`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$hd_ddh}','{$zd_ddh}','{$qq}','{$zs_xm}','{$zs_sc}','{$zs_sc_dw}','{$times}')");
                             
                        }//存在赠送订单
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }
            }
        }
        exit(json_encode($result));
    }//卡密下单
    elseif($mod == "gxmm"){
        $id = daddslashes($_REQUEST['id']);
        $pass = daddslashes($_REQUEST['pass']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $pass == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(preg_match("/[\x7f-\xff]/", $pass)){
            $result = array("code"=>-1,"msg"=>"密码不合法");
        }elseif(mb_strlen($pass,'UTF8') < 5 || mb_strlen($pass,'UTF8') > 30){
            $result = array("code"=>-1,"msg"=>"密码不合法");
        }elseif(!$cha1){
            $result = array("code"=>-2,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&smkey={$cxyh['sm_key']}&qid={$cha1['qid']}&pass=".md5($pass));
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $DB->query("update 95_qq set zt='{$arr['status']}',nick='{$arr['conf']['nick']}',pass='{$pass}' where id='{$cha1['id']}'");
                $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','更新挂机密码','{$time}','{$times}')");
                $result = array("code"=>0,"msg"=>"挂机密码更新成功");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//更新挂机密码
    elseif($mod == "qqdel"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
//            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=delete&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $DB->query("DELETE FROM 95_qq WHERE id='{$cha1['id']}'");
                $DB->query("DELETE FROM 95_qqnew WHERE qid='{$cha1['qid']}'");

                $result = array("code"=>0,"msg"=>"删除成功，请稍后...");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//删除挂机账号
    elseif($mod == "xgdjdq"){
        $id = daddslashes($_REQUEST['id']);
        $dq = daddslashes($_REQUEST['dq']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&area={$dq}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $wzdiqu = gjdq($dq);
                $DB->query("update 95_qq set zt='{$arr['status']}',nick='{$arr['conf']['nick']}',area='{$dq}' where id='{$cha1['id']}'");
                $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','更改挂机地区为：{$wzdiqu}','{$time}','{$times}')");
                $result = array("code"=>0,"msg"=>"已经更改挂机地区为：{$wzdiqu}","area"=>"{$wzdiqu}");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//修改挂机地区
    elseif($mod == "xgdjsj"){
        $id = daddslashes($_REQUEST['id']);
        $s = daddslashes($_REQUEST['s']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $s == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&exetm={$s}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $DB->query("update 95_qq set zt='{$arr['status']}',nick='{$arr['conf']['nick']}',exetm='{$s}' where id='{$cha1['id']}'");
                $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','更改挂机时间为：{$s}','{$time}','{$times}')");
                $result = array("code"=>0,"msg"=>"已经更改挂机时间为：{$s}","exetm"=>"{$s}");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//修改挂机时间


//    elseif($mod == "gnzt"){
//        $id = daddslashes($_REQUEST['id']);
//        $xm = daddslashes($_REQUEST['xm']);
//        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
//        if($user_login != 1){
//            $result = array("code"=>-3000,"msg"=>"未登录");
//        }elseif($id == "" || $xm == ""){
//            $result = array("code" => -2000, "msg" => "参数不完整");
//        }elseif(!$cha1){
//            $result = array("code"=>-1,"msg"=>"账号不存在");
//        }else{
//            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=operate&qid={$cha1['qid']}&xm=".$xm."&status=0");
//            $arr = json_decode($dgapi,true);
//
//            $dgapis = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
//            $arrs = json_decode($dgapis,true);
//            foreach ($arrs['list'] as $dlxm=>$dlarr){
//                if($dlxm == $xm){
//                    $zt = $dlarr['mod'];//当前功能开关 //1开启/0关闭
//                    $gnzt = $dlarr['status'];//当前功能状态码
//                    $gntime = $dlarr['time'];
//                }
//            }
//
//            if($xm == 'ht' || $xm == 're' || $xm == 'xy'){
//                $gnico = 'fa fa-cog';
//            }else{
//                $gnico = 'fa fa-circle';
//            }
//
//
//            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
//                if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                    if($arrs['status'] !=1){//主状态
//                        $gnjz = 'disabled';
//                        $onclick = "onclick=\"gnjz()\"";
//                    }else{
//                        $gnjz = '';
//                        $onclick = "onclick=\"gnzt('{$cha1['id']}','{$xm}')\"";
//                    }
//                    if($zt == 1 && $arrs['status'] == 1){//当前开启中
//                        $gnkg = 'checked';
//                        $gnkgs = 0;
//                    }else{
//                        $gnkg = '';
//                        $gnkgs = 1;
//                    }
//                    $dggnkg = '<div style="padding-right: 10px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';
//                    $xf ='';
//                }else{
//                    $enddate = date('Y-m-d H:i:s', $gntime);
//                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
//                    $xf ='xf(\''.$cha1['qq'].'\',\''.$xm.'\',\''.$cha1['id'].'\')';
//                }
//
//                if($gntime <= 0){//未下单
//                    if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                        if($zt == 1){
//                            if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
//                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';
//                            }else{
//                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
//                            }
//                        }else{
//                            $dqzt = '';
//                        }
//                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                    }else{
//                        $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
//                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                        $dggnkg = '';
//                    }
//                }elseif($syts < 1){//已到期
//                    if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                        $dqzt = '';
//                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                    }else{
//                        $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
//                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                        $dggnkg = '';
//                    }
//                }else{
//                    if($gnzt == 20 || $gnzt == 21){
//                        $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">挂机异常</span>';
//                        if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                        }else{
//                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($gnzt,$xm).'</span></div>';
//                        }
//                    }else{
//                        if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                            if($zt == 1 && $arrs['status'] == 1){//当前开启中
//                                if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
//                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';
//                                }else{
//                                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
//                                }
//                            }else{
//                                if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
//                                    $dqzt = '';
//                                }else{
//                                    $dqzt = '';
//                                }
//                            }
//                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                        }else{
//                            if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
//                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';
//                            }else{
//                                $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
//                            }
//
//                            if($xm == 'yd' && $zt == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
//                                $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
//                            }else{
//                                $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $gntime).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
//                            }
//                        }
//                    }
//
//                    if($arrs['status'] !=1){
//                        $gnjz = 'disabled';
//                        $onclick = "onclick=\"gnjz()\"";
//                    }else{
//                        $gnjz = '';
//                        $onclick = "onclick=\"gnzt('{$cha1['id']}','{$xm}')\"";
//                    }
//
//                    if($zt == 1 && $arrs['status'] == 1){//当前开启中
//                        $gnkg = 'checked';
//                        $gnkgs = 0;
//                    }else{
//                        $gnkg = '';
//                        $gnkgs = 1;
//                    }
//
//                    $dggnkg = '<div style="padding-right: 10px;">
//                                <label class="custom-toggle">
//                                    <input type="checkbox" '.$gnkg.' '.$gnjz.'>
//                                    <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
//                                </label>
//                           </div>';
//                }
//
//                $gnhtml = '<div class="row align-items-center">
//                            <div class="col-auto xmtpbj">
//                                <img alt="" src="./assets/argon/img/dg/'.$xm.'.png" class="xmimg">
//                            </div>
//                            <div class="col ml--2" onclick="'.$xf.'">
//                                <div class="d-flex justify-content-between align-items-center">
//                                    <div>
//                                        <i class="'.$gnico.' text-'.gnztcss($gnzt).'" style="vertical-align: middle"></i>
//                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'.dgxm($xm).'</span>
//                                        <span>'.$dqzt.'</span>
//                                    </div>
//                                </div>
//                                '.$dgfbt.'
//                            </div>
//                            '.$dggnkg.'
//                        </div>';
//            }else{
//                if($arrs['status'] !=1){//主状态不正常
//                    $gnjz = 'disabled';
//                    $onclick = "onclick=\"gnjz()\"";//状态提示
//                }else{
//                    $gnjz = '';
//                    $onclick = "onclick=\"gnzt('{$cha1['id']}','{$xm}')\"";
//                }
//
//                if($zt == 1 && $arrs['status'] == 1){//当前开启中
//                    $gnkg = 'checked';
//                    $gnkgs = 0;
//                }else{
//                    $gnkg = '';
//                    $gnkgs = 1;
//                }
//                $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';
//
//                if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                    if($zt == 1){
//                        if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
//                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';
//                        }else{
//                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
//                        }
//                    }else{
//                        $dqzt = '';
//                    }
//                    $xf ='';
//                }else{
//                    $enddate = date('Y-m-d H:i:s', $gntime);
//                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
//                    $xf ='xf(\''.$cha1['qq'].'\',\''.$xm.'\',\''.$cha1['id'].'\')';
//                }
//
//                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';//项目说明
//                $jrshuju = '';
//
//                if($gntime <= 0) {//未下单
//                    if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                        $bt2 = '';
//                    }else{
//                        $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
//                    }
//                }elseif($syts < 1) {//已到期
//                    if($xm == "sk" || $xm == "ld" || $xm == "yq"){
//                        $bt2 = '';
//                    }else{
//                        $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
//                    }
//                }else{
//                    if($gnzt == 20 || $gnzt == 21){
//                        $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">挂机异常</span>';
//                        $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($gnzt,$xm).'</span></div>';
//                    }else{
//                        if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
//                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';//待执行
//                        }else{
//                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
//                        }
//
//                        if($xm == 'yd' && $zt == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
//                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
//                        }else{
//                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
//                        }
//
//                        if($xm == 'gj'){
//                            if($zt == 1 && $arr['status'] == 1 && $arr['cache']['gjtime'] != 0){
//                                $gjtime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['gjline']))-strtotime($times))%86400/60);
//                                if($gjtime >= 1){
//                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">预计：<span class="text-sm text-danger">'.$gjtime.'</span> 分钟后完成</span>';
//                                }
//                            }
//                        }
//                        if($xm == 'kj'){
//                            if($zt == 1 && $arr['status'] == 1){
//                                $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">访客数：<span class="text-sm text-danger">'.$arr['cache']['qzonenum'].'</span> 人</span>';
//                            }
//                        }
//                        if($xm == 're'){
//                            if($zt == 1 && $arr['status'] == 1){
//                                $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">已跑：<span class="text-sm text-danger">'.$arr['cache']['ranenum'].'</span> 金币</span>';
//                            }
//                        }
//                        if($xm == 'mc'){
//                            if($zt == 1 && $arr['status'] == 1 && $arr['cache']['mcnexttime'] != 0){
//                                $mcnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['mcnexttime']))-strtotime($times))%86400/60);
//                                if($mcnexttime >= 1){
//                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$mcnexttime.'</span> 分钟后</span>';
//                                }
//                            }
//                        }
//                        if($xm == 'cc'){
//                            if($zt == 1 && $arr['status'] == 1 && $arr['cache']['ccnexttime'] != 0){
//                                $ccnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['ccnexttime']))-strtotime($times))%86400/60);
//                                if($ccnexttime >= 1){
//                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:5px;">下次运行：<span class="text-sm text-danger">'.$ccnexttime.'</span> 分钟后</span>';
//                                }
//                            }
//                        }
//                    }
//                    $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $gntime).'</span></p></div>';
//                }
//
//                $gnhtml = '<div class="row align-items-center">
//                            <div class="col-auto xmtpbj">
//                                <img alt="" src="./assets/argon/img/dg/'.$xm.'.png" class="xmimg">
//                            </div>
//                            <div class="col ml--2" onclick="'.$xf.'">
//                                <div class="d-flex justify-content-between align-items-center">
//                                    <div>
//                                        <i class="'.$gnico.' text-'.gnztcss($gnzt).'" style="vertical-align: middle"></i>
//                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'.dgxm($xm).'</span>
//                                        <span>'.$dqzt.'</span>
//                                    </div>
//                                </div>
//                                '.$dgfbt.'
//                            </div>
//                            <div class="col ml--2">
//                                '.$jrshuju.'
//                            </div>
//                            <div class="col ml--2 gnky">
//                                '.$bt2.'
//                            </div>
//                            '.$dggnkg.'
//                        </div>';
//            }
//            if($arr['ret'] == 0){
//                $result = array("code"=>0,"msg"=>$arr['message'],"html"=>$gnhtml);
//            }elseif($arr['ret'] == -2304){
//                $result = array("code"=>-3,"msg"=>"该功能还未下单，请先下单后再操作","html"=>$gnhtml);
//            }elseif($arr['ret'] == -2305){
//                $result = array("code"=>-4,"msg"=>"该功能已经到期，请先续费后再操作","html"=>$gnhtml);
//            }elseif($arr['ret'] == -2306){
//                $result = array("code"=>-5,"msg"=>"下单任意套装后才可以使用免费功能哦","html"=>$gnhtml);
//            }else{
//                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}","html"=>$gnhtml);
//            }
//
//        }
//        exit(json_encode($result));
//    }//挂机项目开关
    elseif($mod == "gnzt"){
        $id = daddslashes($_REQUEST['id']);
        $xm = daddslashes($_REQUEST['xm']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $xm == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=operate&qid={$cha1['qid']}&xm=".$xm."&status=0&smkey=".$cxyh['sm_key']."");
            $arr = json_decode($dgapi,true);

            $dgapis = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
            $arrs = json_decode($dgapis,true);
            foreach ($arrs['list'] as $dlxm=>$dlarr){
                if($dlxm == $xm){
                    $zt = $dlarr['mod'];//当前功能开关 //1开启/0关闭
                    $gnzt = $dlarr['status'];//当前功能状态码
                    $gntime = $dlarr['time'];
                }
            }

            if($xm == 'ht' || $xm == 're' || $xm == 'xy'){
                $gnico = 'fa fa-cog';
            }else{
                $gnico = 'fa fa-circle';
            }


            if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
                $enddate = date('Y-m-d H:i:s', $gntime);
                $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                $xf ='xf(\''.$cha1['qq'].'\',\''.$xm.'\',\''.$cha1['id'].'\')';

                if($gntime <= 0){//未下单
                    $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                    $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
                    $dggnkg = '';
                }elseif($syts < 1){//已到期
                    $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                    $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
                    $dggnkg = '';
                }else{
                    if($gnzt == 20 || $gnzt == 21){
                        $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">挂机异常</span>';
                        $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($gnzt,$xm).'</span></div>';
                    }else{
                        if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';
                        }else{
                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
                        }

                        if($xm == 'yd' && $zt == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                        }else{
                            $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $gntime).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                        }
                    }

                    if($arrs['status'] !=1){
                        $gnjz = 'disabled';
                        $onclick = "onclick=\"gnjz()\"";
                    }else{
                        $gnjz = '';
                        $onclick = "onclick=\"gnzt('{$cha1['id']}','{$xm}')\"";
                    }

                    if($zt == 1 && $arrs['status'] == 1){//当前开启中
                        $gnkg = 'checked';
                        $gnkgs = 0;
                    }else{
                        $gnkg = '';
                        $gnkgs = 1;
                    }

                    $dggnkg = '<div style="padding-right: 10px;">
                                <label class="custom-toggle">
                                    <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                    <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                </label>
                           </div>';
                }

                $gnhtml = '<div class="row align-items-center">
                            <div class="col-auto xmtpbj">
                                <img alt="" src="./assets/argon/img/dg/'.$xm.'.png" class="xmimg">
                            </div>
                            <div class="col ml--2" onclick="'.$xf.'">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="'.$gnico.' text-'.gnztcss($gnzt).'" style="vertical-align: middle"></i>
                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'.dgxm($xm).'</span>
                                        <span>'.$dqzt.'</span>
                                    </div>
                                </div>
                                '.$dgfbt.'
                            </div>
                            '.$dggnkg.'
                        </div>';
            }else{
                if($arrs['status'] !=1){//主状态不正常
                    $gnjz = 'disabled';
                    $onclick = "onclick=\"gnjz()\"";//状态提示
                }else{
                    $gnjz = '';
                    $onclick = "onclick=\"gnzt('{$cha1['id']}','{$xm}')\"";
                }

                if($zt == 1 && $arrs['status'] == 1){//当前开启中
                    $gnkg = 'checked';
                    $gnkgs = 0;
                }else{
                    $gnkg = '';
                    $gnkgs = 1;
                }
                $dggnkg = '<div style="padding-right: 15px;"><label class="custom-toggle"><input type="checkbox" '.$gnkg.' '.$gnjz.'><span class="custom-toggle-slider rounded-circle" '.$onclick.'></span></label></div>';

                $enddate = date('Y-m-d H:i:s', $gntime);
                $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                $xf ='xf(\''.$cha1['qq'].'\',\''.$xm.'\',\''.$cha1['id'].'\')';

                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';//项目说明
                $jrshuju = '';

                if($gntime <= 0) {//未下单
                    $bt2 = '<span class="text-sm text-hui" style="margin-left:5px;">未下单</span>';
                }elseif($syts < 1) {//已到期
                    $bt2 = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                }else{
                    if($gnzt == 20 || $gnzt == 21){
                        $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">挂机异常</span>';
                        $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($gnzt,$xm).'</span></div>';
                    }else{
                        if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';//待执行
                        }else{
                            $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
                        }

                        if($xm == 'yd' && $zt == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                        }else{
                            $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
                        }

                        if($xm == 'gj'){
                            if($zt == 1 && $arr['status'] == 1 && $arr['cache']['gjtime'] != 0){
                                $gjtime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['gjline']))-strtotime($times))%86400/60);
                                if($gjtime >= 1){
                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">预计：<span class="text-sm text-danger">'.$gjtime.'</span> 分钟后完成</span>';
                                }
                            }
                        }
                        if($xm == 'kj'){
                            if($zt == 1 && $arr['status'] == 1){
                                $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">访客数：<span class="text-sm text-danger">'.$arr['cache']['qzonenum'].'</span> 人</span>';
                            }
                        }
                        if($xm == 're'){
                            if($zt == 1 && $arr['status'] == 1){
                                $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">已跑：<span class="text-sm text-danger">'.$arr['cache']['ranenum'].'</span> 金币</span>';
                            }
                        }
                        if($xm == 'mc'){
                            if($zt == 1 && $arr['status'] == 1 && $arr['cache']['mcnexttime'] != 0){
                                $mcnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['mcnexttime']))-strtotime($times))%86400/60);
                                if($mcnexttime >= 1){
                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">下次运行：<span class="text-sm text-danger">'.$mcnexttime.'</span> 分钟后</span>';
                                }
                            }
                        }
                        if($xm == 'cc'){
                            if($zt == 1 && $arr['status'] == 1 && $arr['cache']['ccnexttime'] != 0){
                                $ccnexttime = floor((strtotime(date('Y-m-d H:i:s', $arr['cache']['ccnexttime']))-strtotime($times))%86400/60);
                                if($ccnexttime >= 1){
                                    $jrshuju = '<span class="text-sm text-hui" style="margin-left:-100px;">下次运行：<span class="text-sm text-danger">'.$ccnexttime.'</span> 分钟后</span>';
                                }
                            }
                        }
                    }
                    $bt2 = '<div><p class="text-sms mb-0 text-hui" style="margin-bottom: 0;">剩余 '.$syts.' 天</p><p style="margin-bottom: 0;"><span class="text-sms mb-0 text-warning">'.date('Y-m-d', $gntime).'</span></p></div>';
                }

                $gnhtml = '<div class="row align-items-center">
                            <div class="col-auto xmtpbj">
                                <img alt="" src="./assets/argon/img/dg/'.$xm.'.png" class="xmimg">
                            </div>
                            <div class="col ml--2" onclick="'.$xf.'">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="'.$gnico.' text-'.gnztcss($gnzt).'" style="vertical-align: middle"></i>
                                        <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'.dgxm($xm).'</span>
                                        <span>'.$dqzt.'</span>
                                    </div>
                                </div>
                                '.$dgfbt.'
                            </div>
                            <div class="col ml--2">
                                '.$jrshuju.'
                            </div>
                            <div class="col ml--2 gnky">
                                '.$bt2.'
                            </div>
                            '.$dggnkg.'
                        </div>';
            }

            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>$arr['message'],"html"=>$gnhtml);
            }elseif($arr['ret'] == -2304){
                $result = array("code"=>-3,"msg"=>"该功能还未下单，请先下单后再操作","html"=>$gnhtml);
            }elseif($arr['ret'] == -2305){
                $result = array("code"=>-4,"msg"=>"该功能已经到期，请先续费后再操作","html"=>$gnhtml);
            }elseif($arr['ret'] == -2306){
                $result = array("code"=>-5,"msg"=>"下单任意套装后才可以使用免费功能哦","html"=>$gnhtml);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}","html"=>$gnhtml);
            }

        }
        exit(json_encode($result));
    }
    elseif($mod == "submitCaptcha"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $randStr = $_REQUEST['randStr'];
        $ticket = $_REQUEST['ticket'];
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
            $cha2 = $DB->get_row("select * from 95_user where id='{$cha1['user']}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }else{
                
                    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=captcha&randstr={$randStr}&ticket={$ticket}&qid={$cha1['qid']}");
                }
            }else{
               // exit($cha1['qid']);
                $dgapi =  get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=captcha&randstr={$randStr}&ticket={$ticket}&qid={$cha1['qid']}");
               // exit($dgapi);
            }
            
            $arr = json_decode($dgapi,true);
          
            if($arr['ret'] == 0){
                if($t == 1){
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cha2['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','[后台操作],手动提交挂机','{$time}','{$times}')");
                }else{
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','手动提交挂机','{$time}','{$times}')");
                }
                $result = array("code"=>0,"msg"=>"success","status"=>$arr['status'],"sid"=>$arr['sid'],"cap_cd"=>$arr['cap_cd'],"phone"=>$arr['phone'],"qrdata"=>$arr['qrdata'],"next"=>$arr['next']);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//挂机项目开关
    elseif($mod == "exectask"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
            $cha2 = $DB->get_row("select * from 95_user where id='{$cha1['user']}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }else{
                    $dgapi = curl_post_https($chaoji['jsy_api'], array('pid' => $chaoji['jsy_pid'], 'key' => $chaoji['jsy_key'], 'mod' => 'exectask','captype' => '1', 'qid' => $cha1['qid']));
                }
            }else{
                $dgapi = curl_post_https($chaoji['jsy_api'], array('pid' => $chaoji['jsy_pid'], 'key' => $chaoji['jsy_key'], 'mod' => 'exectask','captype' => '1', 'qid' => $cha1['qid']));
            }
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                if($t == 1){
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cha2['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','[后台操作],手动提交挂机','{$time}','{$times}')");
                }else{
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','手动提交挂机','{$time}','{$times}')");
                }
                $result = array("code"=>0,"msg"=>"success","status"=>$arr['status'],"sid"=>$arr['sid'],"cap_cd"=>$arr['cap_cd'],"phone"=>$arr['phone'],"qrdata"=>$arr['qrdata'],"next"=>$arr['next']);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//手动提交挂机+后台
    elseif($mod == "querystatus"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }
            }
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=querystatus&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"success","status"=>$arr['status'],"sid"=>$arr['sid'],"cap_cd"=>$arr['cap_cd'],"phone"=>$arr['phone'],"qrdata"=>$arr['qrdata'],"next"=>$arr['next']);
            }elseif($arr['ret'] == -2510){
                $result = array("code"=>-2,"msg"=>"查询登录结果失败");
            }elseif($arr['ret'] == -2511){
                $result = array("code"=>-3,"msg"=>"未查询到登录任务");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
          
        }
        exit(json_encode($result));
    }//查询登录结果+后台
    elseif($mod == "sendsms"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }
            }
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=sendsms&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"发送成功，验证码有效时期约为一分钟，请尽快提交");
            }elseif($arr['ret'] == -2520){
                $result = array("code"=>-2,"msg"=>"非验证状态无法发送验证码");
            }elseif($arr['ret'] == -2521){
                $result = array("code"=>-3,"msg"=>"请重试或检查QQ当日发送量是否达到上限");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//发送短信验证+后台
    elseif($mod == "smscode"){
        $id = daddslashes($_REQUEST['id']);
        $yzm = daddslashes($_REQUEST['yzm']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $yzm == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }
            }
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=smscode&qid={$cha1['qid']}&code={$yzm}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"success","status"=>$arr['status'],"sid"=>$arr['sid'],"cap_cd"=>$arr['cap_cd'],"phone"=>$arr['phone'],"qrdata"=>$arr['qrdata'],"next"=>$arr['next']);
            }elseif($arr['ret'] == -2530){
                $result = array("code"=>-2,"msg"=>"非验证状态无法验证短信");
            }elseif($arr['ret'] == -2531){
                $result = array("code"=>-3,"msg"=>"请检查提交的验证码参数，验证码应该为6位数字");
            }elseif($arr['ret'] == -2532){
                $result = array("code"=>-4,"msg"=>"验证码已超时，请重新发起验证");
            }elseif($arr['ret'] == -2533){
                $result = array("code"=>-5,"msg"=>"请稍后重试");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//验证短信验证码+后台
    elseif($mod == "qrcode"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }
            }
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=qrcode&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"success","status"=>$arr['status'],"sid"=>$arr['sid'],"cap_cd"=>$arr['cap_cd'],"phone"=>$arr['phone'],"qrdata"=>$arr['qrdata'],"next"=>$arr['next']);
            }elseif($arr['ret'] == -2550){
                $result = array("code"=>-2,"msg"=>"当前未发起二维码验证");
            }elseif($arr['ret'] == -2551){
                $result = array("code"=>-3,"msg"=>"请稍后重试");
            }elseif($arr['ret'] == -2552){
                $result = array("code"=>-4,"msg"=>"尚未完成扫码验证");
            }elseif($arr['ret'] == -2553){
                $result = array("code"=>-5,"msg"=>"操作超时，请稍后重试");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//验证扫码结果+后台
    elseif($mod == "dgczjl"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_qqnew WHERE uid='{$dg['id']}' and (user='{$cxyh['id']}' && qid='{$cha1['qid']}')");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到余额记录");
            }else{
                $pagesize = 5;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_qqnew WHERE uid='{$dg['id']}' and (user='{$cxyh['id']}' && qid='{$cha1['qid']}') order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        'msg'=>$res['msg'],
                        'time'=>format_date(strtotime($res['t2']))
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//操作记录列表
    elseif($mod == "gjpz"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 1 || $t > 2){
            $result = array("code"=>-1,"msg"=>"违规操作");
        }elseif(!$cha1){
            $result = array("code"=>-2,"msg"=>"账号不存在");
        }else{
            if($t == 1){//燃鹅
                $re = daddslashes($_REQUEST['re']);
                if($re == ""){
                    $result = array("code" => -2000, "msg" => "[1]参数不完整");
                }else{
                    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&re={$re}");
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','燃鹅挂机配置','{$time}','{$times}')");
                        $result = array("code"=>0,"msg"=>"保存成功","qq"=>$cha1['qq'],"id"=>$cha1['id'],"re"=>$re);
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                    }
                }
            }elseif($t == 2){//花藤
                $ht = daddslashes($_REQUEST['ht']);
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&ht={$ht}");
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','花藤挂机配置','{$time}','{$times}')");
                    $result = array("code"=>0,"msg"=>"保存成功");
                }else{
                    $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                }
            }else{
                $result = array("code"=>-1,"msg"=>"违规操作");
            }
        }
        exit(json_encode($result));
    }//挂机配置
    elseif($mod == "xyxmlb"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                if($t == 1 || $t == ""){
                    $data = array();
                    foreach ($arr['conf']['xy'] as $xyxm=>$arr1){
                        $data[] = array('xm'=>$xyxm,'name'=>$arr1['name'],'mod'=>$arr1['mod']);
                    }
                    $result = array("code"=>0,"msg"=>"ok","data"=>$data);
                }else{
                    $result = array("code"=>0,"msg"=>"ok","data"=>$arr['conf']['ht']);
                }
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//取心悦列表
    elseif($mod == "xyxmsz"){
        $id = daddslashes($_REQUEST['id']);
        $cs1 = daddslashes($_REQUEST['wzry']);
        $cs2 = daddslashes($_REQUEST['hpjy']);
        $cs3 = daddslashes($_REQUEST['hlddz']);
        $cs4 = daddslashes($_REQUEST['qqfc']);
        $cs5 = daddslashes($_REQUEST['smzh']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $cs1 == "" || $cs2 == "" || $cs3 == "" || $cs4 == "" || $cs5 == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($cs1 == 'true'){
                $wzry = 'wzry,';
            }else{
                $wzry = '';
            }
            if($cs2 == 'true'){
                $hpjy = 'hpjy,';
            }else{
                $hpjy = '';
            }
            if($cs3 == 'true'){
                $hlddz = 'hlddz,';
            }else{
                $hlddz = '';
            }
            if($cs4 == 'true'){
                $qqfc = 'qqfc,';
            }else{
                $qqfc = '';
            }
            if($cs5 == 'true'){
                $smzh = 'smzh';
            }else{
                $smzh = '';
            }
            $zuhe = $wzry.$hpjy.$hlddz.$qqfc.$smzh;
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&xy={$zuhe}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"保存成功","data"=>$zuhe);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }
    elseif($mod == "changeqq"){
        $id = daddslashes($_REQUEST['id']);
        $qq = daddslashes($_REQUEST['qq']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($qq == "" || $id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
            if(!$cha1){
                $result = array("code"=>-1,"msg"=>"账号不存在");
            }elseif($cha1['qq'] == $qq){
                $result = array("code"=>-2,"msg"=>"已经是当前代挂账号无需更换");
            }else{
                $cha2 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (qq='{$qq}' && user!='{$cxyh['id']}') limit 1");
                if($cha2){
                    $result = array("code"=>-3,"msg"=>"当前系统已存在此挂机账号请使用找回QQ即可找回代挂");
                }else{
                    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=changeqq&qid={$cha1['qid']}&newqq=".$qq."");
                    $arr = json_decode($dgapi,true);
                    if($arr['ret'] == 0){
                        $DB->query("update 95_qq set qq='{$qq}' where id='{$cha1['id']}'");
                        $result = array("code"=>0,"msg"=>"更换成功");
                    }elseif($arr['ret'] == -2331){
                        $result = array("code"=>-4,"msg"=>"下单时间已超过24小时，不再支持更换QQ号码");
                    }elseif($arr['ret'] == -2332){
                        $result = array("code"=>-5,"msg"=>"已更换过一次QQ号码，不支持再次更换");
                    }elseif($arr['ret'] == -2333){
                        $result = array("code"=>-6,"msg"=>"要更换的新QQ号码已经存在");
                    }else{
                        $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}","html"=>$gnhtml);
                    }
                }
            }
        }
        exit(json_encode($result));
    }//更换挂机账号
    elseif($mod == "phonelogin"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $sjh = daddslashes($_REQUEST['sjh']);
        $randstr = daddslashes($_REQUEST['randstr']);
        $ticket = daddslashes($_REQUEST['ticket']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
            $cha2 = $DB->get_row("select * from 95_user where id='{$cha1['user']}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $sjh == "" || $randstr == "" || $ticket == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            if($t == 1){
                if($dg['admin_id'] != $cxyh['id']){
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }else{
                    $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=phonelogin&qid={$cha1['qid']}&phone={$sjh}&randstr={$randstr}&ticket={$ticket}");
                }
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=phonelogin&qid={$cha1['qid']}&phone={$sjh}&randstr={$randstr}&ticket={$ticket}");
            }
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                if($t == 1){
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cha2['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','[后台操作],提交手机号登录','{$time}','{$times}')");
                }else{
                    $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cxyh['id']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','提交手机号登录','{$time}','{$times}')");
                }
                $result = array("code"=>0);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//提交手机号登录接口
    elseif($mod == "phonecode"){
        $id = daddslashes($_REQUEST['id']);
        $yzm = daddslashes($_REQUEST['yzm']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){//后台操作
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $yzm == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else {
            if ($t == 1) {
                if ($dg['admin_id'] != $cxyh['id']) {
                    $result = array("code" => -5000, "msg" => "权限不足");
                    exit(json_encode($result));
                }
            }
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=phonecode&qid={$cha1['qid']}&code={$yzm}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"success","status"=>$arr['status'],"sid"=>$arr['sid'],"cap_cd"=>$arr['cap_cd'],"phone"=>$arr['phone'],"qrdata"=>$arr['qrdata'],"next"=>$arr['next']);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//提交手机号登录短信验证码接口

    elseif($mod == "new"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_new WHERE uid='{$dg['id']}'");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"管理员还未发布公告");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_new WHERE uid='{$dg['id']}' order by px asc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[] = array('id'=>$res['id'],'t'=>$res['t'],'time'=>format_date(strtotime($res['t2'])),'y'=>$res['ys']);
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//获取文章
    elseif($mod == "newtext"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_new where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"文章不存在");
        }else{
            $result = array("code"=>0,"msg"=>"ok","text"=>$cha1['text']);
        }
        exit(json_encode($result));
    }
    elseif($mod == "admin_list_newa"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $sql = "1";
            $numrows = $DB->count("SELECT count(*) from 95_admin_new WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 6;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_admin_new WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        't'=>$res['bt'],
                        'text'=>$res['text'],
                        'time'=>$res['t2'],
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//用户公告列表
    elseif($mod == "admin_list_new"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $sql = "uid='{$dg['id']}'";
            $numrows = $DB->count("SELECT count(*) from 95_new WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 6;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_new WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        't'=>$res['t'],
                        'text'=>$res['text'],
                        'time'=>$res['t2'],
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//用户公告列表
    elseif($mod == "admin_setxs_new"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        if($t == 1){
            $cha1 = $DB->get_row("select * from 95_new where id='{$id}' and uid='{$dg['id']}' limit 1");
        }elseif($t == 2){
            $cha1 = $DB->get_row("select * from 95_admin_new where id='{$id}' limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "公告不存在");
        }else{
            if($cha1['zt'] == 1){
                if($t == 1){
                    $DB->query("update 95_new set zt='2' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "id" => $cha1['id'], "msg" => "已隐藏该公告", "html" => '<label class="custom-toggle"><input type="checkbox"><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'1\',\''.$cha1['id'].'\')"></span></label>');
                }elseif($t == 2){
                    if($dg['id'] != 1000 && $cxyh['id'] != 1000){
                        $result = array("code" => -5000, "msg" => "权限不足");
                    }else{
                        $DB->query("update 95_admin_new set zt='2' where id='{$cha1['id']}'");
                        $result = array("code" => 0, "id" => $cha1['id'], "msg" => "已隐藏该公告", "html" => '<label class="custom-toggle"><input type="checkbox"><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'2\',\''.$cha1['id'].'\')"></span></label>');
                    }
                }
            }
            elseif($cha1['zt'] == 2){
                if($t == 1){
                    $DB->query("update 95_new set zt='1' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "id" => $cha1['id'], "msg" => "已显示该公告", "html" => '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'1\',\''.$cha1['id'].'\')"></span></label>');
                }elseif($t == 2){
                    if($dg['id'] != 1000 && $cxyh['id'] != 1000){
                        $result = array("code" => -5000, "msg" => "权限不足");
                    }else{
                        $DB->query("update 95_admin_new set zt='1' where id='{$cha1['id']}'");
                        $result = array("code" => 0, "id" => $cha1['id'], "msg" => "已显示该公告", "html" => '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'2\',\''.$cha1['id'].'\')"></span></label>');
                    }
                }
            }
            else{
                $result = array("code" => -2, "msg" => "非法操作");
            }
        }
        exit(json_encode($result));
    }//用户公告列表显示
    elseif($mod == "admin_add_new"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作");
        }else{
            $xszt = daddslashes($_REQUEST['xszt']);
            $ggsd = daddslashes($_REQUEST['ggsd']);
            $bt = daddslashes($_REQUEST['bt']);
            $nr = daddslashes($_REQUEST['nr']);
            $px = daddslashes($_REQUEST['px']);
            if($xszt == "" ||$ggsd == "" || $bt == "" || $px == ""){
                $result = array("code" => -2000, "msg" => "参数不完整");
            }else{
                if($t == 1){//发布用户公告
                    if($nr == ""){
                        $result = array("code" => -2000, "msg" => "参数不完整");
                    }else{
                        $DB->query("insert into `95_new` (`uid`,`px`,`t`,`text`,`ys`,`t1`,`t2`,`zt`) values ('{$dg['id']}','{$px}','{$bt}','{$nr}','{$ggsd}','{$time}','{$times}','{$xszt}')");
                        $result = array("code" => 0, "msg" => "发布成功", "t" => 1);
                    }
                }elseif($t == 2){//发布后台公告
                    if($dg['id'] != 1000 && $cxyh['id'] != 1000){
                        $result = array("code" => -5000, "msg" => "权限不足");
                    }else{
                        if($nr == ""){
                            $lx = 1;
                        }else{
                            $lx = 2;
                        }
                        $DB->query("insert into `95_admin_new` (`px`,`t`,`bt`,`text`,`ys`,`t1`,`t2`,`zt`) values ('{$px}','{$lx}','{$bt}','{$nr}','{$ggsd}','{$time}','{$times}','{$xszt}')");
                        $result = array("code" => 0, "msg" => "发布成功", "t" => 2);
                    }
                }else{
                    $result = array("code" => -1, "msg" => "非法操作，已上传信息");
                }
            }
        }
        exit(json_encode($result));
    }//发布公告
    elseif($mod == "admin_set_new"){
        $t = daddslashes($_REQUEST['t']);
        $id = daddslashes($_REQUEST['id']);
        if($t == 1){
            $cha1 = $DB->get_row("select * from 95_new where id='{$id}' and uid='{$dg['id']}' limit 1");
        }elseif($t == 2){
            $cha1 = $DB->get_row("select * from 95_admin_new where id='{$id}' limit 1");
        }
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作");
        }elseif(!$cha1){
            $result = array("code" => -2, "msg" => "公告不存在");
        }else{
            $xszt = daddslashes($_REQUEST['xszt']);
            $ggsd = daddslashes($_REQUEST['ggsd']);
            $bt = daddslashes($_REQUEST['bt']);
            $nr = daddslashes($_REQUEST['nr']);
            $px = daddslashes($_REQUEST['px']);
            if($t == 1){
                if($xszt == "" || $ggsd == "" || $bt == "" || $nr == "" || $px == ""){
                    $result = array("code" => -2000, "msg" => "参数不完整");
                }else{
                    $DB->query("update 95_new set px='{$px}',t='{$bt}',text='{$nr}',ys='{$ggsd}',zt='{$xszt}' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "保存成功","t" => 1);
                }
            }elseif($t == 2) {
                if ($dg['id'] != 1000 && $cxyh['id'] != 1000) {
                    $result = array("code" => -5000, "msg" => "权限不足");
                } else {
                    if($xszt == "" || $ggsd == "" || $bt == "" || $px == ""){
                        $result = array("code" => -2000, "msg" => "参数不完整");
                    }else{
                        if($nr == ""){
                            $lx = 1;
                        }else{
                            $lx = 2;
                        }
                        $DB->query("update 95_admin_new set px='{$px}',t='{$lx}',bt='{$bt}',text='{$nr}',ys='{$ggsd}',zt='{$xszt}' where id='{$cha1['id']}'");
                        $result = array("code" => 0, "msg" => "保存成功","t" => 2);
                    }
                }
            }
        }
        exit(json_encode($result));
    }//修改公告
    elseif($mod == "admin_del_new"){
        $t = daddslashes($_REQUEST['t']);
        $id = daddslashes($_REQUEST['id']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作");
        }else{
           if($t == 1){
               $cha1 = $DB->get_row("select * from 95_new where id='{$id}' and uid='{$dg['id']}' limit 1");
               if(!$cha1){
                   $result = array("code" => -2, "msg" => "公告不存在");
               }else{
                   $DB->query("DELETE FROM 95_new WHERE id='{$cha1['id']}'");
                   $result = array("code" => 0, "msg" => "删除成功", "t" => 1);
               }
           }elseif($t == 2){
               if($dg['id'] != 1000 && $cxyh['id'] != 1000){
                   $result = array("code" => -5000, "msg" => "权限不足");
               }else{
                   $cha1 = $DB->get_row("select * from 95_admin_new where id='{$id}' limit 1");
                   if(!$cha1){
                       $result = array("code" => -2, "msg" => "公告不存在");
                   }else{
                       $DB->query("DELETE FROM 95_admin_new WHERE id='{$cha1['id']}'");
                       $result = array("code" => 0, "msg" => "删除成功", "t" => 2);
                   }
               }
           }else{
               $result = array("code" => -1, "msg" => "非法操作");
           }
        }
        exit(json_encode($result));
    }//删除公告
    elseif($mod == "admin_newtext"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_admin_new where id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif(!$cha1 || $cha1['t'] != 2 || $cha1['text'] == ""){
            $result = array("code"=>-1,"msg"=>"文章不存在");
        }else{
            $result = array("code"=>0,"msg"=>"ok","text"=>$cha1['text']);
        }
        exit(json_encode($result));
    }//取后台公告内容

    elseif($mod == "admin_list_qq"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "uid='{$dg['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and qq='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 6;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $cha1 = $DB->get_row("select * from 95_user where id='{$res['user']}' limit 1");
                    $data[]=array(
                        'id'=>$res['id'],
                        'uid'=>$res['user'],
                        'user'=>$cha1['user'],
                        'qq'=>$res['qq'],
                        'nick'=>$res['nick'],
                        'ztc'=>qqztcss($res['zt']),
                        'zt'=>qqzt($res['zt']),
                        'dq'=>gjdq($res['area']),
                        'exetm'=>$res['exetm'],
                        'time'=>$res['t2']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//QQ列表
    elseif($mod == "admin_del_qq"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_qq where id='{$id}' and uid='{$dg['id']}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif(!$cha1){
            $result = array("code"=>-2,"msg"=>"代挂账号不存在");
        }else{
//            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=delete&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $DB->query("DELETE FROM 95_qq WHERE id='{$cha1['id']}'");
                $DB->query("DELETE FROM 95_qqnew WHERE qid='{$cha1['qid']}'");

                $result = array("code"=>0,"msg"=>"删除成功，请稍后...");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//后台删除代挂qq
    elseif($mod == "admin_set_qqpass"){
        $id = daddslashes($_REQUEST['id']);
        $pass = daddslashes($_REQUEST['pass']);
        $cha1 = $DB->get_row("select * from 95_qq where id='{$id}' and uid='{$dg['id']}' limit 1");
        $cha2 = $DB->get_row("select * from 95_user where id='{$cha1['user']}' and uid='{$dg['id']}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $pass == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(preg_match("/[\x7f-\xff]/", $pass)){
            $result = array("code"=>-1,"msg"=>"密码不合法");
        }elseif(mb_strlen($pass,'UTF8') < 5 || mb_strlen($pass,'UTF8') > 30) {
            $result = array("code" => -1, "msg" => "密码不合法");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif(!$cha1){
            $result = array("code"=>-2,"msg"=>"代挂账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&smkey={$cha2['sm_key']}&qid={$cha1['qid']}&pass=".md5($pass));
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $DB->query("update 95_qq set zt='{$arr['status']}',nick='{$arr['conf']['nick']}',pass='{$pass}' where id='{$cha1['id']}'");
                $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['user']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','[后台操作],更新挂机密码','{$time}','{$times}')");
                $result = array("code"=>0,"msg"=>"挂机密码更新成功");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//后台更新代挂密码
    elseif($mod == "admin_dg_jg"){
        $xm = daddslashes($_REQUEST['xm']);
        $sc = daddslashes($_REQUEST['sc']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($xm == "" || $sc == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($sc < 1 || $sc > 4){
            $result = array("code"=>-1,"msg"=>"下单时长不合法");
        }else{
            $sclx = xdsc($sc);
            if($dg['type'] != 1){
                $cha2 = $DB->get_row("select * from 95_data where id='{$dg['sjzz_id']}' limit 1");//分站取顶级主站信息
            }
            if($sc == 1){//1月
                $cheng = 1;
                $xddw = 'm';
            }elseif($sc == 2){//3月
                $cheng = 3;
                $xddw = 'm';
            }elseif($sc == 3){//1年
                $cheng = 1;
                $xddw = 'y';
            }elseif($sc == 4){//永久
                $cheng = 1;
                $xddw = 'e';
            }
            if($dg['type'] == 1){
                $htcb = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cheng,2);//主站后台成本
            }else{
                if($dg['type'] == 2){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_pj_cb'],2);//普及分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }elseif($dg['type'] == 3){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_zy_cb'],2);//专业分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }elseif($dg['type'] == 4){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_zx_cb'],2);//尊享分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }
            }
            $result = array("code"=>0,"jg"=>$htcb);
        }
        exit(json_encode($result));
    }//后台代挂价格返回
    elseif($mod == "admin_dg_xd"){
        $id = daddslashes($_REQUEST['id']);
        $xm = daddslashes($_REQUEST['xm']);
        $sc = daddslashes($_REQUEST['sc']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $xm == "" || $sc == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($sc < 1 || $sc > 4){
            $result = array("code"=>-1,"msg"=>"下单时长不合法");
        }elseif(!$cha1){
            $result = array("code"=>-2,"msg"=>"账号不存在");
        }else{
            $sclx = xdsc($sc);
            if($dg['type'] != 1){
                $cha2 = $DB->get_row("select * from 95_data where id='{$dg['sjzz_id']}' limit 1");//分站取顶级主站信息
            }
            if($sc == 1){//1月
                $cheng = 1;
                $xddw = 'm';
            }elseif($sc == 2){//3月
                $cheng = 3;
                $xddw = 'm';
            }elseif($sc == 3){//1年
                $cheng = 1;
                $xddw = 'y';
            }elseif($sc == 4){//永久
                $cheng = 1;
                $xddw = 'e';
            }
            if($dg['type'] == 1){
                $htcb = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cheng,2);//主站后台成本
            }else{
                if($dg['type'] == 2){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_pj_cb'],2);//普及分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }elseif($dg['type'] == 3){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_zy_cb'],2);//专业分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }elseif($dg['type'] == 4){
                    $htcb1 = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cha2['fz_zx_cb'],2);//尊享分站后台成本
                    $htcb = bcmul($htcb1,$cheng,2);
                }
                $cjcb = bcmul($chaoji[''.xmms($xm).'_cb_'.$sclx.''],$cheng,2);//顶级主站的成本
                $fzcb = $htcb;//分站的后台成本
                $zzlr = bcsub($htcb,$cjcb,2);//分站反主站成本利润
            }

            if($dg['price'] < $htcb){
                $result = array("code"=>-3,"msg"=>"后台余额不足，请联系售后");
                exit(json_encode($result));
            }else{
                $js1 = bcsub($dg['price'],$htcb,2);//后台
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=order&qid={$cha1['qid']}&xm={$xm}&num={$cheng}&unit={$xddw}");
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','2','{$dg['price']}','{$js1}','{$htcb}','[后台下单]用户：{$cxyh['user']}，QQ：{$cha1['qq']}下单，{$arr['name']}','{$time}','{$times}')");
                    $DB->query("update 95_data set price='{$js1}' where id='{$dg['id']}'");//后台扣费
                    if($dg['type'] != 1){
                        if($zzlr >= 0.01){
                            $js3 = bcadd($cha2['price'],$zzlr,2);//分站反利润给主站
                            $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$cha2['id']}','1','{$cha2['price']}','{$js3}','{$zzlr}','站点[{$dg['id']}]通过后台下单代挂返利({$arr['name']})，主站成本：{$cjcb}，分站成本：{$fzcb}，获得利润：{$zzlr}','{$time}','{$times}')");
                            $DB->query("update 95_data set price='{$js3}' where id='{$cha2['id']}'");
                        }
                    }

                    if($cha1){//续费
                        $DB->query("update 95_qq set nick='{$arr['data']['conf']['nick']}',zt='{$arr['data']['status']}' where id='{$cha1['id']}'");
                        $DB->query("insert into `95_qqnew` (`uid`,`user`,`qid`,`nick`,`qq`,`msg`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['user']}','{$cha1['qid']}','{$cha1['nick']}','{$cha1['qq']}','[后台下单],{$arr['name']}','{$time}','{$times}')");
                    }else{
                        $result = array("code"=>-4,"msg"=>"账号不存在");
                    }

                    $result = array("code"=>0,"msg"=>"下单成功");
                }else{
                    $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
                }
            }
        }
        exit(json_encode($result));
    }//后台代挂下单/续费
    elseif($mod == "admin_dg_qq"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $dj_list = array();
                $qd_list = array();
                $kz_list = array();
                foreach ($arr['list'] as $jsxm => $jsarr){
                    $enddate = date('Y-m-d H:i:s', $jsarr['time']);
                    $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
                    $dggnkg = '';

                    if($jsarr['time'] <= 0) {//未下单
                        $dgzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                        $dggnkg = '';
                        $gncss = 'hui';
                    }elseif($syts < 1) {//已到期
                        $dgzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                        $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($jsxm,1).'</span></div>';
                        $dggnkg = '';
                        $gncss = 'hui';
                    }else{
                        if($jsarr['status'] == 20 || $jsarr['status'] == 21){
                            $dgzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">挂机异常</span>';
                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($jsarr['status'],$jsxm).'</span></div>';
                            $gncss = gnztcss($jsarr['status']);
                        }

                        if($arr['status'] == 1 && $jsarr['mod'] == 1 && $jsarr['status'] == 0){
                            $dgzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$jsxm).'</span>';//等待挂机
                            $gncss = gnztcss(5);
                        }else{
                            $dgzt = '<span class="badge badge-pill badge-'.gnztcss($jsarr['status']).'">'.gnztms($jsarr['status'],$jsxm).'</span>';
                            $gncss = gnztcss($jsarr['status']);
                        }

                        if($jsxm == 'yd' && $jsarr['mod'] == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                            $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                        }else{
                            $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $jsarr['time']).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                        }

                        if($arr['status'] !=1){
                            $gnjz = 'disabled';
                            $onclick = "onclick=\"gnjz()\"";
                        }else{
                            $gnjz = '';
                            $onclick = "onclick=\"gnzt('{$cha1['id']}','{$jsxm}')\"";
                        }

                        if($jsarr['mod'] == 1 && $arr['status'] == 1){//当前开启中
                            $gnkg = 'checked';
                            $gnkgs = 0;
                        }else{
                            $gnkg = '';
                            $gnkgs = 1;
                        }

                        $dggnkg = '<div style="padding-right: 10px;">
                                       <label class="custom-toggle">
                                           <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                           <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                       </label>
                                   </div>';
                    }

                    if($jsxm == "pc" ||$jsxm == "yy" ||$jsxm == "gd" || $jsxm == "sq" || $jsxm == "xz" || $jsxm == "gj" || $jsxm == "sy" || $jsxm == "yd" || $jsxm == "kj" || $jsxm == "ws" || $jsxm == "cm" || $jsxm == "sk" || $jsxm == "qz" || $jsxm == "ad" || $jsxm == "lx" || $jsxm == "sj"){
                        $dj_list[]=array(
                            'name'=>dgxm($jsxm),
                            'xm'=>$jsxm,
                            'gnc'=>$gncss,
                            'dgzt'=>$dgzt,
                            'dgfbt'=>$dgfbt,
                            'dggnkg'=>$dggnkg
                        );
                    }

                    if($jsxm == "hy" || $jsxm == "dh" || $jsxm == "hz" || $jsxm == "lz" || $jsxm == "lv" || $jsxm == "yq" || $jsxm == "ht" || $jsxm == "sp" || $jsxm == "sw" || $jsxm == "cd" || $jsxm == "ld"){
                        $qd_list[]=array(
                            'name'=>dgxm($jsxm),
                            'xm'=>$jsxm,
                            'gnc'=>$gncss,
                            'dgzt'=>$dgzt,
                            'dgfbt'=>$dgfbt,
                            'dggnkg'=>$dggnkg
                        );
                    }

                    if($jsxm == "mc" || $jsxm == "cc" || $jsxm == "re" || $jsxm == "xy" || $jsxm == "dr" || $jsxm == "ql" || $jsxm == "mg" || $jsxm == "kg"){
                        $kz_list[]=array(
                            'name'=>dgxm($jsxm),
                            'xm'=>$jsxm,
                            'gnc'=>$gncss,
                            'dgzt'=>$dgzt,
                            'dgfbt'=>$dgfbt,
                            'dggnkg'=>$dggnkg
                        );
                    }

                }

                $result = array(
                    "code"=>0,
                    "msg"=>"OK",
                    "nick"=>$arr['conf']['nick'],
                    "qq"=>$arr['qq'],
                    "qqzt"=>qqzt($arr['status']),
                    "qqztc"=>qqztcss($arr['status']),
                    "qqztms"=>qqztms($arr['status']),
                    "dj_list"=>$dj_list,
                    "qd_list"=>$qd_list,
                    "kz_list"=>$kz_list,
                    "status"=>$arr['status']
                );
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//取qq代挂配置
    elseif($mod == "admin_dg_set"){
        $id = daddslashes($_REQUEST['id']);
        $xm = daddslashes($_REQUEST['xm']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and id='{$id}' limit 1");
        $cha2 = $DB->get_row("select * from 95_user where id='{$cha1['user']}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($id == "" || $xm == ""){
            $result = array("code"=>-2000,"msg"=>"参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=operate&qid={$cha1['qid']}&xm=".$xm."&status=0&smkey=".$cha2['sm_key']."");
            $arr = json_decode($dgapi,true);

            $dgapis = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
            $arrs = json_decode($dgapis,true);
            foreach ($arrs['list'] as $dlxm=>$dlarr){
                if($dlxm == $xm){
                    $zt = $dlarr['mod'];//当前功能开关 //1开启/0关闭
                    $gnzt = $dlarr['status'];//当前功能状态码
                    $gntime = $dlarr['time'];
                }
            }


            $enddate = date('Y-m-d H:i:s', $gntime);
            $syts = floor((strtotime($enddate)-strtotime($times))/86400);//剩余天数
            $xf ='xf(\''.$cha1['qq'].'\',\''.$xm.'\',\''.$cha1['id'].'\')';

            if($gntime <= 0){//未下单
                $dqzt = '<span class="text-sm text-warning" style="margin-left:5px;">未下单</span>';
                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
                $dggnkg = '';
            }elseif($syts < 1){//已到期
                $dqzt = '<span class="text-sm text-danger" style="margin-left:5px;">已到期</span>';
                $dgfbt = '<div class="text-hui"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.dgxm($xm,1).'</span></div>';
                $dggnkg = '';
            }else{
                if($gnzt == 20 || $gnzt == 21){
                    $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">挂机异常</span>';
                    $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">'.gnztms($gnzt,$xm).'</span></div>';
                }else{
                    if($arr['status'] == 1 && $zt == 1 && $gnzt == 0){
                        $dqzt = '<span class="badge badge-pill badge-'.gnztcss(5).'">'.gnztms(5,$xm).'</span>';
                    }else{
                        $dqzt = '<span class="badge badge-pill badge-'.gnztcss($gnzt).'">'.gnztms($gnzt,$xm).'</span>';
                    }

                    if($xm == 'yd' && $zt == 1 && $arr['status'] == 1 && $arr['cache']['ydlimit'] == 1){
                        $dgfbt = '<div class="text-danger"><i class="fa fa-exclamation-circle" style="vertical-align: middle"></i> <span class="text-sms mb-0">已达到月8次上限，本月不再进行加速</span></div>';
                    }else{
                        $dgfbt = '<div><i class="fa fa-clock-o text-hui" style="vertical-align: middle"></i> <span class="text-sms mb-0 text-warning">'.date('Y-m-d', $gntime).'</span><span class="text-sms mb-0 text-hui" style="margin-left:5px;">剩余 '.$syts.' 天</span></div>';
                    }
                }

                if($arrs['status'] !=1){
                    $gnjz = 'disabled';
                    $onclick = "onclick=\"gnjz()\"";
                }else{
                    $gnjz = '';
                    $onclick = "onclick=\"gnzt('{$cha1['id']}','{$xm}')\"";
                }

                if($zt == 1 && $arrs['status'] == 1){//当前开启中
                    $gnkg = 'checked';
                    $gnkgs = 0;
                }else{
                    $gnkg = '';
                    $gnkgs = 1;
                }

                $dggnkg = '<div style="padding-right: 10px;">
                                <label class="custom-toggle">
                                    <input type="checkbox" '.$gnkg.' '.$gnjz.'>
                                    <span class="custom-toggle-slider rounded-circle" '.$onclick.'></span>
                                </label>
                           </div>';
            }

            $gnhtml = '<div class="row align-items-center">
                    <div class="col-auto xmtpbj">
                        <img alt="" src="./assets/argon/img/dg/'.$xm.'.png" class="xmimg">
                    </div>
                    <div class="col ml--2">
                         <div class="d-flex justify-content-between align-items-center">
                             <div>
                                 <span id="is'.$xm.'c"><i class="fa fa-circle text-'.gnztcss($gnzt).'" style="vertical-align: middle"></i></span>
                                 <span class="mb-0 text-sm btjc" style="color: hsl(249,32%,50%);">'.dgxm($xm).'</span>
                                 <span>'.$dqzt.'</span>
                             </div>
                         </div>
            '.$dgfbt.'
                    </div>
            '.$dggnkg.'
                </div>';

            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>$arr['message'],"html"=>$gnhtml);
            }elseif($arr['ret'] == -2304){
                $result = array("code"=>-3,"msg"=>"该功能还未下单，请先下单后再操作","html"=>$gnhtml);
            }elseif($arr['ret'] == -2305){
                $result = array("code"=>-4,"msg"=>"该功能已经到期，请先续费后再操作","html"=>$gnhtml);
            }elseif($arr['ret'] == -2306){
                $result = array("code"=>-5,"msg"=>"下单任意套装后才可以使用免费功能哦","html"=>$gnhtml);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}","html"=>$gnhtml);
            }
        }
        exit(json_encode($result));
    }//后台操作代挂功能状态

    elseif($mod == "admin_list_ye"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_htyejl WHERE uid='{$dg['id']}'");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_htyejl WHERE uid='{$dg['id']}' order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        't'=>$res['t'],
                        'c1'=>$res['c1'],
                        'c2'=>$res['c2'],
                        'c3'=>$res['c3'],
                        'msg'=>$res['ms'],
                        'time'=>$res['t2']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//后台余额记录列表
    elseif($mod == "admin_list_yhye"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "uid='{$dg['id']}'";
            }else{
                $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and user='{$s}' limit 1");
                if($cha1){
                    $sql = "uid='{$dg['id']}' and user='{$cha1['id']}'";
                }else{
                    $result = array("code"=>-3,"msg"=>"用户不存在");
                    exit(json_encode($result));
                }
            }

            $numrows = $DB->count("SELECT count(*) from 95_yhyejl WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_yhyejl WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $cha2 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$res['user']}' limit 1");
                    $data[]=array(
                        'id'=>$res['id'],
                        't'=>$res['t'],
                        'uid'=>$res['user'],
                        'user'=>$cha2['user'],
                        'c1'=>$res['c1'],
                        'c2'=>$res['c2'],
                        'c3'=>$res['c3'],
                        'msg'=>$res['ms'],
                        'time'=>$res['t2']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//用户余额记录列表
    elseif($mod == "admin_list_km"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "uid='{$dg['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and km='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_km WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_km WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    if($res['dw'] == 1){
                        $kmlx = dgxm($res['lx']).' x '.$res['sc'].'月';
                    }elseif($res['dw'] == 2){
                        $kmlx = dgxm($res['lx']).' x '.$res['sc'].'年';
                    }elseif($res['dw'] == 3){
                        $kmlx = dgxm($res['lx']).' x 永久';
                    }

                    if($res['zt'] == 1){
                        $sysj = '-';
                        $syz = '-';
                        $syq = '-';
                    }elseif($res['zt'] == 1){
                        $sysj = $res['t4'];
                        $syz = $res['syz'];
                        $syq = $res['yzq'];
                    }

                    $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$res['user']}' limit 1");

                    $data[]=array(
                        'id'=>$res['id'],
                        'km'=>$res['km'],
                        'lx'=>$kmlx,
                        'uid'=>$res['user'],
                        'user'=>$cha1['user'],
                        'scsj'=>$res['t2'],
                        'sysj'=>$sysj,
                        'syz'=>$syz,
                        'syq'=>$syq,
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//卡密列表
    elseif($mod == "admin_del_km"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作已上传站点信息");
        }else{
            if($t == 1){
                $id = daddslashes($_REQUEST['id']);
                $cha1 = $DB->get_row("select * from 95_km where uid='{$dg['id']}' and id='{$id}' limit 1");
                if($id == "" || !$cha1){
                    $result = array("code" => -2, "msg" => "卡密不存在");
                }else{
                    $DB->query("DELETE FROM 95_km WHERE id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "删除成功");
                }
            }elseif($t == 2){
                $DB->query("DELETE FROM 95_km WHERE uid='{$dg['id']}' and zt='2'");
                $result = array("code" => 0, "msg" => "清空成功");
            }else{
                $result = array("code" => -1, "msg" => "非法操作已上传站点信息");
            }
        }
        exit(json_encode($result));
    }//删除卡密/清空已使用卡密
    elseif($mod == "admin_list_dgjl"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "uid='{$dg['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and qq='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_qqnew WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_qqnew WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$res['user']}' limit 1");
                    $data[]=array(
                        'id'=>$res['id'],
                        'qq'=>$res['qq'],
                        'nick'=>$res['nick'],
                        'uid'=>$res['user'],
                        'user'=>$cha1['user'],
                        'time'=>$res['t2'],
                        'msg'=>$res['msg']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//代挂记录列表
    elseif($mod == "admin_del_dgjl"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作已上传站点信息");
        }else{
            if($t == 1){
                $id = daddslashes($_REQUEST['id']);
                $cha1 = $DB->get_row("select * from 95_qqnew where uid='{$dg['id']}' and id='{$id}' limit 1");
                if($id == "" || !$cha1){
                    $result = array("code" => -2, "msg" => "记录不存在");
                }else{
                    $DB->query("DELETE FROM 95_qqnew WHERE id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "删除成功");
                }
            }elseif($t == 2){
                $DB->query("DELETE FROM 95_qqnew WHERE uid='{$dg['id']}'");
                $result = array("code" => 0, "msg" => "清空成功");
            }else{
                $result = array("code" => -1, "msg" => "非法操作已上传站点信息");
            }
        }
        exit(json_encode($result));
    }//删除记录/清空记录
    elseif($mod == "admin_list_dd"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "uid='{$dg['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and ddh='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_dd WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_dd WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$res['user']}' limit 1");
                    $data[]=array(
                        'id'=>$res['id'],
                        'uid'=>$res['user'],
                        'user'=>$cha1['user'],
                        'ddh'=>$res['ddh'],
                        't'=>$res['t'],
                        'price'=>$res['price'],
                        'time'=>$res['t1'],
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//订单列表
    elseif($mod == "admin_list_user"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "uid='{$dg['id']}'";
            }else{
                $sql = "uid='{$dg['id']}' and user='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_user WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_user WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $rs2 = $DB->query("SELECT * FROM 95_dd where uid='{$dg['id']}' and (zt='2' && user='{$res['id']}')");
                    $price3=0;
                    while($res2 = $DB->fetch($rs2)){
                        $price3+=$res2['price'];
                    }
                    if($res['sm_key'] == "" || $res['sm_key'] == null){
                        $smzt = 1;
                    }else{
                        $smzt = 2;
                    }
                    if($res['sjh'] == null || $res['sjh'] == ""){
                        $sjh = null;
                    }else{
                        $sjh = substr_replace($res['sjh'],'****',3,4);
                    }
                    $data[]=array(
                        'id'=>$res['id'],
                        'uid'=>$res['id'],
                        'user'=>$res['user'],
                        'qq'=>$res['qq'],
                        'price'=>$res['price'],
                        'leiji'=>number_format($price3,2,".",""),
                        'daili'=>$res['daili'],
                        'time'=>$res['t2'],
                        'zt'=>$res['zt'],
                        'smzt'=>$smzt
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//用户列表
    elseif($mod == "admin_list_userset"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "用户不存在");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_qq WHERE uid='{$dg['id']}' and user='{$cha1['id']}'");
            $rs2 = $DB->query("SELECT * FROM 95_dd where uid='{$dg['id']}' and (zt='2' && user='{$cha1['id']}')");
            $price3=0;
            while($res2 = $DB->fetch($rs2)){
                $price3+=$res2['price'];
            }
            $result = array(
                "code" => 0,
                "uid" => $cha1['id'],
                "user" => $cha1['user'],
                "qq" => $cha1['qq'],
                "gjsl" => $numrows,
                "price" => $cha1['price'],
                'leiji'=>number_format($price3,2,".",""),
                "daili" => $cha1['daili'],
                "zt" => $cha1['zt']
            );
        }
        exit(json_encode($result));
    }//取用户信息
    elseif($mod == "admin_set_userye"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $je = daddslashes($_REQUEST['je']);
        $ms = daddslashes($_REQUEST['ms']);
        $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $je == "" || $ms == "" || $t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "用户不存在");
        }elseif($je < 0.01){
            $result = array("code" => -2, "msg" => "金额操作不能低于0.01元");
        }else{
            if($t == 1){
                if($je > 3000){
                    $result = array("code" => -4, "msg" => "金额操作不能高于3000元");
                }else{
                    $js1 = bcadd($cha1['price'],$je,2);
                    $czje = number_format($je,2,".","");
                    $czh = number_format($js1,2,".","");
                    $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['id']}','1','{$cha1['price']}','{$czh}','{$czje}','{$ms}','{$time}','{$times}')");
                    $DB->query("update 95_user set price='{$js1}' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "操作成功");
                }
            }elseif($t == 2){
                if($je > $cha1['price']){
                    $result = array("code" => -5, "msg" => "Ta有这么多余额让你扣?");
                }else{
                    $js1 = bcsub($cha1['price'],$je,2);
                    $czje = number_format($je,2,".","");
                    $czh = number_format($js1,2,".","");
                    $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['id']}','2','{$cha1['price']}','{$czh}','{$czje}','{$ms}','{$time}','{$times}')");
                    $DB->query("update 95_user set price='{$js1}' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "操作成功");
                }
            }else{
                $result = array("code" => -3, "msg" => "非法操作已上传站点信息");
            }
        }
        exit(json_encode($result));
    }//后台加款/扣款
    elseif($mod == "admin_set_userdl"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "用户不存在");
        }elseif($t < 1 || $t > 3){
            $result = array("code" => -2, "msg" => "代理等级不存在");
        }else{
            if($t == 1){
                $cbjg = $chaoji['qt_dl_jg'];
                $dlname = '青铜代理';
                $dlt = 2;
            }elseif($t == 2){
                $cbjg = $chaoji['by_dl_jg'];
                $dlname = '白银代理';
                $dlt = 3;
            }elseif($t == 3){
                $cbjg = $chaoji['zs_dl_jg'];
                $dlname = '钻石代理';
                $dlt = 4;
            }
            if($dg['price'] < $cbjg){
                $result = array("code" => -3, "msg" => "后台余额不足");
            }else{
                $js1 = bcsub($dg['price'],$cbjg,2);
                if($cxyh['daili'] != 1) {//已经是代理
                    if($t == 1){
                        if($cha1['daili'] >= 2){
                            $result = array("code" => -4, "msg" => "不能降级或已是最高等级代理[1]");
                            exit(json_encode($result));
                        }
                    }elseif($t == 2){
                        if($cha1['daili'] >= 3){
                            $result = array("code" => -4, "msg" => "不能降级或已是最高等级代理[2]");
                            exit(json_encode($result));
                        }
                    }elseif($t == 3){
                        if($cha1['daili'] == 4){
                            $result = array("code" => -4, "msg" => "不能降级或已是最高等级代理[3]");
                            exit(json_encode($result));
                        }
                    }
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js1}','{$cbjg}','管理员后台操作：用户：{$cha1['user']}，升级{$dlname}','{$time}','{$times}')");
                    $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['id']}','2','{$cha1['price']}','{$cha1['price']}','0.00','管理员后台操作：升级{$dlname}','{$time}','{$times}')");
                    $DB->query("update 95_user set daili='{$dlt}' where id='{$cha1['id']}'");
                    $DB->query("update 95_data set price='{$js1}' where id='{$dg['id']}'");
                    $result = array("code" => 0, "msg" => "已升级到，{$dlname}");
                }else{
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js1}','{$cbjg}','管理员后台操作：用户：{$cha1['user']}，升级{$dlname}','{$time}','{$times}')");
                    $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha1['id']}','2','{$cha1['price']}','{$cha1['price']}','0.00','管理员后台操作：开通{$dlname}','{$time}','{$times}')");
                    $DB->query("update 95_user set daili='{$dlt}' where id='{$cha1['id']}'");
                    $DB->query("update 95_data set price='{$js1}' where id='{$dg['id']}'");
                    $result = array("code" => 0, "msg" => "成功开通，{$dlname}");
                }
            }
        }
        exit(json_encode($result));
    }//后台开通代理
    elseif($mod == "admin_jg_dl"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 1 || $t > 3){
            $result = array("code" => -1, "msg" => "代理等级不存在");
        }else{
            if($t == 1){
                $cbjg = $chaoji['qt_dl_jg'];
            }elseif($t == 2){
                $cbjg = $chaoji['by_dl_jg'];
            }elseif($t == 3){
                $cbjg = $chaoji['zs_dl_jg'];
            }
            $result = array("code" => 0, "jg" => $cbjg);
        }
        exit(json_encode($result));
    }//返回代理开通价格
    elseif($mod == "admin_set_userzt"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $t == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "用户不存在");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -2, "msg" => "非法操作已上传站点信息");
        }elseif($cha1['t'] == 1){
            $result = array("code" => -3, "msg" => "该用户为站点管理员无法操作");
        }else{
            $DB->query("update 95_user set zt='{$t}' where id='{$cha1['id']}'");
            $result = array("code" => 0, "msg" => "操作成功");
        }
        exit(json_encode($result));
    }//后台封禁/解禁用户
    elseif($mod == "admin_set_dljg"){
//        $qtdljg = daddslashes($_REQUEST['qtdljg']);
//        $bydljg = daddslashes($_REQUEST['bydljg']);
        $qtdljg = 12345;
        $bydljg = 12345;
        $zsdljg = daddslashes($_REQUEST['zsdljg']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($qtdljg == "" || $bydljg == "" || $zsdljg == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($qtdljg < $chaoji['qt_dl_jg'] || $bydljg < $chaoji['by_dl_jg'] || $zsdljg < $chaoji['zs_dl_jg']){
            $result = array("code" => -1, "msg" => "售价不能低于成本价格");
        }else{
            $DB->query("update 95_data set qt_dl_jg='{$qtdljg}',by_dl_jg='{$bydljg}',zs_dl_jg='{$zsdljg}' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//设置代理开通价格
    elseif($mod == "admin_set_fzjg"){
        $zz_cb = daddslashes(isset($_REQUEST['zz_cb']) ? $_REQUEST['zz_cb'] : 12345);
//        $pj_cb = daddslashes($_REQUEST['pj_cb']);
//        $zy_cb = daddslashes($_REQUEST['zy_cb']);
//        $zx_cb = daddslashes($_REQUEST['zx_cb']);

        $pj_cb = 12345;
        $zy_cb = 12345;
        $zx_cb = 12345;
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($zz_cb == "" || $pj_cb == "" || $zy_cb == "" || $zx_cb == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($zz_cb < $chaoji['zz_cb'] || $pj_cb < $chaoji['pj_cb'] || $zy_cb < $chaoji['zy_cb'] || $zx_cb < $chaoji['zx_cb']){
            $result = array("code" => -1, "msg" => "售价不能低于成本价格");
        }else{
            $DB->query("update 95_data set zz_cb='{$zz_cb}',pj_cb='{$pj_cb}',zy_cb='{$zy_cb}',zx_cb='{$zx_cb}' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//设置分站开通价格
    elseif($mod == "admin_set_dltk"){
//        $dl_qt_cb = daddslashes($_REQUEST['dl_qt_cb']);
//        $dl_by_cb = daddslashes($_REQUEST['dl_by_cb']);
        $dl_qt_cb = 10;
        $dl_by_cb = 10;
        $dl_zs_cb = daddslashes($_REQUEST['dl_zs_cb']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($dl_qt_cb == "" || $dl_by_cb == "" || $dl_zs_cb == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($dl_qt_cb < 2 || $dl_by_cb < 2 || $dl_zs_cb < 2){
            $result = array("code" => -1, "msg" => "不能低于2倍");
        }else{
            $DB->query("update 95_data set dl_qt_cb='{$dl_qt_cb}',dl_by_cb='{$dl_by_cb}',dl_zs_cb='{$dl_zs_cb}' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//设置代理提卡价格
    elseif($mod == "admin_set_yhdgjg"){
        $ut_yh_y = daddslashes($_REQUEST['ut_yh_y']);
        $ut_yh_n = daddslashes($_REQUEST['ut_yh_n']);
        $ut_yh_yj = daddslashes($_REQUEST['ut_yh_yj']);
        $dt_yh_y = daddslashes($_REQUEST['dt_yh_y']);
        $dt_yh_n = daddslashes($_REQUEST['dt_yh_n']);
        $dt_yh_yj = daddslashes($_REQUEST['dt_yh_yj']);
        $kz_yh_y = daddslashes($_REQUEST['kz_yh_y']);
        $kz_yh_n = daddslashes($_REQUEST['kz_yh_n']);
        $kz_yh_yj = daddslashes($_REQUEST['kz_yh_yj']);
		$tz_yh_y = daddslashes($_REQUEST['tz_yh_y']);
        $tz_yh_n = daddslashes($_REQUEST['tz_yh_n']);
        $tz_yh_yj = daddslashes($_REQUEST['tz_yh_yj']);
        $zl_yh_y = daddslashes($_REQUEST['zl_yh_y']);
        $zl_yh_n = daddslashes($_REQUEST['zl_yh_n']);
        $zl_yh_yj = daddslashes($_REQUEST['zl_yh_yj']);
        $dx_yh_y = daddslashes($_REQUEST['dx_yh_y']);
        $dx_yh_n = daddslashes($_REQUEST['dx_yh_n']);
        $dx_yh_yj = daddslashes($_REQUEST['dx_yh_yj']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($ut_yh_y == "" || $ut_yh_n == "" || $ut_yh_yj == "" || $dt_yh_y == "" || $dt_yh_n == "" || $dt_yh_yj == "" || $kz_yh_y == "" || $kz_yh_n == "" || $kz_yh_yj == "" || $dx_yh_y == "" || $dx_yh_n == "" || $dx_yh_yj == "" || $zl_yh_y == "" || $zl_yh_n == "" || $zl_yh_yj == "" || $tz_yh_y == "" || $tz_yh_n == "" || $tz_yh_yj == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($ut_yh_y < dlcbjg(1,'ut',1,'y',2) || $ut_yh_n < dlcbjg(1,'ut',1,'n',2) || $ut_yh_yj < dlcbjg(1,'ut',1,'yj',2)){
            $result = array("code" => -1, "msg" => "豪华全套售价不能低于成本价格");
        }elseif($dt_yh_y < dlcbjg(1,'dt',1,'y',2) || $dt_yh_n < dlcbjg(1,'dt',1,'n',2) || $dt_yh_yj < dlcbjg(1,'dt',1,'yj',2)){
            $result = array("code" => -1, "msg" => "等级套装售价不能低于成本价格");
        }elseif($kz_yh_y < dlcbjg(1,'kz',1,'y',2) || $kz_yh_n < dlcbjg(1,'kz',1,'n',2) || $kz_yh_yj < dlcbjg(1,'kz',1,'yj',2)){
            $result = array("code" => -1, "msg" => "签到套装售价不能低于成本价格");
        }elseif($tz_yh_y < dlcbjg(1,'tz',1,'y',2) || $tz_yh_n < dlcbjg(1,'tz',1,'n',2) || $tz_yh_yj < dlcbjg(1,'tz',1,'yj',2)){
            $result = array("code" => -1, "msg" => "签到扩展售价不能低于成本价格");
        }elseif($dx_yh_y < dlcbjg(1,'dx',1,'y',2) || $dx_yh_n < dlcbjg(1,'dx',1,'n',2) || $dx_yh_yj < dlcbjg(1,'dx',1,'yj',2)){
            $result = array("code" => -1, "msg" => "单项售价不能低于成本价格");
        }elseif($zl_yh_y < dlcbjg(1,'zl',1,'y',2) || $zl_yh_n < dlcbjg(1,'zl',1,'n',2) || $zl_yh_yj < dlcbjg(1,'zl',1,'yj',2)){
            $result = array("code" => -1, "msg" => "扩展套装售价不能低于成本价格");
        }else{
            $DB->query("update 95_data set ut_yh_y='{$ut_yh_y}',ut_yh_n='{$ut_yh_n}',ut_yh_yj='{$ut_yh_yj}' where id='{$dg['id']}'");
            $DB->query("update 95_data set dt_yh_y='{$dt_yh_y}',dt_yh_n='{$dt_yh_n}',dt_yh_yj='{$dt_yh_yj}' where id='{$dg['id']}'");
            $DB->query("update 95_data set kz_yh_y='{$kz_yh_y}',kz_yh_n='{$kz_yh_n}',kz_yh_yj='{$kz_yh_yj}' where id='{$dg['id']}'");
			$DB->query("update 95_data set tz_yh_y='{$tz_yh_y}',tz_yh_n='{$tz_yh_n}',tz_yh_yj='{$tz_yh_yj}' where id='{$dg['id']}'");
            $DB->query("update 95_data set dx_yh_y='{$dx_yh_y}',dx_yh_n='{$dx_yh_n}',dx_yh_yj='{$dx_yh_yj}' where id='{$dg['id']}'");
            $DB->query("update 95_data set zl_yh_y='{$zl_yh_y}',zl_yh_n='{$zl_yh_n}',zl_yh_yj='{$zl_yh_yj}' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//设置用户代挂价格
    elseif($mod == "admin_set_fznh"){
//        $fz_pj_cb = daddslashes($_REQUEST['fz_pj_cb']);
//        $fz_zy_cb = daddslashes($_REQUEST['fz_zy_cb']);
        $fz_pj_cb = 10;
        $fz_zy_cb = 10;

        $fz_zx_cb = daddslashes($_REQUEST['fz_zx_cb']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($dg['type'] != 1){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($fz_pj_cb == "" || $fz_zy_cb == "" || $fz_zx_cb == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($fz_pj_cb < 2 || $fz_zy_cb < 2 || $fz_zx_cb < 2){
            $result = array("code" => -1, "msg" => "不能低于2倍");
        }else{
            $DB->query("update 95_data set fz_pj_cb='{$fz_pj_cb}',fz_zy_cb='{$fz_zy_cb}',fz_zx_cb='{$fz_zx_cb}' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//设置分站拿货价格/主站权限
    elseif($mod == "admin_set_xt"){
        $name = daddslashes($_REQUEST['name']);
        $qq = daddslashes($_REQUEST['qq']);
        $title = daddslashes($_REQUEST['title']);
        $keywords = daddslashes($_REQUEST['keywords']);
        $description = daddslashes($_REQUEST['description']);
        $mb = daddslashes($_REQUEST['mb']);
        $zhuce = daddslashes($_REQUEST['zhuce']);
        $xd = daddslashes($_REQUEST['xd']);
        $daili = daddslashes($_REQUEST['daili']);
        $ktfz = daddslashes($_REQUEST['ktfz']);
        $shouhou1 = daddslashes($_REQUEST['shouhou1']);
        $shouhou2 = daddslashes($_REQUEST['shouhou2']);
        $jy_id = daddslashes($_REQUEST['jy_id']);
        $jy_key = daddslashes($_REQUEST['jy_key']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($name == "" || $qq == "" || $title == "" || $keywords == "" || $description == "" || $mb == "" || $zhuce == "" || $xd == "" || $daili == "" || $ktfz == "" || $shouhou1 == "" || $shouhou2 == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(mb_strlen($qq,'UTF8') < 5 || mb_strlen($qq,'UTF8') > 10 || preg_match("/[\x7f-\xff]/", $qq)){
            $result = array("code" => -1, "msg" => "QQ账号不合法");
        }elseif($mb < 1 || $mb > 1){
            $result = array("code" => -2, "msg" => "模板不存在");
        }elseif($zhuce < 1 || $zhuce > 2 || $xd < 1 || $xd > 2 || $daili < 1 || $daili > 2 || $ktfz < 1 || $ktfz > 2){
            $result = array("code" => -3, "msg" => "非法操作");
        }else{
            $DB->query("update 95_data set name='{$name}',qq='{$qq}',title='{$title}',keywords='{$keywords}' where id='{$dg['id']}'");
            $DB->query("update 95_data set description='{$description}',mb='{$mb}',zhuce='{$zhuce}',xd='{$xd}' where id='{$dg['id']}'");
            $DB->query("update 95_data set daili='{$daili}',ktfz='{$ktfz}',shouhou1='{$shouhou1}',shouhou2='{$shouhou2}',jy_id='1',jy_key='2' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//设置网站信息
    elseif($mod == "admin_fc_je"){
        $t = daddslashes($_REQUEST['t']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($dg['type'] != 1){
            $result = array("code" => -1, "msg" => "此活动不支持分站参加");
        }elseif($dg['fuchi_bl'] == 0){
            $result = array("code" => -2, "msg" => "活动已关闭");
        }else{
          $nfirstday = date('Y-m-01', time());
            $nlastday = date('Y-m-d', strtotime("$nfirstday +1 month -1 day"));

/**            $nfirstday = date('Y-m-01', time());
            $nlastday = date('Y-m-d', strtotime("$nfirstday +1 day"));
*/
            $rs = $DB->query("SELECT * FROM 95_htyejl where  (uid='{$dg['id']}' && lx='2') and (t1>'{$nfirstday}' && t1<'{$nlastday}')");
            $price = 0;
            while($res = $DB->fetch($rs)){ 
                $price+=$res['c3'];
            }
            $yxs = number_format($price,2,".","");
            $js1 = bcdiv($dg['fuchi_bl'],100,2);
            $js2 = bcmul($js1,$yxs,2);
            $fc = number_format($js2,2,".","");

            if($t == 1){
                if($time != $nlastday){
                    $result = array("code" => -3, "msg" => "月底才可以领取扶持金额，过期失效");
                }elseif($dg['fuchi_time'] == $time){
                    $result = array("code" => -4, "msg" => "本月已领取过扶持金额");
                }elseif($yxs <= 0.00){
                    $result = array("code" => -5, "msg" => "此站点本月无销售记录");
                }else{
                    $js3 = bcadd($fc,$dg['price'],2);
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','1','1','{$dg['price']}','{$js3}','{$fc}','[领取扶持]月销售金额：{$yxs}，扶持倍率：{$dg['fuchi_bl']}，扶持金额：{$fc}','{$time}','{$times}')");
                    $DB->query("update 95_data set price='{$js3}',fuchi_time='{$time}' where id='{$dg['id']}'");
                    $result = array("code" => 0, "msg" => "领取成功");
                }
            }else{
                $result = array("code" => 0, "msg" => "OK", "xs" => $yxs, "bl" => $dg['fuchi_bl'].'%', "fc" => $fc);
            }
        }
        exit(json_encode($result));
    }//扶持计划金额返回/主站权限
    elseif($mod == "admin_yecz"){
        $je = daddslashes($_REQUEST['je']);
        $t = daddslashes($_REQUEST['t']);
        $ddh = genRequestSn();
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($je == "" || $t == "") {
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($je < 0.1){
            $result = array("code" => -1, "msg" => "充值金额不能低于0.1元");
        }elseif($t < 1 || $t > 3){
            $result = array("code" => -2, "msg" => "支付方式不存在");
        }else{
            $DB->query("insert into `95_smdd` (`uid`,`user`,`ddh`,`lx`,`t`,`price`,`t1`) values ('{$dg['id']}','{$cxyh['id']}','{$ddh}','2','{$t}','{$je}','{$times}')");
            $zfurl = "{$http}://{$_SERVER['HTTP_HOST']}/api.php?mod=admin_htyecz&ddh={$ddh}";
            $result = array("code" => 0,"msg"=>"订单创建成功，正在发起支付...","url"=>$zfurl);
        }
        exit(json_encode($result));
    }//后台充值创建订单
    elseif($mod == "admin_htyecz"){
        $ddh = daddslashes($_REQUEST['ddh']);
        $cha1 = $DB->get_row("select * from 95_smdd where uid='{$dg['id']}' and (ddh='{$ddh}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            exit(tz('未登录'));
        }elseif($dg['admin_id'] != $cxyh['id']){
            exit(tz('权限不足'));
        }elseif($ddh == "") {
            exit(tz('参数不完整'));
        }elseif(!$cha1){
            exit(tz('订单不存在'));
        }elseif($cha1['zt'] == 2){
            exit(tz('该订单已交易完成'));
        }
        require_once("./lib/epay_submit.class.php");
        $notify_url = "{$http}://{$_SERVER['HTTP_HOST']}/notify_url_sm.php";
        $return_url = "{$http}://{$_SERVER['HTTP_HOST']}/return_url_sm.php";
        $name = "[{$dg['id']}]站点]后台余额充值";
        if($cha1['t'] == 1){
            $zffs = 'wxpay';
            $cha_zf_pz = $DB->get_row("select * from 95_zf where id='{$chaoji['wx_pz']}' limit 1");
            if($cha_zf_pz){
                $alipay_config['partner']		= $cha_zf_pz['did'];
                $alipay_config['key']			= $cha_zf_pz['dkey'];
                $alipay_config['sign_type']     = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['transport']     = $http;
                $alipay_config['apiurl']        = $cha_zf_pz['ym'];
            }else{
                exit(tz('未配置支付信息'));
            }
        }elseif($cha1['t'] == 2){
            $zffs = 'alipay';
            $cha_zf_pz = $DB->get_row("select * from 95_zf where id='{$chaoji['zfb_pz']}' limit 1");
            if($cha_zf_pz){
                $alipay_config['partner']		= $cha_zf_pz['did'];
                $alipay_config['key']			= $cha_zf_pz['dkey'];
                $alipay_config['sign_type']     = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['transport']     = $http;
                $alipay_config['apiurl']        = $cha_zf_pz['ym'];
            }else{
                exit(tz('未配置支付信息'));
            }
        }elseif($cha1['t'] == 3){
            $zffs = 'qqpay';
            $cha_zf_pz = $DB->get_row("select * from 95_zf where id='{$chaoji['qq_pz']}' limit 1");
            if($cha_zf_pz){
                $alipay_config['partner']		= $cha_zf_pz['did'];
                $alipay_config['key']			= $cha_zf_pz['dkey'];
                $alipay_config['sign_type']     = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['transport']     = $http;
                $alipay_config['apiurl']        = $cha_zf_pz['ym'];
            }else{
                exit(tz('未配置支付信息'));
            }
        }else{
            exit(tz('非法操作'));
        }
        $parameter = array(
            "pid" => trim($alipay_config['partner']),
            "type" => $zffs,
            "notify_url"	=> $notify_url,
            "return_url"	=> $return_url,
            "out_trade_no"	=> $cha1['ddh'],
            "name"	=> $name,
            "money"	=> $cha1['price'],
            "sitename"	=> $dg['name']
        );
        $alipaySubmit = new AlipaySubmit($alipay_config);
        $html_text = $alipaySubmit->buildRequestForm($parameter);
        echo $html_text;
    }//后台充值发起支付请求
    elseif($mod == "admin_htyetx"){
        $tx_je = daddslashes($_REQUEST['tx_je']);
        $tx_zh = daddslashes($_REQUEST['tx_zh']);
        $tx_sm = daddslashes($_REQUEST['tx_sm']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($tx_je == "" || $tx_zh == "" || $tx_sm == "") {
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($tx_je < $chaoji['tx_zd']){
            $result = array("code" => -1, "msg" => "最低需要提现{$chaoji['tx_zd']}元");
        }elseif($dg['price'] < $tx_je){
            $result = array("code" => -2, "msg" => "余额不足");
        }elseif($tx_je > $dg['price']){
            $result = array("code" => -2, "msg" => "余额不足");
        }else{
            $js1 = bcdiv($chaoji['tx_sxf'],100,2);
            $js2 = bcmul($js1,$tx_je,2);//手续费
            $js3 = bcsub($tx_je,$js2,2);//提现到账
            $js4 = bcsub($dg['price'],$tx_je,2);

            $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','{$dg['price']}','{$js4}','{$tx_je}','后台余额提现','{$time}','{$times}')");
            $DB->query("update 95_data set price='{$js4}' where id='{$dg['id']}'");//后台扣费
            $DB->query("insert into `95_tx` (`uid`,`tx_je`,`tx_bl`,`tx_sxf`,`tx_dz`,`tx_zh`,`tx_sm`,`t1`,`t2`) values ('{$dg['id']}','{$tx_je}','{$chaoji['tx_sxf']}','{$js2}','{$js3}','{$tx_zh}','{$tx_sm}','{$time}','{$times}')");
            $result = array("code" => 0, "msg" => "申请成功");
        }
        exit(json_encode($result));
    }//后台余额提现
    elseif($mod == "admin_list_txjl"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_tx WHERE uid='{$dg['id']}'");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_tx WHERE uid='{$dg['id']}' order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        'tx_je'=>$res['tx_je'],
                        'tx_bl'=>$res['tx_bl'],
                        'tx_sxf'=>$res['tx_sxf'],
                        'tx_dz'=>$res['tx_dz'],
                        'tx_zh'=>$res['tx_zh'],
                        'tx_sm'=>$res['tx_sm'],
                        't2'=>$res['t2'],
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//后台余额提现记录
    elseif($mod == "admin_list_fz"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "ktsj_id='{$dg['id']}' and type!='1'";
            }else{
                $sql = "(ktsj_id='{$dg['id']}' && type!='1') and id='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_data WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_data WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $rs2 = $DB->query("SELECT * FROM 95_htyejl where uid='{$res['id']}' and t='2'");
                    $price3=0;
                    while($res2 = $DB->fetch($rs2)){
                        $price3+=$res2['c3'];
                    }

                    $dgsl = $DB->count("SELECT count(*) from 95_qq WHERE uid='{$res['id']}'");
                    $yhsl = $DB->count("SELECT count(*) from 95_user WHERE uid='{$res['id']}'");
                    $dlsl = $DB->count("SELECT count(*) from 95_user WHERE uid='{$res['id']}' and daili!='1'");
                    $kmsl = $DB->count("SELECT count(*) from 95_km WHERE uid='{$res['id']}'");

                    $data[]=array(
                        'id'=>$res['id'],
                        'qq'=>$res['qq'],
                        'name'=>$res['name'],
                        'u1'=>$res['u1'],
                        'type'=>$res['type'],
                        'price'=>$res['price'],
                        'leiji'=>number_format($price3,2,".",""),
                        'time'=>$res['t2'],
                        'dg'=>$dgsl,
                        'yh'=>$yhsl,
                        'dl'=>$dlsl,
                        'km'=>$kmsl,
                        'zt'=>$res['fj']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//分站列表
    elseif($mod == "admin_set_fz"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $page = daddslashes($_REQUEST['page']);
        $cha1 = $DB->get_row("select * from 95_data where id='{$id}' and ktsj_id='{$dg['id']}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $t == "" || $page == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作");
        }elseif(!$cha1){
            $result = array("code" => -2, "msg" => "站点不存在");
        }else{
            $DB->query("update 95_data set fj='{$t}' where id='{$cha1['id']}'");
            if($t == 1){
                $result = array("code" => 0, "id" => $cha1['id'], "msg" => "修改成功", "html" => '<label class="custom-toggle"><input type="checkbox"><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'2\',\''.$cha1['id'].'\',\''.$page.'\')"></span></label>');
            }
            elseif($t ==2){
                $result = array("code" => 0, "id" => $cha1['id'], "msg" => "修改成功", "html" => '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="newsetxs(\'1\',\''.$cha1['id'].'\',\''.$page.'\')"></span></label>');
            }
        }
        exit(json_encode($result));
    }
    elseif($mod == "admin_set_apikey"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id']){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($dg['api_qx'] == 0){
            $result = array("code" => -1, "msg" => "当前站点还未开启对接权限");
        }else{
            $apikey = getkm(32);
            $DB->query("update 95_data set api_key='{$apikey}' where id='{$dg['id']}'");
            $result = array("code" => 0, "msg" => "重置成功", "key" => $apikey);
        }
        exit(json_encode($result));
    }//生成新的对接密钥


    elseif($mod == "chaoji_set_zf"){
        $wx_pz = daddslashes($_REQUEST['wx_pz']);
        $qq_pz = daddslashes($_REQUEST['qq_pz']);
        $zfb_pz = daddslashes($_REQUEST['zfb_pz']);
        $wx_zf = daddslashes($_REQUEST['wx_zf']);
        $qq_zf = daddslashes($_REQUEST['qq_zf']);
        $zfb_zf = daddslashes($_REQUEST['zfb_zf']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($wx_pz == "" || $qq_pz == "" || $zfb_pz == "" || $wx_zf == "" || $qq_zf == "" || $zfb_zf == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($wx_zf < 1 || $wx_zf > 2 || $qq_zf < 1 || $qq_zf > 2 || $zfb_zf < 1 || $zfb_zf > 2){
            $result = array("code" => -1, "msg" => "请正确设置支付功能开关");
        }else{
            $DB->query("update 95_chaoji set wx_pz='{$wx_pz}',qq_pz='{$qq_pz}',zfb_pz='{$zfb_pz}',wx_zf='{$wx_zf}',qq_zf='{$qq_zf}',zfb_zf='{$zfb_zf}' where id='1'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }//超级-支付配置
    elseif($mod == "chaoji_set_jsy"){
        $jsy_api = daddslashes($_REQUEST['jsy_api']);
        $jsy_pid = daddslashes($_REQUEST['jsy_pid']);
        $jsy_key = daddslashes($_REQUEST['jsy_key']);
        $sm_api = daddslashes($_REQUEST['sm_api']);
        $sm_id = daddslashes($_REQUEST['sm_id']);
        $sm_key = daddslashes($_REQUEST['sm_key']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($jsy_api == "" || $jsy_pid == "" || $jsy_key == "" || $sm_api == "" || $sm_id == "" || $sm_key == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $DB->query("update 95_chaoji set jsy_api='{$jsy_api}',jsy_pid='{$jsy_pid}',jsy_key='{$jsy_key}',sm_api='{$sm_api}',sm_id='{$sm_id}',sm_key='{$sm_key}' where id='1'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }//超级-极速云配置
    elseif($mod == "chaoji_set_dlzdcb"){
        $qt_dl_jg = daddslashes($_REQUEST['qt_dl_jg']);
        $by_dl_jg = daddslashes($_REQUEST['by_dl_jg']);
        $qt_dl_jg = 12345;
        $by_dl_jg = 12345;

        $zs_dl_jg = daddslashes($_REQUEST['zs_dl_jg']);
        $zz_cb = daddslashes($_REQUEST['zz_cb']);
//        $pj_cb = daddslashes($_REQUEST['pj_cb']);
//        $zy_cb = daddslashes($_REQUEST['zy_cb']);
        $pj_cb = 12345;
        $zy_cb = 12345;
        $zx_cb = 12345;
//        $zx_cb = daddslashes($_REQUEST['zx_cb']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($qt_dl_jg == "" || $by_dl_jg == "" || $zs_dl_jg == "" || $zz_cb == "" || $pj_cb == "" || $zy_cb == "" || $zx_cb == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($qt_dl_jg < 0 || $by_dl_jg < 0 || $zs_dl_jg < 0 || $zz_cb < 0 || $pj_cb < 0 || $zy_cb < 0 || $zx_cb < 0){
            $result = array("code" => -1, "msg" => "价格不能低于0元");
        }else{
            $DB->query("update 95_chaoji set qt_dl_jg='{$qt_dl_jg}',by_dl_jg='{$by_dl_jg}',zs_dl_jg='{$zs_dl_jg}',zz_cb='{$zz_cb}',pj_cb='{$pj_cb}',zy_cb='{$zy_cb}',zx_cb='{$zx_cb}' where id='1'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }//超级-代理/站点成本配置
    elseif($mod == "chaoji_set_dgcb"){
        $ut_cb_y = daddslashes($_REQUEST['ut_cb_y']);
        $ut_cb_n = daddslashes($_REQUEST['ut_cb_n']);
        $ut_cb_yj = daddslashes($_REQUEST['ut_cb_yj']);
        $dt_cb_y = daddslashes($_REQUEST['dt_cb_y']);
        $dt_cb_n = daddslashes($_REQUEST['dt_cb_n']);
        $dt_cb_yj = daddslashes($_REQUEST['dt_cb_yj']);
        $kz_cb_y = daddslashes($_REQUEST['kz_cb_y']);
        $kz_cb_n = daddslashes($_REQUEST['kz_cb_n']);
        $kz_cb_yj = daddslashes($_REQUEST['kz_cb_yj']);
		$tz_cb_y = daddslashes($_REQUEST['tz_cb_y']);
        $tz_cb_n = daddslashes($_REQUEST['tz_cb_n']);
        $tz_cb_yj = daddslashes($_REQUEST['tz_cb_yj']);
        $zl_cb_y = daddslashes($_REQUEST['zl_cb_y']);
        $zl_cb_n = daddslashes($_REQUEST['zl_cb_n']);
        $zl_cb_yj = daddslashes($_REQUEST['zl_cb_yj']);
        $dx_cb_y = daddslashes($_REQUEST['dx_cb_y']);
        $dx_cb_n = daddslashes($_REQUEST['dx_cb_n']);
        $dx_cb_yj = daddslashes($_REQUEST['dx_cb_yj']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($ut_cb_y == "" || $ut_cb_n == "" || $ut_cb_yj == "" || $dt_cb_y == "" || $dt_cb_n == "" || $dt_cb_yj == "" || $tz_cb_y == "" || $tz_cb_n == "" || $tz_cb_yj == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($kz_cb_y == "" || $kz_cb_n == "" || $kz_cb_yj == "" || $zl_cb_y == "" || $zl_cb_n == "" || $zl_cb_yj == "" || $dx_cb_y == "" || $dx_cb_n == "" || $dx_cb_yj == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($ut_cb_y < 0 || $ut_cb_n < 0 || $ut_cb_yj < 0 || $dt_cb_y < 0 || $dt_cb_n < 0 || $dt_cb_yj < 0 || $kz_cb_y < 0 || $kz_cb_n < 0 || $kz_cb_yj < 0 || $zl_cb_y < 0 || $zl_cb_n < 0 || $zl_cb_yj < 0 || $dx_cb_y < 0 || $dx_cb_n < 0 || $dx_cb_yj < 0 || $tz_cb_y < 0 || $tz_cb_n < 0 || $tz_cb_yj < 0){
            $result = array("code" => -1, "msg" => "价格不能低于0元");
        }else{
            $DB->query("update 95_chaoji set ut_cb_y='{$ut_cb_y}',ut_cb_n='{$ut_cb_n}',ut_cb_yj='{$ut_cb_yj}',dt_cb_y='{$dt_cb_y}',dt_cb_n='{$dt_cb_n}',dt_cb_yj='{$dt_cb_yj}' where id='1'");
            $DB->query("update 95_chaoji set kz_cb_y='{$kz_cb_y}',kz_cb_n='{$kz_cb_n}',kz_cb_yj='{$kz_cb_yj}',zl_cb_y='{$zl_cb_y}',zl_cb_n='{$zl_cb_n}',zl_cb_yj='{$zl_cb_yj}' where id='1'");
            $DB->query("update 95_chaoji set dx_cb_y='{$dx_cb_y}',dx_cb_n='{$dx_cb_n}',dx_cb_yj='{$dx_cb_yj}',tz_cb_y='{$tz_cb_y}',tz_cb_n='{$tz_cb_n}',tz_cb_yj='{$tz_cb_yj}' where id='1'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }//超级-代挂成本配置
    elseif($mod == "chaoji_set_fuchi"){
        $fc_sm = daddslashes($_REQUEST['fc_sm']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($fc_sm == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $DB->query("update 95_chaoji set fc_sm='{$fc_sm}' where id='1'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }//超级-扶持计划配置
    elseif($mod == "chaoji_list_fzhz"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_hz WHERE 1");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_hz WHERE 1 order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $data[]=array(
                        'id'=>$res['id'],
                        'hz'=>$res['hz']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//超级-分站后缀管理
    elseif($mod == "chaoji_set_fzhz"){
        $t = daddslashes($_REQUEST['t']);
        $id = daddslashes($_REQUEST['id']);
        $hz = daddslashes($_REQUEST['hz']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($t == "" || $t < 1 || $t > 2){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            if($t == 1){
                $cha1 = $DB->get_row("select * from 95_hz where hz='{$hz}' limit 1");
                if($hz == ""){
                    $result = array("code" => -2000, "msg" => "参数不完整");
                }elseif($cha1) {
                    $result = array("code" => -1, "msg" => "该后缀已存在");
                }else{
                    $DB->query("insert into `95_hz` (`hz`) values ('{$hz}')");
                    $result = array("code" => 0, "msg" => "添加成功");
                }
            }//添加后缀
            elseif($t == 2){
                $cha1 = $DB->get_row("select * from 95_hz where id='{$id}' limit 1");
                if($id == "" || !$cha1){
                    $result = array("code" => -1, "msg" => "后缀不存在");
                }else{
                    $DB->query("DELETE FROM 95_hz WHERE id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "删除成功");
                }
            }
        }
        exit(json_encode($result));
    }//超级-分站后缀操作
    elseif($mod == "chaoji_set_fztx"){
        $tx_zd = daddslashes($_REQUEST['tx_zd']);
        $tx_sxf = daddslashes($_REQUEST['tx_sxf']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($tx_zd == "" || $tx_sxf == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($tx_zd < 0.01){
            $result = array("code" => -1, "msg" => "不能低于0.01");
        }else{
            $DB->query("update 95_chaoji set tx_zd='{$tx_zd}',tx_sxf='{$tx_sxf}' where id='1'");
            $result = array("code" => 0, "msg" => "保存成功");
        }
        exit(json_encode($result));
    }//超级-站点提现配置
    elseif($mod == "chaoji_list_txjl"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "1";
            }else{
                $sql = "uid='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_tx WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_tx WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $cha1 = $DB->get_row("select * from 95_data where id='{$res['uid']}' limit 1");
                    $data[]=array(
                        'id'=>$res['id'],
                        'uid'=>$res['uid'],
                        'name'=>$cha1['name'],
                        'tx_je'=>$res['tx_je'],
                        'tx_bl'=>$res['tx_bl'],
                        'tx_sxf'=>$res['tx_sxf'],
                        'tx_dz'=>$res['tx_dz'],
                        'tx_zh'=>$res['tx_zh'],
                        'tx_sm'=>$res['tx_sm'],
                        't2'=>$res['t2'],
                        'zt'=>$res['zt']
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//超级-后台余额提现记录
    elseif($mod == "chaoji_set_tx"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $cha1 = $DB->get_row("select * from 95_tx where id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $t ==""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 2 || $t > 3){
            $result = array("code" => -1, "msg" => "错误的操作类型");
        }elseif(!$cha1){
            $result = array("code" => -2, "msg" => "记录不存在");
        }elseif($cha1['zt'] == 2 || $cha1['zt'] == 3){
            $result = array("code" => -3, "msg" => "该记录已禁止操作");
        }else{
            if($t == 2) {
                $DB->query("update 95_tx set zt='2' where id='{$cha1['id']}'");
                $result = array("code" => 0, "msg" => "操作完成");
            }
            elseif($t == 3){
                $cha2 = $DB->get_row("select * from 95_data where id='{$cha1['uid']}' limit 1");
                $js1 = bcadd($cha2['price'],$cha1['tx_je'],2);
                $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$cha2['id']}','1','{$cha2['price']}','{$js1}','{$cha1['tx_je']}','提现申请被驳回','{$time}','{$times}')");
                $DB->query("update 95_data set price='{$js1}' where id='{$cha2['id']}'");
                $DB->query("update 95_tx set zt='3' where id='{$cha1['id']}'");
                $result = array("code" => 0, "msg" => "操作完成,并已退款到站点后台");
            }
        }
        exit(json_encode($result));
    }//超级-提现操作
    elseif($mod == "chaoji_money"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=money");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                $result = array("code"=>0,"msg"=>"获取成功","money"=>$arr['money']);
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//超级-获取极速云开发者余额
    elseif($mod == "chaoji_list_fz"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $s = daddslashes($_REQUEST['s']);
            if($s == "" || $s == null){
                $sql = "1";
            }else{
                $sql = "id='{$s}'";
            }

            $numrows = $DB->count("SELECT count(*) from 95_data WHERE {$sql}");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_data WHERE {$sql} order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    $rs2 = $DB->query("SELECT * FROM 95_htyejl where uid='{$res['id']}' and t='2'");
                    $price3=0;
                    while($res2 = $DB->fetch($rs2)){
                        $price3+=$res2['c3'];
                    }

                    $dgsl = $DB->count("SELECT count(*) from 95_qq WHERE uid='{$res['id']}'");
                    $yhsl = $DB->count("SELECT count(*) from 95_user WHERE uid='{$res['id']}'");
                    $dlsl = $DB->count("SELECT count(*) from 95_user WHERE uid='{$res['id']}' and daili!='1'");
                    $kmsl = $DB->count("SELECT count(*) from 95_km WHERE uid='{$res['id']}'");

                    if($res['type'] == 1){
                        $fc = '<span class="text-danger">'.$res['fuchi_bl'].' %</span> <a href="javascript:;" onclick="chaoji_set_fzfc_tcc(\''.$res['fuchi_bl'].'\',\''.$res['id'].'\',\''.$page.'\')" class="text-info" style="font-size: .1rem !important;">修改</a>';
                    }else{
                        $fc = '<span class="text-hui">无</span>';
                    }

                    $data[]=array(
                        'id'=>$res['id'],
                        'qq'=>$res['qq'],
                        'name'=>$res['name'],
                        'u1'=>$res['u1'],
                        'type'=>$res['type'],
                        'price'=>$res['price'],
                        'leiji'=>number_format($price3,2,".",""),
                        'time'=>$res['t2'],
                        'fuchi_bl'=>$fc,
                        'dg'=>$dgsl,
                        'yh'=>$yhsl,
                        'dl'=>$dlsl,
                        'km'=>$kmsl,
                        'zt'=>$res['fj'],
                        'apiqx'=>$res['api_qx'],
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//站点列表
    elseif($mod == "chaoji_set_fz"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $page = daddslashes($_REQUEST['page']);
        $cha1 = $DB->get_row("select * from 95_data where id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $t == "" || $page == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 1 || $t > 2){
            $result = array("code" => -1, "msg" => "非法操作");
        }elseif(!$cha1){
            $result = array("code" => -2, "msg" => "站点不存在");
        }elseif($cha1['id'] == $dg['id']){
            $result = array("code" => -3, "msg" => "你封你自己?");
        }else{
            $DB->query("update 95_data set fj='{$t}' where id='{$cha1['id']}'");
            if($t == 1){
                $result = array("code" => 0, "id" => $cha1['id'], "msg" => "修改成功", "html" => '<label class="custom-toggle"><input type="checkbox"><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz(\'2\',\''.$cha1['id'].'\',\''.$page.'\')"></span></label>');
            }
            elseif($t ==2){
                $result = array("code" => 0, "id" => $cha1['id'], "msg" => "修改成功", "html" => '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz(\'1\',\''.$cha1['id'].'\',\''.$page.'\')"></span></label>');
            }
        }
        exit(json_encode($result));
    }
    elseif($mod == "chaoji_set_fz_api_qx"){
        $id = daddslashes($_REQUEST['id']);
        $t = daddslashes($_REQUEST['t']);
        $page = daddslashes($_REQUEST['page']);
        $cha1 = $DB->get_row("select * from 95_data where id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $t == "" || $page == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif($t < 0 || $t > 1){
            $result = array("code" => -1, "msg" => "非法操作");
        }elseif(!$cha1){
            $result = array("code" => -2, "msg" => "站点不存在");
        }else{
            if($t == 0){
                $DB->query("update 95_data set api_qx='0' where id='{$cha1['id']}'");
                $result = array("code" => 0, "id" => $cha1['id'], "msg" => "修改成功", "html" => '<label class="custom-toggle"><input type="checkbox"><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz_api(\'1\',\''.$cha1['id'].'\',\''.$page.'\')"></span></label>');
            }//关闭
            elseif($t == 1){
                if($cha1['api_key'] == "" || $cha1['api_key'] == null){
                    $apikey = getkm(32);
                    $DB->query("update 95_data set api_key='{$apikey}' where id='{$cha1['id']}'");
                }
                $DB->query("update 95_data set api_qx='1' where id='{$cha1['id']}'");
                $result = array("code" => 0, "id" => $cha1['id'], "msg" => "修改成功", "html" => '<label class="custom-toggle"><input type="checkbox" checked><span class="custom-toggle-slider rounded-circle" onclick="chaoji_set_fz_api(\'0\',\''.$cha1['id'].'\',\''.$page.'\')"></span></label>');
            }//开启
            else{
                $result=array("code"=>-1000,"msg"=>"非法请求");
            }
        }
        exit(json_encode($result));
    }//超级-开启或关闭站点API权限
    elseif($mod == "chaoji_set_fc"){
        $id = daddslashes($_REQUEST['id']);
        $fc = daddslashes($_REQUEST['fc']);
        $cha1 = $DB->get_row("select * from 95_data where id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $fc == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(preg_match("/[\x7f-\xff]/", $fc)){
            $result = array("code" => -1, "msg" => "扶持倍率不能是中文");
        }elseif(!$cha1){
            $result = array("code" => -2, "msg" => "站点不存在");
        }elseif($cha1['type'] != 1){
            $result = array("code" => -3, "msg" => "分站不能参加此活动");
        }else{
            $DB->query("update 95_data set fuchi_bl='{$fc}' where id='{$cha1['id']}'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }
    elseif($mod == "chaoji_set_mail"){
        $mail_zh = daddslashes($_REQUEST['mail_zh']);
        $mail_pass = daddslashes($_REQUEST['mail_pass']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($mail_zh == "" || $mail_pass == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $DB->query("update 95_chaoji set mail_zh='{$mail_zh}',mail_pass='{$mail_pass}' where id='1'");
            $result = array("code" => 0, "msg" => "修改成功");
        }
        exit(json_encode($result));
    }
    elseif($mod == "chaoji_jsyzh"){
        $uid = daddslashes($_REQUEST['uid']);
        $qq = daddslashes($_REQUEST['qq']);
        $xid = daddslashes($_REQUEST['xid']);
        $cha1 = $DB->get_row("select * from 95_user where id='{$uid}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($uid == "" || $qq == "" || $xid == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "用户不存在");
        }else{
            $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qq={$qq}&xid=1376");
            $arr = json_decode($dgapi,true);
            if($arr['ret'] == 0){
                if($arr['status'] == 0){
                    $result = array("code" => -5, "msg" => "此账号在旧版本系统中已到期不支持找回,请通过本站直接下单代挂");
                }elseif($arr['status'] == 1 || $arr['status'] == 2  || $arr['status'] == 10  || $arr['status'] == 11  || $arr['status'] == 12  || $arr['status'] == 13  || $arr['status'] == 14  || $arr['status'] == 20){
                    $cahqq = $DB->get_row("select * from 95_qq where qq='{$qq}' limit 1");
                    if($cahqq){
                        if($cahqq['user'] == $uid){
                            $result = array("code" => -3, "msg" => "该QQ账号已在当前用户旗下");
                        }else{
                            if($cahqq['uid'] == $cha1['uid']){//本站
                                $DB->query("update 95_qq set user='{$uid}' where id='{$cahqq['id']}'");
                                $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到此用户");
                            }else{
                                $DB->query("update 95_qq set uid='{$cha1['uid']}',user='{$uid}' where id='{$cahqq['id']}'");
                                $result = array("code" => 0, "msg" => "QQ：{$cahqq['qq']}已找回到此用户");
                            }
                        }
                    }else{
                        $DB->query("insert into `95_qq` (`uid`,`user`,`qid`,`nick`,`qq`,`pass`,`area`,`exetm`,`t1`,`t2`,`zt`) values ('{$cha1['uid']}','{$uid}','{$arr['qid']}','{$arr['conf']['nick']}','{$arr['qq']}','111111','{$arr['conf']['area']}','{$arr['conf']['exetm']}','{$time}','{$times}','{$arr['status']}')");
                        $result = array("code" => 0, "msg" => "QQ：{$arr['qq']}已找回到此用户");
                    }
                }else{
                    $result = array("code" => -6, "msg" => "该账号状态异常无法找回");
                }
            }elseif($arr['ret'] == -2003){
                $result = array("code" => -7, "msg" => "数据不存在");
            }else{
                $result = array("code"=>-4000,"msg"=>"请求失败，原因：{$arr['message']}");
            }
        }
        exit(json_encode($result));
    }//超级-后台同步找回
    elseif($mod == "chaoji_setzdye"){
        $id = daddslashes($_REQUEST['id']);
        $type = daddslashes($_REQUEST['t']);
        $je = daddslashes($_REQUEST['je']);
        $ms = daddslashes($_REQUEST['ms']);
        $cha1 = $DB->get_row("select * from 95_data where id='{$id}' limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == "" || $type == "" || $je == "" || $ms == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }elseif(!$cha1){
            $result = array("code" => -1, "msg" => "站点不存在");
        }elseif($je < 0.01){
            $result = array("code" => -2, "msg" => "操作金额不能低于0.01");
        }else{
            if($type == 1){
                if($je > 3000){
                    $result = array("code" => -3, "msg" => "单次充值不能超过3000元");
                }else{
                    $js1 = bcadd($cha1['price'],$je,2);
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','1','1','{$cha1['price']}','{$js1}','{$je}','{$ms}','{$time}','{$times}')");
                    $DB->query("update 95_data set price='{$js1}' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "操作成功");
                }
            }
            elseif($type == 2){
                if($cha1['price'] < $je){
                    $result = array("code" => -4, "msg" => "该站点后台余额已不足[{$je}]元,无法扣费");
                }else{
                    $js1 = bcsub($cha1['price'],$je,2);
                    $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','2','1','{$cha1['price']}','{$js1}','{$je}','{$ms}','{$time}','{$times}')");
                    $DB->query("update 95_data set price='{$js1}' where id='{$cha1['id']}'");
                    $result = array("code" => 0, "msg" => "操作成功");
                }
            }
            else{
                $result=array("code"=>-1000,"msg"=>"非法请求");
                exit(json_encode($result));
            }
        }
        exit(json_encode($result));
    }//超级-操作站点余额

    elseif($mod == "chaoji_addzf"){
        $djym = daddslashes($_REQUEST['djym']);
        $shid = daddslashes($_REQUEST['shid']);
        $shkey = daddslashes($_REQUEST['shkey']);
        $bz = daddslashes($_REQUEST['bz']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($djym == "" || $shid == "" || $shkey == "" || $bz == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_zf where ym='{$djym}' and did='{$shid}' limit 1");
            if(!$cha1){
                $DB->query("insert into `95_zf` (`ym`,`did`,`dkey`,`bz`) values ('{$djym}','{$shid}','{$shkey}','{$bz}')");
                $result = array("code" => 0, "msg" => "添加成功");
            }else{
                $result = array("code" => -1, "msg" => "该对接已存在");
            }
        }
        exit(json_encode($result));
    }//超级-添加支付对接
    elseif($mod == "chaoji_list_zf"){
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }else{
            $numrows = $DB->count("SELECT count(*) from 95_zf WHERE 1");
            if($numrows <= 0){
                $result = array("code"=>-2,"msg"=>"没有查询到记录");
            }else{
                $pagesize = 8;
                $pages = intval($numrows/$pagesize);
                if($numrows%$pagesize){
                    $pages++;
                }
                if(isset($_REQUEST['page'])){
                    $page = intval($_REQUEST['page']);
                }else{
                    $page = 1;
                }
                $offset = $pagesize*($page - 1);
                $rs = $DB->query("SELECT * FROM 95_zf WHERE 1 order by id desc limit $offset,$pagesize");
                $data = array();
                while($res = $DB->fetch($rs)){
                    if($res['bz'] != "" || $res['bz'] != null){
                        $bz = $res['bz'];
                    }else{
                        $bz = '无';
                    }
                    $data[]=array(
                        'id'=>$res['id'],
                        'ym'=>$res['ym'],
                        'did'=>$res['did'],
                        'dkey'=>$res['dkey'],
                        'bz'=>$bz
                    );
                }
                $first = 1;
                $prev = $page-1;
                $next = $page+1;
                $last = $pages;
                if ($page>1){
                    $code = $prev.$link;
                } else {
                    $code = -1;
                }
                for ($i=1;$i<$page;$i++)
                    $i.$link.$i;
                $page;
                for ($i=$page+1;$i<=$pages;$i++)
                    $i.$link.$i;
                if ($page<$pages){
                    $code_s = $next.$link;
                } else {
                    $code_s = -1;
                }
                $result=array("code"=>0,"sl"=>$numrows,"data"=>$data,"page"=>$page,"s"=>$code,"x"=>$code_s);
            }
        }
        exit(json_encode($result));
    }//超级-支付列表
    elseif($mod == "chaoji_del_zf"){
        $id = daddslashes($_REQUEST['id']);
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
        }elseif($dg['admin_id'] != $cxyh['id'] || $dg['type'] != 1 || $dg['id'] != 1000){
            $result = array("code" => -5000, "msg" => "权限不足");
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_zf where id='{$id}' limit 1");
            if($cha1){
                $DB->query("DELETE FROM 95_zf WHERE id='{$cha1['id']}'");
                $result = array("code" => 0, "msg" => "删除成功");
            }else{
                $result = array("code" => -1, "msg" => "对接信息不存在");
            }
        }
        exit(json_encode($result));
    }//超级-删除支付对接


    elseif($mod == "data"){
        $u = daddslashes($_REQUEST['u']);
        $dg = $DB->get_row("select * from 95_data where (u1='{$u}' or u2='{$u}') limit 1");
        if($u == "" || !$dg){
            $result=array("code"=>-1,"msg"=>"NO");
        }elseif($dg){
            $result=array("code"=>0,"msg"=>"YES");
        }else{
            $result=array("code"=>-2,"msg"=>"NO");
        }
        exit(json_encode($result));
    }
    elseif($mod == "dgrz"){
        $id = daddslashes($_REQUEST['id']);
        $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and (id='{$id}' && user='{$cxyh['id']}') limit 1");
        if($user_login != 1){
            $result = array("code"=>-3000,"msg"=>"未登录");
            exit(json_encode($result));
        }elseif($id == ""){
            $result = array("code" => -2000, "msg" => "参数不完整");
            exit(json_encode($result));
        }elseif(!$cha1){
            $result = array("code"=>-1,"msg"=>"账号不存在");
            exit(json_encode($result));
        }elseif($cha1['zt'] != 1){
            $result = array("code"=>-2,"msg"=>"当前QQ状态异常无法获取生成代挂证书");
            exit(json_encode($result));
        }else{
            $dst_path = './rz/moban/1.png';//证书模板
            $qq = $cha1['qq'];
            $name = $cha1['nick'];
            $addtime  = $cha1['t2'];
            $wzmc = '“'.$dg['name'].'”';
            file_get_contents("{$http}://". $_SERVER['SERVER_NAME']."/rz/qqtx.php?type=1&qq=".$qq);//下载头像

            include './lib/phpqrcode.php';
            $value = ''.$http.'://'.$_SERVER['SERVER_NAME'].'/index.php?uid='.$cxyh['id'];
            $errorCorrectionLevel = 'L';
            $matrixPointSize = 3;

            QRcode::png($value, './rz/ewm/'.$id.'.png', $errorCorrectionLevel, $matrixPointSize, 2);

            $dst = imagecreatefromstring(file_get_contents($dst_path));//读取背景图片数据流
            $im = imagecreatefromstring(file_get_contents("{$http}://". $_SERVER['SERVER_NAME']."/rz/sf.php?type=1&qq=".$qq));//头像
            $erweima = imagecreatefromstring(file_get_contents("{$http}://". $_SERVER['SERVER_NAME']."/rz/sf.php?type=2&qq=".$cha1['id']));
            $w = imagesx($im);
            $h = imagesy($im);
            $c = imagecolorallocate($im, 255, 0, 0);
            imagearc($im, $w/2, $h/2, $w, $h, 0, 360, $c);
            imagefilltoborder($im, 0, 0, $c, $c);
            imagefilltoborder($im, $w, 0, $c, $c);
            imagefilltoborder($im, 0, $h, $c, $c);
            imagefilltoborder($im, $w, $h, $c, $c);
            imagecolortransparent($im, $c);
            imagecopymerge($dst, $im, 390, 630, 0, 0, 300, 300, 100);//头像
            imagecopymerge($dst, $erweima, 400, 1535, 0, 0, 280, 280, 100);
            $bai = imagecolorallocatealpha($dst,255,255,255,0);
            $hei = imagecolorallocatealpha($dst,0,0,0,0);
            $fen = imagecolorallocatealpha($dst,253,73,67,0);

            $fontBox1 = imagettfbbox(40, 0, './rz/zt.ttf', $name);
            imagettftext($dst,40,0,ceil((1725 - $fontBox1[2]) / 2),885,$bai,"./rz/zt.ttf",$name);//昵称

            imagettftext($dst,41,0,170,1020,$hei,"./rz/syht.otf","在 {$addtime} 加入了：");//加入时间

            $fontBox = imagettfbbox(97, 0, './rz/syst.otf', $wzmc);
            imagettftext($dst,103,0,ceil((945 - $fontBox[2]) / 2),1200,$fen,"./rz/syst.otf",$wzmc);//网站名称

            list($dst_w, $dst_h, $dst_type) = getimagesize($dst_path);

            //header('Content-Type: image/png');
            //imagepng($dst);

            imagepng ($dst,"./rz/rz-{$qq}.png");

            imagedestroy($dst);
            imagedestroy($im);
            unlink("./rz/tx/{$qq}.png");
            unlink("./rz/ewm/{$cha1['id']}.png");

            $result=array("code"=>0,"data"=>imgtobase64("{$http}://{$_SERVER['SERVER_NAME']}/rz/rz-{$qq}.png"));

            unlink("./rz/rz-{$qq}.png");
            exit(json_encode($result));
        }
    }


}else{
    $result=array("code"=>-1000,"msg"=>"非法请求");
    exit(json_encode($result));
}
?>