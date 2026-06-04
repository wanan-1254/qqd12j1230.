<?php
header("Content-Type:text/json;charset=utf-8");
$yzmy = '95dg666';
include("../95dg/95dg.php");
$key = daddslashes($_GET['key']);
$type = daddslashes($_GET['type']);
if($key == "" || $type == ""){
    $result=array("code"=>-1,"msg"=>"参数不完整");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}elseif($key != $yzmy){
    $result=array("code"=>-2000,"msg"=>"验证失败");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}else{
    if($type == 1){
        $numrows = $DB->count("SELECT count(*) from 95_dd WHERE zt='1'");
        if($numrows <= 0){
            $result=array("code"=>-3000,"msg"=>"暂无需要操作的订单");
            exit(json_encode($result,JSON_UNESCAPED_UNICODE));
        }else{
            $rs = $DB->query("SELECT * FROM 95_dd WHERE zt='1' order by id asc limit 5");
            while($res = $DB->fetch($rs)){
                $minute = floor((strtotime($times)-strtotime($res["t1"]))%86400/60);
                if($minute > 5){
                    $zt = '超时,已删除此订单';
                    $DB->query("DELETE FROM 95_dd WHERE id='{$res['id']}'");
                }else{
                    $zt = '未超时';
                }
                echo "标识：[{$res['id']}] ---->> 站点：[{$res['uid']}] ---->> 订单号：[{$res['ddh']}] ---->> 状态：[{$zt}]\n";
            }
        }
    }//清理用户充值超时订单
    elseif($type == 2){
        $numrows = $DB->count("SELECT count(*) from 95_smdd WHERE zt='1'");
        if($numrows <= 0){
            $result=array("code"=>-3000,"msg"=>"暂无需要操作的订单");
            exit(json_encode($result,JSON_UNESCAPED_UNICODE));
        }else{
            $rs = $DB->query("SELECT * FROM 95_smdd WHERE zt='1' order by id asc limit 5");
            while($res = $DB->fetch($rs)){
                $minute = floor((strtotime($times)-strtotime($res["t1"]))%86400/60);
                if($minute > 5){
                    $zt = '超时,已删除此订单';
                    $DB->query("DELETE FROM 95_smdd WHERE id='{$res['id']}'");
                }else{
                    $zt = '未超时';
                }
                echo "标识：[{$res['id']}] ---->> 站点：[{$res['uid']}] ---->> 订单号：[{$res['ddh']}] ---->> 状态：[{$zt}]\n";
            }
        }
    }//清理后台充值超时订单
    else{
        $result=array("code"=>-1000,"msg"=>"非法请求");
        exit(json_encode($result,JSON_UNESCAPED_UNICODE));
    }
}
?>