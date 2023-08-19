<?php $__env->startSection( 'title', 'Featured Events' ); ?>
<?php /*<link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">*/ ?>
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/default.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/media.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/custom.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('admin-css/ingredients.css')); ?>">
<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section>
    <div class="container" style="width: 1060px;">
      <div class="row">
        <div class="col-sm-12 col-md-6 col-12">
          <h3 class="section-title">Edit Ingredients</h3>
        </div>
      </div>
      <hr class="border-color mt-0">

      <div class="accordion" id="accordion-ingredients">
        <div class="my-pantry">
          My Pantry <span id="my-pantry-count"><?php echo e($total_selected_ingr); ?></span>
        </div>
        <form name="frmEditIngredients" id="frmEditIngredients" action="<?php echo e(route('admin.festival.event.updateIngredient')); ?>" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="unique_id" value="<?php echo e($unique_id); ?>">
          <?php if( count( $categories ) > 0 ): ?>
            <?php foreach( $categories as $key => $value ): ?>
              <div class="card">
                <div class="card-header" id="headingOne">
                  <h5 data-toggle="collapse" data-target="#collapse-<?php echo e($value['id']); ?>">
                    <div class="media align-items-center">
                      <span class="cate-img-icon"><img src="<?php echo e($value['img_path']); ?>" class="img-fluid" alt=""></span>
                      <div class="medi-body">
                        <?php echo e($value['title']); ?>

                        <span class="text-small"><span id="selected-ingredients-<?php echo e($value['id']); ?>"><?php echo e($value['selected_ingredient_cnt']); ?></span>/<?php echo e(count( $value['ingredients'] )); ?> Ingredients</span>
                      </div>
                    </div>
                  </h5>
                </div>
                <div id="collapse-<?php echo e($value['id']); ?>" class="collapse" data-parent="#accordion-ingredients">
                  <div class="card-body ingredients-checkbox">
                    <?php if( count( $value['ingredients'] ) > 0 ): ?>
                      <?php foreach( $value['ingredients'] as $ke => $val ): ?>
                        <div class="custom-control custom-checkbox">
                          <input <?php if( $val['is_selected'] ) { echo "Checked"; } ?> name="ingredients[]" type="checkbox" value="<?php echo e($val['id']); ?>" data-cat="<?php echo e($value['id']); ?>" class="custom-control-input checkbox-cat-<?php echo e($value['id']); ?>" id="customCheck-<?php echo e($val['id']); ?>">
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

          <label class="form-label">Extra Ingredient <span class="valError">*</span></label>
          <div class="input-group control-group after-add-more mb-3">
            <input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">
            <div class="input-group-btn"> 
              <button class="btn btn-success add-more" type="button"><i class="fa fa-plus"></i> </button>
            </div>
          </div>

          <div id="more-ingredients">
            <?php if( count( $extraIngredients ) > 0 ): ?>
              <?php foreach( $extraIngredients as $key => $value ): ?>
                <div class="control-group input-group mb-3" style="margin-top:10px">
                  <input type="text" name="addmore[]" class="form-control" value="<?php echo e($value); ?>" placeholder="Enter Name Here">
                  <div class="input-group-btn">
                    <button class="btn btn-danger remove" type="button"><i class="fa fa-minus"></i> </button>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <div class="text-center mt-5 mb-4">
            <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" id="edit-ingredient-btn">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection( 'scripts' ); ?>

<script>

  $(document).ready( function() {

    // Add more ingredients field
    $(".add-more").click( function() {

      var html_data = '<div class="control-group input-group mb-3" style="margin-top:10px">';
      html_data += '<input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">';
      html_data += '<div class="input-group-btn">';
      html_data += '<button class="btn btn-danger remove" type="button"><i class="fa fa-minus"></i></button>';
      html_data += '</div>';
      html_data += '</div>';

      $("#more-ingredients").append(html_data);
    });

    $(document).on( "click", ".remove", function() {
      $(this).parents(".control-group").remove();
    });


    // Update my pantry counter
    $("#frmEditIngredients input:checkbox").on("change", function() {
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

    function updateCounter() {
      var len = $("#frmEditIngredients input:checkbox:checked").length;
      if(len > 0) {
        $("#my-pantry-count").text(len);
      } else {
        $("#my-pantry-count").text('0');
      }
    }

    
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>