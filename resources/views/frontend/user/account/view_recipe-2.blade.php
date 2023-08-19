@extends('frontend.templates.frontend')
@section('content')
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper mt-0">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-9">
            <h2 class="box-title">View Recipe</h2>
            @include('notification.notify')
            <form name="add_recipe" id="add_recipe" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="id" id="id" value="{{ Auth::id() }}">
              <div class="row">
                <div class="col-md-12">
                  <label class="form-label">Title</label>
                  <div class="input-group mb-3">{{$recipe[0]['title']}}</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Cuisine</label>
                  <div class="input-group mb-3">{{getOccupation($recipe[0]['category_id'])}}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Preparation Time</label>
                  <div class="input-group mb-3">{{$recipe[0]['prep_time']}} Minutes</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Cook Time</label>
                  <div class="input-group mb-3">{{$recipe[0]['cook_time']}} Minutes</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Cooling Time</label>
                  <div class="input-group mb-3">{{$recipe[0]['cool_time']}} Minutes</div>
                </div>
                  <div class="col-md-6">
                    <label class="form-label">Total Time</label>
                    <div class="input-group mb-3">{{$recipe[0]['total_time']}} Minutes</div>
                  </div>

                <div class="col-md-6">
                  <label class="form-label">Course</label>
                  <div class="input-group mb-3">{{$recipe[0]['course']}}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Servings</label>
                  <div class="input-group mb-3">{{$recipe[0]['servings']}}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Calories</label>
                  <div class="input-group mb-3">{{$recipe[0]['calories']}}</div>
                </div>
              </div>

              <label class="form-label">Equipments</label>
              <div class="input-group mb-3">{!! $recipe[0]['equipment'] !!}</div>

              <label class="form-label">Ingredients</label>
              <div class="input-group mb-3">{!! $recipe[0]['ingredients'] !!}</div>
              <label class="form-label">Instructions</label>
              <div class="input-group mb-3">{!! $recipe[0]['instructions'] !!}</div>

              <label class="form-label">Nutrition</label>
              <div class="input-group mb-3">{!! $recipe[0]['nutrition'] !!}</div>
              <div class="row">
                <div class="col-md-12">
                  <label class="form-label">Feature Image</label>
                  @if( $recipe[0]['feature_image'] )
                    <div id="animated-thumbnials">
                      <a href="{{ $recipe[0]['feature_image'] }}">
                        <img class="img-responsive" style="height: 100px;" src="{{ $recipe[0]['feature_image'] }}" />
                      </a>
                    </div>
                  @else
                    <div class="alert alert-danger mt-20" style="width: 100%;">
                      <strong>No Feature Image Exists!</strong>
                    </div>
                  @endif
                </div>
              </div>

              <div class="text-center mt-5 mb-4">
                <a href="{{route('user.editRecipe',['id'=>$encrypt_id])}}" class="btn btn-default big-btn black-btn min-wid-btn text-white">EDIT</a>
                <a href="{{ route('user.userRecipes') }}" class="btn btn-default big-btn black-btn min-wid-btn text-white">BACK</a>
                <a id="{{ $recipe[0]['id'] }}" class="btn btn-default big-btn black-btn min-wid-btn text-white delete-recipe" href="javascript:;">DELETE</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
    <!-- / inner page content -->
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('common/js/croppie.js') }}"></script>
  <script src="{{ asset('common/js/jquery.tagsinput.js') }}"></script>
@endpush

@push('styles')
  <link rel="stylesheet" href="{{ asset('common/css/croppie.css') }}">
  <link rel="stylesheet" href="{{ asset('common/css/jquery.tagsinput.css') }}">
@endpush