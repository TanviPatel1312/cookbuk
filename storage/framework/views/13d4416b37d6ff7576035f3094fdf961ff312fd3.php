<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->    
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/bootstrap.min.css')); ?>">  
    <link rel="icon" type="image/png" href="<?php echo e(asset('video_call/images/favicon.png')); ?>" />   
    <link rel="stylesheet" href=" <?php echo e(asset('video_call/css/default.css')); ?>">    
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/media.css')); ?>">
    <title>Money for minutes</title>    
  </head>  
  <body>
    <section>
      <div  class="background-img"  id="subscriber" stream_id='' style="position: absolute;width: 100%;height: 100%;"></div>
      <div class="chat-img" id="publisher" stream_id='' ></div>
      <div class="call-action">
        <div class="timer-box">
          <span>
            <img src="<?php echo e(asset('video_call/images/timer-icon.png')); ?>" alt="">
            <input value="<?php echo e($max_minutes_per_user.':00'); ?>"
            class="countdown textbox-custome"
            style="width:50%;background: transparent;color:white;border: none;"
            readonly
            type="text"
            name="countdown"
            id="countdown">
          </span>
        </div>
        <div class="upcoming-list"></div>
      </div>
    </section>
    
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo e(asset('video_call/js/jquery-3.2.1.slim.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/bootstrap.min.js')); ?>"></script>
    <script src="https://static.opentok.com/v2/js/opentok.min.js"></script>
    <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
    <script src="<?php echo e(asset('video_call/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
    <script>
      var session;
      var publisher;
      var subscriber;
      var sessionId = '<?php echo e(isset($session_id) ? $session_id : ''); ?>';
      var token ='<?php echo e(isset($token) ? $token : ''); ?>';
      var apiKey = '<?php echo e($tokbox_key); ?>';
      var vid='<?php echo e(Request::get("id")); ?>';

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
          handleError(error);
        } else {
          // Create a publisher
          publisher = OT.initPublisher('publisher', {
            insertMode: 'append',
            width: '100%',
            height: '100%',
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
        $.ajax({
          type: "POST",
          url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
          data: { unique_id: vid },
          dataType: "JSON",
          success: function( resp )
          {
            session.disconnect();
            document.location.href = "<?php echo e(route('user.session.over')); ?>";
          }
        });
      });

      session.on("sessionDisconnected", function(event) {
        console.log( "sessionDisconnected" );
        console.log( event );
      });

    </script>

    <script>
      $(document).ready(function() {
        
        /*function checkIfHostDisconnected() {
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.live-videos.is.publisher.disconnect')); ?>",
            data: { unique_id: vid },
            dataType: "json",
          }).done(function ( resp ) {
            // console.log( resp );
            if( resp.error == true ) {
              toastr.error( resp.message );
              setTimeout( function(){ 
                window.location.href = "<?php echo e(route('user.session.over')); ?>"; 
              }, 3000);
            }
          }).fail(function (error) {
          });
        }
        setInterval( checkIfHostDisconnected, 1000 );*/

        //for timer
        var targetTime = localStorage.getItem('countdown');

        if( targetTime =='' || targetTime == null || getMinute(targetTime) < 0 ) {
          var timer2 = $('.countdown').val();
        } else {
          var timer2 = localStorage.getItem('countdown');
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
          $('.countdown').val(minutes + ':' + seconds);
          localStorage.setItem('countdown', minutes + ':' + seconds);

          timer2 = minutes + ':' + seconds;
          is_completed_url='<?php echo e(route("user.live_video.disconnect-user",Request::get("id"))); ?>';
          if( timer2 == "0:00" || timer2 == "-1:58" || minutes < 0 ) {
            $.ajax({
              async: true,
              type: "GET",
              url: is_completed_url,
              dataType: "json",
            }).done(function (res) {
              localStorage.setItem('countdown','');
              document.location.href="<?php echo e(route('user.session.over')); ?>";
            }).fail(function (error) {
              alert('something went wrong error.');
            });
            localStorage.setItem('countdown','');
          }
        }, 1000);
      });

      function getMinute( timer2 ) {
        if( timer2 == "" ) {
          return "";
        }
        var timer = timer2.split(':');

        //by parsing integer, I avoid all extra string processing
        var minutes = parseInt( timer[0], 10 );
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