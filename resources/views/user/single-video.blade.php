@extends('layouts.user')
@section('meta_tags')
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{$video->title}}" />
<meta property="og:description" content="<?= $video->title ?>" />
<meta property="og:url" content="" />
<meta property="og:site_name" content="@if(Setting::get('site_name')) {{Setting::get('site_name') }} @else {{tr('site_name')}} @endif" />
<meta property="og:image" content="{{$video->default_image}}" />
<meta name="twitter:card" content="summary"/>
<meta name="twitter:description" content="<?= $video->title ?>"/>
<meta name="twitter:title" content="{{$video->title}}"/>
<meta name="twitter:image:src" content="{{$video->default_image}}"/>
@endsection
@section('styles')
<link rel="stylesheet" href="{{asset('assets/css/star-rating.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/toast.style.css')}}">
<style type="text/css">
   .sub-comhead .rating-md {
   font-size: 11px;
   }
   .thumb-class {
   cursor:pointer;
   text-decoration:none;
   }
   .common-streamtube {
   min-height: 0px !important;
   }
   textarea[name=comments] {
   resize: none;
   }
   #timings {
   padding: 5px;
   }
   .ad_progress {
   position: absolute;
   bottom: 0px;
   width: 100%;
   opacity: 0.8;
   background: #000;
   color: #fff;
   font-size: 12px;
   }
   .progress-bar-div {
   width: 100%;
   height: 5px;
   background: #e0e0e0;
   /*padding: 3px;*/
   border-radius: 3px;
   box-shadow: inset 0 1px 3px rgba(0, 0, 0, .2);
   }
   .progress-bar-fill-div {
   display: block;
   height: 5px;
   background: #cc181e;
   border-radius: 3px;
   /*transition: width 250ms ease-in-out;*/
   /*transition : width 10s ease-in-out;*/
   }
   th {
   border-top: none;
   }
