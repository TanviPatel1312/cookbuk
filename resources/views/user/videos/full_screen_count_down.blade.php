@extends( 'layouts.user' )

@section('styles')
<style type="text/css">
  .centered {font-family:roboto;}
  @import "https://fonts.googleapis.com/css?family=Roboto:400,700,300";
  .circle-wrap{margin:50px auto;width:150px;height:150px;background:#e6e2e7;border-radius:50%;outline: none;margin-top: 10%;}
  .circle-wrap .circle .mask,.circle-wrap .circle .fill{width:150px;height:150px;position:absolute;border-radius:50%;}
  .circle-wrap .circle .mask .fill{clip:rect(0px,75px,150px,0px);background-color:#61bb51;}
  .circle-wrap .circle .mask.full,.circle-wrap .circle .fill{animation:fill ease-in-out 3s;transform:rotate(180deg);}
  .circle-wrap .inside-circle{width:130px;height:130px;border-radius:50%;background:#fff;line-height:130px;text-align:center;margin-top:10px;margin-left:10px;position:absolute;z-index:100;font-weight:700;font-size:2em}
  .countdown_wait{outline: none;border: none !important;}
</style>
@endsection

@section('meta_tags')
@endsection

@section('content')
<div class="video-block section-padding">
  <div class="row">
    <div class="page-inner col-sm-11 col-md-12">
      @include('notification.notify')
      <div class="slide-area recom-area abt-sec">
        <div class="row live_video">
          <div class="col-lg-12">
            <div class="row" style="position:relative">
              <div class="col-lg-12">
                <div class="circle-wrap">
                  <div class="circle">
                    <div class="mask full">
                      <div class="fill"></div>
                    </div>
                    <div class="mask half">
                      <div class="fill"></div>
                    </div>

                    <input value="{{$m}}" readonly class="countdown_wait centered inside-circle" style="" type="text" name="countdown_wait" id="countdown_wait">

                  </div>
                </div>
                <div style="text-align: center;font-weight: 1000;color: black"> Please Wait . . .</div>
                {{-- <a href="#" class="stretched-link text-danger disconnnect">DisConnect</a> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')

{{-- <script src="{{asset('lib/angular/angular.min.js')}}"></script>
<script src="{{asset('lib/angular-socket-io/socket.min.js')}}"></script>
<script src="{{asset('lib/socketio/socket.io-1.4.5.js')}}"></script>
<script src="{{asset('lib/rtc-multi-connection/RTCMultiConnection.js')}}"></script> --}}

{{-- <script src="{{asset('bower_components/adapter.js/adapter.js')}}"></script> --}}
<script src="{{asset('bower_components/demo-console/index.js')}}"></script>
<script src="{{asset('bower_components/ekko-lightbox/dist/ekko-lightbox.min.js')}}"></script>
<script src="{{asset('assets/js/getHTMLMediaElement.js')}}"></script>

<script>

  $(document).ready(function() {
    var url='{{ url("waiting-compleate/".Request::get("id").'/'.Request::get("c_id").'/'.Request::get("w_id")) }}';

    //for timer
    let targetTime = localStorage.getItem('countdown_wait');

    if( targetTime == '' || targetTime == null || getMinute(targetTime) < 0 ) {
      var timer2 = $('.countdown_wait').val();
    } else {
      var timer2 = localStorage.getItem('countdown_wait');
    }

    // alert(timer2);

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

      if( timer2 == "0:00" || timer2 == "-1:58" || minutes < 0 ) {
        $('.countdown_wait').val("0"+':'+"00");
        document.location.href = url;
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

@endsection