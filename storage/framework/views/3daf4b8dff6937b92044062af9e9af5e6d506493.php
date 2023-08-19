<?php $__env->startSection('content'); ?>
<div id="main-content">
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-7 col-12">
          <h2 class="section-title">PAYMENT HISTORY <span class="title-gradient mob-none"></span></h2>
        </div>
        <div class="col-sm-12 col-md-5 col-12 text-right text-left-mob">
          <a href="#" class="btn btn-default"><img src="<?php echo e(asset('frontnend/images/wallet-icon.png')); ?>" alt="" class="img-fluid mr-1 wallet-icon"> Total Wallet: $1000.00</a>
        </div>
      </div>
      <hr class="border-color mt-0">

      <div class="row">
        <div class="col-xl-2 col-lg-3 col-md-3">
          <div class="left-sidebar">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
              <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true"><span class="calendar-icon clock-icon"></span>You Paid </a></a>
              <a class="nav-link" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false"><span class="calendar-icon clock-icon"></span>Paid You</a></a>
            </div>
          </div>
        </div>
        <div class="col-xl-10 col-lg-9 col-md-9">
          <div class="tab-content" id="v-pills-tabContent">
            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
              <h3 class="text-uppercase">You Paid</h3>
              <hr class="mt-0">
              <div class="" id="pfm-section">
                <table class="table table-striped" id="pfmTable">
                  <thead>
                    <tr>
                      <th width="90"></th>
                      <th>NAME</th>
                      <th>Time</th>
                      <th>duration</th>
                      <th>amount</th>                                            
                    </tr>
                  </thead>
                  <tbody>                    
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
              <h3 class="text-uppercase">Paid You</h3>                            
              <hr class="mt-0">
              <div class="" id="pfm-section">
                <table class="table table-striped" id="rfmTable">
                  <thead>
                    <tr>
                      <th width="90"></th>
                      <th>NAME</th>
                      <th>Date</th>
                      <th>duration</th>
                      <th>amount</th>                                            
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
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/pagination.css')); ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
  <script src="<?php echo e(asset('admin-css/plugins/datatables/dataTables.bootstrap.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
  <script>
    $(document).ready( function() {

      /* You Paid datatable */
      var pfmtable = $("#pfmTable").DataTable({
        'pageLength' : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [[10, 25, 50, -1], [10, 25, 50, "All"]],
        ajax: {
          url: "<?php echo e(route('user.paidforminutesDB')); ?>",
          type: 'GET',
        }
      });

      /* Received for minutes datatable */
      var rfmtable = $("#rfmTable").DataTable({
        'pageLength'  : 10,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'lengthMenu'  : [[10, 25, 50, -1], [10, 25, 50, "All"]],
        ajax: {
          url: "<?php echo e(route('user.receivedforminutesDB')); ?>",
          type: 'GET',
        }
      });

    });
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>