</style>
@endsection
@section('content')















 
               <div class="video-block section-padding">
                @include('notification.notify')
                  <div class="row">
                     <div class="col-md-8">
                        <div class="single-video-left  play-video">
                          
                   				 @include('user.videos.streaming')
                          
                           <div class="single-video-title box mb-3">
                              <h2><a href="#">{{$video->title}}</a></h2>
                            
                            
                              <div class="mb-0" style="float:left"><i class="fas fa-eye"></i> {{number_format_short($video->watch_count)}} {{tr('views')}}</div>
                              
                             &nbsp;&nbsp;&nbsp; <small class="rating no-margin mt-5">
                                             <span class="rating1"><i @if($video->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                             <span class="rating1"><i @if($video->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                             <span class="rating1"><i @if($video->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                             <span class="rating1"><i @if($video->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                             <span class="rating1"><i @if($video->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                          </small>
                              
                            <style>
							.mylist {
    line-height: 2em;
	display:inline-block
    float: right;
    padding: 0;
}.mylist button {
    font-size: 13px;
    border: none;
    padding: 1px 0 1px 0px;
    background-color: transparent;
    color: #999;
	display:inline-block
}
.thumb-class{ margin-left:10px; font-size:}
							</style>  
                              
                              <div class="pull-right relative" style=" float:right">
                                       @if (Auth::check())
                                       <a class="thumb-class" onclick="likeVideo({{$video->video_tape_id}})">
                                       <i class="fas fa-thumbs-up"></i>&nbsp;<span id="like_count">{{number_format_short($like_count)}}</span></a>&nbsp;&nbsp;&nbsp;
                                       <a class="thumb-class" onclick="dislikeVideo({{$video->video_tape_id}})">
                                       <i class="fas fa-thumbs-down"></i>
                                       &nbsp;<span id="dislike_count">{{number_format_short($dislike_count)}}</span></a>
                                       @else 
                                       <a class="thumb-class" data-toggle="modal" data-target="#login_error">
                                       <i class="fas fa-thumbs-up"></i>&nbsp;<span>{{number_format_short($like_count)}}</span></a>&nbsp;&nbsp;&nbsp;
                                       <a class="thumb-class" data-toggle="modal" data-target="#login_error">
                                       <i class="fas fa-thumbs-down"></i>
                                       &nbsp;<span>{{number_format_short($dislike_count)}}</span></a>
                                       @endif
                                       <a  class="share-new thumb-class" data-toggle="modal" data-target="#popup1">
                                         <i class="fas fa-share-alt"></i>&nbsp;Share
                                          <!--  <p class="hidden-xs">share</p> -->
                                       </a>

                                       <!-- wishlist added by @ranjitha -->
                                       <!-- <a class="heart" style="background-image:url( '{{asset('images/web_heart_animation.png')}}');"></a> -->
                                        <!-- wishlist added by @ranjitha -->

                                       <!-- <div class="wishlist_form"> 'color' : '#b31217' -->
                                       <form name="add_to_wishlist" method="post" id="add_to_wishlist" action="{{route('user.add.wishlist')}}" class="add-wishlist" style="display:inline-block">
                                          @if(Auth::check())
                                          
                                          <input type="hidden" value="{{$video->video_tape_id}}" name="video_tape_id">
                                          
                                          @if(count($wishlist_status) == 1 && $wishlist_status)
                                          
                                              
                                              <input type="hidden" id="status" value="0" name="status">
                                              
                                              <input type="hidden" id="wishlist_id" value="{{$wishlist_status->id}}" name="wishlist_id">
                                          
                                              @if($flaggedVideo == '')
                                              <span class="mylist thumb-class">
                                              <button  type="submit" id="added_wishlist" data-toggle="tooltip" title="{{tr('added_wishlist')}}" class="thumb-class">
                                              <span class="added_to_wishlist" id="check_id">
                                             	<i class="fas fa-heart" style="color: #b31217"></i>
                                              </span>
                                              
                                              <?php /*?><span class="wishlist_heart_remove">
                                              <i class="fas fa-heart"></i>
                                              </span><?php */?>
                                              </button> 
                                              </span>
                                              @endif
                                          
                                          @else
                                          
                                              <input type="hidden" id="status" value="1" name="status">
                                              
                                              <input type="hidden" id="wishlist_id" value="" name="wishlist_id">
                                              @if($flaggedVideo == '')
                                                      <span class="mylist thumb-class">
                                                      <button type="submit" id="added_wishlist" data-toggle="tooltip" title="{{tr('add_to_wishlist')}}" class="thumb-class">
                                                      <span class="add_to_wishlist" id="check_id">
                                                      <i class="fa fa-heart"></i>
                                                      </span>
                                                      
                                                      <?php /*?><span class="wishlist_heart">
                                                      <i class="fa fa-heart"></i>
                                                      </span><?php */?>
                                                      </button> 
                                                      </span>
                                              @endif
                                          @endif
                                          
                                          
                                          
                                          @endif
                                          
                                          </form>
                                       <!-- </div>    -->
                                    </div>
                              
                             
                              <div style="clear:both"></div>
                              
                              
                              
                              
                              
                              
                           </div>
                           <div class="single-video-author box mb-3">
                              <div class="float-right"><a class="btn btn-primary"   href="{{route('user.channel.subscribers', array('channel_id'=>$video->channel_id))}}" style="background: rgb(229, 45, 39) !important"><i class="fa fa-users"></i>&nbsp; {{tr('subscribers')}} - {{$subscriberscnt}}</a>
                              <?php /*?><button class="btn btn btn-outline-danger" type="button"><i class="fas fa-bell"></i></button><?php */?></div>
                              <img class="img-fluid" src="{{$video->channel_picture}}" alt="">
                              <p><a href="{{route('user.channel',$video->channel_id)}}"><strong>{{$video->channel_name}}</strong></a> <?php /*?><span title="" data-placement="top" data-toggle="tooltip" data-original-title="Verified"><i class="fas fa-check-circle text-success"></i></span><?php */?></p>
                            <small>&nbsp;</small><?php /*?>{{$video->created_at}}<?php */?><?php /*?> <small>Published on Aug 10, 2018</small><?php */?>
                           </div>
                           <div class="single-video-info-content box mb-3 relative">
                              <?php /*?><h6>Cast:</h6>
                              <p>Nathan Drake , Victor Sullivan , Sam Drake , Elena Fisher</p><?php */?>
                              <h6>Category :</h6>
                              <p><a href="{{route('user.categories.view', $video->category_unique_id)}}" target="_blank" class="category-name blue-link">{{$video->category_name}}</a></p>
                              <h6>About :</h6>
                              <p><?php echo  $video->description;?></p>
                              @if(count($tags) > 0)
                              <h6>Tags :</h6>

                              <p class="tags mb-0">
                                <?php 
                                    $tags_list = array();
										foreach($tags as $i => $tag) {
																						
										$tags_list[] = '<span><a href="'.route('user.tags.videos', array('id'=>$tag->tag_id)).'" target="_blank" class="category-name blue-link">'.$tag->tag_name.'</span></a>';
										
										}
                                         ?>
                                        <?= $tags_list ? implode(', ', $tags_list) : '' ?>
                                
                                 
                              </p>
                              @endif
                           </div>
                           <?php   //flag sections?>  
                                 
                                 
                                 @if(Setting::get('is_spam'))
                                 @if (!$flaggedVideo)
                                 <div class="more-content" style="display: none;" id="report_video_form">
                                    <form name="report_video" method="post" id="report_video" action="{{route('user.add.spam_video')}}">
                                       <b>{{tr('report_this_video')}}</b>
                                       <br>
                                       <!-- @foreach($report_video as $report) 
                                       <div class="report_list">
                                          <input type="radio" name="reason" value="{{$report->value}}" required> {{$report->value}}
                                       </div>
                                       @endforeach -->

                                       @foreach($report_video as $report) 
                                       <div class="report_list">
                                          <label class="radio1">
                                             <input id="radio1" type="radio" name="reason" checked="" value="{{$report->value}}" required>
                                             <span class="outer"><span class="inner"></span></span>{{$report->value}}
                                          </label>
                                       </div>
                                       <!-- <div class="clearfix"></div> -->
                                       @endforeach

                                       <input type="hidden" name="video_tape_id" value="{{$video->video_tape_id}}" />
                                       <p class="help-block"><small>If you report this video, you won't see again the same video in anywhere in your account except "Spam Videos". If you want to continue to report this video as same. Click continue and proceed the same.</small></p>
                                       <div class="pull-right">
                                          <button class="btn btn-info btn-sm">{{tr('submit')}}</button>
                                       </div>
                                       <div class="clearfix"></div>
                                    </form>
                                 </div>
                                 @endif
                                 @endif
                                 <div class="modal fade" id="report-form" role="dialog">
                                    <div class="modal-dialog">
                                       <!-- Modal content-->
                                       <div class="modal-content">
                                          <div class="modal-header">
                                             <button type="button" class="close" data-dismiss="modal">&times;</button>
                                             <h4 class="modal-title">{{tr('report_this_video')}}</h4>
                                          </div>
                                          <div class="modal-body">
                                             @if(Setting::get('is_spam'))
                                             @if (!$flaggedVideo)
                                             <div class="more-content" id="report_video_form">
                                                <form name="report_video" method="post" id="report_video" action="{{route('user.add.spam_video')}}">
                                                   <!--  <b>Report this Video ?</b>
                                                      <br> -->
                                                  <!--  @foreach($report_video as $report) 
                                                   <div class="report_list">
                                                      <input type="radio" name="reason" value="{{$report->value}}" required> {{$report->value}}
                                                   </div>
                                                   @endforeach
 -->
                                                   @foreach($report_video as $report)  
                                                   <div class="report_list">
                                                      <label class="radio1">
                                                         <input id="radio1" type="radio" name="reason" checked="" value="{{$report->value}}" required>
                                                         <span class="outer"><span class="inner"></span></span>{{$report->value}}
                                                      </label>
                                                   </div>
                                                   <div class="clearfix"></div>
                                                   @endforeach

                                                   <input type="hidden" name="video_tape_id" value="{{$video->video_tape_id}}" />
                                                   <p class="help-block"><small>{{tr('single_video_content')}}</small></p>
                                                   <div class="pull-right">
                                                      <button class="btn btn-info btn-sm">{{tr('submit')}}</button>
                                                   </div>
                                                   <div class="clearfix"></div>
                                                </form>
                                             </div>
                                             @endif
                                             @endif
                                          </div>
                                       </div>
                                       <!-- modal content ends -->
                                    </div>
                                 </div>
                                 <div class="modal fade" id="login_error" role="dialog">
                                    <div class="modal-dialog modal-sm">
                                       <!-- Modal content-->
                                       <div class="modal-content">
                                          <div class="modal-header">
                                             <button type="button" class="close" data-dismiss="modal">&times;</button>
                                             <h4 class="modal-title">{{tr('authentication_error')}}</h4>
                                          </div>
                                          <div class="modal-body">
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   {{tr('login_notes')}}   
                                                   <div class="clearfix"></div>
                                                   <br>
                                                   <div class="text-center">
                                                      <a href="{{route('user.login.form')}}"><button class="btn btn-sm btn-danger">{{tr('login')}}</button></a>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- modal content ends -->
                                    </div>
                                 </div>
                             
                             
                           
                           <!-- Comments ---------------------------->
                           @if(count($comments) > 0) 
                           <div class="single-video-info-content box mb-3 relative">
                           
                              <h3 class="mb-15"><span class="c-380" id="comment_count">{{count($comments)}}</span>&nbsp;{{tr('comments')}}</h3>
                              
                              
                              @if(Auth::check())
                              @if(Auth::user()->id != $video->channel_created_by)
                              <div class="image-form">
                                 <div class="comment-box1">
                                    <div class="com-image">
                                       <img style="width:50px;height:50px; border-radius:25px;object-fit: cover;object-position: center;" src="{{Auth::user()->picture}}">                                    
                                    </div>
                                    <!--end od com-image-->
                                    <div id="comment_form">
                                       <div>
                                          <form method="post" id="comment_sent" name="comment_sent" action="{{route('user.add.comment')}}">
                                             <input type="hidden" value="{{$video->video_tape_id}}" name="video_tape_id">
                                             @if($comment_rating_status)
                                             <input id="rating_system" name="ratings" type="number" class="rating comment_rating" min="1" max="5" step="1">
                                             @endif
                                             <textarea rows="10" id="comment" name="comments" placeholder="{{tr('add_comment_msg')}}"></textarea>
                                             <p class="underline"></p>
                                             <button class="btn pull-right btn-sm btn-info btn-lg top-btn-space" type="submit" id="comment_btn">{{tr('comment')}}</button>
                                             <div class="clearfix"></div>
                                          </form>
                                       </div>
                                    </div>
                                    <!--end of comment-form-->
                                 </div>
                              </div>
                              @endif
                              @endif
                              
                              
                           
                           @if(count($comments) > 0)
                              <div class="feed-comment">
                                 <span id="new-comment"></span>
                                 @foreach($comments as $c =>  $comment)
                                 <div class="display-com">
                                    <div class="com-image">
                                       <img style="width:50px;height:50px; border-radius:25px;object-fit: cover;object-position: center;" src="{{$comment->picture}}">                                    
                                    </div>
                                    <!--end od com-image-->
                                    <div class="display-comhead">
                                       <span class="sub-comhead">
                                          <a>
                                             <h5 style="float:left">{{$comment->username}}</h5>
                                          </a>
                                          <a class="text-none">
                                             <p>{{$comment->diff_human_time}}</p>
                                          </a>
                                          <p><input id="view_rating" name="rating" type="number" class="rating view_rating" min="1" max="5" step="1" value="{{$comment->rating}}"></p>
                                          <p class="com-para">{{$comment->comment}}</p>
                                       </span>
                                    </div>
                                    <!--display-comhead-->                                        
                                 </div>
                                 <!--display-com-->
                                 @endforeach
                              </div>
                              @else
                              <div class="feed-comment">
                                 <span id="new-comment"></span>
                              </div>
                              <!-- <p>{{tr('no_comments')}}</p> -->
                              @endif
                           
                           </div>
                           @endif
                           
                           
                        </div>
                    </div>
                     <div class="col-md-4">
                        <div class="single-video-right">
                           <div class="row">
                              <div class="col-md-12">
                                 <div class="adblock">
                                    <div class="img">
                                       Google AdSense<br>
                                       336 x 280
                                    </div>
                                 </div>
                                 <div class="main-title">
                                   <?php /*?> <div class="btn-group float-right right-action">
                                       <a href="#" class="right-action-link text-gray" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                       Sort by <i class="fa fa-caret-down" aria-hidden="true"></i>
                                       </a>
                                       <div class="dropdown-menu dropdown-menu-right">
                                          <a class="dropdown-item" href="#"><i class="fas fa-fw fa-star"></i> &nbsp; Top Rated</a>
                                          <a class="dropdown-item" href="#"><i class="fas fa-fw fa-signal"></i> &nbsp; Viewed</a>
                                          <a class="dropdown-item" href="#"><i class="fas fa-fw fa-times-circle"></i> &nbsp; Close</a>
                                       </div>
                                    </div><?php */?>
                                    <h6>{{tr('suggestions')}}</h6>
                                 </div>
                              </div>
                              <div class="col-md-12">
                               @if(count($suggestions->items) > 0)
                        		@foreach($suggestions->items as $suggestion)
                                 <div class="video-card video-card-list">
                                    <div class="video-card-image">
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
                                    <?php /*?>
                                       <div class="btn-group float-right right-action">
                                          <a href="#" class="right-action-link text-gray" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                          </a>
                                          <div class="dropdown-menu dropdown-menu-right">
                                             <a class="dropdown-item" href="#"><i class="fas fa-fw fa-star"></i> &nbsp; Top Rated</a>
                                             <a class="dropdown-item" href="#"><i class="fas fa-fw fa-signal"></i> &nbsp; Viewed</a>
                                             <a class="dropdown-item" href="#"><i class="fas fa-fw fa-times-circle"></i> &nbsp; Close</a>
                                          </div>
                                       </div>
                                       
                                       <?php */?>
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
                                  
                                  
                                  
                                  
                                  
                                 <div class="adblock mt-0">
                                    <div class="img">
                                       Google AdSense<br>
                                       336 x 280
                                    </div>
                                 </div>
                                  
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
             
            























 
<?php
   $ads_timing = $video_timings = array();
   
   if(count($ads) > 0 && $ads != null) {
   
       foreach ($ads->between_ad as $key => $obj) {
   
           $video_timings[] = $obj->video_time;
   
           $ads_timing[] = $obj->ad_time;
   
       }
   }
   
   ?>
<div class="modal modal-top1"  role="dialog" id="popup1">
   <div class="modal-dialog modal-sm">
      <div class="modal-content">
         <div>
            <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal">&times;</button>
               <h4 class="modal-title share-title">{{tr('share')}}</h4>
            </div>
            <div class="modal-body">
               <div>
                  <a class="share-fb btn btn-primary btn-sm" target="_blank" href="http://www.facebook.com/sharer.php?u={{route('user.single',$video->video_tape_id)}}">
                  <i class="fa fa-facebook"></i>
                  </a>
                  <a class="share-twitter btn btn-info btn-sm" style="margin-left: 8px;" target="_blank" href="http://twitter.com/share?text={{$video->title}}...&url={{route('user.single',$video->video_tape_id)}}">
                  <i class="fa fa-twitter"></i>
                  </a> 
                  <input name="embed_link" class="form-control" id="embed_link" type="hidden" value="{{$embed_link}}">
                  <a class="btn btn-sm btn-success" data-toggle="modal" data-target="#copy-embed" style="margin-left: 8px; margin-top: -1px;" title="{{tr('copy_embedded_link')}}" id="copy-embed1">
                  <i class="fa fa-link"></i>
                  </a>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="modal fade modal-top" id="copy-embed" role="dialog">
   <div class="modal-dialog modal-lg">
      <div class="modal-content content-modal">
         <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-7 col-lg-7 modal-bg-img zero-padding hidden-xs" style="background-image: url({{$video->default_image ? $video->default_image : asset('images/landing-9.png')}});">
               <h4 class="video-title1">{{$video->title}}</h4>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-5 col-lg-5 right-space">
               <div class="copy-embed">
                  <div class="modal-header">
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                     <h4 class="modal-title hidden-xs">{{tr('embed_video')}}</h4>
                     <h4 class="modal-title visible-xs">{{$video->title}}</h4>
                  </div>
                  <div class="modal-body">
                     <form onsubmit="return false;">
                        <div class="form-group">
                           <textarea class="form-control" rows="5" id="embed_link_url" readonly>{{$embed_link}}</textarea>
                           <p class="underline1"></p>
                        </div>
                     </form>
                  </div>
                  <div class="modal-footer">
                     <button class="btn btn-primary pull-right " onclick="copyTextToClipboard();" >{{tr('copy')}}</button>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript" src="{{asset('assets/js/star-rating.js')}}"></script>
<script type="text/javascript" src="{{asset('assets/js/toast.script.js')}}"></script>
<script src="{{asset('jwplayer/jwplayer.js')}}"></script>
<!-- wishlist animation -->
<script type="text/javascript">
   jQuery(document).ready(function(){
   	jQuery(".heart").on('click touchstart', function(){
   	  jQuery(this).toggleClass('is_animating');
   	});
   
   	jQuery(".heart").on('animationend', function(){
   	  jQuery(this).toggleClass('is_animating');
   	});
   });
</script>
<!-- wishlist animation -->
<script type="text/javascript">
   jwplayer.key="{{Setting::get('JWPLAYER_KEY')}}";
   
   jQuery(document).ready(function(){
       jQuery('.video-y-menu').addClass('hidden');
   }); 
   
   function showReportForm() {
   
       var divId = document.getElementById('report_video_form').style.display;
   
       if (divId == 'none') {
   
           $('#report_video_form').show(500);
   
       } else {
   
           $('#report_video_form').hide(500);
   
       }
   
   }
   
   $('.view_rating').rating({disabled: true, showClear: false});
   
   $('.comment_rating').rating({showClear: false});
   
   $(document).on('ready', function() {
       $("#copy-embed1").on( "click", function() {
           $('#popup1').modal('hide'); 
       });
   });
   
   
   jQuery(document).ready(function(){ 
   
       // Opera 8.0+
       var isOpera = (!!window.opr && !!opr.addons) || !!window.opera || navigator.userAgent.indexOf(' OPR/') >= 0;
       // Firefox 1.0+
       var isFirefox = typeof InstallTrigger !== 'undefined';
       // At least Safari 3+: "[object HTMLElementConstructor]"
       var isSafari = Object.prototype.toString.call(window.HTMLElement).indexOf('Constructor') > 0;
       // Internet Explorer 6-11
       var isIE = /*@cc_on!@*/false || !!document.documentMode;
       // Edge 20+
       var isEdge = !isIE && !!window.StyleMedia;
       // Chrome 1+
       var isChrome = !!window.chrome && !!window.chrome.webstore;
       // Blink engine detection
       var isBlink = (isChrome || isOpera) && !!window.CSS;
   
   
       //hang on event of form with id=myform
       jQuery("form[name='add_to_wishlist']").submit(function(e) {
   
           //prevent Default functionality
           e.preventDefault();
   
           //get the action-url of the form
           var actionurl = e.currentTarget.action;
   
           //do your own request an handle the results
           jQuery.ajax({
               url: actionurl,
               type: 'post',
               dataType: 'json',
               data: jQuery("#add_to_wishlist").serialize(),
               success: function(data) {
                   if(data.success == true) {
   
                       jQuery("#added_wishlist").html("");
   
                       /*var display_style = document.getElementById('check_id').style.display;
   
                       alert(display_style);*/
   
                       if(data.status == 1) {
   
                           jQuery('#status').val("0");
   
                           jQuery('#wishlist_id').val(data.wishlist_id); 
                           jQuery("#added_wishlist").css({'font-family':'arial','background-color':'transparent','color' : '#b31217'});
   
                           if (jQuery(window).width() > 640) {
                           var append = '<i class="fa fa-heart">';
                           // var append = '<i class="fa fa-times-circle">&nbsp;&nbsp;{{tr('wishlist')}}';
                           } else {
                           var append = '<i class="fa fa-heart">';
                           }
                           jQuery("#added_wishlist").append(append);
   
                       } else {
   
                           jQuery('#status').val("1");
                           jQuery('#wishlist_id').val("");
                           jQuery("#added_wishlist").css({'font-family':'arial','background':'','color' : ''});
                           if (jQuery(window).width() > 640) {
                           var append = '<i class="fa fa-heart">';
                           // var append = '<i class="fa fa-plus-circle">&nbsp;&nbsp;{{tr('wishlist')}}';
                           } else {
                           var append = '<i class="fa fa-heart">';
                           }
   
                           jQuery("#added_wishlist").append(append);
   
                       }
   
                   } else {
   
                       // console.log('Wrong...!');
   
                   }
               }
           });
   
       });
   
       $('#comment').keydown(function(event) {
           if (event.keyCode == 13) {
               $(this.form).submit()
               return false;
           }
       }).focus(function(){
           if(this.value == "Write your comment here..."){
               this.value = "";
           }
       }).blur(function(){
           if(this.value==""){
               this.value = "";
           }
       });
   
       jQuery("form[name='comment_sent']").submit(function(e) {
   
           //prevent Default functionality
           e.preventDefault();
   
   
           //get the action-url of the form
           var actionurl = e.currentTarget.action;
   
           var form_data = $.trim(jQuery("#comment").val());
   
           if(form_data) {
   
               $("#comment_btn").html("Sending...");
   
               $("#comment_btn").attr('disabled', true);
   
   
               //do your own request an handle the results
               jQuery.ajax({
                   url: actionurl,
                   type: 'post',
                   dataType: 'json',
                   data: jQuery("#comment_sent").serialize(),
                   success: function(data) {
   
                       $("#comment_btn").html("Comment");
   
                       $("#comment_btn").attr('disabled', false);
   
                       if(data.success == true) {
   
                           @if(Auth::check())
                               jQuery('#comment').val("");
                               jQuery('#no_comment').hide();
                               var comment_count = 0;
                               var count = 0;
                               comment_count = jQuery('#comment_count').text();
                               var count = parseInt(comment_count) + 1;
                               jQuery('#comment_count').text(count);
                               jQuery('#video_comment_count').text(count);
   
                               // var stars = 0;
   
                               var first_star = data.comment.rating >= 1 ? "color:#ff0000" : "";
   
                               var second_star = data.comment.rating >= 2 ? "color:#ff0000" : "";
   
                               var third_star = data.comment.rating >= 3 ? "color:#ff0000" : "";
   
                               var fourth_star = data.comment.rating >= 4 ? "color:#ff0000" : "";
   
                               var fifth_star = data.comment.rating >= 5 ? "color:#ff0000" : "";
   
                               var stars = '<span class="stars">'+
                               '<a><i style="'+first_star+'" class="fa fa-star-o comment-stars" aria-hidden="true"></i></a>'+
                               '<a><i style="'+second_star+'" class="fa fa-star-o comment-stars" aria-hidden="true"></i></a>'+
                               '<a><i style="'+third_star+'" class="fa fa-star-o comment-stars" aria-hidden="true"></i></a>'+
                               '<a><i style="'+fourth_star+'" class="fa fa-star-o comment-stars" aria-hidden="true"></i></a>'+
                               '<a><i style="'+fifth_star+'" class="fa fa-star-o comment-stars" aria-hidden="true"></i></a></span>';   
   
                               /**
                               <p><input id="view_rating" name="rating" type="number" class="rating view_rating" min="1" max="5" step="1" value="'+data.comment.rating+'"></p>
                               **/
   
                               if (data.comment.rating > 1) {
   
                               $('.comment_rating').rating('clear');
   
                               window.location.reload();
   
                               }
   
                               jQuery('#new-comment').prepend('<div class="display-com"><div class="com-image"><img style="width:48px;height:48px;  border-radius:24px;" src="{{Auth::user()->picture}}"></div><div class="display-comhead"><span class="sub-comhead"><a><h5 style="float:left">{{Auth::user()->name}}</h5></a><a><p>'+data.date+'</p></a><p>'+stars+'</p><p class="com-para">'+data.comment.comment+'</p></span></div></div>');
                           @endif
                       } else {
                           // console.log('Wrong...!');
                       }
                   }
               });
           } else {
   
               alert("Please fill the comment field");
   
               return false;
   
           }
   
       });
   
       var playerInstance = jwplayer("main-video-player");  
   
   
       var path = [];
   
       @if($videoStreamUrl) 
   
           path.push({file : "{{$videoStreamUrl}}", label : "Original"});
   
           path.push({file : "{{$video->video}}", label : "Original"});
   
       @else
   
           if(jQuery.browser.mobile) {
   
               $('#mainVideo').show();
   
               // console.log('You are using a mobile device!');
   
               path.push({file : "{{$hls_video}}", label : "Original"});
   
           } else {
   
           	@if(count($videoPath) > 0 && $videoPath != '')
   
               @foreach( $videoPath as $path)
   
                   path.push({file : "{{$path->file}}", label : "{{$path->label}}"});
   
               @endforeach
   
               @endif
   
           }
   
       @endif
   
       var pre_ad_status = 1;
   
       var post_ad_status = 1;
   
       var between_ad_status = 0;
   
       var OnPlayStatus = 0;
   
       playerInstance.setup({
   
           sources: path,
           image: "{{$video->default_image}}",
           width: "100%",
           aspectratio: "16:9",
           primary: "flash",
           controls : true,
           "controlbar.idlehide" : false,
           controlBarMode:'floating',
           "controls": {
           "enableFullscreen": false,
           "enablePlay": false,
           "enablePause": false,
           "enableMute": true,
           "enableVolume": true
           },
           autostart : true,
           "sharing": {
            "sites": ["facebook","twitter"]
           },
           events : {
   
               onReady : function(event) {
   
                   console.log("onready");
   
               },
   
               onTime:function(event) {
   
                   // Between Ad Play
   
                   var video_time = Math.round(playerInstance.getPosition());
   
                   @if($ads)
   
                       @if(count($ads->between_ad) > 0)
   
                           @foreach($ads->between_ad as $i => $obj) 
   
                               var video_timing = "{{$obj->video_time}}";
   
                               // console.log("Video Timing "+video_timing);
   
                               var a = video_timing.split(':'); // split it at the colons
   
                               if (a.length == 3) {
                                   var seconds = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);
                               } else {
                                   var seconds = parseInt(a[0]) * 60 + parseInt(a[1]);
                               }


                               // If the user again clicked in between seconds, it wil check whether ad is present or not. if it is enable the ad
                               if (video_time < seconds) {

                                  between_ad_status = 0;

                               }
   
                               // console.log("Seconds "+seconds);
   
                               if (video_time == seconds && between_ad_status != video_time) {
   
                                   between_ad_status = video_time;
   
                                   jwplayer().pause();
   
                                   stop();
   
                                   $("#ad_image").attr("src","{{$obj->assigned_ad->file}}");
   
                                   $("#main-video-player").css({'visibility':'hidden', 'width' : '0%'});
   
                                   $('#main_video_ad').show();
   
                                   @if($obj->assigned_ad->ad_url)
   
                                       $('.click_here_ad').html("<a target='_blank' href='{{$obj->assigned_ad->ad_url}}'>{{tr('click_here_url')}}</a>");
   
                                       $('.click_here_ad').show();
   
                                   @endif
   
   
                                   adsPage("{{$obj->ad_time}}");
   
                               }


                           @endforeach
   
                       @endif
                
   
                   @endif
               },
   
               onBeforePlay : function(event) {
   
   
               },
               onPlay : function(event) {
   
                   // between_ad_status = 0;
   
               },
   
               onComplete : function(event) {
   
                   console.log("onComplete Fn");

                   between_ad_status = 0;
   
                   @if(Auth::check())
   
                       jQuery.ajax({
                           url: "{{route('user.add.history')}}",
                           type: 'post',
                           data: {'video_tape_id' : "{{$video->video_tape_id}}"},
                           success: function(data) {
                               if(data.success == true) {
   
                                   if (data.navigateback) {
   
                                       window.location.reload(true);
   
                                   }
   
                               } else {
                                      
                               }
                           }
                       });
                       
                   @endif
   
                   // For post ad, once video completed the ad will execute
   
                   if (post_ad_status) {
   
                       @if($ads)
   
                       @if($ads->post_ad)
   
                           $("#ad_image").attr("src","{{$ads->post_ad->assigned_ad->file}}");
   
                           $("#main-video-player").css({'visibility':'hidden', 'width' : '0%'});
   
                           $('#main_video_ad').show();
   
                           @if($ads->post_ad->assigned_ad->ad_url)
   
                               $('.click_here_ad').html("<a target='_blank' href='{{$ads->post_ad->assigned_ad->ad_url}}'>{{tr('click_here_url')}}</a>");
   
                               $('.click_here_ad').show();
   
                           @endif
   
                           stop();
   
                           post_ad_status = 0;
   
                           adsPage("{{$ads->post_ad->ad_time}}");
                           
                       @endif
   
                       @endif
   
                   }
   
               }
   
           },
   
           tracks : [{
               file : "{{$video->subtitle ? $video->subtitle : ''}}",
               kind : "captions",
               default : true,
           }],
   
       });
   
       // For Pre Ad , Every first frame the ad will execute
   
       playerInstance.on('firstFrame', function() {
   
           console.log("firstFrame");
   
           post_ad_status = 1;
   
          // OnPlayStatus += 1;
   
           // if (pre_ad_status) {
   
               @if($ads)
   
                   @if($ads->pre_ad)
   
                       $("#ad_image").attr("src","{{$ads->pre_ad->assigned_ad->file}}");
   
                       $("#main-video-player").css({'visibility':'hidden', 'width' : '0%'});
   
                       $('#main_video_ad').show();
   
                       @if($ads->pre_ad->assigned_ad->ad_url)
   
                           $('.click_here_ad').html("<a target='_blank' href='{{$ads->pre_ad->assigned_ad->ad_url}}'>{{tr('click_here_url')}}</a>");
   
                           $(".click_here_ad").show();
   
                       @endif
   
                       jwplayer().pause();
   
                       pre_ad_status = 0;
   
                       adsPage("{{$ads->pre_ad->ad_time}}");
   
                   @endif
   
               @endif
   
           // }
   
       });
   
       playerInstance.on('setupError', function() {
   
           jQuery("#main-video-player").css("display", "none");
           jQuery('#trailer_video_setup_error').hide();
   
   
           var hasFlash = false;
           try {
               var fo = new ActiveXObject('ShockwaveFlash.ShockwaveFlash');
               if (fo) {
                   hasFlash = true;
               }
           } catch (e) {
               if (navigator.mimeTypes
               && navigator.mimeTypes['application/x-shockwave-flash'] != undefined
               && navigator.mimeTypes['application/x-shockwave-flash'].enabledPlugin) {
                   hasFlash = true;
               }
           }
   
           if (hasFlash == false) {
               jQuery('#flash_error_display').show();
               return false;
           }
   
           jQuery('#main_video_setup_error').css("display", "block");
   
           confirm('The video format is not supported in this browser. Please option some other browser.');
   
       });
   
   
       jQuery("#main-video-player").show();
   
       // console.log(jwplayer().getPosition());
   
       var intervalId;
   
       var timings = "{{($ads) ? count($ads->between_ad) : 0}}";
   
       var time = 0;
   
       function timer(){
   
           intervalId = setInterval(function(){
   
               //
   
           }, 1000);
   
       }
   
       function stop(){
           clearInterval(intervalId);
       }
   
   
       var adCount = 0;
   
       function adsPage(adtimings){
   
           // alert("timings..!");
   
           $(".seconds").html(adtimings+" sec");
   
           $("#progress").html('<div class="progress-bar-div">'+
           '<span class="progress-bar-fill-div" style="width: 0%"></span>'+
           '</div>');
   
           $(".progress-bar-fill-div").css('transition', 'width '+adtimings+'s ease-in-out');
   
           $('.progress-bar-fill-div').delay(1000).queue(function () {
   
               // console.log("playig");
   
               $(this).css('width', '100%');
   
           });
   
   
           intervalId = setInterval(function(){
   
               adCount += 1;
   
               $(".seconds").html((adtimings - adCount) +" sec");
   
               // console.log("Ad Count " +adCount);
   
               // console.log("Ad Timings "+adtimings);
   
               if (adCount == adtimings) {
   
                   $(this).css('width', '100%')
   
                   adCount = 0;
   
                   stop();
   
                   $(".click_here_ad").hide();
   
                   $("#ad_image").attr("src", "");
   
                   $('#main_video_ad').hide();
   
                   $("#main-video-player").css({'visibility':'visible', 'width' : '100%'});
   
                   if (playerInstance.getState() != "complete") {
   
                       jwplayer().play();
   
                      // timer();
   
                   }
   
               }
   
           }, 1000);
   
       }
   
      /* jwplayer().on('displayClick', function(e) {
   
           @if($ads)
               @if (((count($ads->between_ad) > 0) || !empty($ads->post_ad)) && empty($ads->pre_ad)) 
   
                   console.log("displayClick Function executing");
   
                   timer();
   
               @endif
           @endif
   
       })*/
   
   });
   
   
   function copyTextToClipboard() {
   
       $("#embed_link_url").select();
   
       try {
   
           var successful = document.execCommand( 'copy' );
   
           var msg = successful ? 'successful' : 'unsuccessful';
   
           // console.log('Copying text command was ' + msg);
   
           addToast();
           // alert('Copied Embedded Link');
       } catch (err) {
           // console.log('Oops, unable to copy');
       }
   
   }
   
   function likeVideo(video_id) {
   
       $.ajax({
           url : "{{route('user.video.like')}}",
           data : {video_tape_id : video_id},
           type: "post",
           success : function(data) {
               if (data.success) {
   
                   $("#like_count").html(data.like_count);
   
                   $("#dislike_count").html(data.dislike_count);
   
               } else {
   
                   // console.log(data.error_messages);
   
               }
           },
   
           error : function(data) {
           },
       })
   }
   
   function dislikeVideo(video_id) {
   
       $.ajax({
           url : "{{route('user.video.disLike')}}",
           type: "post",
           data : {video_tape_id : video_id},
           success : function(data) {
               if(data.success) {
   
                   $("#like_count").html(data.like_count);
   
                   $("#dislike_count").html(data.dislike_count);
   
               } else {
   
                   // console.log(data.error_messages);
   
               }
           },
   
           error : function(data) {
           },
       })
   }
   
   function addToast(){
       $.Toast("Embedded Link", "Link Copied Successfully.", "success", {
           has_icon:false,
           has_close_btn:true,
           stack: false,
           fullscreen:true,
           timeout:1000,
           sticky:false,
           has_progress:true,
           rtl:false,
       });
   }
</script>
@endsection