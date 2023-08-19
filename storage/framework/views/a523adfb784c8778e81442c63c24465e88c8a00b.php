<?php $__env->startSection('title', 'Privacy Content'); ?>

<?php $__env->startSection('content-header', 'Privacy Content'); ?>

<?php $__env->startSection('styles'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <form name="formCMS" id="formCMS" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id" value="<?php echo e($id); ?>">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Content <span class="valError">*</span></label>
            <textarea name="cktext" id="editor1" class="form-control" placeholder="Enter category name"><?php echo e($content); ?></textarea>
            <div id="div-cktext"></div>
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
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script src="<?php echo e(asset('admin-css/plugins/ckeditor/ckeditor.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script>
  $(document).ready( function () {

    CKEDITOR.replace('editor1');

    $('#formCMS').validate({
      ignore: [],
      debug: false,
      errorClass: 'valError',
      rules: {
        cktext:{
          required: function(textarea) {
           CKEDITOR.instances[textarea.id].updateElement();
           var editorcontent = textarea.value.replace(/<[^>]*>/gi, '');
           return editorcontent.length === 0;
         },
        }
      },
      messages: {
        cktext: {
          required: "Content is required!",
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "cktext" ) {
          error.insertAfter( "#div-cktext" )
        } else {
          error.insertAfter( element )
        }
      }
    });

    // Submit occupation form
    $("#formCMS").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.cms.save-privacy')); ?>",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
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