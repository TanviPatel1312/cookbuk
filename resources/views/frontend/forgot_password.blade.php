<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  @include( 'frontend.include.css' )
  <title>Money for minutes</title>
</head>

<body class="bg-color">
  <?php
    if( config('mail.username') &&  config('mail.password')) {
      $disabled = false;
    } else {
      $disabled = true;
    }
  ?>
  <section class="login-wrapper">        
    <div class="container ">
      <form id="forgotForm" name="forgotForm" method="post" >
        <div class="row justify-content-center">
          
          <div class="col-md-7">
            <div class="text-center">
              <a href="#"><img src="{{ asset('frontend/images/logo-big.png') }}" alt="" class="img-fluid"></a>
              <h1 class="login-title mt-80 mb-5">{{tr('forgot_password')}}</h1>                        
            </div>
            @if($disabled)
              <p>{{tr('forgot_password_note')}}</p>
            @endif

            @include('notification.notify')

            <label class="form-label">Email</label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/email-icon-3.png') }}" alt="" class="img-fluid"></span>
              </div>
              <input name="email" id="email" type="text" class="form-control border-0" placeholder="Enter Your Address">
            </div>
            <div id="div-email"></div>

            <div class="text-center custome-margin">
              @if($disabled)
                <button type="button" class="btn btn-default big-btn min-wid-btn" disabled>{{tr('submit')}}</button>
              @else
                <button type="submit" class="btn btn-default big-btn min-wid-btn">{{tr('submit')}}</button>
              @endif
            </div>
            <div class="text-center mt-5">
              <p class="grey-color">Already Have an Account? <a href="{{ route('user.login.form') }}" class="purple-link">Login</a></p>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  @include('frontend.include.js')

  <script type="text/javascript">
    $(document).ready( function() {
      /* Form validation edit profile */
      $("#forgotForm").validate({
        errorClass: "valError",
        rules: {
          email: {
            required: true,
            email: true
          }
        },
        messages: {
          email: {
            required: "Email is required!",
          }
        },
        errorPlacement: function( error, element ) {
          if( element.attr("name") == "email" ) {
            error.insertAfter( "#div-email" );
          } else {
            error.insertAfter( element );
          }
        }
      });

      /* Submit update profile form */
      $(document).on( 'submit', '#forgotForm', function(e) {
        e.preventDefault();

        var url = "{{ $disabled ? '' : route('user.forgot.password') }}";

        if( $(this).valid() )
        {
          $.ajax({
            type: "POST",
            url: url,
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
</body>

</html>