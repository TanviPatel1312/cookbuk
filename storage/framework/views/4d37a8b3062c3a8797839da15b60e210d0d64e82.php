

<?php $__env->startSection('title', 'Edit Ingredient'); ?>

<?php $__env->startSection('content-header', 'Edit Ingredient'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Edit Existing Ingredient</b>
        <a href="<?php echo e(route('admin.ingredient.subcategories.index')); ?>" class="btn btn-default pull-right">View Ingredients</a>
      </div>
      <form name="formIngredientCategory" id="formIngredientCategory" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id" value="<?php echo e($ingredient->id); ?>">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Title <span class="valError">*</span></label>
            <input type="text" name="title" id="title" class="form-control" value="<?php echo e($ingredient->title); ?>">
            <div id="div-title"></div>
          </div>

          <div class="form-group">
            <label for="email">Category <span class="restric">*</span></label>
            <select required name="category_id" class="form-control" id="category_id" placeholder="Select user">
              <?php foreach( $categories as $key => $value ): ?>
                <option <?php if( $value['id'] == $ingredient->category_id ) { echo "Selected"; } ?> value="<?php echo e($value['id']); ?>"><?php echo e($value['title']); ?></option>
              <?php endforeach; ?>
            </select>
            <div id="div-category_id"></div>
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
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script>
  $(document).ready( function () {
    $('#formIngredientCategory').validate({
      debug: false,
      errorClass: 'valError',
      rules: {
        title: {
          required: true
        },
        category_id: {
          required: true
        }
      },
      messages: {
        title: {
          required: "Title is required!"
        },
        category_id: {
          required: "Category is required!"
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
          url: "<?php echo e(route('admin.ingredient.subcategories.update')); ?>",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href = "<?php echo e(route('admin.ingredient.subcategories.index')); ?>";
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