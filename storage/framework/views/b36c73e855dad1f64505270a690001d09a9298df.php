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
                  <input style="display: none;" value="<?php echo e($m); ?>" readonly class="countdown_wait centered inside-circle" style="" type="text" name="countdown_wait" id="countdown_wait">
                </div>
              </div>
              <div class="waiting-text">Session Will Be Start Soon</div>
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
      $(document).ready(function() {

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

        var vid = "<?php echo e(Request::get('id')); ?>";

        function checkIfHostDisconnected() {
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.live-videos.is.publisher.disconnect')); ?>",
            data: { unique_id: vid },
            dataType: "json",
          }).done(function ( resp ) {
            if( resp.error == true ) {
              toastr.error( resp.message );
              setTimeout( function(){ 
                window.location.href = "<?php echo e(route('user.session.over')); ?>"; 
              }, 3000);              
            }
          }).fail(function (error) {
          });
        }

        setInterval( checkIfHostDisconnected, 1000 );

        var url = '<?php echo e(url("waiting-compleate/".Request::get("id").'/'.Request::get("c_id").'/'.Request::get("w_id"))); ?>';

        //for timer
        let targetTime = localStorage.getItem('countdown_wait');

        if( targetTime == '' || targetTime == null || getMinute(targetTime) < 0 ) {
          var timer2 = $('.countdown_wait').val();
        } else {
          var timer2 = localStorage.getItem('countdown_wait');
        }

        var interval = setInterval( function() {
          var timer = timer2.split(':');

          //by parsing integer, I avoid all extra string processing
          var minutes = parseInt(timer[0], 10);
          var seconds = parseInt(timer[1], 10);
          --seconds;
          minutes = (seconds < 0) ? --minutes : minutes;

          if( minutes < 0 ) clearInterval( interval );
          seconds = (seconds < 0) ? 59 : seconds;
          seconds = (seconds < 10) ? '0' + seconds : seconds;
          //minutes = (minutes < 10) ?  minutes : minutes;
          $('.countdown_wait').val(minutes + ':' + seconds);
          localStorage.setItem('countdown_wait', minutes + ':' + seconds);
          timer2 = minutes + ':' + seconds;

          // Hide Ad and show 30 second countdown
          if( timer2 == "0:30" ) {
            $("#countdown_wait").css('display','initial');
            $("#myvideo").first().attr('src','')
            $("#myvideo").css('display','none');
          }

          if( timer2 == "0:00" || timer2 == "-1:58" || minutes < 0 ) {
            $('.countdown_wait').val("0"+':'+"00");
            window.location.href = url;
            localStorage.setItem('countdown_wait','');
          }
        }, 1000);
      });

      function getMinute( timer2 )
      {
        if( timer2 =="" ) {
          return "";
        }
        var timer = timer2.split(':');
        //by parsing integer, I avoid all extra string processing
        var minutes = parseInt(timer[0], 10);
        return minutes;
      }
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
                window.location = '<?php echo e(url("/")); ?>';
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
