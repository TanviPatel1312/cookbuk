<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php if( Auth::user()->picture ): ?>
              <img src="<?php echo e(Auth::user()->picture); ?>" id="img_profile" class="img-fluid">
            <?php else: ?>
              <img src="<?php echo e(asset('placeholder.png')); ?>" id="img_profile" class="img-fluid">
            <?php endif; ?>
          </div>
          <div class="upload-btn-wrapper browse-btn mt-4">
            <button class="btn"><img src="<?php echo e(asset('frontend/images/camera-icon.png')); ?>" alt="" class="img-fluid camera-icon">BROWSE IMAGE</button>
            <input type="file" name="picture" accept="image/png,image/jpeg" id="upload" aria-describedby="fileHelp"  />
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">EDIT PROFILE</h2>
          <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

          <form name="profile-form" id="profile-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" value="<?php echo e(Auth::id()); ?>">
            <label class="form-label">User Name <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input type="text" name="name" id="name" class="form-control border-0" placeholder="User Name" value="<?php echo e(Auth::user()->name); ?>">
            </div>
            <div id="div-name"></div>

            <div class="row">
              <?php if(Auth::user()->login_by == 'manual'): ?>
                <div class="col-md-6">
                  <label class="form-label">Email <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/email-icon-2.png')); ?>" alt="" class="img-fluid"></span>
                    </div>
                    <input type="email" name="email" id="email" class="form-control border-0" placeholder="Email" value="<?php echo e(Auth::user()->email); ?>">
                  </div>
                  <div id="div-email"></div>
                </div>
              <?php endif; ?>

              <?php
                if( !empty( Auth::user()->dob ) && Auth::user()->dob != "0000-00-00" ) {
                  $dob = date( 'd-m-Y', strtotime( Auth::user()->dob ) );
                } else {
                  $dob = "00-00-0000";
                }
              ?>

              <div class="col-md-6">
                <label class="form-label">Date of Birth <span class="valError">*</span></label>
                <div class="input-group input-border mb-3 datepicker">
                  <input readonly name="dob" type="text" id="datepicker" class="form-control border-0"
                  value="<?php echo e($dob); ?>">
                </div>
                <div id="div-dob"></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Country <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/flag-icon.png')); ?>" alt="" class="img-fluid"></span>                         
                  </div>
                  <select name="country" id="country" class="form-control custom-select border-0" autocomplete="off" >
                    <option disabled>Select Country</option>
                    <?php foreach( $countries as $key => $value ): ?>
                    <option <?php if( $value['id'] == Auth::user()->country ) { echo "Selected"; } ?> value="<?php echo e($value['id']); ?>"><?php echo e(ucfirst( $value['name'] )); ?></option>
                    <?php endforeach; ?>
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
                  <select name="state" id="state" data-url="<?php echo e(route('get.state')); ?>" data-target="#country"  class="form-control custom-select border-0" autocomplete="off">
                    <option disabled>Select State</option>
                    <?php foreach( $states as $key => $value ): ?>
                    <option <?php if( $value['id'] == Auth::user()->state ) { echo "Selected"; } ?> value="<?php echo e($value['id']); ?>"><?php echo e(ucfirst( $value['name'] )); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div id="div-state"></div>
              </div>
            </div>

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
                    <option <?php if( $occupation->id == Auth::user()->occupation ) { echo "Selected"; } ?> value="<?php echo e($occupation->id); ?>"><?php echo e(isset($occupation->name) ? $occupation->name : ''); ?></option>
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
                    <option <?php if( $city->id == Auth::user()->city ) { echo "Selected"; } ?> value="<?php echo e($city->id); ?>"><?php echo e(isset($city->ethnicity) ? $city->ethnicity : ''); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div id="div-city"></div>
              </div>

            </div>
            <label class="form-label">About Me</label>
            <div class="input-group input-border mb-3">                            
              <textarea name="description" id="description" class="form-control border-0" rows="3" placeholder="About Me" ><?php echo e(Auth::user()->description); ?></textarea>
            </div>

            <label class="form-label">Area of Expertise</label>
            <div class="input-group input-border mb-3">                            
              <input data-role="tagsinput" name="area_of_expertise" id="area_of_expertise" class="form-control border-0" placeholder="Type and press comma" value="<?php echo e(Auth::user()->area_of_expertise); ?>" >
            </div>

            <div class="row">
              <div class="col-md-12">
                <label class="form-label">Portfolio</label>
                <input type="file" name="portfolio[]" id="file-input" multiple accept="image/*">

                <div id="preview" class="pt-3">
                  <?php if( count( $portfolio ) > 0 ): ?>
                    <?php foreach( $portfolio as $key => $value ): ?>
                    <div class="img-wraps">
                      <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="closes delete-portfolio" title="Delete">×</a>
                      <img style="height: 100px;" class="img-responsive" src="<?php echo e($value['portfolio_path']); ?>">
                    </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <div id="div-portfolio"></div>

            <div class="text-center mt-5 mb-4">
              <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Submit</button>
              <button type="reset" class="btn btn-default big-btn black-btn min-wid-btn">RESET</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>

