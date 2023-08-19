<?php $__env->startSection('title', 'Add Ad'); ?>

<?php $__env->startSection('content-header', 'Add Ad'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">

  <div class="col-md-12">

    <div class="box box-primary">

      <div class="box-header label-primary">
        <b style="font-size:18px;"><?php echo $__env->yieldContent('title'); ?></b>
        <a href="<?php echo e(route('admin.ads.index')); ?>" class="btn btn-default pull-right">View Ads</a>
      </div>

      <form id="formAd" name="formAd" class="form-horizontal" method="POST" enctype="multipart/form-data" role="form">
        <input type="hidden" name="id" id="id" value="<?php echo e($ad['id']); ?>">
        <div class="box-body">
          <div class="row">
            <div class="col-lg-12">

              <div class="form-group">
                <div class="col-lg-12">
                  <label for="occupation">Duration <span class="restric">*</span></label>
                  <select required name="duration" id="duration" class="form-control" placeholder="Select Duration">
                    <option selected disabled >Select Duration</option>
                    <option <?php if( $ad['duration'] == 30 ) { echo "Selected"; } ?> value="30">30 Seconds</option>
                    <option <?php if( $ad['duration'] == 60 ) { echo "Selected"; } ?> value="60">1 Minute</option>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <div class="col-lg-12">
                  <label for="email">Categories <span class="restric">*</span></label>
                  <select required name="categories[]" class="form-control" id="categories" multiple>
                    <?php $cat_arr = explode( ",", $ad['categories'] ); ?>
                    <?php foreach( $categories as $key => $value ): ?>
                    <option <?php if( in_array( $value['id'], $cat_arr ) ) { echo "Selected"; } ?> value="<?php echo e($value['id']); ?>"><?php echo e($value['name']); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <div class="col-lg-12">
                  <label for="upload">Ad Video <span class="restric">*</span></label>
                  <input type="file" class="form-control" name="ad_path" id="ad_path" accept="video/mp4,video/avi">
                  <p class="help-block">Upload only .mp4 or .avi video file.</p>
                  <video width="320" height="auto" controls="">
                    <source src="<?php echo e($ad['ad_path']); ?>" type="video/mp4">
                  </video>
                </div>
              </div>

            </div>
            <div class="clearfix"></div>
            <br>
          </div>

          <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary"><?php echo e(tr('submit')); ?></button>
          </div>
          <input type="hidden" name="timezone" value="" id="userTimezone">        
        </div>
      </form>
    </div>
  </div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>

<script>

  $(document).ready(function () {

    $('#duration').select2();
    $('#categories').select2();

    
    $('#formAd').validate({
      debug: false,
      rules: {
        duration: {
          required: true
        },
        "categories[]": {
          required: true
        }
      },
      messages: {
        duration: {
          required: "Duration is required!"
        },
        "categories[]": {
          required: "Categories is required!"
        }
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.appendTo(element.parent()).addClass('text-danger');
      },
      submitHandler: function (e) {
        $("button[name='submit']").attr("disabled", "disabled").button('refresh');
        return true;
      }
    });

    $("#formAd").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.ads.update')); ?>",
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            // console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href= "<?php echo e(route( 'admin.ads.index' )); ?>";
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
  $(document).ready(function() {
    var dMin = new Date().getTimezoneOffset();
    var dtz = -(dMin/60);
    $("#userTimezone").val(jstz.determine().name());
  });

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>