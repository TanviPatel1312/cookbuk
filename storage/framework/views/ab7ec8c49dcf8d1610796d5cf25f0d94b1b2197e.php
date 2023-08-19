<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">Settings <span class="title-gradient"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.profile')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/setting-img-1.png')); ?>" alt="" class="img-fluid">
              <span><?php echo e(tr('view_profile')); ?></span>
            </a>
          </div>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.group_session.subscriber.myBookings')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/my-bookings-icon.png')); ?>" alt="" class="img-fluid">
              <span>My Bookings</span>
            </a>
          </div>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.stripe.connect.page')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/strip-connect-icon.png')); ?>" alt="" class="img-fluid">
              <span>Stripe Connect</span>
            </a>
          </div>
          <?php /* ?>
          <div class="col-lg-3 col-md-4">
            <a href="{{ route('user.subscription.payperminute') }}" class="single-setting-option">
              <img src="{{ asset('frontend/images/setting-img-2.png') }}" alt="" class="img-fluid">
              <span>AMOUNT SETUP</span>
            </a>
          </div>
          <?php */ ?>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.card.card_details')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/setting-img-3.png')); ?>" alt="" class="img-fluid">
              <span>CARDS</span>
            </a>
          </div>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.getpaid.history')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/setting-img-4.png')); ?>" alt="" class="img-fluid">
              <span>HISTORY</span>
            </a>
          </div>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.payment.history')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/setting-img-5.png')); ?>" alt="" class="img-fluid">
              <span>PAYMENTS</span>
            </a>
          </div>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.change.password')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/setting-img-6.png')); ?>" alt="" class="img-fluid">
              <span>CHANGE PASSWORD</span>
            </a>
          </div>
          <div class="col-lg-3 col-md-4">
            <a href="<?php echo e(route('user.logout')); ?>" class="single-setting-option">
              <img src="<?php echo e(asset('frontend/images/setting-img-7.png')); ?>" alt="" class="img-fluid">
              <span>LOGOUT</span>
            </a>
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