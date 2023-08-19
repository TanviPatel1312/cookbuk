@extends('layouts.admin')

@section( 'title', 'FAQ' )

@section('content-header') 

FAQs

@endsection

@section('content')
  @include('notification.notify')
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">FAQs</b>
          <a href="{{ route('admin.faq.create') }}" class="btn btn-default pull-right">Add FAQ</a>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="faqTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>#ID</th>
                <th>Title</th>
                <th>Description</th>
                <th data-orderable="false" class="status">Status</th>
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

      var table = $("#faqTable").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "{{ route('admin.faq.list') }}",
          type: 'GET',
        }
      });

      // Delete faq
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
            url: "{{ url('admin/faq/delete') }}/"+id,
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
          swal("Cancelled", "Your file is safe :)", "error");
        }
      });      
    });

    });
  </script>
@endsection
