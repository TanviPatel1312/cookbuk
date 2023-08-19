<!doctype html>
<html lang="en">
  <head>
    <title><?php echo e(Setting::get('site_name')); ?></title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">
    <!-- custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/font-awesome.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/jquery.mCustomScrollbar.css')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(Setting::get( 'site_icon', asset( 'favicon.png' ) )); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/default.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/media.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/media-v.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/custom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/chat_room.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/custom.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('common/css/toastr.min.css')); ?>">
    <script src="https://static.opentok.com/v2/js/opentok.min.js"></script>
    <script src="<?php echo e(asset('common/js/sweetalert.js')); ?>"></script>
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/layout.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('frontend/css/extras.css')); ?>">
  </head>

  <body class="room-bg">

    <!-- TOP SECTION -->
    <div class="top-section">
      <div class="subscriber_cnt">
        <img src="<?php echo e(asset('frontend/images/add-icon.svg')); ?>" alt="">&nbsp;
        <span id="attendee_cnt"></span>
      </div>
      <div class="session_title"><?php echo e($session_title); ?></div>
      <div class="session_wait_publisher centered" id="countdown_wait" ></div>
    </div>

    <section class="video-section subscriber-video-section">
      <div class="video-screen bestfit single-host" id="people">
        <div id="publisher" class="focus" ></div>
      </div>      
      <div style="width: 70%;">
        <div class="action-btns subscriber-action-btns">
          <ul>
            <li>
              <a href="javascript:void(0)" class="room-leave" id="leave-meeting">
                <img src="<?php echo e(asset('frontend/images/hang-up.svg')); ?>" alt="">
              </a>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <div class="chat-box subscriber-room-chat room-chat chat-box-open">
      <div class="title-bg">
        <span><img src="<?php echo e(asset('frontend/images/message_silver.svg')); ?>" alt=""> Messaging</span>
        <span class="close-chat chatClose">&#x2715;</span>
      </div>

      <div class="chat-list mCustomScrollbar">
        <ul id="history"></ul>
      </div>      
    </div>

    <div class="msg-box subscriber-msg-box">
      <form>
        <input type="text" name="msg" id="msgTxt" placeholder="Type your message...">
        <i class="fa fa-ellipsis-h chat-options"></i>
        <div class="display-options">
          Turn off commenting
        </div>
      </form>
    </div>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?php echo e(asset('frontend/js/jquery-3.2.1.slim.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
    <?php /*<script src="<?php echo e(asset('frontend/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>*/ ?>
    <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
    <script>
      //$(".mscroll").mCustomScrollbar();

      $('.chat-options').click(function(){
        $('.display-options').toggleClass('comment-option');
      });

      $('.display-options').click(function(){
        $('.room-chat').toggleClass('chat-box-opened');
      });

      $('.viewChat').click(function(){
        $('.room-chat').addClass('chat-box-open');
        $('.viewChat').addClass('action-active');
        $('.video-section').addClass('chatDisplay');
        $('.user-box').removeClass('chat-box-open');
        $('.viewUsers').removeClass('action-active');
      });

      $('.chatClose').click(function(){
        $('.room-chat').removeClass('chat-box-open');
        $('.viewChat').removeClass('action-active');
        $('.video-section').removeClass('chatDisplay');
      });
    </script>

    <script>
      var session;
      var API_KEY = '<?php echo e($tokbox_key); ?>';
      var SESSION_ID = '<?php echo e($session_id); ?>';
      var TOKEN = '<?php echo e($token); ?>';
      var wait_list_id = '<?php echo e($wait_list_id); ?>';
      var connectionCount = 0;
      var publisher;
      var attendee_name = "<?php echo e($attendee_name); ?>";
      var attendee_img = "<?php echo e($attendee_img); ?>";
      var cnt_video_div;
      var publish_cnt = 0;
      var chat_li = 0;
      var user_timezone = "<?php echo e($user_timezone); ?>";
      // Get Session end time
      var session_end_time = "<?php echo e($session_end_time); ?>";
      var unique_id = "<?php echo e($unique_id); ?>";
      var get_attendee_url = '<?php echo e(route("user.group_session.publisher.getSubscribers", $unique_id)); ?>';

      function initializeSession() {
        session = OT.initSession( apiKey, sessionId );

        // Connect to the session
        session.connect( token, function callback(error) {
          if( error ) {
            console.error('There was an error connecting to the session: ', error.name, error.message);
          }
        });

        session.on('sessionDisconnected', function sessionDisconnected(event) {
          console.log( event );
          console.error('You were disconnected from the session.', event.reason);
        });

        session.on({
          connectionCreated: function (event) {
            console.log( "Connection Created" );
            console.log( event );
            connectionCount++;
            $("#attendee_cnt").html( connectionCount );
          },
          connectionDestroyed: function connectionDestroyedHandler(event) {
            console.log( "Connection Destroyed" );
            console.log( event );
            connectionCount--;
            $("#attendee_cnt").html( connectionCount );
          }
        });

        // Replace stream and replacementElementId with your own values:
        var count = 1;
        session.on('streamCreated', function(event) {
          console.log( "Stream Created" );
          console.log( event );

          $(event.stream).each(function(i,val) {

            var tokendata = event.stream.connection.data;
            var split_tokendata = tokendata.split(",");
            var stream_role = split_tokendata[0].split(":");

            if( stream_role[1] == 'main_host' ) {

              var subOptions = {
                width:'100%',
                height:'100%',
                insertMode: 'append'
              };
              subscriber = session.subscribe( event.stream, 'publisher', subOptions);
              $('#publisher').attr( 'stream_id', subscriber.streamId );
            } else {
              if( event.stream.connection.connectionId != session.connection.connectionId )
              {
                if( stream_role[1] == 'main_host' ) {
                  var subOptions = { width:'100%', height:'100%', insertMode: 'append' };
                  subscriber = session.subscribe( event.stream, 'publisher', subOptions);
                  $('#publisher').attr( 'stream_id', subscriber.streamId );
                } else {
                  // console.log( event );
                  var stream = event.stream;
                  var streamId = event.stream.streamId;
                  var subOptions = {
                    insertMode: 'append',
                    width:'100%',
                    height:'100%'
                  }
                  subscriber = session.subscribe( stream, 'people', subOptions );
                  $('#'+subscriber.id).attr( 'stream_id', streamId );
                  positionStreams();
                }
              }
            }
            count++;

            cnt_video_div = document.querySelectorAll('[stream_id]').length;
            console.log( "streamId: "+cnt_video_div );

            if( cnt_video_div == 1 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('height-50');
              $('#people').addClass('single-host');
              $('#people').addClass('bestfit');
            } else if( cnt_video_div > 1 && cnt_video_div < 4 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('height-50');
              $('#people').removeClass('single-host');
              $('#people').addClass('bestfit');
            } else if( cnt_video_div == 4 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('height-50');
              $('#people').removeClass('single-host');
              $('#people').addClass('bestfit');
              $('#people').addClass('four-col');
            } else if( cnt_video_div >= 5 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('single-host');
              $('#people').addClass('height-50');
              $('#people').addClass('bestfit');
            }
            positionStreams();
          });
        });

        session.on("streamDestroyed", function(event) {
          console.log("Stream " + event.stream.name + " destroyed. " + event.reason);
          count--;

          $(event.stream).each(function(i,val) {
            cnt_video_div = document.querySelectorAll('[stream_id]').length;
            console.log( "streamId: "+cnt_video_div );

            if( cnt_video_div == 1 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('height-50');
              $('#people').addClass('single-host');
              $('#people').addClass('bestfit');
            } else if( cnt_video_div > 1 && cnt_video_div < 4 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('height-50');
              $('#people').removeClass('single-host');
              $('#people').addClass('bestfit');
            } else if( cnt_video_div == 4 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('height-50');
              $('#people').removeClass('single-host');
              $('#people').addClass('bestfit');
              $('#people').addClass('four-col');
            } else if( cnt_video_div >= 5 ) {
              $('#people').removeClass('four-col');
              $('#people').removeClass('single-host');
              $('#people').addClass('height-50');
              $('#people').addClass('bestfit');
            }
            positionStreams();
          });
        });

        // Receive a message and append it to the history
        var msgHistory = document.querySelector('#history');
        session.on('signal:msg', function signalCallback(event) {
          chat_li++;
          var msg_data = $.parseJSON(event.data);

          var inner_li = document.createElement('li');
          inner_li.className = event.from.connectionId === session.connection.connectionId ? 'host' : '';

          var inner_div = document.createElement('div');
          inner_div.className = "chats";
          inner_div.id = 'div-'+chat_li;

          var image_p = document.createElement( 'p' );
          image_p.className = "image";

          var img_div = document.createElement('img');
          img_div.className = "user-chat-img";
          img_div.setAttribute("src", msg_data.picture );
          img_div.setAttribute("width", "10px");
          img_div.setAttribute("height", "10px");
          image_p.appendChild( img_div );

          var first_p = document.createElement( 'p' );
          first_p.className = "time";

          var first_span = document.createElement( 'span' );
          first_span.textContent = msg_data.name;
          first_p.appendChild( first_span );

          var second_p = document.createElement( 'p' );
          second_p.textContent = msg_data.msg;

          //inner_div.appendChild( img_div );
          inner_div.appendChild( image_p );
          inner_div.appendChild( first_p );
          inner_div.appendChild( second_p );          

          inner_li.appendChild( inner_div );

          msgHistory.appendChild(inner_li);
          inner_li.scrollIntoView(false);
        });

        // Text chat
        var form = document.querySelector('form');
        var msgTxt = document.querySelector('#msgTxt');

        // Send a signal once the user enters data in the form
        form.addEventListener('submit', function submit(event) {
          event.preventDefault();

          var data = new Object();
          data.name = attendee_name;
          data.picture = attendee_img;
          data.msg = msgTxt.value;

          session.signal({
            type: 'msg',
            data: JSON.stringify(data)
          }, function signalCallback(error) {
            if (error) {
              console.error('Error sending signal:', error.name, error.message);
            } else {
              msgTxt.value = '';
            }
          });
        });

        // Receive enable video signal  from publisher
        session.on('signal:enable_video', function signalCallback(event) {
          
          data = $.parseJSON(event.data);

          if( session.connection.connectionId == data.connectionId ) {

            publish_cnt++;

            if( publish_cnt == 1 ) {
              
              var subOptions = {
                insertMode: 'append',
                width: '100%',
                height: '100%',
                name: data.name,
                style: { nameDisplayMode: "on" }
              };
              publisher = OT.initPublisher('people', subOptions);
              session.publish(publisher);
              $('#'+publisher.id).attr( 'stream_id', publisher.streamId);
            }

            // Update the signal in database
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.group_session.subscriber.update_signal')); ?>",
              data: { connectionId:data.connectionId, w_id:data.w_id, video_status:data.video_status },
              success: function( resp )
              {
                // console.log( "Signal updated." ); 
              }
            });
          }

          cnt_video_div = document.querySelectorAll('[stream_id]').length;
          console.log( "streamId: "+cnt_video_div );

          if( cnt_video_div == 1 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('height-50');
            $('#people').addClass('single-host');
            $('#people').addClass('bestfit');
          } else if( cnt_video_div > 1 && cnt_video_div < 4 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('height-50');
            $('#people').removeClass('single-host');
            $('#people').addClass('bestfit');
          } else if( cnt_video_div == 4 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('height-50');
            $('#people').removeClass('single-host');
            $('#people').addClass('bestfit');
            $('#people').addClass('four-col');
          } else if( cnt_video_div >= 5 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('single-host');
            $('#people').addClass('height-50');
            $('#people').addClass('bestfit');
          }
          positionStreams();
        });

        // Receive disable video signal from publisher
        session.on('signal:disabled_video', function signalCallback(event) {
          data = $.parseJSON(event.data);
          console.log( "signal disable video received" );
          
          if( session.connection.connectionId == data.connectionId ) {

            publish_cnt = 0;

            session.unpublish(publisher);

            // Update the signal in database
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.group_session.subscriber.update_signal')); ?>",
              data: { connectionId:data.connectionId, w_id:data.w_id, video_status:data.video_status },
              success: function( resp )
              {
                // console.log( "Signal Updated." ); 
              }
            });
          }

          cnt_video_div = document.querySelectorAll('[stream_id]').length;
          console.log( "streamId: "+cnt_video_div );

          if( cnt_video_div == 1 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('height-50');
            $('#people').addClass('single-host');
            $('#people').addClass('bestfit');
          } else if( cnt_video_div > 1 && cnt_video_div < 4 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('height-50');
            $('#people').removeClass('single-host');
            $('#people').addClass('bestfit');
          } else if( cnt_video_div == 4 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('height-50');
            $('#people').removeClass('single-host');
            $('#people').addClass('bestfit');
            $('#people').addClass('four-col');
          } else if( cnt_video_div >= 5 ) {
            $('#people').removeClass('four-col');
            $('#people').removeClass('single-host');
            $('#people').addClass('height-50');
            $('#people').addClass('bestfit');
          }
          positionStreams();
        });
      }

      if( API_KEY && TOKEN && SESSION_ID ) {
        apiKey = API_KEY;
        sessionId = SESSION_ID;
        token = TOKEN;
        initializeSession();
      }

      function positionStreams()
      {
        var $focusElement;
        $focusElement = $('.focus');
        if( $('#people').hasClass('bestfit') ) {
          $focusElement.prependTo('#people');
          $focusElement.css('margin-top', '0');
        } else {
          $focusElement.prependTo('#people');
          $focusElement.css('margin-top', '0');
        }
      }
    </script>

    <script type="text/javascript">

      function formatTime( mynumber )
      {
        return ("0" + mynumber).slice(-2);
      }

      // Set the date we're counting down to
      var countDownDate = new Date( session_end_time ).getTime();

      // Update the count down every 1 second
      var x = setInterval(function() {

        function convertTZ(date, tzString) {
          return new Date((typeof date === "string" ? new Date(date) : date).toLocaleString("en-US", {timeZone: tzString}));
        }
        const date = new Date()
        // Get today's date and time
        var now = convertTZ(date, user_timezone).getTime();
        // Get today's date and time
       // var now = new Date().getTime();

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
          
          session.disconnect();

          document.getElementById("countdown_wait").innerHTML =  "00:00:00";
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.group_session.subscriber.endsession')); ?>",
            data: { unique_id: unique_id },
            success: function( resp )
            {
              session.disconnect();
              document.location.href = "<?php echo e(route('user.session.over')); ?>";
            }
          });          
        }
      }, 1000);
    </script>

    <script type="text/javascript">
      $(document).ready( function(e) {
        $(document).on( 'click', '#leave-meeting', function(e) {
          e.preventDefault();

          swal({
            title: "Sure want to leave session?",
            text: "You will be able to rejoin this session from account!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
              window.location.href = "<?php echo e(route( 'user.group_session.subscriber.myBookings' )); ?>";
            }
          });
        });
      });
    </script>
  </body>
</html>