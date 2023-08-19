<?php $__env->startSection('content'); ?>
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row justify-content-center">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php /*<img src="<?php echo e($event['picture']); ?>" alt="" class="img-fluid">*/ ?>
            <img src="<?php echo e($event['snapshot']); ?>" alt="" class="img-fluid">
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">SESSION DETAILS
            <?php if( $event['video_url'] != '' ): ?>
              <a href="javascript:void(0)" data-toggle="modal" data-target="#trailorModal" >
                <span class="video-icon"><span class="sidebar-icon sidebar-icon-3"></span></span>
              </a>
            <?php endif; ?>
          </h2>
          <?php if( $event['isbooked'] == 0 ): ?>
          <a href="javascript:void(0)" class="btn btn-default message-btn book-session" id="<?php echo e($event['unique_id']); ?>"><img src="<?php echo e(asset('frontend/images/edit-icon.png')); ?>" alt="" class="img-fluid email-icon">Book</a>
          <?php else: ?>
            <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="btn btn-default message-btn"><i class="fa fa-check">&nbsp; BOOKED</i></a>
          <?php endif; ?>
          <div class="profile-details">
            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Title of Session</p>
                  <ul class="user-data">
                    <li>
                      <span class="">
                        <img src="<?php echo e(asset('frontend/images/ethnically-icon.png')); ?>" alt="" class="img-fluid">
                      </span>
                    </li>
                    <li><?php echo e(ucwords( $event['title'] )); ?>

                      <span class="first"><?php echo e($event['type']); ?></span>
                      <?php if( $event['is_invite_only'] == 1 ): ?>
                        <small class="private-session-mark"> - Private Session</small>
                      <?php endif; ?>
                      <?php if( $event['adult_session'] == 1 ): ?>
                        <small class="adult-session-mark"> - *Must be 18+ to view this content</small>
                      <?php endif; ?>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Session Date</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['session_date']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Start Time</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['start_time']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>End Time</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['end_time']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <?php if( $event['cooking_time'] != '' ): ?>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p>Cooking Time</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e($event['cooking_time']); ?> Minutes</li>
                    </ul>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Flat Joining Fee</p>
                  <ul class="user-data">
                    <?php if($event['session_type']==1): ?>
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/doller-sign.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                    <?php endif; ?>
                    <li><?php if($event['session_type']==0): ?> Free <?php else: ?> <?php echo e($event['amount']); ?> <?php endif; ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Number of Joining Users</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['userjoined']); ?>/<?php echo e($event['total_user_join']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Category</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/occupation.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['category_name']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Wishlisted</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/user-number.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['user_wishlisted']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Description</p>
                  <ul class="user-data">                                        
                    <li><?php echo e($event['description']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <a id="<?php echo e($event['unique_id']); ?>" href="javascript:void(0)" class="btn btn-default mt-2 view-ingredients">Ingredients</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- TRAILER MODAL -->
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
            <source src="<?php echo e($event['video_url']); ?>" >
          </video>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- TRAILER MODAL -->

<!-- modal-booking-form -->
<div class="modal fade" id="booking-form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content modal-color">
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
                <li id="adult_session1" class="adult-session-mark"></li>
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
            
            <?php /*<div class="row">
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
            </div>*/ ?>
            <div class="row" id="paid_session">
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

            <div class="row" id="free_session">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Flat Joining Fee</p>
                  <ul class="user-data">
                    <li>Free</li>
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

<?php $__env->startSection('page-script'); ?>
  <script type="text/javascript">

    $("#userTimezone").val(jstz.determine().name());
    
    $(document).ready( function() {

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
              if(group_session.session_type==0){
                $("#paid_session").hide();
                $("#free_session").show();
              }else{
                $("#paid_session").show();
                $("#free_session").hide();
              }
              if(group_session.adult_session==1) {
                $("#adult_session1").html('*Must be 18+ to view this content');
              }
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

    });
  </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>