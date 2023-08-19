<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo e(Setting::get('site_name')); ?> | <?php echo $__env->yieldContent('title'); ?> </title>  
    <meta name="robots" content="noindex">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="<?php echo e(asset('admin-css/bootstrap/css/bootstrap.min.css')); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo e(asset('admin-css/bootstrap/css/ionicons.min.css')); ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo e(asset('admin-css/dist/css/AdminLTE.min.css')); ?>">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/iCheck/square/blue.css')); ?>">

    <link rel="shortcut icon" href="<?php if( Setting::get('site_icon')): ?> <?php echo e(Setting::get('site_icon')); ?> <?php else: ?> <?php echo e(asset('favicon.png')); ?> <?php endif; ?>">

</head>

<body class="hold-transition login-page">

    <div class="row">

        <div class="col-lg-12 col-md-12 col-sm-6 col-xs-6">

            <div class="col-lg-7 col-lg-offset-2">

            <div class="box box-primary" style="margin-top: 10px">

                <div class="box-header with-border">

                    <h2 class="pull-left"><?php if($about): ?> <?php echo e($about->heading); ?> <?php else: ?> <?php echo e(tr('about')); ?> <?php endif; ?></h2>

                    <img class="adm-log-logo pull-right" style="width:20%;height:auto" src="<?php if(Setting::get('site_logo')): ?> <?php echo e(Setting::get('site_logo')); ?> <?php else: ?> <?php echo e(asset('logo.png')); ?> <?php endif; ?>"/></a>
                
                </div>

                <div class="box-body">

                    <div class="col-md-12">

                    <?php if($about): ?> <?php echo $about->description; ?> <?php else: ?> <?php echo e(tr('about')); ?> <?php endif; ?>

                    </div>

                
                </div>

                <div class="box-footer">

                    <a href="<?php echo e(url('/')); ?>" class="btn btn-success pull-right"> <i class="fa fa-arrow-left"></i> <?php echo e(tr('go_home')); ?> </a>
                
                </div>
                
            </div>

                        
        </div>

    </div>

    <!-- jQuery 2.2.0 -->
    <script src="<?php echo e(asset('admin-css/plugins/jQuery/jQuery-2.2.0.min.js')); ?>"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="<?php echo e(asset('admin-css/bootstrap/js/bootstrap.min.js')); ?>"></script>
    <!-- iCheck -->
    <script src="<?php echo e(asset('admin-css/plugins/iCheck/icheck.min.js')); ?>"></script>

</body>

</html>

    