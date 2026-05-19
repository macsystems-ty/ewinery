<style>
.swal2-container {
    z-index: 999999 !important;
}
.swal2-toast .swal2-title {
    font-size: 13px !important;
}
</style>
<!--=========================*
                    Footer
       *===========================-->
        <footer>
            <div class="footer-area">
                <p>© Copyright 2019. All right reserved. Template by Vizzstudio.</p>
            </div>
        </footer>
        <!--=========================*
                End Footer
       *===========================-->
    </div>
    <!--=========================*
            End Main Section
   *===========================-->
</div>
<!--=========================*
        End Page Content
*===========================-->


<!--=========================*
            Scripts
*===========================-->

<!-- bootstrap 4 js -->
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- Owl Carousel Js -->
<script src="js/owl.carousel.min.js"></script>
<!-- Metis Menu Js -->
<script src="js/metisMenu.min.js"></script>
<!-- SlimScroll Js -->
<script src="js/jquery.slimscroll.min.js"></script>
<!-- Slick Nav -->
<script src="js/jquery.slicknav.min.js"></script>
<!-- start amchart js -->
<script src="vendors/am-charts/am4/core.js"></script>
<script src="vendors/am-charts/am4/charts.js"></script>
<script src="vendors/am-charts/am4/animated.js"></script>
<!-- flot chart -->
<script src="vendors/flot/jquery.flot.min.js"></script>
<script src="vendors/flot/jquery.flot.pie.js"></script>
<script src="vendors/flot/jquery.flot.resize.min.js"></script>

<!--Morris Chart-->
<script src="vendors/charts/morris-bundle/raphael.min.js"></script>
<script src="vendors/charts/morris-bundle/morris.js"></script>

<!--Chart Js-->
<script src="vendors/charts/charts-bundle/Chart.bundle.js"></script>

<!--Apex Chart-->
<script src="vendors/apex/js/apexcharts.min.js"></script>

<!--EChart-->
<script src="vendors/charts/echarts/echarts-en.min.js"></script>

<!--Home Script-->
<script src="js/home.js"></script>

<!--Perfect Scrollbar-->
<script src="js/perfect-scrollbar.min.js"></script>
<!-- Main Js -->
<script src="js/main.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Summernote -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.js"></script>

<!-- Select 2 -->
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

$(document).ready(function(){

    /*
    |--------------------------------------------------------------------------
    | SWEETALERT TOAST
    |--------------------------------------------------------------------------
    */

    const Toast = Swal.mixin({

        toast: true,

        position: 'top-end',

        showConfirmButton: false,

        timer: 3000,

        timerProgressBar: true,

        didOpen: (toast) => {

            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;

        }

    });

    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    <?php if(isset($_SESSION['success'])): ?>

        Toast.fire({

            icon: 'success',

            title: '<?php echo $_SESSION['success']; ?>'

        });

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    /*
    |--------------------------------------------------------------------------
    | ERROR MESSAGE
    |--------------------------------------------------------------------------
    */

    <?php if(isset($_SESSION['error'])): ?>

        Toast.fire({

            icon: 'error',

            title: '<?php echo $_SESSION['error']; ?>'

        });

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

});

</script>
</body>

<!-- Mirrored from rtsolutz.com/raven/demo-gelr/gelr-html/index3.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 07 Sep 2025 07:46:36 GMT -->
</html>
