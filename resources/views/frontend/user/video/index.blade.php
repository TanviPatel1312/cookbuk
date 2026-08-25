@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <!-- filter category page -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-3">
        <div class="col-sm-12 col-md-6 col-12">
          @if( !empty( $categoryData ) )
            <h2 class="section-title">{{ $categoryData->name }} <span class="title-gradient"></span></h2>
          @else
            <h2 class="section-title">Other<span class="title-gradient"></span></h2>
          @endif
        </div>
      </div>
      <div class="row">
        @if( !empty( $categoryData ) )
          <input type="hidden" name="category_id" id="category_id" value="{{ $categoryData->id }}">
        @else
          <input type="hidden" name="category_id" id="category_id" value="0">
        @endif
        @if( count( $all_videos ) > 0 )
          <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="row" id="users-section">
              @foreach( $all_videos as $video )
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                  <div class="single-streamer">
                    <div class="thumb-img">
                        <a class="video-block" style="position: relative"  href="{{ $video['video_url'] }}">
                            <div class="video-block-main">
                                <video height="150" autoplay muted playsinline><source src="{{ $video['video_url'] }}"></video>
                                <i class="fa fa-play"></i>
                            </div>
                        </a>
                    </div>
                    <h4>{{ strtoupper( $video['video_title'] ) }}</h4>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>
  <!-- / filter category page -->
</div>
@endsection

@section('page-script')
<script type="text/javascript">
  $(document).ready( function() {
    var logged_in = "{{ Auth::check() }}";
  });
</script>
@endsection