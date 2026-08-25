@extends( 'layouts.user-singlechannel' )

@section( 'styles' )

<link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/custom-style.css')}}"> 

<style>
    #c4-header-bg-container {
        background-image: url({{$channel->cover}});
    }
    
    @media screen and (-webkit-min-device-pixel-ratio: 1.5),
    screen and (min-resolution: 1.5dppx) {
        #c4-header-bg-container {
            background-image: url({{$channel->cover}});
        }
    }
    
    #c4-header-bg-container .hd-banner-image {
        background-image: url({{$channel->cover}});
    }

    .payment_class {
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        max-height: 38px;
        line-height: 19px;
        padding: 0 !important;
        font-weight: bolder !important;
    }

    .switch {
        display: inline-block;
        height: 23px;
        position: relative;
        width: 45px;
        vertical-align: middle;
    }
    .switch input {
        display: none;
    }
    .slider {
        background-color: #ccc;
        bottom: 0;
        cursor: pointer;
        left: 0;
        position: absolute;
        right: 0;
        top: 0;
        transition: all 0.4s ease 0s;
    }
    .slider::before {
        background-color: white;
        bottom: 4px;
        content: "";
        height: 16px;
        left: 0px;
        position: absolute;
        transition: all 0.4s ease 0s;
        width: 16px;
    }
    
    input:checked + .slider {
        background-color: #51af33;
    }
    input:focus + .slider {
        box-shadow: 0 0 1px #2196f3;
    }
    input:checked + .slider::before {
        transform: translateX(26px);
    }
    .slider.round {
        border-radius: 34px;
    }
    .slider.round::before {
        border-radius: 50%;
    }

</style>

@endsection 

@section('content')

 



		 
         
            <div class="single-channel-image">
                <img class="img-fluid channel-header-profile-image1" alt="" style="background-image:url({{$channel->picture}});" src="{{asset('video-streaming/img/channel-banner.png')}}"> 
               <a class="channel-header-profile-image spf-link" href="">
        <div style="background-image:url({{$channel->picture}});" class="channel-header-profile-image1"></div>
        </a>
               <div class="channel-profile">
                  <img class="channel-profile-img " alt="" src="{{$channel->picture}}">
                  <div class="social hidden-xs">
                     	@if(Auth::check())
                            @if($channel->user_id == Auth::user()->id)
                            @if(Auth::user()->user_type)
                            <a class="fb st_video_upload_btn" href="{{route('user.video_upload', ['id'=>$channel->id])}}"><i class="fa fa-plus-circle"></i> {{tr('upload_video')}}</a> 
                            
                            @if(Setting::get('broadcast_by_user') == 1 || Auth::user()->is_master_user == 1)
                            
                                <a class="fb st_video_upload_btn" data-toggle="modal" data-target="#start_broadcast">
                                    <i class="fa fa-video-camera"></i> 
                                    {{tr('go_live')}}
                                </a> &nbsp;
                            
                            @endif
                               <a class="fb st_video_upload_btn" href="{{route('user.channel_edit', $channel->id)}}"><i class="fa fa-pencil"></i> {{tr('edit_channel')}}</a>
                              <a class="fb st_video_upload_btn" onclick="return confirm('Are you sure?');" href="{{route('user.delete.channel', ['id'=>$channel->id])}}"><i class="fa fa-trash"></i> {{tr('delete_channel')}}</a>
                            
                            
                            
                            @endif
                            
                            @endif
                            
                            @if($channel->user_id != Auth::user()->id)
                            
                            @if (!$subscribe_status)
                            
                             <a class="fb st_video_upload_btn subscribe_btn" href="{{route('user.subscribe.channel', array('user_id'=>Auth::user()->id, 'channel_id'=>$channel->id))}}" style="color: #fff !important">{{tr('subscribe')}} &nbsp; {{$subscriberscnt}} </a>
                            
                            @else 
                            
                             <a class="fb st_video_upload_btn" href="{{route('user.unsubscribe.channel', array('subscribe_id'=>$subscribe_status))}}" onclick="return confirm('Are you sure want to Unsubscribe the channel?')">{{tr('un_subscribe')}} &nbsp; {{$subscriberscnt}}</a>
                            
                            @endif
                            @else
                            
                            @if($subscriberscnt > 0)
                            
                            <a class="st_video_upload_btn subscribe_btn" href="{{route('user.channel.subscribers', array('channel_id'=>$channel->id))}}" style="color: #fff !important"><i class="fa fa-users"></i>&nbsp;{{tr('subscribers')}} &nbsp; {{$subscriberscnt}}</a>
                            
                            @endif
                            
                            @endif
                            @endif
                    <?php /*?> <a class="fb" href="#">Facebook</a>
                     <a class="tw" href="#">Twitter</a>
                     <a class="gp" href="#">Subscribe <strong>1.4M</strong></a><?php */?>
                  </div>
               </div>
            </div>
            @if(Auth::check())
            @if($channel->user_id == Auth::user()->id)
            @if(Auth::user()->user_type)
            @if(Setting::get('broadcast_by_user') == 1 || (Auth::check() ? Auth::user()->is_master_user == 1 : 0))
                            
                    <div id="start_broadcast" class="modal fade" role="dialog">
                        <div class="modal-dialog">
            
                        <!-- Modal content-->
                        <div class="modal-content">
                            <div class="modal-header start_brocadcast_form">
                                
                                <h4 class="modal-title text-uppercase text-center">{{tr('start_broadcast')}}</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
            
                            <div class="modal-body body-modal">
            
                            <form method="post" action="{{route('user.live_video.broadcast')}}">
            
                                <input type="hidden" name="channel_id" value="{{$channel->id}}">
            
                                <input type="hidden" name="user_id" value="{{$channel->user_id}}">
            
                                <!-- Text input-->
            
                                <div class="form-group form-group1">
                                    <input type="text" class="form-control signup-form1" placeholder="{{tr('enter_title')}}" id="title" name="title" required="">
                                </div>
            
            
                                <div class="form-group radio-btn text-left" style="color:#666">
            
                                    <label class="control-label col-xs-4 col-sm-3 zero-padding" for="optradio">{{tr('payment')}}</label>
            
                                    <div class="col-xs-8 col-sm-8" >
            
                                        <label class="radio-inline width-100" for="reqType-1">
                                            <input type="radio" id="reqType-1" checked="checked" class="option-input radio" name="payment_status" onchange="return $('#price').hide();" value="0">{{tr('free')}}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" id="reqType-0" class="option-input radio" name="payment_status" onchange="return $('#price').show()" value="1">{{tr('paid')}}
                                        </label>
                                    </div>
                                
                                </div>
            
                                <div class="clearfix"></div>
            <div class="input-group mb-3"  style="display: none" id="price">
              <div class="input-group-prepend">
                <span class="input-group-text">$</span>
              </div>
              
              <input id="Amount" name="amount" type="number" placeholder="Amount" pattern="[0-9]{0,}" class="form-control signup-form1" onkeypress="return isCorrectKey(event)" onchange="if(this.value <=0){this.value='0'}" min="0" style="height:38px">
              <div class="input-group-append">
                <span class="input-group-text">.00</span>
              </div>
            </div>
                                <!-- ======amount===== -->
                                <?php /*?><div class="form-group form-group1" style="display: none" id="price">
                                     
                                     <span class="input-group-addon"   style="min-width:45px; line-height:35px; text-align:center; color:#666">sadasdadadsa$</span><input id="Amount" name="amount" type="number" placeholder="Amount" pattern="[0-9]{0,}" class="form-control signup-form1" onkeypress="return isCorrectKey(event)" onchange="if(this.value <=0){this.value='0'}" min="0" style="width:90%" >
                                </div><?php */?> 
                                
