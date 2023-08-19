@extends('layouts.admin')

@section('title', 'Privacy Content')

@section('content-header', 'Privacy Content')

@section('styles')

@endsection

@section('content')

@include('notification.notify')

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <form name="formCMS" id="formCMS" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id" value="{{$id}}">
        <div class="box-body">
          
          <div class="form-group">
            <label for="exampleInputEmail1">Content <span class="valError">*</span></label>
            <textarea name="cktext" id="editor1" class="form-control" placeholder="Enter category name">{{ $content }}</textarea>
            <div id="div-cktext"></div>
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
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script src="{{ asset('admin-css/plugins/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('common/js/toastr.min.js') }}"></script>
<script>
  $(document).ready( function () {

    CKEDITOR.replace('editor1');

    $('#formCMS').validate({
      ignore: [],
      debug: false,
      errorClass: 'valError',
      rules: {
        cktext:{
          required: function(textarea) {
           CKEDITOR.instances[textarea.id].updateElement();
           var editorcontent = textarea.value.replace(/<[^>]*>/gi, '');
           return editorcontent.length === 0;
         },
        }
      },
      messages: {
        cktext: {
          required: "Content is required!",
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "cktext" ) {
          error.insertAfter( "#div-cktext" )
        } else {
          error.insertAfter( element )
        }
      }
    });

    // Submit occupation form
    $("#formCMS").submit( function(e) {
      e.preventDefault();

      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "{{ route('admin.cms.save-privacy') }}",
          data: new FormData(this),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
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
