

<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <h2 class="box-title">SAVED SESSIONS</h2>

      <div id="wishlist-data-section">
        <?php if( count( $session_list ) > 0 ): ?>
        <?php //echo "<pre>";print_r( $session_list );die; ?>
          <?php foreach( $session_list as $key => $value ): ?>
            <div class="row align-items-center">
              <div class="col-md-3 text-center">
                <div class="profile-img-2">
                  <img src="<?php echo e($value['snapshot']); ?>" alt="" class="img-fluid">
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
                      <?php echo e($value['title']); ?>

                      <?php if( $value['is_invite_only'] == 1 ): ?>
                        <small class="private-session-mark"> - Private Session</small>
                      <?php endif; ?>
                      <?php if( $value['video_url'] != '' ): ?>
                        <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="show-trailer" >
                          <i class="fa fa-play"></i>
                        </a>
                      <?php endif; ?>
                    </h2>
                    <?php if( $value['is_invite_only'] == 0 ): ?>
                      <?php if( $value['is_booked'] == 0 ): ?>
                        <a href="<?php echo e($value['url']); ?>" class="book-session" >BOOK</a>
                      <?php else: ?>
                        <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;BOOKED</i></a>
                      <?php endif; ?>
                    <?php else: ?>
                      <?php if( $value['is_booked'] == 1 ): ?>
                        <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;BOOKED</i></a>
                      <?php endif; ?>
                    <?php endif; ?>
                    <a href="javascript:void(0)" id="<?php echo e($value['wishlist_id']); ?>" class="remove-session" >REMOVE</a>
                    <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="view-ingredients">Ingredients</a>
                  </div>
                  <div class="date-time">
                    <ul>
                      <li class="first"><?php echo e($value['type']); ?></li>
                      <li class="first"><?php echo e($value['session_date']); ?></li>
                    </ul>
                    <ul>
                      <li class="rgt-bdr">Start Time: <?php echo e($value['start_time']); ?></li>
                      <li class="rgt-bdr">End Time: <?php echo e($value['end_time']); ?></li>
                      <?php if( $value['cooking_time'] != '' ): ?>
                        <li>Cooking Time: <span class="special-label btn-warning"><?php echo e($value['cooking_time']); ?> Minutes</span></li>
                      <?php endif; ?>
                    </ul>
                  </div>
                  <div class="date-time">
                    <ul>
                      <li class="rgt-bdr">Number of Joining Users: <span><?php echo e($value['users_joined']); ?>/<?php echo e($value['total_user_join']); ?></span></li>
                      <li class="rgt-bdr">
                        <i class="fa fa-heart"></i> <span class="web-text">Wishlisted: <?php echo e($value['users_saved_session']); ?></span>
                      </li>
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
                  html_data += '<img src="'+ data[i].snapshot +'" alt="" class="img-fluid">';

                  html_data += '<span>'+ data[i].host_name;
                  if( data[i].is_admin_verified ) {
                    html_data += '<img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">';
                  }
                  html_data += '</span>';

                  html_data += '</div>';
                  html_data += '</div>';
                  html_data += '<div class="col-md-9">';
                  html_data += '<div class="data-list">';
                  html_data += '<div class="list-box">';

                  html_data += '<h2 class="sml-ttl">';

                  html_data += data[i].title;

                  if( data[i].is_invite_only == 1 ) {
                    html_data += '<small class="private-session-mark"> - Private Session</small>';
                  }

                  if( data[i].video_url != "" ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="show-trailer" ><i class="fa fa-play"></i></a>';
                  }

                  html_data += '</h2>';

                  if( data[i].is_invite_only == 0 ) {
                    if( data[i].is_booked == 0 ) {
                      html_data += '<a href="'+ data[i].url +'" class="book-session">BOOK</a>';
                    } else {
                      html_data += '<a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;BOOKED</i></a>';
                    }
                  } else {
                    if( data[i].is_booked == 1 ) {
                      html_data += '<a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;BOOKED</i></a>';
                    }
                  }

                  html_data += '<a href="javascript:void(0)" id="'+ data[i].wishlist_id +'" class="remove-session">REMOVE</a>';
                  html_data += '</div>';
                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="first">'+ data[i].type +'</li>';
                  html_data += '<li class="first">'+ data[i].session_date +'</li>';
                  html_data += '</ul>';
                  html_data += '<ul>';
                  html_data += '<li class="rgt-bdr">Start Time: '+ data[i].start_time +'</li>';
                  html_data += '<li class="rgt-bdr">&nbsp;End Time: '+ data[i].end_time +'</li>';

                  if( data[i].cooking_time != '' ) {
                    html_data += '<li>&nbsp;Cooking Time: <span class="special-label btn-warning">'+ data[i].cooking_time +' Minutes</span></li>';
                  }
                  
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="rgt-bdr">Number of Joining Users: <span>'+ data[i].users_joined +'/'+ data[i].total_user_join +'</span></li>';
                  html_data += '<li class="rgt-bdr">&nbsp;<i class="fa fa-heart"></i> <span class="web-text">Wishlisted: '+ data[i].users_saved_session +'</span></li>';
                  html_data += '<li>&nbsp;Payment Amount: <span class="red">$'+ data[i].amount +'</span> </li>';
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>