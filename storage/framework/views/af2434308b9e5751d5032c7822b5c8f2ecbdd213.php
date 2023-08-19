<?php $__env->startSection('content'); ?>


<div class="video-block section-padding">
<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6><?php echo e(tr('change_password')); ?></h6>
        </div>
     </div>
     <div class="col-md-12">
         <div class="sign-up login-page" style="display:block; margin:0px auto; max-width:400px"> 
                        <?php if(Setting::get('admin_delete_control') == 1): ?>

                        <form class="signup-form login-form change-pass" method="post" action="#">

                        <?php else: ?>

                        <form class="signup-form login-form change-pass" method="post" action="<?php echo e(route('user.profile.password')); ?>">

                        <?php endif; ?>

                            <div class="form-group">
                                <label for="old_password"><?php echo e(tr('old_password')); ?></label>
                                <input type="password" required name="old_password" class="form-control" id="old_password" placeholder="<?php echo e(tr('old_password')); ?>">
                            </div>

                            <div class="form-group">
                                <label for="new_password"><?php echo e(tr('new_password')); ?></label>
                                <input type="password" required name="password" class="form-control" id="password" placeholder="<?php echo e(tr('new_password')); ?>">
                            </div>

                            <div class="form-group">
                                <label for="confirm_password"><?php echo e(tr('confirm_password')); ?></label>
                                <input type="password" required name="password_confirmation" class="form-control" id="password_confirmation" placeholder="<?php echo e(tr('confirm_password')); ?>">
                            </div>

                            <div class="change-pwd">

                                <?php if(Setting::get('admin_delete_control') == 1): ?>
                                    <button type="button" disabled class="btn btn-primary" style="cursor: disabled" title="Admin disabled the option"><?php echo e(tr('submit')); ?></button>
                                    <button type="reset" class="btn btn-success signup-submit"><?php echo e(tr('reset')); ?></button>
                                <?php else: ?>

                                    <button type="submit" class="btn btn-primary"><?php echo e(tr('submit')); ?></button>
                                    <button type="reset" class="btn btn-success signup-submit"><?php echo e(tr('reset')); ?></button>
                                <?php endif; ?>

                            </div>  
                                        
                        </form>
                    </div>
     </div>
  </div>
</div>














 

<?php $__env->stopSection(); ?>



<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

<script>

    $(document).ready(function () {
     

        $('.change-pass').validate({
            debug: false,
       
            rules: {

                old_password: {
                        required: true,
                    },
                    password: {
                        required: true,
                        minlength: 6
                    },
                    password_confirmation: {
                        required: true,
                        minlength: 6,
                        equalTo: "#password"
                    }

            },
            messages: {

                old_password: {
                     
                    },
                    password: {
                   
                        minlength: "Please enter atleast 8 digit."
                    },
                    password_confirmation: {
                      
                        minlength: "Password must be at least 6 characters long.",
                        equalTo: "Confirm password does not match to password."

                    },
               
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.appendTo(element.parent()).addClass('text-danger');
            },
            submitHandler: function (e) {
                return true;
            },
           
         
        })


    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>