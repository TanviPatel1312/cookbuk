<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <h2 class="box-title">MY BOOKING LIST OF SESSION</h2>

      <?php if( count( $session_list ) > 0 ): ?>
        <?php foreach( $session_list as $key => $value ): ?>
          <div class="row align-items-center">
            <div class="col-md-3 text-center">
              <div class="profile-img-2">
                <img src="<?php echo e($value['snapshot']); ?>" alt="" class="img-fluid">
                <span><?php echo e(strtoupper( $value['host']['name'] )); ?>

                  <?php if( $value['host']['is_admin_verified'] ): ?>
                    <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                  <?php endif; ?>
                </span>
              </div>
            </div>

            <div class="col-md-9">
              <div class="data-list">
                <div class="list-box">
                  <h2 class="sml-ttl">
                    <?php echo e(ucwords( $value['title'] )); ?>

                    <?php if( $value['is_invite_only'] == 1 ): ?>
                      <small class="private-session-mark"> - Private Session</small>
                    <?php endif; ?>
                    <?php if( $value['video_url'] != '' ): ?>
                      <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="show-trailer" >
                        <i class="fa fa-play"></i>
                      </a>
                    <?php endif; ?>
                  </h2>
                  <?php if( $value['waitData']['is_compleat'] == 0 || $value['session_end_time'] < date("Y-m-d H:i:s")  ): ?>
                    <a href="<?php echo e($value['join_url']); ?>">Join Now</a>
                  <?php endif; ?>
                  <a id="<?php echo e($value['unique_id']); ?>" href="javascript:void(0)" class="view-ingredients">Ingredients</a>
                </div>
                <div class="date-time">
                  <ul>
                    <li class="first"><?php echo e($value['type']); ?></li>
                    <li class="first"><?php echo e($value['session_date']); ?></li>
                  </ul>
                  <ul>
                    <li class="rgt-bdr">Start Time: <?php echo e($value['start_time']); ?></li>
                    <li class="rgt-bdr">End Time: <?php echo e($value['end_time']); ?></li>
                    <?php if( $value['cooking_time'] ): ?>
                      <li>Cooking Time: <span class="special-label btn-warning"><?php echo e($value['cooking_time']); ?> Minutes</span></li>
                    <?php endif; ?>
                  </ul>
                </div>
                <div class="date-time">
                  <ul>
                    <li class="rgt-bdr">Number of Joining Users: <span><?php echo e($value['users_joined']); ?>/<?php echo e($value['total_user_join']); ?></span></li>
                    <li>Payment Amount: <span class="red"><?php if($value['session_type']==0): ?> Free <?php else: ?> $<?php echo e($value['amount']); ?> <?php endif; ?></span> </li>
                  </ul>
                </div>
                <p><?php echo e($value['description']); ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-md-12">
          <div class="alert alert-danger mt-20"><strong>No Bookings Made!</strong></div>
        </div>
      <?php endif; ?>

    </div>

  </section>
  <!-- / inner page content -->
</div>

<!-- INGREDIENT MODAL -->
  <div class="modal fade" id="ingredientModal" tabindex="-1" role="dialog" aria-labelledby="ingredientModal" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">View Cooking Ingredients</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="accordion" id="accordion-ingredients"></div>
        </div>
      </div>
    </div>  
  </div>
<!-- INGREDIENT MODAL -->

<!-- TRAILER MODAL -->
  <div class="modal fade" id="trailorModal" tabindex="-1" role="dialog" aria-labelledby="trailorModal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <!-- 16:9 aspect ratio -->
          <div class="embed-responsive embed-responsive-16by9" id="trailer-box"></div>
        </div>
      </div>
    </div>
  </div>
<!-- TRAILER MODAL -->

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>