<script type="text/javascript">
function isCorrectKey(evt) {
var arr=['1','2','3','4','5','6','7','8','9','0'];
var charCode = (evt.which) ? evt.which : event.keyCode;
if ((String.fromCharCode(charCode) =='_'  && evt.shiftKey == true))
return false;
else if ((String.fromCharCode(charCode) =='_'  && evt.shiftKey == true) || (arr.indexOf( String.fromCharCode(charCode) ) > -1) )
return true;
else if ( charCode == 8 )
return true;
else
return false;
}


</script>
            
                                <div class="form-group form-group1">
                                    <textarea id="description" name="description" class="form-control signup-form1" rows="5"   placeholder="{{tr('description')}}"></textarea>
                                </div>
            
                            @if(Setting::get('broadcast_by_user') == 1 || Auth::user()->is_master_user == 1) 
                                <button class="btn btn-primary" type="submit" id="submitButton" name="submitButton">{{tr('broadcast')}}</button>
                            @else
            
                                <button class="btn btn-danger" type="button" onclick="return alert('Broadcast option is disabled by admin.');">{{tr('broadcast')}}</button>
            
                            @endif
            
                          </form>
            
                          </div>
            
                          <div class="clearfix"></div>
                        </div>
            
                      </div>
                    
                    </div>
            
            @endif
            @endif
            @endif
            @endif
            <div class="single-channel-nav">
               <nav class="navbar navbar-expand-lg navbar-light">
                  <a class="channel-brand" href="#">{{$channel->name}}</a>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     
                     <ul class="nav nav-tabs navbar-nav mr-auto nav-tabsyed" id="myTab" role="tablist">
                        
                        <li class="nav-item">
                            <a class="nav-link active" id="main-tab" data-toggle="tab" href="#main" role="tab" aria-controls="main" aria-selected="true">{{tr('home')}}</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="videos-tab" data-toggle="tab" href="#videos" role="tab" aria-controls="videos" aria-selected="false" onclick="$('#videos .video-card-image .img-fluid').css('height','auto')">{{tr('videos')}}</a>
                          </li>
                          
                          
                          @if(Setting::get('broadcast_by_user') == 1 || (Auth::check() ? Auth::user()->is_master_user == 1 : 0))
                          <li class="nav-item">
                            <a class="nav-link" id="livevideos-tab" data-toggle="tab" href="#livevideos" role="tab" aria-controls="livevideos" aria-selected="false">{{tr('live_videos')}}</a>
                          </li>
                          @endif
                          
                          
                         <li class="nav-item">
                            <a class="nav-link" id="about_video-tab" data-toggle="tab" href="#about_video" role="tab" aria-controls="about_video" aria-selected="false">{{tr('about_video')}}</a>
                          </li>
                          
                          @if(Auth::check())
                            @if($channel->user_id == Auth::user()->id)
                            <li class="nav-item" id="payment_managment_sec">
                            <a href="#payment_managment" class="nav-link" aria-controls="payment_managment" role="tab" data-toggle="tab">{{tr('payment_managment')}} ({{Setting::get('currency')}}{{getAmountBasedChannel($channel->id)}}) &nbsp;<?php /*?>({{Setting::get('currency')}} {{getAmountBasedChannel($channel->id)}})<?php */?> 
                            </a>
                            </li>
                             
            				@if($channel->user_id == Auth::user()->id)
            				@if(Auth::user()->user_type)
                             @if(Setting::get('broadcast_by_user') == 1 || Auth::user()->is_master_user == 1)
                            <li class="nav-item hidden-lg hidden-sm">
                                <a class="nav-link st_video_upload_btn" data-toggle="modal" data-target="#start_broadcast">
                                     
                                    {{tr('go_live')}}
                                </a> &nbsp;
                             </li>
                            @endif
                            @endif
                             @endif
                            
                             <li class="nav-item">
                            <a class="nav-link" href="#live_videos_billing"  aria-controls="live_videos_billing" role="tab" data-toggle="tab">{{tr('live_videos_billing')}}
                            </a>
                            </li>
                            
                             <li class="nav-item">
                            <a  href="{{route('user.user_subscriptions.index', ['channel_id' => $channel->id])}}"  class="nav-link yt-uix-button spf-link  yt-uix-sessionlink yt-uix-button-epic-nav-item yt-uix-button-size-default">
                            	{{tr('subscriptions')}}
                                </a>
                            </li>
                            @else
                            
                            <li class="nav-item">
                            <a class="nav-link" href="{{route('user.user_subscriptions.index', ['channel_id' => $channel->id, 'type' => 'subscribe'])}}" > {{tr('subscriptions')}}
                                </a>
                            </li>
                            
                            
                            
                            @endif
                            @endif
                          
                          
                          
                          
                     </ul>
                     <form class="form-inline my-2 my-lg-0">
                        <a class="btn btn-outline-danger btn-sm" type="button"> Subscribers <strong>{{$subscriberscnt}}</strong></a>
                     </form>
                  </div>
               </nav>
            </div>
            
             @include('notification.notify')
            
            <div class="container-fluid">
            
            
            
           
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                
               
               <div class="video-block section-padding">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                           <h6>{{tr('watch_to_next')}}</h6>
                        </div>
                     </div>
                    @if(count($trending_videos) > 0)
        
        			@foreach($trending_videos as $index => $trending_video)
                     <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card equalh">
                           <div class="video-card-image">
                              <a class="play-icon" href="{{$trending_video->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$trending_video->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$trending_video->video_image}}" alt=""></a>
                              @if($trending_video->ppv_amount > 0)
                                    @if(!$trending_video->ppv_status)
                                        <div class="amount">
                        
                                        {{tr('pay')}} - {{Setting::get('currency')}}{{$trending_video->ppv_amount}}
                        
                                        </div>
                                    @endif
                                @endif
                              
                              <div class="time">{{$trending_video->duration}}</div>
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 <a href="{{$trending_video->url}}">{{$trending_video->title}}</a>
                              </div>
                              <?php /*?><div class="video-page text-danger">
                                 Education  <a title="" data-placement="top" data-toggle="tooltip" href="#" data-original-title="Unverified"><i class="fas fa-frown text-danger"></i></a>
                              </div><?php */?>
                              <div class="video-view">
                                 {{$trending_video->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$trending_video->created_at}}
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     @endforeach
        
                    @else
                        <div class="col-xl-3 col-sm-6 mb-3">
                    		<img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
                        </div>
                    @endif
                     
                     
                     
                      
                  </div>
                   <?php /*?>@if(count($trending_videos) > 0)
                  <nav aria-label="Page navigation example">
                      <nav aria-label="Page navigation example ">
                     <?php echo $trending_videos->pagination; ?>
                    </nav> 
                  </nav>
                   @endif<?php */?>
               </div>
               
               
              </div><!-- #main tab -->
              
              
              <!-- -->
              <div class="tab-pane fade" id="videos" role="tabpanel" aria-labelledby="videos-tab">
              	<div class="video-block section-padding">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                           <h6>{{tr('videos')}}</h6>
                        </div>
                     </div>
                    @if(count($videos) > 0)
        
        			@foreach($videos as $index => $video)
                    
                    <div class="col-md-3  col-sm-5 col-xs-6   mb-3">
                        <div class="video-card equalh">
                           <div class="video-card-image">
                              <a class="play-icon" href="{{$video->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$video->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$video->video_image}}" alt=""></a>
                              @if($video->ppv_amount > 0)
                                    @if(!$video->ppv_status)
                                        <div class="amount">
                        
                                        {{tr('pay')}} - {{Setting::get('currency')}}{{$video->ppv_amount}}
                        
                                        </div>
                                    @endif
                                @endif
                              
                              <div class="time">{{$video->duration}}</div>
                           </div>
                           </div>
                      
                      </div>
                       <div class="col-md-9  col-sm-7 col-xs-6">
                       <div class="video-card-body" style="position:relative">
                          <div class="video-title">
                             <a href="{{$video->url}}">{{$video->title}}</a>
                          </div>
                          <?php /*?><div class="video-page text-danger">
                             Education  <a title="" data-placement="top" data-toggle="tooltip" href="#" data-original-title="Unverified"><i class="fas fa-frown text-danger"></i></a>
                          </div><?php */?>
                          <div class="video-view">
                             {{$video->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$video->created_at}}
                          </div>
                          
                           @if(Auth::check())
                            @if($channel->user_id == Auth::user()->id)
                    
                            @if($video->status)
                            <div class="cross-mark2" >
                                
                               
                    
                                <div class="btn-group show-on-hover">
                                 
                                 <div class="dropdown">
                                      <button class="video-menu dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <?php $total_amount = $video->amount + ppv_amount($video->video_tape_id); ?>
                                       
                                         @if(Setting::get('is_payper_view') == 1)
                                        <li><a data-toggle="modal" data-target="#pay-perview_{{$video->video_tape_id}}" class="dropdown-item">{{tr('pay_per_view')}}</a></li>
                                        @endif
                    
                                        @if($total_amount > 0) 
                                        <li><a data-toggle="modal" data-target="#earning_{{$video->video_tape_id}}" class="dropdown-item">{{tr('total_earning')}}</a></li>
                                        <!-- <li><a data-toggle="modal" data-target="#earning">{{tr('total_earning')}}</a></li> -->
                                        <li class="divider"></li>
                                        @endif
                                        
                                        <li><a title="edit" href="{{route('user.edit.video', $video->video_tape_id)}}" class="dropdown-item">{{tr('edit_video')}}</a></li>
                                        <li><a title="delete" onclick="return confirm('Are you sure?');" href="{{route('user.delete.video' , array('id' => $video->video_tape_id))}}" class="dropdown-item"> {{tr('delete_video')}}</a></li>
                                        <li>
                                            <a onclick="change_adstatus({{$video->ad_status}}, {{$video->video_tape_id}})" style="cursor: pointer;" id="ad_status_{{$video->video_tape_id}}" class="dropdown-item">@if($video->ad_status) {{tr('disable_ad')}} @else {{tr('enable_ad')}} @endif</a>
                    
                                        </li>
                                      </div>
                                    </div> 
                    
                    
                                    @if($total_amount > 0) 
                    
                                        <div class="modal fade modal-top" id="earning_{{$video->video_tape_id}}" role="dialog">
                                        <!-- <div class="modal fade modal-top" id="earning" role="dialog"> -->
                                            <div class="modal-dialog bg-img modal-sm" style="background-image: url({{asset('images/popup-back.jpg')}});">
                    
                                                <div class="modal-content earning-content">
                                                    <div class="modal-header text-center">
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        <h3 class="modal-title no-margin">{{tr('total_earnings')}}</h3>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <div class="amount-circle">
                                                            <h3 class="no-margin">${{$total_amount}}</h3>
                                                        </div>
                                                        <p>{{tr('total_views')}} - {{$video->watch_count}}</p>
                                                        <a href="{{route('user.redeems')}}">
                                                            <button class="btn btn-danger top">{{tr('view_redeem')}}</button>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                    
                                        @endif
                    
                                            <!-- ========modal pay per view======= -->
                                        <div id="pay-perview_{{$video->video_tape_id}}" class="modal fade" role="dialog">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form  action="{{route('user.save.video-payment', $video->video_tape_id)}}" method="POST">
                                                            <div class="modal-header">
                                                                
                                                                <h4 class="modal-title text-left" style="color: #000;">{{tr('pay_per_view')}}</h4><button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body pay-perview">
                                                               
                                                                    <h4 class="black-clr text-left">{{tr('type_of_user')}}</h4>
                                                                    <div>
                                                                        <label class="radio1">  <input id="radio1" type="radio" name="type_of_user"  value="{{NORMAL_USER}}" {{($video->type_of_user > 0) ? (($video->type_of_user == NORMAL_USER) ? 'checked' : '') : 'checked'}} required>
                                                                            <span class="outer"><span class="inner"></span></span>{{tr('normal_user')}}
                                                                        </label>
                                                                    </div>
                                                                    <div>
                                                                        <label class="radio1">   <input id="radio2" type="radio" name="type_of_user" value="{{PAID_USER}}" {{($video->type_of_user == PAID_USER) ? 'checked' : ''}} required>
                                                                        <span class="outer"><span class="inner"></span></span>{{tr('paid_user')}}
                                                                    </label>
                                                                </div>
                                                                <div>
                                                                    <label class="radio1">
                                                                        <input id="radio2" type="radio" name="type_of_user" value="{{BOTH_USERS}}" {{($video->type_of_user == BOTH_USERS) ? 'checked' : ''}} required>
                                                                        <span class="outer"><span class="inner"></span></span>{{tr('both_user')}}
                                                                    </label>
                                                                </div>
                    
                                                                <div class="clearfix"></div>
                    
                                                                <h4 class="black-clr text-left">{{tr('type_of_subscription')}}</h4>
                                                                <div>
                    
                                                                    <label class="radio1">
                                                                        <input id="radio2" type="radio" name="type_of_subscription" value="{{ONE_TIME_PAYMENT}}" {{($video->type_of_subscription > 0) ? (($video->type_of_subscription == ONE_TIME_PAYMENT) ? 'checked' : '') : 'checked'}} required>
                                                                        <span class="outer"><span class="inner"></span></span>{{tr('one_time_payment')}}
                                                                    </label>
                                                                </div>
                                                                <div>
                    
                                                                    {{{$video->type_of_subscription}}}
                                                                    <label class="radio1">
                                                                        <input id="radio2" type="radio" name="type_of_subscription" value="{{RECURRING_PAYMENT}}" {{($video->type_of_subscription == RECURRING_PAYMENT) ? 'checked' : ''}} required>
                                                                        <span class="outer"><span class="inner"></span></span>{{tr('recurring_payment')}}
                                                                    </label>
                                                                </div>
                    
                                                                <div class="clearfix"></div>
                    
                                                                <h4 class="black-clr text-left">{{tr('amount')}}</h4>
                                                                <div>
                                                                   <input type="number" required value="{{$video->ppv_amount}}" name="ppv_amount" class="form-control" id="amount" placeholder="{{tr('amount')}}" step="any" maxlength="6">
                                                              <!-- /input-group -->
                                                            
                                                                </div>
                    
                                                                    
                                                                
                                                            <div class="clearfix"></div>
                                                        </div>
                    
                                                         <div class="modal-footer border-0">
                                                            <div class="pull-left">
                                                                @if($video->ppv_amount > 0)
                                                                    <a class="btn btn-danger" href="{{route('user.remove_pay_per_view', $video->video_tape_id)}}">{{tr('remove_pay_per_view')}}</a>
                                                                @endif
                                                            </div>
                                                            <div class="pull-right">
                                                                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> -->
                                                                <button type="submit" class="btn btn-info">Submit</button>
                                                            </div>
                                                            <div class="clearfix"></div>
                                                          </div>
                                                      </form>
                                                </div>
                                            </div>
                                        </div>  
                                        <!-- ========modal ends======= -->  
                    
                                </div>                   
                                
                               
                            </div>
                            @else
                                <button class="btn btn-warning btn-sm">{{tr('video_compressing')}}</button>
                            @endif
                            @endif
                            @endif
                          
                          
                          <div class="description">
							<?php echo  $video->description?>
                        </div><!--end of description--> 
                    
                        <span class="stars">
                            <a><i @if($video->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($video->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($video->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($video->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                            <a><i @if($video->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                        </span> 
                          
                          
                          
                       </div>
                       
                       </div>
                           
                              
                         
                      <hr/>
                     
                     @endforeach
        			<span id="videos_list"></span>
        
                    <div id="video_loader" style="display: none;">
                    
                    <h1 class="text-center"><i class="fa fa-spinner fa-spin" style="color:#ff0000"></i></h1>
                    
                    </div>
                    
                    <div class="clearfix"></div>
                    
                    
                    <button class="pull-right btn btn-info mb-15" onclick="getVideos()" style="color: #fff">{{tr('view_more')}}</button>
                    
                    <div class="clearfix"></div>
                    @else
                        <div class="col-xl-3 col-sm-6 mb-3">
                    		<img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
                        </div>
                    @endif
                     
                     
                     
                      
                  </div>
                   <?php /*?>@if(count($trending_videos) > 0)
                  <nav aria-label="Page navigation example">
                      <nav aria-label="Page navigation example ">
                     <?php echo $trending_videos->pagination; ?>
                    </nav> 
                  </nav>
                   @endif<?php */?>
               </div>
              
              
              </div>
              <!-- #videos-tab -->
              
               @if(Setting::get('broadcast_by_user') == 1 || (Auth::check() ? Auth::user()->is_master_user == 1 : 0))
              <div class="tab-pane fade" id="livevideos" role="tabpanel" aria-labelledby="livevideos-tab">
              
              	 
              	<div class="video-block section-padding">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                           <h6>{{tr('live_videos')}}</h6>
                        </div>
                     </div>
                    @if(count($live_videos) > 0)
        
        			@foreach($live_videos as $index => $live_video)
                    
                    
                    <?php 
        				$userId = Auth::check() ? Auth::user()->id : '';

						$url = ($live_video->amount > 0) ? route('user.payment_url', array('id'=>$live_video->id, 'user_id'=>$userId)): route('user.live_video.start_broadcasting' , array('id'=>$live_video->unique_id,'c_id'=>$live_video->channel_id));
					?>
                    
                     <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card equalh">
                           <div class="video-card-image">
                              <a class="play-icon" href="{{$live_video->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$live_video->snapshot}}" alt=""></a>
                              @if($live_video->ppv_amount > 0)
                                    @if(!$live_video->ppv_status)
                                        <div class="amount">
                        
                                        {{tr('pay')}} - {{Setting::get('currency')}}{{$live_video->ppv_amount}}
                        
                                        </div>
                                    @endif
                                @endif
                              
                              <div class="time">{{$live_video->duration}}</div>
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 @if($live_video->amount > 0) 
                                <a data-toggle="modal" data-target="#paypal_{{$live_video->id}}" style="cursor: pointer;">
                                {{$live_video->title}}

                            	</a>
                            	@else
                        
                            	<a href="{{$url}}">
									{{$live_video->title}}
								</a>
                            	@endif

                                
                              </div>
                              <?php /*?><div class="video-page text-danger">
                                 Education   
                              </div><?php */?>
                              <div class="video-view">
                                 {{$live_video->viewers_cnt}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$live_video->created_at->diffForHumans()}}
                              </div>
                              
                              <div class="description">
                                <p>{{$live_video->description}}</p>
                            </div><!--end of description--> 
                              
                              
                           </div>
                        </div>
                     </div>
                     
                     @endforeach
        fsdfsdf
                    @else  
                     
                        <div class="col-xl-3 col-sm-6 mb-3">
                    		<img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
                        </div>
                    @endif
                     
                     
                     
                      
                  </div>
                   <?php /*?>@if(count($trending_videos) > 0)
                  <nav aria-label="Page navigation example">
                      <nav aria-label="Page navigation example ">
                     <?php echo $trending_videos->pagination; ?>
                    </nav> 
                  </nav>
                   @endif<?php */?>
               </div>
              
              
               
              
              </div>
              
              @endif
              
               <div class="tab-pane fade" id="about_video" role="tabpanel" aria-labelledby="about_video-tab">  
               
               <div class="video-block section-padding">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                           <h6>{{tr('about_video')}}</h6>
                        </div>
                     </div>
                      <div class="col-md-12">
                      <?php echo  $channel->description?>
                      </div>
                     
               </div>
               </div>
               
               
               
               </div>
               
               @if(Auth::check())
               @if($channel->user_id == Auth::user()->id)
               <div class="tab-pane fade" id="payment_managment" role="tabpanel" aria-labelledby="payment_managment-tab">
                    <div class="video-block section-padding">
                      <div class="row">
                         <div class="col-md-12">
                            <div class="main-title">
                               <h6>{{tr('payment_videos')}}</h6>
                            </div>
                         </div>
                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="ppv-dashboard">
                                <div class="ppv-dashboard-left">
                                    <img src="{{asset('images/dollar.png')}}" class="img-fluid">
                                </div>
                                <div class="ppv-dashboard-right">
                                    <p>{{tr('revenue')}}</p>
                                    <h2 class="">{{Setting::get('currency')}} {{getAmountBasedChannel($channel->id)}}</h2>
                                </div>
                            </div>
                        </div>
                          <div class="col-md-12">
                          
						  @if(  $payment_videos->count > 0)
        
                             
                            
                          @foreach($payment_videos->data as $i => $trending_video)
                            <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card equalh">
                           <div class="video-card-image">
                           	<a class="video-close" onclick="return confirm('Are you sure?');" href="{{route('user.delete.video' , array('id' => $video->video_tape_id))}}"><i class="fas fa-times-circle"></i></a>
                              <a class="play-icon" href="{{$trending_video->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$trending_video->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$trending_video->video_image}}" alt=""></a>
                              @if($trending_video->ppv_amount > 0)
                                    @if(!$trending_video->ppv_status)
                                        <div class="amount">
                        
                                        {{tr('pay')}} - {{Setting::get('currency')}}{{$trending_video->ppv_amount}}
                        
                                        </div>
                                    @endif
                                @endif
                              
                              <div class="time">{{$trending_video->duration}}</div>
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 <a href="{{$trending_video->url}}">{{$trending_video->title}}</a>
                              </div>
                               
                              <div class="video-view">
                                 {{$trending_video->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$trending_video->created_at}}
                              </div>
                              <span class="stars">
                                    <a><i @if($video->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                    <a><i @if($video->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                    <a><i @if($video->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                    <a><i @if($video->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                    <a><i @if($video->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></a>
                                </span> 
                              <div class="description">
                                    <?= $video->description?>
                                </div><!--end of description-->
                              
                           </div>
                        </div>
                     </div>
                     
                     <span id="payment_videos_list"></span>
                            
                    <div id="payment_video_loader" style="display: none;">
                    
                    <h1 class="text-center"><i class="fa fa-spinner fa-spin" style="color:#ff0000"></i></h1>
                    
                    </div>
                    
                    <div class="clearfix"></div>
                    
                    
                    <button class="pull-right btn btn-info mb-15" onclick="getPaymentVideos()" style="color: #fff">{{tr('view_more')}}</button>
                    
                    <div class="clearfix"></div>
                     
                     
                     @endforeach       
                            
                    @else
                            
                            <img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
                            
                            @endif
                          
                          </div>
                         
                   </div>
                   </div>
               
               </div>
               
              @if(Auth::check())
              <div class="tab-pane fade" id="live_videos_billing" role="tabpanel" aria-labelledby="live_videos_billing-tab"> 					<div class="video-block section-padding">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                           <h6>{{tr('live_history')}}</h6>
                        </div>
                     </div>
                    @if(count($live_video_history->data) > 0)
        
        			@foreach($live_video_history->data as $index => $trending_video)
                     <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card equalh">
                           <div class="video-card-image">
                              <a class="play-icon" href="{{$trending_video->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$trending_video->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$trending_video->video_image}}" alt=""></a>
                              @if($trending_video->ppv_amount > 0)
                                    @if(!$trending_video->ppv_status)
                                        <div class="amount">
                        
                                        {{tr('pay')}} - {{Setting::get('currency')}}{{$trending_video->ppv_amount}}
                        
                                        </div>
                                    @endif
                                @endif
                              
                              <div class="time">{{$trending_video->duration}}</div>
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 <a href="{{$trending_video->url}}">{{$trending_video->title}}</a>
                              </div>
                              <?php /*?><div class="video-page text-danger">
                                 Education  <a title="" data-placement="top" data-toggle="tooltip" href="#" data-original-title="Unverified"><i class="fas fa-frown text-danger"></i></a>
                              </div><?php */?>
                              <div class="video-view">
                                 {{$trending_video->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$trending_video->created_at}}
                              </div>
                           </div>
                        </div>
                     </div>
                    
                    
                    <span id="live_videos_list"></span>
        
                    <div id="live_video_loader" style="display: none;">
                            
                        <h1 class="text-center"><i class="fa fa-spinner fa-spin" style="color:#ff0000"></i></h1>

                    </div>

                    <div class="clearfix"></div>


                    <button class="pull-right st_video_upload_btn subscribe_btn" onclick="getLiveVideos()" style="color: #fff">{{tr('view_more')}}</button>

                    <div class="clearfix"></div>
                    
                     
                     @endforeach
        
                    @else
                        <div class="col-xl-3 col-sm-6 mb-3">
                    		<img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
                        </div>
                    @endif
                     
                     
                     
                      
                  </div>
                   <?php /*?>@if(count($trending_videos) > 0)
                  <nav aria-label="Page navigation example">
                      <nav aria-label="Page navigation example ">
                     <?php echo $trending_videos->pagination; ?>
                    </nav> 
                  </nav>
                   @endif<?php */?>
               </div>
              </div>
              @endif
               
               @endif
               @endif
               
               
               
            </div><!-- #myTabContent-->
             
             
            <?php /*?> 
             
             
                 
               
               
               
               
               
               
               
               

               <div class="video-block section-padding">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                           
                           <h6>Videos</h6>
                        </div>
                     </div>
                      
                      
                      
                      
                      
                      
                      
                      
                      
                      
                     <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card">
                           <div class="video-card-image">
                              <a class="play-icon" href="#"><i class="fas fa-play-circle"></i></a>
                              <a href="#"><img class="img-fluid" src="img/v3.png" alt=""></a>
                              <div class="time">3:50</div>
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 <a href="#">There are many variations of passages of Lorem</a>
                              </div>
                              <div class="video-page text-danger">
                                 Education  <a title="" data-placement="top" data-toggle="tooltip" href="#" data-original-title="Unverified"><i class="fas fa-frown text-danger"></i></a>
                              </div>
                              <div class="video-view">
                                 1.8M views &nbsp;<i class="fas fa-calendar-alt"></i> 11 Months ago
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card">
                           <div class="video-card-image">
                              <a class="play-icon" href="#"><i class="fas fa-play-circle"></i></a>
                              <a href="#"><img class="img-fluid" src="img/v4.png" alt=""></a>
                              <div class="time">3:50</div>
                           </div>
                           <div class="video-card-body">
                              <div class="video-title">
                                 <a href="#">There are many variations of passages of Lorem</a>
                              </div>
                              <div class="video-page text-success">
                                 Education  <a title="" data-placement="top" data-toggle="tooltip" href="#" data-original-title="Verified"><i class="fas fa-check-circle text-success"></i></a>
                              </div>
                              <div class="video-view">
                                 1.8M views &nbsp;<i class="fas fa-calendar-alt"></i> 11 Months ago
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <nav aria-label="Page navigation example">
                     <ul class="pagination justify-content-center pagination-sm mb-0">
                        <li class="page-item disabled">
                           <a tabindex="-1" href="#" class="page-link">Previous</a>
                        </li>
                        <li class="page-item active"><a href="#" class="page-link">1</a></li>
                        <li class="page-item"><a href="#" class="page-link">2</a></li>
                        <li class="page-item"><a href="#" class="page-link">3</a></li>
                        <li class="page-item">
                           <a href="#" class="page-link">Next</a>
                        </li>
                     </ul>
                  </nav>
               </div>
               
               
               <?php */?>
               
               
               
               
               
               
               
            </div>
            <!-- /.container-fluid -->
            <!-- Sticky Footer -->
             
         
      
	  















 

@endsection

@section('scripts')

<script>

    function change_adstatus(val, id) {

        var url = "{{route('user.ad_request')}}";

        $.ajax({
            url : url,
            method : "POST",
            data : {id : id , status : val},
            success : function(result) {
  
                if (result.success == true) {

                    if (result.status == 1) {

                        $("#ad_status_"+id).html("{{tr('disable_ad')}}");

                    } else {

                        $("#ad_status_"+id).html("{{tr('enable_ad')}}");
                    }
                    
                    alert("Ad Status Changed Successfully");
                }
            }

        });

    }


    var stopScroll = false;

    var searchLength = "{{count($videos)}}";

    var stopPaymentScroll = false;

    var searchPaymentLength = "{{$payment_videos->count}}";
    
    var stopLiveScroll = false;

    var searchLiveLength = @if(Auth::check()) "{{count($live_video_history->data)}}" @else 0 @endif;

    function getVideos() {
        
        if (searchLength > 0) {

            videos(searchLength);
			$('#videos .video-card-image .img-fluid').css('height','auto')

        }
    }

    function getPaymentVideos() {

        if (searchPaymentLength > 0) {

            payment_videos(searchPaymentLength);

        }
    }



    function getLiveVideos() {

        if (searchLiveLength > 0) {

            live_videos_history(searchLiveLength);

        }
    }

    function videos(cnt) {



        channel_id = "{{$channel->id}}";

        $.ajax({

            type : "post",

            url : "{{route('user.video.get_videos')}}",

            beforeSend : function () {

                $("#video_loader").fadeIn();
            },

            data : {skip : cnt, channel_id : channel_id},

            async : false,

            success : function (data) {

                $("#videos_list").append(data.view);

                if (data.length == 0) {

                    stopScroll = true;

                } else {

                    stopScroll = false;

                    // console.log(searchLength);

                    // console.log(data.length);

                    searchLength = parseInt(searchLength) + data.length;

                    // console.log("searchLength" +searchLength);

                }

            }, 

            complete : function() {

                $("#video_loader").fadeOut();

            },

            error : function (data) {


            },

        });

    }


    function payment_videos(cnt) {

        channel_id = "{{$channel->id}}";

        $.ajax({

            type : "post",

            url : "{{route('user.video.payment_mgmt_videos')}}",

            beforeSend : function () {

                $("#payment_video_loader").fadeIn();
            },

            data : {skip : cnt, channel_id : channel_id},

            async : false,

            success : function (data) {

                $("#payment_videos_list").append(data.view);

                if (data.length == 0) {

                    stopPaymentScroll = true;

                } else {

                    stopPaymentScroll = false;

                    // console.log(searchLength);

                    // console.log(data.length);

                    searchPaymentLength = parseInt(searchPaymentLength) + data.length;

                    // console.log("searchLength" +searchLength);

                }

            }, 

            complete : function() {

                $("#payment_video_loader").fadeOut();

            },

            error : function (data) {


            },

        });

    }

    @if(Auth::check())

    function live_videos_history(cnt) {

        channel_id = "{{$channel->id}}";

        $.ajax({

            type : "post",

            url : "{{route('user.live.video.mgmt')}}",

            beforeSend : function () {

                $("#live_video_loader").fadeIn();
            },

            data : {skip : cnt, channel_id : channel_id, id : "{{Auth::user()->id}}", token : "{{Auth::user()->token}}"},

            async : false,

            success : function (data) {

                $("#live_videos_list").append(data.view);

                if (data.length == 0) {

                    stopLiveScroll = true;

                } else {

                    stopLiveScroll = false;

                    // console.log(searchLength);

                    // console.log(data.length);

                    searchLiveLength = parseInt(searchLiveLength) + data.length;

                    // console.log("searchLength" +searchLength);

                }

            }, 

            complete : function() {

                $("#live_video_loader").fadeOut();

            },

            error : function (data) {


            },

        });

    }

    @endif
</script>
<style>
@media (max-width: 575.98px) {
	 #bottom-phone-containermain{display:block}
	 #wrapper #content-wrapper{ margin-bottom:50px}
	 .video-card-image .img-fluid.placeholder[style]{height:160px !important}
	 .video-card  { max-width:260px !important; margin:0px auto}
 }

</style>
@endsection