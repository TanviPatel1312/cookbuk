@extends('layouts.user')

@section('styles')

<style type="text/css">
    
.list-inline {
  text-align: center;
}
.list-inline > li {
  margin: 10px 5px;
  padding: 0;
}
.list-inline > li:hover {
  cursor: pointer;
}
.list-inline .selected img {
  opacity: 1;
  border-radius: 15px;
}
.list-inline img {
  opacity: 0.5;
  -webkit-transition: all .5s ease;
  transition: all .5s ease;
}
.list-inline img:hover {
  opacity: 1;
}

.item > img {
  max-width: 100%;
  height: auto;
  display: block;
}

.carousel-inner .active {

    background-color: none;
}

.carousel-inner .item {

    padding: 0px;

}
.owl-carousel-home .item{ position:relative}
.owl-contents{ position:absolute; z-index:999999; left:5%; bottom:20%}
.owl-carousel .owl-nav button.owl-next, .owl-carousel .owl-nav button.owl-prev, .owl-carousel button.owl-dot{ margin-top:20px}
.owl-nav button{background:none !important} 
</style>
@endsection

@section('content')

    
                  

   
          










 
                @include('notification.notify')
				
              

                

               
               
               


 

 				

               

                  
                 <div class="video-block section-padding">
                	<div class="row"> 
                     <div class="col-md-12">
                        <div class="main-title">
                        	 
							<h6>{{$category->name}}</h6>
                            
         				</div>
                     </div>
                     
                     @if(count($suggestions->items) > 0)
					@foreach($suggestions->items as $suggestion)
                    <div class="col-xl-3 col-sm-6 mb-3 ">
                        <div class="video-card equalh">
                           <div class="video-card-image">
                              <a class="play-icon" href="{{$suggestion->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$suggestion->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$suggestion->video_image}}" ></a>
                             <div class="time">{{$suggestion->duration}}</div>
                              @if($suggestion->ppv_amount > 0)
                                @if(!$suggestion->ppv_status)
                                <div class="amount">{{tr('pay')}} - {{Setting::get('currency')}}{{$suggestion->ppv_amount}}</div>
                                @endif
                             @endif
                              
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 <a href="{{$suggestion->url}}">{{$suggestion->title}}</a>
                              </div>
                              <div class="video-page">
                                 <a title="" data-placement="top" data-toggle="tooltip" href="{{route('user.channel',$suggestion->channel_id)}}" data-original-title="{{$suggestion->channel_name}}">{{$suggestion->channel_name}}</a> 
                              </div>
                              <div class="video-view">
                                 {{$suggestion->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$suggestion->created_at}} 
                              </div>
                           </div>
                        </div>
                     </div>
                     @endforeach
                    @else
                    
                         <div class="col-md-12">
                         
                                <h4>No video found under this category</h4>
                         </div>
                   
 
                     
                  
               
                
                @endif

                   
                    </div><!-- row-->
             	</div>  <!-- video-block--> 
                
               
			 
			 

         
     

@endsection

@section('scripts')

<script type="text/javascript">
$('#myCarousel').carousel({
    interval: 3500
});

// This event fires immediately when the slide instance method is invoked.
$('#myCarousel').on('slide.bs.carousel', function (e) {
    var id = $('.item.active').data('slide-number');
        
    // Added a statement to make sure the carousel loops correct
        if(e.direction == 'right'){
        id = parseInt(id) - 1;  
      if(id == -1) id = 7;
    } else{
        id = parseInt(id) + 1;
        if(id == $('[id^=carousel-thumb-]').length) id = 0;
    }
  
    $('[id^=carousel-thumb-]').removeClass('selected');
    $('[id=carousel-thumb-' + id + ']').addClass('selected');
});

// Thumb control
$('[id^=carousel-thumb-]').click( function(){
  var id_selector = $(this).attr("id");
  var id = id_selector.substr(id_selector.length -1);
  id = parseInt(id);
  $('#myCarousel').carousel(id);
  $('[id^=carousel-thumb-]').removeClass('selected');
  $(this).addClass('selected');
});
</script>
@endsection