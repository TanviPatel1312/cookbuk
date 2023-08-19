@extends('frontend.templates.frontend')

@section('content')
<div id="main-content" class="banner-wrapper">

  <!-- banner section -->
  <section class="category-wrapper common-padding">
    <div class="container-fluid custom-width-fluid">
      <div class="jcarousel-wrapper">
        <div class="jcarousel">
          <ul>
            <?php $count = 0; ?>
            @foreach($banners as $banner)
              <li>
                <div class="banner-item">
                  <div class="<?php if (++$count%2== 0){ echo 'banner2'; }else{ echo 'banner'; }?>">
                    <h3>{{$banner['heading']}}</h3>
                  </div>
                  <h4>{{$banner['heading']}}</h4>
                  <p>{{$banner['text']}}</p>
                </div>
              </li>
          @endforeach
          </ul>
        </div>
        <a href="#" class="jcarousel-control-prev" style="margin-top: 0px;"><i class="fa fa-angle-left"></i></a>
        <a href="#" class="jcarousel-control-next" style="margin-top: 0px;"><i class="fa fa-angle-right"></i></a>
        <!-- <p class="jcarousel-pagination"></p> -->
      </div>
    </div>
  </section>
  <!-- / banner section -->

  <!-- Streamers section -->
  @if( count( $all_users ) > 0 )
    <section class="streamer-wrapper common-padding">
      <div class="container-fluid custom-width-fluid">
        <div class="row align-items-center">
          <div class="col-sm-12 col-md-6 col-6">
            <h2 class="section-title">online <span class="title-gradient"></span></h2>
          </div>
          <div class="col-sm-12 col-md-6 col-6 text-right">
            @if( $liveusers_cnt > 5 )
              <a href="{{ url('category/0?user_ids='.$user_ids) }}" class="see-all-link">SEE ALL <img src="{{ asset('frontend/images/arrow-right-blue.png') }}" alt="" class="img-fluid"></a>
            @endif
          </div>
        </div>
        <div class="row">
          @foreach( $all_users as $user )

          <?php //echo "<pre>";print_r($user);die; ?>
            
            <div class="col-md-3 col-md-5th" >
              <div class="single-streamer">
                <div class="thumb-img" onclick="{{ $user['url'] }}" style="cursor: pointer;" >
                  <a href="{{ $user['url'] }}">
                    <img src="{{ $user['picture'] }}" alt="" class="img-fluid streamer-img">
                  </a>
                  <span class="price">$
                    {{ $user['perminute'] }}
                    /minute
                  </span>
                </div>
                <h4>{{ $user['name'] }}
                  @if( $user['is_admin_verified'] )
                    <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                  @endif
                </h4>
                </h4>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif
  <!-- / Streamers section -->

  <!-- category section -->
  <section class="category-wrapper common-padding" id="div-category">
    <div class="container-fluid custom-width-fluid">
      <h2 class="section-title">CATEGORY <span class="title-gradient"></span></h2>
      <div class="jcarousel-wrapper">
        <div class="jcarousel">
          <ul id="ul-category">
            <?php $i=0; ?>
            @foreach( $user_occupations as $key => $value )
              <?php $i++; ?>
              <li>
                <div class="single-category category-{{$i}}">
                  <a href="{{ url('category/'.$value['id']) }}">
                    @if( $value['picture'] == '' )
                    <img src="{{ asset('placeholder.png') }}" alt="" class="img-fluid category-img">
                    @else
                      <img src="{{ $value['picture'] }}" class="img-fluid category-img">
                    @endif
                  </a>
                  <h4 class="catname">{{$value['name']}}</h4>
                </div>
              </li>
                <?php if($i==6){$i=0;} ?>
            @endforeach
          </ul>
        </div>
        <a href="#" class="jcarousel-control-prev"><i class="fa fa-angle-left"></i></a>
        <a href="#" class="jcarousel-control-next"><i class="fa fa-angle-right"></i></a>
        <!-- <p class="jcarousel-pagination"></p> -->
      </div>
    </div>
  </section>
  <!-- / category section -->

  <!-- Category wise user section -->
  @if( count( $category_users ) > 0 )
    @foreach( $category_users as $ke => $val )
      @if( $val['data_cnt'] > 0 )
      <section class="cricketer-wrapper common-padding">
        <div class="container-fluid custom-width-fluid">
          <div class="row align-items-center">
            <div class="col-sm-12 col-md-6 col-6">
              <h2 class="section-title">{{ $val['category'] }} <span class="title-gradient"></span></h2>
            </div>
            <div class="col-sm-12 col-md-6 col-6 text-right">
              @if( $val['data_cnt'] > 5 )
                <a href="{{ url('category') }}/{{ $val['category_id'] }}" class="see-all-link">SEE ALL <img src="{{ asset('frontend/images/arrow-right-blue.png') }}" alt="" class="img-fluid"></a>
              @endif
            </div>
          </div>
          <div class="row">
            <?php $i=0; ?>
            @foreach( $val['event'] as $key => $value )
                {{--{{dd($value)}}--}}
              <div class="col-md-3 col-md-5th">
                <div class="single-streamer" >
                  <div class="thumb-date">
                    {{--<a href="{{ url('groupsession/publisher-sessions') }}/{{ $value['video_unique_id'] }}" >GS</a>--}}
                  </div>
                  <a href="{{ $value['url'] }}">
                    <img src="{{ $value['video_picture'] }}" alt="" class="img-fluid streamer-img">
                  </a>
                  <h4>{{ strtoupper( $value['video_title'] ) }}
                    {{--@if( $value['is_admin_verified'] )
                      <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                    @endif--}}
                  </h4>
                </div>
              </div>
              <?php $i++;if($i==5) break; ?>
            @endforeach
          </div>
        </div>
      </section>
      @endif
    @endforeach
  @endif
  <!-- / Category wise User section -->
  
  <!-- news price text section -->

<!--<section class="news-price-wrapper">
    <div class="container z-index text-center">
      <h2>FEATURED EVENTS</h2>
      <a href="{{ route('user.featuredEvents') }}" class="btn btn-default mt-2">Check It Out</a>
    </div>
  </section>-->
  
  <!-- / news price text section -->
</div>
@endsection

@section('page-script')

<script type="text/javascript">
  $(document).ready( function() {
    
  });
</script>
@endsection