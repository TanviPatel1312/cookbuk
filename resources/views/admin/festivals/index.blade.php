@extends('layouts.admin')

@section( 'title', 'Festivals' )

@section('content-header') 

FESTIVALS

@endsection

@section('content')
  @include('notification.notify')
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">Festivals</b>
          <a href="{{ route('admin.festival.create') }}" class="btn btn-default pull-right">Add Festival</a>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="festivalTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Date</th>
                <th>Trailor</th>
                <th data-orderable="false" class="text-center">Action</th>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')

  <script type="text/javascript">
    $(document).ready( function() {

      var table = $("#festivalTable").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "{{ route('admin.festival.list') }}",
          type: 'GET',
        }
      });

      // Delete festival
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
            url: "{{ url('admin/festival/delete') }}/"+id,
            type: 'GET',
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
          swal("Cancelled", "Your festival is safe :)", "error");
        }
      });      
    });

    });
  </script>
@endsection
