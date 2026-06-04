<?php
@$qq = $_GET['qq'];
@$type = $_GET['type'];

if($type == 1){
    header("content-type:image/png");
    $filename = 'tx/'.$qq.'.png';
    list($width, $height)=getimagesize($filename);
    $n_w=300;
    $n_h=300;
    $new=imagecreatetruecolor($n_w, $n_h);
    $img=imagecreatefromjpeg($filename);
    imagecopyresized($new, $img,0, 0,0, 0,$n_w, $n_h, $width, $height);
    imagejpeg($new);
    imagedestroy($new);
    imagedestroy($img);
}elseif($type == 2){
    header("content-type:image/png");
    $filename = 'ewm/'.$qq.'.png';
    list($width, $height)=getimagesize($filename);
    $n_w=280;
    $n_h=280;
    $new=imagecreatetruecolor($n_w, $n_h);
    $img=imagecreatefrompng($filename);
    imagecopyresized($new, $img,0, 0,0, 0,$n_w, $n_h, $width, $height);
    imagejpeg($new);
    imagedestroy($new);
    imagedestroy($img);
}else{
    exit("no");
}
?>