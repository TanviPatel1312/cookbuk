

<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">Ingredients <span class="title-gradient"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">

      <?php //echo "<pre>";print_r( $categories );die; ?>

      <div class="accordion" id="accordion-ingredients">
        <div class="my-pantry">
          My Pantry <span id="my-pantry-count">0</span>
        </div>
        <form name="frmCreateCookSession" id="frmCreateCookSession" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="channel_id" value="0">
          <input type="hidden" name="publisher_id" value="<?php echo e(Auth::user()->id); ?>">
          <input type="hidden" id="reqType-0" name="payment_status" value="1">
          <?php /*<input type="hidden" name="timezone" value="" id="userTimezone">*/ ?>
          <input type="hidden" name="select_timezone" value="<?php echo e($session_data['select_timezone']); ?>" id="select_timezone">
          <input type="hidden" name="cooking_time" id="cooking_time_add" value="<?php echo e($session_data['cooking_time']); ?>">
          <input type="hidden" name="title" id="title" value="<?php echo e($session_data['title']); ?>">
          <input type="hidden" name="total_user_join" id="total_user_join" value="<?php echo e($session_data['total_user_join']); ?>">
          <input type="hidden" name="session_type" id="session_type" value="<?php echo e($session_data['session_type']); ?>">
          <input type="hidden" name="amount" id="amount" value="<?php echo e($session_data['amount']); ?>">
          <input type="hidden" name="description" id="description" value="<?php echo e($session_data['description']); ?>">
          <input type="hidden" name="supplies" id="supplies" value="<?php echo e($session_data['supplies']); ?>">
          <input type="hidden" name="type" id="type" value="<?php echo e($session_data['type']); ?>">
          <input type="hidden" name="adult_session" id="adult_session" value="<?php echo e($session_data['adult_session']); ?>">

          <?php $is_invite_only = isset( $session_data['is_invite_only'] ) ? 1 : 0; ?>

          <input type="hidden" name="is_invite_only" id="is_invite_only" value="<?php echo e($is_invite_only); ?>">

          <?php if( count( $categories ) > 0 ): ?>
            <?php foreach( $categories as $key => $value ): ?>
              <div class="card">
                <div class="card-header" id="headingOne">
                  <h5 data-toggle="collapse" data-target="#collapse-<?php echo e($value['id']); ?>">
                    <div class="media align-items-center">
                      <span class="cate-img-icon"><img src="<?php echo e($value['img_path']); ?>" class="img-fluid" alt=""></span>
                      <div class="medi-body">
                        <?php echo e($value['title']); ?>

                        <span class="text-small"><span id="selected-ingredients-<?php echo e($value['id']); ?>">0</span>/<?php echo e(count( $value['ingredients'] )); ?> Ingredients</span>
                      </div>
                    </div>
                  </h5>
                </div>
                <div id="collapse-<?php echo e($value['id']); ?>" class="collapse" data-parent="#accordion-ingredients">
                  <div class="card-body ingredients-checkbox">
                    <?php if( count( $value['ingredients'] ) > 0 ): ?>
                      <?php foreach( $value['ingredients'] as $ke => $val ): ?>
                        <div class="custom-control custom-checkbox">
                          <input name="ingredients[]" type="checkbox" data-cat="<?php echo e($value['id']); ?>" value="<?php echo e($val['id']); ?>" class="custom-control-input checkbox-cat-<?php echo e($value['id']); ?>" id="customCheck-<?php echo e($val['id']); ?>">
                          <label class="custom-control-label" for="customCheck-<?php echo e($val['id']); ?>"><?php echo e($val['title']); ?></label>
                        </div>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div> No Categories </div>
          <?php endif; ?>
          <div id="div-ingredients"></div>

          <label class="form-label">Extra Ingredient</label>
          <div class="input-group control-group after-add-more mb-3">
            <input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">
            <div class="input-group-btn"> 
              <button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> Add</button>
            </div>
          </div>

          <div id="more-ingredients"></div>

          <div class="row">
            <div class="col-md-12">
              <label class="form-label">Session Date <span class="valError">*</span></label>
              <div class="input-group input-border mb-3 datepicker">
                <input readonly type="text" id="session_date" name="session_date" class="form-control border-0"
                placeholder="Session date" value="<?php echo e($session_data['session_date']); ?>">
              </div>
              <div id="div-session_date"></div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 col-sm-12">
              <label class="form-label">Start Time <span class="valError">*</span></label>
              <div class="mb-3">
                <input readonly type="text" name="start_time" id="start_time" class="form-control border-0" value="<?php echo e($session_data['start_time']); ?>">
              </div>
              <div id="div-start_time"></div>
            </div>

            <div class="col-md-6 col-sm-12">
              <label class="form-label">End Time <span class="valError">*</span></label>
              <div class="mb-3">
                <input readonly type="text" name="end_time" id="end_time" class="form-control border-0" value="<?php echo e($session_data['end_time']); ?>">
              </div>
              <div id="div-end_time"></div>
            </div>
          </div>

          <label class="form-label">Event Snapshot </label>
          <div class="input-group input-border mb-3">
            <input type="file" name="snapshot" id="snapshot" class="form-control border-0" accept="image/*" >
          </div>
          <img id="blah" class="mt-2 img-fluid display-none" src="#" />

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
            <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" id="add-ingredient-btn">Submit&nbsp;<i class="fa fa-spinner fa-spin inactive" id="ingredient-spinner"></i></button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script type="text/javascript" src="<?php echo e(asset('common/js/sweetalert.js')); ?>"></script>
  <script type="text/javascript" src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection( 'page-script' ); ?>

