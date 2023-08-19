<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
          <div class="black-box">
            <h2 class="box-title">CHANGE PASSWORD</h2>
            <?php if(Setting::get('admin_delete_control') == 1): ?>
              <form class="change-pass" method="post" action="#">
            <?php else: ?>
              <form class="change-pass" method="post" name="formChangePassword" id="formChangePassword">
            <?php endif; ?>
              
              <label class="form-label"><?php echo e(tr('old_password')); ?> <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/lock-icon.png')); ?>" alt="" class="img-fluid"></span>
                </div>
                <input type="password" name="old_password" id="old_password" class="form-control border-0" placeholder="<?php echo e(tr('old_password')); ?>">
              </div>
              <div id="div-old_password"></div>

              <label class="form-label"><?php echo e(tr('new_password')); ?> <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/lock-icon.png')); ?>" alt="" class="img-fluid"></span>
                </div>
                <input type="password" name="password" id="password" class="form-control border-0" placeholder="<?php echo e(tr('new_password')); ?>">
              </div>
              <div id="div-password"></div>

              <label class="form-label"><?php echo e(tr('confirm_password')); ?> <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/lock-icon.png')); ?>" alt="" class="img-fluid"></span>
                </div>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-0" placeholder="<?php echo e(tr('confirm_password')); ?>">
              </div>
              <div id="div-password_confirmation"></div>

              <div class="text-center mt-5 mb-4">
                <?php if(Setting::get('admin_delete_control') == 1): ?>
                  <button disabled style="cursor: disabled" title="Admin disabled the option" type="submit" class="btn btn-default big-btn min-wid-btn mr-3"><?php echo e(tr('submit')); ?></button>
                <?php else: ?>
                  <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3"><?php echo e(tr('submit')); ?></button>
                <?php endif; ?>
                <button type="reset" class="btn btn-default big-btn black-btn min-wid-btn"><?php echo e(tr('reset')); ?></a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  $(document).ready( function() {

    /* Form validation edit profile */
      $("#formChangePassword").validate({
        errorClass: "valError",
        rules: {
          old_password: {
            required: true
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
            required: "Old password is required!",
          },
          password: {
            required: "Password is required!",
            minlength: "Please enter atleast 6 characters."
          },
          password_confirmation: {
            required: "Confirm password is required!",
            minlength: "Please enter atleast 6 characters.",
            equalTo: "Password did not matched!"
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "old_password" ) {
            error.insertAfter( "#div-old_password" );
          } else if( element.attr("name") == "password" ) {
            error.insertAfter( "#div-password" );
          } else if( element.attr("name") == "password_confirmation" ) {
            error.insertAfter( "#div-password_confirmation" );
          } else {
            error.insertAfter( element );
          }
        }
      });

      /* Submit update profile form */
      $(document).on( 'submit', '#formChangePassword', function(e) {
        e.preventDefault();
        if( $(this).valid() )
        {
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.profile.password')); ?>",
            data: new FormData(this),
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function( resp )
            {
              console.log( resp );
              if( resp.error == false ) {
                toastr.success( resp.message );
                window.location.href = "<?php echo e(url('/')); ?>"
              } else {
                toastr.error( resp.message );
              }
            }
          });
        }
        
      });
    
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>