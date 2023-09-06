<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  @include( 'frontend.include.css' )
  <title>{{ Setting::get('site_name') }}</title>
</head>

<body class="bg-color">
  <section class="login-wrapper">

    <div class="container ">
      <div class="row justify-content-center">
        <div class="col-md-7">
          <div class="text-center">
            <a href="#"><img src="{{Setting::get('site_logo')}}" alt="" class="img-fluid"></a>
            <h1 class="login-title mt-50 mb-3">LOGIN</h1>                        
          </div>
          <form name="formLogin" id="formLogin" class="signup-form login-form" role="form" method="POST" >
            <label class="form-label">Current Timezone <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{asset('frontend/images/timer-icon.png')}}" alt="" class="img-fluid"></span>
              </div>
              <?php $data = getLoginIpUserTimezone(); $userIpTimeZone = $data['timezone']?>
              <select name="timezone" id="timezone" class="form-control custom-select border-0" autocomplete="off" required>
                <option value="">Select Timezone</option>
                @foreach( $timezones as $key => $value )
                  <option <?php if( $value['timezone'] == $userIpTimeZone ) { echo "Selected"; } ?> value="{{ $value['timezone'] }}">({{$value['utc']}}) {{ $value['timezone']}}</option>
                @endforeach
              </select>
            </div>
            <div id="div-timezone"></div>
            <label class="form-label">{{ tr('email') }} <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{asset('frontend/images/email-icon-3.png')}}" alt="" class="img-fluid"></span>
              </div>
              <input type="text" name="email" id="email" class="form-control border-0" placeholder="Enter Your Address">
            </div>
            <div id="div-email"></div>

            <label class="form-label">Password <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{asset('frontend/images/lock-icon.png')}}" alt="" class="img-fluid"></span>
              </div>
              <input type="password" name="password" id="password" class="form-control border-0" placeholder="Enter Password">
            </div>
            <div id="div-password"></div>

            <div class="text-center">
              <div class="forgot-link">
                <a href="{{ url('/password/reset') }}" class="forgot-pass-tag">{{tr('forgot_password')}}</a>  
              </div>
              <button type="submit" class="btn btn-default big-btn min-wid-btn">LOGIN</button>
            </div>
          </form>
          
          @if( ( config( 'services.facebook.client_id' ) && config( 'services.facebook.client_secret' ) )
            || ( config( 'services.twitter.client_id' ) && config( 'services.twitter.client_secret' ) )
            || ( config( 'services.google.client_id' ) && config( 'services.google.client_secret' ) ) )
            <div class="or-text"><span>Or</span></div>
            <div class="social-login-btns">
              <ul>
                @if( config( 'services.facebook.client_id' ) && config( 'services.facebook.client_secret' ) )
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

          <div class="text-center mt-5">
            <p>{{ tr('new_account') }}<a href="{{ route( 'user.register.form' ) }}" class="purple-link"> {{ tr('register') }}</a></p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  @include('frontend.include.js')

  <script type="text/javascript">
    $(document).ready( function() {

      var dMin = new Date().getTimezoneOffset();
      var dtz = -(dMin/60);
      $("#userTimezone").val(jstz.determine().name());
      
      /* Form validation edit profile */
      $("#formLogin").validate({
        errorClass: "valError",
        rules: {
          email: {
            required: true,
            email: true
          },
          password: {
            required: true
          },
          timezone: {
            required: true
          }
        },
        messages: {
          email: {
            required: "Email is required!",
          },
          password: {
            required: "Password is required!"
          },
          timezone: {
            required: "Timezone is required!"
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "timezone" ) {
            error.insertAfter( "#div-timezone" );
          } else if( element.attr("name") == "email" ) {
            error.insertAfter( "#div-email" );
          } else if( element.attr("name") == "password" ) {
            error.insertAfter( "#div-password" );
          } else {
            error.insertAfter( element );
          }
        }
      });

      /* Submit update profile form */
      $(document).on( 'submit', '#formLogin', function(e) {
        e.preventDefault();
        if( $(this).valid() )
        {
          $.ajax({
            type: "POST",
            url: "{{ url('/login') }}",
            data: new FormData(this),
            dataType: "JSON",
            cache: false,
            contentType: false,
            processData: false,
            success: function( resp )
            {
              if( resp.error == false ) {
                toastr.success( resp.message );
                window.location.href = "{{ route('user.dashboard') }}"
              } else {
                toastr.error( resp.message );
              }
            }
          });
        }
        
      });
    });
  </script>
</body>

</html>