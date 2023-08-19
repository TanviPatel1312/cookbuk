<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php if( Auth::user()->picture != '' ): ?>
              <img src="<?php echo e(asset(Auth::user()->picture)); ?>" alt="" class="img-fluid">
            <?php else: ?>
              <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">LIST OF SESSION</h2>
          <a href="<?php echo e(route('user.group_session.publisher.calendar')); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/back-icon.png')); ?>" alt="" class="img-fluid email-icon">Add New Session</a>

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
                  <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="invite-modal">Invite</a>
                  <?php if( $value['token'] == '' ): ?>
                    <a href="<?php echo e(url('groupsession/publisher/waiting')); ?>/<?php echo e($value['unique_id']); ?>">Start</a>
                  <?php else: ?>
                    <a href="<?php echo e(url('groupsession/publisher/start')); ?>?token=<?php echo e($value['token']); ?>&unique_id=<?php echo e($value['unique_id']); ?>&session_id=<?php echo e($value['sessionId']); ?>&tokbox_key=<?php echo e(Setting::get( 'tokbox_key' )); ?>&session_end_time=<?php echo e($value['session_end_time']); ?>">Re-Join</a>
                  <?php endif; ?>
                  <?php if( $value['users_joined'] == 0 ): ?>
                    <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="edit">Edit</a>
                    <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="delete">Delete</a>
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
                    <li class="rgt-bdr">
                      <a href="<?php echo e(url('groupsession/publisher/userWishlisted')); ?>/<?php echo e($value['unique_id']); ?>">
                        <i class="fa fa-heart"></i> <span class="web-text">Wishlisted: <?php echo e($value['users_saved_session']); ?></span>
                      </a>
                    </li>
                    <li>Payment Amount: <span class="red">$<?php echo e($value['amount']); ?></span> </li>
                  </ul>
                </div>
                <p><?php echo e($value['description']); ?></p>
              </div>

            <?php endforeach; ?>
            </div>
          <?php endif; ?>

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
        <h5 class="modal-title" id="exampleModalLabel">Session Booking</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" name="session-form" id="session-form" enctype="multipart/form-data">
          <input type="hidden" name="id" id="id">
          <input type="hidden" name="timezone" value="" id="userTimezone">

          <div class="row">
            <div class="col-md-6">
              <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="is_invite_only" name="is_invite_only">
                <label class="form-check-label form-label" for="is_invite_only">Is Private Session?</label>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="is_chat_only" id="is_chat_only_sess" >
                <label class="form-check-label form-label" for="is_chat_only_sess">Is Chat Only Session?</label>
              </div>
            </div>
          </div>

          <label class="form-label">Title of Session <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
            </div>
            <input type="text" name="title" id="session_title" class="form-control border-0" >
          </div>
          <div id="div-title"></div>

          <label class="form-label">Session Date <span class="valError">*</span></label>
          <div class="input-group input-border mb-3 datepicker">
            <input readonly type="text" id="session_date" name="session_date" class="form-control border-0"
            placeholder="Date of birth">
          </div>
          <div id="div-session_date"></div>

          <div class="row">
            <div class="col-md-6">
              <label class="form-label">Start Time <span class="valError">*</span></label>
              <div class="mb-3">
                <input readonly type="text" name="start_time" id="start_time" class="form-control border-0 st-picker">
              </div>
              <div id="div-start_time"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label">End Time <span class="valError">*</span></label>
              <div class="mb-3">
                <input readonly type="text" name="end_time" id="end_time" class="form-control border-0 et-picker">
              </div>
              <div id="div-end_time"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Maximum Number of Joining Users <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-number.png')); ?>" alt="" class="img-fluid"></span>                         
                </div>
                <input type="text" name="total_user_join" id="total_user_join" class="form-control border-0" placeholder="Number of Users" value="" onkeypress='return event.charCode >= 48 && event.charCode <= 57'>
              </div>
              <div id="div-total_user_join"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Flat Joining Fee <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/doller-sign.png')); ?>" alt="" class="img-fluid"></span>                         
                </div>
                <input type="text" name="amount" id="amount" class="form-control border-0" placeholder="Joining fees">
              </div>
              <div id="div-amtfield"></div>              
            </div>

          </div>
          <label class="form-label">Description</label>
          <div class="input-group input-border mb-3">                            
            <textarea name="description" id="session_desc" class="form-control border-0" rows="3" placeholder="Type here...."></textarea>
          </div>

          <label class="form-label">Event trailer </label>
          <div class="input-group input-border mb-3">
            <input type="file" name="video_url" id="video_url" class="form-control border-0" accept="video/*" >
            <input type="hidden" name="trailor_duration" id="trailor_duration" >
          </div>
          <div id="videoSourceWrapper">
            <video style="width: 100%;" controls>
              <source id="videoSource" src="" />
            </video>
          </div>

          <div class="text-center mt-5 mb-4">
            <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" id="submit-btn">Submit&nbsp;<i class="fa fa-spinner fa-spin inactive" id="spinner"></i></button>
            <button type="reset" class="btn btn-default big-btn black-btn min-wid-btn">RESET</button>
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

