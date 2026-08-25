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
                           <h6>{{tr('wishlist')}}</h6>
                        </div>
                     </div>
                      @if(count($videos->items) > 0)
                      @foreach($videos->items as $i => $video)
                     <div class="col-xl-3 col-sm-6 mb-3">
                        <div class="video-card history-video">
                           <div class="video-card-image">  
                              <a class="video-close" onclick="return confirm('Are you sure?');" href="{{route('user.delete.wishlist' , array('video_tape_id' => $video->video_tape_id))}}"><i class="fas fa-times-circle"></i></a>
                              <a class="play-icon" href="{{$video->url}}"><i class="fas fa-play-circle"></i></a>
                              <a href="{{$video->url}}"><img class="img-fluid placeholder" src="{{asset('streamtube/images/placeholder.gif')}}" data-src="{{$video->video_image}}" alt=""></a>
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
						<div class="col-xl-12">
                        <!-- <p>{{tr('no_history_found')}}</p> -->
                        <img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
                        </div>

                    
                   @endif
                      
                  </div>
                  @if(count($videos->items) > 0)
                        @if($videos->items) 
                          <nav aria-label="Page navigation example">
                             <?php echo $videos->pagination; ?>
                          </nav>   
                    @endif
                 @endif
               </div>









 

@endsection