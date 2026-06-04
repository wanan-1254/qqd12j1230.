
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
error_reporting(0);
define('IN_CRONLITE', true);
define('SYSTEM_ROOT', dirname(__FILE__).'/');
define('ROOT', dirname(SYSTEM_ROOT).'/');
date_default_timezone_set("PRC");
$time = date("Y-m-d");
$times = date("Y-m-d H:i:s");
session_start();
// Use SQLite for zero-config deployment (no MySQL needed)
define('SQLITE', true);
include_once(SYSTEM_ROOT."config.php");
include_once(SYSTEM_ROOT."db.class.php");
$dbPath = ROOT . 'data/cloud_dagu.db';
@mkdir(dirname($dbPath), 0755, true);
$DB = new DB($dbPath);

// Auto-initialize SQLite database on first run
if (!file_exists($dbPath . '.init')) {
    $sqlFile = ROOT . 'database_sqlite.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        $sql = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($sql as $query) {
            if (!empty($query)) $DB->query($query);
        }
    }
    @file_put_contents($dbPath . '.init', 'ok');
}
$dg = $DB->get_row("select * from 95_data where u1='{$_SERVER['HTTP_HOST']}' or u2='{$_SERVER['HTTP_HOST']}' limit 1");
$chaoji = $DB->get_row("select * from 95_chaoji where id='1' limit 1");
include_once(SYSTEM_ROOT."f.php");
// Railway 环境兼容：如果域名未授权但运行在 Railway 上，注入虚拟站点配置
if (!$dg && getenv("RAILWAY_ENVIRONMENT")) {
    $dg = array(
        "id" => 1, "u1" => $_SERVER["HTTP_HOST"], "u2" => "",
        "mb" => 1, "fj" => 1, "miyao" => "railway" . $_SERVER["HTTP_HOST"],
        "api_qx" => 1, "api_key" => "railway_default_key"
    );
}

