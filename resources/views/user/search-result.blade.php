@extends('layouts.user')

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
               
           </div>
           <h6>{{tr('search_result')}} "{{$key}}"</h6>
        </div>
     </div>
      
      @if(count($channels) > 0) 
        @foreach($channels as $channel)
    	<div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                  <a href="{{route('user.channel',$channel->channel_id)}}"><img class="img-fluid" src="{{$channel->picture}}<?php /*?>{{asset('streamtube/images/placeholder.gif')}}<?php */?>" data-src="{{$channel->picture}}" alt=""></a>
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
        
    	@endif 
         
   			
            
            @if(count($videos->items) > 0)
              @foreach($videos->items as $i => $video)
             <div class="col-xl-3 col-sm-6 mb-3">
                <div class="video-card history-video">
                   <div class="video-card-image">  
                      <a class="video-close" onclick="return confirm('Are you sure?');" href="{{route('user.delete.wishlist' , array('video_tape_id' => $video->video_tape_id))}}"><i class="fas fa-times-circle"></i></a>
                      <a class="play-icon" href="{{$video->url}}"><i class="fas fa-play-circle"></i></a>
                      <a href="{{$video->url}}"><img class="img-fluid" src="{{$video->video_image}}" alt=""></a>
                      <div class="time"> {{$video->duration}}</div>
                      @if($video->ppv_amount > 0)
                            @if(!$video->ppv_status)
                                <div class="amount">

                                {{tr('pay')}} - {{Setting::get('currency')}}{{$video->ppv_amount}}

                                </div>
                            @endif
                        @endif
                   </div>
                   <?php /*?><div class="progress">
                      <div class="progress-bar" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">1:40</div>
                   </div><?php */?>
                   <div class="video-card-body">
                      <div class="video-title">
                         <a href="{{$video->url}}">{{$video->title}}</a>
                      </div>
                      <div class="video-page text-success">
                        <a href="{{route('user.channel',$video->channel_id)}}">{{$video->channel_name}}</a>
                      </div>
                      <div class="video-view">
                        {{$video->watch_count}} {{tr('views')}}  &nbsp;
                        <i class="fas fa-calendar-alt"></i> {{$video->created_at}}
                      </div>
                      <span class="stars">
                                       <a><i @if($video->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i @if($video->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i @if($video->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i @if($video->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                       <a><i @if($video->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                    </span>
                                    
                                    
                          <?= $video->description ?>
                                    
                   </div>
                </div>
             </div>
           @endforeach
             
           @endif
           @if(count($videos->items) > 16)
                
            <div class="col-md-12">
                <div align="right" id="paglink">
                 <a href="{{route('user.trending')}}" class="btn btn-sm btn-primary text-uppercase">{{tr('see_all')}}</a>

                </div>
            </div>
            <div class="clearfix"></div>
                 
            @endif
            
            
            
            
             <div class="col-md-12">  
             <hr/>     
            <h5 class="text-uppercase" style="font-weight: bold;">{{tr('live_video_title')}} "{{$key}}"</h5>   
            </div>    
   			@if(count($live_videos) > 0)
              	@foreach($live_videos as $i => $video)
                 <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="video-card history-video">
                       <div class="video-card-image">  
                          <a class="video-close" onclick="return confirm('Are you sure?');" href="{{route('user.delete.wishlist' , array('video_tape_id' => $video->video_tape_id))}}"><i class="fas fa-times-circle"></i></a>
                          <a class="play-icon" href="{{$video->url}}"><i class="fas fa-play-circle"></i></a>
                          <a href="{{$video->url}}"><img class="img-fluid" src="{{$video->video_image}}" alt=""></a>
                          <div class="time"> {{$video->duration}}</div>
                          @if($video->ppv_amount > 0)
                                @if(!$video->ppv_status)
                                    <div class="amount">
    
                                    {{tr('pay')}} - {{Setting::get('currency')}}{{$video->ppv_amount}}
    
                                    </div>
                                @endif
                            @endif
                       </div>
                       <?php /*?><div class="progress">
                          <div class="progress-bar" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">1:40</div>
                       </div><?php */?>
                       <div class="video-card-body">
                          <div class="video-title">
                             <a href="{{$video->url}}">{{$video->title}}</a>
                          </div>
                          <div class="video-page text-success">
                            <a href="{{route('user.channel',$video->channel_id)}}">{{$video->channel_name}}</a>
                          </div>
                          <div class="video-view">
                            {{$video->watch_count}} {{tr('views')}}  &nbsp;
                            <i class="fas fa-calendar-alt"></i> {{$video->created_at}}
                          </div>
                          <span class="stars">
                                           <a><i @if($video->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i @if($video->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i @if($video->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i @if($video->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                           <a><i @if($video->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                        </span>
                                        
                                        
                              <?= $video->description ?>
                                        
                       </div>
                    </div>
                 </div>
           		@endforeach
           @else
				<div class="col-md-12">
                 <p class="no-result">{{tr('no_search_result')}}</p></div>
           @endif
  
  
  
  
  
</div>
</div>



     

@endsection