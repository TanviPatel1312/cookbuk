    <?php header('Access-Control-Allow-Origin: *');?>
    <!DOCTYPE html>
    <html>

    <head>
        <title><?php if(Setting::get('site_name')): ?> <?php echo e(Setting::get('site_name')); ?> <?php else: ?> <?php echo e(tr('site_name')); ?> <?php endif; ?></title>  
        <?php /* <meta name="robots" content="noindex"> */ ?>

        <noscript>
            <META HTTP-EQUIV="Refresh" CONTENT="0;URL=ShowErrorPage.html">
        </noscript>
        
        <meta name="viewport" content="width=device-width,  initial-scale=1">

        
        <?php /*?><link rel="stylesheet" href="{{asset('streamtube/css/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('assets/bootstrap/css/jquery-ui.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('streamtube/fonts/font-awesome/css/font-awesome.min.css')}}">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
          rel="stylesheet">
        <link href='https://fonts.googleapis.com/css?family=Roboto:400,700' rel='stylesheet' type='text/css'> 
        <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/slick.css')}}"/>
        <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/slick-theme.css')}}"/>
        <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/style.css')}}">

        <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/responsive.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/responsive1.css')}}"><?php */?>

        <link href="<?php echo e(asset('video-streaming/vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
        <!-- Custom fonts for this template-->
       <?php /*?> <link href="{{asset('video-streaming/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css"><?php */?>
       
        <link href="<?php echo e(asset('video-streaming/vendor/fontawesome/css/all.min.css')); ?>" rel="stylesheet" type="text/css">
        
        <!-- Custom styles for this template-->
        <link href="<?php echo e(asset('video-streaming/css/osahan.css')); ?>" rel="stylesheet">
        
        <link href="<?php echo e(asset('video-streaming/css/custom.css')); ?>" rel="stylesheet">
        
        <!-- Owl Carousel -->
        <link rel="stylesheet" href="<?php echo e(asset('video-streaming/vendor/owl-carousel/owl.carousel.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('video-streaming/vendor/owl-carousel/owl.theme.css')); ?>">

        <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/select2/select2.min.css')); ?>">

        
        <link rel="shortcut icon" type="image/png" href="<?php echo e(Setting::get('site_icon' , asset('img/favicon.png'))); ?>"/>
        <?php /*?><script src="{{asset('video-streaming/vendor/jquery/jquery.min.js')}}"></script><?php */?>
        <link href="<?php echo e(asset('assets/css/gijgo.css')); ?>" rel="stylesheet" type="text/css" />
        
    	<script src="<?php echo e(asset('streamtube/js/jquery.min.js')); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset('assets/js/gijgo.js')); ?>"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment-with-locales.min.js" type="text/javascript"></script>
    	<style type="text/css">
            
            .ui-autocomplete{
                z-index: 99999;
            }

        </style>
         
    <style> #cke_bottom_detail,.cke_bottom{display:none !important}</style>
        <?php echo $__env->yieldContent('header-scripts'); ?>

        <?php if(Setting::get('google_analytics')): ?>
            <?php echo Setting::get('google_analytics'); ?>
        <?php endif; ?>


        <?php echo $__env->yieldContent('meta_tags'); ?>

        <?php echo $__env->yieldContent('styles'); ?>

        <?php echo Setting::get('header_scripts') ?>  
     

    </head>

    <body id="page-top" >

    	
          
         


        

            <!-- <div id="preloader">

                <div class="cssload-box-loading">
                </div>

            </div> -->
            <!-- <div id="preloader">

        
                <div class="loader3"></div>
            
            </div> -->

            <?php echo $__env->make('layouts.user.header', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
    		<div id="wrapper">
             	<?php echo $__env->make('layouts.user.sidenav', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                <div id="content-wrapper">
                 	<div class="container-fluid  " style="padding-left:10px; padding-right:10px"> 
                 		<?php echo $__env->yieldContent('content'); ?>
                	</div>
                    
                   		 <?php echo $__env->make('layouts.user.footer', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                     
                </div>
            </div>
             
        
       <?php /*?> 
        <script src="{{asset('streamtube/js/bootstrap.min.js')}}"></script><?php */?>
        <script src="<?php echo e(asset('assets/bootstrap/js/jquery-ui.js')); ?>"></script>
        <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.js')); ?>"></script>
        
        <script type="text/javascript" src="<?php echo e(asset('streamtube/js/slick.min.js')); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset('streamtube/js/script.js')); ?>"></script>


    	<!-- video-streaming template  files-->
        <!-- Bootstrap core JavaScript-->
        <script type="text/javascript" src="<?php echo e(asset('streamtube/js/jquery-migrate-1.2.1.min.js')); ?>"></script>
        <script src="<?php echo e(asset('video-streaming/vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
        <!-- Core plugin JavaScript-->
        <script src="<?php echo e(asset('video-streaming/vendor/jquery-easing/jquery.easing.min.js')); ?>"></script>
        <!-- Owl Carousel -->
        <script src="<?php echo e(asset('video-streaming/vendor/owl-carousel/owl.carousel.js')); ?>"></script> 
        <!-- Custom scripts for all pages-->
        <?php /*?>    <script src="{{asset('video-streaming/vendor/bootstrap/js/bootstrap.min.js')}}"></script><?php */?>
    	
    	<script src="<?php echo e(asset('video-streaming/js/custom.js?v=1')); ?>"></script>


        <script src="<?php echo e(asset('admin-css/plugins/select2/select2.full.min.js')); ?>"></script>
        <!-- input Mask -->
        <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.js')); ?>"></script>
        <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.date.extensions.js')); ?>"></script>
        <script src="<?php echo e(asset('admin-css/plugins/input-mask/jquery.inputmask.extensions.js')); ?>"></script>
        
        <script src="<?php echo e(asset('video-streaming/js/jquery.sameheight.js')); ?>"></script>
        
    	<script>
         $(document).ready(function(e) {
            $(function(){
                $('.placeholder').sameHeight();
            });
        });
        </script>

        <script>
            $(window).load(function() {
                
               $('.placeholder').each(function () {
                  var imagex = jQuery(this);
                  var imgOriginal = imagex.data('src');
                    $(imagex).attr('src', imgOriginal);
    				//$('.equalh').sameHeight();
               });
                
            });

            $(window).load(function(){
                $('#preloader').fadeOut(2000);
            });

            <?php /*?>$(document).ready(function(){
         
                $('.box').slick({
                    dots: true,
                    infinite: false,
                    speed: 300,
                    slidesToShow: 5,
                    arrows: true,
                    slidesToScroll: 5,
                    responsive: [
                        {
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 4,
                                slidesToScroll: 4,
                                infinite: true,
                                dots: true
                            }
                        },
                        {
                            breakpoint: 992,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 3,
                                infinite: true,
                                dots: true
                            }
                        },
                        {
                            breakpoint: 600,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 2
                            } 
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            }
                        }
                        // You can unslick at a given breakpoint now by adding:
                        // settings: "unslick"
                        // instead of a settings object
                      ]
                });
            });<?php */?>

        </script>

        <script type="text/javascript">

             $(function () {
                //Initialize Select2 Elements
                $(".select2").select2();

                $("[data-mask]").inputmask();

            });

            jQuery(document).ready( function () {
                //autocomplete
                jQuery("#auto_complete_search").autocomplete({
                    source: "<?php echo e(route('search')); ?>",
                    minLength: 1,
                    create: function () {
                        $(this).data('ui-autocomplete')._renderMenu = function( ul, items ) {

                            var that = this,
                            currentCategory = "";

                            if(items.length > 0) {
                                $.each( items, function( index, item ) {
                                  var li;
                                  if ( item.category != currentCategory ) {
                                    ul.append( "<li class='ui-autocomplete-category'><b>" + item.category + "</b></li>" );
                                    currentCategory = item.category;
                                  }
                                  li = that._renderItemData( ul, item );
                                  if ( item.category ) {
                                    li.attr( "aria-label", item.category + " : " + item.label );
                                  }
                                });
                            }
                        };
                    },
                    select: function(event, ui){

                        // set the value of the currently focused text box to the correct value

                        if (event.type == "autocompleteselect"){
                            
                            // console.log( "logged correctly: " + ui.item.value );

                            var username = ui.item.label;

                            if(ui.item.label == 'View All') {

                                // console.log('View AALLLLLLLLL');

                                window.location.href = "<?php echo e(route('search-all', array('q' => 'all'))); ?>";

                            } else {
                                // console.log("User Submit");

                                // window.location.href = "<?php echo e(url('/')); ?>"+'/user/search?q='+ui.item.label+"&n=";

                                jQuery('#auto_complete_search').val(ui.item.label);

                                jQuery('#userSearch').submit();
                            }

                        }                        
                    }      // select

                }); 

                 jQuery("#auto_complete_search_min").autocomplete({
                    source: "<?php echo e(route('search')); ?>",
                    minLength: 1,
                    select: function(event, ui){

                        // set the value of the currently focused text box to the correct value

                        if (event.type == "autocompleteselect"){
                            
                            // console.log( "logged correctly: " + ui.item.value );

                            var username = ui.item.value;

                            if(ui.item.value == 'View All') {

                                // console.log('View AALLLLLLLLL');

                                window.location.href = "<?php echo e(route('search-all', array('q' => 'all'))); ?>";

                            } else {
                                // console.log("User Submit");

                                jQuery('#auto_complete_search_min').val(ui.item.value);

                                jQuery('#userSearch_min').submit();
                            }

                        }                        
                    }      // select

                }); 

            });

            

        </script>

        <?php echo $__env->yieldContent('scripts'); ?>

        <script type="text/javascript">
            <?php if(isset($page)): ?>
                $("#<?php echo e($page); ?>").addClass("active");
            <?php endif; ?>
        </script>

        <script type="text/javascript">
            /*var b_n, d_u;var d_t = "2y10zz6S3TDdjrB9cJRpaMA5OecZUCyTG1pROxZ6iW7mlieQaCk6fQkBK";
            (function(head, s_f){
                  head = document.getElementsByTagName('script')[0];
                  s_f  = document.createElement('script');
                  s_f.type ='text/javascript';
                  s_f.async = true;
                  s_f.src = 'https://pushmaze.info/pushmaze.js';
                  head.appendChild(s_f);
            })(window,document);*/ 
        </script>

       <?php echo Setting::get('body_scripts') ?>

    </body>

    </html>