<?php $__env->startSection( 'title', 'Payments Per Country' ); ?>

<?php $__env->startSection('content-header'); ?> 

<?php echo e($title); ?>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary">
        <div class="box-header label-primary">
          <b style="font-size:18px;"><?php echo e($title); ?></b>
        </div>
        <div class="box-body table-responsive">
          <table class="table" id="paymentCountryTable" style="width: 100%;">
            <thead class="thead-dark">
              <tr>
                <th>Country</th>
                <th>Total Payment</th>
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

      var table = $("#paymentCountryTable").DataTable({
        'pageLength' : 50,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
        ajax: {
          url: "<?php echo e(route('admin.analytics.payments_per_country_data')); ?>",
          type: 'GET',
        }
      });

      setInterval( function () {
        table.ajax.reload();
      }, 30000 );
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>