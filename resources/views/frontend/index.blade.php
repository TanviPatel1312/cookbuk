@extends('frontend.templates.frontend')
@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <style>
        .owl-carousel h4 {
            height: 10rem;
            background: #009688;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 70px;
            color: #fff;
            margin: 10px;
            border-radius: 10px;
        }


    </style>
@endpush
@section('content')
    <div id="main-content" class="banner-wrapper">
        <!-- category section -->
        <section class="category-wrapper top-padding" id="div-category">
            <div class="container-fluid custom-width-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-12 col-md-6 col-6">
                        <h2 class="section-title">COUNTRIES <span class="title-gradient"></span></h2>
                    </div>
                    {{-- <div class="col-sm-12 col-md-6 col-6 text-right test">
                        <a href="{{url('all-countries')}}" class="see-all-link">SEE ALL</a>
                    </div> --}}
                </div>
                <div class="row align-items-center">
                    <div class="col-sm-12 col-md-10 col-12">
                        <div class="owl-carousel owl-theme">
                            @foreach (array_chunk($countries, 2) as $group)
                                <?php $count = count($group); ?>
                                <div class="item">
                                    <div class="single-category ">
                                        <a href="{{ url('country/' . $group[0]['id']) }}">
                                            @if ($group[0]['flag'] == '')
                                                <img src="{{ asset('placeholder.png') }}" alt=""
                                                    class="img-fluid country-flag-img">
                                            @else
                                                <img src="{{ $group[0]['flag'] }}" class="img-fluid country-flag-img">
                                            @endif
                                        </a>
                                        <h2 class="country-name">{{ $group[0]['name'] }}</h2>
                                    </div>
                                    @if ($count == 2)
                                        <div class="single-category ">
                                            <a href="{{ url('country/' . $group[1]['id']) }}">
                                                @if ($group[1]['flag'] == '')
                                                    <img src="{{ asset('placeholder.png') }}" alt=""
                                                        class="img-fluid country-flag-img">
                                                @else
                                                    <img src="{{ $group[1]['flag'] }}" class="img-fluid country-flag-img">
                                                @endif
                                            </a>
                                            <h2 class="country-name">{{ $group[1]['name'] }}</h2>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ url('all-countries') }}" class="see-all-sessions">SEE ALL</a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-12 banner-ad">
                        Google Ad Here
                        {{-- <img src="{{ asset('your-ad-here.webp') }}" alt="" class="img-fluid"> --}}
                        {{-- <img src="{{ asset('ad-here.png') }}" alt="" class="img-fluid"> --}}
                    </div>
                </div>
            </div>
        </section>
        <!-- / category section -->

        <!-- category section -->
        @if (count($category_users) > 0)
            @foreach ($category_users as $ke => $val)
                @if ($val['data_cnt'] > 0)
                    <section class="category-wrapper" id="div-category">
                        <div class="container-fluid custom-width-fluid">
                            {{-- <h2 class="section-title">LIVE SESSIONS <span class="title-gradient"></span></h2> --}}
                            <h2 class="section-title"><span><img class="live-image" src="{{ asset('assets/img/live.png') }}"
                                        alt="" style="height: 24px;margin-bottom: 7px;"></span><span
                                    class="title-gradient"></span></h2>
                            <div class="jcarousel-wrapper">
                                <div class="jcarousel" style="margin: 0">
                                    <ul id="ul-category">
                                        <?php $i = 0; ?>
                                        @foreach ($val['event'] as $key => $value)
                                            <?php $i++; ?>
                                            <li>
                                                <div class="single-streamer">
                                                    <a
                                                        href="{{ route('user.liveSessionDetail', ['id' => $value['encryptVideoId']]) }}">
                                                        {{-- <a href="{{ $value['url'] }}"> --}}
                                                        {{-- <a href="{{route('user.group_session.subscriber.sessionDetails',['id'=>$value['video_unique_id']])}}"> --}}
                                                        <img src="{{ $value['video_picture'] }}" alt=""
                                                            class="img-fluid streamer-img">
                                                    </a>
                                                    <h4>{{ ucfirst($value['video_title']) }}
                                                        {{-- @if ($value['is_admin_verified'])
                                                          <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                                                        @endif --}}
                                                    </h4>
                                                    <p class="live-video-time">{{ $value['video_date'] }},
                                                        {{ $value['video_start_time'] }}</p>
                                                </div>
                                            </li>
                                            <?php if ($i == 6) {
                                                $i = 0;
                                            } ?>
                                        @endforeach
                                    </ul>
                                </div>
                                <a href="#" class="jcarousel-control-prev"><i class="fa fa-angle-left"></i></a>
                                <a href="#" class="jcarousel-control-next"><i class="fa fa-angle-right"></i></a>
                                @if ($val['data_cnt'] > 0)
                                    <a href="{{ url('live-sessions') }}" class="see-all-sessions">SEE ALL <img
                                            src="{{ asset('frontend/images/arrow-right-blue.png') }}" alt=""
                                            class="img-fluid"></a>
                                @endif
                                {{--  <div class="col-6 text-right live-session-see-all">

                              </div> --}}
                                <!-- <p class="jcarousel-pagination"></p> -->
                            </div>
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
        <!-- / category section -->

        <!-- recipe section -->
        @if (count($recipes) > 0)
            <section class="category-wrapper" id="div-category">
                <div class="container-fluid custom-width-fluid">
                    <h2 class="section-title">RECIPES<span class="title-gradient"></span></h2>
                    <div class="row align-items-center">
                        <div class="col-sm-12 col-md-10 col-12">
                            <div class="jcarousel-wrapper">
                                <div class="jcarousel" style="margin: 0">
                                    <ul id="ul-category">
                                        <?php $i = 0; ?>
                                        @foreach ($recipes as $key => $value)
                                            <?php $i++;
                                            $recipe_id = Crypt::encrypt($value['id']); ?>
                                            <li>
                                                <div class="single-streamer">
                                                    <a href="{{ route('user.recipeDetail', ['id' => $recipe_id]) }}">
                                                        <img @if ($value['feature_image']) src="{{ $value['feature_image'] }}"  @else src="{{ asset('/images/live_stream.jpg') }}" @endif
                                                            alt="{{ $value['title'] }}" class="img-fluid streamer-img">
                                                    </a>
                                                    <h4>{{ ucfirst($value['title']) }}</h4>
                                                    <p class="live-video-time">
                                                        {{ ucfirst(getOccupation($value['category_id'])) }}</p>
                                                </div>
                                            </li>
                                            <?php if ($i == 6) {
                                                $i = 0;
                                            } ?>
                                        @endforeach
                                    </ul>
                                </div>
                                <a href="#" class="jcarousel-control-prev"><i class="fa fa-angle-left"></i></a>
                                <a href="#" class="jcarousel-control-next"><i class="fa fa-angle-right"></i></a>
                                @if (count($recipes) > 0)
                                    <a href="{{ route('user.allRecipes') }}" class="see-all-sessions">SEE ALL
                                        {{-- <img src="{{ asset('frontend/images/arrow-right-blue.png') }}" alt="" class="img-fluid"> --}}</a>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-2 col-12 banner-ad">
                            {{-- <img src="{{ asset('your-ad-here.webp') }}" alt="" class="img-fluid"> --}}
                            {{-- <img src="{{ asset('ad-here.png') }}" alt="" class="img-fluid"> --}}
                            Google Ad Here
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- / recipe section -->

        <!-- Category wise user section -->
        <!-- Video Modal -->
        <!-- Button to trigger the modal -->
        <!-- The Modal -->
        <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="videoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Video Player</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <!-- Video player goes here -->
                        <video controls id="videoPlayer">
                            <source src="" id="videoSource">
                        </video>
                        <div class="overlay-content"
                            style="
            position: absolute;
            bottom: 32px;
            left: 595px;
            z-index: 5;
            padding: 129px;">
                            <h5 class="modal-title1" id="videoModalLabel">Video Title</h5>
                        </div>
                    </div>


                </div>
            </div>
        </div>


        @if (count($category_videos) > 0)
            @foreach ($category_videos as $ke => $val)
                @if ($val['data_cnt'] > 0)
                    <section class="cricketer-wrapper ">
                        <div class="container-fluid custom-width-fluid">
                            <div class="row align-items-center">
                                <div class="col-sm-12 col-md-6 col-6">
                                    <h2 class="section-title">Videos <span class="title-gradient"></span></h2>
                                </div>
                                <div class="col-sm-12 col-md-6 col-6 text-right">
                                    <a href="{{ url('all-countries') }}" class="see-all-link">SEE ALL
                                        {{-- <img src="{{ asset('frontend/images/arrow-right-blue.png') }}" alt="" class="img-fluid"> --}}</a>
                                </div>
                            </div>
                            {{-- <p>{{$val['users'][$key]['name']}}</p> --}}
                            <div class="grid--content mb-4">
                                <div class="column--wrapper">
                                    <?php $i = 0; ?>
                                    @foreach ($val['data'] as $key => $value)
                                        <?php $i++; ?>
                                        <div class="post--item">
                                            <a class="video-block" style="" href="#" data-toggle="modal"
                                                data-target="#videoModal" data-video-url="{{ $value['video_url'] }}"
                                                data-video-title="{{ $value['video_title'] }}">
                                                <div class="video-block-main">
                                                    <video>
                                                        <source src="{{ $value['video_url'] }}">
                                                    </video>
                                                    <i class="fa fa-play"></i>
                                                </div>
                                            </a>
                                            <div class="overlay-content">
                                                <div class="post--title">{{ ucfirst($value['video_title']) }}</div>
                                                <div class="post-user">
                                                    <a href="/blog/" target="_blank" rel="noopener">
                                                        <div class="rounded-circle user-img">
                                                            <img src="{{ getUserCountryFlag($val['users'][$key]['country_id']) }}"
                                                                alt="country flag">
                                                        </div>
                                                        <span>{{ ucfirst($value['video_user_name']) }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        @if (
                                            $i == 12 ||
                                                $i == 28 ||
                                                $i == 32 ||
                                                $i == 48 ||
                                                $i == 52 ||
                                                $i == 68 ||
                                                $i == 72 ||
                                                $i == 88 ||
                                                $i == 92 ||
                                                $i == 108 ||
                                                $i == 124 ||
                                                $i == 128 ||
                                                $i == 144)
                                            <div class="col-md-12 col-sm-12 mt-3 pl-1 pr-1 banner-ad">
                                                Google Ad Here
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
        <!-- / Category wise User section -->
    </div>
@endsection
@section('page-script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 5,
                autoplay: false,
                nav: true,
                responsive: {
                    0: {
                        items: 4
                    },
                    414: {
                        items: 4
                    },
                    768: {
                        items: 6
                    },
                    991: {
                        items: 10
                    }
                }
            })
            $('#videoModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var videoUrl = button.data('video-url'); // Extract video URL from data attribute
                var videoTitle = button.data('video-title'); // Extract video title from data attribute
                var modal = $(this);

                // Set the video source and title
                modal.find('#videoSource').attr('src', videoUrl);
                modal.find('.modal-title1').text(videoTitle);

                // Reload the video player to update the source
                var videoPlayer = modal.find('#videoPlayer')[0];
                videoPlayer.load();
            });
        });
    </script>
@endsection
