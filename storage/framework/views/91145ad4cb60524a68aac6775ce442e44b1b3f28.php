<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <h2 class="box-title">
        <?php if( $host['is_admin_verified'] ): ?>
          <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
        <?php endif; ?>
      <?php echo e(strtoupper( $host['name'] )); ?>: LIST OF SESSIONS</h2>
      <div class="row align-items-center">
        <?php if( count( $session_list ) > 0 ): ?>
          <?php foreach( $session_list as $key => $value ): ?>
            <div class="col-md-3 text-center">
              <div class="profile-img">
                <img src="<?php echo e($value['snapshot']); ?>" alt="" class="img-fluid">
              </div>
            </div>
            <div class="col-md-9">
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
                    <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="save-session" >SAVE</a>
                    <?php else: ?>
                    <a href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>
                    <?php endif; ?>
                  </div> 
                  <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="view-ingredients">Ingredients</a>
                  <?php if( $value['is_invite_only'] == 0 ): ?>
                  <?php if( $value['is_booked'] == 0 ): ?>
                  <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="book-session" >BOOK</a>
                  <?php else: ?>
                  <a href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;BOOKED</i></a>
                  <?php endif; ?>
                  <?php endif; ?>
                </div>
                <div class="date-time">
                  <ul>
                    <li class="first"><?php echo e($value['type']); ?></li>
                    <li class="first"><?php echo e($value['session_date']); ?></li>                    
                  </ul>
                  <ul>
                    <li class="rgt-bdr">Start Time: <?php echo e($value['start_time']); ?></li>
                    <li>End Time: <?php echo e($value['end_time']); ?></li>
                    <?php if( $value['cooking_time'] != '' ): ?>
                    <li>Cooking Time: <span class="special-label btn-warning"><?php echo e($value['cooking_time']); ?> Minutes</span></li>
                    <?php endif; ?>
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
                <div class="date-time">
                  <ul>
                    <?php if( $value['supplies'] ): ?>
                    <li><span class="special-label btn-info">Supplies:</span> <?php echo e($value['supplies']); ?></li>
                    <?php endif; ?>
                  </ul>
                </div>
                <p><?php echo e($value['description']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-md-12">
            <div class="alert alert-danger mt-20"><strong>No Session Exists, Please check back later!</strong></div>
          </div>
        <?php endif; ?>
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
        <form name="frm-book-session" id="frm-book-session" method="post">
          <input type="hidden" name="video_id" id="video_id">
          <input type="hidden" name="timezone" value="" id="userTimezone_cook">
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

<!-- INGREDIENT MODAL -->
  <div class="modal fade" id="ingredientModal" tabindex="-1" role="dialog" aria-labelledby="ingredientModal" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">View Cooking Ingredients</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="accordion" id="accordion-ingredients"></div>
        </div>
      </div>
    </div>  
  </div>
<!-- INGREDIENT MODAL -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>

<script>
  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  $("#userTimezone_cook").val(jstz.determine().name());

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
          $("#wishlist-btn-"+id).html('<a href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>');
        } else {
          toastr.error( resp.message );
        }
      }
    });

  });

  $('#frm-book-session').submit( function(e) {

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

  // Open view ingredients modal
  $(document).on( 'click', '.view-ingredients', function(e) {
    e.preventDefault();
    var unique_id = $(this).attr("id");
    
    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/get-ingredient/')); ?>/"+unique_id,
      dataType: "JSON",
      success: function( resp )
      {
        console.log( resp );
        var edit_ingredient_url = "<?php echo e(url('groupsession/edit-ingredient')); ?>/"+unique_id;

        $("#edit-ingredient").attr( "href", edit_ingredient_url );

        if( resp.error == false ) {

          var data = resp.data;
          var extra = resp.extra;

          var html_data = '';

          for( var i = 0; i < data.length; i++ ) {
            html_data += '<div class="card">';
            html_data += '<div class="card-header" id="headingOne">';
            html_data += '<h5 data-toggle="collapse" data-target="#collapse-'+ data[i].category.id +'" aria-expanded="false">';
            html_data += '<div class="media align-items-center">';
            html_data += '<span class="cate-img-icon"><img src="'+ data[i].category.img_path +'" class="img-fluid" alt=""></span>';

            html_data += '<div class="medi-body">';
            html_data += data[i].category.title;
            html_data += '<span class="text-small"><span id="selected-ingredients">'+ data[i].ingredients.length +'</span>/'+ data[i].cat_total_ingredients +' Ingredients</span>';
            html_data += '</div>';

            html_data += '</div>';
            html_data += '</h5>';
            html_data += '</div>';

            html_data += '<div id="collapse-'+ data[i].category.id +'" class="collapse" data-parent="#accordion-ingredients">';
            html_data += '<div class="card-body ingredients-checkbox">';

            var ingredients = data[i].ingredients;

            for( var j = 0; j < ingredients.length; j++ ) {
              html_data += '<div class="custom-control custom-checkbox">';
              html_data += '<input type="checkbox" checked class="custom-control-input">';
              html_data += '<label class="custom-control-label" for="">'+ ingredients[j].title +'</label>';
              html_data += '</div>';
            }
            html_data += '</div></div></div>';
          }

          if( extra.length > 0 ) {

            var extra_ing_img = "<?php echo e(asset('extra_ingedient.png')); ?>";

            html_data += '<div class="card">';
            html_data += '<div class="card-header" id="headingOne">';
            html_data += '<h5 data-toggle="collapse" data-target="#collapse-extra" aria-expanded="false">';
            html_data += '<div class="media align-items-center">';
            html_data += '<span class="cate-img-icon"><img src="'+ extra_ing_img +'" class="img-fluid" alt=""></span>';

            html_data += '<div class="medi-body">';
            html_data += 'Extra';
            html_data += '<span class="text-small">'+ extra.length +' Ingredients</span>';
            html_data += '</div>';

            html_data += '</div>';
            html_data += '</h5>';
            html_data += '</div>';

            html_data += '<div id="collapse-extra" class="collapse" data-parent="#accordion-ingredients">';
            html_data += '<div class="card-body ingredients-checkbox">';

            for( var j = 0; j < extra.length; j++ ) {
              html_data += '<div class="custom-control custom-checkbox">';
              html_data += '<input type="checkbox" checked class="custom-control-input">';
              html_data += '<label class="custom-control-label" for="">'+ extra[j] +'</label>';
              html_data += '</div>';
            }
            html_data += '</div></div></div>';
          }

          $('#accordion-ingredients').empty();
          $('#accordion-ingredients').html(html_data);

          $("#ingredientModal").modal("show");
        } else {
          toastr.error( resp.message );
          $('#accordion-ingredients').empty();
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