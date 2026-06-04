<?php
$qq = $_GET['qq'];
$type = $_GET['type'];

if ((isset( $_SERVER["HTTPS"] ) && strtolower( $_SERVER["HTTPS"] ) == "on")){
    $http = 'https';
}else{
    $http = 'http';
}

if($type == 1){
    $url='http://q4.qlogo.cn/g?b=qq&nk='.$qq.'&s=640';
}elseif($type == 2){

    $url1='http://192.168.50.8/api.php?mod=qrcode_yq&id=2';

    $url = file_get_contents("compress.zlib://".$url1);

}else{
    exit("no");
}

$ch = curl_init();

curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($ch, CURLOPT_URL, $url);
$imgs = curl_exec($ch);
curl_close($ch);
if($type == 1){
    file_put_contents('tx/'.$qq.'.png',$imgs);
}elseif($type == 2){
    file_put_contents('ewm/'.$qq.'.png',$imgs);
}else{
    exit("no");
}
?>