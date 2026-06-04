<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}
?>
<!DOCTYPE html>
<html lang="zh">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title><?php echo $dg['title']?></title>
    <meta name="keywords" content="<?php echo $dg['keywords']?>">
    <meta name="description" content="<?php echo $dg['description']?>">
    <meta name="author" content="M">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#14171c">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="icon" type="image/png" href="../../assets/argon/img/brand/favicon.png">
    <link rel="stylesheet" href="../../assets/argon/index/css/base.css">
    <link rel="stylesheet" href="../../assets/argon/index/css/main.css">
    <link rel="stylesheet" href="../../assets/argon/index/css/rocket.css">
</head>
<body>
<section id="intro">
    <div class="shadow-overlay"></div>
    <div class="intro-content">
        <div class="row">
            <div class="col-twelve">
                <div class="video-link">
                    <div class="hj">
                        <div class="rocket-ship--ship">
                            <div class="rocket-ship--fuselage">
                                <svg x="0px" y="0px" viewBox="0 0 279 302.9">
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M59.9,218.5l1.9,19.1c0.9,6.9,2.1,13.6,3.4,19.9l3.8,15L34.1,282
						l-0.7-6.4c-1.3-10.4-2.7-19.8-4.4-28.4l-0.6-2.6L59.9,218.5L59.9,218.5z M218.1,218.5l32.5,26.9l-1.6,6.8c-1.7,8.6-3.2,18-4.4,28.4
						l-0.2,1.6l-35.4-9.6l3.8-15c1.3-6.4,2.5-13,3.4-19.9L218.1,218.5z"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M66.4,112.5h145.1l1,4.4c4.4,21.9,6.6,46.9,6.6,75.7
						c0,32.3-4,60-10.8,83.1l-2.3,7.1h-67H72l-2.3-7.1c-6.9-23.1-10.8-50.8-10.8-83.1c0-28.9,2.1-53.9,6.6-75.7L66.4,112.5z"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M139,4.7l9.2,6.4c24.5,18.2,42.2,40.5,53.9,69.8l5.4,16.6H70.6
						L76,80.9c11.6-29.3,29.4-51.6,53.9-69.8L139,4.7z"></path>
                                    <polygon fill-rule="evenodd" clip-rule="evenodd" fill="rgba(242, 242, 242,0.5)" points="70.4,97.5 207.6,97.5 209.6,104.2 211.5,112.5
						66.5,112.5 68.4,104.2 70.4,97.5 	"></polygon>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#f2f2f2" d="M91,145.4c0-26.5,21.5-47.9,48-47.9s48,21.5,48,47.9
						s-21.5,47.9-48,47.9S91,171.9,91,145.4L91,145.4z"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M106.1,145.3c0-18.2,14.7-32.9,32.9-32.9s32.9,14.7,32.9,32.9
						c0,18.2-14.7,32.9-32.9,32.9S106.1,163.5,106.1,145.3L106.1,145.3z"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M18.5,210.1l2.3,6.4c6.3,18.2,10.8,40.5,13.8,69.8l1.4,16.6H1
						l1.4-16.6c3-29.3,7.5-51.6,13.8-69.8L18.5,210.1z"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M259.5,210.1l2.3,6.4c6.3,18.2,10.8,40.5,13.8,69.8l1.4,16.6
						h-34.9l1.4-16.6c3-29.3,7.5-51.6,13.8-69.8L259.5,210.1z"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFF" d="M139,210.1l2.3,6.4c6.2,18.2,10.7,40.5,13.7,69.8l1.4,16.6h-34.8
						l1.4-16.6c3-29.3,7.5-51.6,13.7-69.8L139,210.1z"></path>
                                </svg>
                            </div>
                            <div class="rocket-ship--contrail">
                                <div class="rocket-ship--tail">
                                    <div class="rocket-ship--flame"></div>
                                </div>
                                <div class="rocket-ship--cloud">
                                    <div class="rocket-ship--smoke -one"></div>
                                    <div class="rocket-ship--smoke -two"></div>
                                    <div class="rocket-ship--smoke -three"></div>
                                    <div class="rocket-ship--smoke -four"></div>
                                    <div class="rocket-ship--smoke -five"></div>
                                    <div class="rocket-ship--smoke -six"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <h1>极致加速，轻松Get皇冠</h1>
                <?php
                if($user_login != 1){
                    ?>
                    <a class="button stroke" href="./index.php?mod=login">登 录</a>
                    <a class="button stroke" href="./index.php?mod=reg">注 册</a>
                    <?php
                }else{
                    ?>
                    <a class="button stroke" href="./index.php?mod=home">进入个人中心</a>
                    <?php
                }
                ?>

            </div>
        </div>
    </div>
</section>
</body>
</html>
