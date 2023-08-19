

<?php $__env->startSection('title', 'Add Festival'); ?>

<?php $__env->startSection('content-header', 'Add Festival'); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('common/css/croppie.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Add New Festival</b>
        <a href="<?php echo e(route('admin.festival.index')); ?>" class="btn btn-default pull-right">View Festivals</a>
      </div>
      <form name="formFestival" id="formFestival" method="POST">
        <input type="hidden" name="timezone" value="" id="userTimezone">

        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Title of Festival <span class="valError">*</span></label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Title of Festival">
            <div id="div-title"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Start Date <span class="valError">*</span></label>
            <input readonly type="text" name="start_date" id="start_date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control">
            <div id="div-start_date"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">End Date <span class="valError">*</span></label>
            <input readonly type="text" name="end_date" id="end_date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control">
            <div id="div-end_date"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Description <span class="valError">*</span></label>
            <textarea name="description" id="description" class="form-control" placeholder="Description"></textarea>
            <div id="div-description"></div>
          </div>

          <div class="form-group">
            <label for="upload">Cover Image <span class="restric">*</span></label>
            <input type="file" class="form-control" name="picture" id="upload">
            <input type="hidden" name="cover_picture" id="cover_picture" value="">
            <img id="img_profile" style="display: none;margin-top: 15px;">
            <div id="div-picture"></div>
          </div>

          <div class="form-group">
            <label for="upload">Trailor Video</label>
            <input type="file" class="form-control" name="trailor_video" id="trailor_video" accept="video/mp4,video/avi">
            <p class="help-block">Upload only .mp4 or .avi video file.</p>
            <div id="videoSourceWrapper" style="display: none;" >
              <video style="width: 50%;" controls>
                <source id="videoSource"/>
              </video>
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

<div id="uploadimageModal" class="modal" role="dialog">
  <div class="modal-dialog" style="width: 80%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Crop Image</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12 text-center">
            <div id="profile_preview"></div>
          </div>
        </div>
        <div class="text-center mt-2">
          <button class="btn btn-primary big-btn crop-picture" type="button" id="uploadProfile" name="uploadProfile">CROP & UPLOAD</button>
        </div>
      </div>
      
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
<script>

  var $source = $('#videoSource');
  var vid = document.createElement('video');

  document.querySelector('#trailor_video').addEventListener('change', function() {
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
        $("#trailor_video").val("");
      } else {        
        $source[0].src = fileURL;
        $source.parent()[0].load();
        $("#videoSourceWrapper").css( "display", "block" );
      }
    };
  });
  
  $('#start_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
    startDate: new Date()
  }).on('changeDate', function (selected) {
    var minDate = new Date( selected.date.valueOf() );
    $('#end_date').datepicker('setStartDate', minDate);
    $('#end_date').val('');
  });

  $('#end_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
  });

  $(document).ready( function () {

    /*** Bind croppie with preview section ***/
    $image_crop = $('#profile_preview').croppie({
      enableOrientation: true,
      viewport: {
        width:840,
        height:430,
        type:'square' //circle
      },
      boundary:{
        width:860,
        height:450
      }
    });

    /**** on selecting profile picture from file input, bind it with croppie preview ***/
    $('#upload').on('change', function(){
      var reader = new FileReader();
      reader.onload = function (event) {
        $image_crop.croppie('bind', {
          url: event.target.result
        }).then(function(){
          console.log('jQuery bind complete');
        });
      }
      reader.readAsDataURL(this.files[0]);
      $('#uploadimageModal').modal('show');
    });

    /*** On crop button click, send request data to crop post route where cropped image is saved in folder and name of image is returned.
    Save name of image in hidden input to get it in request data on edit profile form submit.
    Show prview image after updating src attribute which was hidden by us in beggining of this script ***/
    $('.crop-picture').click(function(event){
      $image_crop.croppie('result', {
        type: 'canvas',
        size: 'viewport'
      }).then(function(response){
        $.ajax({
          url:"<?php echo e(route('admin.festival.cropimage')); ?>",
          type: "POST",
          data:{ "image": response, "_token" : "<?php echo e(csrf_token()); ?>" },
          success:function(data)
          {
            var res = $.parseJSON(data);
            console.log(res);
            $('#uploadimageModal').modal('hide');

            $('#img_profile').css( "display", "block" );
            $('#img_profile').attr( "src", res.cover_picture );
            $('#cover_picture').val( res.cover_picture );
          }
        });
      })
    });

    // Book session form validation
    $("#formFestival").validate({
      errorClass: "valError",
      rules: {
        title: {
          required: true
        },
        start_date: {
          required: true
        },
        end_date: {
          required: true
        },
        description: {
          required: true,
          minlength: 24
        },
        picture: {
          required: true
        },
        cover_picture: {
          required: true
        }
      },
      messages: {
        title: {
          required: "Title is required!",
        },
        start_date: {
          required: "Start date is required!"
        },
        end_date: {
          required: "End date is required!"
        },
        description: {
          required: "Description is required!"
        },
        picture: {
          required: "Cover image is required!"
        },
        cover_picture: {
          required: "Cover image is required!"
        },
        
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "title" ) {
          error.insertAfter( "#div-title" );
        } else if( element.attr("name") == "start_date" ) {
          error.insertAfter( "#div-start_date" );
        } else if( element.attr("name") == "end_date" ) {
          error.insertAfter( "#div-end_date" );
        } else if( element.attr("name") == "picture" ) {
          error.insertAfter( "#div-picture" );
        } else if( element.attr("name") == "cover_picture" ) {
          error.insertAfter( "#div-picture" );
        } else if( element.attr("name") == "description" ) {
          error.insertAfter( "#div-description" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Save group session
    $("#formFestival").submit( function(e) {
      e.preventDefault();
      
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.festival.save')); ?>",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            if( resp.error == false ) {

              $("#formFestival")[0].reset();
              toastr.success( resp.message );

              window.setTimeout( function() {
                window.location = "<?php echo e(route('admin.festival.index')); ?>";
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