<script>
  var dMin = new Date().getTimezoneOffset();

  var dtz = -(dMin/60);
  $("#userTimezone").val(jstz.determine().name());

  // Open view ingredients modal
  $(document).on( 'click', '.view-ingredients', function(e) {
    e.preventDefault();
    var unique_id = $(this).attr("id");
    
    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/get-ingredient/')); ?>/"+unique_id,
      dataType: "JSON",
      success: function( resp )
      {
        console.log( resp );
        var edit_ingredient_url = "<?php echo e(url('groupsession/edit-ingredient')); ?>/"+unique_id;

        $("#edit-ingredient").attr( "href", edit_ingredient_url );

        if( resp.error == false ) {

          var data = resp.data;
          var extra = resp.extra;

          var html_data = '';

          for( var i = 0; i < data.length; i++ ) {
            html_data += '<div class="card">';
            html_data += '<div class="card-header" id="headingOne">';
            html_data += '<h5 data-toggle="collapse" data-target="#collapse-'+ data[i].category.id +'" aria-expanded="false">';
            html_data += '<div class="media align-items-center">';
            html_data += '<span class="cate-img-icon"><img src="'+ data[i].category.img_path +'" class="img-fluid" alt=""></span>';

            html_data += '<div class="medi-body">';
            html_data += data[i].category.title;
            html_data += '<span class="text-small"><span id="selected-ingredients">'+ data[i].ingredients.length +'</span>/'+ data[i].cat_total_ingredients +' Ingredients</span>';
            html_data += '</div>';

            html_data += '</div>';
            html_data += '</h5>';
            html_data += '</div>';

            html_data += '<div id="collapse-'+ data[i].category.id +'" class="collapse" data-parent="#accordion-ingredients">';
            html_data += '<div class="card-body ingredients-checkbox">';

            var ingredients = data[i].ingredients;

            for( var j = 0; j < ingredients.length; j++ ) {
              html_data += '<div class="custom-control custom-checkbox">';
              html_data += '<input type="checkbox" checked class="custom-control-input">';
              html_data += '<label class="custom-control-label" for="">'+ ingredients[j].title +'</label>';
              html_data += '</div>';
            }
            html_data += '</div></div></div>';
          }

          if( extra.length > 0 ) {

            var extra_ing_img = "<?php echo e(asset('extra_ingedient.png')); ?>";

            html_data += '<div class="card">';
            html_data += '<div class="card-header" id="headingOne">';
            html_data += '<h5 data-toggle="collapse" data-target="#collapse-extra" aria-expanded="false">';
            html_data += '<div class="media align-items-center">';
            html_data += '<span class="cate-img-icon"><img src="'+ extra_ing_img +'" class="img-fluid" alt=""></span>';

            html_data += '<div class="medi-body">';
            html_data += 'Extra';
            html_data += '<span class="text-small">'+ extra.length +' Ingredients</span>';
            html_data += '</div>';

            html_data += '</div>';
            html_data += '</h5>';
            html_data += '</div>';

            html_data += '<div id="collapse-extra" class="collapse" data-parent="#accordion-ingredients">';
            html_data += '<div class="card-body ingredients-checkbox">';

            for( var j = 0; j < extra.length; j++ ) {
              html_data += '<div class="custom-control custom-checkbox">';
              html_data += '<input type="checkbox" checked class="custom-control-input">';
              html_data += '<label class="custom-control-label" for="">'+ extra[j] +'</label>';
              html_data += '</div>';
            }
            html_data += '</div></div></div>';
          }

          $('#accordion-ingredients').empty();
          $('#accordion-ingredients').html(html_data);

          $("#ingredientModal").modal("show");
        } else {
          toastr.error( resp.message );
          $('#accordion-ingredients').empty();
        }
      }
    });
  });

  // show session trailer
  $(document).on( 'click', '.show-trailer', function(e) {
    e.preventDefault();
    var id = $(this).attr("id");
    
    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/publisher-session-trailer')); ?>/"+id,
      dataType: "JSON",
      success: function( resp )
      {
        console.log( resp );
        if( resp.error == false ) {
          var html_data = '<video width="100%" height="auto" controls id="myvideo" >';
          html_data += '<source src="'+ resp.video_src +'" >';
          html_data += '</video>';

          $("#trailer-box").empty();
          $("#trailer-box").html( html_data );
          $("#trailorModal").modal("show");
        } else {
          toastr.error( resp.message );
        }
      }
    });
  });

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>