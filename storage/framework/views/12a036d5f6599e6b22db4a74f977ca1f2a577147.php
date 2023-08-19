

<?php $__env->startSection( 'title', 'Festival Events' ); ?>

<?php $__env->startSection('content-header'); ?> 

FESTIVAL EVENTS

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">Festival Events</b>
          <a href="<?php echo e(route('admin.festival.event.create')); ?>" class="btn btn-default pull-right">Add Festival Event</a>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="eventTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>Festival</th>
                <th>Publisher</th>
                <th>Date</th>
                <th>Timing</th>
                <th>Amount</th>
                <th>Joined</th>
                <th>Wishlisted</th>
                <th data-orderable="false" class="text-center">Action</th>
              </tr>
            </thead>            
          </table>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

  <script type="text/javascript">
    $(document).ready( function() {

      var table = $("#eventTable").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "<?php echo e(route('admin.festival.event.list')); ?>",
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
            url: "<?php echo e(url('admin/festival-event/delete')); ?>/"+id,
            type: 'DELETE',
            data: { _token: "<?php echo e(csrf_token()); ?>" },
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
          swal("Cancelled", "Your event is safe :)", "error");
        }
      });      
    });

    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>