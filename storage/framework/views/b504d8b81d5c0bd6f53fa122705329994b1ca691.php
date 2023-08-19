<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/bootstrap.min.css')); ?>">
    <!-- custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/jquery.mCustomScrollbar.css')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(Setting::get( 'site_icon', asset( 'favicon.png' ) )); ?>" />
    <link rel="stylesheet" href=" <?php echo e(asset('video_call/css/default.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/media.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
    <title>Money for minutes</title>
  </head>

  <body>

    <section>
      <div class="background-img"  id="subscriber" style="position: absolute;width: 100%;height: 100%;background: #000;"></div>
      <div class="chat-img" id="publisher" stream_id="" ></div>

      <div class="call-action">
        <div class="timer-box">
          <span>
            <img src="<?php echo e(asset('video_call/images/timer-icon.png')); ?>" alt="">
            <div class="session_wait_publisher" id="countdown_wait" style="width: auto;background: transparent;color: white;border: none;" ></div>
          </span>
        </div>

        <a href="javascript:void(0)" id="<?php echo e($id); ?>" class="red-btn disconnect"><img src="<?php echo e(asset('video_call/images/call-icon.png')); ?>" alt=""></a>
        <div class="upcoming-list">
          <div>
            <img src="<?php echo e(asset('video_call/images/upcoming-icon.png')); ?>" alt="">
            <h4>UPCOMING<br> FAN LIST</h4>
          </div>
        </div>
      </div>

      <div class="mobile-list">
        <img src="<?php echo e(asset('video_call/images/upcoming-icon.png')); ?>" alt="">
      </div>

      <div class="user-list text-center mscroll" id="user-list-waiting"></div>
    </section>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo e(asset('video_call/js/jquery-3.2.1.slim.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
    <script src="https://static.opentok.com/v2/js/opentok.min.js"></script>
    <script src="<?php echo e(asset('video_call/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
    
    <script>
      $('.mobile-list').click(function() {
        $('.user-list').toggleClass('list-right')
        $('.mobile-list').toggleClass('mobile-list-right')
      });
    </script>

    <script>
      var session;
      var publisher;
      var sessionId = '<?php echo e(isset($session_id) ? $session_id : ''); ?>';
      var token ='<?php echo e(isset($token) ? $token : ''); ?>';
      var apiKey = '<?php echo e($tokbox_key); ?>';
      var host_name = '<?php echo e($host_name); ?>';
      url = '<?php echo e(route("user.live_video.next-user",$id)); ?>';
      var bubbleImages = [];
      var disconnect_live_id = $(".disconnect").attr("id");

      // Handling all of our errors here by alerting them
      function handleError(error) {
        if (error) {
          if (error.name == "OT_HARDWARE_UNAVAILABLE") {
            alert("The hardware to fulfill the user media request appears to exist but could not be acquired. It might be in use by another application.");
          } else {
            alert(error);
          }
        }
      }

      session = OT.initSession(apiKey, sessionId);

      // Connect to the session
      session.connect( token, function(error) {
        // If the connection is successful, initialize a publisher and publish to the session
        if( error ) {
          toastr.error( error.message );
          window.setTimeout( function() {
            window.location = "<?php echo e(route('user.session.over')); ?>";
          }, 3000 );
        } else {
          // Create a publisher
          var publisher = OT.initPublisher('publisher', {
            insertMode: 'append',
            width: '100%',
            height: '100%',
            name: host_name
          }, handleError);

          session.publish(publisher, handleError);

          $("#publisher").attr( "stream_id", publisher.streamId );
        }
      });

      // Subscribe to a newly created stream
      session.on('streamCreated', function(event) {
        console.log( event );
        session.subscribe( event.stream, 'subscriber', {
          insertMode: 'append',
          width: '100%',
          height: '100%',
        }, handleError);

        toastr.success( event.stream.name + " joined the session." );
      });

      session.on('streamDestroyed', function(event) {
        console.log( "Stream " + event.stream.name + " ended. " + event.reason );
        console.log(event.stream);
        toastr.error( event.stream.name + " left the session!" );
      });

      session.on("sessionDisconnected", function(event) {
        console.log( "The session disconnected. " + event.reason );
      });

    </script>

    <script>

      $(document).ready(function() {
        $(".mscroll").mCustomScrollbar();

        function getThreeLatest() {
          $.ajax({
            type: "GET",
            url: url,
            dataType: "json",
          }).done(function (res) {
            $('#user-list-waiting .mCSB_container').html(res.data.waitList);
            $(".mscroll").mCustomScrollbar("update");
          }).fail(function (error) {
          });
        }

        setInterval( getThreeLatest, 1000 );

        $(document).on('click','.disconnect',function() {
          if( confirm('Are you sure you want to leave this session?') ) {
            document.location.href = "<?php echo e(route('user.dashboard')); ?>";
            
          } else {
            return false;
          }
        });

      });

      function getMinute( timer2 ) {
        if( timer2 == "" ) {
          return "";
        }
        var timer = timer2.split(':');
        //by parsing integer, I avoid all extra string processing
        var minutes = parseInt(timer[0], 10);
        return minutes;
      }
    </script>

    <script type="text/javascript">

      var session_end_time = "<?php echo e($session_end_time); ?>";

      function formatTime( mynumber )
      {
        return ("0" + mynumber).slice(-2);
      }

      // Set the date we're counting down to
      var countDownDate = new Date( session_end_time );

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
        document.getElementById("countdown_wait").innerHTML =  formatTime( hours ) + ":" + formatTime( minutes ) + ":" + formatTime( seconds );

        // If the count down is over, write some text 
        if( distance <= 0 ) {
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
            data: { unique_id: disconnect_live_id },
            dataType: "JSON",
            success: function( resp )
            {
              // console.log( resp );
              session.disconnect();
              document.location.href = "<?php echo e(route('user.session.over')); ?>";
            }
          });
        }
      }, 1000);
    </script>

    <script>
      <?php if(Session::has('err_message')): ?>
        toastr.error("<?php echo e(Session::get('err_message')); ?>");
      <?php endif; ?>
    </script>

  </body>
</html>