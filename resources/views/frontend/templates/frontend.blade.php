<?php header('Access-Control-Allow-Origin: *');?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  @include('frontend.include.css')
  <title>@if(Setting::get('site_name')) {{Setting::get('site_name') }} @else {{tr('site_name')}} @endif</title>
  <noscript>
    <META HTTP-EQUIV="Refresh" CONTENT="0;URL=ShowErrorPage.html">
  </noscript>
</head>

<body class="bg-color">
  <!-- Header -->
  @include('frontend.include.header')
  <!-- / Header -->

  @include('frontend.include.sidebar')
  
  <!-- MAIN CONTENT HERE -->
  @yield('content')

  <!-- footer -->
  @include('frontend.include.footer')
  <!-- / footer -->
  <!-- video modal -->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <!-- 16:9 aspect ratio -->
          <div class="embed-responsive embed-responsive-16by9">
            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/9xwazD5SyVg" id="video"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="overlay"></div>
  @include('frontend.include.js')
  <script>
    function sessionType1(val){
      if(val==0){
        $("#amount1").prop("readonly", true);
        $('#amount1').val('');
        $('#amount1').css('background-color', '#e9e9e9');
      }else if(val==1){
        $("#amount1").prop("readonly", false);
        $('#amount1').css('background-color', '#fff');
      }
    }
  </script>
</body>
</html>