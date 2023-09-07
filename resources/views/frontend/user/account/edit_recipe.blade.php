@extends('frontend.templates.frontend')
@section('content')
  <style type="text/css">
    .cke_reset{
      width: 100% !important;
    }
    .valError {
      margin-top: 0px;
    }
  </style>
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-9">
            <h2 class="box-title">Edit Recipe</h2>
            @include('notification.notify')
            <form name="edit_recipe" id="edit_recipe"  method="POST" enctype="multipart/form-data">
              {{--<input type="hidden" name="_method" value="PUT">--}}
              <input type="hidden" name="edit_id" id="edit_id" value="{{ $recipe[0]['id'] }}">
              <div class="row">
                <div class="col-md-6">
                  <label class="form-label">Title <span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="title" id="title" class="form-control input-border"
                           placeholder="Recipe title" value="{{$recipe[0]['title']}}">
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Cuisine <span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <?php

                    $occupations = DB::table('occupations')->where('status', 1)->get();
                    ?>
                    <select name="select_category" id="select_category"
                            class="form-control custom-select input-border " autocomplete="off">
                      <option value="" selected disabled>Select Type</option>
                      @foreach( $occupations as  $occupation )
                        <option <?php if ($occupation->id == Auth::user()->occupation) {
                          echo "Selected";
                        } ?> value="{{$occupation->id}}" @if($recipe[0]['category_id']==$occupation->id) selected @endif>{{ $occupation->name or '' }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Meal <span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <select name="meal[]" id="meal" class="form-control custom-select input-border" autocomplete="off" multiple>
                      <option disabled hidden>Select Meal</option>
                      @foreach( $meal as $key => $value )
                        <option   value="{{ $value['id'] }}" @if(in_array($value['meal_name'],$mealData)) selected @endif>{{ ucfirst( $value['meal_name'] ) }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Dish<span class="valError">*</span></label>
                  <div class="input-group mb-3"> 
                    <select name="dish" id="dish" class="form-control custom-select input-border" autocomplete="off">
                      <option selected disabled>Select Dish</option>
                      @foreach( $dish as $key => $value )
                        <option value="{{ $value['id'] }}" @if($recipe[0]['dish']==$value['id']) selected @endif>{{ ucfirst( $value['dish_name'] ) }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label"> Diet<span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <select name="diet[]" id="diet" class="form-control custom-select input-border" autocomplete="off" multiple>
                      <option disabled hidden>Select Diet</option>
                      @foreach( $diet as $key => $value )
                        <option   value="{{ $value['id'] }}" @if(in_array($value['diet_name'],$dietData)) selected @endif>{{ ucfirst( $value['diet_name'] ) }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label"> Cuisine<span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <select name="cuisine[]" id="cuisine" class="form-control custom-select input-border" autocomplete="off" multiple>
                      <option disabled hidden>Select Cuisine</option>
                      @foreach( $cuisine as $key => $value )
                        <option   value="{{ $value['id'] }}" @if(in_array($value['cuisine_name'],$cuisineData)) selected @endif>{{ ucfirst( $value['cuisine_name'] ) }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Spice Level<span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <select name="select_spice_level" id="select_spice_level"
                            class="form-control custom-select input-border " autocomplete="off">
                      <option value="" selected disabled>Select Spice Level</option>
                      <option value="Mild" @if($recipe[0]['spice_level'] == 'Mild') selected @endif>Mild - 🌶</option>
                      <option value="Medium" @if($recipe[0]['spice_level'] == 'Medium') selected @endif>Medium - 🌶️🌶</option>
                      <option value="Hot" @if($recipe[0]['spice_level'] == 'Hot') selected @endif>Hot- 🌶️🌶️🌶</option>
                      <option value="Very Hot" @if($recipe[0]['spice_level'] == 'Very Hot') selected @endif>Very Hot- 🌶️🌶️🌶️🌶</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Preparation Time (In Minutes)<span
                            class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="prep_time" id="prep_time" class="form-control input-border "
                           placeholder="Preparation Time (In Minutes)" value="{{$recipe[0]['prep_time']}}">
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Cook Time (In Minutes)<span
                            class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="cook_time" id="cook_time" class="form-control input-border "
                           placeholder="Cook Time (In Minutes)" value="{{$recipe[0]['cook_time']}}">
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Cooling Time (In Minutes)<span
                            class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="cool_time" id="cool_time" class="form-control input-border "
                           placeholder="Cooling Time (In Minutes)" value="{{$recipe[0]['cool_time']}}">
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Course<span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="course" id="course" class="form-control input-border "
                           placeholder="Course Name" value="{{$recipe[0]['course']}}">
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Servings <span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="servings" id="servings" class="form-control input-border "
                           placeholder="Servings" value="{{$recipe[0]['servings']}}">
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Calories <span class="valError">*</span></label>
                  <div class="input-group mb-3">
                    <input type="text" name="calories" id="calories" class="form-control input-border "
                           placeholder="Calories" value="{{$recipe[0]['calories']}}">
                  </div>
                </div>
              </div>

              <label class="form-label">Equipments <span class="valError">*</span></label>
              <div class="input-group mb-3">
                                <textarea class="form-control input-border ckeditor" rows="1" id="equipment"
                                          name="equipment"
                                          placeholder="Equipments needed to make this recipe">{!! $recipe[0]['equipment'] !!}</textarea>
              </div>

              <label class="form-label">Ingredients <span class="valError">*</span></label>
              <div class="input-group mb-3">
                                <textarea class="form-control input-border ckeditor" rows="1" id="ingredients"
                                          name="ingredients"
                                          placeholder="Ingredients needed to make this recipe">{!! $recipe[0]['ingredients'] !!}</textarea>
              </div>
              <label class="form-label">Instructions <span class="valError">*</span></label>
              <div class="input-group mb-3">
                                <textarea class="form-control input-border ckeditor" rows="1" id="instructions"
                                          name="instructions"
                                          placeholder="Instructions to make this recipe">{!! $recipe[0]['instructions'] !!}</textarea>
              </div>

              <label class="form-label">Nutrition <span class="valError">*</span></label>
              <div class="input-group mb-3">
                                <textarea class="form-control input-border ckeditor" rows="1" id="nutrition"
                                          name="nutrition"
                                          placeholder="Nutritions in this recipe">{!! $recipe[0]['nutrition'] !!}</textarea>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <label class="form-label">Feature Image</label>
                  <input type="file" name="image" id="file-input" accept="image/*" onchange="return imagePreview()">
                  <div id="imagePreview" class="pt-3">
                    <img src="{{$recipe[0]['feature_image']}}" width="150">
                  </div>
                </div>
              </div>

              <div class="text-center mt-5 mb-4">
                <textarea style="display: none" name="equipment_data" id="equipment_data"></textarea>
                <textarea style="display: none" name="ingredient_data" id="ingredient_data"></textarea>
                <textarea style="display: none" name="instruction_data" id="instruction_data"></textarea>
                <textarea style="display: none" name="nutrition_data" id="nutrition_data"></textarea>

                <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" onclick="savedata()">Submit</button>
                <button type="reset" class="btn btn-default big-btn black-btn min-wid-btn">RESET
                </button>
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

@push('scripts')
@endpush

@section('page-script')
  <script type="text/javascript">
    function savedata(){
      var equipment_body = CKEDITOR.instances['equipment'].getData();
      document.getElementById("equipment_data").innerHTML=equipment_body;

      var ingredient_body = CKEDITOR.instances['ingredients'].getData();
      document.getElementById("ingredient_data").innerHTML=ingredient_body;

      var instruction_body = CKEDITOR.instances['instructions'].getData();
      document.getElementById("instruction_data").innerHTML=instruction_body;

      var nutrition_body = CKEDITOR.instances['nutrition'].getData();
      document.getElementById("nutrition_data").innerHTML=nutrition_body;
    }
    function imagePreview() {
      var fileInput = document.getElementById('file-input');
      var filePath = fileInput.value;
      // Allowing file type
      var allowedExtensions =
              /(\.jpg|\.jpeg|\.png|\.gif)$/i;
      // Image preview
      if (fileInput.files && fileInput.files[0]) {
        $('#errormessage3').hide();
        //document.getElementById('imagePreview').style.display='block';

        var reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById(
                  'imagePreview').innerHTML =
                  '<img src="' + e.target.result
                  + '" height="150px" width="150px"/>';
        };
        reader.readAsDataURL(fileInput.files[0]);
      }
    }

    $(document).ready(function () {
      $('#meal').select2();
      $('#diet').select2();
      $('#cuisine').select2();
      $('#occupation').select2();

      // Upload recipe form validation
      $("#edit_recipe").validate({
        errorClass: "valError",
        rules: {
          title: {
            required: true
          },
          select_category: {
            required: true
          },
          prep_time: {
            required: true,
            number: true,
            min:0
          },
          cook_time: {
            required: true,
            number: true,
            min:0
          },
          cool_time: {
            required: true,
            number: true,
            min:0
          },
          course: {
            required: true,
          },
          servings: {
            required: true,
          },
          calories: {
            required: true,
          },
          dish: {
            required: true,
          },
          diet: {
            required: true,
          },
          meal: {
            required: true,
          },
          cuisine: {
            required: true,
          }
        },
        messages: {
          title: {
            required: "Title is required!"
          },
          select_category: {
            required: "Category is required!"
          },
          prep_time: {
            required: "Preparation is required!"
          },
          cook_time: {
            required: "Cooking Time is required!"
          },
          cool_time: {
            required: "Cooling is required!"
          },
          course: {
            required: "Course Name is required!"
          },
          servings: {
            required: "Servings are required!"
          },
          calories:{
            required: "Calories are required!"
          },
          dish: {
            required: "Dish are required!"
          },
          diet: {
            required: "Diet are required!"
          },
          meal: {
            required: "Meal are required!"
          },
          cuisine: {
            required: "Cuisine are required!"
          }
        }
      });

      // Upload recipe
      $(document).on( 'submit', '#edit_recipe', function(e) {
        var id =$("#edit_id").val();
        e.preventDefault();
        if( $(this).valid() ) {

          $.ajax({
            type: "POST",
            url: "{{ url('user/recipeUpdate') }}/"+id,
            data: new FormData( this ),
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "JSON",
            cache: false,
            processData: false,
            contentType: false,
            success: function( resp )
            {
              console.log( resp );
              if( resp.error == false ) {
                window.location = '{{ route('user.userRecipes') }}'
                toastr.success( resp.message );
              }else{
                toastr.error( resp.message );
                window.location.reload();
              }
            }
          });
        }
      });
    });
  </script>
@endsection