@extends( 'layouts.user' )


@section( 'styles' )

<link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/custom-style.css')}}"> 

@endsection

@section('content')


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
                  @if(Auth::check())    	

                @if(Setting::get('create_channel_by_user') == CREATE_CHANNEL_BY_USER_ENABLED || Auth::user()->is_master_user == 1)
    
                @if(Auth::user()->user_type)
    
                @if((count($response->channels) == 0) || Setting::get('multi_channel_status'))  
    
                <div class="pull-right" style="margin-bottom: 10px;">
    
                    <a class="st_video_upload_btn " href="{{route('user.create_channel')}}"><i class="fa fa-tv"></i>&nbsp;&nbsp;{{tr('create_channel')}}</a>
    
                    
    
                </div>
    
                @endif
    
                @else
    
                    <div class="pull-right" style="margin-bottom: 10px;">
    
                    <a class="st_video_upload_btn " href="{{route('user.subscriptions')}}"><i class="fa fa-list"></i>&nbsp;{{tr('subscriptions')}}</a>
    
                    
    
                    </div>
    
                @endif
    
                @endif
    
            @endif
    
            <div class="clearfix"></div> 
               </div>
               <h6>{{tr('channels')}}</h6>
            </div>
            
             
            
            
         </div>
        @if(count($response->channels) > 0) 
         @foreach($response->channels as $i => $channel)
    	<div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                  <a href="{{route('user.channel',$channel->channel_id)}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$channel->picture}}" alt="" style="width:107px; height:107px"></a>
                  <div class="channels-card-image-btn">
                  
                  
                  
                  @if(Auth::check())

                        @if($channel->user_id != Auth::user()->id)

                        <div class="pull-right upload_a">

                            @if (!$channel->subscribe_status)

                            <a class="btn btn-outline-danger btn-sm st_video_upload_btn subscribe_btn " href="{{route('user.subscribe.channel', array('user_id'=>Auth::user()->id, 'channel_id'=>$channel->channel_id))}}" style="color: #fff !important"><i class="fa fa-envelope"></i>&nbsp;{{tr('subscribe')}} &nbsp; {{$channel->no_of_subscribers}}</a>


                            @else 

                                <a class="btn btn-outline-danger btn-sm st_video_upload_btn " href="{{route('user.unsubscribe.channel', array('subscribe_id'=>$channel->subscribe_status))}}" onclick="return confirm('Are you sure want to Unsubscribe the user?')"><i class="fa fa-times"></i>&nbsp;{{tr('un_subscribe')}} &nbsp; {{$channel->no_of_subscribers}}</a>



                            @endif
                        </div>

                        @else
                        <div class="pull-right upload_a">
                            @if($channel->no_of_subscribers > 0)

                            <a class="btn btn-outline-danger btn-sm st_video_upload_btn subscribe_btn " href="{{route('user.channel.subscribers', array('channel_id'=>$channel->channel_id))}}" style="color: #fff !important;text-decoration: none"><i class="fa fa-users"></i>&nbsp;{{tr('subscribers')}} &nbsp; {{$channel->no_of_subscribers}} </a>
							
                            @else
                            <a  href="javacript:void(0)" class="btn" style="cursor:default">&nbsp;</a>
                            @endif
                            
                            
                        </div>
                        @endif
                    
                    
                    @endif
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  
                  <?php /*?><button type="button" class="btn btn-outline-danger btn-sm">Subscribe  </button><?php */?>
                  </div>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.channel',$channel->channel_id)}}">{{$channel->title}}</a>
                  </div>
                  
                  <div class="channels-view">
                     {{$channel->no_of_subscribers}} {{tr('subscribers')}}
                  </div>
                  
                  <div class="row">
                      <div class="time"> {{$channel->created_at}} </div>
                      <div class="amount"> {{$channel->no_of_videos}} {{tr('videos')}}  </div>
                  </div>
                  
                  
                  
               </div>
            </div>
         </div>
         @endforeach
    	@else

            @if(Auth::user())
                @if(!Auth::user()->user_type)
					<div class="col-xl-13">
                    <p><small><b>{{tr('notes_for_channel')}}</b></small></p>
                    </div>
                @endif
            @endif
               <!-- <p style="color: #000">{{tr('no_channel_found')}}</p> -->
               <div class="col-xl-12">
               <img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
				</div>
            @endif
    
    
    </div>
    
    @if(count($response->channels) > 0)

        @if($response->channels)
        <nav aria-label="Page navigation example "><?php echo $response->pagination; ?></nav>
        @endif
    @endif
    
    
</div>







