<?php
$dst_path = 'moban/1.png';//背景图
@$qq = '1614101';
@$name = urldecode('killeen');
@$addtime = '2023年7月20日';
@$wzmc = '“末影代挂”';

if($qq == "" || $name == ""){
    exit("no");
}else{
    header('Content-Type: image/png');
}

file_get_contents("http://". $_SERVER['SERVER_NAME']."/rz/qqtx.php?type=1&qq=".$qq);//下载头像
//file_get_contents("http://". $_SERVER['SERVER_NAME']."/rz/qqtx.php?type=2&qq=".$qq);//下载二维码


//创建图片的实例
$dst = imagecreatefromstring(file_get_contents($dst_path));//读取背景图片数据流
$im = imagecreatefromstring(file_get_contents("http://". $_SERVER['SERVER_NAME']."/rz/sf.php?type=1&qq=".$qq));//头像
$erweima = imagecreatefromstring(file_get_contents("http://". $_SERVER['SERVER_NAME']."/rz/sf.php?type=2&qq=1614101"));
//获取水印图片的宽高

$w = imagesx($im);
$h = imagesy($im);
$c = imagecolorallocate($im, 255, 0, 0);
imagearc($im, $w/2, $h/2, $w, $h, 0, 360, $c);
imagefilltoborder($im, 0, 0, $c, $c);
imagefilltoborder($im, $w, 0, $c, $c);
imagefilltoborder($im, 0, $h, $c, $c);
imagefilltoborder($im, $w, $h, $c, $c);

imagecolortransparent($im, $c); //!!!!


//将水印图片复制到目标图片上，最后个参数100是设置透明度，这里实现不透明效果
imagecopymerge($dst, $im, 390, 630, 0, 0, 300, 300, 100);//头像
imagecopymerge($dst, $erweima, 400, 1535, 0, 0, 280, 280, 100);

//如果水印图片本身带透明色，则使用imagecopy方法
//imagecopy($dst, $src, 10, 10, 0, 0, $src_w, $src_h);
//设置水印文字颜色
//SIMYOU.TTF 是幼圆字体
$bai = imagecolorallocatealpha($dst,255,255,255,0);
$hei = imagecolorallocatealpha($dst,0,0,0,0);
$fen = imagecolorallocatealpha($dst,253,73,67,0);
//添加水印文字
//30 是字体大小
//215横坐标
//875 980 是纵坐标

$fontBox1 = imagettfbbox(40, 0, 'zt.ttf', $name);
imagettftext($dst,40,0,ceil((1725 - $fontBox1[2]) / 2),885,$bai,"zt.ttf",$name);//昵称



imagettftext($dst,41,0,270,1020,$hei,"syht.otf","在 {$addtime} 加入了：");//加入时间

$fontBox = imagettfbbox(97, 0, 'syst.otf', $wzmc);
imagettftext($dst,97,0,ceil((945 - $fontBox[2]) / 2),1200,$fen,"syst.otf",$wzmc);//网站名称

//输出图片
list($dst_w, $dst_h, $dst_type) = getimagesize($dst_path);
imagepng($dst);
//将数据进行销毁
imagedestroy($dst);
imagedestroy($im);
unlink("tx/{$qq}.png");
unlink("ewm/{$qq}.png");
?>