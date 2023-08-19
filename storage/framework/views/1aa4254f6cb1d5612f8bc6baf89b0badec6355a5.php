

<?php $__env->startSection('content'); ?>
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-7 col-12">
          <h2 class="section-title">USERS WISHLISTED <span class="title-gradient mob-none"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">

      <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12">
          <div class="tab-content" id="v-pills-tabContent">
            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
              <hr class="mt-0">
              <div class="" id="pfm-section">
                <table class="table table-striped" id="user_wishlisted_table">
                  <thead>
                    <tr>
                      <th width="90"></th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Category</th>
                      <th>Country</th>                                            
                    </tr>
                  </thead>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
  <script>
    var unique_id = "<?php echo e($unique_id); ?>";
    $(document).ready( function() {

      /* You Paid datatable */
      var user_wishlisted_table = $("#user_wishlisted_table").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [[10, 25, 50, -1], [10, 25, 50, "All"]],
        ajax: {
          url: "<?php echo e(route('user.group_session.publisher.getuserWishlisted')); ?>",
          type: 'POST',
          data: { unique_id: unique_id }
        }
      });

    });
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>