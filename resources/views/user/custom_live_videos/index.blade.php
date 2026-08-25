@extends('layouts.user')

@section('styles')

@endsection

@section('content')




<div class="video-block section-padding">
                	<div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                        	 
							<h6>{{tr('custom_live_videos')}}</h6>
         				</div>
                     </div>
                     
                     @if(count($data) > 0)
                     
                     
                     	@foreach($data as $video)
                             <div class="col-xl-3 col-sm-6 mb-3">
                                <div class="video-card">
                                   <div class="video-card-image">
                                      <a class="play-icon" href="{{$video->url}}"><i class="fas fa-play-circle"></i></a>
                                      <a href="{{$video->url}}"><img class="img-fluid" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$video->video_image}}"class="slide-img1 placeholder"></a>
                                      <div class="time">Live</div>
                                      @if($video->ppv_amount > 0)
                                        @if(!$video->ppv_status)
                                        <div class="amount">{{tr('pay')}} - {{Setting::get('currency')}}{{$video->ppv_amount}}</div>
                                        @endif
                                     @endif
                                      
                                      
                                   </div>
                                   <div class="video-card-body">
                                      <div class="video-title">
                                         <a href="{{$video->url}}">{{$video->title}}</a>
                                      </div>
                                      <div class="video-page ">
                                         <a title="" data-placement="top" data-toggle="tooltip" href="{{route('user.channel',$video->channel_id)}}" data-original-title="{{$video->channel_name}}">{{$video->channel_name}}</a>  
                                      </div>
                                      <div class="video-view">
                                         {{$video->watch_count}} {{tr('views')}} views &nbsp;<i class="fas fa-calendar-alt"></i> {{$video->created_at}} 
                                         
                                      </div>
                                   </div>
                                </div>
                             </div>
                    	@endforeach
                   
                              
                	
                
                     
                
                @else

                     <div class="col-xl-12">
                        <div class="slide-box recom-box"> {{tr('no_result_found')}}</div>
                    </div>

                @endif
                
                </div><!-- row-->
                
                @if(count($data) > 0)
    
                    <nav aria-label="Page navigation example ">
                     <?php //echo $videos->pagination; ?>
                    </nav> 
                @endif
                
			</div>










 


@endsection
