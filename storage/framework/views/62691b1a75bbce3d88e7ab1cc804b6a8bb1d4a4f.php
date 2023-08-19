<?php $__env->startSection( 'title', 'Earning' ); ?>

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
          <div class="row">
            <div class="col-lg-12">
              <div class="card card-primary card-tabs">

                <div class="card-header p-0 pt-1">
                  <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <li class="nav-item active">
                      <a class="nav-link" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="false">Record Of Earning</a>
                    </li>                    
                  </ul>
                </div>

                <div class="card-body">
                  <div class="tab-content" id="custom-tabs-one-tabContent">

                    <div class="tab-pane fade active in" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                      <div class="row">
                        <div class="box-header">
                          <div class="form-group">
                            <div class="col-lg-6">
                              <!-- <label for="email">Select Date</label>
                              <input type="text" name="sel_date" class="form-control" placeholder="Select date" id="sel_date" required autocomplete="off" value="<?php echo e(date('Y-m-d')); ?>" readonly> -->
                              <div id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                                <i class="fa fa-calendar"></i>&nbsp;
                                <span></span> <i class="fa fa-caret-down"></i>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-body table-responsive">
                          <div class="col-md-12">
                            <table class="table" id="dailyEarningTable" style="width: 100%;">
                              <thead class="thead-dark">
                                <tr>
                                  <th>Date</th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Payment ID</th>
                                  <th>Amount</th>
                                  <th>Admin Earning</th>
                                  <th>User Earning</th>
                                </tr>
                              </thead>
                              <tbody></tbody>
                              <tfoot>
                                <tr>
                                  <th colspan="4">TOTAL</th>
                                  <th style=""></th>
                                  <th></th>
                                  <th></th>
                                </tr>
                              </tfoot>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('admin-css/plugins/daterangepicker/daterangepicker-bs3.css')); ?>">
<script type="text/javascript" src="<?php echo e(asset('admin-css/plugins/daterangepicker/moment.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('admin-css/plugins/daterangepicker/daterangepicker.js')); ?>"></script>


<script type="text/javascript">

  var start = moment();
  var end = moment();
  var sel_date = "<?php echo e(date('Y-m-d')); ?>";
  var table;

  function cb( start, end ) {
    $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
  }  

  /*$('#sel_date').datepicker({
    autoclose:true,
    format : 'yyyy-mm-dd',
  }).on( 'changeDate', function(e) {

    sel_date = $(this).val();
    $.ajax({
      type: "POST",
      url: "<?php echo e(route('admin.analytics.earning_data')); ?>",
      data : {sel_date:sel_date},
      dataType: "JSON",
      success: function(response)
      {
        var data = response.data;
        table.clear().draw();
        table.rows.add(data); // Add new data
        table.columns.adjust().draw();
      }
    });
  });*/

  $(document).ready( function() {

    $('#reportrange').daterangepicker({
      startDate: start,
      endDate: end,
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      }
    }, cb).on( "apply.daterangepicker", function( ev, picker ) {
      start = picker.startDate.format('YYYY-MM-DD');
      end = picker.endDate.format('YYYY-MM-DD');

      sel_date = $(this).val();
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('admin.analytics.earning_data')); ?>",
        data : { start_date:start, end_date:end },
        dataType: "JSON",
        success: function(response)
        {
          var data = response.data;
          table.clear().draw();
          table.rows.add(data); // Add new data
          table.columns.adjust().draw();
        }
      });
    });

    cb(start, end);

    // daily earning records
    table = $("#dailyEarningTable").DataTable({
      'pageLength' : 50,
      'paging'      : true,
      'searching'   : true,
      'ordering'    : false,
      'serverside'  : true,
      'processing'  : true,
      'autoWidth'   : true,
      'lengthMenu'  : [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
      ajax: {
        url: "<?php echo e(route('admin.analytics.earning_data')); ?>",
        type: 'POST',
        data: { start_date:start.format('YYYY-MM-DD'), end_date:end.format('YYYY-MM-DD') }
      },
      "footerCallback": function ( row, data, start, end, display ) {
        var api = this.api();
        nb_cols = api.columns().nodes().length;
        var j = 4;

        while(j < nb_cols){
          var pageTotal = api
          .column( j, { page: 'current'} )
          .data()
          .reduce( function (a, b) {
            return Number(a) + Number(b);
          }, 0 );
          // Update footer
          $( api.column( j ).footer() ).html( pageTotal.toFixed(2) );
          j++;
        }
      },
      "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull ) {
        var colsToHighlight = [];
        for(var i=0; i<2; i++) {
          colsToHighlight.push(parseInt((Math.random() * 10), 10) % 5); // pick up to 3 random columns to highligh, may be less due to collisions
        }
        $(nRow).data('highlightCols', colsToHighlight);
      }
    });

  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>