<?php $__env->startSection('content'); ?>

<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-100">
    <div class="container">
      <div class="row mb-1">
        <div class="col-sm-12">
          <div class="text-center">
            <img src="<?php echo e(asset('frontend/images/clock.png')); ?>" class="img-fluid">
          </div>
          <div class="waiting-text">Session will start soon.</div>
          <div class="timer_wait centered" id="countdown_wait"></div>
          <div class="text-center">
            <a href="<?php echo e(route('user.group_session.subscriber.myBookings')); ?>" class="btn btn-default mt-2">BACK TO MY BOOKINGS</a>
          </div>
        </div>
      </div>

      <div class="">
        <div class="term-box">
          
        </div>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset( 'frontend/css/HoldOn.min.css' )); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script type="text/javascript" src="<?php echo e(asset('frontend/js/HoldOn.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>

<script>

  // Get session unique id
  var unique_id = "<?php echo e($grp_session['unique_id']); ?>";
  var w_id = "<?php echo e($waitData['id']); ?>";

  function checkIfHostConnected() {
    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/subscriber/checkHostLive')); ?>/"+unique_id,
      dataType: "json",
      success: function( resp )
      {
        if( resp.error == false ) {
          // Redirect to ad page if publisher is live
          window.location.href = "<?php echo e(url('groupsession/subscriber/ad')); ?>?unique_id="+ unique_id + "&w_id=" +w_id;
        }
      }
    });
  }

  function convertTZ(date, tzString) {
    return new Date((typeof date === "string" ? new Date(date) : date).toLocaleString("en-US", {timeZone: tzString}));
  }

  const date = new Date()

  // Get Session start date
  var session_start_time = "<?php echo e($session_start_time); ?>";

  // Get Session timezone
  var session_timezone = "<?php echo e($session_timezone); ?>";

  // Get User Timezone
  var user_timezone = "<?php echo e($user_timezone); ?>";

  // Set the date we're counting down to
  var countDownDate = new Date( session_start_time ).getTime();

  // Get Session end time
  var session_end_time = "<?php echo e($session_end_time); ?>";

  // Set the date counting down to session end time
  var sessionEndDate = new Date( session_end_time ).getTime();

  // Update the count down every 1 second
  var x = setInterval(function() {
    function convertTZ(date, tzString) {
      return new Date((typeof date === "string" ? new Date(date) : date).toLocaleString("en-US", {timeZone: tzString}));
    }

    const date = new Date()
    // Get today's date and time
    var now = convertTZ(date, user_timezone).getTime();
    //var now = new Date().getTime();

    // Find the distance between now and the session start date
    var distance = countDownDate - now;

    // Find the distance between now and the session end date
    var distance_session_end = sessionEndDate - now;

    // Time calculations for days, hours, minutes and seconds
    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Output the result in an element with id="countdown_wait"
    document.getElementById("countdown_wait").innerHTML =  days + "d " + hours + "h " + minutes + "m " + seconds + "s " ;

    // If the count down is over, check if subscriber is live or not
    if( distance <= 0 ) {
      clearInterval(x);
      document.getElementById("countdown_wait").innerHTML =  '';

      HoldOn.open({
        theme:'sk-folding-cube',
        message:"<h4>Initializing, Please wait...</h4>"
      });

      // Check if publisher is live or not
      var Y = setInterval( function() {

        checkIfHostConnected();

        // Get today's date and time
        var now = new Date().getTime();

        // Find the distance between now and the session end date
        var distance_session_end = sessionEndDate - now;

        if( distance_session_end <= 0 ) {
          HoldOn.close();

          // Output the result in an element with id="countdown_wait"
          document.getElementById("countdown_wait").innerHTML =  "EXPIRED";
          $(".waiting-text").css( "display", "none" );
        }

      }, 1000);
    }
  }, 1000);

  function pad(d) {
    return (d < 10) ? '0' + d.toString() : d.toString();
  }

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>