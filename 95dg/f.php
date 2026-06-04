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
function daddslashes($string, $force = 0, $strip = FALSE) {
    !defined('MAGIC_QUOTES_GPC') && define('MAGIC_QUOTES_GPC', get_magic_quotes_gpc());
    if(!MAGIC_QUOTES_GPC || $force) {
        if(is_array($string)) {
            foreach($string as $key => $val) {
                $string[$key] = daddslashes($val, $force, $strip);
            }
        } else {
            $string = addslashes($strip ? stripslashes($string) : $string);
        }
    }
    return $string;
}
function format_date($time){
    $t=time()-$time;
    $f=array(
        '31536000'=>'年',
        '2592000'=>'个月',
        '604800'=>'星期',
        '86400'=>'天',
        '3600'=>'小时',
        '60'=>'分钟',
        '1'=>'秒'
    );
    foreach ($f as $k=>$v)    {
        if (0 !=$c=floor($t/(int)$k)) {
            return $c.$v.'前';
        }
    }
}
function genRequestSn($unique=0){
    $orderNo = date('YmdHis').substr(microtime(), 2, 5) . mt_rand(10000,99999);
    if(!empty($unique)) $orderNo = $orderNo.$unique;
    return $orderNo;
}
function tz($msg){
    $html = '

    ';
    return $html;
}
function getkm($len = 12){
    $str = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    $strlen = strlen($str);
    $randstr = "";
    for ($i = 0; $i < $len; $i++) {
        $randstr .= $str[mt_rand(0, $strlen - 1)];
    }
    return $randstr;
}
function getcode($len = 12){
    $str = "0123456789";
    $strlen = strlen($str);
    $randstr = "";
    for ($i = 0; $i < $len; $i++) {
        $randstr .= $str[mt_rand(0, $strlen - 1)];
    }
    return $randstr;
}
function dgxm($xm,$t=0){
    if($xm == "ut"){
        $xm = '豪华全套';
    }elseif($xm == "dt"){
        $xm = '等级套装';
    }elseif($xm == "kz"){
        $xm = '签到套装';
    }elseif($xm == "zl"){
        $xm = '扩展套装';
    }elseif($xm == "tz"){
        $xm = '签到扩展';
    }elseif($xm == "pc"){
        if($t == 0){
            $xm = '电脑在线';
        }else{
            $xm = '电脑挂QQ2小时/加速0.5天';
        }
    }elseif($xm == "sq"){
        if($t == 0){
            $xm = '手机在线';
        }else{
            $xm = '手机挂QQ6小时/加速1.0天';
        }
    }elseif($xm == "zb"){
        if($t == 0){
            $xm = '装扮签到';
        }else{
            $xm = '完成个性装扮商城签到 +0.5天';
        }
    }elseif($xm == "gd"){
        if($t == 0){
            $xm = '公益答题';
        }else{
            $xm = '参加Qbox公益答题 +0.5天(限时任务)';
        }
    }elseif($xm == "lw"){
        if($t == 0){
            $xm = 'QBOX礼物<已下架>';
        }else{
            $xm = '完成收10次QBOX礼物 +0.5天';
        }
    }elseif($xm == "qb"){
        if($t == 0){
            $xm = 'QBOX任务';
        }else{
            $xm = '完成QBOX小游戏每日任务领取大量胡萝卜';
        }
    }elseif($xm == "yy"){
        if($t == 0){
            $xm = '音乐加速';
        }else{
            $xm = '在音乐APP听歌30分钟 +0.5天';
        }
        
    }elseif($xm == "yd"){
        if($t == 0){
            $xm = '运动加速';
        }else{
            $xm = '步行满5000步/加速0.2天 (月限8次)';
        }
    }elseif($xm == "kj"){
        if($t == 0){
            $xm = '空间访客';
        }else{
            $xm = '空间刷10个访客/加速0.5天';
        }
    }elseif($xm == "ws"){
        if($t == 0){
            $xm = '微视加速';
        }else{
            $xm = '微视看视频30分钟/加速0.5天';
        }
    }elseif($xm == "cm"){
        if($t == 0){
            $xm = '厘米加速';
        }else{
            $xm = '厘米秀每天70活跃度/加速0.2天';
        }
    }elseif($xm == "hy"){
        if($t == 0){
            $xm = '会员成长';
        }else{
            $xm = 'SVIP6级年费以上用户，每月SVIP成长值840点左右';
        }
    }elseif($xm == "dh"){
        if($t == 0){
            $xm = '大会成长';
        }else{
            $xm = '大会员签到\访客\点赞\师徒\分享，每日25点成长值';
        }
    }elseif($xm == "hz"){
        if($t == 0){
            $xm = '黄钻成长';
        }else{
            $xm = '黄钻每日完成三次打卡任务，每日获得15点成长值';
        }
    }elseif($xm == "lz"){
        if($t == 0){
            $xm = '蓝钻成长';
        }else{
            $xm = '蓝钻每日领取两次成长值4+4，每日共8点成长值';
        }
    }elseif($xm == "lv"){
		if($t == 0){
            $xm = '绿钻成长';
        }else{
            $xm = '绿钻每日签到(1-50)绿钻成长值+头像挂件+主题装扮';
        }
	}elseif($xm == "ht"){
        if($t == 0){
            $xm = '空间花藤';
        }else{
            $xm = '空间花藤4项代养、摘果、吃肥、领取登录礼包等';
        }
    }elseif($xm == "mc"){
        if($t == 0){
            $xm = '超级萌宠';
        }else{
            $xm = '超级萌宠全自动代养，领取SVIP及SVIP成长值等';
        }
    }elseif($xm == "sp"){
        if($t == 0){
            $xm = '视频签到';
        }else{
            $xm = '腾讯视频VIP会员每日一次随机签到（1~99）V力值';
        }
    }elseif($xm == "sw"){
        if($t == 0){
            $xm = '视频任务';
        }else{
            $xm = '签到/观看/下载/赠片/弹幕/购买小说，每日50V力值';
        }
    }elseif($xm == "dr"){
        if($t == 0){
            $xm = '达人补登';
        }else{
            $xm = '每日自动帮你领取1张QQ达人补登卡（需自行使用）';
        }
    }elseif($xm == "ql"){
        if($t == 0){
            $xm = '情侣空间';
        }else{
            $xm = '情侣空间恩爱值代领任务，每月1500以上恩爱值';
        }
    }elseif($xm == "cd"){
        if($t == 0){
            $xm = '厘米签到';
        }else{
            $xm = '厘米世界每日超级签到，每月SVIP成长值150点';
        }
    }elseif($xm == "cc"){
        if($t == 0){
            $xm = '厘米萌宠';
        }else{
            $xm = '厘米萌宠全自动代养，领取黄钻及黄钻成长值等奖励';
        }
    }elseif($xm == "re"){
        if($t == 0){
            $xm = '燃鹅代玩';
        }else{
            $xm = '燃鹅向前冲游戏代玩，完成每日签到，领取成长值';
        }
    }elseif($xm == "xy"){
        if($t == 0){
            $xm = '心悦礼包';
        }else{
            $xm = '自动领取心悦俱乐部APP热门手游礼包、G分签到等';
        }
    }elseif($xm == "yc"){
        if($t == 0){
            $xm = '运动成长';
        }else{
            $xm = '运动早起走运打卡抽奖，每月SVIP成长值600点以上';
        }
    }elseif($xm == "sk"){
        if($t == 0){
            $xm = '手Q打卡';
        }else{
            $xm = '手机QQ每日打卡任务/加速0.5天';
        }
    }elseif($xm == "ld"){
        if($t == 0){
            $xm = '乐斗签到';
        }else{
            $xm = '自动完成QQ空间Q宠大乐斗每日签到、领取礼包等';
        }
    }elseif($xm == "yq"){
        if($t == 0){
            $xm = '音乐签到';
        }else{
            $xm = 'QQ音乐APP活动中心签到/打卡/听歌2小时/PC签到等';
        }
    }elseif($xm == "mg"){
        if($t == 0){
            $xm = '游戏中心';
        }else{
            $xm = '每日完成手Q游戏中心日常任务获得游戏币和活跃值';
        }
    }elseif($xm == "kg"){
        if($t == 0){
            $xm = '全民K歌';
        }else{
            $xm = '每日完成全民K歌手Q小程序任务中心签到领取鲜花';
        }
    }elseif($xm == "qz"){
        if($t == 0){
            $xm = '空间说说';
        }else{
            $xm = '完成QQ空间发说说任务/加速0.5天';
        }
    }elseif($xm == "ad"){
        if($t == 0){
            $xm = '添加好友';
        }else{
            $xm = '完成每日添加好友任务/加速0.5天';
        }
    }elseif($xm == "lx"){
        if($t == 0){
            $xm = '连续登录';
        }else{
            $xm = '完成连续登录QQ任务/加速0.5天';
        }
    }elseif($xm == "sj"){
        if($t == 0){
            $xm = '公益小世界';
        }else{
            $xm = '评论并分享1条小世界内容 +0.5天(限时任务)';
        }
    }else{
        $xm = '未知项目';
    }
    return $xm;
}
function get_client_ip(){
    $ip = FALSE;
    //客户端IP 或 NONE
    if(!empty($_SERVER["HTTP_CLIENT_IP"])){
        $ip = $_SERVER["HTTP_CLIENT_IP"];
    }
    //多重代理服务器下的客户端真实IP地址（可能伪造）,如果没有使用代理，此字段为空
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode (", ", $_SERVER['HTTP_X_FORWARDED_FOR']);
        if ($ip) {
            array_unshift($ips, $ip);
            $ip = FALSE;
        }
        for ($i = 0; $i < count($ips); $i++) {
            if (!eregi ("^(10│172.16│192.168).", $ips[$i])) {
                $ip = $ips[$i];
                break;
            }
        }
    }
    //客户端IP 或 (最后一个)代理服务器 IP
    return ($ip ? $ip : $_SERVER['REMOTE_ADDR']);
}
function get_curl($url,$post=0,$referer=1,$cookie=0,$header=0,$ua=0,$nobaody=0){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,$url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $httpheader[] = "Accept:*/*";
    $httpheader[] = "Accept-Encoding:gzip,deflate,sdch";
    $httpheader[] = "Accept-Language:zh-CN,zh;q=0.8";
    $httpheader[] = "Connection:close";
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    if($post){
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    if($header){
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
    }
    if($cookie){
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    if($referer){
        if($referer==1){
            curl_setopt($ch, CURLOPT_REFERER, 'http://m.qzone.com/infocenter?g_f=');
        }else{
            curl_setopt($ch, CURLOPT_REFERER, $referer);
        }
    }
    if($ua){
        curl_setopt($ch, CURLOPT_USERAGENT,$ua);
    }else{
        curl_setopt($ch, CURLOPT_USERAGENT,'Mozilla/5.0 (Linux; Android 4.4.2; NoxW Build/KOT49H) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/30.0.0.0 Mobile Safari/537.36');
    }
    if($nobaody){
        curl_setopt($ch, CURLOPT_NOBODY,1);
    }
    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
    $ret = curl_exec($ch);
    curl_close($ch);
    return $ret;
}
function curl_post_https($url,$data){ // 模拟提交数据函数
    $curl = curl_init(); // 启动一个CURL会话
    curl_setopt($curl, CURLOPT_URL, $url); // 要访问的地址
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); // 使用自动跳转
    curl_setopt($curl, CURLOPT_AUTOREFERER, 1); // 自动设置Referer
    curl_setopt($curl, CURLOPT_POST, 1); // 发送一个常规的Post请求
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data); // Post提交的数据包
    curl_setopt($curl, CURLOPT_TIMEOUT, 30); // 设置超时限制防止死循环
    curl_setopt($curl, CURLOPT_HEADER, 0); // 显示返回的Header区域内容
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1); // 获取的信息以文件流的形式返回
    $tmpInfo = curl_exec($curl); // 执行操作
    curl_close($curl); // 关闭CURL会话
    return $tmpInfo; // 返回数据，json格式
}
function xdsc($t){
    if($t == 1){//1月
        $sc1 = 'y';
    }elseif($t == 2){//3月
        $sc1 = 'y';
    }elseif($t == 3){//1年
        $sc1 = 'n';
    }elseif($t == 4){
        $sc1 = 'yj';
    }else{//违规请求直接跳永久
        $sc1 = 'yj';
    }
    return $sc1;
}
function scdw($t){
    if($t == 1){//1月
        $sc1 = '个月';
    }elseif($t == 2){//3月
        $sc1 = '个月';
    }elseif($t == 3){//
        $sc1 = '个月';
    }elseif($t == 4){
        $sc1 = '永久';
    }else{//违规请求直接跳永久
        $sc1 = '永久';
    }
    return $sc1;
}
function xmms($xm){
    if($xm == "ut"){
        $bs = 'ut';
    }elseif($xm == "dt"){
        $bs = 'dt';
    }elseif($xm == "kz"){
        $bs = 'kz';
    }elseif($xm == "zl"){
        $bs = 'zl';
    }elseif($xm == "tz"){
        $bs = 'tz';
    }else{//单项
        $bs = 'dx';
    }
    return $bs;
}
function xddw($t){
    if($t == 1 ){
        $sc1 = '1个月';
    }elseif($t == 2){
        $sc1 = '3个月';
    }elseif($t == 3){//
        $sc1 = '12个月';
    }elseif($t == 4){
        $sc1 = '永久';
    }else{//违规请求直接跳永久
        $sc1 = '永久';
    }
    return $sc1;
}
function dlcbjg($dl,$xm,$sc,$dw,$fhlx=1){
    //1代理成本  2站点成本
    global $dg;
    global $chaoji;
    global $DB;
    $cbjg = $chaoji[''.$xm.'_cb_'.$dw.''];//系统单价成本

    if($dl == 2){//青铜
        $dlbl = $dg['dl_qt_cb'];//代理倍率
    }elseif($dl == 3){//白银
        $dlbl = $dg['dl_by_cb'];//代理倍率
    }elseif($dl == 4){//钻石
        $dlbl = $dg['dl_zs_cb'];//代理倍率
    }

    if($dg['type'] == 1){//主站
        $js1 = bcmul($cbjg,$sc,2);
        $dljg = bcmul($js1,$dlbl,2);//代理成本
        $zdcb = $js1;//站点成本
    }else{
        $cha1 = $DB->get_row("select * from 95_data where id='{$dg['sjzz_id']}' limit 1");//分站取顶级主站信息
        if($dg['type'] == 2){//普及
            $js1 = bcmul($cbjg,$cha1['fz_pj_cb'],2);//分站单价成本
            $js2 = bcmul($js1,$sc,2);
            $dljg = bcmul($js2,$dlbl,2);//代理成本
            $zdcb = $js2;//站点成本
        }elseif($dg['type'] == 3){//专业
            $js1 = bcmul($cbjg,$cha1['fz_zy_cb'],2);//分站单价成本
            $js2 = bcmul($js1,$sc,2);
            $dljg = bcmul($js2,$dlbl,2);//代理成本
            $zdcb = $js2;//站点成本
        }elseif($dg['type'] == 4){//尊享
            $js1 = bcmul($cbjg,$cha1['fz_zx_cb'],2);//分站单价成本
            $js2 = bcmul($js1,$sc,2);
            $dljg = bcmul($js2,$dlbl,2);//代理成本
            $zdcb = $js2;//站点成本
        }
    }

    if($fhlx == 1){
        return $dljg;
    }elseif($fhlx == 2){
        return $zdcb;
    }
}
function fzcbjg($dj,$xm,$sc,$dw){
    //1代理成本  2站点成本
    global $dg;
    global $chaoji;
    global $DB;
    $cbjg = $chaoji[''.$xm.'_cb_'.$dw.''];//系统单价成本

    if($dj == 1){
        $zdcb = bcmul($cbjg,$sc,2);//站点成本
    }else{
        if($dj == 2){
            $js1 = bcmul($cbjg,$dg['fz_pj_cb'],2);
            $zdcb = bcmul($js1,$sc,2);
        }elseif($dj == 3){
            $js1 = bcmul($cbjg,$dg['fz_zy_cb'],2);
            $zdcb = bcmul($js1,$sc,2);
        }elseif($dj == 4){
            $js1 = bcmul($cbjg,$dg['fz_zx_cb'],2);
            $zdcb = bcmul($js1,$sc,2);
        }
    }
    return $zdcb;
}
function qqztcss($t){
    if($t == 0 || $t == 11 || $t == 12 || $t == 13 || $t == 14 || $t == 20){
        $css = 'danger';
    }elseif($t == 1){
        $css = 'success';
    }elseif($t == 2 || $t == 10){
        $css = 'warning';
    }elseif($t == 30 || $t == 50 || $t == 60){
        $css = 'default';
    }else{
        $css = 'danger';
    }
    return $css;
}
function gnztcss($t){
    if($t == 1 || $t == 3){
        $css = 'danger';
    }elseif($t == 10 || $t == 11){
        $css = 'success';
    }elseif($t == 4 || $t == 5 || $t == 7 || $t == 9){
        $css = 'warning';
    }elseif($t == 6){
        $css = 'info';
    }elseif($t == 0){
        $css = 'hui';
    }else{
        $css = 'danger';
    }
    return $css;
}
function qqzt($t){
    if($t == 0){
        $zt = '已过期';
    }elseif($t == 1){
        $zt = '正常';
    }elseif($t == 2){
        $zt = '初始化';
    }elseif($t == 10){
        $zt = '登录保护';
    }elseif($t == 11){
        $zt = '密码错误';
    }elseif($t == 12){
        $zt = '账号冻结';
    }elseif($t == 13){
        $zt = '账号被回收';
    }elseif($t == 14){
        $zt = '靓号过期';
    }elseif($t == 20){
        $zt = '其它异常';
    }elseif($t == 30){
        $zt = '对接暂停';
    }elseif($t == 50){
        $zt = '黑名单';
    }elseif($t == 60){
        $zt = '系统级黑名单';
    }else{
        $zt = '未知';
    }
    return $zt;
}
function qqztms($t){
    if($t == 0){
        $zt = '代练已到期，下单后即可恢复';
    }elseif($t == 1){
        $zt = '正常挂机中，如修改了QQ密码，请来本页更新';
    }elseif($t == 2){
        $zt = '首次使用，请手动点击一键补挂完成操作';
    }elseif($t == 10){
        $zt = '登录保护，请手动点击一键补挂完成操作';
    }elseif($t == 11){
        $zt = '密码错误，无法登录，请更新密码';
    }elseif($t == 12){
        $zt = '冻结保护，无法登录，请先解冻后再更新密码';
    }elseif($t == 13){
        $zt = '账号被回收，请更新密码恢复状态';
    }elseif($t == 14){
        $zt = '靓号过期，续费靓号后更新密码即可恢复';
    }elseif($t == 20){
        $zt = '状态异常，请使用手机号登录或点击补挂';
    }elseif($t == 30){
        $zt = '对接暂停，请开启对接的接入状态';
    }elseif($t == 50){
        $zt = '黑名单，请联系售后:1614101';
    }elseif($t == 60){
        $zt = '无法解除，系统拒绝该QQ使用代挂。';
    }else{
        $zt = '未知';
    }
    return $zt;
}
function gjdq($dq){
    global $areaconf;
    foreach ($areaconf as $area=>$name){
        if($dq == $area){
            $gjdq = $name;
        }
    }
    return $gjdq;
}
function gnztms($t,$xm){
    if($t == 0){
        $msg = '不挂机';
    }elseif($t == 1){
        $msg = '功能维护';
    }elseif($t == 3){
        $msg = '挂机跳过';
    }elseif($t == 4){
        $msg = '定时中';
    }elseif($t == 5){
        $msg = '等待挂机';
    }elseif($t == 6){
        $msg = '已提交';
    }elseif($t == 7){
        $msg = '正在挂机';
    }elseif($t == 9){
        $msg = '运行中';
    }elseif($t == 10 || $t == 11){
        $msg = '已完成';
    }elseif($t == 20){
        if($xm == 'kj'){
            $msg = '空间无法访问，请将权限设置为所有人访问';
        }elseif($xm == 'yd'){
            $msg = '运动无法正常同步步数';
        }elseif($xm == 'cm'){
            $msg = '没有厘米秀好友';
        }elseif($xm == 'hy'){
            $msg = 'QQ没有开通会员';
        }elseif($xm == 'dh'){
            $msg = 'QQ没有开通大会员';
        }elseif($xm == 'hz'){
            $msg = 'QQ没有开通黄钻';
        }elseif($xm == 'lz'){
            $msg = 'QQ没有开通蓝钻';
        }elseif($xm == 'mc'){
            $msg = '萌宠被封（进小黑屋了）';
        }elseif($xm == 'sp' || $xm == 'sw'){
            $msg = 'QQ没有开通视频会员';
        }elseif($xm == 'ql'){
            $msg = 'QQ没有开通情侣空间';
        }elseif($xm == 'ld'){
            $msg = 'QQ没有注册Q宠大乐斗';
        }else{
            $msg = '未知状态';
        }
    }elseif($t == 21){
        if($xm == 'lz'){
            $msg = '没有携带蓝钻宝宝';
        }elseif($xm == 'mc'){
            $msg = '已在其他系统下单保持一个运行';
        }elseif($xm == 'cm'){
            $msg = '已在其他系统下单保持一个运行';
        }else{
            $msg = '未知状态';
        }
    }else{
        $msg = '未知状态';
    }
    return $msg;
}
function getSubstr1($str, $rightStr){
    $right = strpos($str, $rightStr);
    return substr($str, 0, $right);
}//右
function getSubstr2($str, $leftStr){
    $left = strpos($str, $leftStr);
    return substr($str, $left + strlen($leftStr));
}//左
function qqdjImg($qqdj){
    $arrDJ = array();
    $arrDJ[] = floor($qqdj/64);
    $dj= $qqdj%64;
    $arrDJ[] = floor($dj/16);
    $dj = $dj%16;
    $arrDJ[] = floor($dj/4);
    $arrDJ[] = $dj%4;
    $arrImg = array(
        '<img class="qqdjimg" src="//imgcache.qq.com/xydata/qqVipLevel/item/2/crown.png" alt="皇冠">',
        '<img class="qqdjimg" src="//imgcache.qq.com/xydata/qqVipLevel/item/2/sun.png" alt="太阳"> ',
        '<img class="qqdjimg" src="//imgcache.qq.com/xydata/qqVipLevel/item/2/moon.png" alt="月亮"> ',
        '<img class="qqdjimg" src="//imgcache.qq.com/xydata/qqVipLevel/item/2/star.png" alt="星星"> '
    );
    $html = '';
    foreach ($arrDJ as $k => $v) {
        $html .= str_repeat($arrImg[$k],$v);
    }
    return  $html;
}
function imgtobase64($img='', $imgHtmlCode=true){
    $imageInfo = getimagesize($img);
    $base64 = "" . chunk_split(base64_encode(file_get_contents($img)));
    return 'data:' . $imageInfo['mime'] . ';base64,' . chunk_split(base64_encode(file_get_contents($img)));
}
function sendMail($to,$title,$content){
    //引入PHPMailer的核心文件 使用require_once包含避免出现PHPMailer类重复定义的警告
    global $chaoji;
    require_once("class.phpmailer.php");
    require_once("class.smtp.php");
    //实例化PHPMailer核心类
    $mail = new PHPMailer();
    //是否启用smtp的debug进行调试 开发环境建议开启 生产环境注释掉即可 默认关闭debug调试模式
    //$mail->SMTPDebug = 1;
    //使用smtp鉴权方式发送邮件
    $mail->isSMTP();
    //smtp需要鉴权 这个必须是true
    $mail->SMTPAuth=true;
    //链接qq域名邮箱的服务器地址
    $mail->Host = 'smtp.qq.com';
    //设置使用ssl加密方式登录鉴权
    $mail->SMTPSecure = 'ssl';
    //设置ssl连接smtp服务器的远程服务器端口号，以前的默认是25，但是现在新的好像已经不可用了 可选465或587
    $mail->Port = 465;
    //设置smtp的helo消息头 这个可有可无 内容任意
    // $mail->Helo = 'Hello smtp.qq.com Server';
    //设置发件人的主机域 可有可无 默认为localhost 内容任意，建议使用你的域名
    // $mail->Hostname = 'http://www.lsgogroup.com';
    //设置发送的邮件的编码 可选GB2312 我喜欢utf-8 据说utf8在某些客户端收信下会乱码
    $mail->CharSet = 'UTF-8';
    //设置发件人姓名（昵称） 任意内容，显示在收件人邮件的发件人邮箱地址前的发件人姓名
    $mail->FromName = '管理员';
    //smtp登录的账号 这里填入字符串格式的qq号即可
    $mail->Username = $chaoji['mail_zh'];
    //smtp登录的密码 使用生成的授权码（就刚才叫你保存的最新的授权码）
    $mail->Password = $chaoji['mail_pass'];
    //设置发件人邮箱地址 这里填入上述提到的“发件人邮箱”
    $mail->From = $chaoji['mail_zh'];
    //邮件正文是否为html编码 注意此处是一个方法 不再是属性 true或false
    $mail->isHTML(true);
    //设置收件人邮箱地址 该方法有两个参数 第一个参数为收件人邮箱地址 第二参数为给该地址设置的昵称 不同的邮箱系统会自动进行处理变动 这里第二个参数的意义不大
    $mail->addAddress($to);
    //添加多个收件人 则多次调用方法即可
    // $mail->addAddress('xxx@163.com','lsgo在线通知');
    //添加该邮件的主题
    $mail->Subject = $title;
    //添加邮件正文 上方将isHTML设置成了true，则可以是完整的html字符串 如：使用file_get_contents函数读取本地的html文件
    $mail->Body = $content;
    //为该邮件添加附件 该方法也有两个参数 第一个参数为附件存放的目录（相对目录、或绝对目录均可） 第二参数为在邮件附件中该附件的名称
    // $mail->addAttachment('./d.jpg','mm.jpg');
    //同样该方法可以多次调用 上传多个附件
    // $mail->addAttachment('./Jlib-1.1.0.js','Jlib.js');
    $status = $mail->send();
    //简单的判断与提示信息
    if($status) {
        return true;
    }else{
        return false;
    }
}

