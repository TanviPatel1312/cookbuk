<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php if( $host->picture != '' ): ?>
              <img src="<?php echo e(asset( $host->picture )); ?>" alt="" class="img-fluid">
            <?php else: ?>
              <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">
            <?php if( $host['is_admin_verified'] ): ?>
              <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
            <?php endif; ?>
          <?php echo e(strtoupper( $host['name'] )); ?>: LIST OF SESSIONS</h2>
          
          <div id="session-section">          
            <?php if( count( $session_list ) > 0 ): ?>
              <?php foreach( $session_list as $key => $value ): ?>
                <div class="data-list">
                  <div class="list-box">
                    <h2 class="sml-ttl">
                      <?php if( $value['is_chat_only'] ): ?>
                        <i class="fa fa-comment"></i>&nbsp;
                      <?php endif; ?>
                      <?php echo e(ucWords( $value['title'] )); ?>

                      <?php if( $value['is_invite_only'] == 1 ): ?>
                        <small class="private-session-mark"> - Private Session</small>
                      <?php endif; ?>
                      <?php if( $value['video_url'] != '' ): ?>
                        <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="show-trailer" >
                          <i class="fa fa-play"></i>
                        </a>
                      <?php endif; ?>
                    </h2>
                    <div id="wishlist-btn-<?php echo e($value['unique_id']); ?>">
                      <?php if( $value['added_to_wishlist'] == 0 ): ?>
                        <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="save-session" >SAVE SESSION</a>
                      <?php else: ?>
                        <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>
                      <?php endif; ?>
                    </div>                    
                    <?php if( $value['is_invite_only'] == 0 ): ?>
                      <?php if( $value['is_booked'] == 0 ): ?>
                        <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="book-session" >BOOK SESSION</a>
                      <?php else: ?>
                        <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;BOOKED</i></a>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                  <div class="date-time">
                    <ul>
                      <li class="first"><?php echo e($value['session_date']); ?></li>
                      <li class="rgt-bdr">Start Time: <?php echo e($value['start_time']); ?></li>
                      <li>End Time: <?php echo e($value['end_time']); ?></li>
                    </ul>
                  </div>
                  <div class="date-time">
                    <ul>
                      <?php if( $value['users_joined'] == $value['total_user_join'] ): ?>
                        <li class="rgt-bdr red">Sold Out</li>
                      <?php else: ?>
                        <li class="rgt-bdr">Number of Joining Users: <span><?php echo e($value['users_joined']); ?>/<?php echo e($value['total_user_join']); ?></span></li>
                      <?php endif; ?>
                      <li>Payment Amount: <span class="red">$<?php echo e($value['amount']); ?></span> </li>
                    </ul>
                  </div>
                  <p><?php echo e($value['description']); ?></p>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="alert alert-danger mt-20"><strong>No Session Exists, Please check back later!</strong></div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>

<!-- modal-booking-form -->
<div class="modal fade" id="booking-form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Book A Session</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form name="book-session" id="book-session" method="post">
          <input type="hidden" name="video_id" id="video_id">
          <input type="hidden" name="timezone" value="" id="userTimezone">
          <div class="profile-details">
            
            <div class="profile-box pt-0">
              <p>Title of Session</p>
              <ul class="user-data">
                <li>
                  <span class=""><img src="<?php echo e(asset('frontend/images/certy-icon.png')); ?>" alt="" class="img-fluid"></span>
                </li>
                <li id="session_title"></li>
              </ul>
            </div>
            
            <div class="profile-box">
              <p>Date</p>
              <ul class="user-data">
                <li>
                  <span class=""><img src="<?php echo e(asset('frontend/images/calendar-icon-grey.png')); ?>" alt="" class="img-fluid"></span>
                </li>
                <li id="session_date"></li>
              </ul>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Start Time</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-grey.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li id="start_time"></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>End Time</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-grey.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li id="end_time"></li>
                  </ul>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Flat Joining Fee</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/doller-sign-grey.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li id="amount"></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="text-center mt-3 mb-3">
                  <button class="btn btn-default big-btn" type="submit" id="sessionButton" name="sessionButton">Book Session</button>
                </div>
              </div>
            </div>

          </div>
        </form>              
      </div>
    </div>
  </div>
</div>
<!-- / modal-booking-form -->

<!-- TRAILER MODAL -->
  <div class="modal fade" id="trailorModal" tabindex="-1" role="dialog" aria-labelledby="trailorModal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <!-- 16:9 aspect ratio -->
          <div class="embed-responsive embed-responsive-16by9" id="trailer-box"></div>
        </div>
      </div>
    </div>
  </div>
