//webkitURL is deprecated but nevertheless
URL = window.URL || window.webkitURL;

var gumStream;//stream from getUserMedia()
var rec;//Recorder.js object
var input;//MediaStreamAudioSourceNode we'll be recording

// shim for AudioContext when it's not avb. 
var AudioContext = window.AudioContext || window.webkitAudioContext;
var audioContext //audio context to help us record

function startRecording() {
  console.log("recordButton clicked");

  var constraints = { audio: true, video:false }

  $("#recording-controls").css( "display", 'inline-block' );

  navigator.mediaDevices.getUserMedia(constraints).then(function(stream) {
    console.log("getUserMedia() success, stream created, initializing Recorder.js ...");

    audioContext = new AudioContext();

    /*  assign to gumStream for later use  */
    gumStream = stream;
    
    /* use the stream */
    input = audioContext.createMediaStreamSource(stream);

    /* 
      Create the Recorder object and configure to record mono sound (1 channel)
      Recording 2 channels  will double the file size
    */
    rec = new Recorder(input,{numChannels:1})

    //start the recording process
    rec.record()

    console.log("Recording started");

  }).catch( function(err) {
    console.log( err )
  });
}

$("#testHold").mousedown(function() {
  $(this).addClass('Rec-pulse');  
  startRecording();
}).mouseup(function() {
  $(this).removeClass('Rec-pulse');
  stopRecording();
});


function stopRecording() {
  console.log("stopButton clicked");
  $("#recording-controls").css( "display", "none" );
  
  //tell the recorder to stop the recording
  rec.stop();

  //stop microphone access
  gumStream.getAudioTracks()[0].stop();

  //create the wav blob and pass it on to createDownloadLink
  rec.exportWAV(createDownloadLink);
}

function createDownloadLink(blob) {
  
  var url = URL.createObjectURL(blob);

  var formdata = new FormData();
  formdata.append('audio-blob', blob);
  formdata.append('unique_id', unique_id);

  $.ajax({
    type: "POST",
    url: "http://localhost:8000/save-recording",
    data: formdata,
    processData: false,
    contentType: false,
    cache: false,
    success: function( resp )
    {
      if( resp.error == false ) {

        var recdata = resp.data;
        console.log( recdata );

        var data = new Object();
        data.name = user_name;
        data.picture = user_img;
        data.msg = msgTxt.value;
        data.msgtype = 'audio';
        data.audio_url = recdata.audio_path;
        data.audio_rec_id = recdata.id;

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
      } else {
        toastr.error( resp.message );
      }
    }
  });
}