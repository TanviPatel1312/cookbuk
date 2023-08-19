@extends('frontend.templates.frontend')
@section('content')
  <style>

  </style>
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper recp-main">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-3 text-center">
            <div class="profile-img">
              <img @if($recipe[0]['feature_image']) src="{{$recipe[0]['feature_image']}}"  @else src="{{asset('/images/live_stream.jpg')}}" @endif alt="{{$recipe[0]['title']}}" class="img-fluid">
            </div>
          </div>
          <div class="col-md-9 recp-inner">
            <h2 class="box-title mt-0 mb-0">{{$recipe[0]['title']}}</h2>
            <div class="profile-details">
              {{--<div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span> Title</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['title']}}</li>
                    </ul>
                  </div>
                </div>
              </div>--}}
              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/cuisine.png') }}" alt="" class="img-fluid"></span> Cuisine</p>
                    <ul class="user-data">
                      <li>{{getOccupation($recipe[0]['category_id'])}}</li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/cooking-time.png') }}" alt="" class="img-fluid"></span> Preparation Time</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['prep_time']}} Minutes</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/cooking-time.png') }}" alt="" class="img-fluid"></span> Cook Time</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['cook_time']}} Minutes</li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/cooking-time.png') }}" alt="" class="img-fluid"></span> Cooling Time</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['cool_time']}} Minutes</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/cooking-time.png') }}" alt="" class="img-fluid"></span> Total Time</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['total_time']}} Minutes</li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/meal-course.png') }}" alt="" class="img-fluid"></span> Course</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['course']}}</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/serving.png') }}" alt="" class="img-fluid"></span> Servings</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['servings']}} Servings</li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/calories.png') }}" alt="" class="img-fluid"></span> Calories</p>
                    <ul class="user-data">
                      <li>{{$recipe[0]['calories']}} Kcal</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/cooking-utensils.png') }}" alt="" class="img-fluid"></span> Equipments</p>
                    <ul class="user-data">
                      <li class="recp-editor">@if($recipe[0]['equipment']){!! $recipe[0]['equipment'] !!}@else No Data Available @endif</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/ingredient.png') }}" alt="" class="img-fluid"></span> Ingredients</p>
                    <ul class="user-data">
                      <li class="recp-editor">@if($recipe[0]['ingredients']){!! $recipe[0]['ingredients'] !!}@else No Data Available @endif</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/instructions.png') }}" alt="" class="img-fluid"></span> Instructions</p>
                    <ul class="user-data">
                      <li class="recp-editor">@if($recipe[0]['instructions']){!! $recipe[0]['instructions'] !!}@else No Data Available @endif</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="profile-box">
                    <p><span class=""><img src="{{ asset('frontend/images/nutrition.png') }}" alt="" class="img-fluid"></span> Nutrition</p>
                    <ul class="user-data">
                      <li class="recp-editor">@if($recipe[0]['nutrition']){!! $recipe[0]['nutrition'] !!}@else No Data Available @endif</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="text-center mt-2 mb-4">
                <a href="{{ url('/') }}" class="btn btn-default big-btn black-btn min-wid-btn text-white">BACK</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- / inner page content -->
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('common/js/lightgallery.js') }}"></script>
@endpush

@push('styles')
  <link rel="stylesheet" href="{{ asset('common/css/lightgallery.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/user-card.css') }}" />
@endpush