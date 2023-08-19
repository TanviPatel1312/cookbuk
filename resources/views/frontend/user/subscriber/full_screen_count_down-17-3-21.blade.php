<?php header('Access-Control-Allow-Origin: *');?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <!-- custom CSS -->
    <link rel="icon" type="image/png" href="{{ Setting::get( 'site_icon', asset( 'favicon.png' ) ) }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/media.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('common/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('common/css/toastr.min.css') }}">
    <title>@if(Setting::get('site_name')) {{Setting::get('site_name') }} @else {{tr('site_name')}} @endif</title>
    <noscript>
      <META HTTP-EQUIV="Refresh" CONTENT="0;URL=ShowErrorPage.html">
    </noscript>
  </head>

  <body class="bg-color">
    <!-- Header -->
    <header>
      <div class="container-fluid custom-width-fluid">
        <div class="top-header">
          <div class="row">
            <div class="col-sm-6">
              <a href="javascript:void(0)">
                <img src="{{ asset('frontend/images/logo.png') }}" alt="" class="img-fluid">
              </a>
            </div>
            <div class="col-sm-6 text-right">
              <div class="header-right align-items-center">
               
                @if( Auth::check() )
                  <div class="dropdown">
                    <a href="javascript:void(0)" class="user-info" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      @if(Auth::user()->picture != "")
                        <img src="{{Auth::user()->picture}}" alt="" class="img-fluid">
                      @else
                        <img src="{{asset('placeholder.png')}}" alt="" class="img-fluid">
                      @endif
                      <span class="web-text">{{Auth::user()->name}}</span>
                    </a>                  
                  </div>
                @else
                  <a href="javascript:void(0)" class="login-link">
                    <img src="{{ asset('frontend/images/user-icon.png') }}" alt="" class="img-fluid user-icon">Login
                  </a>
                @endif
              </div>

            </div>
          </div>
        </div>
      </div>
    </header>
    <!-- / Header -->
    
    <!-- MAIN CONTENT HERE -->
    <div id="main-content">
      <!-- inner page content -->
      <section class="common-padding mt-135 session-over">
        <div class="container">
          <div class="row mb-1">
            <div class="col-sm-12">
              <div class="text-center">                    
                <img src="{{ asset('frontend/images/clock.png') }}" class="img-fluid">
              </div>
              <div class="waiting-text">Session Will Be Start Soon</div>
              <div class="timer_wait centered" id="countdown_wait"></div>
            </div>
          </div>
        </div>
      </section>
      <!-- / inner page content -->
    </div>

    <div class="overlay"></div>
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('common/js/toastr.min.js') }}"></script>
    <script>
      var remaining_seconds = <?php echo $remaining_seconds ?>;

      var id = "{{ $id }}";
      var c_id  = "{{ $c_id }}";
      var w_id = "{{ $w_id }}";
      var subscriber_minutes = "{{ $subscriber_minutes }}";
      var publisher_id = "{{ $publisher_id }}";

      var ad_url = "{{ url('subscriber-ad') }}?id="+ id + "&c_id="+ c_id + "&w_id=" + w_id + "&subscriber_minutes=" + subscriber_minutes+ "&publisher_id="+ publisher_id;

      $(document).ready(function() {

        var vid = "{{ Request::get('id') }}";

        function checkIfHostDisconnected() {
          $.ajax({
            type: "POST",
            url: "{{ route('user.live-videos.is.publisher.disconnect') }}",
            data: { unique_id: vid },
            dataType: "json",
          }).done(function ( resp ) {
            if( resp.error == true ) {
              toastr.error( resp.message );
              setTimeout( function(){ 
                window.location.href = "{{ route('user.session.over') }}"; 
              }, 3000);
            }
          }).fail(function (error) {
          });
        }

        setInterval( checkIfHostDisconnected, 1000 );

        // Get Session start date
        var ct = new Date();
        session_start_time = new Date( ct.getTime() + remaining_seconds );

        // Set the date we're counting down to
        var countDownDate = new Date( session_start_time ).getTime();

        // Update the count down every 1 second
        var x = setInterval(function() {

          // Get today's date and time
          var now = new Date().getTime();

          // Find the distance between now and the count down date
          var distance = countDownDate - now;

          // Time calculations for days, hours, minutes and seconds
          var days = Math.floor(distance / (1000 * 60 * 60 * 24));
          var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          var seconds = Math.floor((distance % (1000 * 60)) / 1000);

          // Output the result in an element with id="countdown_wait"
          document.getElementById("countdown_wait").innerHTML =  hours + "h " + minutes + "m " + seconds + "s " ;

          // If the count down is over, write some text 
          if( distance <= 0 ) {
            document.getElementById("countdown_wait").innerHTML =  "0h 0m 0s";
            window.location.href = ad_url;
            clearInterval(x);
          }
        }, 1000);

      });
    </script>

    <!-- Prevent go back -->
    <script type="text/javascript">
      $(document).ready( function() {
        if (window.history && window.history.pushState) {

          $(window).on('popstate', function() {
            var hashLocation = location.hash;
            var hashSplit = hashLocation.split("#!/");
            var hashName = hashSplit[1];

            if(hashName !== '') {
              var hash = window.location.hash;
              if( hash === '' ) {
                window.location = '{{ url("/") }}';
                return false;
              }
            }
          });

          window.history.pushState('forward', null, './#forward');
        }
      });
    </script>
  </body>
</html>