@extends('layouts.user')

@section('content')



<div class="video-block section-padding">
@include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> {{tr('spam_videos')}}</h6>
        </div>
     </div>
     
     
     @if(count($model->items) > 0)
 		@foreach($model->items as $i => $spamvideo)
			<div class="col-xl-3 col-sm-6 mb-3">
                <div class="video-card">
                   <div class="video-card-image">
                      <a class="play-icon" href="{{$spamvideo->url}}"><i class="fas fa-play-circle"></i></a>
                      <a href="{{$spamvideo->url}}"><img class="img-fluid" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$spamvideo->video_image}}"class="slide-img1 placeholder"></a>
                      <div class="time">{{$spamvideo->duration}}</div>
                      @if($spamvideo->ppv_amount > 0)
                        @if(!$spamvideo->ppv_status)
                        <div class="amount">{{tr('pay')}} - {{Setting::get('currency')}}{{$spamvideo->ppv_amount}}</div>
                        @endif
                     @endif
                      
                      
                   </div>
                   <div class="video-card-body">
                      <div class="video-title">
                         <a href="{{$spamvideo->url}}">{{$spamvideo->title}}</a>
                      </div>
                      <div class="video-page ">
                         <a title="" data-placement="top" data-toggle="tooltip" href="{{route('user.channel',$spamvideo->channel_id)}}" data-original-title="{{$spamvideo->channel_name}}">{{$spamvideo->channel_name}}</a>  
                      </div>
                      <div class="video-view">
                         {{$spamvideo->watch_count}} {{tr('views')}} views &nbsp;<i class="fas fa-calendar-alt"></i> {{$spamvideo->created_at}} 
                         
                      </div>
                      <span class="stars">
                            <a><i @if($spamvideo->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($spamvideo->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($spamvideo->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($spamvideo->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($spamvideo->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                        </span>
                   </div>
                </div>
           </div>



                 

      @endforeach
    @else
     	<div class="col-md-12">
       <!--  <p>{{tr('no_spam_found')}}</p> -->
       <img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
       </div>
    @endif
     
     
     
     
     @if(count($model->items) > 0)

        @if($model->items)
        <nav aria-label="Page navigation example "><?php echo $model->pagination; ?></nav>
        </div>
        @endif
    @endif
                
     
     
  </div>
</div>










 

@endsection