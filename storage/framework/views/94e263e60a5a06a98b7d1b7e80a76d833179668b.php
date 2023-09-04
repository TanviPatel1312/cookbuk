 
       <div class="single-video single-video-sec">
         
         
                                     
        <div class="embed-responsive embed-responsive-16by9" id="main_video_setup_error" style="display: none;">
            <img src="<?php echo e(asset('error.jpg')); ?>" class="error-image" alt="<?php echo e(Setting::get('site_name')); ?> - Main Video">
        </div>
        
        <div class="embed-responsive embed-responsive-16by9" id="main_video_ad" style="display: none">
            <img src="" class="error-image" alt="<?php echo e(Setting::get('site_name')); ?> - Main Video Ad" id="ad_image">
        
            <div class="click_here_ad" style="display: none">
        
            </div>
        
            <div class="ad_progress">
                <div id="timings"><?php echo e(tr('ad')); ?> : <span class="seconds"></span></div>
                <div class="clearfix"></div>
                <div id="progress">
                
              </div>
            </div>
        </div>
        
        <div id="main-video-player">
            
        </div>
         <div class="embed-responsive embed-responsive-16by9" id="flash_error_display" style="display: none;">
                 <div style="width: 100%;background: black; color:#fff;height: 100%;">
                       <div style="text-align: center;align-items: center;"><?php echo e(tr('flash_missing')); ?><a target="_blank" href="http://get.adobe.com/flashplayer/" class="underline"><?php echo e(tr('adobe')); ?></a>.</div>
                 </div>
          </div>
        
        
        <?php if(!check_valid_url($video->video)): ?>
            <div class="embed-responsive embed-responsive-16by9" style="display:none" id="main_video_error">
                <img src="<?php echo e(asset('error.jpg')); ?>" class="error-image" alt="<?php echo e(Setting::get('site_name')); ?> - Main Video">
            </div>
        <?php endif; ?>
        
        
        <div class="embed-responsive embed-responsive-16by9" id="flash_error_display" style="display: none;">
           <div style="width: 100%;background: black; color:#fff;height:350px;">
        
                 <div style="text-align: center;padding-top:25%"><?php echo e(tr('flash_missing')); ?><a target="_blank" href="http://get.adobe.com/flashplayer/" class="underline"><?php echo e(tr('adobe')); ?></a>.</div>
           </div>
        </div>
        
        
                                     
         
         
         
         
         
         
         
         
         
         
         
       </div>

 
<!-- Main Video Configuration -->

<!-- Trailer Video Configuration END -->