<!-- INVITE MODAL -->
  <div class="modal fade" id="inviteModal" tabindex="-1" role="dialog" aria-labelledby="inviteModal" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Invite Users To Session</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <form name="send-invitation" id="send-invitation" method="post" >
            <input type="hidden" name="unique_id" id="unique_id">
            <input type="hidden" name="timezone" value="" id="userTimezone">
            <div class="profile-details">

              <div class="profile-box pt-0">
                <p>Title of Session</p>
                <ul class="user-data">
                  <li>
                    <span class=""><img src="<?php echo e(asset('frontend/images/certy-icon.png')); ?>" alt="" class="img-fluid"></span>
                  </li>
                  <li id="session_title_inv"></li>
                </ul>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p>Flat Joining Fee</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/doller-sign-grey.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li id="amount_inv"></li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="profile-box">
                    <p>Date</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/calendar-icon-grey.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li id="session_date_inv"></li>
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
                        <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-grey.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li id="start_time_inv"></li>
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
                      <li id="end_time_inv"></li>
                    </ul>
                  </div>
                </div>
              </div>

              <div class="profile-box">
                <label class="form-label">Invitation Link</label>
                  <input type="text" readonly id="invitation_url" class="form-control border-0" >
                </div>
                <div id="div-title"></div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="text-center mt-3 mb-3 invite-user-tooltip">
                    <button class="btn btn-default big-btn" type="button" onclick="myFunction()" onmouseout="outFunc()">
                    <span class="tooltiptext" id="myTooltip">Copy to clipboard</span>Copy Invitation Link</button>
                  </div>
                </div>
              </div>

            </div>
          </form>              
        </div>
      </div>
    </div>  
  </div>
