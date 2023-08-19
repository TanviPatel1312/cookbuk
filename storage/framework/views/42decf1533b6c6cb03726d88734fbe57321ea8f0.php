<?php $__env->startSection('content'); ?>
<div id="main-content">
  <input type="text" name="user_ids" id="user_ids" value="<?php if( isset( $user_ids ) ) { echo $user_ids; } ?>">
  <!-- filter category page -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-3">
        <div class="col-sm-12 col-md-6 col-12">
          <?php if( !empty( $categoryData ) ): ?>
            <h2 class="section-title"><?php echo e($categoryData->name); ?> <span class="title-gradient"></span></h2>
          <?php else: ?>
            <h2 class="section-title">Other<span class="title-gradient"></span></h2>
          <?php endif; ?>
        </div>
        <?php /* ?>
        <div class="col-sm-12 col-md-6 col-12 text-right">
          <a href="javascript:void(0)" class="btn btn-default clear-filter"><img src="{{ asset('frontend/images/clear-filter.png') }}" alt="" class="img-fluid mr-1"> Clear filter</a>
        </div>
        <?php */ ?>       
      </div>
      <div class="row">
        <?php if( !empty( $categoryData ) ): ?>
          <input type="hidden" name="category_id" id="category_id" value="<?php echo e($categoryData->id); ?>">
        <?php else: ?>
          <input type="hidden" name="category_id" id="category_id" value="0">
        <?php endif; ?>
        <?php /* ?>
        <div class="col-xl-2 col-lg-3 col-md-3">
          <div class="left-sidebar">
            <h4>Sort By</h4>
            <ul>
              <li>
                <div class="custom-control custom-radio">
                  <input type="radio" id="high_to_low" name="sory_by_price" class="custom-control-input">
                  <label class="custom-control-label" for="high_to_low"><span>Price: High to Low</span></label>
                </div>                                
              </li>
              <li>
                <div class="custom-control custom-radio">
                  <input type="radio" id="low_to_high" name="sory_by_price" class="custom-control-input">
                  <label class="custom-control-label" for="low_to_high"><span>Price: Low to High</span></label>
                </div>
              </li>
            </ul>
            <hr class="border-color mt-4 mb-4">
            <h4>Price</h4>
            <ul>
              <li>
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="filterbyprice[]" value="0-100" class="custom-control-input" id="0-100">
                  <label class="custom-control-label" for="0-100"><span>$0 - $100</span></label>
                </div>
              </li>
              <li>
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="filterbyprice[]" value="100-1000" class="custom-control-input " id="100-1000">
                  <label class="custom-control-label" for="100-1000"><span>$100 - $1000</span></label>
                </div>
              </li>
              <li>
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="filterbyprice[]" value="1000-2000" class="custom-control-input " id="1000-2000">
                  <label class="custom-control-label" for="1000-2000"><span>$1000 - $2000</span></label>
                </div>
              </li>
              <li>
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="filterbyprice[]" value="2000-3000" class="custom-control-input " id="2000-3000">
                  <label class="custom-control-label" for="2000-3000"><span>$2000 - $3000</span></label>
                </div>
              </li>
              <li>
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="filterbyprice[]" value="3000-4000" class="custom-control-input " id="3000-4000">
                  <label class="custom-control-label" for="3000-4000"><span>$3000 - $4000</span></label>
                </div>
              </li>
              <li>
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" name="filterbyprice[]" value="5000-+" class="custom-control-input uncheck_others" id="5000">
                  <label class="custom-control-label" for="5000"><span>$5000+</span></label>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <?php */ ?>

        <?php if( count( $all_users ) > 0 ): ?>
          <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="row" id="users-section">
              
              <?php foreach( $all_users as $user ): ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                  <div class="single-streamer">
                    <div class="thumb-img">
                      <a href="<?php echo e($user['url']); ?>">
                        <img src="<?php echo e($user['picture']); ?>" alt="" class="img-fluid streamer-img">
                      </a>

                      <?php /* ?>
                      @if( $user['islive'] )
                        <a href="{{ $user['live_url'] }}"><span class="live top-left">Live</span></a>
                      @endif

                      <span class="price">${{ $user['perminute'] }}/minute
                      </span>
                      <?php */ ?>
                    </div>
                    <h4><?php echo e($user['name']); ?>

                      <?php if( $user['is_admin_verified'] ): ?>
                        <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick" >
                      <?php endif; ?>
                    </h4>
                  </div>
                </div>
              <?php endforeach; ?>

            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <!-- / filter category page -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  $(document).ready( function() {

    var logged_in = "<?php echo e(Auth::check()); ?>";
    
    /*** Sort By Price Filter ***/
    $(document).on( "click", "input[name=sory_by_price]", function(e) {
      var sort_by = 'perminute';
      var sort_type = $(this).attr("id");
      var category_id = $("#category_id").val();
      var price_range = $('input[name="filterbyprice[]"]:checked').map(function(){
        return $(this).val();
      }).get();
      var user_ids = $("#user_ids").val();

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.category.sortByPrice')); ?>",
        data: { sort_by:sort_by, sort_type:sort_type, category_id:category_id, price_range: price_range, user_ids:user_ids },
        dataType: "JSON",
        success: function( resp )
        {
          $("#users-section").empty();

          if( resp.error == false )
          {
            var users = resp.all_users;

            if( users.length > 0 ) {
              var html_data = '';

              for( var i = 0; i < users.length; i++ ) {
                html_data += '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data += '<div class="single-streamer">';

                html_data += '<div class="thumb-img">';
                html_data += '<a href="'+ users[i].url +'">'
                html_data += '<img src="'+ users[i].picture +'" alt="" class="img-fluid streamer-img">';
                html_data += '</a>';

                if( users[i].islive ) {
                  html_data += '<a href="'+ users[i].live_url +'">';
                  html_data += '<span class="live top-left">Live</span>';
                  html_data += '</a>';
                }

                html_data += '<span class="price">$'+ users[i].perminute +'/minute</span>';
                html_data += '</div>';

                html_data += '<h4>'+ users[i].name;

                if( users[i].is_admin_verified ) {
                   html_data += ' <img src="<?php echo e(asset("uploads/verified-user.png")); ?>" class="blue-tick">';
                }

                html_data += '</h4>';

                html_data += '</div></div>';
              }

              $("#users-section").html(html_data);
            } else {
              toastr.error("Users not found for this category!")
            }
          }
        }
      });
    });

    /*** Filter By Price Range Filter ***/
    $(document).on( "click", "input[ name='filterbyprice[]' ]", function(e) {
      var sort_by = 'perminute';
      var sort_type = $("input[name=sory_by_price]:checked").attr("id");
      var category_id = $("#category_id").val();      
      var price_range = $('input[name="filterbyprice[]"]:checked').map(function(){
        return $(this).val();
      }).get();
      var user_ids = $("#user_ids").val();

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.category.sortByPrice')); ?>",
        data: { sort_by:sort_by, sort_type:sort_type, category_id:category_id, price_range:price_range, user_ids:user_ids },
        dataType: "JSON",
        success: function( resp )
        {
          $("#users-section").empty();

          if( resp.error == false )
          {
            var users = resp.all_users;

            if( users.length > 0 ) {
              var html_data = '';

              for( var i = 0; i < users.length; i++ ) {
                html_data += '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data += '<div class="single-streamer">';

                html_data += '<div class="thumb-img">';
                html_data += '<a href="'+ users[i].url +'">'
                html_data += '<img src="'+ users[i].picture +'" alt="" class="img-fluid streamer-img">';
                html_data += '</a>';

                if( users[i].islive ) {
                  html_data += '<a href="'+ users[i].live_url +'">';
                  html_data += '<span class="live top-left">Live</span>';
                  html_data += '</a>';
                }

                html_data += '<span class="price">$'+ users[i].perminute +'/minute</span>';
                html_data += '</div>';

                html_data += '<h4>'+ users[i].name;

                if( users[i].is_admin_verified ) {
                   html_data += ' <img src="<?php echo e(asset("uploads/verified-user.png")); ?>" class="blue-tick">';
                }

                html_data += '</h4>';

                html_data += '</div></div>';
              }
              
              $("#users-section").empty();
              $("#users-section").html(html_data);
            } else {
              toastr.error("Users not found for this category!")
            }
          }
        }
      });
    });

    /*** Clear all Filters ***/
    $(document).on( "click", ".clear-filter", function(e) {
      e.preventDefault();
      var category_id = $("#category_id").val();
      var user_ids = $("#user_ids").val();

      $('input[type="checkbox"]:checked').prop('checked',false);
      $('input[type="radio"]:checked').prop('checked',false);

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.category.clearFilters')); ?>",
        data: { category_id:category_id, user_ids:user_ids },
        dataType: "JSON",
        success: function( resp )
        {
          $("#users-section").empty();

          $("#user_ids").val(resp.user_ids);

          if( resp.error == false )
          {
            var users = resp.all_users;

            if( users.length > 0 ) {
              var html_data = '';

              for( var i = 0; i < users.length; i++ ) {
                html_data += '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data += '<div class="single-streamer">';

                html_data += '<div class="thumb-img">';
                html_data += '<a href="'+ users[i].url +'">'
                html_data += '<img src="'+ users[i].picture +'" alt="" class="img-fluid streamer-img">';
                html_data += '</a>';

                if( users[i].islive ) {
                  html_data += '<a href="'+ users[i].live_url +'">';
                  html_data += '<span class="live top-left">Live</span>';
                  html_data += '</a>';
                }

                html_data += '<span class="price">$'+ users[i].perminute +'/minute</span>';
                html_data += '</div>';

                html_data += '<h4>'+ users[i].name;

                if( users[i].is_admin_verified ) {
                   html_data += ' <img src="<?php echo e(asset("uploads/verified-user.png")); ?>" class="blue-tick">';
                }

                html_data += '</h4>';

                html_data += '</div></div>';
              }
              $("#users-section").empty();
              $("#users-section").html(html_data);
            } else {
              toastr.error("Users not found for this category!")
            }
          }
        }
      });
    });

  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>