<?php $__env->startSection('title', 'Edit Home Banner'); ?>

<?php $__env->startSection('content-header', 'Edit Home Banner'); ?>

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
        <b style="font-size:18px;">Edit Existing Home Banner</b>
        <a href="<?php echo e(route('admin.homebanner.index')); ?>" class="btn btn-default pull-right">View Home Banner</a>
      </div>
      <form name="formOccupation" id="formOccupation" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id" value="<?php echo e($homebanner->id); ?>">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Heading <span class="valError">*</span></label>
            <input type="text" name="heading" id="heading" class="form-control" placeholder="Enter banner heading" value="<?php echo e($homebanner->heading); ?>">
            <div id="div-name"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Text <span class="valError">*</span></label>
            <textarea name="text" id="text" class="form-control" placeholder="Enter banner text"><?php echo e($homebanner->text); ?></textarea>
            <div id="div-name"></div>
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

<script src="<?php echo e(asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')); ?>"></script> 
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script>
  $(document).ready( function () {

   /* $('#formOccupation').validate({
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
    });*/

    // Submit occupation form
    $("#formOccupation").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.homebanner.update')); ?>",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href = "<?php echo e(route('admin.homebanner.index')); ?>";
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