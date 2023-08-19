<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- filter category page -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">HISTORY <span class="title-gradient"></span></h2>
        </div>
        <div class="col-sm-12 col-md-6 col-12 text-right text-left-mob">
          <a href="#" class="btn btn-default"><img src="<?php echo e(asset('frontend/images/wallet-icon.png')); ?>" alt="" class="img-fluid mr-1 wallet-icon"> Total Wallet: $<?php echo e($wallet_total); ?></a>
        </div>
      </div>
      <hr class="border-color mt-0">
      <div class="row">
        <div class="col-xl-2 col-lg-3 col-md-3">
          <div class="left-sidebar">
            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
              <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true"><span class="calendar-icon"></span>TODAY</a>
              <a class="nav-link weekly-tab" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false"><span class="calendar-icon"></span>WEEKLY</a>
            </div>
          </div>
        </div>
        <div class="col-xl-10 col-lg-9 col-md-9">
          <div class="tab-content" id="v-pills-tabContent">
            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
              <h3>TODAY</h3>
              <hr class="mt-0">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>NAME</th>
                      <th>AMOUNT</th>
                      <th>CALL TIME</th>
                      <th>CALL DURATION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if( count( $today_history ) > 0 ): ?>
                      <?php foreach( $today_history as $key => $value ): ?>
                        <tr>
                          <td><?php echo e(strtoupper( $value['viewer']['name'] )); ?></td>
                          <td class="josefin-font"><?php echo e($value['currency']); ?><?php echo e(number_format( $value['amount'], 2 )); ?> </td>
                          <td class="josefin-font"><span class="time-text"><?php echo e(date("H:i:s A", strtotime( $value['viewer']['start_time'] ) )); ?></span></td>
                          <?php
                            $minutes = $value['minutes'];

                            $hours = str_pad( floor($minutes / 60), 2, '0', STR_PAD_LEFT );
                            $minutes = str_pad( ($minutes -   floor($minutes / 60) * 60), 2, '0', STR_PAD_LEFT );
                            $seconds = "00";
                          ?>
                          <td class="josefin-font"><?php echo e($hours.':'.$minutes.':'.$seconds); ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="4">No payment found!</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
              <div class="weekly-table">
                <div class="row align-items-center ">
                  <div class="col-md-8">
                    <h3>WEEKLY</h3>
                  </div>
                  <div class="col-md-4 text-right">
                    <p>Weekly Earnings</p>
                  </div>
                </div>
                <hr class="mt-0">
              </div>                            
              <div class="table-responsive weekly-table">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>DATE</th>
                      <th>AMOUNT</th>
                      <th class="days-text">
                        <span>M</span><span>T</span> <span>W</span> <span> T</span> <span> F</span> <span>S</span><span>S</span>
                      </th>
                    </tr>
                  </thead>
                  <tbody id="weekly-history">
                    <?php if( count( $weekly ) > 0 ): ?>
                      <?php foreach( $weekly as $key => $value ): ?>
                        <tr id="<?php echo e($value['start_date'].':'.$value['end_date']); ?>" class="history-detail-row">
                          <td><?php echo e(date( "M d", strtotime( $value['start_date'] ) )); ?> - <?php echo e(date( "M d", strtotime( $value['end_date'] ) )); ?></td>
                          <td class="josefin-font">$<?php echo e(number_format( $value['week_amount'], 2 )); ?></td>
                          <td>
                            <div id="chart_div<?php echo e($key); ?>"></div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="3">No payment history exists!</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
              <!-- Weekly Details on click of week -->
              <div class="history-detail">
                <h3>WEEKLY</h3>
                <hr class="border-color">
                <p><img src="<?php echo e(asset('frontend/images/calendar-icon.png')); ?>" alt="" class="img-fluid"><span id="date_range"></span> <span class="doller-text" id="week_amount"></span></p>
                <div class="history-chart">
                  <div id="chart_div5" class="chart"></div>
                </div>
                <div class="row justify-content-center mt--60">
                  <div class="col-xl-8">
                    <hr class="border-color">
                    <div class="row">
                      <div class="col-md-4">
                        <a href="#" class="single-box-history">
                          <p>EARNINGS <span class="value-text" id="week_earning"></span></p>
                        </a>
                      </div>
                      <div class="col-md-4">
                        <a href="#" class="single-box-history">
                          <p>ONLINE <span class="value-text"id="week_online_time"></span></p>
                        </a>
                      </div>
                      <div class="col-md-4">
                        <a href="#" class="single-box-history">
                          <p>CALLS <span class="value-text" id="week_calls"></span></p>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Weekly Details on click of week -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- / filter category page -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://www.gstatic.com/charts/loader.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>
  <script>
    google.charts.load('current', { packages: ['corechart', 'bar'] });
    google.charts.setOnLoadCallback(drawBasic);

    function drawBasic( histdata )
    {
      var hist_data = <?php echo json_encode($weekly) ?>;

      if( hist_data.length > 0 )
      {
        for( var i = 0; i < hist_data.length; i++ ) {
          var cur_week_data = hist_data[i].data;

          var chart_data = [];
          for( var j = 0; j < cur_week_data.length; j++ ) {     
            chart_data[j] = [cur_week_data[j].date,cur_week_data[j].total_users];
          }

          console.log( chart_data );

          var data = new google.visualization.DataTable();
          data.addColumn('string', '');
          data.addColumn('number');

          data.addRows( chart_data );

          var options = {
            'title': '',
            legend: 'none',
            'backgroundColor': 'transparent',
            'width': 400,
            'height': 120,
            bar: { gap: "40%" },
            hAxis: {
              textStyle: { color: '#FFF', fontName: 'josefin sans', fontSize: 15, },
              gridlines: {
                color: 'transparent'
              },
            },
            vAxis: {
              textStyle: { color: '#161618' },
              gridlines: {
                color: 'transparent'
              },
              baselineColor: 'transparent',
            },
            colors: ['#452AC2']
          };

          var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'+i));
          chart.draw(data, options);

          var chart_data = [];
        }
      }
    }

    $(".history-detail-row").click(function(e) {

      e.preventDefault();
      var dates = $(this).attr("id");

      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.getpaid.week.History')); ?>",
        data: { dates:dates },
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          var data = resp.data;

          $("#date_range").empty();
          $("#date_range").html( data.date_range );

          $("#week_amount").empty();
          $("#week_amount").html( "$"+data.week_amount );

          $("#week_earning").empty();
          $("#week_earning").html( "$"+data.week_amount );

          $("#week_online_time").empty();
          $("#week_online_time").html( data.week_online_time );

          $("#week_calls").empty();
          $("#week_calls").html( data.week_calls );

          google.charts.load('current', { packages: ['corechart', 'bar'] });
          google.charts.setOnLoadCallback(drawBasic);

          var cur_week_data = data.data;

          var chart_data = [];
          for( var j = 0; j < cur_week_data.length; j++ ) {     
            chart_data[j] = [cur_week_data[j].date,cur_week_data[j].total_users];
          }

          console.log( chart_data );

          function drawBasic() {
            var weekdata = new google.visualization.DataTable();
            weekdata.addColumn('string', '');
            weekdata.addColumn('number');
            weekdata.addRows( chart_data );
            var options5 = {
              'title': '',
              legend: 'none',
              'backgroundColor': 'transparent',
              'width': "100%",
              'height': "100%",
              bar: { gap: "40%" },
              hAxis: {
                textStyle: { color: '#FFF', fontName: 'josefin sans', fontSize: 15, },
                gridlines: {
                  color: 'transparent'
                },
              },
              vAxis: {
                textStyle: { color: '#161618' },
                gridlines: {
                  color: 'transparent'
                },
                baselineColor: 'transparent',
              },
              colors: ['#452AC2']
            };
            var chart5 = new google.visualization.ColumnChart(document.getElementById('chart_div5'));
            chart5.draw(weekdata, options5);
          }

          $('.history-detail').show();
          $('.weekly-table').hide();
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>