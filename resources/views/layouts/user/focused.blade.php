<!DOCTYPE html>
<html>

<head>
    <title>@if(Setting::get('site_name')) {{Setting::get('site_name') }} @else {{tr('site_name')}} @endif</title>  
    <meta name="robots" content="noindex">
    
    <meta name="viewport" content="width=device-width,  initial-scale=1">
    <?php /*?><link rel="stylesheet" href="{{asset('streamtube/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('streamtube/css/jquery-ui.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('streamtube/fonts/font-awesome/css/font-awesome.min.css')}}">
    <link href='https://fonts.googleapis.com/css?family=Roboto:300,400,700' rel='stylesheet' type='text/css'> 
    <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/slick.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/slick-theme.css')}}"/>
    <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/style.css')}}">

    <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/responsive.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/responsive1.css')}}"><?php */?>

	<link href="{{asset('video-streaming/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- Custom fonts for this template-->
    <link href="{{asset('video-streaming/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <!-- Custom styles for this template-->
    <link href="{{asset('video-streaming/css/osahan.css')}}" rel="stylesheet">
    
    <link href="{{asset('video-streaming/css/custom.css')}}" rel="stylesheet">
    
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="{{asset('video-streaming/vendor/owl-carousel/owl.carousel.css')}}">
    <link rel="stylesheet" href="{{asset('video-streaming/vendor/owl-carousel/owl.theme.css')}}">

    <link rel="stylesheet" href="{{ asset('admin-css/plugins/select2/select2.min.css')}}">

    
    <link rel="shortcut icon" type="image/png" href="{{Setting::get('site_icon' , asset('img/favicon.png'))}}"/>
    <?php /*?><script src="{{asset('video-streaming/vendor/jquery/jquery.min.js')}}"></script><?php */?>
    
	<script src="{{asset('streamtube/js/jquery.min.js')}}"></script>


    <link rel="shortcut icon" type="image/png" href="@if(Setting::get('site_icon')) {{Setting::get('site_icon')}} @else {{asset('img/favicon.png')}} @endif"/>
    
    <style type="text/css">
        .ui-autocomplete{
          z-index: 99999;
        }
    </style>


  @yield('histery')
    @yield('styles')

    <?php echo Setting::get('header_scripts') ?>

</head>

  <body class="login-main-body">

    

      <?php /*?>  @include('layouts.user.focused-nav')<?php */?>

        @yield('content')

        <!-- <div class="bottom"></div> -->
        
     <?php /*?> @include('layouts.user.focused-footer')    <?php */?>   

    
    
    <?php /*?><script src="{{asset('streamtube/js/jquery.min.js')}}"></script>
    <script src="{{asset('streamtube/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('streamtube/js/jquery-ui.js')}}"></script>
    <script type="text/javascript" src="{{asset('streamtube/js/jquery-migrate-1.2.1.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('streamtube/js/slick.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('streamtube/js/script.js')}}"></script><?php */?>



<script src="{{asset('assets/bootstrap/js/jquery-ui.js')}}"></script>
<script src="{{asset('admin-css/plugins/input-mask/jquery.inputmask.js')}}"></script>

<script type="text/javascript" src="{{asset('streamtube/js/slick.min.js')}}"></script>
<script type="text/javascript" src="{{asset('streamtube/js/script.js')}}"></script>


<!-- video-streaming template  files-->
<!-- Bootstrap core JavaScript-->
<script type="text/javascript" src="{{asset('streamtube/js/jquery-migrate-1.2.1.min.js')}}"></script>
<script src="{{asset('video-streaming/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- Core plugin JavaScript-->
<script src="{{asset('video-streaming/vendor/jquery-easing/jquery.easing.min.js')}}"></script>
<!-- Owl Carousel -->
<script src="{{asset('video-streaming/vendor/owl-carousel/owl.carousel.js')}}"></script> 
<!-- Custom scripts for all pages-->
<script src="{{asset('video-streaming/js/custom.js')}}"></script>



<script src="{{asset('admin-css/plugins/select2/select2.full.min.js')}}"></script>
<!-- input Mask -->
<script src="{{asset('admin-css/plugins/input-mask/jquery.inputmask.js')}}"></script>
<script src="{{asset('admin-css/plugins/input-mask/jquery.inputmask.date.extensions.js')}}"></script>
<script src="{{asset('admin-css/plugins/input-mask/jquery.inputmask.extensions.js')}}"></script>

<script src="{{asset('video-streaming/js/jquery.sameheight.js')}}"></script>












    <script type="text/javascript">

        jQuery(document).ready( function () {
            //autocomplete
            jQuery("#auto_complete_search").autocomplete({
                source: "{{route('search')}}",
                minLength: 1,
                select: function(event, ui){

                    // set the value of the currently focused text box to the correct value

                    if (event.type == "autocompleteselect"){
                        
                        // console.log( "logged correctly: " + ui.item.value );

                        var username = ui.item.value;

                        if(ui.item.value == 'View All') {

                            // console.log('View AALLLLLLLLL');

                            window.location.href = "{{route('search', array('q' => 'all'))}}";

                        } else {
                            // console.log("User Submit");

                            jQuery('#auto_complete_search').val(ui.item.value);

                            jQuery('#userSearch').submit();
                        }

                    }                        
                }      // select

            }); 

        });

    </script>

    @yield('scripts')

    <?php echo Setting::get('body_scripts') ?>

</body>

</html>