

<?php $__env->startSection( 'title', 'Ingredients' ); ?>

<?php $__env->startSection('content-header'); ?>
INGREDIENTS
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;">Ingredients</b>
          <a href="<?php echo e(route('admin.ingredient.subcategories.create')); ?>" class="btn btn-default pull-right">Add Ingredient</a>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="categoriesTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

  <script type="text/javascript">
    $(document).ready( function() {

      var table = $("#categoriesTable").DataTable({
        'pageLength' : 20,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "<?php echo e(route('admin.ingredient.subcategories.list')); ?>",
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
              url: "<?php echo e(url('admin/ingredient/subcategories/delete')); ?>/"+id,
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
            swal("Cancelled", "Your category is safe :)", "error");
          }
        });
      });

      // Play trailer video
      $(document).on( 'click', '.play-trailer', function(e) {
        e.preventDefault();
        var id = $(this).attr("id");

        $.ajax({
          url: "<?php echo e(url('admin/event/trailer')); ?>/"+id,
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>