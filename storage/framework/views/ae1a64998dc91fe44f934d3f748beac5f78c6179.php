<?php $__env->startSection('title', tr('edit_user')); ?>

<?php $__env->startSection('content-header', tr('edit_user')); ?>

<?php $__env->startSection('styles'); ?>

<link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datepicker/datepicker3.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('common/css/croppie.css')); ?>">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">

  <div class="col-md-12">

    <div class="box box-primary">

      <div class="box-header label-primary">
        <b style="font-size:18px;"><?php echo $__env->yieldContent('title'); ?></b>
        <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-default pull-right"><?php echo e(tr('view_users')); ?></a>
      </div>

      <form id="create-form" class="form-horizontal" action="<?php echo e(route('admin.users.update')); ?>" method="POST" enctype="multipart/form-data" role="form">

        <div class="box-body">

          <input type="hidden" name="id" value="<?php echo e($users->id); ?>">

          <div class="row">
            <div class="col-lg-12">

              <div class="form-group">
                <div class="col-lg-6">
                  <label for="email">Name <span class="restric">*</span></label>
                  <input type="text" required name="name" value="<?php echo e($users->name); ?>" class="form-control" id="name" placeholder="">
                </div>

                <div class="col-lg-6">
                  <label for="email">Email <span class="restric">*</span></label>
                  <input readonly type="email" required class="form-control" value="<?php echo e($users->email); ?>" id="email" name="email" maxlength="255">
                </div>
              </div>

              <div class="form-group">
                <div class="col-lg-6">
                  <label for="email">DOB <span class="restric">*</span></label>
                  <input type="text" name="dob" class="form-control" placeholder="<?php echo e(tr('enter_dob')); ?> *" id="dob" required autocomplete="off" value="<?php echo e(date('d-m-Y', strtotime($users->dob))); ?>" readonly>
                </div>
              </div>

              <div class="form-group">
                
                <div class="col-lg-6">
                  <label for="occupation">Occupation <span class="restric">*</span></label>
                  <select required name="occupation" class="form-control" id="occupation" placeholder="Select Occupation">
                    <option value="">Select Occupation</option>
                    <?php foreach( $occupations as $occupation ): ?>
                    <option value="<?php echo e($occupation->id); ?>" <?php echo e($occupation->id==$users->occupation ? 'selected':''); ?>><?php echo e(isset($occupation->name) ? $occupation->name : ''); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-lg-6">
                  <label for="email">Ethnicity <span class="restric">*</span></label>
                  <select required name="city" class="form-control" id="city" placeholder="Select Ethnicity">
                    <option value="">Select Ethnicity</option>
                    <?php foreach($ethnicities as  $city): ?>
                    <option value="<?php echo e($city->id); ?>" <?php echo e($city->id==$users->city ? 'selected':''); ?>><?php echo e(isset($city->ethnicity) ? $city->ethnicity : ''); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

              </div>

              <div class="form-group">
                <div class="col-lg-6">
                  <label for="email">Country <span class="restric">*</span></label>
                  <select required name="country" class="form-control  country-select2" id="country"   data-url="<?php echo e(route('get.country')); ?>"  data-clear="#state">
                    <?php foreach($countrys as  $country): ?>
                      <option value="<?php echo e($country->id); ?>"><?php echo e(isset($country->name) ? $country->name : ''); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-lg-6">
                  <label for="email"><?php echo e(tr('state')); ?> <span class="restric">*</span></label>
                  <select required name="state" id="state" data-url="<?php echo e(route('get.state')); ?>" data-target="#country" class="form-control state-select2">
                    <?php foreach($states as  $state): ?>
                      <option value="<?php echo e($state->id); ?>"><?php echo e(isset($state->name) ? $state->name : ''); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <div class="col-lg-6">
                  <label for="email">Password</label>
                  <input type="password" name="password" class="form-control" id="password"  minlength="6">
                </div>

                <div class="col-lg-6">
                  <label for="email">Confirm Password</label>
                  <input type="password" name="password_confirmation" class="form-control" id="confirm-password"  minlength="6" >
                </div>
              </div>

              <div class="form-group">
                <div class="col-lg-6">
                  <label for="upload">Profile Image <span class="restric">*</span></label>
                  <input type="file" class="form-control" name="picture" id="upload">
                  <p class="help-block">Upload image for above user.</p>
                  <?php $img_src = $users->picture != '' ? $users->picture : asset('placeholder.png'); ?>
                  <img width="100px" height="auto" id="img_profile" src="<?php echo e($img_src); ?>">
                  <div id="div-picture"></div>
                  <input type="hidden" name="picture_path" id="picture_path" value="">
                  <input type="hidden" name="chat_picture_path" id="chat_picture_path" value="">
                </div>
              </div>

            </div>
            <div class="clearfix"></div>
            <br>
          </div>

          <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary"><?php echo e(tr('submit')); ?></button>
          </div>
          <input type="hidden" name="timezone" value="" id="userTimezone">
        </form>
      </div>
    </div>
  </div>

