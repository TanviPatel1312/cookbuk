<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <h2 class="section-title">CARDS <span class="title-gradient"></span></h2>
      <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
      <hr class="border-color">
      <div class="row">        
        <div class="col-xl-7 col-lg-7">
          <h3 class="sub-title">MY CARDS</h3>
          <p class="note-text">Note: You can’t delete default card, if you want to delete, please choose another card as default and then delete it</p>
          
          <?php if(  $cards->count() > 0 ): ?>
            <div class="row" id="cards-section">
              <?php foreach( $cards as $key => $value ): ?>
                <div class="col-md-6 mb-30">
                  <div class="card-box">
                    <div class="card-options">
                      <?php $set_default_class = $value->is_default == 1 ? '' : 'set_as_default'; ?>
                      <div class="custom-control custom-radio card-radio">
                        <input <?php if( $value->is_default == 1 ) { echo "Checked"; } ?> type="radio" id="<?php echo e($value->id); ?>" name="customRadio" class="custom-control-input <?php echo e($set_default_class); ?>">
                        <label class="custom-control-label" for="<?php echo e($value->id); ?>"></label>
                      </div>
                      <?php if( $value->is_default != 1 ): ?>
                        <a id="<?php echo e($value->id); ?>" href="javascript:void(0)" class="delete-btn delete-card"><i class="fa fa-trash-o"></i></a>
                      <?php endif; ?>
                    </div>
                    <img src="<?php echo e(asset('frontend/images/visa.png')); ?>" alt="" class="img-fluid">
                    <p class="card-number">**** **** **** <?php echo e($value->last_four); ?></p>
                    <div class="row align-items-center">
                      <div class="col-md-7">
                        <h5><?php echo e(strtoupper( $value->card_name )); ?></h5>
                      </div>
                      <div class="col-md-5 text-right pl-0 pt-2">
                        <span class="small-font">VALID THRU</span>                                        
                        <span class="date"><?php echo e($value->month); ?>/<?php echo e($value->year); ?></span>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="row">
              <div id="no-cards"><?php echo e(tr('no_card_details_found')); ?></div>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-xl-5 col-lg-5">
          <form action="<?php echo e(route('user.card.add_card')); ?>" method="POST" name="payment-form" name="payment-form" id="payment-form">
            <input type="hidden" name="video_id" value="<?php echo e($video_id); ?>">
            <input type="hidden" name="subscription_id" value="<?php echo e($subscription_id); ?>">
            <input id="id" name="id" type="hidden" required>

            <label class="form-label">Card Name <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input name="card_name" id="card_name" type="text" class="form-control border-0" placeholder="Card Name (ex:visa)" >
            </div>
            <div id="div-card_name"></div>

            <label class="form-label">Card Number <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/credit-card.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input id="number" name="number" pattern="[0-9]{16,}" data-stripe="number" type="text" class="form-control border-0" placeholder="Card Number" maxlength="16" minlength="16" >
            </div>
            <div id="div-number"></div>

            <div class="row">
              <div class="col-xl-4 col-lg-6 col-md-4">
                <label class="form-label">CVV <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/credit-card.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input onkeypress='return event.charCode >= 48 && event.charCode <= 57' name="cvv" id="cvv" data-stripe="cvc" type="text" class="form-control border-0" placeholder="CVV" maxlength="4" minlength="3" pattern="\d{3}" >
                </div>
                <div id="div-cvv"></div>
              </div>              

              <div class="col-xl-4 col-lg-6 col-md-4">
                <label class="form-label">Month <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">                                    
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input onkeypress='return event.charCode >= 48 && event.charCode <= 57' name="month" id="month" autocomplete="cc-exp" data-stripe="exp-month" type="text" class="form-control border-0" placeholder="Month" minlength="2" maxlength="2" pattern="\d{2}" >
                </div>
                <div id="div-month"></div>
              </div>              

              <div class="col-xl-4 col-lg-6 col-md-4">
                <label class="form-label">Year <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input onkeypress='return event.charCode >= 48 && event.charCode <= 57' name="year" id="year" data-stripe="exp-year" autocomplete="cc-exp" type="text" class="form-control border-0" placeholder="Year" minlength="2" maxlength="2" pattern="\d{2}" >
                </div>
                <div id="div-year"></div>
              </div>

            </div>

            <hr class="border-color">
            <div class="text-center">
              <button type="submit" class="btn btn-default big-btn">SUBMIT</a>
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script type="text/javascript" src="<?php echo e(asset('assets/js/card.js')); ?>"></script>
  <script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">

  // This identifies your website in the createToken call below
  Stripe.setPublishableKey('<?php echo e(Setting::get("stripe_publishable_key", "pk_test_AHFoxSxndSb5RjlwHpfceeYa")); ?>');
  var stripeResponseHandler = function (status, response) {
    var $form = $('#payment-form');

    console.log(response);

    if( response.error ) {
      // Show the errors on the form
      $form.find('.payment-errors').text(response.error.message);
      $form.find('button').prop('disabled', false);
      alert(response.error.message);

    } else {
      // token contains id, last4, and card type
      var token = response.id;

      // Insert the token into the form so it gets submitted to the server
      $form.append($('<input type="hidden" id="stripeToken" name="stripeToken" />').val(token));
      jQuery($form.get(0)).submit();
    }
  };

  $(document).ready( function() {
    /* Form validation edit profile */
    $("#payment-form").validate({
      errorClass: "valError",
      rules: {
        card_name: {
          required: true
        },
        number: {
          required: true,
          number: true,
          minlength: 16,
          maxlength: 16
        },
        cvv: {
          required: true,
          number: true,
          minlength: 3,
          maxlength: 4
        },
        month: {
          required: true,
          number: true,
          minlength: 2,
          maxlength: 2
        },
        year: {
          required: true,
          number: true,
          minlength: 2,
          maxlength: 2
        }
      },
      messages: {
        card_name: {
          required: "Card name is required!",
        },
        number: {
          required: "Card number is required!",
          number: "Must enter digits!"
        },
        cvv: {
          required: "CVV is required!",
          number: "Must enter digits!"
        },
        month: {
          required: "Month is required!",
          number: "Must enter digits!"
        },
        year: {
          required: "Year is required!",
          number: "Must enter digits!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "card_name" ) {
          error.insertAfter( "#div-card_name" );
        } else if( element.attr("name") == "number" ) {
          error.insertAfter( "#div-number" );
        } else if( element.attr("name") == "cvv" ) {
          error.insertAfter( "#div-cvv" );
        } else if( element.attr("name") == "month" ) {
          error.insertAfter( "#div-month" );
        } else if( element.attr("name") == "year" ) {
          error.insertAfter( "#div-year" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit update profile form */
    $('#payment-form').submit(function (e) {
      if ($('#stripeToken').length == 0) {
        var $form = $(this);

        // Disable the submit button to prevent repeated clicks
        $form.find('button').prop('disabled', true);

        Stripe.card.createToken($form, stripeResponseHandler);

        // Prevent the form from submitting with the default action
        return false;
      }
    });

    /* Delete card */
    $(document).on( 'click', '.delete-card', function(e) {
      e.preventDefault();
      var id = $(this).attr("id");
      var url = "<?php echo e(url('card/delete')); ?>/"+id;

      swal({
        title: "Sure want to delete?",
        text: "You will not be able to recover this once deleted!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            type: "DELETE",
            url: url,
            dataType: "JSON",
            success: function( resp )
            {
              console.log(resp);
              if( resp.error == false ) {

                var data = resp.data;

                if( data.length > 0 ) {
                  var html_data = '';

                  for( var i = 0; i < data.length; i++ ) {
                    html_data += '<div class="col-md-6">';
                    html_data += '<div class="card-box">';

                    var set_default_class = data[i].is_default == 1 ? '' : 'set_as_default';
                    var check_default = data[i].is_default == 1 ? 'checked' : '';

                    html_data += '<div class="card-options">';

                    html_data += '<div class="custom-control custom-radio card-radio">';
                    html_data += '<input '+ check_default +' type="radio" id="'+ data[i].id +'" name="customRadio" class="custom-control-input '+ set_default_class +'">';
                    html_data += '<label class="custom-control-label" for="'+ data[i].id +'"></label>';
                    html_data += '</div>';

                    if( data[i].is_default != 1 ) {
                      html_data += '<a id="'+ data[i].id +'" href="javascript:void(0)" class="delete-btn delete-card"><i class="fa fa-trash-o"></i></a>';
                    }
                    html_data += '</div>';

                    html_data += '<img src="http://localhost:8000/frontend/images/visa.png" alt="" class="img-fluid">';
                    html_data += '<p class="card-number">**** **** **** '+ data[i].last_four +'</p>';

                    html_data += '<div class="row align-items-center">';
                    html_data += '<div class="col-md-7">';
                    html_data += '<h5>'+ data[i].card_name.toUpperCase() +'</h5>';
                    html_data += '</div>';

                    html_data += '<div class="col-md-5 text-right pl-0 pt-2">';
                    html_data += '<span class="small-font">VALID THRU</span>';
                    html_data += '<span class="date">'+ data[i].month +'/'+ data[i].year +'</span>';
                    html_data += '</div>';

                    html_data += '</div></div></div>';
                  }

                  $("#cards-section").empty();
                  $("#cards-section").html(html_data);
                }

                toastr.success( resp.message );
              } else {
                toastr.error( resp.message );
              }
            }
          });
        } 
        else {
          swal("Cancelled", "Your card is safe :)", "error");
        }
      });
    });

    /*** Set card as default ***/
    $(document).on( 'click', '.set_as_default', function(e) {
      e.preventDefault();
      var id = $(this).attr("id");

      $.ajax({
        type: "GET",
        url: "<?php echo e(url('card/default')); ?>/"+id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log(resp);
          if( resp.error == false ) {

            var data = resp.data;

            if( data.length > 0 ) {
              var html_data = '';

              for( var i = 0; i < data.length; i++ ) {
                html_data += '<div class="col-md-6">';
                html_data += '<div class="card-box">';

                var set_default_class = data[i].is_default == 1 ? '' : 'set_as_default';
                var check_default = data[i].is_default == 1 ? 'checked' : '';

                html_data += '<div class="card-options">';

                html_data += '<div class="custom-control custom-radio card-radio">';
                html_data += '<input '+ check_default +' type="radio" id="'+ data[i].id +'" name="customRadio" class="custom-control-input '+ set_default_class +'">';
                html_data += '<label class="custom-control-label" for="'+ data[i].id +'"></label>';
                html_data += '</div>';

                if( data[i].is_default != 1 ) {
                  html_data += '<a id="'+ data[i].id +'" href="javascript:void(0)" class="delete-btn delete-card"><i class="fa fa-trash-o"></i></a>';
                }
                html_data += '</div>';

                html_data += '<img src="http://localhost:8000/frontend/images/visa.png" alt="" class="img-fluid">';
                html_data += '<p class="card-number">**** **** **** '+ data[i].last_four +'</p>';

                html_data += '<div class="row align-items-center">';
                html_data += '<div class="col-md-7">';
                html_data += '<h5>'+ data[i].card_name.toUpperCase() +'</h5>';
                html_data += '</div>';

                html_data += '<div class="col-md-5 text-right pl-0 pt-2">';
                html_data += '<span class="small-font">VALID THRU</span>';
                html_data += '<span class="date">'+ data[i].month +'/'+ data[i].year +'</span>';
                html_data += '</div>';

                html_data += '</div></div></div>';
              }

              $("#cards-section").empty();
              $("#cards-section").html(html_data);
            }

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>