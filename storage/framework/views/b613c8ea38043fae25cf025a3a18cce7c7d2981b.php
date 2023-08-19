<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        
        <div class="col-md-9">
          <h2 class="box-title">Stripe Connect Account</h2>
          <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

          <form name="connect-form" id="connect-form" method="POST">
            <label class="form-label">User Name <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input type="text" name="name" id="name" class="form-control border-0" placeholder="User Name" value="<?php echo e(Auth::user()->name); ?>">
            </div>
            <div id="div-name"></div>

            <div class="row">

              <div class="col-md-6">
                <label class="form-label">Email <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="email" name="email" id="email" readonly class="form-control border-0" placeholder="Email" value="<?php echo e(Auth::user()->email); ?>">
                </div>
                <div id="div-email"></div>
              </div>
              
              <div class="col-md-6">
                <label class="form-label">Country <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>                         
                  </div>
                  <select readonly name="country" id="country" class="form-control custom-select border-0" autocomplete="off" >
                    <option disabled>Select Country</option>
                    <?php foreach( $countries as $key => $value ): ?>
                    <option <?php if( $value['id'] == Auth::user()->country ) { echo "Selected"; } ?> value="<?php echo e($value['id']); ?>"><?php echo e(ucfirst( $value['name'] )); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div id="div-country"></div>
              </div>

            </div>
            <div class="text-center mt-4 mb-4">
              <?php if( empty( $account )  ): ?>
                <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Submit</button>
              <?php endif; ?>
              <?php if( !empty( $account ) && $account['payouts_enabled'] == '' && count( $account['requirements']['currently_due'] ) == 1 ): ?>
                <a href="<?php echo e(route('user.stripe.connect.external_account')); ?>" class="btn btn-default big-btn black-btn min-wid-btn">Add Bank Details</a>
              <?php endif; ?>
              <?php if( !empty( $account ) && count( $account['requirements']['currently_due'] ) > 0 ): ?>
                <a id="update-kyc" href="javascript:void(0)" class="btn btn-default big-btn black-btn min-wid-btn">Update KYC</a>
              <?php endif; ?>

              <?php if( !empty( $account ) && $account['payouts_enabled'] == 1 ): ?>
                Your KYC is completed
              <?php endif; ?>
            </div>
          </form>

          <!-- DELETE STRIPE CONNECT ACCOUNT -->
          <?php /* ?>
          <form name="connect-delete" id="connect-delete" method="POST">
            <label class="form-label">Connect Id <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/user-icon.png') }}" alt="" class="img-fluid"></span>
              </div>
              <input required type="text" name="acc_id" id="acc_id" class="form-control border-0" value="{{ Auth::user()->stripeAccountId }}" >
            </div>
            <div id="div-acc_id"></div>

            <div class="text-center mt-5 mb-4">
              <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Delete</button>
            </div>
          </form>
          <?php */ ?>
        </div>

      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">

  $(document).ready( function() {

    $('#country').select2();

    /* Form validation edit profile */
    $("#connect-form").validate({
      errorClass: "valError",
      rules: {
        name: {
          required: true
        },
        email: {
          required: true,
          email: true
        },
        country: {
          required: true
        }
      },
      messages: {
        name: {
          required: "Name is required!"
        },
        email: {
          required: "Email is required!"
        },
        country: {
          required: "Country is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "name" ) {
          error.insertAfter( "#div-name" );
        } else if( element.attr("name") == "email" ) {
          error.insertAfter( "#div-email" );
        } else if( element.attr("name") == "dob" ) {
          error.insertAfter( "#div-dob" );
        } else if( element.attr("name") == "country" ) {
          error.insertAfter( "#div-country" );
        } else if( element.attr("name") == "state" ) {
          error.insertAfter( "#div-state" );
        } else if( element.attr("name") == "occupation" ) {
          error.insertAfter( "#div-occupation" );
        } else if( element.attr("name") == "city" ) {
          error.insertAfter( "#div-city" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit update profile form */
    $(document).on( 'submit', '#connect-form', function(e) {
      e.preventDefault();
      if( $(this).valid() )
      {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.stripe.connect.create')); ?>",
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
              window.location.href = resp.redirect_url;
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }
      
    });

    $("#connect-delete").validate({
      errorClass: "valError",
      rules: {
        acc_id: {
          required: true
        }
      },
      messages: {
        acc_id: {
          required: "Account id is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "acc_id" ) {
          error.insertAfter( "#div-acc_id" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit delete connect account form */
    $(document).on( 'submit', '#connect-delete', function(e) {
      e.preventDefault();
      if( $(this).valid() )
      {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.stripe.delete.account')); ?>",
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
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }      
    });

    /* Submit update kyc request */
    $(document).on( 'click', '#update-kyc', function(e) {
      e.preventDefault();
      $.ajax({
        type: "GET",
        url: "<?php echo e(route('user.stripe.connect.update_kyc')); ?>",
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          if( resp.error == false ) {
            toastr.success( resp.message );
            window.location.href = resp.redirect_url;
          } else {
            toastr.error( resp.message );
          }
        },
        beforeSend: function () {
          $("#update-kyc").addClass( 'inactiveLink' );
        },
        complete: function () {
          $("#update-kyc").removeClass( 'inactiveLink' );
        }
      });     
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>