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
$mod = isset($_REQUEST['mod']) ? $_REQUEST['mod'] :0;
$key = daddslashes($_REQUEST['key']);
if($key == "" || $key == null){
    $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}elseif($dg['api_qx'] != 1){
    $result=array("ret"=>-3000,"msg"=>"无权限");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}elseif($dg['api_key'] != $key){
    $result=array("ret"=>-4000,"msg"=>"验证失败");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}
if($mod){
    if($mod == "query"){
        $qq = daddslashes($_REQUEST['qq']);
        if($qq == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=query&qid={$cha1['qid']}");
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $result=array(
                        "ret"=>0,
                        "msg"=>"OK",
                        "qq"=>$cha1['qq'],
                        "qid"=>$cha1['id'],
                        "status"=>$arr['status'],
                        "last"=>$arr['last'],//上次代挂的挂机时间
                        "next"=>$arr['next'],//下次可执行时间
                        "expire"=>$arr['expire'],//剩余天数
                        "conf"=>$arr['conf'],//挂机配置
                        "cache"=>$arr['cache'],//挂机缓存
                        "list"=>$arr['list'],//功能列表
                        "level"=>$arr['level']//QQ等级信息
                    );
                }else{
                    $result=array("ret"=>-6000,"msg"=>$arr['message']);
                }
            }
        }
    }//查询代挂信息
    elseif($mod == "update"){
        $qq = daddslashes($_REQUEST['qq']);
        $pass = daddslashes($_REQUEST['pass']);
        if($qq == "" || $pass == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }elseif(preg_match("/[\x7f-\xff]/", $pass)){
            $result = array("ret"=>-2,"msg"=>"密码不合法");
        }elseif(mb_strlen($pass,'UTF8') < 5 || mb_strlen($pass,'UTF8') > 30){
            $result = array("ret"=>-2,"msg"=>"密码不合法");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=update&qid={$cha1['qid']}&pass=".md5($pass));
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $DB->query("update 95_qq set zt='{$arr['status']}',nick='{$arr['conf']['nick']}',pass='{$pass}' where id='{$cha1['id']}'");
                    $result=array("ret"=>0,"msg"=>"更新成功");
                }else{
                    $result=array("ret"=>-6000,"msg"=>$arr['message']);
                }
            }
        }
    }//更新挂机密码
    elseif($mod == "operate"){
        $qq = daddslashes($_REQUEST['qq']);
        $xm = daddslashes($_REQUEST['xm']);
        $status = daddslashes($_REQUEST['status']);
        if($qq == "" || $xm == "" || $status == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }elseif($status < 0 || $status > 2){
            $result=array("ret"=>-2,"msg"=>"错误的项目状态");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=operate&qid={$cha1['qid']}&xm={$xm}&status=".$status);
                $arr = json_decode($dgapi,true);
                if($arr['ret'] == 0){
                    $result=array("ret"=>0,"msg"=>"操作成功");
                }else{
                    $result=array("ret"=>-6000,"msg"=>$arr['message']);
                }
            }
        }
    }//开关控制
    elseif($mod == "exectask"){
        $qq = daddslashes($_REQUEST['qq']);
        if($qq == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=exectask&qid={$cha1['qid']}&captype=0");
                exit($dgapi);
            }
        }
    }//提交挂机
    elseif($mod == "querystatus"){
        $qq = daddslashes($_REQUEST['qq']);
        if($qq == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=querystatus&qid={$cha1['qid']}");
                exit($dgapi);
            }
        }
    }//查询手动挂机状态
    elseif($mod == "sendsms"){
        $qq = daddslashes($_REQUEST['qq']);
        if($qq == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=sendsms&qid={$cha1['qid']}");
                exit($dgapi);
            }
        }
    }//发送短信验证码接口
    elseif($mod == "smscode"){
        $qq = daddslashes($_REQUEST['qq']);
        $code = daddslashes($_REQUEST['code']);
        if($qq == "" || $code == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=smscode&qid={$cha1['qid']}&code={$code}");
                exit($dgapi);
            }
        }
    }//提交短信验证码
    elseif($mod == "qrcode"){
        $qq = daddslashes($_REQUEST['qq']);
        if($qq == ""){
            $result=array("ret"=>-2000,"msg"=>"提交参数不完整");
        }else{
            $cha1 = $DB->get_row("select * from 95_qq where uid='{$dg['id']}' and qq='{$qq}' limit 1");
            if (!$cha1){
                $result=array("ret"=>-1,"msg"=>"账号不存在");
            }else{
                $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=qrcode&qid={$cha1['qid']}");
                exit($dgapi);
            }
        }
    }//验证二维码扫码状态
    elseif($mod == "item"){
        $dgapi = get_curl($chaoji['jsy_api'],"pid={$chaoji['jsy_pid']}&key={$chaoji['jsy_key']}&mod=item");
        exit($dgapi);
    }//获取挂机项目




    else{
        $result=array("ret"=>-5000,"msg"=>"接口类型不存在");
    }
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}else{
    $result=array("ret"=>-1000,"msg"=>"Mdzz");
    exit(json_encode($result,JSON_UNESCAPED_UNICODE));
}
?>