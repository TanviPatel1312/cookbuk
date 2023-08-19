<?php $__env->startSection('styles'); ?>


<link rel="stylesheet" type="text/css" href="<?php echo e(asset('assets/css/card.css')); ?>" />

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>




<div class="video-block section-padding">
<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> <?php echo e(tr('cards')); ?></h6>
        </div>
     </div>
 
    
    	<div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-1 col-lg-offset-1 col-lg-4">
                    				
        <div class="card-wrapper">

            <div class="jp-card-container jp-card-container1">

                <div class="jp-card jp-card-visa jp-card-identified  top">

                    <div class="jp-card-front">

                        <div class="jp-card-logo jp-card-visa">

                            <?php echo e(tr('visa')); ?>


                        </div>

                        <div class="jp-card-lower">

                            <div class="jp-card-shiny"></div>

                            <div class="jp-card-cvc jp-card-display">•••</div>

                            <div class="jp-card-number jp-card-display jp-card-invalid">XXXX XXXX XXXX XXXX</div>

                            <div class="jp-card-name jp-card-display"><?php echo e(Auth::user()->name); ?></div>

                            <div class="jp-card-expiry jp-card-display" data-before="month/year" data-after="validthru"><span id="jp-month">••</span>/<span id="jp-year">••</span></div>

                        </div>

                    </div>


                </div>

                <div class="jp-card jp-card-visa jp-card-identified jp-card-flipped col-lg-12 col-md-12 col-sm-12 col-xs-12 top">

                    <div class="jp-card-back">

                        <div class="jp-card-bar"></div>

                        <div class="jp-card-cvc jp-card-display">•••</div>

                        <div class="jp-card-shiny"></div>

                    </div>

                </div>

            </div>

        </div>
		</div>
                    			
        <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-offset-1 col-md-5 col-lg-7">
            
            <form action="<?php echo e(route('user.card.add_card')); ?>" method="POST" id="payment-form" class="form-horizontal card">

                <div class="" id="card-payment" style="padding:20px">
                    

                        <input type="hidden" name="video_id" value="<?php echo e($video_id); ?>">

                        <input type="hidden" name="subscription_id" value="<?php echo e($subscription_id); ?>">

                        <input id="id" name="id" type="hidden" required>

                        <div class="input-group-signup">
                            <input type="text" name="card_name" placeholder="<?php echo e(tr('card_name')); ?> (ex: visa)" class="form-control" required onkeyup="$('.jp-card-name').html(this.value)">
                        </div>

                        <div class="input-group-signup">
                            <input id="name" name="number" type="text" placeholder="<?php echo e(tr('card_number')); ?>"  title="<?php echo e(tr('card_number_notes')); ?>" class="form-control" required pattern="[0-9]{16,}" data-stripe="number" 
                            onkeyup="card_number_onkey(this.value)"  maxlength="16">
                        </div>
                        <div class="input-group-signup ">
                            <input id="email" name="cvv" type="text" placeholder="<?php echo e(tr('cvv')); ?>" required="" class="form-control input-md" data-stripe="cvc" onkeyup="$('.jp-card-cvc').html(this.value)" maxlength="4" minlength="3" pattern="[0-9]{3,}">
                        </div>

                        <div class="input-group-signup">
                            <input id="nationality" name="month" type="text"  required placeholder="<?php echo e(tr('mm')); ?>" class="form-control" autocomplete="cc-exp" data-stripe="exp-month" onkeyup="$('#jp-month').html(this.value)" maxlength="2" pattern="[0-9]{2,}">
                        </div>

                        <div class="input-group-signup ">
                            <input id="language" name="year" data-stripe="exp-year"
                            autocomplete="cc-exp" type="text" placeholder="<?php echo e(tr('yy')); ?>" class="form-control" required onkeyup="$('#jp-year').html(this.value)" maxlength="2" pattern="[0-9]{2,}">
                        </div>

                        <div class="input-group-signup">

                          <button class="btn btn-primary" type="submit"><?php echo e(tr('submit')); ?></button>

                        </div>

                        <div class="clearfix"></div>

                        <div class="payment-errors text-danger col-lg-12"></div>

                        <br>

                     
                </div>

            </form>
        
        </div>

    
    <div class="col-lg-12">
     	<hr>
	</div>
  
    
    <?php if(count($cards) > 0): ?>
    
        <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-10 col-md-offset-1 col-lg-10 col-lg-offset-1">
    
            <h4 class="cards-head top">My Cards</h4>
    
            <p class="note-sec grey-clr"><small><b>Note : </b><?php echo e(tr('card_notes')); ?></small></p>
    
            <?php foreach($cards as $card): ?>
    
            <?php if(!$card->is_default): ?>
    
            <div class="new-card">
                <div class="row">
                    <div class="col-xs-12 col-sm-5 col-md-4 col-lg-3">
                        <h4 class="new-card-name overflow"><?php echo e($card->card_name ? $card->card_name : tr('card_name')); ?></h4>
                    </div>
                    <div class="col-xs-12 col-sm-7 col-md-4 col-lg-6">
                        <h4 class="new-card-number overflow">PERSONAL*********<?php echo e($card->last_four); ?></h4>
                    </div>
                    <!-- <div class="col-xs-4 col-sm-3 col-md-2 col-lg-2">
                        <h4 class="new-card-expiry"><?php echo e($card->month); ?> / <?php echo e($card->year); ?></h4>
                    </div> -->
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-3">
    
                        <form action="<?php echo e(route('user.card.default')); ?>" method="POST">
                                  <input type="hidden" name="_method" value="PATCH">
                                  <input type="hidden" name="card_id" value="<?php echo e($card->id); ?>">
    
                                <!-- <h4 class="new-card-close">
                                    <a href="#" type="submit" id="default-card"><span class="link-clr" title="<?php echo e(tr('set_as_default')); ?>"><?php echo e(tr('set_as_default')); ?></span></a>
                                </h4> -->
    
                                <div class=" pull-right">
                                <button type="submit" class="btn btn-link shadow-0" id="default-card" style="margin-right: 5px;"><i class="fa fa-check"  title="<?php echo e(tr('set_as_default')); ?>"></i> <?php echo e(tr('set_as_default')); ?></button>
    
                                <img src="<?php echo e(asset('images/error.png')); ?>" class="default-card-img img-fluid " onclick="$('#delete-card').click()" style="cursor: pointer;" title="<?php echo e(tr('delete_card')); ?>">
    
                            </div>
                                <div class="clearfix"></div>
                        </form>
    
                            <form action="<?php echo e(route('user.card.delete')); ?>" method="POST" style="display: none">
    
                                <input type="hidden" name="_method" value="DELETE">
                                
                                <input type="hidden" name="card_id" value="<?php echo e($card->id); ?>">
    
                                <button type="submit" class="text-white" id="delete-card"><i class="fa fa-times" title="<?php echo e(tr('delete_card')); ?>"></i> <?php echo e(tr('delete_card')); ?></button>
                            </form>
    
                    </div>
                </div>
            </div>
    
            <?php else: ?>
    
            <div class="new-card">
                <div class="row">
                    <div class="col-xs-12 col-sm-5 col-md-4 col-lg-3">
                        <h4 class="new-card-name overflow"><?php echo e($card->card_name ? $card->card_name : tr('card_name')); ?></h4>
                    </div>
                    <div class="col-xs-12 col-sm-7 col-md-4 col-lg-6">
                        <h4 class="new-card-number overflow">PERSONAL*********<?php echo e($card->last_four); ?></h4>
                    </div>
                    <!-- <div class="col-xs-4 col-sm-3 col-md-2 col-lg-2">
                        <h4 class="new-card-expiry"><?php echo e($card->month); ?> / <?php echo e($card->year); ?></h4>
                    </div> -->
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-3">
                        <div class="text-right">
                            <img src="<?php echo e(asset('images/success.png')); ?>" class="default-card-img  img-fluid" title="Default Card">
                        </div>
                    </div>
                </div>
            </div>
    
            <?php endif; ?>
    
            <?php endforeach; ?>
    
         
        </div>
        <?php else: ?>
    
        <?php echo e(tr('no_card_details_found')); ?>

    
    
    <?php endif; ?>
    
    
    
  </div>
