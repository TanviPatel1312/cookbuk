

<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      <div class="top-section chat-timer">
        <div class="session_wait_publisher centered" id="countdown_wait" ></div>
      </div>
      <div class="offline-chat">
        <div class="row no-gutters">
          <div class="col-sm-4 right-border">
            <div class="user-top">
              <div class="row align-items-center">
                <div class="col-sm-2">
                  <img class="user-img" src="<?php echo e($user_img); ?>" alt="">
                </div>
                <div class="col-sm-10">
                  <ul class="comments">
                    <li>
                      <i class="fa fa-star">
                        <span class="label"><?php echo e($host['name']); ?>

                          <?php if( $host['is_admin_verified'] ): ?>
                            <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                          <?php endif; ?>
                        </span></i>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-8">
            <div class="user-top">
              <div class="row align-items-center">
                <div class="col-sm-12">
                  <ul class="comments user-align" id="current_live_user" >
                    <li>
                      <?php if( Auth::user()->picture == '' ): ?>
                        <img class="user-img" id="current-user-img" src="<?php echo e(asset('placeholder.png')); ?>" alt="">
                      <?php else: ?>
                        <img class="user-img" id="current-user-img" src="<?php echo e(Auth::user()->picture); ?>" alt="">
                      <?php endif; ?>
                    </li>
                    <li id="current-user-name"><?php echo e(Auth::user()->name); ?>

                      <?php if( Auth::user()->is_admin_verified ): ?>
                        <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                      <?php endif; ?>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- WAITING USERS LISE -->
        <div class="row no-gutters">
          <div class="col-sm-12">
            <div class="text-center prev-msg">
              <a href="javascript;void(0)">Type your message and press enter</a>
            </div>
            <div class="message-list mCustomScrollbar" >
              <ul id="history"></ul>
            </div>
            <div class="chat-textbox">
                <ul>
                  <li class="text-width">
                    <form name="frm-Msg" id="frm-Msg">
                      <div class="form-group mb-0">
                        <input name="chat_message" id="chat_message" type="text" class="form-control" placeholder="Type here..." data-emojiable="true" data-emoji-input="unicode">
                      </div>
                    </form>
                  </li>
                  <li>
                    <button class="btn" type="button" id="leave-meeting"><i class="fa fa-phone"></i></button>
                  </li>
                  <?php /* ?>
                  <li>
                    <button class="btn Rec" type="button" id="testHold"><i class="fa fa-microphone"></i></button>
                  </li>
                  <?php */ ?>
                </ul>              
            </div>
          </div>
        </div>
        <!-- WAITING USERS LISE -->
      </div>
    </div>
  </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/chat.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script type="text/javascript" src="<?php echo e(asset('frontend/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
  <script src="https://static.opentok.com/v2/js/opentok.min.js"></script>
  <script src="<?php echo e(asset('common/js/sweetalert.js')); ?>"></script>
  <script src="<?php echo e(asset('frontend/js/jquery.mCustomScrollbar.concat.min.js')); ?>"></script>
  <script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/js/jstz.min.js')); ?>"></script>
  <script src="https://cdn.rawgit.com/mattdiamond/Recorderjs/08e7abd9/dist/recorder.js"></script>
  <script src="<?php echo e(asset('common/js/record-app.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection( 'page-script' ); ?>
<script>
  var session;
  var publisher;
  var publisherOptions;
  var apiKey = '<?php echo e($tokbox_key); ?>';
  var sessionId = '<?php echo e($session_id); ?>';
  var token = '<?php echo e($token); ?>';
  var user_img = '<?php echo e($user_img); ?>';
  var unique_id = '<?php echo e($id); ?>';
  var get_attendee_url = '<?php echo e(url("attendeeWaiting")); ?>/'+unique_id;
  var connectionCount = 0;
  var user_name = "<?php echo e($user_name); ?>";

  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  var userTimezone = jstz.determine().name();

  //Initialize session
  session = OT.initSession( apiKey, sessionId );

  // Connect session and publish main publisher
  session.connect(token, function(error) {
    if( error ) {
      console.log(error.message);
    } else {
    }
  });

  session.on('sessionDisconnected', function sessionDisconnected(event) {
    console.error('You were disconnected from the session.', event.reason);
  });

  // Check if other user connected and get list of subscribers
  session.on({
    connectionCreated: function (event) {
      if( event.connection.connectionId != session.connection.connectionId ) {
        console.log( event );

        var conn_data = event.connection.data;
        var split_conn_data = conn_data.split(":");
        var hostname = split_conn_data[1];
        var msg = hostname+' has joined the session.';
        toastr.success( msg );
      }
    },
    connectionDestroyed: function connectionDestroyedHandler(event) {
      if( event.connection.connectionId != session.connection.connectionId ) {
        console.log( event );

        var conn_data = event.connection.data;
        var split_conn_data = conn_data.split(":");
        var hostname = split_conn_data[1];
        var msg = hostname+' has left the session.';
        toastr.error( msg );
      }
    }
  });

  //handler of event of when stream created
  session.on('streamCreated', function(event) {
    if( event.stream.connection.connectionId != session.connection.connectionId )
    {
      console.log( event );
    }
  });

  session.on("streamDestroyed", function(event) {
    console.log( event );
  });

  // Receive a message and append it to the history
  var msgHistory = document.querySelector('#history');
  session.on('signal:msg', function signalCallback(event) {
    // console.log(event);
    var msg_data = $.parseJSON(event.data);

    var inner_li = document.createElement('li');
    inner_li.className = event.from.connectionId === session.connection.connectionId ? 'reply' : '';

    var first_span = document.createElement( 'span' );
    first_span.className = 'time'
    first_span.textContent = msg_data.name;
    
    inner_li.append( first_span );

    if( msg_data.msgtype == "text"  ) {
      var inner_p = document.createElement( 'p' );
      inner_p.textContent = msg_data.msg;
    }

    if( msg_data.msgtype == "audio" ) {
      var au = document.createElement('audio');
      var link = document.createElement('a');

      //add controls to the <audio> element
      au.controls = true;
      au.src = msg_data.audio_url;
    }

    if( msg_data.msgtype == "text"  ) {
      inner_li.appendChild( inner_p );
    }

    if( msg_data.msgtype == "audio" ) {
      inner_li.appendChild( au );
    }

    msgHistory.appendChild(inner_li);

    $(".chat-list").mCustomScrollbar("update");
    $(".chat-list").mCustomScrollbar("scrollTo", "bottom");
  });

  // Text chat
  var form = document.querySelector('#frm-Msg');
  var msgTxt = document.querySelector('#chat_message');

  $(document).ready( function() {

    // Send a signal once the user enters data in the form
    form.addEventListener( 'submit', function submit(e) {
      e.preventDefault();

      var data = new Object();
      data.name = user_name;
      data.picture = user_img;
      data.msg = msgTxt.value;
      data.msgtype = 'text';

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

  });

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

<!-- Leave Meeting -->
<script type="text/javascript">
  $(document).ready( function(e) {
    $(document).on( 'click', '#leave-meeting', function(e) {
      e.preventDefault();

      swal({
        title: "Sure want to leave session?",
        text: "You will have to compensate time you are going out if any subscriber is live",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          window.location.href = "<?php echo e(route('user.dashboard')); ?>";
        }
      });
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>