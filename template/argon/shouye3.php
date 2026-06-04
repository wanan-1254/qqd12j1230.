<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}
?>
<html lang="zh">
<head>
    <meta name="baidu-site-verification" content="codeva-rNBCyW9Yuk" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#2d79fb">
    <meta name="author" content="95dg">
    <title><?php echo $dg['title']?></title>
    <meta name="keywords" content="<?php echo $dg['keywords']?>">
    <meta name="description" content="<?php echo $dg['description']?>">
    <link rel="stylesheet" href="../../assets/argon/index_2/css/all.min.css">
    <link rel="stylesheet" href="../../assets/argon/index_2/css/theme.min.css">
    <link rel="stylesheet" href="../../assets/argon/index_2/css/rocket.css">
    <link rel="stylesheet" href="../../assets/argon/index_2/css/swiper-bundle.min.css">
</head>
<body class="bg-primary">
<header class="header-transparent">
    <nav class="navbar navbar-main navbar-expand-lg navbar-sticky navbar-transparent navbar-dark bg-dark" id="navbar-main">
        <div class="container">
            <a class="navbar-brand mr-lg-5"></a>
            <!-- <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-main-collapse" aria-controls="navbar-main-collapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button> -->
            <div class="collapse navbar-collapse" id="navbar-main-collapse">
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item ">
                        <a class="nav-link" href="/index.php">主页</a>
                    </li>
                    <li class="nav-item dropdown dropdown-animate" data-toggle="hover">
                        <a class="nav-link" href="/index.php?mod=home" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">用户中心</a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-arrow py-0">
                            <div class="list-group">
                               <a href="/index.php?mod=login" class="mb-1">登录</h6>
                                        </div>
                                    </div>
                                </a>
                                <a href="/index.php?mod=reg" class="list-group-item list-group-item-action">
                                    <div class="media d-flex align-items-center">
                                        <div class="media-body ml-3 open-popup register-popup">
                                            <h6 class="mb-1">注册</h6>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main>
    <section class="slice  bg-primary" data-separator="rounded-continuous" data-separator-bg="secondary">
        <div class="bg-absolute-cover bg-size--contain d-flex align-items-center">
            <figure class="w-100">
                <svg preserveAspectRatio="none" x="0px" y="0px" viewBox="0 0 1506.3 578.7" xmlns="http://www.w3.org/2000/svg">
                    <path class="shape-fill-purple" d="M 147.269 295.566 C 147.914 293.9 149.399 292.705 151.164 292.431 L 167.694 289.863 C 169.459 289.588 171.236 290.277 172.356 291.668 L 182.845 304.699 C 183.965 306.091 184.258 307.974 183.613 309.64 L 177.572 325.239 C 176.927 326.905 175.442 328.1 173.677 328.375 L 157.147 330.943 C 155.382 331.217 153.605 330.529 152.485 329.137 L 141.996 316.106 C 140.876 314.714 140.583 312.831 141.228 311.165 L 147.269 295.566 Z"></path>
                    <path class="shape-fill-green" d="M 92.927 474.881 C 93.309 473.896 94.187 473.19 95.23 473.028 L 105.002 471.51 C 106.045 471.347 107.096 471.754 107.758 472.577 L 113.959 480.28 C 114.621 481.103 114.794 482.216 114.413 483.201 L 110.841 492.423 C 110.46 493.408 109.582 494.114 108.539 494.277 L 98.767 495.795 C 97.723 495.957 96.673 495.55 96.011 494.727 L 89.81 487.024 C 89.148 486.201 88.975 485.088 89.356 484.103 L 92.927 474.881 Z"></path>
                    <path class="shape-fill-teal" d="M 34.176 36.897 C 34.821 35.231 36.306 34.036 38.071 33.762 L 54.601 31.194 C 56.366 30.919 58.143 31.608 59.263 32.999 L 69.752 46.03 C 70.872 47.422 71.165 49.305 70.52 50.971 L 64.479 66.57 C 63.834 68.236 62.349 69.431 60.584 69.706 L 44.054 72.274 C 42.289 72.548 40.512 71.86 39.392 70.468 L 28.903 57.437 C 27.783 56.045 27.49 54.162 28.135 52.496 L 34.176 36.897 Z"></path>
                    <path class="shape-fill-yellow" d="M 330.588 185.515 C 331.035 184.361 332.064 183.533 333.286 183.344 L 344.736 181.565 C 345.958 181.374 347.189 181.852 347.965 182.815 L 355.23 191.841 C 356.006 192.805 356.209 194.11 355.762 195.264 L 351.578 206.068 C 351.131 207.222 350.102 208.05 348.88 208.24 L 337.43 210.019 C 336.208 210.209 334.977 209.732 334.201 208.768 L 326.936 199.742 C 326.16 198.778 325.957 197.474 326.404 196.32 L 330.588 185.515 Z"></path>
                    <path class="shape-fill-gray-dark" d="M 1417.759 409.863 C 1418.404 408.197 1419.889 407.002 1421.654 406.728 L 1438.184 404.16 C 1439.949 403.885 1441.726 404.574 1442.846 405.965 L 1453.335 418.996 C 1454.455 420.388 1454.748 422.271 1454.103 423.937 L 1448.062 439.536 C 1447.417 441.202 1445.932 442.397 1444.167 442.672 L 1427.637 445.24 C 1425.872 445.514 1424.095 444.826 1422.975 443.434 L 1412.486 430.403 C 1411.366 429.011 1411.073 427.128 1411.718 425.462 L 1417.759 409.863 Z"></path>
                    <path class="shape-fill-orange" d="M 1313.903 202.809 C 1314.266 201.873 1315.1 201.201 1316.092 201.047 L 1325.381 199.604 C 1326.373 199.449 1327.372 199.837 1328.001 200.618 L 1333.895 207.941 C 1334.525 208.723 1334.689 209.782 1334.327 210.718 L 1330.932 219.484 C 1330.57 220.42 1329.735 221.092 1328.743 221.246 L 1319.454 222.689 C 1318.462 222.843 1317.464 222.457 1316.834 221.674 L 1310.94 214.351 C 1310.31 213.569 1310.146 212.511 1310.508 211.575 L 1313.903 202.809 Z"></path>
                    <path class="shape-fill-red" d="M 1084.395 506.137 C 1084.908 504.812 1086.09 503.861 1087.494 503.643 L 1100.645 501.6 C 1102.049 501.381 1103.463 501.929 1104.354 503.036 L 1112.699 513.403 C 1113.59 514.51 1113.823 516.009 1113.31 517.334 L 1108.504 529.744 C 1107.99 531.07 1106.809 532.02 1105.405 532.239 L 1092.254 534.282 C 1090.85 534.5 1089.436 533.953 1088.545 532.845 L 1080.2 522.478 C 1079.309 521.371 1079.076 519.873 1079.589 518.547 L 1084.395 506.137 Z"></path>
                </svg>
            </figure>
        </div>
        <div class="container position-relative zindex-100">
            <div class="row row-grid justify-content-around align-items-center">
                <div class="col-lg-6">
                    <div class="pt-lg text-center">
                        <div class="video-link">
                            <div class="rocket">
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
                        <h2 class="h1 text-white mb-3"><?php echo $dg['name']?> - QQ等级加速</h2>
                        <h2 class="h1 text-white mb-3">
                            <span class="text-white typed" id="type-example" data-type-this="轻松稳定代挂上皇冠.,全网最大的QQ等级代挂网.">全网最大</span>
                            <span class="typed-cursor">|</span></h2>
                        <div class="mt-5">
                            <a href="/index.php?mod=login" class="btn btn-warning btn-circle btn-translate--hover mr-4 open-popup login-popup">立即登录</a>
                            <a href="/index.php?mod=reg" class="btn btn-outline-white btn-circle btn-translate--hover open-popup register-popup">立即注册</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-secondary">
        <div class="container">
            <div class="mb-md text-center">
                <h3 class="h3 mt-4">我们的优势</h3>
            </div>
            <div class="row row-grid">
                <div class="col-lg-4">
                    <div class="card shadow shadow-lg--hover">
                        <div class="py-5 text-center">
                            <div class="icon icon-xl icon-shape rounded-circle icon-teal">
                                <i class="fas fa-bug"></i>
                            </div>
                        </div>
                        <div class="px-4 pb-5 text-center">
                            <h5 class="font-weight-bold">一周一次更新保持程序活力</h5>
                            <p class="mt-2">全站采用企业级加密协议传输,保证您数据安全的同时,我们还会将不必要的数据存储本地不上传</p>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow shadow-lg--hover">
                        <div class="py-5 text-center">
                            <div class="icon icon-xl icon-shape rounded-circle icon-pink">
                                <i class="fas fa-bolt"></i>
                            </div>
                        </div>
                        <div class="px-4 pb-5 text-center">
                            <h5 class="font-weight-bold">全国34地地区人工代练</h5>
                            <p class="mt-2">我们选用了全国优质服务器，保证客户的每天代挂稳定进行，全力助客户升到皇冠。</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow shadow-lg--hover">
                        <div class="py-5 text-center">
                            <div class="icon icon-xl icon-shape rounded-circle icon-yellow">
                                <i class="fas fa-thumbs-up"></i>
                            </div>
                        </div>
                        <div class="px-4 pb-5 text-center">
                            <h5 class="font-weight-bold">最高加速达22.2/天</h5>
                            <p class="mt-2">以全网最快更新速度，保证加速项目处于全网最全，加速项目要什么有什么。</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="slice slice-lg">
        <div class="container">
            <div class="mb-md text-center">
                <h3><span class="font-weight-bolder"><?php echo $dg['name']?> - 套餐价格</span></h3>
                <div class="fluid-paragraph text-center mt-2">
                    <p class="lead lh-180">我们拥有专属客服24H处理售后，我们的服务宗旨是顾客至上.</p>
                </div>
            </div>
            <div class="row row-grid justify-content-center">
                <div class="col-md-6 col-lg-4 text-center">
                    <div class="card  shadow--hover">
                        <div class="px-5 py-5">
                            <div class="icon text-info">
                                <i class="fas fa-heart"></i>
                            </div>
                        </div>
                        <h5>签到套装</h5>
                        <div class="px-5">
                            <p class="mt-2 mb-0">会员成长 ¦ 大会成长</p>
                            <p class="mb-0">黄钻签到 ¦ 蓝钻签到</p>
                            <p class="mb-0">绿钻签到 ¦ 音乐签到</p>
                            <p class="mb-0">空间花藤 ¦ 视频签到</p>
                            <p class="mb-0">视频任务 ¦ 乐斗签到</p>
                        </div>
                        <div class="py-4">
                            <a href="/index.php?mod=xd" class="btn btn-primary btn-circle btn-translate--hover open-popup register-popup">立即购买</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 text-center">
                    <div class="card bg-primary shadow-primary  shadow--hover">
                        <div class="px-5 py-5">
                            <div class="icon text-white">
                                <i class="fas fa-fire"></i>
                            </div>
                        </div>
                        <h5 class="text-white">等级套装</h5>
                        <div class="px-5">
                            <p class="text-white mt-2 mb-0">电脑在线 ¦ 手机在线</p>
                            <p class="text-white mb-0">薇视代看 ¦ 日签打卡</p>
                            <p class="text-white mb-0">空间说说 ¦ 添加好友</p>
                            <p class="text-white mb-0">连续登录 ¦ 发小世界</p>
                            <p class="text-white mb-0">听歌加速</p>
                        </div>
                        <div class="py-4">
                            <a href="/index.php?mod=xd" class="btn btn-white btn-circle btn-translate--hover open-popup register-popup">立即购买</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 text-center">
                    <div class="card  shadow--hover">
                        <div class="px-5 py-5">
                            <div class="icon text-info">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <h5 class="">扩展套装</h5>
                        <div class="px-5">
                            <p class="mt-2 mb-0">心悦礼包 ¦ 达人补登</p>
                            <p class="mb-0">情侣空间 ¦ 游戏中心</p>
                            <p class="mb-0">全名K  歌 ¦ Q  B任务</p>
                        </div>
                        <div class="py-4">
                            <a href="/index.php?mod=xd" class="btn btn-primary btn-circle btn-translate--hover open-popup register-popup">立即购买</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script src="https://cdn.bootcss.com/sweetalert/2.1.0/sweetalert.min.js"></script>