function get_curl_s($url, $post = 0, $referer = 0, $cookie = 0, $header = 0, $ua = 0, $nobaody = 0, $split = 0){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $httpheader[] = "Accept:*/*";
    $httpheader[] = "Accept-Encoding:gzip,deflate,sdch";
    $httpheader[] = "Accept-Language:zh-CN,zh;q=0.8";
    $httpheader[] = "Connection:keep-alive";
    curl_setopt($ch, CURLOPT_HTTPHEADER, $httpheader);
    if ($post) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    if ($header) {
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
    }
    if ($cookie) {
        curl_setopt($ch, CURLOPT_COOKIE, $cookie);
    }
    if ($referer) {
        curl_setopt($ch, CURLOPT_REFERER, $referer);
    }
    if ($ua) {
        curl_setopt($ch, CURLOPT_USERAGENT, $ua);
    }
    if ($nobaody) {
        curl_setopt($ch, CURLOPT_NOBODY, 1);

    }
    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $ret = curl_exec($ch);
    if ($split) {
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $header = substr($ret, 0, $headerSize);
        $body = substr($ret, $headerSize);
        $ret = array();
        $ret['header'] = $header;
        $ret['body'] = $body;
    }
    curl_close($ch);
    return $ret;
}
function getIP_King(){
    static $realip;
    if (isset($_SERVER)) {
        if (isset($_SERVER["HTTP_X_FORWARDED_FOR"])) {
            $realip = $_SERVER["HTTP_X_FORWARDED_FOR"];
        } else if (isset($_SERVER["HTTP_CLIENT_IP"])) {
            $realip = $_SERVER["HTTP_CLIENT_IP"];
        } else {
            $realip = $_SERVER["REMOTE_ADDR"];
        }
    } else {
        if (getenv("HTTP_X_FORWARDED_FOR")) {
            $realip = getenv("HTTP_X_FORWARDED_FOR");
        } else if (getenv("HTTP_CLIENT_IP")) {
            $realip = getenv("HTTP_CLIENT_IP");
        } else {
            $realip = getenv("REMOTE_ADDR");
        }
    }
    return $realip;
}
function get_ip_city_King($ip, $c){
    if ($c) {
        if (isset($_COOKIE['city_cookie'])) {
            return ($_COOKIE['city_cookie']);
        }
    }
    $url = 'http://napi.istt.cn:9000/ip';
    $w = get_curl_s($url,
        http_build_query(
            array('pid' => "51631454", 'key' => "1ba2d79bc9e21850c88e7b7190037912", "ip" => $ip)
        )
    );
    $cityJson = json_decode($w, true);
    if (isset($cityJson['ret']) && $cityJson['ret'] === 0) {
        $cityText = "";
        foreach ($cityJson['data'] as $obj) {
            $cityText .= ($obj . ",");
        }
        setcookie("city_cookie", $cityText, time() + 3600 * 24 * 30, "./");
        return $cityText;
    } else {
        return "";
    }
}
function isCrawler1(){
    $agent = strtolower($_SERVER['HTTP_USER_AGENT']);
    if (!empty($agent)) {
        $spiderSite = array(
            "TencentTraveler",
            "Baiduspider+",
            "BaiduGame",
            "Googlebot",
            "HaosouSpider",
            "msnbot",
            "Sosospider+",
            "YisouSpider",
            "360Spider",
            "Sogou web spider",
            "ia_archiver",
            "Yahoo! Slurp",
            "YoudaoBot",
            "bingbot",
            "Yahoo Slurp",
            "MSNBot",
            "Java (Often spam bot)",
            "BaiDuSpider",
            "Voila",
            "Yandex bot",
            "BSpider",
            "twiceler",
            "Sogou Spider",
            "Speedy Spider",
            "Google AdSense",
            "Heritrix",
            "Python-urllib",
            "Alexa (IA Archiver)",
            "Ask",
            "Exabot",
            "Custo",
            "OutfoxBot/YodaoBot",
            "yacy",
            "SurveyBot",
            "legs",
            "lwp-trivial",
            "Nutch",
            "StackRambler",
            "The web archive (IA Archiver)",
            "Perl tool",
            "MJ12bot",
            "Netcraft",
            "MSIECrawler",
            "WGet tools",
            "larbin",
            "Fish search",
            "bot",
            "spider",
        );
        foreach ($spiderSite as $val) {
            $str = strtolower($val);
            if (strpos($agent, $str) !== false) {
                return true;
            }
        }
    } else {
        return false;
    }
}
?>