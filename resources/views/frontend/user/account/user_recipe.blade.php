@extends('frontend.templates.frontend')
@section('content')
  <style type="text/css">
    .div-video {
      position: relative;
      z-index: 1;
      height: 150px;
      overflow: hidden;
    }
    a{color: black;}
    .valError {margin-top:0px;}
  </style>
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper">
      <div class="container">
        <div class="row">
          <div class="col-6">
            <h2 class="box-title">Recipes</h2>
          </div>
          <div class="col-6">
            <a href="{{route('user.userAddRecipes')}}" class="btn btn-default message-btn" id="{{ $user_id }}"><img src="{{ asset('frontend/images/plus-icon.png') }}" alt="" class="img-fluid email-icon ">Add Recipe</a>
          </div>
        </div>
        <div class="row align-items-center">
          @if( count( $user_recipes ) > 0 )
            <?php $i=0; ?>
            @foreach( $user_recipes as $key => $value )
              <?php $i++;
                $recipe_id=Crypt::encrypt( $value['id']);
              ?>
              <div class="col-md-3 col-sm-6 pr-1 pl-1 text-center mt-3">
                <div class="div-video">
                  <a href="{{route('user.viewRecipe',['id'=>$recipe_id])}}"><img @if($value['feature_image']) src="{{$value['feature_image']}}"  @else src="{{asset('/images/live_stream.jpg')}}" @endif width="265"></a>
                </div>
                <a href="{{route('user.viewRecipe',['id'=>$recipe_id])}}"><h4 class="sml-ttl">{{ ucWords( $value['title'] ) }}</h4></a>
                <a href="{{route('user.viewRecipe',['id'=>$recipe_id])}}"><h6>{{ucWords( getOccupation($value['category_id']) )}}</h6></a>
              </div>
            @endforeach
          @else
            <div class="col-md-12">
              <div class="alert alert-danger mt-20"><strong>No Recipes Uploaded!</strong></div>
            </div>
          @endif
        </div>
      </div>
    </section>
    <!-- / inner page content -->
  </div>
@endsection
@push('styles')
  <link rel="stylesheet" type="text/css" href="{{ asset('common/plugins/timepicki/css/timepicki.css') }}">
@endpush
@push('scripts')
  <script src="{{ asset('frontend/js/moment.min.js') }}"></script>
  <script src="{{ asset('frontend/js/fullcalendar.min.js') }}"></script>
  <script src="{{ asset('common/plugins/timepicki/js/timepicki.js') }}"></script>
@endpush