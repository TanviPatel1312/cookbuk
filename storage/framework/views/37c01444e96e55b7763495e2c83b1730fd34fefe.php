<?php $__env->startSection('title', 'Edit Occupation'); ?>

<?php $__env->startSection('content-header', 'Edit Occupation'); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datepicker/datepicker3.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/css/croppie.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Edit Existing Occupations</b>
        <a href="<?php echo e(route('admin.occupation.index')); ?>" class="btn btn-default pull-right">View Occupation</a>
      </div>
      <form name="formOccupation" id="formOccupation" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id" value="<?php echo e($occupation->id); ?>">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Name <span class="valError">*</span></label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name" value="<?php echo e($occupation->name); ?>">
            <div id="div-name"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputFile">Image</label>
            <input type="file" name="picture" id="upload">
            <p class="help-block">Upload image for above category.</p>
            <?php $img_src = $occupation->picture != '' ? $occupation->picture : asset('placeholder.png'); ?>
            <img id="img_profile" src="<?php echo e($img_src); ?>" >
            <div id="div-picture"></div>
            <input type="hidden" name="picture_path" id="picture_path" value="">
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
  <div class="modal-dialog">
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

<script src="<?php echo e(asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')); ?>"></script> 
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script>
  $(document).ready( function () {

    /*** Bind croppie with preview section ***/
    $image_crop = $('#profile_preview').croppie({
      enableOrientation: true,
      viewport: {
        width:440,
        height:330,
        type:'square' //circle
      },
      boundary:{
        width:460,
        height:350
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
          url:"<?php echo e(route('admin.occupation.cropimage')); ?>",
          type: "POST",
          data:{ "image": response, "_token" : "<?php echo e(csrf_token()); ?>" },
          success:function(data)
          {
            $('#uploadimageModal').modal('hide');

            $('#img_profile').css( "display", "block" );
            $('#img_profile').attr( "src", data );
            $('#picture_path').val( data );
          }
        });
      })
    });

    $('#formOccupation').validate({
      debug: false,
      errorClass: 'valError',
      rules: {
        name: {
          required: true,
          remote: {
            async: false,
            url:  "<?php echo e(route('admin.occupation.checkname')); ?>",
            type: "POST",
            data: {
              name: function () {
                return $("#name").val();
              },
              id: function() {
                return $("#id").val();
              }
            }
          }
        }
      },
      messages: {
        name: {
          required: "Name is required!",
          remote: "Occupation already exists!"
        }
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.appendTo(element.parent()).addClass('text-danger');
      },
      submitHandler: function (e) {
        $("button[name='submit']").attr("disabled", "disabled").button('refresh');
        return true;
      },
    });

    // Submit occupation form
    $("#formOccupation").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.occupation.update')); ?>",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href = "<?php echo e(route('admin.occupation.index')); ?>";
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

function loadFile(event, id){
    // alert(event.files[0]);
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById(id);
      // alert(output);
      output.src = reader.result;
      //$("#c4-header-bg-container .hd-banner-image").css("background-image", "url("+this.result+")");
    };
    reader.readAsDataURL(event.files[0]);
}

</script>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>