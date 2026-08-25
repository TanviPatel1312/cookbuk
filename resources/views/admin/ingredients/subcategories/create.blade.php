@extends('layouts.admin')

@section('title', 'Add Ingredient')

@section('content-header', 'Add Ingredient')

@section('content')

@include('notification.notify')

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header label-primary">
        <b style="font-size:18px;">Add New Ingredient</b>
        <a href="{{ route('admin.ingredient.subcategories.index') }}" class="btn btn-default pull-right">View Ingredients</a>
      </div>
      <form name="formIngredientCategory" id="formIngredientCategory" method="POST" enctype="multipart/form-data">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Title <span class="valError">*</span></label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Enter Title of event">
            <div id="div-title"></div>
          </div>

          <div class="form-group">
            <label for="email">Category <span class="restric">*</span></label>
            <select required name="category_id" class="form-control" id="category_id" placeholder="Select user">
              <option selected disabled> Select Category </option>
              @foreach( $categories as $key => $value )
                <option value="{{ $value['id'] }}">{{ $value['title'] }}</option>
              @endforeach
            </select>
            <div id="div-category_id"></div>
          </div>

        </div>
        <!-- /.box-body -->
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('common/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('common/js/toastr.min.js') }}"></script>
<script>
  $(document).ready( function () {
    $('#formIngredientCategory').validate({
      debug: false,
      errorClass: 'valError',
      rules: {
        title: {
          required: true
        },
        category_id: {
          required: true
        }
      },
      messages: {
        title: {
          required: "Title is required!"
        },
        category_id: {
          required: "Category is required!"
        }
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        error.appendTo(element.parent()).addClass('text-danger');
      },
      submitHandler: function (e) {
        $("button[name='submit']").attr("disabled", "disabled").button('refresh');
        return true;
      },
    });

    // Submit Ingredient Category form
    $("#formIngredientCategory").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "{{ route('admin.ingredient.subcategories.save') }}",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href = "{{ route('admin.ingredient.subcategories.index') }}";
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }
    });
  });
</script>

@endsection
