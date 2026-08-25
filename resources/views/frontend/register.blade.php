<!doctype html>
<html lang="en">

  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <!-- custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery.mCustomScrollbar.css') }}">
    <link rel="icon" type="image/png" href="{{ Setting::get( 'site_icon', asset( 'favicon.png' ) ) }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/media.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('common/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('common/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-css/plugins/select2/select2.min.css') }}">
    <title>{{ Setting::get('site_name') }}</title>
  </head>

  <body class="bg-color">
    <section class="login-wrapper">
      <div class="container ">
        <div class="row justify-content-center">
          <div class="col-lg-9 col-md-12">
            <div class="text-center">
              <a href="#"><img src="{{ asset('frontend/images/logo-big.png') }}" alt="" class="img-fluid"></a>
              <h1 class="login-title mt-50 mb-4">REGISTER</h1>                        
            </div>
            <form class="signup-form" role="form" method="POST" id="signup-form">
              {!! csrf_field() !!}
              <div class="row">
                
                <div class="col-md-6">
                  <label class="form-label">{{tr('name')}} <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/user-icon.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <input name="name" id="name" type="text" class="form-control border-0" placeholder="Enter Your Name" autocomplete="off">
                  </div>
                  <div id="div-name"></div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">{{tr('email')}} <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/email-icon-3.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <input name="email" id="email" type="text" class="form-control border-0" placeholder="Enter Your Address" autocomplete="off">
                  </div>
                  <div id="div-email"></div>
                </div>

                {{--<div class="col-md-6">
                  <label class="form-label">Food Type <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/occupation.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <select name="occupation" id="occupation" class="form-control custom-select border-0" autocomplete="off">
                      <option selected disabled>Select Food Type</option>
                      @foreach( $occupations as  $occupation )
                        <option value="{{$occupation->id}}">{{ $occupation->name or '' }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div id="div-occupation"></div>
                </div>--}}

                {{--<div class="col-md-6">
                  <label class="form-label">Ethnicity <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/ethnically-icon.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <select name="city" id="city" class="form-control custom-select border-0" autocomplete="off">
                      <option selected disabled>Select Ethnicity</option>
                      @foreach($ethnicities as  $city)
                        <option value="{{$city->id}}">{{ $city->ethnicity or '' }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div id="div-city"></div>
                </div>--}}

                <div class="col-md-6">
                  <label class="form-label">Country <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <?php $data = getLoginIpUserTimezone(); $userCountry = !empty($data['county_name']) ? $data['county_name'] : 'Select Country' ?>
                    <select name="country" id="country" data-url="{{ route('get.country') }}" data-clear="#state" class="form-control custom-select border-0 country-select2" autocomplete="off">
                      <option selected>{{$userCountry}}</option>
                    </select>
                  </div>
                  <div id="div-country"></div>
                </div>

                {{--<div class="col-md-6">
                  <label class="form-label">State <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <select name="state" id="state" data-url="{{ route('get.state') }}" data-target="#country"  class="form-control custom-select border-0 state-select2" autocomplete="off">
                      <option selected disabled>Select State</option>
                    </select>
                  </div>
                  <div id="div-state"></div>
                </div>--}}

               {{-- <div class="col-md-6">--}}
                  <?php /*$end = date('d-m-Y', strtotime('-15 years')); */?>
                 {{-- <label class="form-label">Date of Birth <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3 datepicker">
                    <input readonly type="text" name="dob" id="dob" class="form-control border-0"
                    placeholder="Date of birth" autocomplete="off" value="{{ $end }}">
                  </div>
                  <div id="div-dob"></div>--}}
                {{--</div>--}}

                <div class="col-md-6">
                  <label class="form-label">Password <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/lock-icon.png') }}" alt="" class="img-fluid"></span>
                    </div> 
                    <input name="password" id="password" type="password" class="form-control border-0" placeholder="Enter Your Password" autocomplete="off">
                  </div>
                  <div id="div-password"></div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Confirm Password <span class="valError">*</span></label>
                  <div class="input-group input-border mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/lock-icon.png') }}" alt="" class="img-fluid"></span>
                    </div>
                    <input name="password_confirmation" id="password_confirmation" type="password" class="form-control border-0" placeholder="Enter Your Password" autocomplete="off">
                  </div>
                  <div id="div-password_confirmation"></div>
                </div>

                <input type="hidden" name="timezone" value="" id="userTimezone">

              </div>
              <div class="text-center mt-4">
                <!-- <a href="#" class="forgot-link">Forgot Password?</a> -->
                <button type="submit" class="btn btn-default big-btn min-wid-btn">{{tr('submit')}}</button>
              </div>
            </form>

            @if( ( config( 'services.facebook.client_id' ) && config( 'services.facebook.client_secret') )
            || ( config( 'services.twitter.client_id' ) && config( 'services.twitter.client_secret' ) )
            || ( config( 'services.google.client_id' ) && config( 'services.google.client_secret') ) )
              <div class="or-text"><span>Or</span></div>
              <div class="social-login-btns">
                <ul>
                  @if(config('services.facebook.client_id') && config('services.facebook.client_secret'))
                    <li>
                      <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                        <input type="hidden" value="facebook" name="provider" id="provider">
                        <button type="submit"><i class="fa fa-facebook"></i></button>
                      </form>
                    </li>
                  @endif
                  @if(config('services.google.client_id') && config('services.google.client_secret'))
                      <li>
                        <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                          <input type="hidden" value="google" name="provider" id="provider">
                          <button type="submit"><i class="fa fa-google"></i></button>
                        </form>
                      </li>
                    @endif
                </ul>
              </div>
            @endif
            <div class="text-center mt-3">
              <p>Already Have an Account?<a href="{{ route('user.login.form') }}" class="purple-link"> Login</a></p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="{{ asset('frontend/js/jquery-3.2.1.slim.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>
    <script src="{{ asset('frontend/js/datepicker.min.js') }}"></script>
    <script src="{{asset('common/js/jquery.validate.min.js')}}" ></script>
    <script src="{{asset('common/js/additional-methods.min.js')}}" ></script>
    <script src="{{asset('common/js/toastr.min.js')}}" ></script>
    <script src="{{asset('common/js/select2.min.js')}}" ></script>
    <script src="{{ asset('assets/js/selectjs.js') }}"></script>
    <script src="{{asset('assets/js/jstz.min.js')}}"></script>
  </body>

  <script type="text/javascript">
    $(document).ready( function() {

      var max_age_limit = "{{ Setting::get( 'max_register_age_limit' , 18 ) }}";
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
          email: {
            required: true,
            email: true,
            remote: {
              async: false,
              url:  "{{ url('common_check_exist') }}",
              type: "post",
              data: {
                form_field: function () {
                  return $("#email").val();
                },
                id: function ()
                {
                  return $("#id").val();
                },
                db_field: function () {
                  return 'email';
                },
                table: function () {
                  return 'users';
                },

              }
            }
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
          },
          password: {
            required: true,
            minlength: 6
          },
          password_confirmation: {
            required: true,
            minlength: 6,
            equalTo: "#password"
          }
        },
        messages: {
          name: {
            required: "Name is required!",
          },
          email: {
            required: "Email is required!",
            remote: "Email already exists!"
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
          },
          password: {
            required: "Password is required!",
            minlength: "Please enter atleast 6 characters."
          },
          password_confirmation: {
            required: "Confirm password is required!",
            minlength: "Please enter atleast 6 characters.",
            equalTo: "Password did not matched!"
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "name" ) {
            error.insertAfter( "#div-name" );
          } else if( element.attr("name") == "email" ) {
            error.insertAfter( "#div-email" );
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
          } else if( element.attr("name") == "password" ) {
            error.insertAfter( "#div-password" );
          } else if( element.attr("name") == "password_confirmation" ) {
            error.insertAfter( "#div-password_confirmation" );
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
            url: "{{ url('/register') }}",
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
                window.location.href = "{{ url('/') }}"
              } else {
                toastr.error( resp.message );
              }
            }
          });
        }
        
      });
    });
  </script>

  <script>
    @if(Session::has('err_message'))
      toastr.error("{{ Session::get('err_message') }}");
    @endif
  </script>

</html>