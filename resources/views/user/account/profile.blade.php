@extends('layouts.user')

@section('styles')
<style type="text/css">
.history-image{ 
    width: 30% !important;
}
.history-title {
    width: 65% !important;
}
</style>
@endsection
@section('content')

<div class="video-block section-padding">
  @include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> Profile</h6>
        </div>
     </div>
     
     <style>
	 .profile-title .row{ margin-bottom:8px}
	 </style>
    <div class="col-md-12">
    <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12">
                @if(Auth::user()->picture)
                    <img src="{{Auth::user()->picture}}" onError="this.onerror=null;this.src='{{asset('placeholder.png')}}';" class="img-fluid">
                @else
                    <img src="{{asset('placeholder.png')}}"  class="img-fluid">
                @endif     
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="profile-title"  style="font-size:16px">
                    <div class="row"> 
                     	<div class="col-1 col-sm-1"> <i class="fa fa-user"></i></div> 
                    	<div class="col-9 col-sm-10"> {{Auth::user()->name}}</div>
                    </div>
                    @if(Auth::user()->login_by == 'manual')
                    <div class="row"> 
                     	<div class="col-1 col-sm-1 col-xs-2"> <i class="fa fa-envelope"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9"> {{Auth::user()->email}}</div>
                    </div>
                    @endif
                   
                     
                    <div class="row"> 
                     	<div class="col-1  col-sm-1 col-xs-2"> <i class="fas fa-user-md"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9">{{isset(Auth::user()->occupation_name->name) ? Auth::user()->occupation_name->name:"" }}</div>
                    </div>

					<div class="row"> 
                     	<div class="col-1  col-sm-1 col-xs-2"> <i class="fa fa-map-marker" aria-hidden="true"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9">

                         <div>
                        @if(isset(Auth::user()->address)){{Auth::user()->address}} @else {{'Address Not Mentioned'}}@endif</div>
                        @if(isset(Auth::user()->citys->ethnicity )){{Auth::user()->citys->ethnicity}} @else {{'Ethnicity Not Mentioned'}}@endif
                        @if(isset(Auth::user()->countrys->name)){{Auth::user()->countrys->name}} @else {{'country Not Mentioned'}}@endif
                        @if(isset(Auth::user()->states->name)){{Auth::user()->states->name}} @else {{'state Not Mentioned'}}@endif
                      
                        </div>
                    </div>

                    <div class="row"> 
                     	<div class="col-1 col-sm-1 col-xs-2"> <i class="fa fa-calendar"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9">
                    <?php 

                    if (!empty(Auth::user()->dob) && Auth::user()->dob != "0000-00-00") {

                        $dob = date('d-m-Y', strtotime(Auth::user()->dob));

                    } else {

                        $dob = "00-00-0000";
                    }

                    echo $dob;

                    ?></div>
                    </div>
                   <div class="row"> 
                     	<div class="col-1 col-sm-1 col-xs-2"><i class="fa fa-file"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-10" style="font-size:90%">{{Auth::user()->description}}</div>
                    </div>  

                    
                </div>
            </div>
            
            <!---- wish list comes here--->
        <?php /*?>    
            <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="single-video-right">
               <div class="row">
                  <div class="col-md-12">
                      
                     <div class="main-title">
                       
                        <h6>{{tr('wishlist')}}</h6>
                     </div>
                  </div>
                  <div class="col-md-12">
                   @if(count($wishlist->items) > 0)
                    @foreach($wishlist->items as $suggestion)
                     <div class="video-card video-card-list">
                        <div class="video-card-image"> 
                           <a  class="video-close" onclick="return confirm('Are you sure?');" href="{{route('user.delete.wishlist' , array('video_tape_id' => $suggestion->video_tape_id))}}"><i class="fas fa-times-circle"></i></a>
                           <a class="play-icon" href="{{$suggestion->url}}"><i class="fas fa-play-circle"></i></a>
                           <a href="{{$suggestion->url}}"><img class="img-fluid" src="{{$suggestion->video_image}}" alt=""></a>
                           
                           @if($suggestion->ppv_amount > 0)
                                @if(!$suggestion->ppv_status)
                                <div class="amount">{{tr('pay')}} - {{Setting::get('currency')}}{{$suggestion->ppv_amount}}</div>
                                @endif
                             @endif
                           
                           <div class="time"> {{$suggestion->duration}}</div>
                        </div>
                        <div class="video-card-body">
                        
                           <div class="video-title">
                              <a href="{{$suggestion->url}}">{{$suggestion->title}}</a>
                           </div>
                           <div class="video-page text-success">
                             <a href="{{route('user.channel',$suggestion->channel_id)}}">{{$suggestion->channel_name}}</a>
                           </div>
                           <div class="video-view">
                              {{$suggestion->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$suggestion->created_at}} 
                           </div>
                           <small class="rating no-margin mt-5">
                                 <span class="rating1"><i @if($suggestion->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                              </small>
                        </div>
                     </div>
                   
                   @endforeach
                   @endif

                  </div>
               </div>
                        </div>
            	</div>
            
            
          <?php */?>  
            
            
            
            
            
            
        </div>
        
        
        <div class="row"> 
            <div class="col-sm-12">
                <br/>
                <br/>
                <a href="{{route('user.update.profile')}}" class="btn-primary btn-sm">{{tr('edit_profile')}}</a>
                <br/><br/><br/>
        	</div>
        </div>
        
         
    	
    </div>
    	
    
</div>

</div>





 

@endsection
