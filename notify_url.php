<?php
include("./95dg/95dg.php");
require_once("./lib/epay_notify.class.php");
require_once("./lib/epay_submit.class.php");
$out_trade_no = $_GET['out_trade_no'];
$cha1 = $DB->get_row("SELECT * FROM 95_dd WHERE uid='{$dg['id']}' and ddh='{$out_trade_no}' limit 1");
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
if ($verify_result) {
    if ($_GET['trade_status'] == 'TRADE_SUCCESS') {

        $cha2 = $DB->get_row("SELECT * FROM 95_user WHERE uid='{$dg['id']}' and id='{$cha1['user']}' limit 1");
        if (!$cha1) {
            exit(tz('订单号不存在'));
        } elseif (!$cha2) {
            exit(tz('用户不存在'));
        } elseif ($cha1['zt'] == 2) {
//            exit(tz('订单已完成'));
            exit('SUCCESS');
        } else {
            $js1 = bcadd($dg['price'], $cha1['price'], 2);//后台
            $js2 = bcadd($cha2['price'], $cha1['price'], 2);//用户
            // file_put_contents('a.log', $js1 . ' ' . $js2 . json_encode($dg) . json_encode($cha1) . json_encode($cha2));
            $DB->query("insert into `95_htyejl` (`uid`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','1','{$dg['price']}','{$js1}','{$cha1['price']}','[{$cha1['ddh']}]，用户：{$cha2['user']}，在线充值','{$time}','{$times}')");
            $DB->query("insert into `95_yhyejl` (`uid`,`user`,`t`,`c1`,`c2`,`c3`,`ms`,`t1`,`t2`) values ('{$dg['id']}','{$cha2['id']}','1','{$cha2['price']}','{$js2}','{$cha1['price']}','[{$cha1['ddh']}]，在线充值','{$time}','{$times}')");
            $DB->query("update 95_data set price='{$js1}' where id='{$dg['id']}'");
            $DB->query("update 95_user set price='{$js2}' where id='{$cha2['id']}'");
            $DB->query("update 95_dd set zt='2' where id='{$cha1['id']}'");
            exit('SUCCESS');
        }
    } else {
        exit(tz('交易失败请联系网站管理员1'));
    }
} else {
    exit(tz('交易失败请联系网站管理员2'));
}

?>