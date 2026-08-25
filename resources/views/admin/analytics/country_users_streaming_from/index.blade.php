@extends('layouts.admin')

@section( 'title', 'Country Users Streaming From' )

@section('content-header')

{{ $title }}

@endsection

@section('content')
  @include('notification.notify')
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">{{ $title }}</b>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="adsTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>Country</th>
                <th>Image</th>
                <th>Name</th>
                <th>Email</th>
                <th>Categories</th>
                <th>Streamed For</th>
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

      var table = $("#adsTable").DataTable({
        'pageLength' : 50,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "{{ route('admin.analytics.country_users_streaming_from_data') }}",
          type: 'GET',
        }
      });

      setInterval( function () {
        table.ajax.reload();
      }, 30000 );
    });
  </script>
@endsection
