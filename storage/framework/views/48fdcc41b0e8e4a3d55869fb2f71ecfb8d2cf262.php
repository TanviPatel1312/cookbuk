<?php $__env->startSection( 'title', 'Featured Events' ); ?>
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
          <h2 class="section-title">Add Ingredients</h2>
        </div>
      </div>
      <hr class="border-color mt-0">

      <div class="accordion" id="accordion-ingredients">
        <div class="my-pantry">
          My Pantry <span id="my-pantry-count">0</span>
        </div>
        <form name="frmCreateCookSession" id="frmCreateCookSession" action="<?php echo e(route('admin.festival.event.save_ingredients')); ?>" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="event_id" id="event_id" value="<?php echo e($event_id); ?>">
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

          <div class="text-center mt-5 mb-4">
            <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" id="add-ingredient-btn">Submit</button>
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

<?php $__env->startSection( 'scripts' ); ?>

<script>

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

    // Save group session
    /*$("#frmCreateCookSession").submit( function(e) {
      e.preventDefault();
        $.ajax({
          type: "POST",
          url: "oute('admin.event.saveIngredients') }}",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            if( resp.error == false ) {

              var data = resp.data;
              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
            }
          }
        });
    });*/

    /*$("#frmCreateCookSession").submit( function(e) {
      alert('hi');
      e.preventDefault();
      //console.log(e);
        $.ajax({
          type: "POST",
          url: "'admin.event.save_ingredients') }}",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            if( resp.error == false ) {
              $("#frmCreateCookSession")[0].reset();
              toastr.success( resp.message );
              window.setTimeout( function() {
                window.location = "'admin.event.index') }}";
              }, 1000 );
            } else {
              toastr.error( resp.message );
            }
          }
        });
    });*/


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

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>