<!-- TRAILER MODAL -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>

<script>
  var dMin = new Date().getTimezoneOffset();

  var dtz = -(dMin/60);
  $("#userTimezone").val(jstz.determine().name());

  // Open book session popup modal
  $(document).on( 'click', '.book-session', function(e) {
    e.preventDefault();

    var id = $(this).attr("id");

    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/subscriber/book')); ?>/"+id,
      dataType: "JSON",
      success: function( resp )
      {
        console.log( resp );
        if( resp.error == false ) {
          var group_session = resp.group_session;
          var streamer = resp.streamer;

          $("#video_id").val( group_session.id );
          $("#session_title").html( group_session.title );
          $("#session_date").html( group_session.session_date );
          $("#start_time").html( group_session.start_time );
          $("#end_time").html( group_session.end_time );
          $("#amount").html( group_session.amount );

          $("#booking-form").modal("show");

        } else {
          toastr.error( resp.message );
        }
      }
    });

  });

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

  $('#book-session').submit( function(e) {

    e.preventDefault();

    swal({
      title: "Sure want to book a session?",
      text: "You will not be able to refund amount once booked!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $("#sessionButton").attr("disabled", true);
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.group_session.subscriber.payForSession')); ?>",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            $("#sessionButton").attr("disabled", false);
            
            if( resp.error == false ) {
              toastr.success( resp.message );
              $("#booking-form").modal("hide");

              var video_unique_id = resp.video_unique_id;
              var wait_id = resp.w_id;

              window.location.href = "<?php echo e(url('groupsession/subscriber/waiting')); ?>/"+video_unique_id +"/"+wait_id;
            } else {

              if( resp.session_live ) {
                
                var sess_data = resp.data;

                swal({
                  title: resp.message,
                  icon: "warning",
                  buttons: true,
                  dangerMode: true,
                })
                .then((willDelete) => {
                  if (willDelete) {
                    $("#sessionButton").attr("disabled", true);

                    $.ajax({
                      type: "POST",
                      url: "<?php echo e(route('user.group_session.subscriber.payForLiveSession')); ?>",
                      data: { video_id:sess_data.video_id, timezone:sess_data.subscriber_timezone },
                      success: function( resp )
                      {
                        console.log( resp );
                        $("#sessionButton").attr("disabled", false);

                        if( resp.error == false ) {
                          toastr.success( resp.message );
                          $("#booking-form").modal("hide");

                          var video_unique_id = resp.video_unique_id;
                          var wait_id = resp.w_id;

                          window.location.href = "<?php echo e(url('groupsession/subscriber/waiting')); ?>/"+video_unique_id +"/"+wait_id;
                        } else {

                          if( resp.session_live ) {

                          }

                          toastr.error( resp.message );
                        }
                      }
                    });
                  } 
                  else {
                    swal("Cancelled", "You have Cancelled Booking!)", "error");
                  }
                });
              } else {
                toastr.error( resp.message );
              }
            }
          }
        });
      } 
      else {
        swal("Cancelled", "You have Cancelled Booking!)", "error");
      }
    });
  });

  // show session trailer
  $(document).on( 'click', '.show-trailer', function(e) {
    e.preventDefault();
    var id = $(this).attr("id");
    
    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/publisher-session-trailer')); ?>/"+id,
      dataType: "JSON",
      success: function( resp )
      {
        console.log( resp );
        if( resp.error == false ) {
          var html_data = '<video width="100%" height="auto" controls id="myvideo" >';
          html_data += '<source src="'+ resp.video_src +'" >';
          html_data += '</video>';

          $("#trailer-box").empty();
          $("#trailer-box").html( html_data );
          $("#trailorModal").modal("show");
        } else {
          toastr.error( resp.message );
        }
      }
    });
  });

</script>

<script>
  var unique_id = "<?php echo e($session_id); ?>";
  console.log( "Session id: "+ unique_id );

  $(document).ready( function() {
    if( unique_id != '' ) {

      $.ajax({
        type: "GET",
        url: "<?php echo e(url('groupsession/subscriber/book')); ?>/"+unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          if( resp.error == false ) {
            var group_session = resp.group_session;
            var streamer = resp.streamer;

            $("#video_id").val( group_session.id );
            $("#session_title").html( group_session.title );
            $("#session_date").html( group_session.session_date );
            $("#start_time").html( group_session.start_time );
            $("#end_time").html( group_session.end_time );
            $("#amount").html( group_session.amount );
            $("#booking-form").modal("show");

          } else {
            toastr.error( resp.message );
          }
        }
      });
    }
  });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>