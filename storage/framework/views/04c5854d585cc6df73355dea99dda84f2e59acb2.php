
<?php if(false){?>
   <!-- Sidebar -->
         <ul class="sidebar navbar-nav">
            <li class="nav-item" id="home">
			 
               <a class="nav-link" href="<?php echo e(route('user.dashboard')); ?>">
               <i class="fas fa-fw fa-home"></i>
               <span><?php echo e(tr('home')); ?></span>
               </a>
            </li>
            <li class="nav-item" id="trending">
               <a class="nav-link" href="<?php echo e(route('user.trending')); ?>">
               <i class="fas fa-fw fa-users"></i>
               <span><?php echo e(tr('trending')); ?></span>
               </a>
            </li>
           <?php /*?> <li class="nav-item" id="custom_live_videos">
               <a class="nav-link" href="{{route('user.custom.live.index')}}">
               <i class="fas fa-fw fa-user-alt"></i>
               <span>{{tr('custom_live_videos')}}</span>
               </a>
            </li><?php */?>
            <li class="nav-item"  id="live_videos">
               <a class="nav-link" href="<?php echo e(route('user.live_videos')); ?>">
               <i class="fas fa-fw fa-video"></i>
               <span><?php echo e(tr('live_videos')); ?></span>
               </a>
            </li>
            <li class="nav-item" id="channels">
               <a class="nav-link" href="<?php echo e(route('user.channel.list')); ?>">
               <i class="fas fa-fw fa-video"></i>
               <span><?php echo e(tr('browse_channels')); ?></span>
               </a>
            </li>
			
			 <?php if(Auth::check()): ?>
				 <?php if(Setting::get('is_direct_upload_button') == YES): ?>
				<li class="nav-item" >
				   <a class="nav-link" href="<?php echo e(userChannelId()); ?>">
				   <i class="fas fa-fw fa-cloud-upload-alt"></i>
				   <span><?php echo e(tr('upload_video')); ?></span>
				   </a>
				</li>	 
				 <?php endif; ?>
			 
				<li class="nav-item" id="history">
				   <a class="nav-link" href="<?php echo e(route('user.history')); ?>">
				   <i class="fas fas fa-history"></i>
				   <span><?php echo e(tr('history')); ?></span>
				   </a>
				</li>
				<li class="nav-item" id="settings">
				   <a class="nav-link" href="/settings">
				   <i class="fas fas fa-cog"></i>
				   <span><?php echo e(tr('settings')); ?></span>
				   </a>
				</li>
				<li class="nav-item" id="wishlist">
				   <a class="nav-link" href="<?php echo e(route('user.wishlist')); ?>">
				   <i class="fas fas fa-heart"></i>
				   <span><?php echo e(tr('wishlist')); ?></span>
				   </a>
				</li>
                
               
                
				<?php if(Setting::get('create_channel_by_user') == CREATE_CHANNEL_BY_USER_ENABLED || Auth::user()->is_master_user == 1): ?>
				<li class="nav-item" id="my_channel">
				   <a class="nav-link" href="<?php echo e(route('user.channel.mychannel')); ?>">
				   <i class="fas fas fa-tv"></i>
				   <span><?php echo e(tr('my_channels')); ?></span>
				   </a>
				</li>    
				 

				<?php endif; ?>
			
			 <?php if(false){?>
				<?php if(count($channels = loadChannels()) > 0): ?>
				<li class="nav-item channel-sidebar-list">
				   <h6><?php echo e(tr('channels')); ?></h6>
				   <ul>
				   <?php foreach($channels as $channel): ?>
					  <li id="channels_<?php echo e($channel->id); ?>">
						 <a href="<?php echo e(route('user.channel',$channel->id)); ?>">
						 <img class="img-fluid" alt="" src="<?php echo e($channel->picture); ?>"> <?php echo e($channel->name); ?> 
						 </a>
					  </li>
					   <?php endforeach; ?>    
				   </ul> 
				</li>
				<?php endif; ?>
				<?php }?>
                
                
			<?php endif; ?>
			
			 <?php if(Setting::get('facebook_link') || Setting::get('twitter_link') || Setting::get('linkedin_link') || Setting::get('pinterest_link') || Setting::get('google_link')): ?>
			<li class="nav-item channel-sidebar-list">
			<h6><?php echo e(tr('contact')); ?></h6>

			 <ul class="social-links">

				<?php if(Setting::get('facebook_link')): ?>
				 <li>
				<a href="<?php echo e(Setting::get('facebook_link')); ?>" target="_blank">
					<i class="fab fa-circle fa-facebook fa-2x" data-prefix="fab"></i>
				</a>
				 </li>
				<?php endif; ?>

				<?php if(Setting::get('twitter_link')): ?>
				 <li>
				<a href="<?php echo e(Setting::get('twitter_link')); ?>" target="_blank">
					<i class="fab fa-circle fa-twitter fa-2x"></i>
				</a>
				 </li>
				<?php endif; ?>

				<?php if(Setting::get('linkedin_link')): ?>
				<li>
				<a href="<?php echo e(Setting::get('linkedin_link')); ?>" target="_blank">
					<i class="fab fa-circle fa-linkedin fa-2x"></i>
					 
				</a>
				</li>
				<?php endif; ?>

				<?php if(Setting::get('pinterest_link')): ?>
				<li>
				<a href="<?php echo e(Setting::get('pinterest_link')); ?>" target="_blank">
					<i class="fab fa-circle fa-pinterest fa-2x"></i>
					 
				</a>
				</li>
				<?php endif; ?>

				<?php if(Setting::get('google_link')): ?>
				<li>
				<a href="<?php echo e(Setting::get('google_link')); ?>" target="_blank">
					<i class="fab fa-circle fa-google fa-2x"></i>
					 
				</a>
				</li>
				<?php endif; ?>
			</ul>
			 
		</li>

    <?php endif; ?>
			
			
			<?php if(Auth::check()): ?>

        <!-- Check the create channel options are enabled by admin -->

        <?php /*@if(Setting::get('create_channel_by_user') == CREATE_CHANNEL_BY_USER_ENABLED || Auth::user()->is_master_user == 1)

            <?php $channels = getChannels(Auth::user()->id);?>

            @if(count($channels) > 0 || Auth::user()->user_type)

                <ul class="y-home" style="margin-top: 10px;">
                   

                    <h3>{{tr('my_channels')}}</h3>


                    @foreach($channels as $channel)
                        <li>
                            <a href="{{route('user.channel',$channel->id)}}"><img src="{{$channel->picture}}">{{$channel->name}}</a>
                        </li>
                    @endforeach  


                    @if(Auth::user()->user_type || Auth::user()->is_master_user == 1)  

                        @if(count($channels) == 0 || Setting::get('multi_channel_status') || Auth::user()->is_master_user == 1)  

                        <li>
                            <a href="{{route('user.create_channel')}}"><i class="fa fa-tv fa-2x" style="vertical-align: middle;"></i> {{tr('create_channel')}}</a>
                        </li>    

                        @endif

                    @endif     
                
                </ul>

            @endif
            
        @endif */?>
		
<li class="nav-item channel-sidebar-list">
                            <a href="<?php echo e(route('user.create_channel')); ?>" style="color:#FFF"><i class="fa fa-tv fa-2x" style="vertical-align: middle;"></i> <?php echo e(tr('create_channel')); ?></a>
                        </li>
        <?php /*?>@if(!Auth::user()->user_type)

            <li class="nav-item channel-sidebar-list">
                <h6>{{tr('subscribe_note')}}</h6>
				<ul>
				<li>
                <a href="{{route('user.subscriptions')}}" class="btn btn-sm btn-primary">{{tr('subscribe')}}</a>
				</li>
				</ul>
				
            </li>


        @endif<?php */?>

		<?php else: ?>
			<li class="nav-item channel-sidebar-list">
				   
				<h6><?php echo e(tr('signin_nav_content')); ?></h6>
				<form method="get" action="<?php echo e(route('user.login.form')); ?>">
					<button type="submit" class="btn btn-info btn-sm"><?php echo e(tr('login')); ?></button>
				</form>
			</li>   
		<?php endif; ?>     
			
			<li class="nav-item channel-sidebar-list" style="border:none"></li>
         </ul>
		  
<?php }?>		  
       