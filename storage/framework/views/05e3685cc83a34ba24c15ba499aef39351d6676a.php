<?php $__env->startSection('content'); ?>



<div class="video-block section-padding">
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
           <div class="btn-group float-right right-action">
              <?php /*?><a href="#" class="right-action-link text-gray" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Sort by <i class="fa fa-caret-down" aria-hidden="true"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                 <a class="dropdown-item" href="#"><i class="fas fa-fw fa-star"></i> &nbsp; Top Rated</a>
                 <a class="dropdown-item" href="#"><i class="fas fa-fw fa-signal"></i> &nbsp; Viewed</a>
                 <a class="dropdown-item" href="#"><i class="fas fa-fw fa-times-circle"></i> &nbsp; Close</a>
              </div><?php */?>
               
           </div>
           <h6><?php echo e(tr('search_result')); ?> "<?php echo e($key); ?>"</h6>
        </div>
     </div>
      
      <?php if(count($channels) > 0): ?> 
        <?php foreach($channels as $channel): ?>
    	<div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                  <a href="<?php echo e(route('user.channel',$channel->channel_id)); ?>"><img class="img-fluid" src="<?php echo e($channel->picture); ?><?php /*?>{{asset('streamtube/images/placeholder.gif')}}<?php */?>" data-src="<?php echo e($channel->picture); ?>" alt=""></a>
                  <div class="channels-card-image-btn">
                  
                  
                  
                  <?php if(Auth::check()): ?>

                        <?php if($channel->user_id != Auth::user()->id): ?>

                        <div class="pull-right upload_a">

                            <?php if(!$channel->subscribe_status): ?>

                            <a class="btn btn-outline-danger btn-sm st_video_upload_btn subscribe_btn " href="<?php echo e(route('user.subscribe.channel', array('user_id'=>Auth::user()->id, 'channel_id'=>$channel->channel_id))); ?>" style="color: #fff !important"><i class="fa fa-envelope"></i>&nbsp;<?php echo e(tr('subscribe')); ?> &nbsp; <?php echo e($channel->no_of_subscribers); ?></a>


                            <?php else: ?> 

                                <a class="btn btn-outline-danger btn-sm st_video_upload_btn " href="<?php echo e(route('user.unsubscribe.channel', array('subscribe_id'=>$channel->subscribe_status))); ?>" onclick="return confirm('Are you sure want to Unsubscribe the user?')"><i class="fa fa-times"></i>&nbsp;<?php echo e(tr('un_subscribe')); ?> &nbsp; <?php echo e($channel->no_of_subscribers); ?></a>



                            <?php endif; ?>
                        </div>

                        <?php else: ?>
                        <div class="pull-right upload_a">
                            <?php if($channel->no_of_subscribers > 0): ?>

                            <a class="btn btn-outline-danger btn-sm st_video_upload_btn subscribe_btn " href="<?php echo e(route('user.channel.subscribers', array('channel_id'=>$channel->channel_id))); ?>" style="color: #fff !important;text-decoration: none"><i class="fa fa-users"></i>&nbsp;<?php echo e(tr('subscribers')); ?> &nbsp; <?php echo e($channel->no_of_subscribers); ?> </a>
							
                            <?php else: ?>
                            <a  href="javacript:void(0)" class="btn" style="cursor:default">&nbsp;</a>
                            <?php endif; ?>
                            
                            
                        </div>
                        <?php endif; ?>
                    
                    
                    <?php endif; ?>
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  <?php /*?><button type="button" class="btn btn-outline-danger btn-sm">Subscribe  </button><?php */?>
                  </div>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.channel',$channel->channel_id)); ?>"><?php echo e($channel->title); ?></a>
                  </div>
                  
                  <div class="channels-view">
                     <?php echo e($channel->no_of_subscribers); ?> <?php echo e(tr('subscribers')); ?>

                  </div>
                  
                  <div class="row">
                      <div class="time"> <?php echo e($channel->created_at); ?> </div>
                      <div class="amount"> <?php echo e($channel->no_of_videos); ?> <?php echo e(tr('videos')); ?>  </div>
                  </div>
                  
                  
                  
               </div>
            </div>
         </div>
         <?php endforeach; ?>
        
    	<?php endif; ?> 
         
   			
            
            <?php if(count($videos->items) > 0): ?>
              <?php foreach($videos->items as $i => $video): ?>
             <div class="col-xl-3 col-sm-6 mb-3">
                <div class="video-card history-video">
                   <div class="video-card-image">  
                      <a class="video-close" onclick="return confirm('Are you sure?');" href="<?php echo e(route('user.delete.wishlist' , array('video_tape_id' => $video->video_tape_id))); ?>"><i class="fas fa-times-circle"></i></a>
                      <a class="play-icon" href="<?php echo e($video->url); ?>"><i class="fas fa-play-circle"></i></a>
                      <a href="<?php echo e($video->url); ?>"><img class="img-fluid" src="<?php echo e($video->video_image); ?>" alt=""></a>
                      <div class="time"> <?php echo e($video->duration); ?></div>
                      <?php if($video->ppv_amount > 0): ?>
                            <?php if(!$video->ppv_status): ?>
                                <div class="amount">

                                <?php echo e(tr('pay')); ?> - <?php echo e(Setting::get('currency')); ?><?php echo e($video->ppv_amount); ?>


                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                   </div>
                   <?php /*?><div class="progress">
                      <div class="progress-bar" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">1:40</div>
                   </div><?php */?>
                   <div class="video-card-body">
                      <div class="video-title">
                         <a href="<?php echo e($video->url); ?>"><?php echo e($video->title); ?></a>
                      </div>
                      <div class="video-page text-success">
                        <a href="<?php echo e(route('user.channel',$video->channel_id)); ?>"><?php echo e($video->channel_name); ?></a>
                      </div>
                      <div class="video-view">
                        <?php echo e($video->watch_count); ?> <?php echo e(tr('views')); ?>  &nbsp;
                        <i class="fas fa-calendar-alt"></i> <?php echo e($video->created_at); ?>

                      </div>
                      <span class="stars">
                                       <a><i <?php if($video->ratings >= 1): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i <?php if($video->ratings >= 2): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i <?php if($video->ratings >= 3): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i <?php if($video->ratings >= 4): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i <?php if($video->ratings >= 5): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                    </span>
                                    
                                    
                          <?= $video->description ?>
                                    
                   </div>
                </div>
             </div>
           <?php endforeach; ?>
             
           <?php endif; ?>
           <?php if(count($videos->items) > 16): ?>
                
            <div class="col-md-12">
                <div align="right" id="paglink">
                 <a href="<?php echo e(route('user.trending')); ?>" class="btn btn-sm btn-primary text-uppercase"><?php echo e(tr('see_all')); ?></a>

                </div>
            </div>
            <div class="clearfix"></div>
                 
            <?php endif; ?>
            
            
            
            
             <div class="col-md-12">  
             <hr/>     
            <h5 class="text-uppercase" style="font-weight: bold;"><?php echo e(tr('live_video_title')); ?> "<?php echo e($key); ?>"</h5>   
            </div>    
   			<?php if(count($live_videos) > 0): ?>
              	<?php foreach($live_videos as $i => $video): ?>
                 <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="video-card history-video">
                       <div class="video-card-image">  
                          <a class="video-close" onclick="return confirm('Are you sure?');" href="<?php echo e(route('user.delete.wishlist' , array('video_tape_id' => $video->video_tape_id))); ?>"><i class="fas fa-times-circle"></i></a>
                          <a class="play-icon" href="<?php echo e($video->url); ?>"><i class="fas fa-play-circle"></i></a>
                          <a href="<?php echo e($video->url); ?>"><img class="img-fluid" src="<?php echo e($video->video_image); ?>" alt=""></a>
                          <div class="time"> <?php echo e($video->duration); ?></div>
                          <?php if($video->ppv_amount > 0): ?>
                                <?php if(!$video->ppv_status): ?>
                                    <div class="amount">
    
                                    <?php echo e(tr('pay')); ?> - <?php echo e(Setting::get('currency')); ?><?php echo e($video->ppv_amount); ?>

    
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                       </div>
                       <?php /*?><div class="progress">
                          <div class="progress-bar" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">1:40</div>
                       </div><?php */?>
                       <div class="video-card-body">
                          <div class="video-title">
                             <a href="<?php echo e($video->url); ?>"><?php echo e($video->title); ?></a>
                          </div>
                          <div class="video-page text-success">
                            <a href="<?php echo e(route('user.channel',$video->channel_id)); ?>"><?php echo e($video->channel_name); ?></a>
                          </div>
                          <div class="video-view">
                            <?php echo e($video->watch_count); ?> <?php echo e(tr('views')); ?>  &nbsp;
                            <i class="fas fa-calendar-alt"></i> <?php echo e($video->created_at); ?>

                          </div>
                          <span class="stars">
                                           <a><i <?php if($video->ratings >= 1): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i <?php if($video->ratings >= 2): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i <?php if($video->ratings >= 3): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i <?php if($video->ratings >= 4): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i <?php if($video->ratings >= 5): ?> style="color:#ff0000" <?php endif; ?> class="fa fa-star" aria-hidden="true"></i></a>
                                        </span>
                                        
                                        
                              <?= $video->description ?>
                                        
                       </div>
                    </div>
                 </div>
           		<?php endforeach; ?>
           <?php else: ?>
				<div class="col-md-12">
                 <p class="no-result"><?php echo e(tr('no_search_result')); ?></p></div>
           <?php endif; ?>
  
  
  
  
  
</div>
</div>



     

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>