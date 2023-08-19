<?php $__env->startSection('content'); ?>
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-3 text-center">
            <div class="profile-img">
              <?php if( Auth::user()->picture ): ?>
                <img src="<?php echo e(Auth::user()->picture); ?>" class="img-fluid">
              <?php else: ?>
                <img src="<?php echo e(asset('placeholder.png')); ?>"  class="img-fluid">
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-9">
            <h2 class="box-title">PROFILE</h2>
            <a href="<?php echo e(route('user.update.profile')); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/edit-icon.png')); ?>" alt="" class="img-fluid email-icon">Edit Profile</a>

            <div class="profile-details">
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p>User Name</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e(ucfirst( $user->name )); ?>

                        <?php if( Auth::user()->is_admin_verified ): ?>
                          <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                        <?php endif; ?>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p>Email</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e($user->email); ?></li>
                    </ul>
                  </div>
                </div>
                <?php /*<div class="col-md-6">
                  <div class="profile-box">
                    <p>Date of Birth</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e(date( "d-m-Y", strtotime( $user->dob ) )); ?></li>
                    </ul>
                  </div>
                </div>*/ ?>
             
                <div class="col-md-6">
                  <div class="profile-box">
                    <p>Country</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e($user->countrys->name); ?></li>
                    </ul>
                  </div>
                </div>
                <?php /*<div class="col-md-6">
                  <div class="profile-box">
                    <p>State</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e($user->states->name); ?></li>
                    </ul>
                  </div>
                </div>*/ ?>
              </div>

              <?php /* ?>
            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Occupation</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="{{ asset('frontend/images/occupation.png') }}" alt="" class="img-fluid"></span>
                    </li>
                    <li>{{ ucfirst( $user->occupation_name->name ) }}</li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Ethnicity</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="{{ asset('frontend/images/ethnically-icon.png') }}" alt="" class="img-fluid"></span>
                    </li>
                    <li>{{ ucfirst( $user->citys->ethnicity ) }}</li>
                  </ul>
                </div>
              </div>
            </div>
            <?php */ ?>

              <?php if( $user->description != '' ): ?>
                <div class="row">
                  <div class="col-md-12">
                    <div class="profile-box">
                      <p>About Me</p>
                      <ul class="user-data">
                        <li><?php echo e($user->description); ?></li>
                      </ul>
                    </div>
                  </div>
                </div>
              <?php endif; ?>

              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p>Photos</p>
                    <?php if( count( $user_portfolio ) ): ?>
                      <div id="animated-thumbnials">
                        <?php foreach( $user_portfolio as $key => $value ): ?>
                          <a href="<?php echo e($value['portfolio_path']); ?>">
                            <img class="img-responsive" style="height: 100px;" src="<?php echo e($value['portfolio_path']); ?>" />
                          </a>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      <div class="alert alert-danger mt-20" style="width: 100%;">
                        <strong>No Photos Exists!</strong>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-md-12">
                  <!-- AREA OF EXPERTISE - START -->
                  <h3 class="small-title mt-3">Hashtags</h3>
                  <div class="arias-of-expertise">
                    <ul>
                      <?php if( count( $area_of_expertise ) > 0 ): ?>
                        <?php foreach( $area_of_expertise as $key => $value ): ?>
                          <li>
                            <a><?php echo e(ucwords( $value )); ?></a>
                          </li>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <div class="alert alert-danger mt-20" style="width: 100%;">
                          <strong>No Hashtags Exists!</strong>
                        </div>
                      <?php endif; ?>
                    </ul>
                  </div>
                  <!-- AREA OF EXPERTISE - END -->
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <div class="row m-0 p-0">
                      <div class="col-6">
                        <h3 class="video-title mt-3">Videos</h3>
                      </div>
                      <div class="col-6">
                        <a href="<?php echo e(route('user.userVideos',['id'=>$encrypt_id])); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/cog-white.png')); ?>" alt="" class="img-fluid email-icon ">Manage Videos</a>
                      </div>
                    </div>

                    <?php if( count( $user_video ) ): ?>
                      <div>
                        <?php foreach( $user_video as $key => $value ): ?>
                          <a class="video-block" style="position: relative;" onclick="viewModel(<?php echo e($value['id']); ?>,'<?php echo e($value['video_path']); ?>');">
                            <div class="video-block-main" style="width: auto">
                              <video height="150" autoplay muted playsinline><source src="<?php echo e($value['video_path']); ?>"></video>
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
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <div class="row m-0 p-0">
                      <div class="col-6">
                        <h3 class="video-title mt-3">Recipes</h3>
                      </div>
                      <div class="col-6">
                        <a href="<?php echo e(route('user.userRecipes')); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/cog-white.png')); ?>" alt="" class="img-fluid email-icon ">Manage Recipes</a>
                      </div>
                    </div>

                    <?php if( count( $user_recipes ) ): ?>
                      <div>
                        <?php foreach( $user_recipes as $key => $value ): ?>
                          <?php $recipe_id=Crypt::encrypt( $value['id']);?>
                            <div class="recipe-block-main" style="width: auto">
                              <a href="<?php echo e(route('user.viewRecipe',['id'=>$recipe_id])); ?>"><img <?php if($value['feature_image']): ?> src="<?php echo e($value['feature_image']); ?>"  <?php else: ?> src="<?php echo e(asset('/images/live_stream.jpg')); ?>" <?php endif; ?> width="265"></a>
                              <div class="video-detail" style="position: absolute">
                                <a href="<?php echo e(route('user.viewRecipe',['id'=>$recipe_id])); ?>">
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
                  </div>
                </div>
              </div>

              <a href="javascript:void(0)" class="btn btn-default mt-2 delete-profile"><img src="<?php echo e(asset('frontend/images/delete-icon.png')); ?>" alt="" class="img-fluid email-icon">Delete Profile</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- / inner page content -->
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('common/js/lightgallery.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('common/css/lightgallery.css')); ?>" />
  <link rel="stylesheet" href="<?php echo e(asset('frontend/css/user-card.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
  <script type="text/javascript">
    function viewModel(id,url){
      var model_id='#videoModal'+id;
      var vid_url=url;
      var iframeid='#playvideo'+id;
      $(model_id).modal();
      $(iframeid).attr('src', vid_url);
    }
    $(document).ready( function() {

      $('#animated-thumbnials').lightGallery();

      // Delete profile
      $(document).on( 'click', '.delete-profile', function(e) {
        e.preventDefault();

        swal({
          title: "Sure want to delete profile?",
          text: "You will not be able to recover this once deleted!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
                .then((willDelete) => {
                  if (willDelete) {
                    $.ajax({
                      url: "<?php echo e(route('user.delete.profile')); ?>",
                      type: 'DELETE',
                      data: { _token: "<?php echo e(csrf_token()); ?>" },
                      dataType: 'json',
                      success: function( resp )
                      {
                        if( resp.error == false ) {
                          toastr.success(resp.message).css("width","100%");
                          window.location.href = "<?php echo e(route('user.logout')); ?>";
                        }  else {
                          toastr.error(resp.message).css("width","100%");
                        }
                      }
                    });
                  }
                  else {
                    swal("Cancelled", "Your profile is safe :)", "error");
                  }
                });
      });

    });
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>