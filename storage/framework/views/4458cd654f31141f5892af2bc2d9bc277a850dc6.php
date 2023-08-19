<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="black-box">
            <h2 class="box-title">PAY PER MINUTE SETTINGS</h2>
            <form method="post" name="amountform" id="amountform">
              <label class="form-label">Enter Amount between $1 to $1000 per each minute <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend">$</span>
                </div>
                <!-- <input type="text" class="form-control border-0" placeholder="00"> -->
                <?php $amount = $userinfo->perminute > 0 ? $userinfo->perminute : '1' ; ?>
                <input type="text" class="form-control border-0" id="Amount" name="amount" value="<?php echo e($amount); ?>" placeholder="Amount" pattern="[0-9]{0,}"  onkeypress="return isCorrectKey(event)" onchange="if(this.value <= 0 ) { this.value = '1' } else if( this.value > 1000 ) { this.value = '1000' }" min="1" max="1000">
                <div class="input-group-append">
                  <span class="input-group-text input-append">/ 1 Minute</span>
                </div>
              </div>
              <label class="form-label">Maximum Number of minutes per session/per person <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend">Maximum</span>
                </div>
                <?php $minutes = $userinfo->max_minpersession > 0 ? $userinfo->max_minpersession : '1'; ?>
                <!-- <input type="text" class="form-control border-0" placeholder="00"> -->
                <input type="text" class="form-control border-0" id="max_minpersession" name="max_minpersession" value="<?php echo e($minutes); ?>" pattern="[0-9]{0,}" class="form-control signup-form1" onkeypress="return isCorrectKey(event)" onchange="if( this.value <= 0 ) { this.value = '1' }" min="1" max="1000">
                <div class="input-group-append">
                  <span class="input-group-text input-append">Minute / Person</span>
                </div>
              </div>
              <div id="div-max_minpersession"></div>
              <div class="text-center mt-5">
                <button type="submit" name="submitButton" id="submitButton" class="btn btn-default big-btn">Update</button>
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
    /* Form validation amount setup */
    $("#amountform").validate({
      errorClass: "valError",
      rules: {
        amount: {
          required: true
        },
        max_minpersession: {
          required: true
        }
      },
      messages: {
        amount: {
          required: "Amount is required!"
        },
        max_minpersession: {
          required: "Minute per person is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "max_minpersession" ) {
          error.insertAfter( "#div-max_minpersession" );
        } else if( element.attr("name") == "email" ) {
          error.insertAfter( "#div-email" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit update profile form */
    $(document).on( 'submit', '#amountform', function(e) {
      e.preventDefault();
      if( $(this).valid() )
      {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.subscription.payperminute_update')); ?>",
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
              window.locatin.href = "<?php echo e(route('user.dashboard')); ?>";
            }
          }
        });
      }
      
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>