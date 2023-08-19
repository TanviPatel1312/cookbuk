<?php $__env->startSection('content'); ?>

    

<div class="video-block section-padding">
<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> <?php if($model): ?> <?php echo e($model->heading); ?> <?php else: ?> <?php echo e(tr('model')); ?> <?php endif; ?></h6>
        </div>
     </div>
     <div class="col-md-12">
        <?php if($model): ?> <?php echo $model->description; ?> <?php else: ?> <?php echo e(tr('model')); ?> <?php endif; ?>
     </div>
  </div>
</div>
            
                                
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>