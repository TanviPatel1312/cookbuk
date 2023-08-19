
<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('common/js/lightgallery.js')); ?>"></script>
    <script src="<?php echo e(asset('common/plugins/fullcalendar/js/moment.min.js')); ?>"></script>
    <script src="<?php echo e(asset('common/plugins/fullcalendar/js/fullcalendar.min.js')); ?>"></script>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="<?php echo e(asset('admin-css/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
    <script src="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('common/css/lightgallery.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/user-card.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.css')); ?>">
    <link rel='stylesheet' type="text/css" href="<?php echo e(asset('common/plugins/fullcalendar/css/fullcalendar.min.css')); ?>"/>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/pagination.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div id="main-content">
        <!-- inner page content -->
        <section class="inner-page-wrap user-card-section" id="all-category">
            <div class="container custom-container" style="color: white;">
                <h2 class="section-title">All Countries <span class="title-gradient"></span></h2>
                <div class="row">
                    <?php foreach($countries as $country): ?>
                        <?php
                        $count_user=\App\User::where('country',$country['id'])->where('is_active','Yes')->count();
                        ?>
                        <div class="col-sm-6 col-md-4 col-lg-3 padding">
                            <a href="<?php echo e(url('country/'.$country['id'])); ?>" >
                                <span id="category-name"><?php echo e($country['name']); ?></span> <span id="category-count"><?php echo e($count_user); ?></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- / inner page content -->
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>