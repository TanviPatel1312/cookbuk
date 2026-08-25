@extends('frontend.templates.frontend')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/custom-style.css')}}"> 
@endpush

@section('content')

<?php /* ?>
<script type="text/javascript">
  history.pushState(null, document.title, location.href);

  window.addEventListener('popstate', function (event) {
    history.pushState(null, document.title, location.href);
  });
</script>
<?php */ ?>

<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    
    <div class="container">
      @include('notification.notify')
      <div class="row">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            @if( $streamer['picture'] != '' )
              <img src="{{ $streamer['picture'] }}" alt="" class="img-fluid">
            @else
              <img src="{{ asset('placeholder.png') }}" alt="" class="img-fluid">
            @endif
            
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">{{ strtoupper( $streamer['name'] ) }}
            @if( $streamer['is_admin_verified'] )
              <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
            @endif
          </h2>
          <a href="{{ url('groupsession/publisher-sessions') }}/{{ $streamer['unique_id'] }}" class="btn btn-default message-btn"><img src="{{asset('frontend/images/calendar-icon.png')}}" alt="" class="img-fluid email-icon">COOK SESSION</a>
          <ul class="top-info">
            <li>
              <p class="follower-icon">
                <img src="{{asset('frontend/images/follower-icon.png')}}" alt="" class="img-fluid mr-2">
                <span id="followers_count">{{ $streamer['followers'] }} - FOLLOWERS</span>
              </p>
            </li>
            <?php /* ?>
            <li>
              <p class="follower-icon">
                <img src="{{asset('frontend/images/time-icon.png')}}" alt="" class="img-fluid mr-2">
                <span>{{Setting::get('currency')}}{{ $streamer['perminute'] }} - PER MINUTE</span>
              </p>
            </li>
            <?php */ ?>
            <li>
              <p class="follower-icon" id="follow-button">
                @if( empty( $streamer['is_following'] ) )
                  <a id="{{ $streamer['unique_id'] }}" href="javascript:void(0)" class="follow_user"><img src="{{asset('frontend/images/follow.png')}}" alt="" class="img-fluid mr-2">
                  <span>FOLLOW</span></a>
                @else
                  <a id="{{ $streamer['is_following']->id }}" href="javascript:void(0)" class="unfollow_user"><img src="{{asset('frontend/images/unfollow.png')}}" alt="" class="img-fluid mr-2">
                  <span>UNFOLLOW</span></a>
                @endif
              </p>
            </li>
          </ul>

          <div class="profile-details">
            @if( $streamer['description'] != '' )
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <ul class="user-data">                                        
                      <li>{{ $streamer['description'] }}</li>
                    </ul>
                  </div>
                </div>
              </div>
            @endif

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="{{ asset('frontend/images/email-icon-2.png') }}" alt="" class="img-fluid"></span>
                    </li>
                    <li>{{ $streamer['email'] }}</li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="{{ asset('frontend/images/occupation.png') }}" alt="" class="img-fluid"></span>
                    </li>
                    <li>{{ $streamer['occupation_name'] }}</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span>
                    </li>
                    <li>{{ $streamer['country_name'] }}</li>
                  </ul>
                </div>
              </div>
              <div class="col-md-6">
                <div class="profile-box">
                  <ul class="user-data">
                    <li>
                      <span class=""><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span>
                    </li>
                    <li>{{ $streamer['state_name'] }}</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>

        </div>
      </div>
    </div>
  </div>
</section>
<!-- / inner page content -->
</div>

@endsection

@section('page-script')
<script type="text/javascript">
  $(document).ready( function() {
    // Follow user
    $(document).on( 'click', '.follow_user', function(e) {
      e.preventDefault();
      var user_unique_id = $(this).attr( "id" );

      $.ajax({
        type: "GET",
        url: "{{ url( 'user-follow' ) }}/"+user_unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );

          if( resp.error == false ) {
            // Set follower count
            $("#followers_count").empty();
            var html_data = resp.followers_cnt+" - FOLLOWERS";
            $("#followers_count").html(html_data);

            // Get following data
            var followingData = resp.following_data;

            // change follow button to unfollow
            var imgurl = "{{ asset('frontend/images/unfollow.png') }}";
            var html_data_2 = '<a id="'+ followingData.id +'" href="javascript:void(0)" class="unfollow_user">';
            html_data_2 += '<img src="'+ imgurl +'" alt="" class="img-fluid mr-2">';
            html_data_2 += '<span>UNFOLLOW</span></a>';

            $("#follow-button").empty();
            $("#follow-button").html(html_data_2);

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });

    // Unfollow user
    $(document).on( 'click', '.unfollow_user', function(e) {
      e.preventDefault();
      var user_unique_id = $(this).attr( "id" );

      $.ajax({
        type: "GET",
        url: "{{ url( 'user-unfollow' ) }}/"+user_unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );

          if( resp.error == false ) {
            $("#followers_count").empty();

            var html_data = resp.followers_cnt+" - FOLLOWERS";
            $("#followers_count").html(html_data);

            // Get user card data
            var user = resp.user;

            // change unfollow button to follow
            var imgurl = "{{ asset('frontend/images/follow.png') }}";
            var html_data_2 = '<a id="'+ user.unique_id +'" href="javascript:void(0)" class="follow_user">';
            html_data_2 += '<img src="'+ imgurl +'" alt="" class="img-fluid mr-2">';
            html_data_2 += '<span>FOLLOW</span></a>';

            $("#follow-button").empty();
            $("#follow-button").html( html_data_2 );

            toastr.success( resp.message );
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });
  });
</script>
@endsection