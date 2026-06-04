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

if($mod == "home"){
    $_SESSION['mod1'] = 'admin';
    $_SESSION['mod2'] = 'home';
    include("./template/{$lg}/admin/home.php");
}

elseif($mod == "set_xtsz"){
    $_SESSION['mod1'] = 'xtsz';
    $_SESSION['mod2'] = 'xtsz';
    include("./template/{$lg}/admin/set_xtsz.php");
}//分站拿货
elseif($mod == "set_fznh"){
    $_SESSION['mod1'] = 'zz';
    $_SESSION['mod2'] = 'fznh';
    include("./template/{$lg}/admin/set_fzlh.php");
}//分站拿货
elseif($mod == "set_dljg"){
    $_SESSION['mod1'] = 'jg';
    $_SESSION['mod2'] = 'dljg';
    include("./template/{$lg}/admin/set_dljg.php");
}//代挂售价
elseif($mod == "set_fzjg"){
    $_SESSION['mod1'] = 'jg';
    $_SESSION['mod2'] = 'fzjg';
    include("./template/{$lg}/admin/set_fzjg.php");
}//分站价格
elseif($mod == "set_dltk"){
    $_SESSION['mod1'] = 'jg';
    $_SESSION['mod2'] = 'dltk';
    include("./template/{$lg}/admin/set_dltk.php");
}//代理提卡
elseif($mod == "set_yhdgjg"){
    $_SESSION['mod1'] = 'jg';
    $_SESSION['mod2'] = 'yhdgjg';
    include("./template/{$lg}/admin/set_yhdgjg.php");
}//用户代挂售价



elseif($mod == "list_user"){
    $_SESSION['mod1'] = 'yh';
    $_SESSION['mod2'] = 'user';
    include("./template/{$lg}/admin/list_user.php");
}//用户列表
elseif($mod == "list_qq"){
    $_SESSION['mod1'] = 'qq';
    $_SESSION['mod2'] = 'qq';
    include("./template/{$lg}/admin/list_qq.php");
}//QQ列表
elseif($mod == "list_new"){
    $_SESSION['mod1'] = 'gg';
    $_SESSION['mod2'] = 'new';
    include("./template/{$lg}/admin/list_new.php");
}//公告列表(用户)
elseif($mod == "list_new_a"){
    $_SESSION['mod1'] = 'gg';
    $_SESSION['mod2'] = 'newa';
    include("./template/{$lg}/admin/list_new_a.php");
}//公告列表(后台)
elseif($mod == "add_new"){
    if($m_type == 1){
        $newmod = 'new';
    }elseif($m_type == 2){
        $newmod = 'newa';
    }
    $_SESSION['mod1'] = 'gg';
    $_SESSION['mod2'] = $newmod;
    $_SESSION['t_new'] = $m_type;
    $_SESSION['id_new'] = $m_id;
    include("./template/{$lg}/admin/add_new.php");
}//发布/修改公告

elseif($mod == "list_km"){
    $_SESSION['mod1'] = 'km';
    $_SESSION['mod2'] = 'kmjl';
    include("./template/{$lg}/admin/list_km.php");
}//卡密列表
elseif($mod == "list_fz"){
    $_SESSION['mod1'] = 'fz';
    $_SESSION['mod2'] = 'fzjl';
    include("./template/{$lg}/admin/list_fz.php");
}//卡密列表
elseif($mod == "list_dd"){
    $_SESSION['mod1'] = 'sj';
    $_SESSION['mod2'] = 'ddjl';
    include("./template/{$lg}/admin/list_ddjl.php");
}//订单列表
elseif($mod == "list_qqczjl"){
    $_SESSION['mod1'] = 'sj';
    $_SESSION['mod2'] = 'qqczjl';
    include("./template/{$lg}/admin/list_qqczjl.php");
}//代挂操作记录
elseif($mod == "list_htye"){
    $_SESSION['mod1'] = 'sj';
    $_SESSION['mod2'] = 'htyejl';
    include("./template/{$lg}/admin/list_htye.php");
}//后台余额记录
elseif($mod == "list_yhye"){
    $_SESSION['mod1'] = 'sj';
    $_SESSION['mod2'] = 'yhyejl';
    include("./template/{$lg}/admin/list_yhye.php");
}//用户余额记录
elseif($mod == "list_txjl"){
    $_SESSION['mod1'] = 'sj';
    $_SESSION['mod2'] = 'txjl';
    include("./template/{$lg}/admin/list_txjl.php");
}//后台提现记录
elseif($mod == "zdfc"){
    $_SESSION['mod1'] = 'zdfc';
    $_SESSION['mod2'] = 'zdfc';
    include("./template/{$lg}/admin/zdfc.php");
}//后台提现记录
elseif($mod == "help"){
    $_SESSION['mod1'] = 'help';
    $_SESSION['mod2'] = 'help';
    include("./template/{$lg}/admin/help.php");
}//对接文档


elseif($mod == "chaoji_zf"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'zf';
    include("./template/{$lg}/admin/chaoji_set_zf.php");
}//超级-支付配置
elseif($mod == "chaoji_jsy"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'jsy';
    include("./template/{$lg}/admin/chaoji_set_jsy.php");
}//超级-支付配置
elseif($mod == "chaoji_dlcb"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'dlcb';
    include("./template/{$lg}/admin/chaoji_set_dzcb.php");
}//超级-代理开通成本配置
elseif($mod == "chaoji_zdcb"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'zdcb';
    include("./template/{$lg}/admin/chaoji_set_dzcb.php");
}//超级-站点开通成本配置
elseif($mod == "chaoji_dgcb"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'dgcb';
    include("./template/{$lg}/admin/chaoji_set_dgcb.php");
}//超级-代挂成本配置
elseif($mod == "chaoji_zzfc"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'zzfc';
    include("./template/{$lg}/admin/chaoji_set_zzfc.php");
}//超级-主站后台扶持配置
elseif($mod == "chaoji_tx"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'tx';
    include("./template/{$lg}/admin/chaoji_set_tx.php");
}//超级-站点提现管理
elseif($mod == "chaoji_fzhz"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'fzhz';
    include("./template/{$lg}/admin/chaoji_list_fzhz.php");
}//超级-分站后缀管理
elseif($mod == "chaoji_zdtx"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'zdtx';
    include("./template/{$lg}/admin/chaoji_list_zdtx.php");
}//超级-提现管理
elseif($mod == "chaoji_zdgl"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'zdgl';
    include("./template/{$lg}/admin/chaoji_list_zdgl.php");
}//超级-站点管理
elseif($mod == "chaoji_mail"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'mail';
    include("./template/{$lg}/admin/chaoji_set_mail.php");
}//超级-邮箱配置
elseif($mod == "chaoji_zhaohui"){
    $_SESSION['mod1'] = 'cj';
    $_SESSION['mod2'] = 'zhaohui';
    include("./template/{$lg}/admin/chaoji_zhaohui.php");
}//超级-找回
?>