@extends('layouts.user')

@section('content')









				<div class="video-block section-padding">
                	<div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                        	 
							<h6>{{tr('trending')}}</h6>
         				</div>
                     </div>
                     
                     @if(count($videos->items) > 0)
                     
                     
                     	@foreach($videos->items as $trending)
                             <div class="col-xl-3 col-sm-6 mb-3">
                                <div class="video-card ">
                                   <div class="video-card-image">
                                      <a class="play-icon" href="{{$trending->url}}"><i class="fas fa-play-circle"></i></a>
                                      <a href="{{$trending->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$trending->video_image}}"  ></a>
                                      <div class="time">{{$trending->duration}}</div>
                                      @if($trending->ppv_amount > 0)
                                        @if(!$trending->ppv_status)
                                        <div class="amount">{{tr('pay')}} - {{Setting::get('currency')}}{{$trending->ppv_amount}}</div>
                                        @endif
                                     @endif
                                      
                                      
                                   </div>
                                   <div class="video-card-body">
                                      <div class="video-title">
                                         <a href="{{$trending->url}}">{{$trending->title}}</a>
                                      </div>
                                      <div class="video-page ">
                                         <a title="" data-placement="top" data-toggle="tooltip" href="{{route('user.channel',$trending->channel_id)}}" data-original-title="{{$trending->channel_name}}">{{$trending->channel_name}}</a>  
                                      </div>
                                      <div class="video-view">
                                         {{$trending->watch_count}} {{tr('views')}} views &nbsp;<i class="fas fa-calendar-alt"></i> {{$trending->created_at}} 
                                         
                                      </div>
                                   </div>
                                </div>
                             </div>
                    	@endforeach
                   
                              
                	
                
                     
                
                @else

                     <div class="col-xl-12">
                        <div class="slide-box recom-box"> {{tr('no_trending_videos')}}</div>
                    </div>

                @endif
                
                </div><!-- row-->
                
                @if(count($videos->items) > 0)
    
                    <nav aria-label="Page navigation example ">
                     <?php echo $videos->pagination; ?>
                    </nav> 
                @endif
                
			</div><!-- video-block section-padding-->


@endsection