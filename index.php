<?php
/*
// ==============================
// | 使用本代码请保留此头部信息
// +----------------------------+
// | Author: 末影代挂
// +----------------------------+
// | Domain: m.coybr.cn 
// +----------------------------+
// | Contact QQ: 2715662080
// +----------------------------+
// | Date: 2021年09月01日
// +----------------------------+
// | Version: 1.2
// ==============================
*/
DEFINE('IN_PAGE', TRUE);
$mod = isset($_GET['mod'])?$_GET['mod']:'index';
$pjax = isset($_GET['_pjax'])?$_GET['_pjax']:'0';
include("./95dg/95dg.php");
include("./95dg/mod.php");

$smkey = isset($_GET['smkey'])?$_GET['smkey']:'0';
$cert_no = isset($_GET['cert_no'])?$_GET['cert_no']:'0';
if($smkey != 0 && $cert_no != 0){
    $sm_hm = md5($cert_no);
    $cha1 = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and sm_hm='{$sm_hm}' limit 1");
    if($cha1['sm_zt'] == 0){
        $DB->query("update 95_user set sm_key='{$smkey}',sm_zt='1' where id='{$cha1['id']}'");
    }
}
?>