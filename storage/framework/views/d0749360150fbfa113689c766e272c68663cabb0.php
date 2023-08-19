

<?php $__env->startSection('content'); ?>
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-3">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">Festivals <span class="title-gradient"></span></h2>
        </div>
        <div class="col-sm-12 col-md-6 col-12 text-right events-bottons">
          <a href="<?php echo e(route('user.festivalEvents')); ?>" class="btn btn-default"><img src="<?php echo e(asset('frontend/images/clear-filter.png')); ?>" alt="" class="img-fluid mr-1"> Clear filter</a>
          <a href="<?php echo e(route( 'user.festivalEventsCalendar' )); ?>" class="btn btn-default"><img src="<?php echo e(asset('frontend/images/calendar-icon-white.png')); ?>" alt="" class="img-fluid mr-1">Calendar View</a>
          <a href="<?php echo e(route( 'user.featuredEvents' )); ?>" class="btn btn-default"><img src="<?php echo e(asset('frontend/images/calendar-icon-white.png')); ?>" alt="" class="img-fluid mr-1">Featured Events</a>
        </div>         
      </div>
      <div class="row">        
        <div class="col-md-12">
          <div class="form-group mb-0">
            <input type="text" name="search-by-name" id="search-by-name" class="form-control text-white" placeholder="Search By Festival Name">
          </div>
          <div id="event-section">
            <h2 class="section-title feature-title">FESTIVALS LISTING</h2>
            
            <div class="row" id="festival-section">
              <?php if( count( $festivals ) > 0 ): ?>
                <?php foreach( $festivals as $key => $value ): ?>
                  <div class="col-md-4 col-sm-12 mb-4">
                    <div class="single-streamer">
                      <div class="thumb-img">
                        <span class="thumb-date"><?php echo e($value['dates']); ?></span>
                        <h4 class="thumb-name"><?php echo e($value['title']); ?> </h4>
                        <a href="<?php echo e($value['card_url']); ?>" id="<?php echo e($value['id']); ?>" class="<?php echo e($value['card_class']); ?>">
                          <img src="<?php echo e($value['cover_picture']); ?>" alt="" class="img-fluid streamer-img">
                        </a>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="alert alert-danger mt-20"><strong>No Festival Found, Please check back later!</strong></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>

<script type="text/javascript">
  $(document).ready( function() {

    var logged_in = "<?php echo e(Auth::check()); ?>";

    // Filter by festival name
    $(document).on( 'keypress', '#search-by-name', function(e) {

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      var term = $(this).val();
      
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.festivalEvents.searchByName')); ?>",
        data: { term:term },
        dataType: "JSON",
        success: function( resp )
        {
          var html_data = '';

          if( resp.error == false )
          {
            var data = resp.data;
            console.log( data );

            for( var i = 0; i < data.length; i++ ) {
              html_data +='<div class="col-md-4 col-sm-12 mb-4">';
              html_data +='<div class="single-streamer">';
              html_data +='<div class="thumb-img">';
              html_data +='<span class="thumb-date">'+ data[i].dates +'</span>';
              html_data +='<h4 class="thumb-name">'+ data[i].title +' </h4>';
              html_data +='<a href="'+ data[i].card_url +'" id="'+ data[i].id +'" class="'+ data[i].card_class +'">';
              html_data +='<img src="'+ data[i].cover_picture +'" alt="" class="img-fluid streamer-img">';
              html_data +='</a>';
              html_data +='</div>';
              html_data +='</div>';
              html_data +='</div>';
            }
          } else {
            html_data += '<div class="alert alert-danger mt-20"><strong>No Festival Found, Please check back later!</strong></div>';
            toastr.error("No Festival Found, Please check back later!");
          }

          $("#festival-section").empty();
          $("#festival-section").html(html_data);
        }
      });

    });

    $(document).on( 'click', '.festival-card', function(e) {
      toastr.error( "No events exists, please try again later!" );
    });

  });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>