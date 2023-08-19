<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('common/js/lightgallery.js')); ?>"></script>
  <script src="<?php echo e(asset('common/plugins/fullcalendar/js/moment.min.js')); ?>"></script>
  <script src="<?php echo e(asset('common/plugins/fullcalendar/js/fullcalendar.min.js')); ?>"></script>
  <script src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('common/css/lightgallery.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/user-card.css')); ?>" />  
  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.css')); ?>">
  <link rel='stylesheet' type="text/css" href="<?php echo e(asset('common/plugins/fullcalendar/css/fullcalendar.min.css')); ?>"/>
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/pagination.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap user-card-section">
    <div class="container custom-container">
      <div class="row">
        <div class="col-xl-8 col-lg-8">
          <div class="user-card-box">
            <div class="row">
              <div class="col-md-4">
                <div class="user-card-padding user-card-padding-mobile">
                  <div>
                  <?php if( $streamer['picture'] != '' ): ?>
                    <img src="<?php echo e($streamer['picture']); ?>" alt="" class="user-card-profile">
                  <?php else: ?>
                    <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="user-card-profile">
                  <?php endif; ?>
                  </div>
                  <div>
                  <h2 class="user-profile-name">
                    <?php echo e(strtoupper( $streamer['name'] )); ?>

                    <?php if( $streamer['is_admin_verified'] ): ?>
                      <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                    <?php endif; ?>
                  </h2>
                  <h3 class="small-title">Location</h3>
                  <p><?php echo e($streamer['country_name']); ?></p>
                  <h3 class="small-title">About me</h3>
                  <p><?php echo e($streamer['description']); ?></p>
                  </div>
                </div>
              </div>
              <div class="col-md-8 card-border-left">
                <div class="user-card-padding">
                  <!-- FOLLOWERS - START -->
                    <div class="followers-box">
                      <ul class="follower-ul">
                        <li>
                          <p class="follower-icon">
                            <img src="<?php echo e(asset('frontend/images/follower-icon.png')); ?>" alt="" class="img-fluid mr-2">
                            <span id="followers_count"><?php echo e($streamer['followers']); ?> - FOLLOWERS</span>
                          </p>
                        </li>
                        <li>
                          <p class="follower-icon" id="follow-button">
                            <?php if( empty( $streamer['is_following'] ) ): ?>
                            <a id="<?php echo e($streamer['unique_id']); ?>" href="javascript:void(0)" class="follow_user"><img src="<?php echo e(asset('frontend/images/follower-icon.png')); ?>" alt="" class="img-fluid mr-2"><span>FOLLOW</span></a>
                            <?php else: ?>
                            <a id="<?php echo e($streamer['is_following']->id); ?>" href="javascript:void(0)" class="unfollow_user"><img src="<?php echo e(asset('frontend/images/follower-icon.png')); ?>" alt="" class="img-fluid mr-2"><span>UNFOLLOW</span></a>
                            <?php endif; ?>
                          </p>
                        </li>
                      </ul>
                    </div>
                  <!-- FOLLOWERS - END -->

                  <!-- PORTFOLIO - START -->
                    <div class="portfolio-box">
                      <h3 class="small-title">Photos</h3>
                      <div class="row m-0" >
                        <?php if( count( $streamer['portfolio'] ) ): ?>
                          <?php foreach( $streamer['portfolio'] as $key => $value ): ?>
                            <div class="col-sm-3 col-6 p-1" id="aniimated-thumbnials-<?php echo e($key); ?>">
                              <a href="<?php echo e($value['portfolio_path']); ?>">
                                <img src="<?php echo e($value['portfolio_path']); ?>" class="portfolio-img img-fluid">
                              </a>
                            </div>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <div class="alert alert-danger mt-10" style="width: 100%;">
                            <strong>No Photos Added!</strong>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  <!-- PORTFOLIO - END -->

                  <?php /* ?>
                  <div class="testimonial-wrap mt-3">
                    <h3 class="small-title">Testimonials</h3>
                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                      <ol class="carousel-indicators">
                        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                        <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                        <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                      </ol>
                      <div class="carousel-inner">
                        <div class="carousel-item active">
                          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                            quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                            consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                            cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        </div>
                        <div class="carousel-item">
                          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                            quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                            consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                            cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        </div>
                        <div class="carousel-item">
                          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                            quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                            consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                            cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
                          proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php */ ?>

                  <!-- AREA OF EXPERTISE - START -->
                    <h3 class="small-title mt-3">Hashtags</h3>
                    <div class="arias-of-expertise">
                      <ul>
                        <?php if( count( $streamer['area_of_expertise'] ) > 0 ): ?>
                          <?php foreach( $streamer['area_of_expertise'] as $key => $value ): ?>
                          <li>
                            <a><?php echo e(ucwords( $value )); ?></a>
                          </li>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <div class="alert alert-danger mt-20" style="width: 100%;">
                            <strong>No Hashtags Added!</strong>
                          </div>
                        <?php endif; ?>
                      </ul>
                    </div>
                  <!-- AREA OF EXPERTISE - END -->

                  <!-- VIDEOS - START -->
                  <h3 class="small-title mt-3">Videos</h3>
                  <div class="arias-of-expertise">
                    <ul>
                      <?php if( count( $user_video ) ): ?>
                        <div>
                          <?php foreach( $user_video as $key => $value ): ?>
                            <a class="video-block" style="position: relative;" onclick="viewModel(<?php echo e($value['id']); ?>,'<?php echo e($value['video_path']); ?>');">
                              <div class="video-block-main video-block-main2" style="width: auto">
                                <video height="140" autoplay muted playsinline><source src="<?php echo e($value['video_path']); ?>"></video>
                                <div class="video-detail" style="position: absolute">
                                  <h6><?php echo e(ucWords( $value['title'] )); ?></h6>
                                  <h6 class="vid-category-name"><?php echo e(ucWords( getOccupation($value['category_id']) )); ?></h6>
                                </div>
                                <i class="fa fa-play"></i>
                              </div>
                            </a>
                            <div id="videoModal<?php echo e($value['id']); ?>" class="modal fade">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                  </div>
                                  <div class="modal-body video-model">
                                    <iframe class="video-frame" id="playvideo<?php echo e($value['id']); ?>" height="100%" src="" frameborder="0" allowfullscreen></iframe>
                                  </div>
                                </div>
                              </div>
                            </div>
                          <?php endforeach; ?>
                        </div>
                      <?php else: ?>
                        <div class="alert alert-danger mt-20" style="width: 100%;">
                          <strong>No Videos Exists!</strong>
                        </div>
                      <?php endif; ?>
                    </ul>
                  </div>
                  <!-- VIDEOS - END -->

                  <!-- RECIPE - START -->
                  <h3 class="small-title mt-3">Recipes</h3>
                  <div class="arias-of-expertise">
                    <ul>
                      <?php if( count( $user_recipes ) ): ?>
                        <div>
                          <?php foreach( $user_recipes as $key => $value ): ?>
                            <?php $recipe_id=Crypt::encrypt( $value['id']);?>
                            <div class="recipe-block-main" style="width: auto">
                              <a href="<?php echo e(route('user.recipeDetail',['id'=>$recipe_id])); ?>"><img <?php if($value['feature_image']): ?> src="<?php echo e($value['feature_image']); ?>"  <?php else: ?> src="<?php echo e(asset('/images/live_stream.jpg')); ?>" <?php endif; ?> width="170"></a>
                              <div class="video-detail" style="position: absolute">
                                <a href="<?php echo e(route('user.recipeDetail',['id'=>$recipe_id])); ?>">
                                  <h6><?php echo e(ucWords( $value['title'] )); ?></h6>
                                  <h6 class="vid-category-name"><?php echo e(ucWords( getOccupation($value['category_id']) )); ?></h6>
                                </a>
                              </div>
                            </div>
                          <?php endforeach; ?>
                        </div>
                      <?php else: ?>
                        <div class="alert alert-danger mt-20" style="width: 100%;">
                          <strong>No Recipes Exists!</strong>
                        </div>
                      <?php endif; ?>
                    </ul>
                  </div>
                  <!-- RECIPE - END -->
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4">
          <div class="user-card-box h-auto">
            
            <div class="user-card-padding text-center">
              <a href="<?php echo e(url('groupsession/publisher-sessions')); ?>/<?php echo e($streamer['unique_id']); ?>" class="btn btn-default"><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid email-icon">LIVE EVENTS</a>
            </div>
            <div class="calendar-sectn">
              <h3 class="small-title">Book your session</h3>
              <div id='calendar' class="calendar-sesson"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>

