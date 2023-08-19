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
    <link rel="icon" type="image/png" href="<?php echo e(asset('video_call/images/favicon.png')); ?>" />
    <link rel="stylesheet" href=" <?php echo e(asset('video_call/css/default.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('video_call/css/media.css')); ?>">
    <title>Money for minutes</title>
  </head>

  <body>

    <section>
      <div class="background-img"  id="subscriber" style="position: absolute;width: 100%;height: 100%;"></div>
      <div class="chat-img" id="publisher" stream_id="" ></div>

      <div class="call-action">
        <div class="timer-box">
          <span>
            <img src="<?php echo e(asset('video_call/images/timer-icon.png')); ?>" alt="">
            <input value="<?php echo e($publisher_minutes.':00'); ?>"
            class="countdown textbox-custome"
            style="width:50%;background: transparent;color:white;border: none;" readonly type="text" name="countdown" id="countdown">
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
      session.connect(token, function(error) {
        // If the connection is successful, initialize a publisher and publish to the session
        if (error) {
          handleError(error);
        } else {
          // Create a publisher
          var publisher = OT.initPublisher('publisher', {
            insertMode: 'append',
            width: '100%',
            height: '100%'
          }, handleError);

          session.publish(publisher, handleError);

          $("#publisher").attr( "stream_id", publisher.streamId );

          publisher.on("streamDestroyed", function(event) {
            event.preventDefault();
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
              data: { unique_id: disconnect_live_id },
              dataType: "JSON",
              success: function( resp )
              {
                session.disconnect();
                document.location.href = "<?php echo e(route('user.session.over')); ?>";
              }
            });
          });
        }
      });

      // Subscribe to a newly created stream
      session.on('streamCreated', function(event) {
        session.subscribe( event.stream, 'subscriber', {
          insertMode: 'append',
          width: '100%',
          height: '100%',
        }, handleError);
      });

      session.on('streamDestroyed', function(event) {
        console.log( "Stream " + event.stream.name + " ended. " + event.reason );
        console.log('stream destroyed');
        console.log(event.stream);

        var waitdata = event.stream.connection.data;
        var splitdata = waitdata.split(':');
        var wait_id = splitdata[1];

        // Set flags to be completed if suscriber is disconnected to avoid clash
        $.ajax({
          async: true,
          type: "GET",
          url: "<?php echo e(url('subscriber-disconnect')); ?>/"+wait_id,
          dataType: "json",
        }).done(function (res) {
          alert( "Subscriber disconnected" );
        }).fail(function (error) {
          alert('something went wrong error.');
        });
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

        setInterval(getThreeLatest, 1000);

        //for timer
        var targetTime = localStorage.getItem(sessionId);

        if( targetTime == '' || targetTime == null || getMinute( targetTime ) < 0 ) {
          var timer2 = $('.countdown').val();
        } else {
          var timer2 = localStorage.getItem(sessionId);
        }

        var interval = setInterval( function() {

          var timer = timer2.split(':');
          //by parsing integer, I avoid all extra string processing
          var minutes = parseInt(timer[0], 10);
          var seconds = parseInt(timer[1], 10);
          --seconds;
          minutes = (seconds < 0) ? --minutes : minutes;
          if (minutes < 0) clearInterval(interval);
          seconds = (seconds < 0) ? 59 : seconds;
          seconds = (seconds < 10) ? '0' + seconds : seconds;
          //minutes = (minutes < 10) ?  minutes : minutes;
          $('.countdown').val(minutes + ':' + seconds);
          localStorage.setItem(sessionId, minutes + ':' + seconds);
          timer2 = minutes + ':' + seconds;
          
          if( timer2 == "0:00" || timer2 == "-1:58" || minutes < 0 ) {
            localStorage.setItem(sessionId,'');
            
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
            // window.location.href = is_completed_url;
          }
        }, 1000);

        $(document).on('click','.disconnect',function() {
          if( confirm('Are you sure you want to end this broadcast?') ) {
            var id = $(this).attr("id");
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
              data: { unique_id: id },
              dataType: "JSON",
              success: function( resp )
              {
                console.log( resp );
                session.disconnect();
                document.location.href = "<?php echo e(route('user.session.over')); ?>";
              }
            });
            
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

    <!-- <script type="text/javascript">

      function HandleBackFunctionality()  
      {
        if(window.event) {
          if(window.event.clientX < 40 && window.event.clientY < 0) {
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
              data: { unique_id: disconnect_live_id },
              dataType: "JSON",
              success: function( resp )
              {
                session.disconnect();
                document.location.href = "<?php echo e(route('user.session.over')); ?>";
              }
            });
          } else {
            // alert("Browser refresh button is clicked...");
          }
        } else {
          if( event.currentTarget.performance.navigation.type == 1 ) {
            // alert("Browser refresh button is clicked...");
          }
          if( event.currentTarget.performance.navigation.type == 2 ) {
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
              data: { unique_id: disconnect_live_id },
              dataType: "JSON",
              success: function( resp )
              {
                session.disconnect();
                document.location.href = "<?php echo e(route('user.session.over')); ?>";
              }
            });
          }
        }
      }

      $(document).ready(function($) {

        HandleBackFunctionality();

        if (window.performance && window.performance.navigation.type == window.performance.navigation.TYPE_BACK_FORWARD) {
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
            data: { unique_id: disconnect_live_id },
            dataType: "JSON",
            success: function( resp )
            {
              session.disconnect();
              document.location.href = "<?php echo e(route('user.session.over')); ?>";
            }
          });
        }

        if (window.history && window.history.pushState) {

          window.history.pushState('forward', null, './#forward');

          $(window).on('popstate', function() {
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
              data: { unique_id: disconnect_live_id },
              dataType: "JSON",
              success: function( resp )
              {
                session.disconnect();
                document.location.href = "<?php echo e(route('user.session.over')); ?>";
              }
            });
            alert('You can not go back to live session again!');
          });
        }
      });
    </script> -->

    <!-- Close the session on browser back -->
    <script type="text/javascript">
      $(document).ready( function() {
        if( window.history && window.history.pushState ) {

          $(window).on('popstate', function() {
            var hashLocation = location.hash;
            var hashSplit = hashLocation.split("#!/");
            var hashName = hashSplit[1];

            if( hashName !== '' ) {
              var hash = window.location.hash;
              if( hash === '' ) {
                $.ajax({
                  type: "POST",
                  url: "<?php echo e(route('user.publisher.session.disconnect')); ?>",
                  data: { unique_id: disconnect_live_id },
                  dataType: "JSON",
                  success: function( resp )
                  {
                    session.disconnect();
                    document.location.href = "<?php echo e(route('user.session.over')); ?>";
                  }
                });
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