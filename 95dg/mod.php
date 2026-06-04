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
$_SESSION['pjax'] = $pjax;
if($dg['mb'] == 1){
    $lg = 'argon';
}

if($mb['mb'] == 2){
   include("./template/{$lg}/shouye_2.php");
}

if($mod == "login"){
    include("./template/{$lg}/login.php");
}//登录
elseif($mod == "reg"){
    include("./template/{$lg}/reg.php");
}//注册
elseif($mod == "reset"){
    include("./template/{$lg}/reset.php");
}

elseif($mod == "home"){
    $_SESSION['mod1'] = 'home';
    $_SESSION['mod2'] = 'home';
    include("./template/{$lg}/home.php");
}//用户首页
elseif($mod == "smrz"){
    $_SESSION['mod1'] = 'home';
    $_SESSION['mod2'] = 'home';
    include("./template/{$lg}/smrz.php");
}//实名认证
elseif($mod == "cz"){
    $_SESSION['mod1'] = 'cz';
    $_SESSION['mod2'] = 'ye';
    include("./template/{$lg}/cz.php");
}//充值
elseif($mod == "ktdl"){
    $_SESSION['mod1'] = 'cz';
    $_SESSION['mod2'] = 'kt';
    include("./template/{$lg}/kt.php");
}//开通代理
elseif($mod == "ktfz"){
    $_SESSION['mod1'] = 'cz';
    $_SESSION['mod2'] = 'fz';
    include("./template/{$lg}/fz.php");
}//开通分站

elseif($mod == "xd"){
    $_SESSION['mod1'] = 'dg';
    $_SESSION['mod2'] = 'xd';
    include("./template/{$lg}/xd.php");
}//下单
elseif($mod == "hd"){
    $_SESSION['mod1'] = 'dg';
    $_SESSION['mod2'] = 'hd';
    include("./template/{$lg}/hd.php");
}//代挂列表
elseif($mod == "qqlist"){
    $_SESSION['mod1'] = 'dg';
    $_SESSION['mod2'] = 'dg';
    include("./template/{$lg}/qqlist.php");
}//代挂列表
elseif($mod == "set"){
    $_SESSION['mod1'] = 'dg';
    $_SESSION['mod2'] = 'dg';
    include("./template/{$lg}/qqset.php");
}//代挂详情

elseif($mod == "sckm"){
    $_SESSION['mod1'] = 'dl';
    $_SESSION['mod2'] = 'km';
    include("./template/{$lg}/sckm.php");
}//生成卡密
elseif($mod == "kmlb"){
    $_SESSION['mod1'] = 'dl';
    $_SESSION['mod2'] = 'kmlb';
    include("./template/{$lg}/sckm.php");
}//卡密列表

elseif($mod == "yejl"){
    $_SESSION['mod1'] = 'jl';
    $_SESSION['mod2'] = 'yejl';
    include("./template/{$lg}/yejl.php");
}//余额记录

else{
    include("./template/{$lg}/shouye.php");
}
?>