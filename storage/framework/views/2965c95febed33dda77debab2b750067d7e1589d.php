<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        
        <div class="col-md-9">
          <h2 class="box-title">Add Bank Account</h2>
          <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

          <form name="external-account-form" id="external-account-form" method="POST">
            <input type="hidden" name="country" id="country" value="US" >
            <input type="hidden" name="currency" id="currency" value="usd" >

            <div class="row">

              <div class="col-md-6">
                <label class="form-label">Account Holder Name <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="text" name="account_holder_name" id="account_holder_name" class="form-control border-0" placeholder="Account Holder Name" value="Jenny Rosen" >
                </div>
                <div id="div-account_holder_name"></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Account Holder Type <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="text" class="form-control border-0" readonly name="account_holder_type" id="account_holder_type" value="individual" >
                </div>
                <div id="div-account_holder_type"></div>
              </div>

            </div>

            <div class="row">

              <div class="col-md-6">
                <label class="form-label">Account Number <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="text" name="account_number" id="account_number" class="form-control border-0" placeholder="Account Number" value="000123456789">
                </div>
                <div id="div-account_number"></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Routing Number <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="text" name="routing_number" id="routing_number" class="form-control border-0" placeholder="Routing Number" value="110000000">
                </div>
                <div id="div-routing_number"></div>
              </div>

            </div>

            <div class="text-center mt-5 mb-4">
              <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Submit</button>
              <?php if( $account['payouts_enabled'] == '' ): ?>
                <a href="<?php echo e(route('user.stripe.connect.page')); ?>" class="btn btn-default big-btn black-btn min-wid-btn">Back To Connect Account</a>
              <?php endif; ?>
            </div>

            <div class="payment-errors"></div>
          </form>
        </div>

      </div>

      <div class="outcome">
        <div class="error"></div>
      </div>
    </div>


  </section>
  <!-- / inner page content -->
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script type="text/javascript" src="https://js.stripe.com/v2/"></script>
  <script type="text/javascript" src="https://js.stripe.com/v3/"></script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('page-script'); ?>

<script type="text/javascript">
  var stripe = Stripe( "<?php echo e(Setting::get("stripe_publishable_key")); ?>" );

  $(document).ready( function() {

    /* Form validation edit profile */
    $("#external-account-form").validate({
      errorClass: "valError",
      rules: {
        account_holder_name: {
          required: true
        },
        account_holder_type: {
          required: true
        },
        account_number: {
          required: true
        },
        routing_number: {
          required: true
        }
      },
      messages: {
        account_holder_name: {
          required: "Account holder name is required!"
        },
        account_holder_type: {
          required: "Account holder type is required!"
        },
        account_number: {
          required: "Account number is required!"
        },
        routing_number: {
          required: "Routing number is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "account_holder_name" ) {
          error.insertAfter( "#div-account_holder_name" );
        } else if( element.attr("name") == "account_holder_type" ) {
          error.insertAfter( "#div-account_holder_type" );
        } else if( element.attr("name") == "account_number" ) {
          error.insertAfter( "#div-account_number" );
        } else if( element.attr("name") == "routing_number" ) {
          error.insertAfter( "#div-routing_number" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit update profile form */
    $(document).on( 'submit', '#external-account-form', function(e) {
      e.preventDefault();

      var bankAccountParams = {
        country: document.getElementById('country').value,
        currency: document.getElementById('currency').value,
        account_number: document.getElementById('account_number').value,
        account_holder_name: document.getElementById('account_holder_name').value,
        account_holder_type: document.getElementById('account_holder_type').value,
        routing_number: document.getElementById('routing_number').value,
      }

      stripe.createToken( 'bank_account', bankAccountParams ).then( function( result ) {
        console.log( result );

        if( result.error ) {
          toastr.error( result.error.message );
        } else if ( result.token ) {

          var myForm = document.getElementById('external-account-form');
          var formData = new FormData(myForm);

          formData.append('banktoken',result.token.id);

          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.stripe.connect.external_account.create')); ?>",
            data: formData,
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function( resp )
            {
              console.log( resp );
              if( resp.error == false ) {
                toastr.success( resp.message );
              // window.location.href = resp.redirect_url;
            } else {
              toastr.error( resp.message );
            }
          }
        });
        }
      });

      

      /*if( $(this).valid() )
      {
        
      }*/
      
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>