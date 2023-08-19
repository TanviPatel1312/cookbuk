<?php $__env->startSection('styles'); ?>

<?php /*?><style type="text/css">
    
.list-inline {
  text-align: center;
}
.list-inline > li {
  margin: 10px 5px;
  padding: 0;
}
.list-inline > li:hover {
  cursor: pointer;
}
.list-inline .selected img {
  opacity: 1;
  border-radius: 15px;
}
.list-inline img {
  opacity: 0.5;
  -webkit-transition: all .5s ease;
  transition: all .5s ease;
}
.list-inline img:hover {
  opacity: 1;
}

.item > img {
  max-width: 100%;
  height: auto;
  display: block;
}

.carousel-inner .active {

    background-color: none;
}

.carousel-inner .item {

    padding: 0px;

}
.owl-carousel-home .item{ position:relative}
.owl-contents{ position:absolute; z-index:999999; left:5%; bottom:20%}
.owl-carousel .owl-nav button.owl-next, .owl-carousel .owl-nav button.owl-prev, .owl-carousel button.owl-dot{ margin-top:20px}
.owl-nav button{background:none !important} 
</style><?php */?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- <script src="<?php echo e(asset('video-streaming/vendor/fontawesome/js/all.min.jsxx')); ?>"></script>
 
 
<link rel="stylesheet" href="<?php echo e(asset('js2/labs.cssxx')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('js2/masonry.cssxx')); ?>">
 -->  
  
  
  
  
  
  
  
  	 
  
  
  
     <!-- .masonry -->
   

  
    
                
				
         
 
 
               
   
<?php /*?>
			   
<hr class="mt-0">        
 
 <?php */?>
  

 
 

 <?php if( count($home_categories) > 0): ?>













<style>
	/*.brick{ position:relative; cursor:pointer;   display:inline-block; margin-bottom:2px; margin-left:1px; margin-right:1px}  */
	
	
	
	
	
	.brick  .top-right  { position:absolute; z-index:9; top:5px; right:5px}
	.brick  .top-left  { position:absolute; z-index:9; top:5px; left:5px}
	.brick  .bottom { position:absolute; z-index:9; bottom:5px; left:5px}
	.brick  .bottom-left { position:absolute; z-index:9; bottom:5px; left:5px}
	.brick  .bottom-right { position:absolute; z-index:9; bottom:5px; right:5px}
	.brick .act-name { color:#FFF;}
	.brick .charge { background: rgb(54,91,236);
background: linear-gradient(180deg, rgba(54,91,236,0.6558823358444941) 0%, rgba(0,212,255,1) 100%);
   color:#FFFFFF; font-size:13px ; padding:2px 6px; border:1px solid #ccc; border-radius:10px; font-weight:bold}
	.brick .subs-follow { background: rgb(165,236,54);
background: linear-gradient(180deg, rgba(165,236,54,0.5018207111946341) 0%, rgba(0,255,17,0.4654061453683036) 100%);
				
		    color:#FFFFFF; font-size:13px ; padding:0px 6px 2px 3px; border:1px solid #ccc; border-radius:12px; font-weight:bold}
	.brick .subs-follow span {  background: rgb(201,236,54);
background: linear-gradient(180deg, rgba(201,236,54,0.7707282742198442) 0%, rgba(211,255,0,0.4654061453683036) 100%); border-radius:10px; font-size:13px; padding:0px 2px; padding-bottom:1px; display:inline-block }
.phonebottom  a{ font-size:12px}

.bottom-right{ display:none}
.bottom-left{ display:none}
.top-right{ display:none}
.top-left{ display:none}
.brick .live{ background: rgb(236,54,186);
background: linear-gradient(180deg, rgba(236,54,186,1) 0%, rgba(255,0,129,0.21890754592852768) 100%); border-color:rgb(236,54,186)}
.brick .offline{ background-color:#333}

	</style> 
    
    <div class="video-block section-padding" id="ajaxfilter-loader">
      
        <div class="row masonry gutterless">
        
        <?php 
		foreach($home_categories as $user){
         
		$userinfo=$user['userinfo'];
		$islive=$user['islive'];
    $video=$user['livestream'];
    $session=$user['session_id'];
		// print_r($userinfo);break;
       // print_r($user['livestream']);
		$url=route('user.dashboard');
		if($islive){
    $userId = Auth::check() ? Auth::user()->id : '';
    
    $url = ($video->amount > 0) ? route('user.payment_url', array('id'=>$video->id, 'user_id'=>$userId)): route('user.live_video.start_broadcasting_new' , array('id'=>$video->unique_id,'c_id'=>$video->channel_id));
		// $url =  route('user.live_video.start_broadcasting_new', array('id'=>$video->unique_id,'c_id'=>$video->channel_id));
		}
		//echo $url;
    ?><div class="col-lg-2  col-md-3 col-sm-4 col-6 brick" onclick="window.location='<?php  echo $url;?>'" style="padding:0px">
    

        <?php if($userinfo->picture): ?>
        <?php /* onError="this.onerror=null;this.data-src='<?php echo e(asset('placeholder.png')); ?>';" */ ?>
    <img data-src="<?php echo e($userinfo->picture); ?>" src="<?php echo e(asset('placeholder.png')); ?>"  alt="<?php echo e($userinfo->name); ?>" onError="this.onerror=null;this.data-src='<?php echo e(asset('placeholder.png')); ?>';"  style="width:100%"  class="image-fluid lazy" >
                    <?php /*?><img src="{{asset('js2/images/'.$color.'.jpg')}}" alt="{{$userinfo->name}}" title="Cherry plant"><?php */?>
                <?php else: ?>
                    <img data-src="<?php echo e(asset('placeholder.png')); ?>" style="width:100%" class="lazy"  >
                <?php endif; ?> 
            
            <div class="top-left">
			<?php if($islive){?>
            <div class="charge <?php if($islive){echo 'live';}else{echo 'offline';}?>">
			<?php if($islive){echo 'Live';}else{echo 'Offline';}?>
            </div>
            <?php }?>
            </div>
            <div class="top-right">
            	<div class="charge"><i class="fas fa-dollar-sign"></i>
                <?php if($userinfo->perminute<=0): ?>
                1
                <?php else: ?>
                <?php echo e($userinfo->perminute); ?>

                 <?php endif; ?> 
                /minute</div>
            </div>
            
            <div class="bottom-right">
            	<div class="subs-follow"> <span><i class="fas fa-star"></i></span> 1  </div>
            </div>
            <div class="bottom-left">
            	<span class="act-name charge"><?php echo e($userinfo->name); ?></span>
            </div>
        
        </div><?php }?>
        
        </div><!-- row-->
         
         
         
         
         </div>  <!-- video-block--> 
   
   <?php endif; ?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.11/jquery.lazy.min.js" integrity="sha512-eviLb3jW7+OaVLz5N3B5F0hpluwkLb8wTXHOTy0CyNaZM5IlShxX1nEbODak/C0k9UdsrWjqIBKOFY0ELCCArw==" crossorigin="anonymous"></script>
  
  <script language="javascript">
  	$(document).ready(function(e) {
      $(function() {
        $('.lazy').lazy();
    });
        
    	$('.top-left').show();
		$('.top-right').show();
		$('.bottom-right').show();
		$('.bottom-left').show();
	});
  
  </script>            
               
 
  		
   
             
     

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

          
 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>