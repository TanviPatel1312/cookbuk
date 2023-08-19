<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-9">
          <h2 class="box-title">MY BOOKING LIST OF SESSION</h2>                    
        </div>
      </div>

      <?php if( count( $session_list ) > 0 ): ?>
        <?php foreach( $session_list as $key => $value ): ?>
          <div class="row align-items-center">
            <div class="col-md-3 text-center">
              <div class="profile-img-2">
                <img src="<?php echo e(asset( $value['host']['picture'] )); ?>" alt="" class="img-fluid">
                <span><?php echo e(strtoupper( $value['host']['name'] )); ?>

                  <?php if( $value['host']['is_admin_verified'] ): ?>
                    <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                  <?php endif; ?>
                </span>
              </div>
            </div>

            <div class="col-md-9">
              <div class="data-list">
                <div class="list-box">
                  <h2 class="sml-ttl">
                    <?php if( $value['is_chat_only'] == 1 ): ?>
                      <i class="fa fa-comment"></i>&nbsp;
                    <?php endif; ?>
                    <?php echo e(ucwords( $value['title'] )); ?>

                  </h2>
                  <?php if( $value['waitData']['is_compleat'] == 0 || $value['session_end_time'] < date("Y-m-d H:i:s")  ): ?>
                    <a href="<?php echo e($value['join_url']); ?>">Join Now</a>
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
                    <li class="rgt-bdr">Number of Joining Users: <span><?php echo e($value['users_joined']); ?>/<?php echo e($value['total_user_join']); ?></span></li>
                    <li>Payment Amount: <span class="red">$<?php echo e($value['amount']); ?></span> </li>
                  </ul>
                </div>
                <p><?php echo e($value['description']); ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>

  </section>
  <!-- / inner page content -->
</div>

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
            $("#sessionButton").attr("disabled", false);
            if( resp.error == false ) {
              toastr.success( resp.message );
              $("#booking-form").modal("hide");

              var video_unique_id = resp.video_unique_id;

              window.location.href = "<?php echo e(url('groupsession/subscriber/waiting')); ?>/"+video_unique_id;
            } else {
              toastr.error( resp.message );
            }
          }
        });
      } 
      else {
        swal("Cancelled", "You have Cancelled Booking!)", "error");
      }
    });
  });

</script>

<script>

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>