<!-- Upload Profile Crop modal -->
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
          <button class="btn btn-default big-btn crop-picture" type="button" id="uploadProfile" name="uploadProfile">
            <img src="<?php echo e(asset('frontend/images/video-icon-2.png')); ?>" alt="" class="img-fluid mr-2">CROP & UPLOAD
          </button>
        </div>
      </div>
      
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
  <script src="<?php echo e(asset('common/js/jquery.tagsinput.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('common/css/croppie.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('common/css/jquery.tagsinput.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">

  function previewImages() {

    var $preview = $('#preview');
    if (this.files) $.each(this.files, readAndPreview);

    function readAndPreview(i, file) {

      if( !/\.(jpeg|jpg|png|gif)$/i.test(file.name) ) {
        return alert(file.name +" is not an image");
      }

      var reader = new FileReader();

      $(reader).on( "load", function() {
        $preview.append($("<img/>", {src:this.result, height:100}));
      });

      reader.readAsDataURL(file);
    }
  }

  $('#area_of_expertise').tagsInput({
    width:'100%'
  });

  $('#file-input').on( "change", previewImages );

  $(document).ready( function() {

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
    $('#upload').on('change', function() {

      var fileTypes = ['jpg', 'jpeg', 'png'];

      var reader = new FileReader();

      var file = this.files[0]; // Get your file here
      var fileExt = file.type.split('/')[1]; // Get the file extension

      if (fileTypes.indexOf(fileExt) !== -1) {
        reader.onload = function (event) {
          $image_crop.croppie('bind', {
            url: event.target.result
          }).then(function(){
            console.log('jQuery bind complete');
          });
        }
        reader.readAsDataURL(this.files[0]);
        $('#uploadimageModal').modal('show');
      } else {
        toastr.error( " Only jpg, jpeg and png files is supported! " );
      }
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
          url:"<?php echo e(route('user.profile.crop')); ?>",
          type: "POST",
          data:{ "image": response, "_token" : "<?php echo e(csrf_token()); ?>" },
          success:function(data)
          {
            $('#uploadimageModal').modal('hide');
            $('#img_profile').attr( "src", data );
            toastr.success( "Image uploaded successfully." )
          }
        });
      })
    });

    var max_age_limit = "<?php echo e(Setting::get( 'max_register_age_limit' , 18 )); ?>";
    max_age_limit = max_age_limit ? max_age_limit : 15;

    var max_date;
    max_date = new Date( new Date().getFullYear(), new Date().getMonth(), new Date().getDate() );
    max_date.setFullYear( max_date.getFullYear() - max_age_limit );

    // Date picker
    $('#datepicker').datepicker({
      uiLibrary: 'bootstrap4',
      format : 'dd-mm-yyyy',
      maxDate: max_date
    });

    $('#city').select2();
    $('#occupation').select2();
    $('#country').select2();
    $('#state').select2();

    // change states when changing countries
    $(document).on( 'change', '#country', function(e) {
      e.preventDefault();
      var id = $(this).val();

      $.ajax({
        type: "GET",
        url: "<?php echo e(url('profile/states')); ?>/"+id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          if( resp.error == false ) {
            var data = resp.data;

            $("#state").empty();
            $("#state").append("<option selected disabled>Select State</option>");

            for( var i = 0; i < data.length; i++ ) {
              $("#state").append("<option value='"+data[i].id+"' selected>"+data[i].name+"</option>");
              $('#state').trigger('change');
            }
          }
        }
      });
    });

    /* Form validation edit profile */
    $("#profile-form").validate({
      errorClass: "valError",
      rules: {
        name: {
          required: true
        },
        email: {
          required: true,
          email: true,
          remote: {
            async: false,
            url:  "<?php echo e(route('user.profile.checkemail')); ?>",
            type: "POST",
            data: {
              email: function () {
                return $("#email").val();
              },
              id: function () {
                return $("#id").val();
              }
            }
          }
        },
        dob: {
          required: true
        },
        country: {
          required: true
        },
        occupation: {
          required: true
        },
        city: {
          required: true
        }
      },
      messages: {
        name: {
          required: "Name is required!"
        },
        email: {
          required: "Email is required!",
          remote: "Email already exists!"
        },
        dob: {
          required: "Date of birth is required!"
        },
        country: {
          required: "Country is required!"
        },
        occupation: {
          required: "Occupation is required!"
        },
        city: {
          required: "Ethnicity is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "name" ) {
          error.insertAfter( "#div-name" );
        } else if( element.attr("name") == "email" ) {
          error.insertAfter( "#div-email" );
        } else if( element.attr("name") == "dob" ) {
          error.insertAfter( "#div-dob" );
        } else if( element.attr("name") == "country" ) {
          error.insertAfter( "#div-country" );
        } else if( element.attr("name") == "state" ) {
          error.insertAfter( "#div-state" );
        } else if( element.attr("name") == "occupation" ) {
          error.insertAfter( "#div-occupation" );
        } else if( element.attr("name") == "city" ) {
          error.insertAfter( "#div-city" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit update profile form */
    $(document).on( 'submit', '#profile-form', function(e) {
      e.preventDefault();
      if( $(this).valid() )
      {
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.profile.save')); ?>",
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
              window.location.reload();
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }
      
    });

    /* Delete portfolio */
    $(document).on( 'click', '.delete-portfolio', function(e) {
      e.preventDefault();
      var id = $(this).attr("id");

      swal({
        title: "Sure want to delete portfolio?",
        text: "You will not be able to recover this once deleted!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $.ajax({
            url: "<?php echo e(url('profile/portfolio/delete')); ?>/"+id,
            type: 'DELETE',
            dataType: 'json',
            success: function( resp )
            {
              if(resp.error == false){
                toastr.success(resp.message).css("width","100%");
                window.location.reload();
              }  else {
                toastr.error(resp.message).css("width","100%");
              }
            }
          });
        } 
        else {
          swal("Cancelled", "Your event is safe :)", "error");
        }
      });
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>