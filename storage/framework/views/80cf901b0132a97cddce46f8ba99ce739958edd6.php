<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->    
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/bootstrap.min.css')); ?>">  
    <link rel="icon" type="image/png" href="<?php echo e(Setting::get( 'site_icon', asset( 'favicon.png' ) )); ?>" />
    <link rel="stylesheet" href=" <?php echo e(asset('video_call/css/default.css')); ?>">    
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/media.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
    <title>Money for minutes</title>    
  </head>  
  <body>
    <section>
      <div class="background-img"  id="subscriber" stream_id='' style="position: absolute;width: 100%;height: 100%;"></div>
      <div class="chat-img" id="publisher" stream_id='' ></div>
      <div class="call-action">
        <div class="timer-box">
          <span>
            <img src="<?php echo e(asset('video_call/images/timer-icon.png')); ?>" alt="">
            <div class="session_wait_publisher" id="countdown_wait" style="width: auto;background: transparent;color: white;border: none;" ></div>
          </span>
        </div>
        <a href="javascript:void(0)" id="" class="red-btn disconnect"><img src="<?php echo e(asset('video_call/images/call-icon.png')); ?>" alt=""></a>
        <div class="upcoming-list"></div>
      </div>
    </section>
    
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo e(asset('video_call/js/jquery-3.2.1.slim.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/bootstrap.min.js')); ?>"></script>
    <script src="https://static.opentok.com/v2/js/opentok.min.js"></script>
    <script src="<?php echo e(asset('video_call/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
    <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
    <script>
      var session;
      var publisher;
      var subscriber;
      var sessionId = '<?php echo e(isset($session_id) ? $session_id : ''); ?>';
      var token ='<?php echo e(isset($token) ? $token : ''); ?>';
      var apiKey = '<?php echo e($tokbox_key); ?>';
      var vid='<?php echo e(Request::get("id")); ?>';
      var subscriber_name='<?php echo e($subscriber_name); ?>';

      // Handling all of our errors here by alerting them
      function handleError(error) {
        if (error) {
          if (error.name == "OT_HARDWARE_UNAVAILABLE") {
            alert("The hardware to fulfill the user media request appears to exist but could not be acquired. It might be in use by another application.");
          }else{
            alert(error);
           
          }
        }
      }

      session = OT.initSession(apiKey, sessionId);

      // Connect to the session
      session.connect(token, function(error) {
        // If the connection is successful, initialize a publisher and publish to the session
        if (error) {
          // console.log( error );
          toastr.error( error.message );

          window.setTimeout( function() {
            window.location = "<?php echo e(route('user.session.over')); ?>";
          }, 3000 );

        } else {
          // Create a publisher
          publisher = OT.initPublisher('publisher', {
            insertMode: 'append',
            width: '100%',
            height: '100%',
            name: subscriber_name
          }, handleError);
          
          session.publish( publisher, handleError );
          $("#publisher").attr( "stream_id", publisher.streamId );
        }
      });

      // Subscribe to a newly created stream
      session.on('streamCreated', function(event) {
        console.log( 'streamCreated' );
        console.log( event );
        session.subscribe(event.stream, 'subscriber', {
          insertMode: 'append',
          width: '100%',
          height: '100%',
        }, handleError);
        // $("#subscriber").attr( "stream_id", event.streamId );
      });

      session.on('streamDestroyed', function(event) {
        console.log("Stream " + event.stream.name + " ended. " + event.reason);
      });

      session.on("sessionDisconnected", function(event) {
        console.log( "sessionDisconnected" );
        console.log( event );
      });

      $(document).on('click','.disconnect',function() {
        if( confirm('Are you sure you want to leave this session?') ) {
          document.location.href = "<?php echo e(route('user.dashboard')); ?>";          
        } else {
          return false;
        }
      });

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

          is_completed_url='<?php echo e(route("user.live_video.disconnect-user", Request::get("id"))); ?>';
          
          session.disconnect();

          document.getElementById("countdown_wait").innerHTML =  "00:00:00";

          $.ajax({
            async: true,
            type: "GET",
            url: is_completed_url,
            dataType: "json",
          }).done(function (res) {
            document.location.href="<?php echo e(route('user.session.over')); ?>";
          }).fail(function (error) {
            alert('something went wrong error.');
          });
                   
        }
      }, 1000);
    </script>
  </body>
</html>