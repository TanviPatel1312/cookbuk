<style >
#bottom-phone-containermain{ position:relative; /*display:none*/}
#bottom-phone-container   
{ position:fixed;
	z-index:1000;
	bottom:0px;
	}
#bottom-phone-container  ul
{
	width:100%;  
	margin-bottom:0px
}

#bottom-phone-container ul li { display:table-cell; 
				<?php if(Auth::check()): ?>
				 	<?php if(Setting::get('is_direct_upload_button') == YES): ?> 
						width:18%  
					<?php else: ?>
						width:20%  
					<?php endif; ?> 
					<?php else: ?>
						width:20%  
				<?php endif; ?> 
				}
#bottom-phone-container ul li a {color:#333;}
 
 #wrapper #content-wrapper{ margin-bottom:40px}
 @media (max-width: 575.98px) {
	 #bottom-phone-containermain{display:block}
	 #wrapper #content-wrapper{ margin-bottom:50px}
	 .video-card-image .img-fluid.placeholder[style]{height:160px !important}
	 .video-card  { max-width:260px !important; margin:0px auto}
 }
 body.sidebar-toggled footer.sticky-footer{width:100%}
 #searchnewonfooter .top-mobile-search{ margin:0px}
 #searchnewonfooter .top-mobile-search .form-control{ height:38px }
 #bottom-phone-containermain  .nav-item a { text-align:center}
</style>

