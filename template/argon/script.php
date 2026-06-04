<?php
if (!defined('IN_PAGE')){
    header("Status: 403 Forbidden");
    exit('<B>403 Forbidden</B>');
}
?>

<?php
    if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
        
    }else{
        ?>
        <div id="preloader" style="display:none">
            <div id="loader"></div>
        </div>
        <?php
    }
?>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 2px solid hsl(231deg 71% 63%);">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="gbtcc">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                ...
            </div>
<!--            <div class="modal-footer" id="modal-footer">-->
<!---->
<!--            </div>-->
        </div>
    </div>
</div>
<script src="../../assets/argon/vendor/jquery/dist/jquery.min.js"></script>
<script src="../../assets/js/pjax.js"></script>
<script src="../../assets/js/jquery.qrcode.min.js"></script>
<script src="../../assets/argon/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/argon/vendor/js-cookie/js.cookie.js"></script>
<script src="../../assets/argon/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
<script src="../../assets/argon/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
<script src="../../assets/argon/vendor/chart.js/dist/Chart.min.js"></script>
<script src="../../assets/argon/vendor/chart.js/dist/Chart.extension.js"></script>
<script src="../../assets/argon/vendor/jvectormap-next/jquery-jvectormap.min.js"></script>
<script src="../../assets/argon/js/vendor/jvectormap/jquery-jvectormap-world-mill.js"></script>
<script src="../../assets/argon/js/argon.js?v=1.2.1"></script>
<script src="../../assets/argon/vendor/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="../../assets/argon/vendor/bootstrap-notify/bootstrap-notify.min.js"></script>
<script src="../../assets/argon/js/notify.js"></script>
<script src="../../assets/js/gt4.js"></script>
<script src="../../assets/argon/js/m.js"></script>
<script src="../../assets/argon/js/captcha.js"></script>

<script>
    $(document).pjax('a', '#panel');
    $(document).on("pjax:timeout", function(event) {
        event.preventDefault();
    });
    $(document).on('pjax:send', function() {
        //$("#preloader").css("display", "block");
        $("#preloader").show();
    });
    $(document).on('pjax:complete', function() {
        //$("#preloader").css("display", "none");
        $("#preloader").hide();
        <?php
        if(strpos($_SERVER['HTTP_USER_AGENT'],'Mobile')!==false){
            ?>
        $('.sidenav-toggler').removeClass('active');
        $('.sidenav-toggler').data('action', 'sidenav-pin');
        $('body').removeClass('g-sidenav-pinned').addClass('g-sidenav-hidden');
        $('body').find('.backdrop').remove();
        Cookies.set('sidenav-state', 'unpinned');
            <?php
        }
        ?>
    });
</script>