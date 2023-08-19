<?php $__env->startSection('content'); ?>
  <style type="text/css">
    .div-video {
      position: relative;
      z-index: 1;
      height: 150px;
      overflow: hidden;
    }
    a{color: black;}
    .valError {margin-top:0px;}
  </style>
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper">
      <div class="container">
        <div class="row">
          <div class="col-6">
            <h2 class="box-title">Recipes</h2>
          </div>
          <div class="col-6">
            <a href="<?php echo e(route('user.userAddRecipes')); ?>" class="btn btn-default message-btn" id="<?php echo e($user_id); ?>"><img src="<?php echo e(asset('frontend/images/plus-icon.png')); ?>" alt="" class="img-fluid email-icon ">Add Recipe</a>
          </div>
        </div>
        <div class="row align-items-center">
          <?php if( count( $user_recipes ) > 0 ): ?>
            <?php $i=0; ?>
            <?php foreach( $user_recipes as $key => $value ): ?>
              <?php $i++;
                $recipe_id=Crypt::encrypt( $value['id']);
              ?>
              <div class="col-md-3 col-sm-6 pr-1 pl-1 text-center mt-3">
                <div class="div-video">
                  <a href="<?php echo e(route('user.viewRecipe',['id'=>$recipe_id])); ?>"><img <?php if($value['feature_image']): ?> src="<?php echo e($value['feature_image']); ?>"  <?php else: ?> src="<?php echo e(asset('/images/live_stream.jpg')); ?>" <?php endif; ?> width="265"></a>
                </div>
                <a href="<?php echo e(route('user.viewRecipe',['id'=>$recipe_id])); ?>"><h4 class="sml-ttl"><?php echo e(ucWords( $value['title'] )); ?></h4></a>
                <a href="<?php echo e(route('user.viewRecipe',['id'=>$recipe_id])); ?>"><h6><?php echo e(ucWords( getOccupation($value['category_id']) )); ?></h6></a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-md-12">
              <div class="alert alert-danger mt-20"><strong>No Recipes Uploaded!</strong></div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <!-- / inner page content -->
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('common/plugins/timepicki/css/timepicki.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('frontend/js/moment.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/fullcalendar.min.js')); ?>"></script>
  <script src="<?php echo e(asset('common/plugins/timepicki/js/timepicki.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>