</div>








<?php $__env->stopSection(); ?>



<?php $__env->startSection('scripts'); ?>


<script type="text/javascript" src="<?php echo e(asset('assets/js/card.js')); ?>"></script>

<script>
    $('#card-payment form').card({ container: $('.card-wrapper')});

    function card_number_onkey(value) {


    	$('.jp-card-number').html(value.replace(/\W/gi, '').replace(/(.{4})/g, '$1 '));

    	
    }
</script>

<script type="text/javascript" src="https://js.stripe.com/v2/"></script>

<script type="text/javascript">
    // This identifies your website in the createToken call below
    Stripe.setPublishableKey('<?php echo e(Setting::get("stripe_publishable_key", "pk_test_AHFoxSxndSb5RjlwHpfceeYa")); ?>');

    
    var stripeResponseHandler = function (status, response) {
        var $form = $('#payment-form');

        console.log(response);

        if (response.error) {
            // Show the errors on the form
            $form.find('.payment-errors').text(response.error.message);
            $form.find('button').prop('disabled', false);
            alert(response.error.message);

        } else {
            // token contains id, last4, and card type
            var token = response.id;
            
            // Insert the token into the form so it gets submitted to the server
            $form.append($('<input type="hidden" id="stripeToken" name="stripeToken" />').val(token));
             // alert(token);
            // and re-submit

            jQuery($form.get(0)).submit();

        }
    
    };

    $('#payment-form').submit(function (e) {
        
        if ($('#stripeToken').length == 0)
        {
            var $form = $(this);
            // Disable the submit button to prevent repeated clicks
            $form.find('button').prop('disabled', true);
            console.log($form);
            Stripe.card.createToken($form, stripeResponseHandler);

            // Prevent the form from submitting with the default action
            return false;
        }
    
    });


</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>