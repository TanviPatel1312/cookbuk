<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      
      <div class="row">
        <div class="col-md-12">
          <div class="festival-banner" style="background: url('<?php echo e($festival->cover_picture); ?>')">
            <div class="user-contain">
              <h1><?php echo e(ucwords( $festival->title )); ?></h1>
              <p><?php echo e($festival->description); ?></p>
            </div>
            <?php if( !empty( $festival->trailor_video ) ): ?>
              <a href="#" data-toggle="modal" data-target="#trailorModal" class="trailor-btn hvr-pulse-grow">
                <img src="<?php echo e(asset('frontend/images/video-icon.png')); ?>" alt="" class="img-fluid">
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <?php if( count( $festival_events ) > 0 ): ?>
        <?php foreach( $festival_events as $k => $v ): ?>
          <h2 class="section-title feature-title"><?php echo e($v['date']); ?></h2>
          <?php foreach( $v['events'] as $key => $value ): ?>

            <?php
            $start_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['start_time'] ) );
            $end_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['end_time'] ) );
            $new_start_time=Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                    ->setTimezone($user_timezone)->format('H:i:s');
            $new_date=Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                    ->setTimezone($user_timezone)->format('Y-m-d');
            $new_end_time=Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $end_time, $value['timezone'])
                    ->setTimezone($user_timezone)->format('H:i:s');
            ?>
            <div class="row align-items-center data-partition">
              <div class="col-md-3 text-center">
                <div class="profile-img-2">
                  <img src="<?php echo e(asset( $value['picture'] )); ?>" alt="" class="img-fluid">
                </div>
              </div>

              <div class="col-md-9">
                <div class="data-list">
                  <div class="list-box">
                    <h2 class="sml-ttl"><?php echo e($value['name']); ?>

                      <?php if( $value['is_admin_verified'] ): ?>
                        <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                      <?php endif; ?>
                    </h2>
                    <div id="wishlist-btn-<?php echo e($value['unique_id']); ?>">
                      <?php if( $value['added_to_wishlist'] == 0 ): ?>
                        <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="save-session" >SAVE</a>
                      <?php else: ?>
                        <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>
                      <?php endif; ?>
                    </div>
                    <a href="<?php echo e($value['view_url']); ?>">VIEW</a>
                  </div>
                  <div class="date-time">
                    <ul>
                      <?php /* ?><li class="first">{{$value['session_date']  }}</li><?php */ ?>
                      <?php /*<li class="rgt-bdr">Start Time: <?php echo e($value['start_time']); ?></li>
                      <li>End Time: <?php echo e($value['end_time']); ?></li>*/ ?>
                        <li class="rgt-bdr">Start Time: <?php echo e(date( "h:i A", strtotime( $new_start_time))); ?></li>
                      <li>End Time: <?php echo e(date( "h:i A", strtotime( $new_end_time))); ?></li>
                    </ul>
                  </div>
                  <div class="date-time">
                    <ul>
                      <li class="rgt-bdr">Number of Joining Users: <span><?php echo e($value['userjoined']); ?>/<?php echo e($value['total_user_join']); ?></span></li>
                      <li class="rgt-bdr">
                        <i class="fa fa-heart"></i> <span class="web-text">Wishlisted: <?php echo e($value['user_wishlisted']); ?></span>
                      </li>
                      <li>Payment Amount: <span class="red">$<?php echo e($value['amount']); ?></span> </li>
                    </ul>
                  </div>
                  <?php /* ?><p>{{ $value['description'] }}</p><?php */ ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>

  </section>
  <!-- / inner page content -->
</div>

<div class="modal fade" id="trailorModal" tabindex="-1" role="dialog" aria-labelledby="trailorModal" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <!-- 16:9 aspect ratio -->
        <div class="embed-responsive embed-responsive-16by9">
          <video width="100%" height="auto" controls id="myvideo" >
            <source src="<?php echo e($festival->trailor_video); ?>" >
          </video>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  $("#userTimezone").val( jstz.determine().name() );

  $(document).ready( function() {

    // Save a session as a wish list
    $(document).on( 'click', '.save-session', function(e) {
      e.preventDefault();

      var id = $(this).attr("id");

      $.ajax({
        type: "GET",
        url: "<?php echo e(url('groupsession/subscriber/save')); ?>/"+id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          if( resp.error == false ) {
            toastr.success( resp.message );
            $("#wishlist-btn-"+id).empty();
            $("#wishlist-btn-"+id).html('<a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>');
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