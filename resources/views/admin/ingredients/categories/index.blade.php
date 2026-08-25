@extends('layouts.admin')

@section( 'title', 'Ingredient Categories' )

@section('content-header') 

INGREDIENT CATEGORIES

@endsection

@section('content')
  @include('notification.notify')
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">Ingredient Categories</b>
          <a href="{{ route('admin.ingredient.category.create') }}" class="btn btn-default pull-right">Add Ingredient Category</a>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="categoriesTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Color</th>
                <th>Created At</th>
                <th data-orderable="false" class="text-center">Status</th>
                <th data-orderable="false" class="text-center">Action</th>
              </tr>
            </thead>            
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="trailorModal" tabindex="-1" role="dialog" aria-labelledby="trailorModal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <!-- 16:9 aspect ratio -->
          <div class="embed-responsive embed-responsive-16by9" id="trailer-box">
            
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')

  <script type="text/javascript">
    $(document).ready( function() {

      var table = $("#categoriesTable").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "{{ route('admin.ingredient.category.list') }}",
          type: 'GET',
        }
      });

      // Delete event
      $(document).on( 'click', '.delete', function(e) {
        e.preventDefault();
        var id = $(this).attr("id");

        swal({
          title: "Sure want to delete?",
          text: "You will not be able to recover this once deleted!",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $.ajax({
              url: "{{ url('admin/ingredient/categories/delete') }}/"+id,
              type: 'DELETE',
              data: { _token: "{{ csrf_token() }}" },
              dataType: 'json',
              success: function( resp )
              {
                if(resp.error == false){
                  toastr.success(resp.message).css("width","100%");
                  table.ajax.reload();
                }  else {
                  toastr.error(resp.message).css("width","100%");
                }
                table.ajax.reload();
              }
            });
          } 
          else {
            swal("Cancelled", "Your category is safe :)", "error");
          }
        });
      });

      // Play trailer video
      $(document).on( 'click', '.play-trailer', function(e) {
        e.preventDefault();
        var id = $(this).attr("id");

        $.ajax({
          url: "{{ url('admin/event/trailer') }}/"+id,
          type: 'GET',
          dataType: 'json',
          success: function( resp )
          {
            console.log( resp );
            if(resp.error == false) {

              var html_data = '<video width="100%" height="auto" controls id="myvideo" >';
              html_data += '<source src="'+ resp.video_src +'" >';
              html_data += '</video>';

              $("#trailer-box").empty();
              $("#trailer-box").html( html_data );
              $("#trailorModal").modal("show");
            }  else {
              toastr.error(resp.message).css("width","100%");
            }
          }
        });

      });

    });
  </script>
@endsection
