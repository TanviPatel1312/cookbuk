<?php $__env->startSection('title', 'Add Featured Event'); ?>

<?php $__env->startSection('content-header', 'Add Featured Event'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Add New Featured Event</b>
        <a href="<?php echo e(route('admin.event.index')); ?>" class="btn btn-default pull-right">View Event</a>
      </div>
      <form name="formEvent" id="formEvent" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="channel_id" value="0">
        <input type="hidden" id="reqType-0" name="payment_status" value="1">
        <input type="hidden" name="timezone" value="" id="userTimezone">

        <div class="box-body">

          <div class="form-group">
            <label for="email">User <span class="restric">*</span></label>
            <select required name="user_id" class="form-control" id="user_id" placeholder="Select user">
              <option selected disabled> Select User </option>
              <?php foreach( $users as $key => $value ): ?>
              <option value="<?php echo e($value['id']); ?>"><?php echo e($value['name']); ?></option>
              <?php endforeach; ?>
            </select>
            <div id="div-user_id"></div>
          </div>
          
          <div class="form-group">
            <label for="exampleInputEmail1">Title of Event <span class="valError">*</span></label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Enter Title of event">
            <div id="div-title"></div>
          </div>
          <div class="form-group">
            <label for="session_type">Timezone  <span class="valError">*</span></label>
            <select name="select_timezone" id="select_timezone" class="form-control custom-select border-0" autocomplete="off" >
              <option value="">Select Timezone</option>
              <?php foreach($timezones as $timezone): ?>
                <option value="<?php echo e($timezone->timezone); ?>">(<?php echo e($timezone->utc); ?>) <?php echo e($timezone->timezone); ?></option>
              <?php endforeach; ?>
            </select>
            <div id="div-select_timezone"></div>
          </div>
          <div class="form-group">
            <label for="exampleInputEmail1">Session Date <span class="valError">*</span></label>
            <input readonly type="text" name="session_date" id="session_date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control" placeholder="Enter Title of event">
            <div id="div-session_date"></div>
          </div>

          <div class="bootstrap-timepicker">
            <div class="form-group">
              <label>Start Time</label>
              <div class="input-group">
                <input name="start_time" id="start_time" type="text" class="form-control st-picker">
                <div class="input-group-addon">
                  <i class="fa fa-clock-o"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="bootstrap-timepicker">
            <div class="form-group">
              <label>End Time</label>
              <div class="input-group">
                <input name="end_time" id="end_time" type="text" class="form-control et-picker">
                <div class="input-group-addon">
                  <i class="fa fa-clock-o"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Maximum Number of Joining Users <span class="valError">*</span></label>
            <input  type="text" name="total_user_join" id="total_user_join" min="1" class="form-control" onkeypress='return event.charCode >= 48 && event.charCode <= 57' placeholder="Number of Users" >
            <div id="div-total_user_join"></div>
          </div>
          <div class="form-group">
            <label for="session_type">Event Type  <span class="valError">*</span></label>
            <select name="session_type" class="form-control" id="session_type" onchange="sessionType(this.value)">
              <option value="1">Paid</option>
              <option value="0">Free</option>
            </select>
            <div id="div-session_type"></div>
          </div>
          <div class="form-group">
            <label for="exampleInputEmail1">Flat Joining Fee <span class="valError">*</span></label>
            <input type="text" name="amount" id="amount" min="1" class="form-control" placeholder="Joining fees" >
            <div id="div-amtfield"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Description <span class="valError">*</span></label>
            <textarea name="description" id="description" class="form-control" placeholder="Description"></textarea>
            <div id="div-description"></div>
          </div>

          <div class="form-group">
            <label for="upload">Trailor Video</label>
            <input type="file" class="form-control" name="video_url" id="video_url" accept="video/mp4,video/avi">
            <p class="help-block">Upload only .mp4 or .avi video file.</p>
            <div id="videoSourceWrapper" style="display: none;" >
              <video style="width: 50%;" controls>
                <source id="videoSource"/>
              </video>
            </div>
            <input type="hidden" name="trailor_duration" id="trailor_duration" >
          </div>

        </div>
        <!-- /.box-body -->

        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-css/plugins/timepicker/bootstrap-timepicker.min.css')); ?>">
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-css/plugins/timepicker/bootstrap-timepicker.min.js')); ?>"></script>
<script>
  function sessionType(val){
    if(val==0){
      $("#amount").prop("readonly", true);
      $('#amount').val('');
      $('#amount').css('background-color', '#e9e9e9');
    }else if(val==1){
      $("#amount").prop("readonly", false);
      $('#amount').css('background-color', '#fff');
    }
  }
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

  //Timepicker
  $('.st-picker').timepicker({
    showInputs: false,
    minuteStep: 1,
    showMeridian: true
  });

  $('.et-picker').timepicker({
    showInputs: false,
    minuteStep: 1,
    showMeridian: true
  });

  var today_date = new Date();

  jQuery.validator.addMethod("decimaltrue", function (value, element) {
    return this.optional(element) || /^\d{0,4}(\.\d{0,2})?$/i.test(value);
  }, "You must include two decimal places");

  $('#session_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
    startDate:today_date
  });

  $(document).ready( function () {

    // Book session form validation
    $("#formEvent").validate({
      errorClass: "valError",
      rules: {
        user_id: {
          required: true
        },
        select_timezone: {
          required: true
        },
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
          required: {
            depends: () => parseInt($('#session_type').val(), 10) > 0
          },
          min: 1,
          decimaltrue: true
        },
        description: {
          required: true,
          minlength: 24
        }
      },
      messages: {
        user_id: {
          required: "User is required!",
        },
        title: {
          required: "Title is required!",
        },
        select_timezone: {
          required: "Timezone is required!",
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
        if( element.attr("name") == "user_id" ) {
          error.insertAfter( "#div-user_id" );
        } else if( element.attr("name") == "title" ) {
          error.insertAfter( "#div-title" );
        }else if( element.attr("name") == "select_timezone" ) {
          error.insertAfter( "#div-select_timezone" );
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
    $("#formEvent").submit( function(e) {
      e.preventDefault();
      
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.event.save')); ?>",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            if( resp.error == false ) {

              $("#formEvent")[0].reset();
              toastr.success( resp.message );

              window.setTimeout( function() {
                window.location = "<?php echo e(route('admin.event.index')); ?>";
              }, 1000 );

            } else {
              toastr.error( resp.message );
            }
          }
        });
      }

    });
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>