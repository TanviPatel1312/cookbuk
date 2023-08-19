

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('streamtube/css/custom-style.css')); ?>"> 
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php /* ?>
<script type="text/javascript">
  history.pushState(null, document.title, location.href);

  window.addEventListener('popstate', function (event) {
    history.pushState(null, document.title, location.href);
  });
</script>
<?php */ ?>

<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    
    <div class="container">
      <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
      <div class="row">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php if( $streamer['picture'] != '' ): ?>
              <img src="<?php echo e($streamer['picture']); ?>" alt="" class="img-fluid">
            <?php else: ?>
              <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
            <?php endif; ?>
            
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title"><?php echo e(strtoupper( $streamer['name'] )); ?>

            <?php if( $streamer['is_admin_verified'] ): ?>
              <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
            <?php endif; ?>
          </h2>
          <a href="<?php echo e(url('groupsession/publisher-sessions')); ?>/<?php echo e($streamer['unique_id']); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid email-icon">COOK SESSION</a>
          <ul class="top-info">
            <li>
              <p class="follower-icon">
                <img src="<?php echo e(asset('frontend/images/follower-icon.png')); ?>" alt="" class="img-fluid mr-2">
                <span id="followers_count"><?php echo e($streamer['followers']); ?> - FOLLOWERS</span>
              </p>
            </li>
            <?php /* ?>
            <li>
              <p class="follower-icon">
                <img src="{{asset('frontend/images/time-icon.png')}}" alt="" class="img-fluid mr-2">
                <span>{{Setting::get('currency')}}{{ $streamer['perminute'] }} - PER MINUTE</span>
              </p>
            </li>
            <?php */ ?>
            <li>
              <p class="follower-icon" id="follow-button">
                <?php if( empty( $streamer['is_following'] ) ): ?>
                  <a id="<?php echo e($streamer['unique_id']); ?>" href="javascript:void(0)" class="follow_user"><img src="<?php echo e(asset('frontend/images/follow.png')); ?>" alt="" class="img-fluid mr-2">
                  <span>FOLLOW</span></a>
                <?php else: ?>
                  <a id="<?php echo e($streamer['is_following']->id); ?>" href="javascript:void(0)" class="unfollow_user"><img src="<?php echo e(asset('frontend/images/unfollow.png')); ?>" alt="" class="img-fluid mr-2">
                  <span>UNFOLLOW</span></a>
                <?php endif; ?>
              </p>
            </li>
          </ul>

          <div class="profile-details">
            <?php if( $streamer['description'] != '' ): ?>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <ul class="user-data">                                        
                      <li><?php echo e($streamer['description']); ?></li>
                    </ul>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($streamer['email']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/occupation.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($streamer['occupation_name']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($streamer['country_name']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($streamer['state_name']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

          </div>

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
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>