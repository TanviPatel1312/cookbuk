<?php
use  Carbon\Carbon;
?>


<?php $__env->startSection('title', tr('dashboard')); ?>

<?php $__env->startSection('content-header', tr('dashboard')); ?>

<?php /* <?php $__env->startSection('breadcrumb'); ?>
    <li class="active"><i class="fa fa-dashboard"></i> <?php echo e(tr('dashboard')); ?></a></li>
<?php $__env->stopSection(); ?> */ ?>

<style type="text/css">
  .center-card{
    	width: 30% !important;
	}
  .small-box .icon {
    top: 0px !important;
  }
</style>

<?php $__env->startSection('content'); ?>

<div class="row">
  <!-- Total Users -->

  <div class="col-lg-3 col-xs-6">

    <div class="small-box bg-green">
      <div class="inner">
          <h3><?php echo e($user_count); ?></h3>
          <p><?php echo e(tr('total_users')); ?></p>
      </div>
      
      <div class="icon">
          <i class="fa fa-user"></i>
      </div>

      <a href="<?php echo e(route('admin.users')); ?>" class="small-box-footer">
          <?php echo e(tr('more_info')); ?>

          <i class="fa fa-arrow-circle-right"></i>
      </a>
    </div>
</div>

<!-- Total Moderators -->
</div>


<div class="row">
  <?php if(count($recent_users) > 0): ?>

  <div class="col-md-6">
        <!-- USERS LIST -->
      <div class="box box-danger">

          <div class="box-header with-border">
              <h3 class="box-title"><?php echo e(tr('latest_users')); ?></h3>

              <div class="box-tools pull-right">
                  <!-- <span class="label label-danger">8 New Members</span> -->
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <!-- <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i>
                  </button> -->
              </div>
          </div>

          <!-- /.box-header -->
          <div class="box-body no-padding">
              <ul class="users-list clearfix">
                  <?php foreach($recent_users as $user): ?>
                      <li>
                          <img style="width:60px;height:60px" src="<?php if($user->picture): ?> <?php echo e($user->picture); ?> <?php else: ?> <?php echo e(asset('placeholder.png')); ?> <?php endif; ?>"   onError="this.onerror=null;this.src='<?php echo e(asset('placeholder.png')); ?>';" alt="User Image">
                          <a class="users-list-name"
                           href="<?php echo e(route('admin.users.edit' , $user->id)); ?>"
                            target="_blank"><?php echo e($user->name); ?></a>
                          <span class="users-list-date">
                          <?php echo e($user->created_at->diffForHumans()); ?></span>
                      </li>

                  <?php endforeach; ?>
              </ul>
            <!-- /.users-list -->
          </div>
          <!-- /.box-body -->

          <div class="box-footer text-center">
              <a href="<?php echo e(route('admin.users')); ?>" class="uppercase"><?php echo e(tr('view_all')); ?></a>
          </div>

          <!-- /.box-footer -->
      </div>

        <!--/.box -->
  </div>

  <?php endif; ?>



</div>


<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>

<script type="text/javascript">
    