<script>
swal('本站状态:稳定运行中','\n\n注意：近期假冒高仿网站较多\n\n请务必选择正版代练平台,以免账户被盗\n\n欢迎光临我爱代练官方网站\n\n八月活动上线：新用户买一送一\n\n下单进入售后群即可领取','success'); function AddFavorite(title, url) 
{
  try {
      window.external.addFavorite(url, title);
  }         

catch (e) {
     try {
       window.sidebar.addPanel(title, url,);
    }
     catch (e) {
         alert("抱歉，您所使用的浏览器无法完成此操作。");
     }
  }
}



</script>

<footer class="footer footer-dark bg-gradient-primary" style="background-color: #2d79fb;">
    <div class="copyright text-sm font-weight-bold text-center">
        <a href="/index.php?mod=login" class="open-popup login-popup">登录代挂</a> | <a href="/index.php?mod=reg" class="open-popup register-popup">注册代挂</a> | <a href="https://wpa.qq.com/msgrd?v=3&amp;site=qq&amp;menu=yes&amp;uin=<?php echo $dg['qq']?>">联系客服</a>
    </div>
    <div class="container">
        <div class="row align-items-center justify-content-md-between py-4 mt-4 delimiter-top">
            <div class="col-md-6" style="max-width: 100%; flex: 100%;">
                <div class="copyright text-sm font-weight-bold text-center">
                    CopyRight ©2021-2022 • <?php echo $dg['name']?></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="../../assets/argon/index_2/js/jquery-2.1.1.js"></script>
<script src="../../assets/argon/index_2/js/jquery.min.js"></script>
<script src="../../assets/argon/index_2/js/typed.min.js"></script>
<script src="../../assets/argon/index_2/js/theme.min.js"></script>
<script src="../../assets/argon/index_2/js/scrolltopcontrol.js"></script>
</body>
</html>