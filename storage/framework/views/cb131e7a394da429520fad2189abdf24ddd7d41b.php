<?php $__env->startSection('content'); ?>







<div class="video-block section-padding">
<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> <?php echo e(tr('subscriptions')); ?> </h6>
        </div>
     </div>
     <div class="col-md-12">
     <div class="row">
         <div class="col-6 ">
         <a href="<?php echo e(route('user.channel', $channel_details->id)); ?>"> <?php echo e($channel_details->name); ?></a>
         
        </div>
        <div class="col-6   pull-right" style="text-align:right">
                                    <?php if($channel_details->user_id == Auth::user()->id): ?>
    
                                        <a href="<?php echo e(route('user.user_subscriptions.create', ['channel_id' => $channel_details->id])); ?>" class="btn btn-default active pull-right">	<i class="fa fa-plus"></i> <b><?php echo e(tr('add_subscription')); ?></b>
                                        </a>
    
                                    <?php else: ?> 
    
                                        <a href="<?php echo e(route('user.user_subscriptions.history', ['channel_id' => $channel_details->id])); ?>" class="btn btn-success active pull-right">	<i class="fa fa-eye"></i> <b><?php echo e(tr('my_plans')); ?></b>
    
                                        </a>
    
                                    <?php endif; ?>
               </div>
     
     </div>
     </div>
     
     
     
     
     	<?php if(count($user_subscriptions) > 0): ?>
									
		<?php foreach($user_subscriptions as $s =>   $subscription): ?>
        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
            <div class="new-subs-card">
                <div class="new-subs-card-img">
                    <img src="<?php echo e(asset('images/subscriptions-blue.png')); ?>" alt="<?php echo e($subscription->title); ?>">
                    <div class="new-subs-card-title">
                        <div>
                            <h2 class="amt">
                                <span class="sign"><?php echo e(Setting::get('currency')); ?></span>
                                <span class="cash"><strong><?php echo e($subscription->amount); ?></strong></span>
                                <span class="period"> / <?php echo e($subscription->plan); ?> month</span>
                            </h2>
                            <h4 class="title"><?php echo e($subscription->title); ?></h4>
                        </div>
                    </div>
                </div>
                <div class="new-subs-card-details">
                    
                    <?php echo $subscription->description; ?>
                </div>
                <div>
                <?php if(Auth::user()->id == $subscription->user_id): ?>

                <div>
                    <a href="<?php echo e(route('user.user_subscriptions.edit', ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $subscription->channel_id])); ?>" class="btn btn-primary active   text-uppercase btn-flat">
                        <i class="fa fa-pencil"></i> <?php echo e(tr('edit')); ?>

                    </a>

                    <a href="<?php echo e(route('user.user_subscriptions.delete', ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $subscription->channel_id])); ?>" class="btn btn-info active  text-uppercase btn-flat" onclick="return confirm('Are you sure?')">
                        <i class="fa fa-trash"></i> <?php echo e(tr('delete')); ?>

                    </a>

                    <a href="<?php echo e(route('user.user_subscriptions.subscribers', ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $subscription->channel_id])); ?>" class="btn btn-primary active   text-uppercase btn-flat">
                        <?php echo e(tr('subscribers')); ?> (<?php echo e($subscription->total_subscription); ?>)
                    </a>

                </div>

                <?php else: ?>

                    <div>
                        <a href="<?php echo e(route('user.user_subscriptions.invoice' , ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $channel_details->id])); ?>" class="btn btn-sm btn-primary subscribe-btn">
                            <?php echo e(tr('choose_plan')); ?>

                        </a>
                    </div>

                <?php endif; ?>
                
                
                
                     
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php else: ?>
        <div class="col-xs-12">
        	<img src="<?php echo e(asset('images/no-result.jpg')); ?>" class="img-responsive auto-margin">
        </div>
    	<?php endif; ?>
     
  </div>
</div>















 

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>