if(!$dg){
?>
<!doctype html>
<html>
<head><meta http-equiv="refresh" content="12;url=http://m.coybr.cn/">
<meta charset="utf-8">
<title>站点未授权</title>
<style>
* {
    margin: 0;
    padding: 0;
    border: 0;
    font-size: 100%;
    font: inherit;
    vertical-align: baseline;
    box-sizing: border-box;
    color: inherit;
}
body {
    background-image: linear-gradient(120deg, #4f0088 0%, #000000 100%);
    height: 100vh;
}
h1 {
    font-size: 45vw;
    text-align: center;
    position: fixed;
    width: 100vw;
    z-index: 1;
    color: #ffffff26;
    text-shadow: 0 0 50px rgba(0, 0, 0, 0.07);
    top: 50%;
    -webkit-transform: translateY(-50%);
            transform: translateY(-50%);
    font-family: "Montserrat", monospace;
}
div {
    background: rgba(0, 0, 0, 0);
    width: 70vw;
    position: relative;
    top: 50%;
    -webkit-transform: translateY(-50%);
            transform: translateY(-50%);
    margin: 0 auto;
    padding: 30px 30px 10px;
    box-shadow: 0 0 150px -20px rgba(0, 0, 0, 0.5);
    z-index: 3;
}
P {
    font-family: "Share Tech Mono", monospace;
    color: #f5f5f5;
    margin: 0 0 20px;
    font-size: 17px;
    line-height: 1.2;
}

span {
    color: #f0c674;
}

i {
    color: #8abeb7;
}

div a {
    text-decoration: none;
}

b {
    color: #81a2be;
}

a.avatar {
    position: fixed;
    bottom: 15px;
    right: -100px;
    -webkit-animation: slide 0.5s 4.5s forwards;
            animation: slide 0.5s 4.5s forwards;
    display: block;
    z-index: 4
}

a.avatar img {
    border-radius: 100%;
    width: 44px;
    border: 2px solid white;
}

@-webkit-keyframes slide {
    from {
        right: -100px;
        -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
        opacity: 0;
    }
    to {
        right: 15px;
        -webkit-transform: rotate(0deg);
                transform: rotate(0deg);
        opacity: 1;
    }
}

@keyframes slide {
    from {
        right: -100px;
        -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
        opacity: 0;
    }
    to {
        right: 15px;
        -webkit-transform: rotate(0deg);
                transform: rotate(0deg);
        opacity: 1;
    }
}
</style>
</head>
<body>
<h1></h1>
<div>
<p>>
<span>我爱代挂</span>: "<i>未查询到此域名开通主站</i>"</p>
<p>> 
<span>我爱代挂</span>: "<i>如需主站即可等10秒后进入网站登录开通</i>"</p>
<p>>
<span>我爱代挂</span>: "<i>感谢各位用户的两年运营扶持</i>"</p>
<p>> 
<span>我爱代挂</span>: "<i>授权域名联系官方平台</i>"</p>
<p>>
<span>我爱代挂</span>: "<i>官方授权群号：879987669</i>"</p>
<p>>
<span>我爱代挂</span>: "<i>加载成功 正在打开正在为您接入官方平台！</i>"


<script>
var str = document.getElementsByTagName('div')[0].innerHTML.toString();
var i = 0;
document.getElementsByTagName('div')[0].innerHTML = "";

setTimeout(function() {
    var se = setInterval(function() {
        i++;
        document.getElementsByTagName('div')[0].innerHTML = str.slice(0, i) + "|";
        if (i == str.length) {
            clearInterval(se);
            document.getElementsByTagName('div')[0].innerHTML = str;
        }
    }, 30);
},0);
</script>

</body>
</html>

<?php
}elseif($dg['fj'] == 2){
?>
<!doctype html>
<html>
<head><meta http-equiv="refresh" content="12;url=http://m.coybr.cn/">
<meta charset="utf-8">
<title>站点未授权</title>
<style>
* {
    margin: 0;
    padding: 0;
    border: 0;
    font-size: 100%;
    font: inherit;
    vertical-align: baseline;
    box-sizing: border-box;
    color: inherit;
}
body {
    background-image: linear-gradient(120deg, #4f0088 0%, #000000 100%);
    height: 100vh;
}
h1 {
    font-size: 45vw;
    text-align: center;
    position: fixed;
    width: 100vw;
    z-index: 1;
    color: #ffffff26;
    text-shadow: 0 0 50px rgba(0, 0, 0, 0.07);
    top: 50%;
    -webkit-transform: translateY(-50%);
            transform: translateY(-50%);
    font-family: "Montserrat", monospace;
}
div {
    background: rgba(0, 0, 0, 0);
    width: 70vw;
    position: relative;
    top: 50%;
    -webkit-transform: translateY(-50%);
            transform: translateY(-50%);
    margin: 0 auto;
    padding: 30px 30px 10px;
    box-shadow: 0 0 150px -20px rgba(0, 0, 0, 0.5);
    z-index: 3;
}
P {
    font-family: "Share Tech Mono", monospace;
    color: #f5f5f5;
    margin: 0 0 20px;
    font-size: 17px;
    line-height: 1.2;
}

span {
    color: #f0c674;
}

i {
    color: #8abeb7;
}

div a {
    text-decoration: none;
}

b {
    color: #81a2be;
}

a.avatar {
    position: fixed;
    bottom: 15px;
    right: -100px;
    -webkit-animation: slide 0.5s 4.5s forwards;
            animation: slide 0.5s 4.5s forwards;
    display: block;
    z-index: 4
}

a.avatar img {
    border-radius: 100%;
    width: 44px;
    border: 2px solid white;
}

@-webkit-keyframes slide {
    from {
        right: -100px;
        -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
        opacity: 0;
    }
    to {
        right: 15px;
        -webkit-transform: rotate(0deg);
                transform: rotate(0deg);
        opacity: 1;
    }
}

@keyframes slide {
    from {
        right: -100px;
        -webkit-transform: rotate(360deg);
                transform: rotate(360deg);
        opacity: 0;
    }
    to {
        right: 15px;
        -webkit-transform: rotate(0deg);
                transform: rotate(0deg);
        opacity: 1;
    }
}
</style>
</head>
<body>
<h1></h1>
<div>
<p>>
<span>我爱代挂</span>: "<i>站点涉嫌违规被官方封禁</i>"</p>
<p>> 
<span>我爱代挂</span>: "<i>如果需要解封请提交资料至</i>"</p>
<p>>
<span>我爱代挂</span>: "<i>邮箱:999424@163.com</i>"</p>
<p>> 
<span>我爱代挂</span>: "<i>人工解除Mr:QQ-2715662080</i>"</p>
<p>>
<span>我爱代挂</span>: "<i>站长售后群号：879987669</i>"</p>
<p>>
<span>我爱代挂</span>: "<i>加载成功 正在打开正在为您接入官方平台！</i>"

<script>
var str = document.getElementsByTagName('div')[0].innerHTML.toString();
var i = 0;
document.getElementsByTagName('div')[0].innerHTML = "";

setTimeout(function() {
    var se = setInterval(function() {
        i++;
        document.getElementsByTagName('div')[0].innerHTML = str.slice(0, i) + "|";
        if (i == str.length) {
            clearInterval(se);
            document.getElementsByTagName('div')[0].innerHTML = str;
        }
    }, 30);
},0);
</script>

</body>
</html>

<?php
}

if ((isset( $_SERVER["HTTPS"] ) && strtolower( $_SERVER["HTTPS"] ) == "on")){
    $http = 'https';
}else{
    $http = 'http';
}

if(isset($_COOKIE["dg_tk"]) && isset($_COOKIE["dg_id"])){
    $cxyh = $DB->get_row("select * from 95_user where uid='{$dg['id']}' and id='{$_COOKIE['dg_id']}' limit 1");
    if($cxyh && $cxyh['zt'] == 1){
        $jiemi = md5("{$cxyh['id']}||{$cxyh['user']}||{$cxyh['pass']}||{$dg['miyao']}");
        if($_COOKIE["dg_tk"] == $jiemi){
            $user_login = 1;
        }else{
            $user_login = 0;
        }
    }else{
        $user_login = 0;
    }
}else{
    $user_login = 0;
}

$areaconf = array(
    'gd'  => '广东省',
    'hn'  => '河南省',
    'bj'  => '北京市',
    'sd'  => '山东省',
    'js'  => '江苏省',
    'hn2' => '湖南省',
    'gx'  => '广西自治区',
    'hb'  => '河北省',
    'sc'  => '四川省',
    'hb2' => '湖北省',
    'zj'  => '浙江省',
    'jx'  => '江西省',
    'sh'  => '上海市',
    'ah'  => '安徽省',
    'cq'  => '重庆市',
    'fj'  => '福建省',
    'yn'  => '云南省',
    'sx'  => '山西省',
    'gz'  => '贵州省',
    'sx2' => '陕西省',
    'tj'  => '天津市',
    'hlj' => '黑龙江省',
    'ln'  => '辽宁省',
    'gs'  => '甘肃省',
    'xj'  => '新疆自治区',
    'jl'  => '吉林省',
    'nmg' => '内蒙古自治区',
    'hn3' => '海南省',
    'nx'  => '宁夏自治区',
    'qh'  => '青海省',
);
$u_ip = get_client_ip();//get_client_ip()
$zxqq = $DB->get_row("select * from 95_qq where 1 order by id asc limit 1");

$zhuceyh = $DB->count("SELECT count(*) from 95_user WHERE 1");//注册用户
$dailisl = $DB->count("SELECT count(*) from 95_user WHERE daili!='1'");//代理数量
$dgqqsl = $DB->count("SELECT count(*) from 95_qq WHERE 1");//代挂QQ数量
$wdqqsl = $DB->count("SELECT count(*) from 95_qq WHERE uid='{$dg['id']}' and user='{$cxyh['id']}'");
$wdddsl = $DB->count("SELECT count(*) from 95_dd WHERE uid='{$dg['id']}' and user='{$cxyh['id']}'");


/*
//配置黑名单地区 格式[省份,市名] ip接口有时返回市名为空 这时则直接判断省名是否符合
$blackListArea = [
    ['广东', '广州'],
    ['广东', '深圳'],
];
//是否放行爬虫
$isCrawlerCanGet = true;
//是否缓存记录 不用每次都请求ip接口 网站打开更快
$isCache = false;
$city_King = (get_ip_city_King(getIP_King(), $isCache));
$city_KingArr = explode(",", $city_King);
$isBlackCity = false;
if (sizeof($city_KingArr) === 1) {
    //极速云接口 返回ret不等于0 默认为黑名单城市
    $isBlackCity = true;
} else {
    if ($city_KingArr[2] === "") {
        //获取市 为空值时 判断省份
        foreach ($blackListArea as $blackListArr) {
            if (strpos($city_KingArr[1], $blackListArr[0]) !== false) {
                $isBlackCity = true;
            }
        }
    } else {
        //市不为空 正常判断市
        foreach ($blackListArea as $blackListArr) {
            if (strpos($city_KingArr[2], $blackListArr[1]) !== false) {
                $isBlackCity = true;
            }
        }
    }
}
if ($isBlackCity) {
    if (!(isCrawler1() && $isCrawlerCanGet)) {
        header("HTTP/1.1 503 Service Unavailable");
        exit('');
    }
}
*/
?>