<!-- INVITE MODAL -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('common/plugins/timepicki/css/timepicki.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('frontend/js/moment.min.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/fullcalendar.min.js')); ?>"></script>
  <script src="<?php echo e(asset('common/plugins/timepicki/js/timepicki.js')); ?>"></script>
<?php $__env->stopPush(); ?>


<?php $__env->startSection('page-script'); ?>

<script>
  $('#start_time').timepicki();
  $('#end_time').timepicki();

  function myFunction() {
    var copyText = document.getElementById("invitation_url");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");

    var copied = "Copied: " + copyText.value;
    toastr.success( copied );
  }

  function outFunc() {
    var tooltip = document.getElementById("myTooltip");
    tooltip.innerHTML = "Copy to clipboard";
  }
</script>

<script>

  var $source = $('#videoSource');
  var vid = document.createElement('video');

  document.querySelector('#video_url').addEventListener('change', function() {
    // create url to use as the src of the video
    var fileURL = URL.createObjectURL( this.files[0] );
    vid.src = fileURL;
    // wait for duration to change from NaN to the actual duration
    vid.ondurationchange = function() {
      var vid_duration = this.duration;
      // alert(this.duration);
      $("#trailor_duration").val( vid_duration );

      if( vid_duration > 180 ) {
        toastr.error( "Video duration can not be greater than 3 minutes" );
        $source[0].src = '';
        $source.parent()[0].load();
        $("#videoSourceWrapper").css( "display", "none" );
        $("#video_url").val("");
      } else {
        $source[0].src = fileURL;
        $source.parent()[0].load();
        $("#videoSourceWrapper").css( "display", "block" );
      }
    };
  });

  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  $("#userTimezone").val(jstz.determine().name());

  var today_date = new Date();
  today_date.setDate( today_date.getDate()-1 );

  $('#session_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
    minDate:today_date
  });

  /*$('.st-picker').timepicker({
    uiLibrary: 'bootstrap4',
  });

  $('.et-picker').timepicker({
    uiLibrary: 'bootstrap4'
  });*/

  jQuery.validator.addMethod("decimaltrue", function (value, element) {
    return this.optional(element) || /^\d{0,4}(\.\d{0,2})?$/i.test(value);
  }, "You must include two decimal places");

  // Open edit session modal
  $(document).on( 'click', '.edit', function(e) {
    e.preventDefault();

    var id = $(this).attr("id");

    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/edit')); ?>/"+id,
      dataType: "JSON",
      success: function( resp )
      {
        // console.log( resp );
        if( resp.error == false ) {
          var data = resp.data;

          $("#id").val( data.id );
          $("#is_invite_only").prop("checked", data.is_invite_only);
          $("#is_chat_only_sess").prop("checked", data.is_chat_only);
          $("#session_title").val( data.title );
          $("#session_date").val( data.session_date );
          $("#start_time").val( resp.start_time );
          $("#end_time").val( resp.end_time );
          $("#total_user_join").val( data.total_user_join );
          $("#amount").val( data.amount );
          $("#session_desc").val( data.description );

          $("#booking-form").modal("show");

        } else {
          toastr.error( resp.message );
        }
      }
    });
  });

  // Update session form validation
  $("#session-form").validate({
    errorClass: "valError",
    rules: {
      title: {
        required: true
      },
      session_date: {
        required: true
      },
      start_time: {
        required: true
      },
      end_time: {
        required: true
      },
      total_user_join: {
        required: true
      },
      amount: {
        required: true,
        min: 1,
        decimaltrue: true
      },
      description: {
        required: true,
        minlength: 24
      }
    },
    messages: {
      title: {
        required: "Title is required!",
      },
      session_date: {
        required: "Date is required!"
      },
      start_time: {
        required: "Start time is required!"
      },
      end_time: {
        required: "End time is required!"
      },
      total_user_join: {
        required: "Total user can join is required!"
      },
      amount: {
        required: "Amount is required!",
        min: "Please enter only digits and greater than 0!"
      },
      description: {
        required: "Description is required!"
      }
    },
    errorPlacement: function( error, element ) {
      if( element.attr("name") == "title" ) {
        error.insertAfter( "#div-title" );
      } else if( element.attr("name") == "session_date" ) {
        error.insertAfter( "#div-session_date" );
      } else if( element.attr("name") == "start_time" ) {
        error.insertAfter( "#div-start_time" );
      } else if( element.attr("name") == "end_time" ) {
        error.insertAfter( "#div-end_time" );
      } else if( element.attr("name") == "total_user_join" ) {
        error.insertAfter( "#div-total_user_join" );
      } else if( element.attr("name") == "amount" ) {
        error.insertAfter( "#div-amtfield" );
      } else {
        error.insertAfter( element );
      }
    }
  });

  // Update group session
  $(document).on( 'submit', '#session-form', function(e) {
    e.preventDefault();

    if( $(this).valid() ) {
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.group_session.publisher.update')); ?>",
        data: new FormData( this ),
        dataType: "JSON",
        cache: false,
        processData: false,
        contentType: false,
        success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {

              window.location.reload();

              var data = resp.data;

              if( data.length > 0 ) {
                var html_data = '';

                for( var i = 0; i < data.length; i++ ) {
                  html_data += '<div class="data-list">';
                  html_data += '<div class="list-box">';
                  html_data += '<h2 class="sml-ttl">' + data[i].title;

                  if( data[i].video_url != '' ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="show-trailer" >';
                    html_data += '<i class="fa fa-play"></i>';
                    html_data += '</a>';
                  }

                  html_data += '</h2>';

                  if( data[i].status == 0 ) {
                    html_data += '<a href="<?php echo e(url("groupsession/publisher/waiting")); ?>/'+ data[i].unique_id +'">Start</a>';
                  }

                  if( data[i].users_joined == 0 ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="edit">Edit</a>';
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="delete">Delete</a>';
                  }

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
                  html_data += '<li>Payment Amount: <span class="red">$'+ data[i].amount +'</span> </li>';
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<p>'+ data[i].description +'</p>';
                  html_data += '</div>';
                }

                $("#session-section").empty();
                $("#session-section").html(html_data);
              } else {
                $("#session-section").empty();
              }

              $("#booking-form").modal("hide");

              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
              window.location.reload();
            }
          }
      });
    }
  });

  /* Delete session */
  $(document).on( 'click', '.delete', function(e) {
    e.preventDefault();
    var id = $(this).attr("id");
    var url = "<?php echo e(url('groupsession/delete')); ?>/"+id;
    var timezone = $("#userTimezone").val();

    swal({
      title: "Sure want to delete?",
      text: "You will not be able to recover this once deleted!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $.ajax({
          type: "DELETE",
          url: url,
          data: { timezone: timezone },
          dataType: "JSON",
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              window.location.reload();

              var data = resp.data;

              if( data.length > 0 ) {
                var html_data = '';

                for( var i = 0; i < data.length; i++ ) {
                  html_data += '<div class="data-list">';
                  html_data += '<div class="list-box">';
                  html_data += '<h2 class="sml-ttl">' + data[i].title;

                  if( data[i].video_url != '' ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="show-trailer" >';
                    html_data += '<i class="fa fa-play"></i>';
                    html_data += '</a>';
                  }

                  html_data += '</h2>';
                  
                  if( data[i].status == 0 ) {
                    html_data += '<a href="<?php echo e(url("groupsession/publisher/waiting")); ?>/'+ data[i].unique_id +'">Start</a>';
                  }

                  if( data[i].users_joined == 0 ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="edit">Edit</a>';
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="delete">Delete</a>';
                  }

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
                  html_data += '<li>Payment Amount: <span class="red">$'+ data[i].amount +'</span> </li>';
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<p>'+ data[i].description +'</p>';
                  html_data += '</div>';
                }

                $("#session-section").empty();
                $("#session-section").html(html_data);
              } else {
                $("#session-section").empty();
              }

              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
              window.location.reload();
            }
          }
        });
      } 
      else {
        swal("Cancelled", "Your session is safe :)", "error");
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

  // Open invite user modal
  $(document).on( 'click', '.invite-modal', function(e) {
    e.preventDefault();
    var unique_id = $(this).attr("id");
    
    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/publisher/invite-popup')); ?>/"+unique_id,
      dataType: "JSON",
      success: function( resp )
      {
        console.log( resp );
        if( resp.error == false ) {

          var group_session = resp.data;

          $("#invitation_url").val( resp.invitation_url );
          $("#video_id").val( group_session.unique_id );
          $("#session_title_inv").html( group_session.title );
          $("#session_date_inv").html( group_session.session_date );
          $("#start_time_inv").html( group_session.start_time );
          $("#end_time_inv").html( group_session.end_time );
          $("#amount_inv").html( group_session.amount );

          $("#inviteModal").modal("show");
        } else {
          toastr.error( resp.message );
        }
      }
    });
  });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>