//-------------
  //- PIE CHART -
  //-------------
  // Get context with jQuery - using jQuery's .get() method.
  var pieChartCanvas = $("#registerChart").get(0).getContext("2d");
  var pieChart = new Chart(pieChartCanvas);
  var PieData = [
    {
      value: <?php echo e($get_registers['web']); ?>,
      color: "#f56954",
      highlight: "#f56954",
      label: "Web"
    },
    {
      value: <?php echo e($get_registers['android']); ?>,
      color: "#00a65a",
      highlight: "#00a65a",
      label: "Andorid"
    },
    {
      value: <?php echo e($get_registers['ios']); ?>,
      color: "#f39c12",
      highlight: "#f39c12",
      label: "iOS"
    }
  ];
  var pieOptions = {
    //Boolean - Whether we should show a stroke on each segment
    segmentShowStroke: true,
    //String - The colour of each segment stroke
    segmentStrokeColor: "#fff",
    //Number - The width of each segment stroke
    segmentStrokeWidth: 1,
    //Number - The percentage of the chart that we cut out of the middle
    percentageInnerCutout: 50, // This is 0 for Pie charts
    //Number - Amount of animation steps
    animationSteps: 100,
    //String - Animation easing effect
    animationEasing: "easeOutBounce",
    //Boolean - Whether we animate the rotation of the Doughnut
    animateRotate: true,
    //Boolean - Whether we animate scaling the Doughnut from the centre
    animateScale: false,
    //Boolean - whether to make the chart responsive to window resizing
    responsive: true,
    // Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
    maintainAspectRatio: false,
    //String - A legend template
    legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>",
    //String - A tooltip template
    tooltipTemplate: "<%=value %> <%=label%> users"
  };
  //Create pie or douhnut chart
  // You can switch between pie and douhnut using the method below.
  pieChart.Doughnut(PieData, pieOptions);
  //-----------------
  //- END PIE CHART -
  //-----------------

   //-----------------------
  //- MONTHLY SALES CHART -
  //-----------------------

  // Get context with jQuery - using jQuery's .get() method.
  var salesChartCanvas = $("#dailyChart").get(0).getContext("2d");
  // This will get the first returned node in the jQuery collection.
  var salesChart = new Chart(salesChartCanvas);

  var salesChartData = {
    labels: [<?php foreach($view['get'] as $date) { echo '"'.date('d M', strtotime($date->created_at)).'",';} ?>],
    datasets: [
      {
        label: "Electronics",
        fillColor: "rgb(210, 214, 222)",
        strokeColor: "rgb(210, 214, 222)",
        pointColor: "rgb(210, 214, 222)",
        pointStrokeColor: "#c1c7d1",
        pointHighlightFill: "#fff",
        pointHighlightStroke: "rgb(220,220,220)",
        data: [<?php foreach($view['get'] as $count) { echo $count->count.',';} ?>]
      }
    ]
  };

  var salesChartOptions = {
    //Boolean - If we should show the scale at all
    showScale: true,
    //Boolean - Whether grid lines are shown across the chart
    scaleShowGridLines: false,
    //String - Colour of the grid lines
    scaleGridLineColor: "rgba(0,0,0,.05)",
    //Number - Width of the grid lines
    scaleGridLineWidth: 1,
    //Boolean - Whether to show horizontal lines (except X axis)
    scaleShowHorizontalLines: true,
    //Boolean - Whether to show vertical lines (except Y axis)
    scaleShowVerticalLines: true,
    //Boolean - Whether the line is curved between points
    bezierCurve: true,
    //Number - Tension of the bezier curve between points
    bezierCurveTension: 0.3,
    //Boolean - Whether to show a dot for each point
    pointDot: false,
    //Number - Radius of each point dot in pixels
    pointDotRadius: 4,
    //Number - Pixel width of point dot stroke
    pointDotStrokeWidth: 1,
    //Number - amount extra to add to the radius to cater for hit detection outside the drawn point
    pointHitDetectionRadius: 20,
    //Boolean - Whether to show a stroke for datasets
    datasetStroke: true,
    //Number - Pixel width of dataset stroke
    datasetStrokeWidth: 2,
    //Boolean - Whether to fill the dataset with a color
    datasetFill: true,
    //String - A legend template
    legendTemplate: "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].lineColor%>\"></span><%=datasets[i].label%></li><%}%></ul>",
    //Boolean - whether to maintain the starting aspect ratio or not when responsive, if set to false, will take up entire container
    maintainAspectRatio: true,
    //Boolean - whether to make the chart responsive to window resizing
    responsive: true
  };

  //Create the line chart
  salesChart.Line(salesChartData, salesChartOptions);

  //---------------------------
  //- END MONTHLY SALES CHART -
  //---------------------------
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>