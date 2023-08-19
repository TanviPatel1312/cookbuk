

<?php $__env->startSection('title', 'Edit Ingredient Category'); ?>

<?php $__env->startSection('content-header', 'Edit Ingredient Category'); ?>

<?php $__env->startSection('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('common/css/croppie.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('common/plugins/colorpicker/css/jquery.minicolors.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Edit Existing Ingredient Category</b>
        <a href="<?php echo e(route('admin.ingredient.category.index')); ?>" class="btn btn-default pull-right">View Ingredient Categories</a>
      </div>
      <form name="formIngredientCategory" id="formIngredientCategory" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id" value="<?php echo e($category->id); ?>">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Title <span class="valError">*</span></label>
            <input type="text" name="title" id="title" class="form-control" value="<?php echo e($category->title); ?>">
            <div id="div-title"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Color Code <span class="valError">*</span></label>
            <input readonly type="text" name="color_code" id="color_code" class="form-control" placeholder="Select color code" value="<?php echo e($category->color_code); ?>">
            <div id="div-title"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputFile">Image</label>
            <input type="file" name="picture" id="upload" accept="image/*">
            <p class="help-block">Upload only image.</p>
            <?php $img_src = $category->img_path != '' ? $category->img_path : asset('placeholder.png'); ?>
            <img id="img_profile" src="<?php echo e($img_src); ?>" >
            <div id="div-picture"></div>
            <input type="hidden" name="img_path" id="img_path" value="">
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
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
<script src="<?php echo e(asset('common/plugins/colorpicker/js/jquery.minicolors.min.js')); ?>"></script>
<script>
  $(document).ready( function () {

    $('#color_code').minicolors({
      position:'bottom right',
    });

    /*** Bind croppie with preview section ***/
    $image_crop = $('#profile_preview').croppie({
      enableOrientation: true,
      viewport: {
        width:208,
        height:208,
        type:'square' //circle
      },
      boundary:{
        width:212,
        height:212
      }
    });

    /**** on selecting profile picture from file input, bind it with croppie preview ***/
    $('#upload').on('change', function(){
      var reader = new FileReader();

      var file = this.files[0]; // Get your file here
      var fileExt = file.type.split('/')[0]; // Get the file type

      if( fileExt == 'image' ) {
        reader.onload = function (event) {
          $image_crop.croppie('bind', {
            url: event.target.result
          }).then(function(){
            console.log('jQuery bind complete');
          });
        }
        reader.readAsDataURL(this.files[0]);
        $('#uploadimageModal').modal('show');
      } else {
        $("#upload").val("");
        toastr.error( "Only image is supported!" )
      }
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
          url:"<?php echo e(route('admin.ingredient.category.cropimage')); ?>",
          type: "POST",
          data:{ "image": response, "_token" : "<?php echo e(csrf_token()); ?>" },
          success:function(data)
          {
            $('#uploadimageModal').modal('hide');

            $('#img_profile').css( "display", "block" );
            $('#img_profile').attr( "src", data );
            $('#img_path').val( data );
          }
        });
      })
    });

    $('#formIngredientCategory').validate({
      debug: false,
      errorClass: 'valError',
      rules: {
        title: {
          required: true,
          remote: {
            async: false,
            url:  "<?php echo e(route('admin.ingredient.category.checkname')); ?>",
            type: "POST",
            data: {
              name: function () {
                return $("#title").val();
              },
              id: function () {
                return $("#id").val();
              }
            }
          }
        },
        color_code: {
          required: true
        }
      },
      messages: {
        title: {
          required: "Title is required!",
          remote: "Title already exists!"
        },
        color_code: {
          required: "Color code is required!"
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

    // Submit Ingredient Category form
    $("#formIngredientCategory").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.ingredient.category.update')); ?>",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href = "<?php echo e(route('admin.ingredient.category.index')); ?>";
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