<!-- Session listing modal -->
  <div class="modal fade" id="booking-listing" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Session List</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="table-responsive" id="events-listing-section">
            <table class="table table-striped" id="event-table">
              <thead>
                <tr>
                  <th>TITLE</th>
                  <th>DATE</th>
                  <th>AMOUNT</th>                  
                  <th>ACTION</th>                                            
                </tr>
              </thead>
              <tbody id="event-table-body">                
              </tbody>
            </table>
          </div>              
        </div>
      </div>
    </div>
  </div>
<!-- /Session listing modal -->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  $(document).ready( function() {
    var portfolio_cnt = "<?php echo e($streamer['portfolio_cnt']); ?>";
    var host_id = "<?php echo e($streamer['id']); ?>";

    for( var i = 0; i < portfolio_cnt; i++ ) {
      $('#aniimated-thumbnials-'+i).lightGallery();
    }

    // Follow user
    $(document).on( 'click', '.follow_user', function(e) {
      e.preventDefault();
      var user_unique_id = $(this).attr( "id" );

      $.ajax({
        type: "GET",
        url: "<?php echo e(url( 'user-follow' )); ?>/"+user_unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );

          if( resp.error == false ) {
            // Set follower count
            $("#followers_count").empty();
            var html_data = resp.followers_cnt+" - FOLLOWERS";
            $("#followers_count").html(html_data);

            // Get following data
            var followingData = resp.following_data;

            // change follow button to unfollow
            var imgurl = "<?php echo e(asset('frontend/images/follower-icon.png')); ?>";
            var html_data_2 = '<a id="'+ followingData.id +'" href="javascript:void(0)" class="unfollow_user">';
            html_data_2 += '<img src="'+ imgurl +'" alt="" class="img-fluid mr-2">';
            html_data_2 += '<span>UNFOLLOW</span></a>';

            $("#follow-button").empty();
            $("#follow-button").html(html_data_2);

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });

    // Unfollow user
    $(document).on( 'click', '.unfollow_user', function(e) {
      e.preventDefault();
      var user_unique_id = $(this).attr( "id" );

      $.ajax({
        type: "GET",
        url: "<?php echo e(url( 'user-unfollow' )); ?>/"+user_unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );

          if( resp.error == false ) {
            $("#followers_count").empty();

            var html_data = resp.followers_cnt+" - FOLLOWERS";
            $("#followers_count").html(html_data);

            // Get user card data
            var user = resp.user;

            // change unfollow button to follow
            var imgurl = "<?php echo e(asset('frontend/images/follower-icon.png')); ?>";
            var html_data_2 = '<a id="'+ user.unique_id +'" href="javascript:void(0)" class="follow_user">';
            html_data_2 += '<img src="'+ imgurl +'" alt="" class="img-fluid mr-2">';
            html_data_2 += '<span>FOLLOW</span></a>';

            $("#follow-button").empty();
            $("#follow-button").html( html_data_2 );

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });

    var table = $("#event-table").DataTable({
      'pageLength' : 5,
      'paging'      : true,
      'searching'   : true,
      'ordering'    : true,
      'serverside'  : true,
      'processing'  : true,
      'autoWidth'   : true,
      'data': []
    });

    var date = new Date();
    var d = date.getDate();
    var m = date.getMonth();
    var y = date.getFullYear();

    var session_data = <?php echo json_encode($session_array) ?>;

    var event_array = session_data;
    console.log( event_array );

    $('#calendar').fullCalendar({
      header: {
        left: 'prev',
        center: 'title',
        right: 'next'
      },
      selectable: false,
      editable: false,
      events: event_array,
      eventClick:function(event) {
        var sel_date = event.start._i;

        $.ajax({
          url:"<?php echo e(route('user.group_session.subscriber.getHostSessionByDate')); ?>",
          type:"POST",
          data:{sel_date:sel_date,host_id:host_id},
          dataType: "JSON",
          success:function( resp )
          {
            if( resp.error == false ) {
              var data = resp.data;
              table.clear().draw();
              table.rows.add(data);
              table.columns.adjust().draw();
              $("#booking-listing").modal( "show" );
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }      
    });
  });

  $("#accordion").on("hide.bs.collapse show.bs.collapse", e => {
    $(e.target)
    .prev()
    .find("i:last-child")
    .toggleClass("fa-minus fa-plus");
  });

  // equal height
  $(document).ready(function(){
    if ($(window).width() > 991) {
      $('.user-card-section').each(function(){  
        var highestBox = 0;
        $('.user-card-box', this).each(function(){
          if($(this).height() > highestBox) {
            highestBox = $(this).height(); 
          }
        });  
        $('.user-card-box',this).height(highestBox);
      }); 
    }
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>