<div class="row" id="bottom-phone-containermain">
<div class="col-md-12" id="bottom-phone-container">
<ul class="phonebottom navbar  navbar-expand-lg navbar-light bg-light fixed-bottom">
			<li class="nav-item search" id="searchnewonfooter" style="width:100%; display:none" >
               <?php echo $__env->make('layouts.user.mobilesearch', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
            </li>
            <li class="nav-item" >
               <a class="nav-link" href="<?php echo e(route('user.dashboard')); ?>">
               <i class="fas fa-fw fa-home"></i>
               <?php /*?><span>&nbsp;{{tr('home')}}&nbsp;&nbsp;</span><?php */?>
               </a>
            </li>
            <li class="nav-item" >
               <a class="nav-link" href="#">
               <i class="fas fa-clock"></i>
                
               </a>
            </li>
            <?php /*?><li class="nav-item" >
               <a class="nav-link" href="{{route('user.custom.live.index')}}">
               <i class="fas fa-fw fa-user-alt"></i>
               <span>{{tr('custom_live_videos')}}</span>
               </a>
            </li><?php */?>
            <li class="nav-item" id="videobtn"   >
               <a class="nav-link" href="<?php if(Auth::check()){ ?>javascript:void(0)<?php }else{?><?php echo e(route('user.login.form')); ?><?php }?>" style="padding:5px; margin-top:-20px; border-radius:50px; font-size:24px; border:#03F 1px solid; text-align:center; background:#03F;" <?php if(Auth::check()){ ?>data-toggle="modal" data-target="#start_broadcast_xxx" <?php } ?>>
               <i class="fas fa-fw fa-video" style="color:#FFF"></i>
                
               </a>
            </li>
            <li class="nav-item" >
               <a class="nav-link" href="javascript:void(0)" data-toggle="modal" data-target="#start_broadcast_msg">
               <i class="fas fa-envelope"></i>
               
               </a>
            </li>
            
            <li class="nav-item" >
            <a class="nav-link" href="<?php if(Auth::check()){ ?><?php echo e(url('/settings')); ?><?php }else{?><?php echo e(route('user.login.form')); ?><?php }?>">
               <i class="fas fa-fw fa-user"></i>
                
               </a>
            </li>
			
			
		<?php /*?>	<li class="nav-item search" style="width:100%" >
               @include('layouts.user.mobilesearch')
            </li><?php */?>
			
 			<?php /*?><li class="nav-item" >
               <a class="nav-link" href="javascript:void(0)" data-toggle="modal" data-target="#start_broadcast_filter">
               <i class="fas fa-fw fa-search "></i>
               
               </a>
            </li><?php */?>

	</ul> 
    
</div>
</div>

<div id="start_broadcast_msg" class="modal fade" role="dialog">
    <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
        <div class="modal-header start_brocadcast_form">
            
            <h4 class="modal-title text-uppercase text-center">Messages</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body body-modal">

         Coming Soon...

      </div>

      <div class="clearfix"></div>
    </div>

  </div>
 </div>

<?php if(Auth::check()): ?>



<div id="start_broadcast_xxx" class="modal fade" role="dialog">
    <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
        <div class="modal-header start_brocadcast_form">
            
            <h4 class="modal-title text-uppercase text-center">Go Live</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body body-modal">

        <form method="post" action="<?php echo e(route('user.live_video.broadcast')); ?>" id="golive-form">

            <input type="hidden" name="channel_id" value="0">

            <input type="hidden" name="user_id" value="<?php echo e(Auth::user()->id); ?>">
            <input type="hidden"   id="title" name="title" value="live" >
            <!-- Text input-->
            <input type="hidden" id="reqType-0"  name="payment_status"  value="1">
            <input id="description" name="description"  type="hidden" value="go Live streamer"/>


            <div class="form-group radio-btn text-left" style="color:#666">
              <div class="d-flex justify-content-end"><a style="color: red;" href="<?php echo e(url('subscription/payperminute')); ?>"><u>Click here to change payment Amount Or Minute</u></a></div>
            <label class="control-label col-xs-4 col-sm-3 pl-0" for="optradio"><?php echo e(tr('payment')); ?>  </label>
           
            </div>

            <div class="clearfix"></div>
           
            <div class="input-group mb-3"   id="price">
              <div class="input-group-prepend">
                <span class="input-group-text">$</span>
              </div>
              <?php if(!Auth::check()): ?> 
              <?php endif; ?>
              <input id="Amount"
              readonly
               name="amount"
            value="<?php echo e(Auth::user()->perminute =="" ? 0 : Auth::user()->perminute); ?>"
                 type="number"
                  placeholder="Amount"
                  pattern="[0-9]{0,}" 
                  required class="form-control signup-form1 amout-model" onkeypress="return isCorrectKey(event)"  min="1" style="height:38px" max="500">
              <div class="input-group-append">
                <span class="input-group-text">/ 1 Minute</span>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label" for="text">You are going to live till :</label>                
              <input type="text" readonly id="liveFor" name="liveFor" class="form-control rounded" id="liveFor" required>
            </div>
            <div class="form-group" >
              <label class="control-label" for="text">You are going to live for :</label>    
              <div class="input-group mb-3"   id="liveMinutesDiv">
                <input type="text" id="liveMinutes" name="liveMinutes" data-msg-min="Please select validate time"  min="1" data-rule-minlength="1" class="form-control rounded" id="liveMinutes" readonly required>
                <div class="input-group-append">
                  <span class="input-group-text">Minutes</span>
                </div>
              </div>            
            </div>
            <div class="form-group">
              <label class="control-label" for="text">Maximum minutes you want to talk to one user :</label>    
              <div class="input-group mb-3"   id="talkPerUserDiv">
                <input min="1" readonly value="<?php echo e(Auth::user()->max_minpersession =="" ? 0 : Auth::user()->max_minpersession); ?>" type="text" id="talkPerUser" data-rule-number=”true” name="talkPerUser" class="form-control rounded" id="talkPerUser" required>
                <div class="input-group-append">
                  <span class="input-group-text">Minutes</span>
                </div>
              </div>            
            </div>
            <!-- ======amount===== -->
            
            
<script type="text/javascript">
function isCorrectKey(evt) {
var arr=['1','2','3','4','5','6','7','8','9','0'];
var charCode = (evt.which) ? evt.which : event.keyCode;
if ((String.fromCharCode(charCode) =='_'  && evt.shiftKey == true))
return false;
else if ((String.fromCharCode(charCode) =='_'  && evt.shiftKey == true) || (arr.indexOf( String.fromCharCode(charCode) ) > -1) )
return true;
else if ( charCode == 8 )
return true;
else
return false;
}
</script>

        <?php if(Setting::get('broadcast_by_user') == 1 || Auth::user()->is_master_user == 1): ?> 
            <button class="btn btn-primary" type="submit" id="submitButton" name="submitButton">Go Live</button>
        <?php else: ?>

            <button class="btn btn-danger go_live" type="button" onclick="return alert('Broadcast option is disabled by   <?php if(Setting::get('site_name')): ?> <?php echo e(Setting::get('site_name')); ?> <?php else: ?> <?php echo e(tr('site_name')); ?> <?php endif; ?> .');">Go Live</button>

        <?php endif; ?>

      </form>

      </div>

      <div class="clearfix"></div>
    </div>

  </div>
 </div>
 
 

<?php endif; ?>
 

<footer class="sticky-footer" style="margin-left:0px">
    <section class="section-padding footer-list">
         <div class="container">
            <div class="row">
				<div class="col-sm-3 col-md-3 col-lg-3">
            <div class="tube-image text-center">
                <?php if(Setting::get('site_logo')): ?>
                    <img src="<?php echo e(Setting::get('site_logo')); ?>" >
                <?php else: ?>
                    <img src="<?php echo e(asset('logo.png')); ?>" style="margin-top:10px">
                <?php endif; ?>
            </div>                                 
        </div><!--end of col-sm-2-->

				<div class="col-sm-9 col-md-9 col-lg-9 foot-content">

				<ul class="term">
                <?php $pages = pages();?>
                <?php if(count($pages) > 0): ?>
                    <?php foreach($pages as $page): ?> 
                        <li><a  href="<?php echo e(route('page_view', $page->id)); ?>" style="text-transform: capitalize;"><?php echo e($page->title); ?></a></li> | 
                    <?php endforeach; ?>
                <?php endif; ?>
                <li><a href="<?php echo e(url('/')); ?>" >&#169; <?php echo e(date('Y')); ?> <?php if(Setting::get('site_name')): ?> <?php echo e(Setting::get('site_name')); ?> <?php else: ?> <?php echo e(tr('site_name')); ?> <?php endif; ?></a> &trade;</li>
            </ul>
        </div>   
			</div><!--end of footer1-->
		</div>
	</section>
</footer>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script language="javascript">
$(document).ready(function(e) {
	var elem = document.getElementById("bottom-phone-containermain");
	console.log(elem);
    var x= getComputedStyle(elem, null).display;
	if (x=='none')
	{
	}
	else
	{
		$('body').addClass('sidebar-toggled');
		$('.sidebar.navbar-nav').addClass('toggled');
	}
  $('#liveFor').timepicker({
      uiLibrary: 'bootstrap4', iconsLibrary: 'fontawesome',
      format : 'HH:MM tt',
      change: function(e){
        var liveMinutes = moment(e.target.value, 'HH:mm:ss').diff(moment(moment(), 'HH:mm:ss'), 'minutes');

        if(liveMinutes == 'Invalid date' || liveMinutes <= 0){
          $('#liveMinutes').val('00');
        }else{
          $('#liveMinutes').val(liveMinutes);   
        }
        setInterval(function(){ 
          if($('#liveFor').val() != ''){
            var liveMinutes = moment($('#liveFor').val(), 'HH:mm:ss').diff(moment(moment(), 'HH:mm:ss'), 'minutes');
            if(liveMinutes == 'Invalid date' || liveMinutes <= 0){
              $('#liveMinutes').val('00');
            }else{
              $('#liveMinutes').val(liveMinutes);   
            }
          }
        }, 60000);
      }
  });




//   $(document).on('keyup','.amout-model1', function() {
//     if($('#liveFor').val() != ''){
//       const today = new Date();

//       var tmp = Date.now($('#liveFor').val());

//       const minutes = parseInt(tmp - today.getTime()) / (1000 * 60) % 60;
//       alert(minutes);
     
//             if(minutes == 'Invalid date' || minutes <= 0){
//               $('#liveMinutes').val('00');
//             }else{
//               $('#liveMinutes').val(minutes);   
//             }
//           }
// });



  //  $(document).on('click','.go_live', function() {
  //   var liveMinutes= $('#liveMinutes').val();
  //   if(liveMinutes=="00");
  //   {  return false;

  //   }else{
  //     return true;
  //   }
  // });


});
</script>

<script>

  $(document).ready(function () {


      $('#golive-form').validate({
          debug: false,
     
          rules: {
         

          },
          messages: {
           
             
          },
          errorElement: 'span',
          errorPlacement: function (error, element) {
                error.appendTo(element.parent()).addClass('text-danger');
                if (element.parent('.input-group').length)
                {
                    error.insertAfter(element.parent());
                }
            },
          
          submitHandler: function (e) {
          //   alert($('#liveFor').val());
          //   var flage=0;

          //   if($('#liveFor').val() = '' || $('#liveFor').val() = '00'){
          //     flage=0;
          //   }else{
          //     flage=1;
          //   }
          

          // if(flage==1){
          //   return true;
          // }else{
          //   return false;
          // }

          return true;
          },
         
       
      })


  });
</script>