<?php $__env->startSection( 'title', 'Festival Events' ); ?>
<?php $__env->startSection('content-header'); ?>
FESTIVAL EVENTS
<?php $__env->stopSection(); ?>
<link rel="stylesheet" href="<?php echo e(asset('admin-css/ingredients.css')); ?>">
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
  <!-- INGREDIENT MODAL -->
  <div class="modal fade" id="ingredientModal" tabindex="-1" role="dialog" aria-labelledby="ingredientModal" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">View Cooking Ingredients <a id="edit-ingredient" class="float-right btn btn-success">Edit</a></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="accordion" id="accordion-ingredients"></div>
        </div>
      </div>
    </div>
  </div>
  <!-- INGREDIENT MODAL -->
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
    $(document).on( 'click', '.view-ingredients', function(e) {
      e.preventDefault();
      var unique_id = $(this).attr("id");
      //alert('admin/event/get-ingredient/'+unique_id);
      $.ajax({
        type: "GET",
        url: "<?php echo e(url('admin/festival-event/get-eventIngredient')); ?>/"+unique_id,
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          var edit_ingredient_url = "<?php echo e(url('admin/festival-event/edit-eventIngredient')); ?>/"+unique_id;
          //var edit_ingredient_url = "/"+unique_id;

          $("#edit-ingredient").attr( "href", edit_ingredient_url );

          if( resp.error == false ) {

            var data = resp.data;
            var extra = resp.extra;

            var html_data = '';

            for( var i = 0; i < data.length; i++ ) {
              html_data += '<div class="card">';
              html_data += '<div class="card-header" id="headingOne">';
              html_data += '<h5 data-toggle="collapse" data-target="#collapse-'+ data[i].category.id +'" aria-expanded="false">';
              html_data += '<div class="media align-items-center">';
              html_data += '<span class="cate-img-icon"><img src="'+ data[i].category.img_path +'" class="img-fluid" alt=""></span>';

              html_data += '<div class="medi-body">';
              html_data += data[i].category.title;
              html_data += '<span class="text-small"><span id="selected-ingredients">'+ data[i].ingredients.length +'</span>/'+ data[i].cat_total_ingredients +' Ingredients</span>';
              html_data += '</div>';

              html_data += '</div>';
              html_data += '</h5>';
              html_data += '</div>';

              html_data += '<div id="collapse-'+ data[i].category.id +'" class="collapse" data-parent="#accordion-ingredients">';
              html_data += '<div class="card-body ingredients-checkbox">';

              var ingredients = data[i].ingredients;

              for( var j = 0; j < ingredients.length; j++ ) {
                html_data += '<div class="custom-control custom-checkbox">';
                html_data += '<input type="checkbox" checked class="custom-control-input">';
                html_data += '<label class="custom-control-label" for="">'+ ingredients[j].title +'</label>';
                html_data += '</div>';
              }
              html_data += '</div></div></div>';
            }

            if( extra.length > 0 ) {

              var extra_ing_img = "<?php echo e(asset('extra_ingedient.png')); ?>";

              html_data += '<div class="card">';
              html_data += '<div class="card-header" id="headingOne">';
              html_data += '<h5 data-toggle="collapse" data-target="#collapse-extra" aria-expanded="false">';
              html_data += '<div class="media align-items-center">';
              html_data += '<span class="cate-img-icon"><img src="'+ extra_ing_img +'" class="img-fluid" alt=""></span>';

              html_data += '<div class="medi-body">';
              html_data += 'Extra';
              html_data += '<span class="text-small">'+ extra.length +' Ingredients</span>';
              html_data += '</div>';

              html_data += '</div>';
              html_data += '</h5>';
              html_data += '</div>';

              html_data += '<div id="collapse-extra" class="collapse" data-parent="#accordion-ingredients">';
              html_data += '<div class="card-body ingredients-checkbox">';

              for( var j = 0; j < extra.length; j++ ) {
                html_data += '<div class="custom-control custom-checkbox">';
                html_data += '<input type="checkbox" checked class="custom-control-input">';
                html_data += '<label class="custom-control-label" for="">'+ extra[j] +'</label>';
                html_data += '</div>';
              }
              html_data += '</div></div></div>';
            }

            $('#accordion-ingredients').empty();
            $('#accordion-ingredients').html(html_data);

            $("#ingredientModal").modal("show");
          } else {
            toastr.error( resp.message );
            $('#accordion-ingredients').empty();
          }
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>