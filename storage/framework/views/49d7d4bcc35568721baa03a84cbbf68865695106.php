<?php $__env->startSection('content'); ?>
    <?php

        if( config('mail.username') &&  config('mail.password')) {

            $disabled = false;

        } else {

            $disabled = true;
        }

    ?>
 <section class="login-main-wrapper">
	  
	  
	  
	  
         <div class="container-fluid pl-0 pr-0">
            <div class="row no-gutters">
               <div class="col-md-5 p-5 bg-white full-height" style="margin:0px auto; padding-top:20px">
                  <div class="login-main-left" >
                     <div class="text-center mb-5 login-main-left-header pt-4">
                       
                        <a href="<?php echo e(route('user.dashboard')); ?>" class="">
                                <?php if(Setting::get('site_logo')): ?>
                                    <img src="<?php echo e(Setting::get('site_logo')); ?>" class="img-fluid">
                                <?php else: ?>
                                    <img src="<?php echo e(asset('logo.png')); ?>" class="img-fluid">
                                <?php endif; ?>
                            </a>
     					<h5 class="mt-3 mb-3"><?php echo e(tr('forgot_password')); ?></h5>
     </div>
     
     <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
     
     
     
     <form class="signup-form login-form" method="post" action="<?php echo e($disabled ? '' : route(
                'user.forgot.password')); ?>">
                     <?php echo csrf_field(); ?>


                     <?php if($disabled): ?>

                        <p><?php echo e(tr('forgot_password_note')); ?></p>    

                     <?php endif; ?>

                    <?php if($errors->has('email')): ?>
                        <div data-abide-error="" class="alert callout">
                            <p>
                                <i class="fa fa-exclamation-triangle"></i> 
                                <strong> 
                                    <?php if($errors->has('email')): ?> 
                                        <?php echo e($errors->first('email')); ?>

                                    <?php endif; ?>
                                </strong>
                            </p>
                        </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="exampleInputEmail1"><?php echo e(tr('email')); ?></label>
                        <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Your email">
                    </div>

                    <div class="change-pwd">    
                        <?php if($disabled): ?>
                        <button type="button" class="btn btn-outline-primary btn-block btn-lg signup-submit" disabled><?php echo e(tr('submit')); ?></button>
                        <?php else: ?>
                        <button type="submit" class="btn btn-outline-primary btn-block btn-lg signup-submit"><?php echo e(tr('submit')); ?></button>
                        <?php endif; ?>
                    </div>          
                    <p><?php echo e(tr('already_account')); ?> <a href="<?php echo e(route('user.login.form')); ?>"><?php echo e(tr('login')); ?></a></p>         
                </form>
     
     
     
      
         </div>
         
         		</div>
            </div>
         </div>
</section>
      
     
      
    

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.focused', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>