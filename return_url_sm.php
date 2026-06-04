<?php
include("./95dg/95dg.php");
require_once("./lib/epay_notify.class.php");
require_once("./lib/epay_submit.class.php");
$out_trade_no = $_GET['out_trade_no'];
$cha1 = $DB->get_row("SELECT * FROM 95_smdd WHERE uid='{$dg['id']}' and ddh='{$out_trade_no}' limit 1");
if($cha1['t'] == 1){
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
}
elseif($cha1['t'] == 2){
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
}
elseif($cha1['t'] == 3){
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
}
else{
    exit(tz('非法操作'));
}

$alipayNotify = new AlipayNotify($alipay_config);
$verify_result = $alipayNotify->verifyNotify();
if($verify_result) {
    if ($_GET['trade_status'] == 'TRADE_SUCCESS') {
        if(!$cha1){
            if($cha1['lx'] == 1){
                header('Location: /index.php?mod=smrz');
            }else{
                header('Location: /admin.php?mod=home');
            }
            exit(tz('订单号不存在'));
        }elseif($cha1['zt'] == 2){
            if($cha1['lx'] == 1){
                header('Location: /index.php?mod=smrz');
            }else{
                header('Location: /admin.php?mod=home');
            }
            exit(tz('订单已完成'));
        }
        if($cha1['lx'] == 1){
            $cha2 = $DB->get_row("SELECT * FROM 95_user WHERE uid='{$dg['id']}' and id='{$cha1['user']}' limit 1");
            if(!$cha2){
                header('Location: /index.php?mod=home');
                exit(tz('用户不存在'));
            }else{
                $DB->query("update 95_user set sm_zt='1' where id='{$cha2['id']}'");
                $DB->query("update 95_smdd set zt='2' where id='{$cha1['id']}'");
                header('Location: /index.php?mod=smrz');
                exit(tz('支付成功'));
            }
        }//用户实名
        elseif($cha1['lx'] == 2){
            $js1 = bcadd($dg['price'],$cha1['price'],2);
            $DB->query("insert into `95_htyejl` (`uid`,`t`,`lx`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','1','2','{$dg['price']}','{$js1}','{$cha1['price']}','后台余额充值','{$time}','{$times}')");
            $DB->query("update 95_data set price='{$js1}' where id='{$dg['id']}'");
            $DB->query("update 95_smdd set zt='2' where id='{$cha1['id']}'");
            header('Location: /admin.php?mod=home');
            exit(tz('支付成功'));
        }//后台充值
    }else{
        exit(tz('交易失败请联系网站管理员1'));
    }
}else{
    exit(tz('交易失败请联系网站管理员2'));
}
?>