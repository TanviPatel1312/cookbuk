<?php $__env->startSection('title', 'Edit FAQ'); ?>

<?php $__env->startSection('content-header', 'Edit FAQ'); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Edit Existing FAQ</b>
        <a href="<?php echo e(route('admin.faq.index')); ?>" class="btn btn-default pull-right">View FAQ</a>
      </div>
      <form name="formfaq" id="formfaq" method="POST" >
        <input type="hidden" name="id" id="id" value="<?php echo e($faq->id); ?>" >
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Title <span class="valError">*</span></label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Enter Title" value="<?php echo e($faq->title); ?>">
            <div id="div-title"></div>
          </div>

          <div class="form-group">
            <label for="exampleInputEmail1">Content <span class="valError">*</span></label>
            <textarea name="content" id="content" class="form-control" placeholder="Enter category name"><?php echo e($faq->content); ?></textarea>
            <div id="div-content"></div>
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

    CKEDITOR.replace('content');

    $('#formfaq').validate({
      ignore: [],
      debug: false,
      errorClass: 'valError',
      rules: {
        title: {
          required: true
        },
        content:{
          required: function(textarea) {
            CKEDITOR.instances[textarea.id].updateElement();
            var editorcontent = textarea.value.replace(/<[^>]*>/gi, '');
            return editorcontent.length === 0;
          },
        }
      },
      messages: {
        title: {
          required: "Title is required!"
        },
        content: {
          required: "Content is required!",
        }
      },
      errorElement: 'span',
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "title" ) {
          error.insertAfter( "#div-title" )
        } else if( element.attr("name") == "content" ) {
          error.insertAfter( "#div-content" )
        } else {
          error.insertAfter( element )
        }
      }
    });

    // Submit faq form
    $("#formfaq").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('admin.faq.update')); ?>",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.messages );
              window.location.href = "<?php echo e(route('admin.faq.index')); ?>";
            } else {
              toastr.error( resp.messages );
            }
          }
        });
      }
    });
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>