<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('streamtube/css/custom-style.css')); ?>"> 
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<script type="text/javascript">
  history.pushState(null, document.title, location.href);

  window.addEventListener('popstate', function (event) {
    history.pushState(null, document.title, location.href);
  });
</script>

<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    
    <div class="container">
      <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
      <div class="row">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php if( $streamer->picture != '' ): ?>
              <img src="<?php echo e($streamer->picture); ?>" alt="" class="img-fluid">
            <?php else: ?>
              <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
            <?php endif; ?>
            
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title"><?php echo e(strtoupper( $streamer->name )); ?>

            <?php if( $streamer->is_admin_verified ): ?>
              <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
            <?php endif; ?>
          </h2>
          <!-- <a href="javascript:void(0)" data-toggle="modal" data-target="#MessagesModal" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid email-icon">MESSAGE</a> -->
          <a href="<?php echo e(url('groupsession/publisher-sessions')); ?>/<?php echo e($streamer->unique_id); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid email-icon">GROUP SESSION</a>
          <ul class="top-info">
            <li>
              <p class="follower-icon">
                <img src="<?php echo e(asset('frontend/images/follower-icon.png')); ?>" alt="" class="img-fluid mr-2">
                <span id="followers_count"><?php echo e($followers_cnt); ?> - FOLLOWERS</span>
              </p>
            </li>
            <li>
              <p class="follower-icon">
                <img src="<?php echo e(asset('frontend/images/time-icon.png')); ?>" alt="" class="img-fluid mr-2">
                <span><?php echo e(Setting::get('currency')); ?><?php echo e($streamer->perminute); ?> - PER MINUTES</span>
              </p>
            </li>
            <li>
              <p class="follower-icon" id="follow-button">
                <?php if( empty( $is_following ) ): ?>
                  <a id="<?php echo e($streamer['unique_id']); ?>" href="javascript:void(0)" class="follow_user"><img src="<?php echo e(asset('frontend/images/follow.png')); ?>" alt="" class="img-fluid mr-2">
                  <span>FOLLOW</span></a>
                <?php else: ?>
                  <a id="<?php echo e($is_following->id); ?>" href="javascript:void(0)" class="unfollow_user"><img src="<?php echo e(asset('frontend/images/unfollow.png')); ?>" alt="" class="img-fluid mr-2">
                  <span>UNFOLLOW</span></a>
                <?php endif; ?>
              </p>
            </li>
          </ul>
          <?php if( count( $video ) > 0 ): ?>
          <div class="black-box mt-4 p-5">
            <?php if( $video['is_chat_only'] ): ?>
              <div class="row">
                <div class="col-8">
                  <p style="color:red;">*CHAT ONLY SESSION</p>
                </div>
              </div>
              <hr class="border-color">
            <?php endif; ?>
            <form action="<?php echo e(route('user.live-videos.payment-url', ['id'=>$video['id']])); ?>" method="post">
              <div class="row">
                <div class="col-8">
                  <p>AMOUNT PER MINUTE</p>
                </div>
                <div class="col-4 text-right">
                  <span class="price-box"><?php echo e(Setting::get('currency')); ?> <?php echo e($streamer->perminute); ?></span>
                </div>
              </div>
              <hr class="border-color">
              <div class="row align-items-center">
                <div class="col-8">
                  <p>NUMBER OF MINUTES</p>
                </div>
                <div class="col-4 text-right">
                  <input id="minutes" name="minutes" type="text" class="form-control small-input" placeholder="" value="<?php echo e($streamer->max_minpersession); ?>" min="1" max="<?php echo e($streamer->max_minpersession); ?>" onchange="calculate_amount(this)">
                </div>
              </div>
              <hr class="border-color">
              <div class="row">
                <div class="col-8">
                  <p>TOTAL</p>
                </div>
                <div class="col-4 text-right">
                  <span class="price-box"><?php echo e(Setting::get('currency')); ?><span id="remaining_amount"><?php echo e($streamer->perminute); ?></span></span>
                </div>
              </div>
              <?php if(Setting::get('payment_type') == 'stripe'): ?>
                <div style="text-align:left;display:none">
                  <label class="radio1">
                    <input id="radio2" type="radio" name="payment_type"  checked value="2">
                    <span class="outer"><span class="inner"></span></span><?php echo e(tr('card_payment')); ?>

                  </label>
                </div>
              <?php endif; ?>
              <hr class="border-color">
              <div class="text-center mt-4">
                <button class="btn btn-default big-btn" id="my_button">
                  <img src="<?php echo e(asset('frontend/images/credit-card.png')); ?>" alt="" class="img-fluid mr-2"><?php echo e(tr('pay_now')); ?>

                </button>
              </div>
            </form>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- / inner page content -->
