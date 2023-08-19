

<?php $__env->startSection('content'); ?>
  <div id="main-content">
    <section class="common-padding mt-135">
      <div class="container-fluid custom-width-fluid more-padding">
        <div class="row mb-1">
          <div class="col-sm-12 col-md-8 col-12">
            <h2 class="section-title">SESSION BOOKING <span class="title-gradient"></span></h2>
          </div>
        </div>
        <hr class="border-color mt-0">
        <div class="container">
          <div id='calendar'></div>
        </div>
      </div>
    </section>
  </div>

  <!-- modal-booking-form -->
  <div class="modal fade" id="booking-listing" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Session List</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="table-responsive" id="events-listing-section">
            <table class="table table-striped" id="event-table">
              <thead>
                <tr>
                  <th>HOST</th>
                  <th>EVENT</th>
                  <th>DATE</th>
                  <th>AMOUNT</th>                  
                  <th>ACTION</th>                                            
                </tr>
              </thead>
              <tbody id="event-table-body">                
              </tbody>
            </table>
          </div>              
        </div>
      </div>
    </div>
  </div>
  <!-- / modal-booking-form -->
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
  <script src="https://cdn.jsdelivr.net/npm/moment@2.24.0/min/moment.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.10.2/dist/fullcalendar.min.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
  
  <script type="text/javascript">

    $('#datepicker').datepicker({
      uiLibrary: 'bootstrap4'
    });
    
    $('.tm-picker').timepicker({
      uiLibrary: 'bootstrap4'
    });

    $(document).ready( function() {

      var table = $("#event-table").DataTable({
        'pageLength' : 5,
        'paging'      : true,
        'searching'   : true,
        'ordering'    : true,
        'serverside'  : true,
        'processing'  : true,
        'autoWidth'   : true,
        'data': []
      });

      var date = new Date();
      var d = date.getDate();
      var m = date.getMonth();
      var y = date.getFullYear();

      var session_data = <?php echo json_encode($session_array) ?>;

      var event_array = session_data;

      $('#calendar').fullCalendar({
        themeSystem: 'bootstrap4',
        header: {
          left: 'prev,next today',
          center: 'title',
          right: 'month,agendaWeek,agendaDay,listMonth'
        },
        weekNumbers: true,
        eventLimit: true, // allow "more" link when too many events
        selectable: true,
        editable: false,
        events: event_array,
        eventClick:function(event) {
          var sel_date = event.start._i;

          $.ajax({
            url:"<?php echo e(route('user.filterByDate')); ?>",
            type:"POST",
            data:{sel_date:sel_date},
            dataType: "JSON",
            success:function( resp )
            {
              if( resp.error == false ) {
                var data = resp.data;
                table.clear().draw();
                table.rows.add(data);
                table.columns.adjust().draw();
                $("#booking-listing").modal( "show" );
              }
            }
          });
        },
        navLinks: true,
        eventLimit: true,
        select: function (start, end, jsEvent, view) {
          $("#booking-form").modal("show");
          $("#session_date").val( $.fullCalendar.formatDate( start, "YYYY-MM-DD") );
        }
      });
    });

  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>