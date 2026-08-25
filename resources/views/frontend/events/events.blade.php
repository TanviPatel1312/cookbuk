@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-3">
        <div class="col-sm-12 col-lg-6 col-12">
          <h2 class="section-title">featured events <span class="title-gradient"></span></h2>
        </div>
        <div class="col-sm-12 col-lg-6 col-12 text-right events-bottons">
          <a href="{{ route('user.featuredEvents') }}" class="btn btn-default btn-custum"><img src="{{ asset('frontend/images/clear-filter.png') }}" alt="" class="img-fluid mr-1"> Clear filter</a>
          <a href="{{ route( 'user.featuredEventsCalendar' ) }}" class="btn btn-default btn-custum"><img src="{{ asset('frontend/images/calendar-icon-white.png') }}" alt="" class="img-fluid mr-1">Calendar View</a>
          <a href="{{ route( 'user.festivalEvents' ) }}" class="btn btn-default btn-custum"><img src="{{ asset('frontend/images/calendar-icon-white.png') }}" alt="" class="img-fluid mr-1">Festivals</a>
        </div>         
      </div>
      <div class="row">
        <input type="hidden" name="sel_categories" id="sel_categories" value="{{ $sel_categories }}">
        <div class="col-xl-2 col-lg-3 col-md-3">
          <div class="left-sidebar">
            <!-- <h4>Filter</h4> -->
            <ul>
              <li>
                <div class="form-group">
                  <select class="form-control" id="sel_category" name="sel_category" >
                    <option selected disabled >Select Category</option>
                    @if( count( $all_categories ) > 0 )
                      @foreach( $all_categories as $key => $value )
                        <option value="{{ $value['id'] }}"> {{ ucwords( $value['name'] ) }} </option>
                      @endforeach
                    @endif
                  </select>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-xl-10 col-lg-9 col-md-9">
          <div class="form-group mb-0">
            <input type="text" name="search-by-name" id="search-by-name" class="form-control text-white" placeholder="Search By Username">
          </div>
          <div id="event-section">
            @if( count( $events ) > 0 )
              @foreach( $events as $key => $value )
                <h2 class="section-title feature-title">{{ $value['name'] }}</h2>
                <div class="row">
                  @foreach( $value['data'] as $k => $v )
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                      <div class="single-streamer">
                        <div class="thumb-img">
                        <span class="thumb-date">{{ $v['session_date'] }}</span>
                          <h4 class="thumb-name"> {{ $v['name'] }}
                            @if( $v['is_admin_verified'] )
                              <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                            @endif
                          </h4>
                          <a href="{{ $v['details_url'] }}">
                            <img src="{{ $v['picture'] }}" alt="" class="img-fluid streamer-img">
                          </a>
                          <span class="price">${{ $v['amount'] }}</span>
                        </div>
                        <h4>{{ $v['title'] }}</h4>
                        <p>{{ $v['description'] }}</p>
                      </div>
                    </div>
                  @endforeach
                </div>
              @endforeach
            @else
              <div class="alert alert-danger mt-20"><strong>No Featured Events Exists, Please check back later!</strong></div>
            @endif
          </div>

        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@section('page-script')

<script type="text/javascript">
  $(document).ready( function() {

    var logged_in = "{{ Auth::check() }}";

    // Filter by category
    $(document).on( 'change', '#sel_category', function(e) {
      e.preventDefault();

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      var category_id = $(this).val();
      var username = $("#search-by-name").val();
      
      $.ajax({
        type: "POST",
        url: "{{ route('user.event.filterByCategory') }}",
        data: { category_id:category_id, username:username },
        dataType: "JSON",
        success: function( resp )
        {
          $("#event-section").empty();

          if( resp.error == false )
          {
            var obj = resp.data;
            console.log( obj );

            var html_data = '';

            $.each( obj, function( key ) {

              html_data += '<h2 class="section-title feature-title">'+ obj[key].name +'</h2>';
              var events = obj[key].data;

              html_data += '<div class="row">';
              
              for( var i = 0; i < events.length; i++ ) {
                html_data +='<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data +='<div class="single-streamer">';
                html_data +='<div class="thumb-img">';
                html_data +='<span class="thumb-date">'+ events[i].session_date +'</span>';
                
                html_data += '<h4 class="thumb-name"> '+ events[i].name;
                if( events[i].is_admin_verified ) {
                  html_data += ' <img src="{{ asset("uploads/verified-user.png") }}" class="blue-tick">';
                }
                html_data += '</h4>';

                html_data +='<a href="'+ events[i].details_url +'">';
                html_data +='<img src="'+ events[i].picture +'" alt="" class="img-fluid streamer-img">';
                html_data +='</a>';
                html_data +='<span class="price">$'+ events[i].amount +'</span>';
                html_data +='</div>';
                html_data +='<h4>'+ events[i].title +'</h4>';
                html_data +='<p>'+ events[i].description +'</p>';
                html_data +='</div>';
                html_data +='</div>';
              }

              html_data += '</div>';
              $("#event-section").html(html_data);

            });
          } else {
            toastr.error("Events not found for this category!");
          }
        }
      });

    });

    // Filter by username
    $(document).on( 'keypress', '#search-by-name', function(e) {

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      var category_id = $("#sel_category").val() == null ? $("#sel_categories").val() : $("#sel_category").val();
      var username = $(this).val();
      
      $.ajax({
        type: "POST",
        url: "{{ route('user.event.filterByUsername') }}",
        data: { category_id:category_id, username:username },
        dataType: "JSON",
        success: function( resp )
        {
          $("#event-section").empty();

          if( resp.error == false )
          {
            var obj = resp.data;

            var html_data = '';

            $.each( obj, function( key ) {

              console.log(  );
              html_data += '<h2 class="section-title feature-title">'+ obj[key].name +'</h2>';
              var events = obj[key].data;

              html_data += '<div class="row">';
              
              for( var i = 0; i < events.length; i++ ) {
                html_data +='<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
                html_data +='<div class="single-streamer">';
                html_data +='<div class="thumb-img">';
                html_data +='<span class="thumb-date">'+ events[i].session_date +'</span>';
                
                html_data += '<h4 class="thumb-name"> '+ events[i].name;
                if( events[i].is_admin_verified ) {
                  html_data += ' <img src="{{ asset("uploads/verified-user.png") }}" class="blue-tick">';
                }
                html_data += '</h4>';
                
                html_data +='<a href="'+ events[i].details_url +'">';
                html_data +='<img src="'+ events[i].picture +'" alt="" class="img-fluid streamer-img">';
                html_data +='</a>';
                html_data +='<span class="price">$'+ events[i].amount +'</span>';
                html_data +='</div>';
                html_data +='<h4>'+ events[i].title +'</h4>';
                html_data +='<p>'+ events[i].description +'</p>';
                html_data +='</div>';
                html_data +='</div>';
              }

              html_data += '</div>';
              $("#event-section").html(html_data);

            });
          } else {
            toastr.error("Events not found for this category!");
          }
        }
      });

    });

  });
</script>
@endsection

