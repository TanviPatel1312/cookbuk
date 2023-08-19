

<?php $__env->startSection( 'title', 'Users' ); ?>

<?php $__env->startSection('content-header'); ?> 

USERS

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">USERS</b>
          <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-default pull-right">Add User</a>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="userTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>#ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Email</th>
                <th>Admin Verified</th>
                <th data-orderable="false" class="status">Status</th>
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

      var table = $("#userTable").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "<?php echo e(route('admin.users.lists')); ?>",
          type: 'GET',
        }
      });

      // Delete occupation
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
              url: "<?php echo e(url('admin/users/delete')); ?>/"+id,
              type: 'GET',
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
            swal("Cancelled", "User is safe :)", "error");
          }
        });      
      });

      // Verify Users by admin
      $(document).on( 'click', '.admin_verify', function(e) {
        e.preventDefault();
        var id = $(this).attr("id");

        swal({
          title: "Sure want to verify the user?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $.ajax({
              url: "<?php echo e(url('admin/users/verify')); ?>/"+id,
              type: 'GET',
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
        });      
      });

      // Un-Verify Users by admin
      $(document).on( 'click', '.admin_unverify', function(e) {
        e.preventDefault();
        var id = $(this).attr("id");

        swal({
          title: "Sure want to unverify the user?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            $.ajax({
              url: "<?php echo e(url('admin/users/unverify')); ?>/"+id,
              type: 'GET',
              data: { _token: "<?php echo e(csrf_token()); ?>" },
              dataType: 'json',
              success: function( resp )
              {
                if( resp.error == false ) {
                  toastr.success(resp.message).css("width","100%");
                  table.ajax.reload();
                }  else {
                  toastr.error(resp.message).css("width","100%");
                }
                table.ajax.reload();
              }
            });
          }
        });      
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>