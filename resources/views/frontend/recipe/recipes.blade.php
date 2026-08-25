@extends('frontend.templates.frontend')

@section('content')
  <div id="main-content">
    <section class="common-padding mt-135">
      <div class="container-fluid custom-width-fluid more-padding">
        <div class="row mb-3">
          <div class="col-sm-12 col-lg-6 col-12">
            <h2 class="section-title">RECIPES <span class="title-gradient"></span></h2>
          </div>
        </div>
        <div class="row">
          <input type="hidden" name="sel_categories" id="sel_categories" value="{{ $sel_categories }}">
          {{-- <div class="col-xl-2 col-lg-3 col-md-3">
            <div class="left-sidebar">
              <!-- <h4>Filter</h4> -->
              <ul>
                <li>
                  <div class="form-group">
                    <select class="form-control selectData" id="sel_category" name="sel_category" >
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
          </div> --}}

          {{-- <input type="hidden" name="sel_cuisine" id="sel_cuisine" value="{{ $sel_cuisine }}"> --}}
          <div class="col-xl-2 col-lg-3 col-md-3">
            <div class="left-sidebar">
              <!-- <h4>Filter</h4> -->
              <ul>
                <li>
                  <div class="form-group">
                    <select class="form-control selectData" id="selCuisine" name="sel_cuisine" >
                      <option selected value="0" >Select Cuisine</option>
                      @if( count( $all_cuisine ) > 0 )
                        @foreach( $all_cuisine as $key => $value )
                          <option value="{{ $value['id'] }}"> {{ ucwords( $value['cuisine_name'] ) }} </option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          
          <div class="col-xl-2 col-lg-3 col-md-3">
            <div class="left-sidebar">
              <!-- <h4>Filter</h4> -->
              <ul>
                <li>
                  <div class="form-group">
                    <select class="form-control selectData" id="selDiet" name="sel_diet" >
                      <option selected value="0" >Select Diet</option>
                      @if( count( $all_diet ) > 0 )
                        @foreach( $all_diet as $key => $value )
                          <option value="{{ $value['id'] }}"> {{ ucwords( $value['diet_name'] ) }} </option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-2 col-lg-3 col-md-3">
            <div class="left-sidebar">
              <!-- <h4>Filter</h4> -->
              <ul>
                <li>
                  <div class="form-group">
                    <select class="form-control selectData" id="selDish" name="sel_dish" >
                      <option selected value="0" >Select Dish</option>
                      @if( count( $all_dish ) > 0 )
                        @foreach( $all_dish as $key => $value )
                          <option value="{{ $value['id'] }}"> {{ ucwords( $value['dish_name'] ) }} </option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-2 col-lg-3 col-md-3">
            <div class="left-sidebar">
              <!-- <h4>Filter</h4> -->
              <ul>
                <li>
                  <div class="form-group">
                    <select class="form-control selectData" id="selMeal" name="sel_meal" >
                      <option selected value="0" >Select Meal</option>
                      @if( count( $all_meal ) > 0 )
                        @foreach( $all_meal as $key => $value )
                          <option value="{{ $value['id'] }}"> {{ ucwords( $value['meal_name'] ) }} </option>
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
              <input type="text" name="search-by-name" id="search-by-name" class="form-control" placeholder="Search By Username">
            </div>
            <div id="event-section">
              @if( count( $events ) > 0 )
                @foreach( $events as $key => $value )
                  {{-- <h2 class="section-title feature-title">{{ $value['name'] }}</h2> --}}
                  <div class="row mt-3">
                    {{-- @foreach( $value['data'] as $k => $v ) --}}
                      <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <div class="single-streamer">
                          <div class="thumb-img recp-thumb">
                            <h4 class="thumb-name text-white pr-0"> {{ $value['name'] }}</h4>
                            <a href="{{ route('user.recipeDetail',['id'=>$value['encryptRecipeId']])}}">
                              <img src="{{ $value['feature_image'] }}" alt="" class="img-fluid streamer-img">
                            </a>
                          </div>
                          <h4 class="mt-2"><a href="{{ route('user.recipeDetail',['id'=>$value['encryptRecipeId']])}}" style="color: black">{{ $value['title'] }}</a></h4>
                        </div>
                      </div>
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
      $(document).on( 'change', '.selectData', function(e) {
        e.preventDefault();
        if( !logged_in ) {
          toastr.error("You must be logged in to access this feature!");
        }
        var cuisine_id = $('#selCuisine').val();
        // var category_id = $('#sel_category').val();
        var dish_id = $('#selDish').val();
        var diet_id = $('#selDiet').val();
        var meal_id = $('#selMeal').val();
        var username = $("#search-by-name").val();

        $.ajax({
          type: "POST",
          url: "{{ route('user.filterRecipeByCategory') }}",
          data: { 
            // category_id:category_id,
            username:username,
            diet_id: diet_id,
            dish_id:dish_id,
            cuisine_id:cuisine_id,
            meal_id:meal_id
          },
          dataType: "JSON",
          success: function( resp )
          {
            $("#event-section").empty();

            if( resp.error == false )
            {
              var obj = resp;

              var html_data = '';

              $.each( obj, function( key ) {
                // html_data += '<h2 class="section-title feature-title">'+ obj[key].name +'</h2>';
                var events = obj[key];

                html_data += '<div class="row mt-3">';

                for( var i = 0; i < events.length; i++ ) {
                  html_data +='<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
                  html_data +='<div class="single-streamer">';
                  html_data +='<div class="thumb-img recp-thumb">';
                  //html_data +='<span class="thumb-date">'+ events[i].session_date +'</span>';

                  html_data += '<h4 class="thumb-name text-white pr-0"> '+ events[i].name;
                  html_data += '</h4>';

                  html_data +='<a href="'+ events[i].details_url +'">';
                  html_data +='<img src="'+ events[i].feature_image +'" alt="" class="img-fluid streamer-img">';
                  html_data +='</a>';
                  //html_data +='<span class="price">$'+ events[i].amount +'</span>';
                  html_data +='</div>';
                  html_data +='<h4 class="mt-2">'+ events[i].title +'</h4>';
                  //html_data +='<p>'+ events[i].description +'</p>';
                  html_data +='</div>';
                  html_data +='</div>';
                }

                html_data += '</div>';
                $("#event-section").html(html_data);

              });
            } else {
              toastr.error("Recipes not found for this category!");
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
        var cuisine_id = $('#selCuisine').val();
        var dish_id = $('#selDish').val();
        var diet_id = $('#selDiet').val();
        var meal_id = $('#selMeal').val();
        var username = $('#search-by-name').val();
        $.ajax({
          type: "POST",
          url: "{{ route('user.filterRecipeByUsername') }}",
          data: { category_id:category_id, username:username,  diet_id: diet_id,
            dish_id:dish_id,
            cuisine_id:cuisine_id,
            meal_id:meal_id },
          dataType: "JSON",
          success: function( resp )
          {
            $("#event-section").empty();

            if( resp.error == false )
            {
              var obj = resp;

              var html_data = '';

              $.each( obj, function( key ) {

                // console.log(  );
                // html_data += '<h2 class="section-title feature-title">'+ obj[key].name +'</h2>';
                var events = obj[key].data;
                html_data += '<div class="row mt-3">';

                for( var i = 0; i < events.length; i++ ) {
                  html_data +='<div class="col-lg-4 col-md-6 col-sm-6 mb-4">';
                  html_data +='<div class="single-streamer">';
                  html_data +='<div class="thumb-img recp-thumb">';
                  //html_data +='<span class="thumb-date">'+ events[i].session_date +'</span>';

                  html_data += '<h4 class="thumb-name text-white pr-0"> '+ events[i].name;
                  html_data += '</h4>';

                  html_data +='<a href="'+ events[i].details_url +'">';
                  html_data +='<img src="'+ events[i].feature_image +'" alt="" class="img-fluid streamer-img">';
                  html_data +='</a>';
                  //html_data +='<span class="price">$'+ events[i].amount +'</span>';
                  html_data +='</div>';
                  html_data +='<h4  class="mt-2">'+ events[i].title +'</h4>';
                  //html_data +='<p>'+ events[i].description +'</p>';
                  html_data +='</div>';
                  html_data +='</div>';
                }

                html_data += '</div>';
                $("#event-section").html(html_data);

              });
            } else {
              toastr.error("Recipes not found for this user!");
            }
          }
        });

      });

    });
  </script>
@endsection

