<?php header('Access-Control-Allow-Origin: *');?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">
    <!-- custom CSS -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('frontend/images/favicon.png')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/default.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/media.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/custom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/custom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
    <title><?php if(Setting::get('site_name')): ?> <?php echo e(Setting::get('site_name')); ?> <?php else: ?> <?php echo e(tr('site_name')); ?> <?php endif; ?></title>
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
                <img src="<?php echo e(asset('frontend/images/logo.png')); ?>" alt="" class="img-fluid">
              </a>
            </div>
            <div class="col-sm-6 text-right">
              <div class="header-right align-items-center">
               
                <?php if( Auth::check() ): ?>
                  <div class="dropdown">
                    <a href="javascript:void(0)" class="user-info" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <?php if(Auth::user()->picture != ""): ?>
                        <img src="<?php echo e(Auth::user()->picture); ?>" alt="" class="img-fluid">
                      <?php else: ?>
                        <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
                      <?php endif; ?>
                      <span class="web-text"><?php echo e(Auth::user()->name); ?></span>
                    </a>                  
                  </div>
                <?php else: ?>
                  <a href="javascript:void(0)" class="login-link">
                    <img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid user-icon">Login
                  </a>
                <?php endif; ?>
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
              <div class="circle-wrap">
                <div class="circle">
                  <div class="mask full">
                    <div class="fill"></div>
                  </div>
                  <div class="mask half">
                    <div class="fill"></div>
                  </div>
                  <video width="50%" height="auto" autoplay id="myvideo">
                    <?php foreach( $ads as $key => $value ): ?>
                      <source src="<?php echo e($value); ?>" >
                    <?php endforeach; ?>
                    Your browser does not support HTML video.
                  </video>
                  <input style="display: none;" value="" readonly class="countdown_wait centered inside-circle" style="" type="text" name="countdown_wait" id="countdown_wait">
                </div>
              </div>
              <div class="waiting-text">Session Will Start Soon</div>
            </div>
          </div>
        </div>
      </section>
      <!-- / inner page content -->
    </div>

    <div class="overlay"></div>
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>

    <script>
      var vid = "<?php echo e(Request::get('id')); ?>";
      var url = '<?php echo e(url("waiting-compleate/".Request::get("id").'/'.Request::get("c_id").'/'.Request::get("w_id"))); ?>';

      $(document).ready( function() {

        var ad_complete_time = new Date();
        ad_complete_time.setSeconds(ad_complete_time.getSeconds() + 90);

        // Load multiple videos to video html 5 tag source
        var myvid = document.getElementById('myvideo');

        var myvids = <?php echo json_encode($ads) ?>;

        var activeVideo = 0;

        myvid.addEventListener('ended', function(e) {
          // update the active video index
          activeVideo = (++activeVideo) % myvids.length;

          // update the video source and play
          myvid.src = myvids[activeVideo];
          myvid.play();
        });

        // Set the date we're counting down to
        var countDownDate = new Date( ad_complete_time );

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

          var disp_time = formatTime( hours ) + ":" + formatTime( minutes ) + ":" + formatTime( seconds );

          // Output the result in an element with id="countdown_wait"
          $('.countdown_wait').val( formatTime( hours ) + ":" + formatTime( minutes ) + ":" + formatTime( seconds ) );

          // Hide Ad and show 30 second countdown
          if( disp_time == "00:00:30" || distance <= 30000 ) {
            $("#countdown_wait").css('display','initial');
            $("#myvideo").first().attr('src','')
            $("#myvideo").css('display','none');
          }

          // If the count down is over, write some text 
          if( distance <= 0 ) {
            $('.countdown_wait').val("00:00:00");
            window.location.href = url;
          }
        }, 1000);
      });

      function formatTime( mynumber )
      {
        return ("0" + mynumber).slice(-2);
      }

    </script>
  </body>
</html>
