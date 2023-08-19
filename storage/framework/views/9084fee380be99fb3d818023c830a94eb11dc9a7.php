 
      
        <div class="row masonry gutterless">
        
        <?php 
		foreach($home_categories as $user){
         
		$userinfo=$user['userinfo'];
		$islive=$user['islive'];
		$video=$user['livestream'];
		// print_r($userinfo);break;
       // print_r($user['livestream']);
		$url=route('user.dashboard');
		if($islive){
		$userId = Auth::check() ? Auth::user()->id : '';
		$url = ($video->amount > 0) ? route('user.payment_url', array('id'=>$video->id, 'user_id'=>$userId)): route('user.live_video.start_broadcasting' , array('id'=>$video->unique_id,'c_id'=>$video->channel_id));
		}
		//echo $url;
		?><div class="col-lg-2  col-md-3 col-sm-4 col-6 brick" onclick="window.location='<?php  echo $url;?>'" style="padding:0px"   >
        <?php if($userinfo->picture): ?>
                    <img src="<?php echo e($userinfo->picture); ?>" alt="<?php echo e($userinfo->name); ?>"  style="width:100%"  class="image-fluid" >
                    <?php /*?><img src="{{asset('js2/images/'.$color.'.jpg')}}" alt="{{$userinfo->name}}" title="Cherry plant"><?php */?>
                <?php else: ?>
                    <img src="<?php echo e(asset('placeholder.png')); ?>"  style="width:100%"   >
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
            	<span class="act-name"><?php echo e($userinfo->name); ?></span>
            </div>
        
        </div><?php }?>
        
        </div><!-- row-->
          