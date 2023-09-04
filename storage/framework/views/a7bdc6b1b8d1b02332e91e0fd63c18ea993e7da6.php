<?php $__env->startSection('content'); ?>









				<div class="video-block section-padding">
                	<div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                        	 
							<h6><?php echo e(tr('trending')); ?></h6>
         				</div>
                     </div>
                     
                     <?php if(count($videos->items) > 0): ?>
                     
                     
                     	<?php foreach($videos->items as $trending): ?>
                             <div class="col-xl-3 col-sm-6 mb-3">
                                <div class="video-card ">
                                   <div class="video-card-image">
                                      <a class="play-icon" href="<?php echo e($trending->url); ?>"><i class="fas fa-play-circle"></i></a>
                                      <a href="<?php echo e($trending->url); ?>"><img class="img-fluid placeholder" src="<?php echo e(asset('streamtube/images/placeholder.gif')); ?>" data-src="<?php echo e($trending->video_image); ?>"  ></a>
                                      <div class="time"><?php echo e($trending->duration); ?></div>
                                      <?php if($trending->ppv_amount > 0): ?>
                                        <?php if(!$trending->ppv_status): ?>
                                        <div class="amount"><?php echo e(tr('pay')); ?> - <?php echo e(Setting::get('currency')); ?><?php echo e($trending->ppv_amount); ?></div>
                                        <?php endif; ?>
                                     <?php endif; ?>
                                      
                                      
                                   </div>
                                   <div class="video-card-body">
                                      <div class="video-title">
                                         <a href="<?php echo e($trending->url); ?>"><?php echo e($trending->title); ?></a>
                                      </div>
                                      <div class="video-page ">
                                         <a title="" data-placement="top" data-toggle="tooltip" href="<?php echo e(route('user.channel',$trending->channel_id)); ?>" data-original-title="<?php echo e($trending->channel_name); ?>"><?php echo e($trending->channel_name); ?></a>  
                                      </div>
                                      <div class="video-view">
                                         <?php echo e($trending->watch_count); ?> <?php echo e(tr('views')); ?> views &nbsp;<i class="fas fa-calendar-alt"></i> <?php echo e($trending->created_at); ?> 
                                         
                                      </div>
                                   </div>
                                </div>
                             </div>
                    	<?php endforeach; ?>
                   
                              
                	
                
                     
                
                <?php else: ?>

                     <div class="col-xl-12">
                        <div class="slide-box recom-box"> <?php echo e(tr('no_trending_videos')); ?></div>
                    </div>

                <?php endif; ?>
                
                </div><!-- row-->
                
                <?php if(count($videos->items) > 0): ?>
    
                    <nav aria-label="Page navigation example ">
                     <?php echo $videos->pagination; ?>
                    </nav> 
                <?php endif; ?>
                
			</div><!-- video-block section-padding-->


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>