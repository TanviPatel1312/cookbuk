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

    <section class="video-section">
      <div class="video-screen bestfit single-host" id="people">
        <div id="publisher" class="focus" ></div>
      </div>
      <div style="width: 70%;">
        <div class="action-btns">
          <ul>
            <li>
              <a href="javascript:void(0)" class="room-leave" id="leave-meeting">
                <img src="<?php echo e(asset('frontend/images/hang-up.svg')); ?>" alt="">
              </a>
            </li>
            <li>
              <a href="javascript:" class="room-leave user-action viewUsers">
                <img src="<?php echo e(asset('frontend/images/add-icon.svg')); ?>" alt="">
              </a>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <div class="chat-box chat-box-open room-chat">
      <div class="title-bg">
        <span><img src="<?php echo e(asset('frontend/images/message_silver.svg')); ?>" alt=""> Messaging</span>
        <span class="close-chat chatClose">&#x2715;</span>
      </div>
      <div class="chat-list mCustomScrollbar">
        <ul id="history"></ul>
      </div>      
    </div>

    <div class="msg-box" id="ig-msg-box">
      <form>
        <input type="text" name="msg" id="msgTxt" placeholder="Type your message...">
        <i class="fa fa-ellipsis-h chat-options"></i>
        <div class="display-options">
          Turn off commenting
        </div>
      </form>
    </div>

    <div class="chat-box user-box">
      <div class="title-bg">
        <span><img src="<?php echo e(asset('frontend/images/message_silver.svg')); ?>" alt=""> Users</span>
        <span class="close-chat userClose">&#x2715;</span>
      </div>
      <div class="room-user-list">
        <ul class="list-unstyled mCustomScrollbar" id="subscriber-list"></ul>
      </div>
    </div>

    <div class="msg-box-bg"></div>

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

      $('.viewUsers').click(function(){
        $('.user-box').addClass('chat-box-open');
        $('.viewUsers').addClass('action-active');
        $('.video-section').addClass('chatDisplay');
        $('#ig-msg-box').addClass('chatDisplay');
        $('.viewChat').removeClass('action-active');
        $('.msg-box').addClass('msg-text');
      });

      $('.userClose').click(function(){
        $('.user-box').removeClass('chat-box-open');
        $('.viewUsers').removeClass('action-active');
        $('.video-section').removeClass('chatDisplay');
        $('.msg-box').removeClass('msg-text');
      });
    </script>

    <script>
      var session;
      var publisher;
      var publisherOptions;
      var apiKey = '<?php echo e($tokbox_key); ?>';
      var sessionId = '<?php echo e($session_id); ?>';
      var token = '<?php echo e($token); ?>';
      var user_unique_id = '<?php echo e($user_unique_id); ?>';
      var user_name = '<?php echo e($user_name); ?>';
      var user_img = '<?php echo e($user_img); ?>';
      var unique_id = '<?php echo e($unique_id); ?>';
      var get_attendee_url = '<?php echo e(route("user.group_session.publisher.getSubscribers", $unique_id)); ?>';
      var connectionCount = 0;
      var cnt = 0;
      var cnt_video_div;

      function getAllAttendee() {
        $.ajax({
          type: "GET",
          url: get_attendee_url,
          dataType: "json",
        }).done(function (  resp ) {

          var html_data = '';
          if( resp.length > 0 ) {
            for( var i = 0; i < resp.length; i++ ) {
              html_data += '<li class="media">';
              html_data += '<img src="'+ resp[i].subscriber_picture +'" alt="" class="mCS_img_loaded">';
              html_data += '<div class="media-body">';
              html_data += '<h5>'+ resp[i].subscriber_name +'</h5>';

              var btn_icon = resp[i].video_status == 0 ? 'play' : 'stop-circle';
              var data_status = resp[i].video_status == 0 ? 'disabled' : 'enabled';

              html_data += '<a id="cohost-'+ resp[i].subscriber_id +'" data-wait-id="'+ resp[i].id +'" data-connection-id="'+ resp[i].connectionId +'" data-status="'+ data_status +'" data-id="'+ resp[i].subscriber_unique_id +'" data-name="'+ resp[i].subscriber_name +'" class="change-video" href="javascript:void(0)"><i class="fa fa-'+ btn_icon +'" id="video-icon-'+ resp[i].subscriber_id +'"></i></a>&nbsp;';
              html_data += '</div>';
              html_data += '</li>';
            }
          }
          $('#subscriber-list').empty();
          $('#subscriber-list').html(html_data);
        });
      }

      //setInterval( getAllAttendee, 1000 );

      //Initialize session
      session = OT.initSession( apiKey, sessionId );

      // Connect session and publish main publisher
      session.connect(token, function(error) {
        if( error ) {
          console.log(error.message);
        } else {
          // Initialize the publisher
          publisherOptions = {
            width: '100%',
            height: '100%',
            showControls:false,
            name:user_name,
            user_unique_id:user_unique_id
          };
          publisher = session.publish( 'publisher', publisherOptions );
          $('#publisher').attr('stream_id',publisher.streamId);
        }
      });

      session.on('sessionDisconnected', function sessionDisconnected(event) {
        console.error('You were disconnected from the session.', event.reason);
      });

      // Check if other user connected and get list of subscribers
      session.on({
        connectionCreated: function (event) {
          console.log( 'connectionCreated' );
          connectionCount++;
          $("#attendee_cnt").html( connectionCount );
          if( event.connection.connectionId != session.connection.connectionId ) {
            var connectionId = event.connection.connectionId;
            var conn_data = event.connection.data;
            var split_conn_data = conn_data.split(",");
            var res = split_conn_data[1].split(":");
            
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.group_session.subscriber.saveid')); ?>",
              data: { wait_list_id: res[1], connectionId: connectionId },
              success: function( resp ) {
                if( resp.error == false ) {
                  var data = resp.data;
                  var msg = data.name+' joined the session.'
                  toastr.success( msg );
                } else {
                  toastr.error( "Something went wrong!" )
                }
              }
            });
          }
           //getAllAttendee();
        },
        connectionDestroyed: function connectionDestroyedHandler(event) {
          connectionCount--;
          $("#attendee_cnt").html( connectionCount );
          var conn_data = event.connection.data;
          var split_conn_data = conn_data.split(",");
          var res = split_conn_data[1].split(":");
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.group_session.subscriber.removeid')); ?>",
            data: { wait_list_id: res[1] },
            success: function( resp ) {
              if( resp.error == false ) {
                var data = resp.data;
                var msg = data.name+' left the session!'
                toastr.error( msg );
              } else {
                toastr.error( "Something went wrong!" )
              }
            }
          });
           //getAllAttendee();
        }
      });

      //handler of event of when stream created
      session.on('streamCreated', function(event) {
        if( event.stream.connection.connectionId != session.connection.connectionId )
        {
          var streamHtml = '<input type="hidden" id="stream_id" value="'+ event.stream.streamId +'"/>';
          var stream = event.stream;
          var streamId = event.stream.streamId;
          var streams = [];
          var i = 1;

          var subOptions = { insertMode: 'append', width:'100%',height:'100%' }
          subscriber = session.subscribe(event.stream, 'people', subOptions);
          $('#'+subscriber.id).attr('stream_id',event.stream.streamId);

          positionStreams();
        }

        cnt = document.querySelectorAll('[stream_id]').length;
        console.log( "stream created: "+cnt );

        if( cnt == 1 ) {
          $('#people').removeClass('four-col');
          $('#people').removeClass('height-50');
          $('#people').addClass('single-host');
          $('#people').addClass('bestfit');
        } else if( cnt > 1 && cnt < 3 ) {
          $('#people').removeClass('four-col');
          $('#people').removeClass('height-50');
          $('#people').removeClass('single-host');
          $('#people').addClass('bestfit');
        }  else if( cnt == 3 || cnt == 4 ) {
          $('#people').removeClass('height-50');
          $('#people').removeClass('single-host');
          $('#people').addClass('bestfit');
          $('#people').addClass('four-col');
        } else if( cnt > 4 ) {
          $('#people').removeClass('four-col');
          $('#people').removeClass('single-host');
          $('#people').addClass('height-50');
          $('#people').addClass('bestfit');
        }
      });

      session.on("streamDestroyed", function(event) {
        cnt--;
        console.log( "stream destroyed: "+cnt );
        
        if( cnt == 1 ) {
          $('#people').removeClass('four-col');
          $('#people').removeClass('height-50');
          $('#people').addClass('single-host');
          $('#people').addClass('bestfit');
        } else if( cnt > 1 && cnt < 3 ) {
          $('#people').removeClass('four-col');
          $('#people').removeClass('height-50');
          $('#people').removeClass('single-host');
          $('#people').addClass('bestfit');
        }  else if( cnt == 3 || cnt == 4 ) {
          $('#people').removeClass('height-50');
          $('#people').removeClass('single-host');
          $('#people').addClass('bestfit');
          $('#people').addClass('four-col');
        } else if( cnt > 4 ) {
          $('#people').removeClass('four-col');
          $('#people').removeClass('single-host');
          $('#people').addClass('height-50');
          $('#people').addClass('bestfit');
        }
        positionStreams();
      });

      // Receive a message and append it to the history
      var msgHistory = document.querySelector('#history');
      session.on('signal:msg', function signalCallback(event) {

        var msg_data = $.parseJSON(event.data);

        var inner_li = document.createElement('li');
        inner_li.className = event.from.connectionId === session.connection.connectionId ? 'host' : '';

        var inner_div = document.createElement('div');
        inner_div.className = "chats";

        var img_div = document.createElement('img');
        img_div.className = "user-chat-img";
        img_div.setAttribute("src", msg_data.picture );
        img_div.setAttribute("width", "10px");
        img_div.setAttribute("height", "10px");

        var first_p = document.createElement( 'p' );
        first_p.className = "time";

        var first_span = document.createElement( 'span' );
        // first_span.textContent = event.from.connectionId === session.connection.connectionId ? 'Publisher:' : "Anonymous User:";
        first_span.textContent = msg_data.name;
        first_p.appendChild( first_span );

        var second_p = document.createElement( 'p' );
        second_p.textContent = msg_data.msg;

        inner_div.appendChild( img_div );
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
        data.name = user_name;
        data.picture = user_img;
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

      $(document).ready( function() {
        $(document).on( 'click', '.change-video', function(e) {
          e.preventDefault();

          var get_id = $(this).attr("id");
          var split = get_id.split("-");

          var id = split[1];

          var w_id = $(this).attr("data-wait-id");
          var name = $(this).attr("data-name");
          var status = $(this).attr("data-status");
          var connection_id = $(this).attr("data-connection-id");

          if( status == "disabled" ) {
            // check if co-host limit reached to specified limit
            $.ajax({
              type: "POST",
              url: "<?php echo e(route('user.group_session.subscriber.coHostCount')); ?>",
              data: { unique_id:unique_id },
              success: function( resp )
              {
                if( resp.error == false ) {

                  toastr.success( resp.message );
                  $("#cohost-"+id).attr( "data-status", 'enabled' );

                  var data = new Object();
                  data.video_status = 'enable';
                  data.id = id;
                  data.w_id = w_id;
                  data.name = name;
                  data.connectionId = connection_id;

                  session.signal({
                    type:"enable_video",
                    data:JSON.stringify(data)
                  },
                  function(error) {
                    if (error) {
                      console.log("signal error (" + error.name + "): " + error.message);
                    } else {
                      // console.log("signal sent.");
                    }
                  });

                  $("#video-icon-"+id).removeClass("fa-play");
                  $("#video-icon-"+id).addClass("fa-stop-circle");

                } else {
                  toastr.error( resp.message );
                }
              }
            });

          } else {
            var data = new Object();
            data.video_status = 'disabled';
            data.id = id;
            data.w_id = w_id;
            data.name = name;
            data.connectionId = connection_id;

            session.signal({
              type:"disabled_video",
              data:JSON.stringify(data)
            },
            function(error) {
              if (error) {
                console.log("signal error (" + error.name + "): " + error.message);
              } else {
                // console.log("signal sent.");
              }
            });

            $("#cohost-"+id).attr("data-status",'disabled');
            $("#video-icon-"+id).addClass("fa-play");
            $("#video-icon-"+id).removeClass("fa-stop-circle");
          }
        });
      });

      function positionStreams()
      {
        var $focusElement;
        $focusElement = $('.focus');
        if( $('#people').hasClass('horizontal') ) {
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

      // Get Session end time
      var session_end_time = "<?php echo e($session_end_time); ?>";
      var unique_id = "<?php echo e($unique_id); ?>";

      // Set the date we're counting down to
      var countDownDate = new Date( session_end_time ).getTime();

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
          session.disconnect();

          document.getElementById("countdown_wait").innerHTML =  "00:00:00";
          $.ajax({
            type: "POST",
            url: "<?php echo e(route('user.group_session.publisher.leave')); ?>",
            data: { unique_id: unique_id },
            success: function( resp )
            {
              if( resp.error == false ) {
                session.disconnect();
                toastr.success( resp.message );
                document.location.href = "<?php echo e(route('user.session.over')); ?>";
              } else {
                toastr.error( resp.message );
              }
              
            }
          });    
        }
      }, 1000);
    </script>

    <!-- Leave Meeting -->
    <script type="text/javascript">
      $(document).ready( function(e) {
        $(document).on( 'click', '#leave-meeting', function(e) {
          e.preventDefault();

          swal({
            title: "Sure want to leave session?",
            text: "All co host will be disconnect!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
              window.location.href = "<?php echo e(route('user.group_session.publisher.list')); ?>";
              /*$.ajax({
                url: "<?php echo e(route('user.group_session.publisher.leave')); ?>",
                type: 'POST',
                data: { unique_id: unique_id },
                dataType: 'json',
                success: function( resp )
                {
                  if(resp.error == false) {
                    session.disconnect();
                    toastr.success(resp.message).css("width","100%");
                    window.location.href = '<?php echo e(route("user.session.over")); ?>';
                  }  else {
                    toastr.error(resp.message).css("width","100%");
                  }
                  table.ajax.reload();
                }
              });*/
            }
          });
        });
      });
    </script>

  </body>
</html>