<?php /*?><div class="y-content">

	<div class="row content-row">

		 

		<div class="page-inner col-sm-9 col-md-10">

			@include('notification.notify')

				<div class="slide-area1 recom-area abt-sec">
					<div class="abt-sec-head">
						
						 <div class="new-history">
				                <div class="content-head">
				                    <div class="pull-left"><h4 class="bold" style="color: #000;">{{tr('channels')}}&nbsp;&nbsp;
				  
				                    </h4></div>      

				                    @if(Auth::check())    	

					                    @if(Setting::get('create_channel_by_user') == CREATE_CHANNEL_BY_USER_ENABLED || Auth::user()->is_master_user == 1)

					                    @if(Auth::user()->user_type)

					                    @if((count($response->channels) == 0) || Setting::get('multi_channel_status'))  

					                    <div class="pull-right" style="margin-bottom: 10px;">

					                    	<a class="st_video_upload_btn " href="{{route('user.create_channel')}}"><i class="fa fa-tv"></i>&nbsp;&nbsp;{{tr('create_channel')}}</a>

					                    	

					                    </div>

					                   	@endif

					                   	@else

					                   		<div class="pull-right" style="margin-bottom: 10px;">

					                    	<a class="st_video_upload_btn " href="{{route('user.subscriptions')}}"><i class="fa fa-list"></i>&nbsp;{{tr('subscriptions')}}</a>

					                    	

					                    	</div>

					                    @endif

					                    @endif

				                    @endif

				                    <div class="clearfix"></div>    
				                </div><!--end of content-head-->


				                @if(count($response->channels) > 0)

				                    <ul class="history-list">

				                        @foreach($response->channels as $i => $channel)


				                        <li class="sub-list row">
				                            <div class="main-history">
				                                 <div class="history-image">
				                                    <a href="{{route('user.channel',$channel->channel_id)}}">
				                                    	<!-- <img src="{{$channel->picture}}"> -->
				                                    	<img src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$channel->picture}}" class="slide-img1 placeholder" />
				                                    </a>
				                                    <div class="video_duration">
				                                        {{$channel->no_of_videos}} {{tr('videos')}}
				                                    </div>                        
				                                </div><!--history-image-->

				                                <div class="history-title">
				                                    <div class="history-head row">
				                                        <div class="cross-title">
				                                            <h5 class="payment_class mb-3" style="padding: 0px;"><a href="{{route('user.channel',$channel->channel_id)}}">{{$channel->title}}</a></h5>
				                                            
				                                            <span class="video_views">
				                                            	 <i class="fa fa-eye"></i> {{$channel->no_of_subscribers}} {{tr('subscribers')}} <b>.</b> 
						                                        {{$channel->created_at}}
						                                    </span>
				                                        </div> 
				                                        @if(Auth::check())

				                                        	@if($channel->user_id != Auth::user()->id)

															<div class="pull-right upload_a">

					                                            @if (!$channel->subscribe_status)

																<a class="st_video_upload_btn subscribe_btn " href="{{route('user.subscribe.channel', array('user_id'=>Auth::user()->id, 'channel_id'=>$channel->channel_id))}}" style="color: #fff !important"><i class="fa fa-envelope"></i>&nbsp;{{tr('subscribe')}} &nbsp; {{$channel->no_of_subscribers}}</a>


																@else 

																	<a class="st_video_upload_btn " href="{{route('user.unsubscribe.channel', array('subscribe_id'=>$channel->subscribe_status))}}" onclick="return confirm('Are you sure want to Unsubscribe the user?')"><i class="fa fa-times"></i>&nbsp;{{tr('un_subscribe')}} &nbsp; {{$channel->no_of_subscribers}}</a>



																@endif
					                                        </div>

					                                        @else
					                                        <div class="pull-right upload_a">
																@if($channel->no_of_subscribers > 0)

																<a class="st_video_upload_btn subscribe_btn " href="{{route('user.channel.subscribers', array('channel_id'=>$channel->channel_id))}}" style="color: #fff !important;text-decoration: none"><i class="fa fa-users"></i>&nbsp;{{tr('subscribers')}} &nbsp; {{$channel->no_of_subscribers}} </a>

																@endif
															</div>
															@endif
				                                        
				                                        
				                                        @endif

				                                        <!--end of cross-mark-->                       
				                                    </div> <!--end of history-head--> 

				                                    <div class="description hidden-xs">
				                                        <?= $channel->description?>
				                                    </div><!--end of description--> 

				                                   	                                                  
				                                </div><!--end of history-title--> 
				                                
				                            </div><!--end of main-history-->

				                            <div class="clearfix"></div>
				                        </li>    

				                        @endforeach
				                       
				                    </ul>

				                @else

				                @if(Auth::user())
					                @if(!Auth::user()->user_type)

					                	<p><small><b>{{tr('notes_for_channel')}}</b></small></p>
					                @endif
					            @endif
				                   <!-- <p style="color: #000">{{tr('no_channel_found')}}</p> -->
				                   <img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">

				                @endif

				                @if(count($response->channels) > 0)

				                    @if($response->channels)
				                    <div class="row">
				                        <div class="col-md-12">
				                            <div align="center" id="paglink"><?php echo $response->pagination; ?></div>
				                        </div>
				                    </div>
				                    @endif
				                @endif
				                
				            </div>

					</div>
				</div>

			<div class="sidebar-back"></div> 
		</div>

	</div>
</div><?php */?>

@endsection