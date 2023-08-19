<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">CREATE GROUP SESSION <span class="title-gradient"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">
      <div class="container">
        <div id='calendar'></div>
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
        <form method="POST" name="session-form" id="session-form">

          <input type="hidden" name="channel_id" value="0">
          <input type="hidden" name="publisher_id" value="<?php echo e(Auth::user()->id); ?>">
          <input type="hidden" id="reqType-0" name="payment_status" value="1">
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
                <input type="checkbox" class="form-check-input" id="is_chat_only_sess" name="is_chat_only">
                <label class="form-check-label form-label" for="is_chat_only_sess">Is Chat Only Session?</label>
              </div>
            </div>
          </div>

          <label class="form-label">Title of Session <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
            </div>
            <input type="text" name="title" id="title" class="form-control border-0" placeholder="Title of Session" value="">
          </div>
          <div id="div-title"></div>

          <label class="form-label">Session Date <span class="valError">*</span></label>
          <div class="input-group input-border mb-3 datepicker">
            <input readonly type="text" id="session_date" name="session_date" class="form-control border-0"
            placeholder="Date of birth" value="<?php echo e(date('Y-m-d')); ?>">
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
          <label class="form-label">Description <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">                            
            <textarea name="description" id="description" class="form-control border-0" rows="3" placeholder="Type here...."></textarea>
          </div>
          <div id="div-description"></div>

          <label class="form-label">Event trailer </label>
          <div class="input-group input-border mb-3">                            
            <input type="file" name="video_url" id="video_url" class="form-control border-0" >
            <input type="hidden" name="trailor_duration" id="trailor_duration" >
          </div>
          <div id="videoSourceWrapper" style="display: none;" >
            <video style="width: 100%;" controls>
              <source id="videoSource"/>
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

  var today_date = new Date();
  today_date.setDate(today_date.getDate()-1);

  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  $("#userTimezone").val(jstz.determine().name());

  $('#session_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
    minDate:today_date
  });

  $('#start_time').timepicki();
  $('#end_time').timepicki();

  /*$('.st-picker').timepicker({
    uiLibrary: 'bootstrap4',
    format: 'hh.MM TT'
  });

  $('.et-picker').timepicker({
    uiLibrary: 'bootstrap4',
    format: 'hh.MM TT'
  });*/

  jQuery.validator.addMethod("decimaltrue", function (value, element) {
    return this.optional(element) || /^\d{0,4}(\.\d{0,2})?$/i.test(value);
  }, "You must include two decimal places");

  $(document).ready( function() {

    $("#booking-form").modal("show");

    // Book session form validation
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
          required: true,
          min: 1
        },
        amount: {
          required: true,
          min: 1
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
          required: "Total user can join is required!",
          min: "Please enter only digits and greater than 0!"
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
        } else if( element.attr("name") == "description" ) {
          error.insertAfter( "#div-description" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Save group session
    $("#session-form").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.group_session.publisher.save')); ?>",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            if( resp.error == false ) {

              var data = resp.data;
              console.log( data )

              $("#session-form")[0].reset();
              toastr.success( resp.message );
              $("#booking-form").modal("hide");

              window.location.href = "<?php echo e(url('groupsession/publisher/waiting' )); ?>/"+data.unique_id;
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }
    });

  });
    
</script>

<script>

  $(document).ready( function() {
    var date = new Date();
    var d = date.getDate();
    var m = date.getMonth();
    var y = date.getFullYear();

    var session_data = <?php echo json_encode($session_array) ?>;
    console.log( session_data );

    var event_array = session_data;

    $('#calendar').fullCalendar({
      themeSystem: 'bootstrap4',
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'month,agendaWeek,agendaDay,listMonth'
      },
      weekNumbers: true,
      eventLimit: true, // allow "more" link when too many events
      selectable: true,
      editable: false,
      events: event_array,
      eventRender: function (event, element) {
        element.attr( 'href', event.url );
        element.attr( 'id', event.id );
        element.click(function() {
          $("#eventInfo").html(event.description);
          $("#eventLink").attr('href', event.url);
          $("#eventContent").dialog({ modal: true, title: event.title, width:350});
        });
      },
      navLinks: true, // can click day/week names to navigate views
      eventLimit: true, // allow "more" link when too many events
      select: function (start, end, jsEvent, view) {
        $("#booking-form").modal("show");
        $("#session_date").val( $.fullCalendar.formatDate( start, "YYYY-MM-DD") );
      }
    });
  });

</script>

<script type="text/javascript">
  $(document).ready( function() {    
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>