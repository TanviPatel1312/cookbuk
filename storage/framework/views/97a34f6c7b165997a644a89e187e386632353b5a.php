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
                    <li><?php echo e(ucfirst( $user->name )); ?></li>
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
              <div class="col-md-6">
                <div class="profile-box">
                  <p>Date of Birth</p>
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </li>
                    <li><?php echo e(date( "d-m-Y", strtotime( $user->dob ) )); ?></li>
                  </ul>
                </div>
              </div>
            </div>


            <div class="row">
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
              <div class="col-md-6">
                <div class="profile-box">
                  <p>State</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e($user->states->name); ?></li>
                    </ul>
                  </div>
                </div>
              </div>

              <?php /* ?>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p>Address</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span>
                      </li>
                      <li>@if( $user->address != '' )
                        {{ $user->address}}
                        @else 
                        {{'Address Not Mentioned'}}
                      @endif</li>
                    </ul>
                  </div>
                </div>
              </div>
              <?php */ ?>

              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p>Occupation</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/occupation.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e(ucfirst( $user->occupation_name->name )); ?></li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="profile-box">
                    <p>Ethnicity</p>
                    <ul class="user-data">
                      <li>
                        <span class=""><img src="<?php echo e(asset('frontend/images/ethnically-icon.png')); ?>" alt="" class="img-fluid"></span>
                      </li>
                      <li><?php echo e(ucfirst( $user->citys->ethnicity )); ?></li>
                    </ul>
                  </div>
                </div>
              </div>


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
              <a href="javascript:void(0)" class="btn btn-default mt-2 delete-profile"><img src="<?php echo e(asset('frontend/images/delete-icon.png')); ?>" alt="" class="img-fluid email-icon">Delete Profile</a>
            </div>                                                               
          </div>
        </div>
      </div>
    </section>
  <!-- / inner page content -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  $(document).ready( function() {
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