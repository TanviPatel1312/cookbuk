<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <?php echo $__env->make( 'frontend.include.css' , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <title>Money for minutes</title>
</head>

<body class="bg-color">
  <?php
    if( config('mail.username') &&  config('mail.password')) {
      $disabled = false;
    } else {
      $disabled = true;
    }
  ?>
  <section class="login-wrapper">        
    <div class="container ">
      <form id="forgotForm" name="forgotForm" method="post" >
        <div class="row justify-content-center">
          
          <div class="col-md-7">
            <div class="text-center">
              <a href="#"><img src="<?php echo e(asset('frontend/images/logo-big.png')); ?>" alt="" class="img-fluid"></a>
              <h1 class="login-title mt-80 mb-5"><?php echo e(tr('forgot_password')); ?></h1>                        
            </div>
            <?php if($disabled): ?>
              <p><?php echo e(tr('forgot_password_note')); ?></p>
            <?php endif; ?>

            <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

            <label class="form-label">Email</label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-3.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input name="email" id="email" type="text" class="form-control border-0" placeholder="Enter Your Address">
            </div>
            <div id="div-email"></div>

            <div class="text-center custome-margin">
              <?php if($disabled): ?>
                <button type="button" class="btn btn-default big-btn min-wid-btn" disabled><?php echo e(tr('submit')); ?></button>
              <?php else: ?>
                <button type="submit" class="btn btn-default big-btn min-wid-btn"><?php echo e(tr('submit')); ?></button>
              <?php endif; ?>
            </div>
            <div class="text-center mt-5">
              <p class="grey-color">Already Have an Account? <a href="<?php echo e(route('user.login.form')); ?>" class="purple-link">Login</a></p>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <?php echo $__env->make('frontend.include.js', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

  <script type="text/javascript">
    $(document).ready( function() {
      /* Form validation edit profile */
      $("#forgotForm").validate({
        errorClass: "valError",
        rules: {
          email: {
            required: true,
            email: true
          }
        },
        messages: {
          email: {
            required: "Email is required!",
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "email" ) {
            error.insertAfter( "#div-email" );
          } else {
            error.insertAfter( element );
          }
        }
      });

      /* Submit update profile form */
      $(document).on( 'submit', '#forgotForm', function(e) {
        e.preventDefault();

        var url = "<?php echo e($disabled ? '' : route('user.forgot.password')); ?>";

        if( $(this).valid() )
        {
          $.ajax({
            type: "POST",
            url: url,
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
</body>

</html>