<script>

  var cur_date = new Date();
  cur_date.setDate(cur_date.getDate()-1);

  //$("#userTimezone").val(jstz.determine().name());
  $('#session_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
    minDate:cur_date
  });

  $('#start_time').timepicki();
  $('#end_time').timepicki();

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

  $(document).ready( function() {

    // Add more ingredients field
    $(".add-more").click( function() {

      var html_data = '<div class="control-group input-group mb-3" style="margin-top:10px">';
      html_data += '<input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">';
      html_data += '<div class="input-group-btn">';
      html_data += '<button class="btn btn-danger remove" type="button"><i class="glyphicon glyphicon-remove"></i> Remove</button>';
      html_data += '</div>';
      html_data += '</div>';

      $("#more-ingredients").append(html_data);
    });

    $(document).on( "click", ".remove", function() {
      $(this).parents(".control-group").remove();
    });

    jQuery( document ).ajaxStart(function() {
      $('#ingredient-spinner').removeClass('inactive');
      $("#add-ingredient-btn").prop('disabled', true);
    });
    jQuery( document ).ajaxStop(function() {
      $('#ingredient-spinner').addClass('inactive');
      $("#add-ingredient-btn").prop('disabled', false);
    });

    // Preview uploaded image
    $('#snapshot').on('change', function(e) {

      e.preventDefault();

      var file_Sess = this.files[0]; // Get your file here
      var fileExt_Sess = file_Sess.type.split('/')[0]; // Get the file extension

      if( fileExt_Sess != 'image' ) {
        $("#snapshot").val("");
        toastr.error( "Only image type is supported" );
        $("#blah").addClass('display-none');
      } else {
        $('#blah').attr('src', URL.createObjectURL(file_Sess));
        $("#blah").removeClass('display-none');
      }
    });

    // Update my pantry counter
    $("#frmCreateCookSession input:checkbox").on("change", function() {
      updateCounter();

      var category_id = $(this).attr( "data-cat" );
      var cat_class = 'input.checkbox-cat-'+category_id+':checked';

      var len = $(cat_class).length;
      if(len > 0) {
        $("#selected-ingredients-"+category_id).text(len);
      } else {
        $("#selected-ingredients-"+category_id).text('0');
      }
    });

    // Book session form validation
    $("#frmCreateCookSession").validate({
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
    $("#frmCreateCookSession").submit( function(e) {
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
              toastr.success( resp.message );

              window.location.href = "<?php echo e(url('groupsession/publisher/waiting' )); ?>/"+data.unique_id;
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }
    });
    
  });

  function updateCounter() {
    var len = $("#frmCreateCookSession input:checkbox:checked").length;
    if(len > 0) {
      $("#my-pantry-count").text(len);
    } else {
      $("#my-pantry-count").text('0');
    }
  }
  
</script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>