<div id="commonvalidation" data-validation="<?php echo e(url('common_check_exist')); ?>"></div>

<div id="uploadimageModal" class="modal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Crop Image</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12 text-center">
            <div id="profile_preview"></div>
          </div>
        </div>
        <div class="text-center mt-2">
          <button class="btn btn-primary big-btn crop-picture" type="button" id="uploadProfile" name="uploadProfile">CROP & UPLOAD</button>
        </div>
      </div>
      
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<script src="<?php echo e(asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<!-- <script src="<?php echo e(asset('assets/js/jstz.min.js')); ?>"></script> -->
<script src="<?php echo e(asset('assets/js/selectjs.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>

<script>

  $(document).ready(function () {

    $('#occupation').select2();
    $('#city').select2();

    /*** Bind croppie with preview section ***/
    $image_crop = $('#profile_preview').croppie({
      enableOrientation: true,
      viewport: {
        width:254,
        height:254,
        type:'square' //circle
      },
      boundary:{
        width:320,
        height:320
      }
    });

    /**** on selecting profile picture from file input, bind it with croppie preview ***/
    $('#upload').on('change', function(){
      var reader = new FileReader();
      reader.onload = function (event) {
        $image_crop.croppie('bind', {
          url: event.target.result
        }).then(function(){
          console.log('jQuery bind complete');
        });
      }
      reader.readAsDataURL(this.files[0]);
      $('#uploadimageModal').modal('show');
    });

    /*** On crop button click, send request data to crop post route where cropped image is saved in folder and name of image is returned.
    Save name of image in hidden input to get it in request data on edit profile form submit.
    Show prview image after updating src attribute which was hidden by us in beggining of this script ***/
    $('.crop-picture').click(function(event){
      $image_crop.croppie('result', {
        type: 'canvas',
        size: 'viewport'
      }).then(function(response){
        $.ajax({
          url:"<?php echo e(route('admin.user.cropimage')); ?>",
          type: "POST",
          data:{ "image": response, "_token" : "<?php echo e(csrf_token()); ?>" },
          success:function(data)
          {
            var res = $.parseJSON(data);
            console.log(res);
            $('#uploadimageModal').modal('hide');

            $('#img_profile').css( "display", "block" );
            $('#img_profile').attr( "src", res.user_picture );
            $('#picture_path').val( res.user_picture );
            $('#chat_picture_path').val( res.user_chat_picture );
          }
        });
      })
    });

    $.validator.addMethod("pwcheck", function(value) {
      return /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/.test(value) // consists of only these
      });

    
    $('#create-form').validate({
      debug: false,

      rules: {
        name: {
          required: true
        },
        email: {
          required: true
        },
        dob: {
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
        password: {
          minlength: 6
        },
        password_confirmation: {
          minlength: 6,
          equalTo: "#password"
        }

      },
      messages: {
        name: {
          required: "Name is required!"
        },
        email: {
          required: "Email is required!"
        },
        dob: {
          required: "Date of birth is required!"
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
        password: {
          minlength: "Please enter atleast 6 characters."
        },
        password_confirmation: {
          minlength: "password must be at least 6 characters long.",
          equalTo: "Confirm password does not match to password."

        }

      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.appendTo(element.parent()).addClass('text-danger');
      },
      submitHandler: function (e) {

        $("button[name='submit']").attr("disabled", "disabled").button('refresh');
        return true;

      },


    })
    
    
  });
</script>
<script>
  var max_age_limit = "<?php echo e(Setting::get('max_register_age_limit' , 18)); ?>";
  max_age_limit = max_age_limit ? "-"+max_age_limit+"y" : "-15y";

  $('#dob').datepicker({
    autoclose:true,
    format : 'dd-mm-yyyy',
    endDate: max_age_limit,
  });


 $(document).ready(function() {

  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
    // alert(dtz);
    $("#userTimezone").val(jstz.determine().name());
  });


 function loadFile(event, id){
    // alert(event.files[0]);
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById(id);
      // alert(output);
      output.src = reader.result;
      //$("#c4-header-bg-container .hd-banner-image").css("background-image", "url("+this.result+")");
    };
    reader.readAsDataURL(event.files[0]);
  }

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>