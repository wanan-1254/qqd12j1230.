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
header("Content-type: text/json; charset=utf-8");
include("../95dg/95dg.php");
$mod = isset($_REQUEST['type']) ? $_REQUEST['type'] :0;
$key = isset($_REQUEST['key']) ? $_REQUEST['key'] :0;
if($key == "" || $key == null){
    $result=array("code"=>-1000,"msg"=>"验证失败");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}

if($mod){
    if($mod == "dg"){
        $data = array();
        $sql = " cron_zt<'{$time}'";
        $numrows = $DB->count("SELECT count(*) from 95_qq WHERE {$sql}");
        if($numrows > 1){
            $rs = $DB->query("SELECT * FROM 95_qq WHERE {$sql} limit 2");
            while($res = $DB->fetch($rs)){
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$res['qid']}");
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $msg = '已更新';
                    $DB->query("update 95_qq set zt='{$arr['status']}',cron_zt='{$time}' where id='{$res['id']}'");
                }elseif($arr['ret'] == -2004){
                    $msg = '已清理';
                    $DB->query("DELETE FROM 95_qq WHERE id='{$res['id']}'");
                }

                $data[] = array(
                    'qq'=>$res['qq'],
                    'msg'=>$msg
                );
            }
            $result=array("code"=>0,"msg"=>"OK","data"=>$data);
        }else{
            $result=array("code"=>-3000,"msg"=>"暂时没有需要执行的账号");
        }
        exit(json_encode($result,JSON_UNESCAPED_UNICODE));
    }//代挂账号监听状态-每个QQ每天跑一次




}else{
    $result=array("code"=>-2000,"msg"=>"非法请求");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}
?>