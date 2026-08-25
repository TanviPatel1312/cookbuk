
<?php if(false){?>
   <!-- Sidebar -->
         <ul class="sidebar navbar-nav">
            <li class="nav-item" id="home">
			 
               <a class="nav-link" href="{{route('user.dashboard')}}">
               <i class="fas fa-fw fa-home"></i>
               <span>{{tr('home')}}</span>
               </a>
            </li>
            <li class="nav-item" id="trending">
               <a class="nav-link" href="{{route('user.trending')}}">
               <i class="fas fa-fw fa-users"></i>
               <span>{{tr('trending')}}</span>
               </a>
            </li>
           <?php /*?> <li class="nav-item" id="custom_live_videos">
               <a class="nav-link" href="{{route('user.custom.live.index')}}">
               <i class="fas fa-fw fa-user-alt"></i>
               <span>{{tr('custom_live_videos')}}</span>
               </a>
            </li><?php */?>
            <li class="nav-item"  id="live_videos">
               <a class="nav-link" href="{{route('user.live_videos')}}">
               <i class="fas fa-fw fa-video"></i>
               <span>{{tr('live_videos')}}</span>
               </a>
            </li>
            <li class="nav-item" id="channels">
               <a class="nav-link" href="{{route('user.channel.list')}}">
               <i class="fas fa-fw fa-video"></i>
               <span>{{tr('browse_channels')}}</span>
               </a>
            </li>
			
			 @if(Auth::check())
				 @if(Setting::get('is_direct_upload_button') == YES)
				<li class="nav-item" >
				   <a class="nav-link" href="{{userChannelId()}}">
				   <i class="fas fa-fw fa-cloud-upload-alt"></i>
				   <span>{{tr('upload_video')}}</span>
				   </a>
				</li>	 
				 @endif
			 
				<li class="nav-item" id="history">
				   <a class="nav-link" href="{{route('user.history')}}">
				   <i class="fas fas fa-history"></i>
				   <span>{{tr('history')}}</span>
				   </a>
				</li>
				<li class="nav-item" id="settings">
				   <a class="nav-link" href="/settings">
				   <i class="fas fas fa-cog"></i>
				   <span>{{tr('settings')}}</span>
				   </a>
				</li>
				<li class="nav-item" id="wishlist">
				   <a class="nav-link" href="{{route('user.wishlist')}}">
				   <i class="fas fas fa-heart"></i>
				   <span>{{tr('wishlist')}}</span>
				   </a>
				</li>
                
               
                
				@if(Setting::get('create_channel_by_user') == CREATE_CHANNEL_BY_USER_ENABLED || Auth::user()->is_master_user == 1)
				<li class="nav-item" id="my_channel">
				   <a class="nav-link" href="{{route('user.channel.mychannel')}}">
				   <i class="fas fas fa-tv"></i>
				   <span>{{tr('my_channels')}}</span>
				   </a>
				</li>    
				 

				@endif
			
			 <?php if(false){?>
				@if(count($channels = loadChannels()) > 0)
				<li class="nav-item channel-sidebar-list">
				   <h6>{{tr('channels')}}</h6>
				   <ul>
				   @foreach($channels as $channel)
					  <li id="channels_{{$channel->id}}">
						 <a href="{{route('user.channel',$channel->id)}}">
						 <img class="img-fluid" alt="" src="{{$channel->picture}}"> {{$channel->name}} 
						 </a>
					  </li>
					   @endforeach    
				   </ul> 
				</li>
				@endif
				<?php }?>
                
                
			@endif
			
			 @if(Setting::get('facebook_link') || Setting::get('twitter_link') || Setting::get('linkedin_link') || Setting::get('pinterest_link') || Setting::get('google_link'))
			<li class="nav-item channel-sidebar-list">
			<h6>{{tr('contact')}}</h6>

			 <ul class="social-links">

				@if(Setting::get('facebook_link'))
				 <li>
				<a href="{{Setting::get('facebook_link')}}" target="_blank">
					<i class="fab fa-circle fa-facebook fa-2x" data-prefix="fab"></i>
				</a>
				 </li>
				@endif

				@if(Setting::get('twitter_link'))
				 <li>
				<a href="{{Setting::get('twitter_link')}}" target="_blank">
					<i class="fab fa-circle fa-twitter fa-2x"></i>
				</a>
				 </li>
				@endif

				@if(Setting::get('linkedin_link'))
				<li>
				<a href="{{Setting::get('linkedin_link')}}" target="_blank">
					<i class="fab fa-circle fa-linkedin fa-2x"></i>
					 
				</a>
				</li>
				@endif

				@if(Setting::get('pinterest_link'))
				<li>
				<a href="{{Setting::get('pinterest_link')}}" target="_blank">
					<i class="fab fa-circle fa-pinterest fa-2x"></i>
					 
				</a>
				</li>
				@endif

				@if(Setting::get('google_link'))
				<li>
				<a href="{{Setting::get('google_link')}}" target="_blank">
					<i class="fab fa-circle fa-google fa-2x"></i>
					 
				</a>
				</li>
				@endif
			</ul>
			 
		</li>

    @endif
			
			
			@if(Auth::check())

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
                            <a href="{{route('user.create_channel')}}" style="color:#FFF"><i class="fa fa-tv fa-2x" style="vertical-align: middle;"></i> {{tr('create_channel')}}</a>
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

		@else
			<li class="nav-item channel-sidebar-list">
				   
				<h6>{{tr('signin_nav_content')}}</h6>
				<form method="get" action="{{route('user.login.form')}}">
					<button type="submit" class="btn btn-info btn-sm">{{tr('login')}}</button>
				</form>
			</li>   
		@endif     
			
			<li class="nav-item channel-sidebar-list" style="border:none"></li>
         </ul>
		  
<?php }?>		  
       