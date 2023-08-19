



<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-9">
          <h2 class="box-title">SAVED SESSIONS</h2>                    
        </div>
      </div>

      <div id="wishlist-data-section">
        <?php if( count( $session_list ) > 0 ): ?>
          <?php foreach( $session_list as $key => $value ): ?>
            <div class="row align-items-center">
              <div class="col-md-3 text-center">
                <div class="profile-img-2">
                  <img src="<?php echo e($value['host_picture']); ?>" alt="" class="img-fluid">
                  <span><?php echo e($value['host_name']); ?>

                    <?php if( $value['is_admin_verified'] ): ?>
                      <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                    <?php endif; ?>
                  </span>
                </div>
              </div>

              <div class="col-md-9">
                <div class="data-list">
                  <div class="list-box">
                    <h2 class="sml-ttl">
                      <?php if( $value['is_chat_only'] ): ?>
                        <i class="fa fa-comment"></i>&nbsp;
                      <?php endif; ?>
                      <?php echo e($value['title']); ?>

                    </h2>
                    <a href="<?php echo e($value['url']); ?>" class="book-session" >BOOK</a>
                    <a href="javascript:void(0)" id="<?php echo e($value['wishlist_id']); ?>" class="remove-session" >REMOVE</a>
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
                      <li class="rgt-bdr">
                        <i class="fa fa-heart"></i> <span class="web-text">Wishlisted: <?php echo e($value['users_saved_session']); ?></span></span></li>
                      <li>Payment Amount: <span class="red">$<?php echo e($value['amount']); ?></span> </li>
                    </ul>
                  </div>
                  <p><?php echo e($value['description']); ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="alert alert-danger mt-20"><strong>No session saved for wishist!</strong></div>
        <?php endif; ?>
      </div>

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

  // Remove session from wish list
  $(document).on( 'click', '.remove-session', function(e) {
    e.preventDefault();

    var id = $(this).attr("id");

    swal({
      title: "Sure want to remove session from wishlist?",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $.ajax({
          url: "<?php echo e(url('groupsession/subscriber/removewishlist')); ?>/"+id,
          type: 'DELETE',
          data: { _token: "<?php echo e(csrf_token()); ?>" },
          dataType: 'json',
          success: function( resp )
          {
            // console.log( resp );
            if(resp.error == false) {

              var data = resp.data;
              console.log( data );

              var html_data = '';

              if( data.length > 0 ) {

                for( var i = 0; i < data.length; i++ ) {
                  html_data += '<div class="row align-items-center">';

                  html_data += '<div class="col-md-3 text-center">';
                  html_data += '<div class="profile-img-2">';
                  html_data += '<img src="'+ data[i].host_picture +'" alt="" class="img-fluid">';
                  html_data += '<span>'+ data[i].host_name +'</span>';
                  html_data += '</div>';
                  html_data += '</div>';
                  html_data += '<div class="col-md-9">';
                  html_data += '<div class="data-list">';
                  html_data += '<div class="list-box">';
                  
                  html_data += '<h2 class="sml-ttl">';

                  if( data[i].is_chat_only ) {
                    html_data += '<i class="fa fa-comment"></i>&nbsp;';
                  }

                  html_data += data[i].title;

                  html_data += '</h2>';

                  html_data += '<a href="'+ data[i].url +'" class="book-session">BOOK</a>';
                  html_data += '<a href="javascript:void(0)" id="'+ data[i].wishlist_id +'" class="remove-session">REMOVE</a>';
                  html_data += '</div>';
                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="first">'+ data[i].session_date +'</li>';
                  html_data += '<li class="rgt-bdr">Start Time: '+ data[i].start_time +'</li>';
                  html_data += '<li>End Time: '+ data[i].end_time +'</li>';
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="rgt-bdr">Number of Joining Users: <span>'+ data[i].users_joined +'/'+ data[i].total_user_join +'</span></li>';
                  html_data += '<li class="rgt-bdr">Number of Users Saved Tickets: <span>'+ data[i].users_saved_session +'</span></li>';
                  html_data += '<li>Payment Amount: <span class="red">$'+ data[i].amount +'</span> </li>';
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<p>'+ data[i].description +'</p>'; 
                  html_data += '</div></div></div>';
                }

                $("#wishlist-data-section").empty();
                $("#wishlist-data-section").html(html_data);

              } else {
                html_data += '<div class="alert alert-danger mt-20"><strong>No session saved for wishist!</strong></div>'
                $("#wishlist-data-section").empty();
                $("#wishlist-data-section").html(html_data);
              }

              toastr.success(resp.message).css("width","100%");
            }  else {
              toastr.error(resp.message).css("width","100%");
            }
          }
        });
      } 
      else {
        swal("Cancelled", "Your session is safe in wishlist :)", "error");
      }
    });
  })

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>