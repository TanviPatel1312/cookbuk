<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('video_call/css/bootstrap.min.css')}}">
    <!-- custom CSS -->
    <link rel="stylesheet" href="{{asset('video_call/css/jquery.mCustomScrollbar.css')}}">
    <link rel="icon" type="image/png" href="{{asset('video_call/images/favicon.png')}}" />
    <link rel="stylesheet" href="{{asset('video_call/css/app.css')}}">
    <script src="https://static.opentok.com/v2/js/opentok.min.js"></script>
    <title>Money for minutes</title>
  </head>

  <body>
    <div id="videos">
      <div id="publisher" style="position: absolute;width: 100%;height: 100%;"></div>
    </div>

    <div id="textchat">
      <p id="history"></p>
      <form>
        <input type="text" placeholder="Type your message here" id="msgTxt"></input>
        <input type="hidden" name="name" id="name" value="{{ $user_name }}"></input>
        <input type="hidden" name="email" id="email" value="{{ $user_email }}"></input>
      </form>
    </div>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="{{asset('video_call/js/jquery-3.2.1.slim.min.js')}}"></script>
    <script src="{{asset('video_call/js/jquery.min.js')}}"></script>    

    <script>
      $('.mobile-list').click(function() {
        $('.user-list').toggleClass('list-right')
        $('.mobile-list').toggleClass('mobile-list-right')
      });
    </script>

    <script>
      
      var session;
      var API_KEY = '{{ env('TOKBOX_KEY') }}';
      var SESSION_ID = '{{ $session_id }}';
      var TOKEN = '{{ $token }}';

      function initializeSession() {
        session = OT.initSession(apiKey, sessionId);

        session.on('sessionDisconnected', function sessionDisconnected(event) {
          console.error('You were disconnected from the session.', event.reason);
        });

        var options = {subscribeToAudio:true, subscribeToVideo:true};

        // Replace stream and replacementElementId with your own values:
        session.on('streamCreated', function(event) {
          session.subscribe(event.stream, replacementElementId, options);
        });

        // Initialize the publisher
        var publisherOptions = {
          insertMode: 'append',
          width: '100%',
          height: '100%'
        };
        var publisher = OT.initPublisher('publisher', publisherOptions, function initCallback(initErr) {
          if (initErr) {
            console.error('There was an error initializing the publisher: ', initErr.name, initErr.message);
            return;
          }
        });

        // Connect to the session
        session.connect(token, function callback(error) {
          // If the connection is successful, initialize a publisher and publish to the session
          if (!error) {
            // If the connection is successful, publish the publisher to the session
            session.publish(publisher, function publishCallback(publishErr) {
              if (publishErr) {
                console.error('There was an error publishing: ', publishErr.name, publishErr.message);
              }
            });
          } else {
            console.error('There was an error connecting to the session: ', error.name, error.message);
          }
        });

        // Receive a message and append it to the history
        var msgHistory = document.querySelector('#history');
        session.on('signal:msg', function signalCallback(event) {
          console.log(event);
          var msg = document.createElement('p');
          msg.textContent = event.data;
          msg.className = event.from.connectionId === session.connection.connectionId ? 'mine' : 'theirs';
          msgHistory.appendChild(msg);
          msg.scrollIntoView();
        });
      }

      // Text chat
      var form = document.querySelector('form');
      var msgTxt = document.querySelector('#msgTxt');
      var sendername = $('#name').val();

      // Send a signal once the user enters data in the form
      form.addEventListener('submit', function submit(event) {
        event.preventDefault();

        session.signal({
          type: 'msg',
          data: sendername+ ': ' +msgTxt.value
        }, function signalCallback(error) {
          if (error) {
            console.error('Error sending signal:', error.name, error.message);
          } else {
            msgTxt.value = '';
          }
        });
      });

      // See the config.js file.
      if( API_KEY && TOKEN && SESSION_ID ) {
        apiKey = API_KEY;
        sessionId = SESSION_ID;
        token = TOKEN;
        initializeSession();
      }
    </script>

    <script>
      $(document).ready(function() {
        $(document).on('click','.disconnnect',function() {
          if( confirm('Are you sure you want to end this broadcast?') ) {
            session.disconnect();
            document.location.href="{{url('/')}}";
          } else
          return false;
        });
      });
    </script>

  </body>
</html>