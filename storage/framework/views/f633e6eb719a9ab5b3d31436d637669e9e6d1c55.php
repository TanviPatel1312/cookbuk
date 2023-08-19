<!-- Bootstrap CSS -->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">
<!-- custom CSS -->
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/font-awesome.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/jquery.mCustomScrollbar.css')); ?>">
<link rel="icon" type="image/png" href="<?php echo e(Setting::get( 'site_icon', asset( 'favicon.png' ) )); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/jcarousel.responsive.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/fullcalendar.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/datepicker.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/default.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/media.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/custom.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/css/custom.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/select2/select2.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('frontend/css/extras.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/plugins/timepicki/css/timepicki.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/css/freshslider.min.css')); ?>">
<?php echo $__env->yieldPushContent('styles'); ?>