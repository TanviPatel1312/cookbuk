@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      
      <div class="row">
        <div class="col-md-12">
          <div class="festival-banner" style="background: url('{{ $festival->cover_picture }}')">
            <div class="user-contain">
              <h1>{{ ucwords( $festival->title ) }}</h1>
              <p>{{ $festival->description }}</p>
            </div>
            @if( !empty( $festival->trailor_video ) )
              <a href="#" data-toggle="modal" data-target="#trailorModal" class="trailor-btn hvr-pulse-grow">
                <img src="{{ asset('frontend/images/video-icon.png') }}" alt="" class="img-fluid">
              </a>
            @endif
          </div>
        </div>
      </div>

      @if( count( $festival_events ) > 0 )
        @foreach( $festival_events as $k => $v )
          <h2 class="section-title feature-title">{{ $v['date'] }}</h2>
          @foreach( $v['events'] as $key => $value )

            <?php
            $start_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['start_time'] ) );
            $end_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['end_time'] ) );
            $new_start_time=Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                    ->setTimezone($user_timezone)->format('H:i:s');
            $new_date=Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value['timezone'])
                    ->setTimezone($user_timezone)->format('Y-m-d');
            $new_end_time=Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $end_time, $value['timezone'])
                    ->setTimezone($user_timezone)->format('H:i:s');
            ?>
            <div class="row align-items-center data-partition">
              <div class="col-md-3 text-center">
                <div class="profile-img-2">
                  <img src="{{ asset( $value['picture'] ) }}" alt="" class="img-fluid">
                </div>
              </div>

              <div class="col-md-9">
                <div class="data-list">
                  <div class="list-box">
                    <h2 class="sml-ttl">{{ $value['name'] }}
                      @if( $value['is_admin_verified'] )
                        <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                      @endif
                    </h2>
                    <div id="wishlist-btn-{{ $value['unique_id'] }}">
                      @if( $value['added_to_wishlist'] == 0 )
                        <a id="{{ $value['unique_id'] }}" href="javascript:void(0)" class="save-session" >SAVE</a>
                      @else
                        <a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>
                      @endif
                    </div>
                    <a href="{{ $value['view_url'] }}">VIEW</a>
                  </div>
                  <div class="date-time">
                    <ul>
                      <?php /* ?><li class="first">{{$value['session_date']  }}</li><?php */ ?>
                      {{--<li class="rgt-bdr">Start Time: {{ $value['start_time'] }}</li>
                      <li>End Time: {{ $value['end_time'] }}</li>--}}
                        <li class="rgt-bdr">Start Time: {{ date( "h:i A", strtotime( $new_start_time)) }}</li>
                      <li>End Time: {{ date( "h:i A", strtotime( $new_end_time)) }}</li>
                    </ul>
                  </div>
                  <div class="date-time">
                    <ul>
                      <li class="rgt-bdr">Number of Joining Users: <span>{{ $value['userjoined'] }}/{{ $value['total_user_join'] }}</span></li>
                      <li class="rgt-bdr">
                        <i class="fa fa-heart"></i> <span class="web-text">Wishlisted: {{ $value['user_wishlisted'] }}</span>
                      </li>
                      <li>Payment Amount: <span class="red">${{ $value['amount'] }}</span> </li>
                    </ul>
                  </div>
                  <?php /* ?><p>{{ $value['description'] }}</p><?php */ ?>
                </div>
              </div>
            </div>
          @endforeach
        @endforeach
      @endif

    </div>

  </section>
  <!-- / inner page content -->
</div>

<div class="modal fade" id="trailorModal" tabindex="-1" role="dialog" aria-labelledby="trailorModal" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <!-- 16:9 aspect ratio -->
        <div class="embed-responsive embed-responsive-16by9">
          <video width="100%" height="auto" controls id="myvideo" >
            <source src="{{ $festival->trailor_video }}" >
          </video>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('styles')

@endpush

@section('page-script')
<script type="text/javascript">
  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  $("#userTimezone").val( jstz.determine().name() );

  $(document).ready( function() {

    // Save a session as a wish list
    $(document).on( 'click', '.save-session', function(e) {
      e.preventDefault();

      var id = $(this).attr("id");

      $.ajax({
        type: "GET",
        url: "{{ url('groupsession/subscriber/save') }}/"+id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          if( resp.error == false ) {
            toastr.success( resp.message );
            $("#wishlist-btn-"+id).empty();
            $("#wishlist-btn-"+id).html('<a style="background: linear-gradient(135deg, rgba(70, 42, 194, 1) 0%, rgba(227, 6, 14, 1) 100%);" href="javascript:void(0)" class="saved-session"><i class="fa fa-check">&nbsp;SAVED</i></a>');
          } else {
            toastr.error( resp.message );
          }
        }
      });

    });

  });
</script>
@endsection