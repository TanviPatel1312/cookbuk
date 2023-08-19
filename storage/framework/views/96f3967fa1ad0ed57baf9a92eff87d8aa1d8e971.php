

<?php $__env->startSection('content'); ?>
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row justify-content-center">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <img src="<?php echo e($event['picture']); ?>" alt="" class="img-fluid">
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">FEATURED EVENT
            <?php if( $event['video_url'] != '' ): ?>
              <a href="javascript:void(0)" data-toggle="modal" data-target="#trailorModal" >
                <span class="video-icon"><span class="sidebar-icon sidebar-icon-3"></span></span>
              </a>
            <?php endif; ?>
          </h2>
          <a href="<?php echo e($event['url']); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/edit-icon.png')); ?>" alt="" class="img-fluid email-icon">Book</a>

          <div class="profile-details">
            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Title of Session</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/ethnically-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e(ucwords( $event['title'] )); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Session Date</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['session_date']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Start Time</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['start_time']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>End Time</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['end_time']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Flat Joining Fee</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/doller-sign.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['amount']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Number of Joining Users</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['userjoined']); ?>/<?php echo e($event['total_user_join']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Category</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/occupation.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['category_name']); ?></li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Wishlisted</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/user-number.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e($event['user_wishlisted']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="profile-box">
                  <p>Description</p>
                  <ul class="user-data">                                        
                    <li><?php echo e($event['description']); ?></li>
                  </ul>
                </div>
              </div>
            </div>

          </div>                                                               
        </div>
      </div>
    </div>
  </section>
</div>

<!-- TRAILER MODAL -->
  <div class="modal fade" id="trailorModal" tabindex="-1" role="dialog" aria-labelledby="trailorModal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <!-- 16:9 aspect ratio -->
          <div class="embed-responsive embed-responsive-16by9">
            <video width="100%" height="auto" controls id="myvideo" >
              <source src="<?php echo e($event['video_url']); ?>" >
            </video>
          </div>
        </div>
      </div>
    </div>
  </div>
<!-- TRAILER MODAL -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
  <script type="text/javascript">
    $(document).ready( function() {});
  </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>