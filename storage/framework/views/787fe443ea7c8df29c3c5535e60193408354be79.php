<!Doctype html>
<html class="no-js" lang="">
<head>
  <meta charset="utf-8">
  <title><?php echo $__env->yieldContent('title'); ?></title>  
  <meta name="robots" content="noindex">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <meta name="description" content="">

  <link rel="shortcut icon" href=" <?php if(Setting::get('site_icon')): ?> <?php echo e(Setting::get('site_icon')); ?> <?php else: ?> <?php echo e(asset('favicon.png')); ?> <?php endif; ?>">

  <link rel="stylesheet" href="<?php echo e(asset('admin-css/bootstrap/css/bootstrap.min.css')); ?>">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">

  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">

  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/jvectormap/jquery-jvectormap-1.2.2.css')); ?>">

  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.css')); ?>">

  <?php echo $__env->yieldContent('mid-styles'); ?>

  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/select2/select2.min.css')); ?>">

  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(asset('admin-css/dist/css/AdminLTE.min.css')); ?>">

  <link rel="stylesheet" href="<?php echo e(asset('admin-css/dist/css/skins/_all-skins.min.css')); ?>">

  <link rel="stylesheet" href="<?php echo e(asset('admin-css/dist/css/custom.css')); ?>">

  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datepicker/datepicker3.css')); ?>">
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css"> -->

  <link rel="stylesheet" href="<?php echo e(asset('common/css/custom.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">

  <?php echo $__env->yieldContent('styles'); ?>

  <style>
    .popover {max-width: 500px;}
    .popover-content {padding: 10px 5px;}
    .popover-list li{margin-bottom: 5px;}
  </style>

  <?php echo Setting::get('header_scripts') ?>

  <style>
    .example-note {color: gray;margin: 5px 0px;}
  </style>

</head>
<body class="hold-transition skin-blue sidebar-mini">

  <div class="wrapper">

    <?php echo $__env->make('layouts.admin.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

    <?php echo $__env->make('layouts.admin.nav', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1><?php echo $__env->yieldContent('content-header'); ?><small><?php echo $__env->yieldContent('content-sub-header'); ?></small></h1>
        <ol class="breadcrumb"><?php echo $__env->yieldContent('breadcrumb'); ?></ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <?php echo $__env->yieldContent('content'); ?>
      </section>

    </div>
  </div>


  <!-- jQuery 2.2.0 -->
  <script src="<?php echo e(asset('admin-css/plugins/jQuery/jQuery-2.2.0.min.js')); ?>"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="<?php echo e(asset('admin-css/bootstrap/js/bootstrap.min.js')); ?>"></script>
  <?php echo $__env->yieldPushContent('new-scripts'); ?>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>

  <script src="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.min.js')); ?>"></script>

  <!-- Select2 -->
  <script src="<?php echo e(asset('admin-css/plugins/select2/select2.full.min.js')); ?>"></script>
  <!-- InputMask -->
  <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.js')); ?>"></script>
  <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.date.extensions.js')); ?>"></script>

  <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.extensions.js')); ?>"></script>

  <!-- SlimScroll -->
  <script src="<?php echo e(asset('admin-css/plugins/slimScroll/jquery.slimscroll.min.js')); ?>"></script>
  <!-- FastClick -->
  <script src="<?php echo e(asset('admin-css/plugins/fastclick/fastclick.js')); ?>"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo e(asset('admin-css/dist/js/app.min.js')); ?>"></script>

  <!-- jvectormap -->
  <script src="<?php echo e(asset('admin-css/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js')); ?>"></script>

  <script src="<?php echo e(asset('admin-css/plugins/jvectormap/jquery-jvectormap-world-mill-en.js')); ?>"></script>

  <script src="<?php echo e(asset('admin-css/plugins/chartjs/Chart.min.js')); ?>"></script>

  <script src = "<?php echo e(asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')); ?>"></script>

  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
  <!-- <script src="<?php echo e(asset('admin-css/dist/js/pages/dashboard2.js')); ?>"></script> -->

  <script src="<?php echo e(asset('admin-css/dist/js/demo.js')); ?>"></script>
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.js" integrity="sha512-XVz1P4Cymt04puwm5OITPm5gylyyj5vkahvf64T8xlt/ybeTpz4oHqJVIeDtDoF5kSrXMOUmdYewE4JS/4RWAA==" crossorigin="anonymous"></script> -->
  <script src="<?php echo e(asset('common/js/sweetalert.js')); ?>"></script>
  <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
  <!-- page script -->
  <script>

    $(document).ready(function(){
      $('#help-popover').popover({
        html : true, 
        content: function() {
          return $('#help-content').html();
        } 
      });  
    });

    $(function () {
      $("#example1").DataTable();
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false
      });
    });
  </script>

  <?php echo $__env->yieldContent('scripts'); ?>

  <script type="text/javascript">

    $(document).ready(function() {
      $('#expiry_date').datepicker({
        autoclose:true,
        format : 'dd-mm-yyyy',
        startDate: 'today',
      });
    });

  </script>

  <script type="text/javascript">

    $(function () {
      //Initialize Select2 Elements
      $(".select2").select2();

      //Datemask dd/mm/yyyy
      $("#datemask").inputmask("dd:mm:yyyy", {"placeholder": "hh:mm:ss"});

      //Datemask2 mm/dd/yyyy
      // $("#datemask2").inputmask("hh:mm:ss", {"placeholder": "hh:mm:ss"});

      //Money Euro
      $("[data-mask]").inputmask();

      $(document).on('click', '.change-status', function (e) {
        var el = $(this);
        var url = el.data('url');
        var id = el.val();
        $.ajax({
          type: "POST",
          url: url,
          data: {
            id: id,
            status: el.prop("checked"),
          }
        }).always(function (respons) {
        }).done(function (respons) {
          swal("Success!",respons.message, "success")
        }).fail(function (respons) {
          swal("Error!","something went wrong please try again !","error")
        });
      });
    });


    <?php if(Session::has('message')): ?>
            toastr.options =
            {
              "closeButton" : true,
              "progressBar" : true,
            }
    toastr.success("<?php echo e(session('message')); ?>");
    <?php endif; ?>

            <?php if(Session::has('error')): ?>
            toastr.options =
            {
              "closeButton" : true,
              "progressBar" : true
            }
    toastr.error("<?php echo e(session('error')); ?>");
    <?php endif; ?>

            <?php if(Session::has('info')): ?>
            toastr.options =
            {
              "closeButton" : true,
              "progressBar" : true
            }
    toastr.info("<?php echo e(session('info')); ?>");
    <?php endif; ?>

            <?php if(Session::has('warning')): ?>
            toastr.options =
            {
              "closeButton" : true,
              "progressBar" : true
            }
    toastr.warning("<?php echo e(session('warning')); ?>");
    <?php endif; ?>
  </script>

  <?php echo Setting::get('body_scripts') ?>

</body>

</html>
