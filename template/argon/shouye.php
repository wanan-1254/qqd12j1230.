<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}
?>
<html lang="zh">
<head>
    <meta charset="utf-8">
    <title><?php echo $dg['title']?></title>
    <meta name="keywords" content="<?php echo $dg['keywords']?>">
    <meta name="description" content="<?php echo $dg['name']?>">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1">
    <link href="http://cdn.uubu.cn/cdn/img/open/icon.png" id="linear-gradient" rel="shortcut icon">
    <link href="static/css/main.css" rel="stylesheet">
    <link href="static/css/reset.css" rel="stylesheet">
    <link href="static/css/codebase.min-5.01.css" rel="stylesheet">
    <link href="static/css/codebase.min-5.0.css" id="css-main" rel="stylesheet">
    <link href="static/css/css.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="static/css/font-awesome.min.css">
</head>
<body>
     <div id="page-loader" class="show bg-index-0"></div>
      <div class="sidebar-dark side-scroll page-header-fixed page-header-glass main-content-boxed" id="page-container">
       <nav id="sidebar">
        <div class="sidebar-content"> 
         <div class="content-header justify-content-lg-center bg-black-10"> 
          </div>
           <div class="js-sidebar-scroll">
            <div class="content-side content-side-full">
             <ul class="nav-main">
              <li class="nav-main-item"> <a class="nav-main-link active" href=""> <i class="nav-main-link-icon fa fa-home"> </i>
               <li class="nav-main-item"> <a class="nav-main-link active" href=""> <i class="nav-main-link-icon fa fa-home"> </i>
             <span class="nav-main-link-name"> 首页 </span></a></li>
            </ul>
           </div>
          </div>
         </div>
        </nav>
      <header id="page-header">
        <div class="content-header">
            <div class="space-x-1">
                <a class="link-fx fw-bold" href="">
                <i class="fa fa-rocket text-primary"></i>
            <span class="fs-4 text-dual"><?php echo $dg['name']?></span></a></div>

         <div class="d-flex align-items-center space-x-2">
          <ul class="nav-main nav-main-horizontal nav-main-hover d-none d-lg-block">
           <li class="nav-main-item"> <a class="nav-main-link active" href=""><i class="nav-main-link-icon fa fa-home"></i>
             <span class="nav-main-link-name">首页</span></a></li> 
              </ul>
                <div class="dropdown d-inline-block">
                    <button aria-expanded="false" aria-haspopup="true" class="btn btn-sm btn-alt-secondary bg-head" data-bs-auto-close="outside" data-bs-toggle="dropdown" id="page-header-themes-dropdown" type="button">
                        <i class="fa fa-align-justify"></i>
                    </button>
                    <div aria-labelledby="page-header-themes-dropdown" class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header text-center">功能菜单</h6>
                    <div class="row g-0 text-center">
                    <div class="col-4 mb-1">
                        <a class="text-default" data-theme="default" data-toggle="theme" href="javascript:void(0)">
                            <i class="fa fa-2x fa-circle"></i>
                        </a>
                    </div>
                    <div class="col-4 mb-1">
                        <a class="text-elegance" data-theme="/static/css/themes/elegance.min-5.0.css" data-toggle="theme" href="javascript:void(0)">
                            <i class="fa fa-2x fa-circle"></i>
                        </a>
                    </div>
                    <div class="col-4 mb-1">
                        <a class="text-pulse" data-theme="/static/css/themes/pulse.min-5.0.css" data-toggle="theme" href="javascript:void(0)">
                            <i class="fa fa-2x fa-circle"></i>
                        </a>
                    </div>
                    <div class="col-4 mb-1">
                        <a class="text-flat" data-theme="/static/css/themes/flat.min-5.0.css" data-toggle="theme" href="javascript:void(0)">
                            <i class="fa fa-2x fa-circle"></i>
                        </a>
                    </div>
                    <div class="col-4 mb-1">
                        <a class="text-corporate" data-theme="/static/css/themes/corporate.min-5.0.css" data-toggle="theme" href="javascript:void(0)">
                            <i class="fa fa-2x fa-circle"></i>
                        </a>
                    </div>
                    <div class="col-4 mb-1">
                        <a class="text-earth" data-theme="/static/css/themes/earth.min-5.0.css" data-toggle="theme" href="javascript:void(0)">
                            <i class="fa fa-2x fa-circle"></i>
                        </a>
                    </div>
                        <li class="nav-main-item">
                        <a class="nav-main-link active" href="https://wpa.qq.com/msgrd?v=3&amp;site=qq&amp;menu=yes&amp;uin=<?php echo $dg['qq']?>" target="_blank">
                            <i class="nav-main-link-icon fab fa-qq"></i>
                            <span class="nav-main-link-name">联系站长</span>
                        </a>
                    </li>
                </div>
                </div>
            </div>
        </div>
            </div>
                <div class="overlay-header bg-primary" id="page-header-loader">
                    <div class="content-header">
                        <div class="w-100 text-center">
                    <i class="far fa-sun fa-spin text-white"></i>
                </div>
            </div>
        </div>
     </header> 
   <main class="bg-gd-indexg" id="main-container"> 
    <div class="bg-default-light overflow-hidden bg-image" id="#home"> 
     <div class="row">
         <div class="hero-inner" style="background-image: -webkit-linear-gradient(0deg, rgb(229, 99, 81), rgb(240, 154, 234));">
          <div class="content content-full text-center">
              <br>
              <br>
              <br>
              <br>
                 <h2 class="h1 text-white mb-3"><?php echo $dg['name']?> - QQ等级加速</h2>
                 <h4 class="fw-medium text-white-50 mb-5"> 极速云自动代刷助手 </h4>
                            <a class="btn btn-lg btn-alt-info fw-semibold me-1 mb-2 fs-sm" href="/index.php?mod=login">
                  <i class="si si-login opacity-50 me-1"></i> 登 录
              </a>
              <a class="btn btn-lg btn-primary fw-semibold mb-2 fs-sm" href="/index.php?mod=reg">
                  <i class="si si-energy opacity-50 me-1"></i> 注 册
              </a>
                                      </div>
                </div>
            </div>
        </div>
		
		
    <div class="bg-body-extra-light block block-rounded ">
   <div class="content content-full">
    <div class="py-5 text-center">
        <h2 class="fw-bold mb-2 text-center"> 我们 <span class="text-tese"> 优势 </span></h2>
        <h3 class="h4 fw-medium text-muted text-center mb-5">提供 优质 快速 专业 稳定 的服务</h3>
            <div class="position-relative">
                <div class="content content-full">
                    <div class="row">
                        <div class="col-md-6 col-xl-3">
                            <a class="block block-rounded text-center">
                                <div class="block-content block-content-full block-content-sm bg-primary-01">
                                    <span class="fw-semibold text-white">豪华套装</span></div>
                                <div class="block-content block-content-full bg-primary-11">
                              <div class="mb-1"><i class="fab fa-windows fa-2x text-ys-111"></i></div>
                              <div class="fs-sm text-muted">全套代练是本站推出的优惠组合，比单项下单更便宜</div>
                            </div>
                                <div class="block-content bg-gd-11">
                                    <div class="row items-push text-center">
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-1111 mx-auto mb-2">
                                                <i class="fa fa-server text-success"></i>
                                            </div>
                                            <div class="text-muted">豪 华</div>
                                        </div>
                                        <div class="col-6">
                                        <div class="item item-circle bg-primary-11111 mx-auto mb-2">
                                        <i class="fa fa-globe text-info"></i>
                                            </div>
                                            <div class="text-muted">套 装</div>
                                        </div>
                                    </div>
                                </div></a>
                            </div>
                        <div class="col-md-6 col-xl-3">
                            <a class="block block-rounded text-center">
                                <div class="block-content block-content-full block-content-sm bg-primary-02">
                                    <span class="fw-semibold text-white">等级套装</span>
                                </div>
                                <div class="block-content block-content-full bg-primary-22">
                                    <div class="mb-1"><i class="far fa-keyboard fa-2x text-ys-222"></i></div>
                                    <div class="fs-sm text-muted">每日最高可加速22.2稳定不异常,各位用户体验愉快</div>
                                </div>
                                <div class="block-content bg-gd-22">
                                    <div class="row items-push text-center">
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-2222 mx-auto mb-2">
                                                <i class="far fa-credit-card text-earth"></i>
                                            </div>
                                            <div class="text-muted">等 级</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-22222 mx-auto mb-2">
                                                <i class="si si-heart text-pulse"></i>
                                            </div>
                                            <div class="text-muted">套 装</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            </div>
                        <div class="col-md-6 col-xl-3">
                            <a class="block block-rounded text-center">
                                <div class="block-content block-content-full block-content-sm bg-primary-03">
                                 <span class="fw-semibold text-white">扩展套装</span></div>
                                <div class="block-content block-content-full bg-primary-33">
                                    <div class="mb-1"><i class="fa fa-rocket fa-2x text-ys-333"></i></div>
                                    <div class="fs-sm text-muted">本平台为全网独家实时挂机系统，所有代练功能下单秒挂.</div>
                                </div>
                                <div class="block-content bg-gd-33">
                                    <div class="row items-push text-center">
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-3333 mx-auto mb-2">
                                                <i class="fa fa-bolt text-elegance"></i>
                                            </div>
                                            <div class="text-muted">扩 展</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-33333 mx-auto mb-2">
                                                <i class="fa fa-clone text-corporate"></i>
                                            </div>
                                          <div class="text-muted">套 装</div>
                                        </div>
                                    </div>
                                </div></a>
                            </div>
                        <div class="col-md-6 col-xl-3">
                            <a class="block block-rounded text-center">
                                <div class="block-content block-content-full block-content-sm bg-primary-04">
                                    <span class="fw-semibold text-white">签到套装</span></div>
                                <div class="block-content block-content-full bg-primary-44">
                                  <div class="mb-1"><i class="far fa-user fa-2x text-ys-444"></i></div>
                                  <div class="fs-sm text-muted">完成账号各项业</br>务成长值签到</div>
                                </div>
                                <div class="block-content bg-gd-44">
                                    <div class="row items-push text-center">
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-4444 mx-auto mb-2">
                                                <i class="fa fa-user-secret text-danger"></i>
                                            </div>
                                            <div class="text-muted">签 到</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="item item-circle bg-primary-44444 mx-auto mb-2">
                                                <i class="fa fa-server text-warning"></i>
                                            </div>
                                            <div class="text-muted">套 装</div>
                                        </div>
                                    </div>
                                </div></a>
                            </div>
                        </div>
                    </div>
                </div>
   
        <main id="main-container">
      <div id="page-overlay"></div>
    <div class="content" id="pjax-container">
    <div class="block block-rounded">
        <div class="block-content text-center bg-gd-jiage">
            <h2>极速云代挂<span class="text-jiage"> 意想不到的价格 </span></h2>

        </div>
      <p class="fw-medium text-center bg-bai mb-0">不要把宝贵时间、浪费在等待上
      </p><p class="fw-medium text-center bg-bai mb-0">下单秒代练  0等待！支持设备锁，安全无忧！</p>
            <table class="table table-bordered"><thead>
            <tr>
                <th class="text-center">签到套装</th>
                <th class="text-center">等级套装</th>

                <th class="text-center">扩展套装</th>
            </tr></thead><tbody>
           <tr>
                <td class="text-success text-center">会员成长    大会成长</td>

                <td class="text-success text-center">电脑在线    手机在线</td>
                <td class="text-success text-center">心悦礼包    达人补登</td>

             </tr>
            <tr><td class="text-sheji text-center">黄钻签到    蓝钻签到</td>
                <td class="text-sheji text-center">薇视代看    日签打卡</td>

                <td class="text-sheji text-center">情侣空间    游戏中心</td>

            </tr>
            <tr>
                <td class="text-tese text-center">绿钻签到    音乐签到</td>

                <td class="text-tese text-center">空间说说    添加好友</td>
                <td class="text-tese text-center">全名K 歌    Q B任务</td>

            </tr>
            <tr>
                <td class="text-danger text-center">空间花藤    视频签到</td>
                <td class="text-danger text-center">连续登录    发小世界</td>

                <td class="text-danger text-center">待更新</td>
            </tr>
            <tr><td class="text-center" style="color: #BA55D3;">视频任务    乐斗签到</td>
                <td class="text-center" style="color: #BA55D3;">听歌加速</td>

                <td class="text-center" style="color: #BA55D3;">待更新</td>
            </tr></tbody></table>
            </div>
        </div>
        </div>
        </main>
            <div class="bg-body-extra-light block block-rounded">
                <div class="content content-full">
                <div class="position-relative">
                <h2 class="fw-bold text-center mb-2"> TA们正在使用  <meta name="keywords" content="<?php echo $dg['keywords']?>">

                <h3 class="h4 fw-medium text-muted text-center mb-5">享受最优质的功能 最极致的售后服务</h3>
            </div>
        <div class="row">
                            <div class="col-md-6 col-xl-3">
        <a class="block block-rounded block-transparent text-center bg-image" style="background-image: url('static/image/photo2.jpeg');">
        <div class="block-content block-content-full">
        <img class="img-avatar img-touxian avatar" src="https://q2.qlogo.cn/headimg_dl?dst_uin=1614101&spec=100" alt="用户">
        </div>
        <div class="block-content block-content-full block-content-sm bg-black-50">
            <div class="fw-semibold text-white mb-1">【Aeads】</div>
            <div class="fs-sm text-white-75"><i class="fa fa-rocket fa-1x text-ys-333 mb-1"></i>
            至尊用户</div><span class="text-zhzt">账号状态：</span><span class="fw-semibold fs-sm text-elegance">正常</span>

        </div></a>
		
       </div>
                            <div class="col-md-6 col-xl-3">
        <a class="block block-rounded block-transparent text-center bg-image" style="background-image: url('static/image/photo2.jpeg');">
        <div class="block-content block-content-full">
        <img class="img-avatar img-touxian avatar" src="https://q2.qlogo.cn/headimg_dl?dst_uin=7354000&spec=100" alt="用户">
        </div>
        <div class="block-content block-content-full block-content-sm bg-black-50">
            <div class="fw-semibold text-white mb-1">【恩次】</div>
            <div class="fs-sm text-white-75"><i class="fa fa-rocket fa-1x text-ys-333 mb-1"></i>
            至尊用户</div><span class="text-zhzt">账号状态：</span><span class="fw-semibold fs-sm text-elegance">正常</span>

        </div></a>
       </div>
                            <div class="col-md-6 col-xl-3">
        <a class="block block-rounded block-transparent text-center bg-image" style="background-image: url('static/image/photo2.jpeg');">
        <div class="block-content block-content-full">
        <img class="img-avatar img-touxian avatar" src="https://q2.qlogo.cn/headimg_dl?dst_uin=626547585&spec=100" alt="用户">
        </div>
        <div class="block-content block-content-full block-content-sm bg-black-50">
            <div class="fw-semibold text-white mb-1">【XD】</div>
            <div class="fs-sm text-white-75"><i class="fa fa-rocket fa-1x text-ys-333 mb-1"></i>
            至尊用户</div><span class="text-zhzt">账号状态：</span><span class="fw-semibold fs-sm text-elegance">正常</span>

        </div></a>
       </div>
                            <div class="col-md-6 col-xl-3">
        <a class="block block-rounded block-transparent text-center bg-image" style="background-image: url('static/image/photo2.jpeg');">
        <div class="block-content block-content-full">
        <img class="img-avatar img-touxian avatar" src="https://q2.qlogo.cn/headimg_dl?dst_uin=3154258082&spec=100" alt="用户">
        </div>
        <div class="block-content block-content-full block-content-sm bg-black-50">
            <div class="fw-semibold text-white mb-1">【叶子】</div>
            <div class="fs-sm text-white-75"><i class="fa fa-rocket fa-1x text-ys-333 mb-1"></i>
            至尊用户</div><span class="text-zhzt">账号状态：</span><span class="fw-semibold fs-sm text-elegance">正常</span>

        </div></a>
       </div>
                       </div>
    </div>
    </div>
       <div class="6267bcecc1967 bg-image" id="#about" style="background-image: url('https://jisu.315sq.cn/static/template/index/lmao/img/background.jpeg');">
        <div class="6267bcecc196b bg-black-75">
            <div class="6267bcecc196f content content-top text-center">
                <div class="6267bcecc1973 py-7">
                    <h1 class="6267bcecc1976 fw-bold text-white mb-2">平台用户<font color="DC143C"><?php echo $zhuceyh?></font>个</h1>
                    <h2 class="6267bcecc197a h4 fw-normal text-white-75">我们正在为<font color="BA55D3"><?php echo $dgqqsl?></font>个挂机QQ提供服务</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="6267bcecc197e bg-body-light">
        <div class="6267bcecc198b content content-full">
            <div class="6267bcecc198f py-5 text-center">
                <h3 class="fw-bold mb-2">坚持自己梦想</h3>
				<h4 class="fw-normal text-muted mb-4" id="hitokoto">:ID 获取中... </h4>
                

                <a class="btn btn-alt-primary text-muted" href="/index.php?mod=login">加入我们</a>
            </div>
        </div>
 
 <footer class="bg-body-extra-light block-rounded" id="page-footer">
    <div class="content content-full">
        <div class="row g-0 fs-sm border-top pt-3">
            <div class="col-sm-6 order-sm-2 py-1 text-center text-sm-end">
                © <span data-toggle="year-copy"></span> <a class="fw-semibold text" href="/index.php?mod=login" target="_blank">极速云代挂平台（新系统）
                          </div>
                        </a>
                    </li>
                <div class="col-sm-6 order-sm-1 py-1 text-center text-sm-start">
                <a href="//beian.miit.gov.cn/" target="_blank" class="text fw-semibold"></a>
               </div>
           </div>
       </div>
    </footer>
     <script src="static/js/codebase.app.min-5.0.js"></script>
     <script src="static/js/jquery-3.6.1.min.js"></script>
     <script src="static/js/jquery.gradientify.min.js"></script>
     <script src="static/js/index.js"></script>
     <script src="static/js/sweetalert.min.js"></script>
<script>

    swal('本站状态:稳定运行中','\n\n 所有挂机任务24小时自动处理中，欢迎使用！','success'); function AddFavorite(title, url) {
        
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
</body>
</html>