<!doctype html>
<html lang="en">

  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">
    <!-- custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/jquery.mCustomScrollbar.css')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(Setting::get( 'site_icon', asset( 'favicon.png' ) )); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/datepicker.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/default.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/media.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/custom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/custom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/select2/select2.min.css')); ?>">
    <title><?php echo e(Setting::get('site_name')); ?></title>
  </head>

  <body class="bg-color">
    <section class="login-wrapper">
      <div class="container ">
        <div class="row justify-content-center">
          <div class="col-lg-9 col-md-12">
            <div class="text-center">
              <a href="#"><img src="<?php echo e(asset('frontend/images/logo-big.png')); ?>" alt="" class="img-fluid"></a>
              <h1 class="login-title mt-80 mb-5">REGISTER STEP 2</h1>                        
            </div>
            <form class="signup-form" role="form" method="POST" id="signup-form">
              <?php echo csrf_field(); ?>


              <input type="hidden" name="name" id="name" value="<?php echo e($userData['name']); ?>">
              <input type="hidden" name="email" id="email" value="<?php echo e($userData['email']); ?>">
              <input type="hidden" name="unique_id" id="unique_id" value="<?php echo e($userData['unique_id']); ?>">
              <input type="hidden" name="login_by" id="login_by" value="<?php echo e($userData['login_by']); ?>">
              <input type="hidden" name="social_unique_id" id="social_unique_id" value="<?php echo e($userData['social_unique_id']); ?>">
              <input type="hidden" name="timezone" value="" id="userTimezone">

              <div class="row">
                <div class="col-md-6">
                  <label class="form-label">Occupation <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/occupation.png')); ?>" alt="" class="img-fluid"></span>
                    </div>
                    <select name="occupation" id="occupation" class="form-control custom-select border-0" autocomplete="off">
                      <option selected disabled>Select Occupation</option>
                      <?php foreach( $occupations as  $occupation ): ?>
                        <option value="<?php echo e($occupation->id); ?>"><?php echo e(isset($occupation->name) ? $occupation->name : ''); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div id="div-occupation"></div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Ethnicity <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/ethnically-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </div>
                    <select name="city" id="city" class="form-control custom-select border-0" autocomplete="off">
                      <option selected disabled>Select Ethnicity</option>
                      <?php foreach($ethnicities as  $city): ?>
                        <option value="<?php echo e($city->id); ?>"><?php echo e(isset($city->ethnicity) ? $city->ethnicity : ''); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div id="div-city"></div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Country <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </div>
                    <select name="country" id="country" data-url="<?php echo e(route('get.country')); ?>" data-clear="#state" class="form-control custom-select border-0 country-select2" autocomplete="off">
                      <option selected disabled>Select Country</option>
                    </select>
                  </div>
                  <div id="div-country"></div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">State <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>
                    </div>
                    <select name="state" id="state" data-url="<?php echo e(route('get.state')); ?>" data-target="#country"  class="form-control custom-select border-0 state-select2" autocomplete="off">
                      <option selected disabled>Select State</option>
                    </select>
                  </div>
                  <div id="div-state"></div>
                </div>

                <div class="col-md-6">
                  <?php $end = date('d-m-Y', strtotime('-15 years')); ?>
                  <label class="form-label">Date of Birth <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3 datepicker">
                    <input readonly type="text" name="dob" id="dob" class="form-control border-0"
                    placeholder="Date of birth" autocomplete="off" value="<?php echo e($end); ?>">
                  </div>
                  <div id="div-dob"></div>
                </div>

              </div>
              <div class="text-center mt-5">
                <!-- <a href="#" class="forgot-link">Forgot Password?</a> -->
                <button type="submit" class="btn btn-default big-btn min-wid-btn"><?php echo e(tr('submit')); ?></button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo e(asset('frontend/js/jquery-3.2.1.slim.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/datepicker.min.js')); ?>"></script>
    <script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>" ></script>
    <script src="<?php echo e(asset('common/js/additional-methods.min.js')); ?>" ></script>
    <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>" ></script>
    <script src="<?php echo e(asset('common/js/select2.min.js')); ?>" ></script>
    <script src="<?php echo e(asset('assets/js/selectjs.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jstz.min.js')); ?>"></script>
  </body>

  <script type="text/javascript">
    $(document).ready( function() {

      var max_age_limit = "<?php echo e(Setting::get( 'max_register_age_limit' , 18 )); ?>";
      max_age_limit = max_age_limit ? max_age_limit : 15;
      // alert(max_age_limit);

      var max_date;
      max_date = new Date( new Date().getFullYear(), new Date().getMonth(), new Date().getDate() );
      max_date.setFullYear( max_date.getFullYear() - max_age_limit );

      // Date picker
      $('#dob').datepicker({
        uiLibrary: 'bootstrap4',
        autoclose:true,
        format : 'dd-mm-yyyy',
        maxDate: max_date
      });

      var dMin = new Date().getTimezoneOffset();
      var dtz = -(dMin/60);
      $("#userTimezone").val(jstz.determine().name());

      $.validator.addMethod("pwcheck", function(value) {
        return /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/.test(value) // consists of only these
      });

      $('#occupation').select2();
      $('#city').select2();

      /* Form validation edit profile */
      $("#signup-form").validate({
        errorClass: "valError",
        rules: {
          name: {
            required: true
          },
          occupation: {
            required: true
          },
          city: {
            required: true
          },
          country: {
            required: true
          },
          state: {
            required: true
          },
          dob: {
            required: true
          }
        },
        messages: {
          name: {
            required: "Name is required!",
          },
          occupation: {
            required: "Occupation is required!"
          },
          city: {
            required: "Ethnicity is required!"
          },
          country: {
            required: "Country is required!"
          },
          state: {
            required: "State is required!"
          },
          dob: {
            required: "Date of birth is required!"
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "name" ) {
            error.insertAfter( "#div-name" );
          } else if( element.attr("name") == "occupation" ) {
            error.insertAfter( "#div-occupation" );
          } else if( element.attr("name") == "city" ) {
            error.insertAfter( "#div-city" );
          } else if( element.attr("name") == "country" ) {
            error.insertAfter( "#div-country" );
          } else if( element.attr("name") == "state" ) {
            error.insertAfter( "#div-state" );
          } else if( element.attr("name") == "dob" ) {
            error.insertAfter( "#div-dob" );
          } else {
            error.insertAfter( element );
          }
        }
      });

      /* Submit update profile form */
      $(document).on( 'submit', '#signup-form', function(e) {
        e.preventDefault();
        if( $(this).valid() )
        {
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('register.next.step')); ?>",
            data: new FormData(this),
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function( resp )
            {
              console.log( resp );
              if( resp.error == false ) {
                toastr.success( resp.message );
                window.location.href = "<?php echo e(url('/')); ?>"
              } else {
                toastr.error( resp.message );
              }
            }
          });
        }
        
      });
    });
  </script>

</html>