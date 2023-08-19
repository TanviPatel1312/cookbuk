<?php $__env->startSection('content'); ?>
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-3">
        <div class="col-sm-12 col-lg-6 col-12">
          <h2 class="section-title">LIVE SESSIONS <span class="title-gradient"></span></h2>
        </div>
      </div>
      <div class="row">
        <input type="hidden" name="sel_categories" id="sel_categories" value="<?php echo e($sel_categories); ?>">
        <div class="col-xl-2 col-lg-3 col-md-3">
          <div class="left-sidebar">
            <!-- <h4>Filter</h4> -->
            <ul>
              <li>
                <div class="form-group">
                  <select class="form-control" id="sel_category" name="sel_category" >
                    <option selected disabled >Select Category</option>
                    <?php if( count( $all_categories ) > 0 ): ?>
                      <?php foreach( $all_categories as $key => $value ): ?>
                        <option value="<?php echo e($value['id']); ?>"> <?php echo e(ucwords( $value['name'] )); ?> </option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-xl-10 col-lg-9 col-md-9">
          <div class="form-group mb-0">
            <input type="text" name="search-by-name" id="search-by-name" class="form-control" placeholder="Search By Username">
          </div>
          <div id="event-section">
            <?php if( count( $events ) > 0 ): ?>
              <?php foreach( $events as $key => $value ): ?>
                <h2 class="section-title feature-title"><?php echo e($value['name']); ?></h2>
                <div class="row">
                  <?php foreach( $value['data'] as $k => $v ): ?>
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                      <div class="single-streamer">
                        <div class="thumb-img">
                        <?php /*<span class="thumb-date"><?php echo e($v['session_date']); ?></span>*/ ?>
                          <h4 class="thumb-name text-white"> <?php echo e($v['name']); ?></h4>
                          <?php /*<a href="<?php echo e($v['details_url']); ?>">*/ ?>
                          <a href="<?php echo e(route('user.liveSessionDetail',['id'=>$v['encryptVideoId']])); ?>">
                            <img src="<?php echo e($v['video_image']); ?>" alt="" class="img-fluid streamer-img">
                          </a>
                        </div>
                        <h4 class="mt-2"><a href="<?php echo e(route('user.liveSessionDetail',['id'=>$v['encryptVideoId']])); ?>" style="color: black"><?php echo e($v['title']); ?></a></h4>
                       <?php /* <p><?php echo e($v['session_date']); ?></p>
                        <p><?php echo e($v['description']); ?></p>*/ ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="alert alert-danger mt-20"><strong>No Featured Events Exists, Please check back later!</strong></div>
            <?php endif; ?>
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

    // Filter by category
    $(document).on( 'change', '#sel_category', function(e) {
      e.preventDefault();

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      var category_id = $(this).val();
      var username = $("#search-by-name").val();
      
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.sessions.filterByCategory')); ?>",
        data: { category_id:category_id, username:username },
        dataType: "JSON",
        success: function( resp )
        {
          $("#event-section").empty();

          if( resp.error == false )
          {
            var obj = resp.data;
            console.log( obj );

            var html_data = '';

            $.each( obj, function( key ) {

              html_data += '<h2 class="section-title feature-title">'+ obj[key].name +'</h2>';
              var events = obj[key].data;

              html_data += '<div class="row">';
              
              for( var i = 0; i < events.length; i++ ) {
                html_data +='<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data +='<div class="single-streamer">';
                html_data +='<div class="thumb-img">';
                //html_data +='<span class="thumb-date">'+ events[i].session_date +'</span>';
                
                html_data += '<h4 class="thumb-name text-white"> '+ events[i].name;
                html_data += '</h4>';

                html_data +='<a href="'+ events[i].details_url +'">';
                html_data +='<img src="'+ events[i].video_image +'" alt="" class="img-fluid streamer-img">';
                html_data +='</a>';
                //html_data +='<span class="price">$'+ events[i].amount +'</span>';
                html_data +='</div>';
                html_data +='<h4>'+ events[i].title +'</h4>';
                //html_data +='<p>'+ events[i].description +'</p>';
                html_data +='</div>';
                html_data +='</div>';
              }

              html_data += '</div>';
              $("#event-section").html(html_data);

            });
          } else {
            toastr.error("Live Videos not found for this category!");
          }
        }
      });

    });

    // Filter by username
    $(document).on( 'keypress', '#search-by-name', function(e) {

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      var category_id = $("#sel_category").val() == null ? $("#sel_categories").val() : $("#sel_category").val();
      var username = $(this).val();
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.sessions.filterByUsername')); ?>",
        data: { category_id:category_id, username:username },
        dataType: "JSON",
        success: function( resp )
        {
          $("#event-section").empty();

          if( resp.error == false )
          {
            var obj = resp.data;

            var html_data = '';

            $.each( obj, function( key ) {

              console.log(  );
              html_data += '<h2 class="section-title feature-title">'+ obj[key].name +'</h2>';
              var events = obj[key].data;

              html_data += '<div class="row">';
              
              for( var i = 0; i < events.length; i++ ) {
                html_data +='<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data +='<div class="single-streamer">';
                html_data +='<div class="thumb-img">';
                //html_data +='<span class="thumb-date">'+ events[i].session_date +'</span>';
                
                html_data += '<h4 class="thumb-name text-white"> '+ events[i].name;
                html_data += '</h4>';
                
                html_data +='<a href="'+ events[i].details_url +'">';
                html_data +='<img src="'+ events[i].video_image +'" alt="" class="img-fluid streamer-img">';
                html_data +='</a>';
                //html_data +='<span class="price">$'+ events[i].amount +'</span>';
                html_data +='</div>';
                html_data +='<h4>'+ events[i].title +'</h4>';
                //html_data +='<p>'+ events[i].description +'</p>';
                html_data +='</div>';
                html_data +='</div>';
              }

              html_data += '</div>';
              $("#event-section").html(html_data);

            });
          } else {
            toastr.error("Live sessions not found for this user!");
          }
        }
      });

    });

  });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>