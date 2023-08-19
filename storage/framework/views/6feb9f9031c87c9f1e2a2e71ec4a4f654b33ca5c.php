

<?php $__env->startSection('content'); ?>
  <div id="main-content">
    <!-- filter category page -->
    <section class="common-padding mt-135">
      <div class="container-fluid custom-width-fluid more-padding">
        <div class="row mb-3">
          <div class="col-sm-12 col-md-6 col-12">
            <h2 class="section-title"><?php echo e($cooking_type); ?> <span class="title-gradient"></span></h2>
            <input type="hidden" name="cooking_type" id="cooking_type" value="<?php echo e($cooking_type); ?>">
          </div>
          <div class="col-sm-12 col-md-6 col-12 text-right">
            <a href="javascript:void(0)" class="btn btn-default clear-filter"><img src="<?php echo e(asset('frontend/images/clear-filter.png')); ?>" alt="" class="img-fluid mr-1"> Clear filter</a>
          </div>         
        </div>
        <div class="row">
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
                    <input type="checkbox" class="custom-control-input" name="filterbyprice[]" value="0-10" id="0-10">
                    <label class="custom-control-label" for="0-10"><span>$0 - $10</span></label>
                  </div>
                </li>
                <li>
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" name="filterbyprice[]" value="10-50" id="10-50">
                    <label class="custom-control-label" for="10-50"><span>$10 - $50</span></label>
                  </div>
                </li>
                <li>
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" name="filterbyprice[]" value="50-100" id="50-100">
                    <label class="custom-control-label" for="50-100"><span>$50 - $100</span></label>
                  </div>
                </li>
                <li>
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" name="filterbyprice[]" value="100-200" id="100-200">
                    <label class="custom-control-label" for="customCheck4"><span>$100 - $200</span></label>
                  </div>
                </li>
                <li>
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" name="filterbyprice[]" value="200-300" id="200-300">
                    <label class="custom-control-label" for="200-300"><span>$200 - $300</span></label>
                  </div>
                </li>
                <li>
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" name="filterbyprice[]" value="300-+" id="300+">
                    <label class="custom-control-label" for="300+"><span>$300+</span></label>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-10 col-lg-9 col-md-9">
            <div class="row" id="session-section">
              <?php foreach( $session_list as $key => $value ): ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                  <div class="single-streamer">
                    <div class="thumb-img">
                      <a href="<?php echo e($value['detail_page_url']); ?>">
                        <img src="<?php echo e($value['snapshot']); ?>" alt="" class="img-fluid streamer-img">
                      </a>
                      <div class="session-host"><span><?php echo e($value['host']['name']); ?></span></div>
                      <span class="price">$<?php echo e($value['amount']); ?></span>
                      <span class="session-time"><?php echo e($value['session_date']); ?></span>
                    </div>
                    <h4><?php echo e($value['title']); ?></h4>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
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
      var sort_by = 'amount';
      var sort_type = $(this).attr("id");
      var category_id = $("#category_id").val();
      var cooking_type = $("#cooking_type").val();
      var price_range = $('input[name="filterbyprice[]"]:checked').map(function() {
        return $(this).val();
      }).get();

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.category.sortSessionByPrice')); ?>",
        data: { sort_by:sort_by, sort_type:sort_type, cooking_type:cooking_type, price_range: price_range },
        dataType: "JSON",
        success: function( resp )
        {
          $("#session-section").empty();

          if( resp.error == false )
          {
            var session_list = resp.session_list;
            console.log( session_list );

            if( session_list.length > 0 ) {
              var html_data = '';

              for( var i = 0; i < session_list.length; i++ ) {
                html_data += '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data += '<div class="single-streamer">';

                html_data += '<div class="thumb-img">';

                html_data += '<a href="'+ session_list[i].detail_page_url +'">';
                html_data += '<img src="'+ session_list[i].snapshot +'" alt="" class="img-fluid streamer-img">';
                html_data += '</a>';

                html_data += '<div class="session-host"><span>'+ session_list[i].host.name +'</span></div>';
                html_data += '<span class="price">$'+ session_list[i].amount +'</span>';
                html_data += '<span class="session-time">'+ session_list[i].session_date +'</span>';
                html_data += '</div>';

                html_data += '<h4>'+ session_list[i].title +'</h4>';

                html_data += '</div></div>';                
              }

              $("#session-section").html(html_data);
            } else {
              toastr.error(resp.message);
            }
          }
        }
      });
    });

    /*** Filter By Price Range Filter ***/
    $(document).on( "click", "input[ name='filterbyprice[]' ]", function(e) {
      var sort_by = 'amount';
      var sort_type = $(this).attr("id");
      var category_id = $("#category_id").val();
      var cooking_type = $("#cooking_type").val();
      var price_range = $('input[name="filterbyprice[]"]:checked').map(function() {
        return $(this).val();
      }).get();

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.category.sortSessionByPrice')); ?>",
        data: { sort_by:sort_by, sort_type:sort_type, cooking_type:cooking_type, price_range: price_range },
        dataType: "JSON",
        success: function( resp )
        {
          $("#session-section").empty();

          if( resp.error == false )
          {
            var session_list = resp.session_list;
            console.log( session_list );

            if( session_list.length > 0 ) {
              var html_data = '';

              for( var i = 0; i < session_list.length; i++ ) {
                html_data += '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data += '<div class="single-streamer">';

                html_data += '<div class="thumb-img">';

                html_data += '<a href="'+ session_list[i].detail_page_url +'">';
                html_data += '<img src="'+ session_list[i].snapshot +'" alt="" class="img-fluid streamer-img">';
                html_data += '</a>';

                html_data += '<div class="session-host"><span>'+ session_list[i].host.name +'</span></div>';
                html_data += '<span class="price">$'+ session_list[i].amount +'</span>';
                html_data += '<span class="session-time">'+ session_list[i].session_date +'</span>';
                html_data += '</div>';

                html_data += '<h4>'+ session_list[i].title +'</h4>';

                html_data += '</div></div>';                
              }

              $("#session-section").html(html_data);
            } else {
              toastr.error(resp.message);
            }
          }
        }
      });
    });

    /*** Clear all Filters ***/
    $(document).on( "click", ".clear-filter", function(e) {
      e.preventDefault();
      window.location.reload();
    });

  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>