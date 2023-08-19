<?php $__env->startSection( 'styles' ); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('streamtube/css/custom-style.css')); ?>"> 
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<script type="text/javascript">
  history.pushState(null, document.title, location.href);

  window.addEventListener('popstate', function (event) {
    history.pushState(null, document.title, location.href);
  });
</script>

<div class="video-block section-padding">
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="invoice p-5">
    <div class="row" >
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
        <div class="text-center invoice1 white-bg">
          <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
              <div class="d-flex flex-row rounded">
                <div class="p-0 w-25">
                  <img src="<?php echo e($streamer->picture); ?>" class="img-fluid border-0 rounded-circle" />
                  <h4 class="text-primary mb-0 text-left text-uppercase media-user-name"><?php echo e($streamer->name); ?></h4>
                </div>
                <div class="pl-3 pt-2 pr-2 pb-2 w-75 media-user-detail">
                  <ul class="m-0 float-left mt-5 smallText ul-details" style="font-size:20px; list-style: none; margin:0; padding: 0">
                    <li class="text-center"> 212</li>
                    <li>FOLLOWERS</li>
                  </ul>
                  <ul class="m-0 float-left mt-5 pl-2 smallText ul-details" style="font-size:20px; list-style: none; margin:0; padding: 0">
                    <li class="text-center"> <?php echo e(Setting::get('currency')); ?><?php echo e($streamer->perminute); ?></li>
                    <li>PER SESSION</li>
                  </ul>
                  <p class="text-right m-0 mt-5 ul-details">
                    <a href="#" class="btn btn-primary">
                      <i class="far fa-envelope"></i> 
                      <span class="button-text">Message</span>
                    </a>
                  </p>
                </div>
              </div>
              <p class="text-info mb-1 text-justify"><?php echo e($streamer->description); ?></p>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 white-bg">
              <div class="spacing1">
                <form action="<?php echo e(route('user.groupsession_payment')); ?>" method="post">
                  <input type="hidden" name="video_id" id="video_id" value="<?php echo e($video->id); ?>">
                  <input type="hidden" name="minutes" id="minutes" value="<?php echo e($video->no_of_minutes); ?>">
                  <table  class="table text-left  top-space table-sripped">
                    <tbody>
                      <tr class="danger">
                        <td>Amount Per Session</td>
                        <td class="text-right" width="100px"> <?php echo e(Setting::get('currency')); ?> <?php echo e($streamer->perminute); ?></td>
                      </tr>
                      <tr  class="danger">
                        <td>Number of Minutes Per Session</td>
                        <td class="text-right"><?php echo e($video->no_of_minutes); ?></td>
                      </tr>
                      <tr>
                        <td><?php echo e(tr('total')); ?></td>
                        <td class="text-right"> <?php echo e(Setting::get('currency')); ?> <span id="remaining_amount"><?php echo e($streamer->perminute); ?></span></td>
                      </tr> 
                    </tbody>
                  </table>

                  <div class="clear-fix"></div>

                  <?php if(Setting::get('payment_type') == 'stripe'): ?>
                  <div style="text-align:left;display:none">
                    <label class="radio1">
                      <input id="radio2" type="radio" name="payment_type"  checked value="2">
                      <span class="outer"><span class="inner"></span></span><?php echo e(tr('card_payment')); ?>

                    </label>
                  </div>

                  <?php endif; ?>
                  <div class="clear-fix"></div>
                  <div class="text-right top">
                    <button class="btn btn-danger" id="my_button">
                      <i class="fa fa-credit-card"></i> &nbsp; <?php echo e(tr('pay_now')); ?>

                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- =========INVOICE TEMPLATE ENDS========= -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script>

  $('#my_button').on('click', function() {
    setTimeout( function() {
      $('#my_button').attr("disabled", true);
    }, 1000);
  });

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make( 'layouts.user' , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>