</div>

<!-- Messages modal -->
<div class="modal fade" id="MessagesModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">MESSAGES</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>                    
      </div>
      <div class="modal-body">
        <label class="form-label">Coming Soon</label>
      </div>
    </div>
  </div>
</div>
<!-- / Messages modal -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script>
  localStorage.setItem('countdown','');
  localStorage.setItem('countdown_wait','');

  var totalminute ='<?php echo e($streamer->max_minpersession); ?>';

  function calculate_amount(element)
  {
    var streameramt = '<?php echo e($streamer->perminute); ?>';
    var totalminute = '<?php echo e($streamer->max_minpersession); ?>';

    chkplushOne = totalminute+1;

    if( element.value <= 0 ) {
      element.value = '1'
    }

    if( element.value > parseInt( totalminute ) ) {
      toastr.error( "Minutes can not exceed maximun minutes set by host!" );
      element.value = totalminute
    }

    var total= parseInt( element.value ) *  parseInt( streameramt );
    $('#remaining_amount').html(total);
  }
  
  $(document).ready(function(e) {
    calculate_amount( document.getElementById('minutes') )

    // Follow user
    $(document).on( 'click', '.follow_user', function(e) {
      e.preventDefault();
      var user_unique_id = $(this).attr( "id" );

      $.ajax({
        type: "GET",
        url: "<?php echo e(url( 'user-follow' )); ?>/"+user_unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );

          if( resp.error == false ) {
            // Set follower count
            $("#followers_count").empty();
            var html_data = resp.followers_cnt+" - FOLLOWERS";
            $("#followers_count").html(html_data);

            // Get following data
            var followingData = resp.following_data;

            // change follow button to unfollow
            var imgurl = "<?php echo e(asset('frontend/images/unfollow.png')); ?>";
            var html_data_2 = '<a id="'+ followingData.id +'" href="javascript:void(0)" class="unfollow_user">';
            html_data_2 += '<img src="'+ imgurl +'" alt="" class="img-fluid mr-2">';
            html_data_2 += '<span>UNFOLLOW</span></a>';

            $("#follow-button").empty();
            $("#follow-button").html(html_data_2);

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });

    // Unfollow user
    $(document).on( 'click', '.unfollow_user', function(e) {
      e.preventDefault();
      var user_unique_id = $(this).attr( "id" );

      $.ajax({
        type: "GET",
        url: "<?php echo e(url( 'user-unfollow' )); ?>/"+user_unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );

          if( resp.error == false ) {
            $("#followers_count").empty();

            var html_data = resp.followers_cnt+" - FOLLOWERS";
            $("#followers_count").html(html_data);

            // Get user card data
            var user = resp.user;

            // change unfollow button to follow
            var imgurl = "<?php echo e(asset('frontend/images/follow.png')); ?>";
            var html_data_2 = '<a id="'+ user.unique_id +'" href="javascript:void(0)" class="follow_user">';
            html_data_2 += '<img src="'+ imgurl +'" alt="" class="img-fluid mr-2">';
            html_data_2 += '<span>FOLLOW</span></a>';

            $("#follow-button").empty();
            $("#follow-button").html( html_data_2 );

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });
  });

  $('#my_button').on('click', function() {
    setTimeout( function() {
      $('#my_button').attr("disabled", true);
    }, 1000);
  });

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>