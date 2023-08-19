<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <?php echo $__env->make( 'frontend.include.css' , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <title><?php echo e(Setting::get('site_name')); ?></title>
</head>

<body class="bg-color">
  <section class="login-wrapper">

    <div class="container ">
      <div class="row justify-content-center">
        <div class="col-md-7">
          <div class="text-center">
            <a href="#"><img src="<?php echo e(asset('frontend/images/logo-big.png')); ?>" alt="" class="img-fluid"></a>
            <h1 class="login-title mt-80 mb-5">LOGIN</h1>                        
          </div>
          <form name="formLogin" id="formLogin" class="signup-form login-form" role="form" method="POST" >
            <?php /*<input type="hidden" name="timezone" value="" id="userTimezone">*/ ?>
            <label class="form-label">Current Timezone <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/timer-icon.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <select name="timezone" id="timezone" class="form-control custom-select border-0" autocomplete="off" required>
                <option value="">Select Timezone</option>
                <?php foreach( $timezones as $key => $value ): ?>
                  <option <?php if( $value['timezone'] == $userTimezone ) { echo "Selected"; } ?> value="<?php echo e($value['timezone']); ?>">(<?php echo e($value['utc']); ?>) <?php echo e($value['timezone']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div id="div-timezone"></div>
            <label class="form-label"><?php echo e(tr('email')); ?> <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-3.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input type="text" name="email" id="email" class="form-control border-0" placeholder="Enter Your Address">
            </div>
            <div id="div-email"></div>

            <label class="form-label">Password <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/lock-icon.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input type="password" name="password" id="password" class="form-control border-0" placeholder="Enter Password">
            </div>
            <div id="div-password"></div>

            <div class="text-center">
              <div class="forgot-link">
                <a href="<?php echo e(url('/password/reset')); ?>" class="forgot-pass-tag"><?php echo e(tr('forgot_password')); ?></a>  
              </div>
              <button type="submit" class="btn btn-default big-btn min-wid-btn">LOGIN</button>
            </div>
          </form>
          
          <?php if( ( config( 'services.facebook.client_id' ) && config( 'services.facebook.client_secret' ) )
            || ( config( 'services.twitter.client_id' ) && config( 'services.twitter.client_secret' ) )
            || ( config( 'services.google.client_id' ) && config( 'services.google.client_secret' ) ) ): ?>
            <div class="or-text"><span>Or</span></div>
            <div class="social-login-btns">
              <ul>
                <?php if( config( 'services.facebook.client_id' ) && config( 'services.facebook.client_secret' ) ): ?>
                  <li>
                    <form class="social-form form-horizontal" role="form" method="POST" action="<?php echo e(route('SocialLogin')); ?>">
                      <input type="hidden" value="facebook" name="provider" id="provider">
                      <button type="submit"><i class="fa fa-facebook"></i></button>
                    </form>
                  </li>
                <?php endif; ?>

                <?php if(config('services.google.client_id') && config('services.google.client_secret')): ?>
                  <li>
                    <form class="social-form form-horizontal" role="form" method="POST" action="<?php echo e(route('SocialLogin')); ?>">
                      <input type="hidden" value="google" name="provider" id="provider">
                      <button type="submit"><i class="fa fa-google"></i></button>
                    </form>
                  </li>
                <?php endif; ?>
              </ul>
            </div>
          <?php endif; ?>

          <div class="text-center mt-5">
            <p><?php echo e(tr('new_account')); ?><a href="<?php echo e(route( 'user.register.form' )); ?>" class="purple-link"> <?php echo e(tr('register')); ?></a></p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <?php echo $__env->make('frontend.include.js', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

  <script type="text/javascript">
    $(document).ready( function() {

      var dMin = new Date().getTimezoneOffset();
      var dtz = -(dMin/60);
      $("#userTimezone").val(jstz.determine().name());
      
      /* Form validation edit profile */
      $("#formLogin").validate({
        errorClass: "valError",
        rules: {
          email: {
            required: true,
            email: true
          },
          password: {
            required: true
          },
          timezone: {
            required: true
          }
        },
        messages: {
          email: {
            required: "Email is required!",
          },
          password: {
            required: "Password is required!"
          },
          timezone: {
            required: "Timezone is required!"
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "timezone" ) {
            error.insertAfter( "#div-timezone" );
          } else if( element.attr("name") == "email" ) {
            error.insertAfter( "#div-email" );
          } else if( element.attr("name") == "password" ) {
            error.insertAfter( "#div-password" );
          } else {
            error.insertAfter( element );
          }
        }
      });

      /* Submit update profile form */
      $(document).on( 'submit', '#formLogin', function(e) {
        e.preventDefault();
        if( $(this).valid() )
        {
          $.ajax({
            type: "POST",
            url: "<?php echo e(url('/login')); ?>",
            data: new FormData(this),
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function( resp )
            {
              if( resp.error == false ) {
                toastr.success( resp.message );
                window.location.href = "<?php echo e(route('user.dashboard')); ?>"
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