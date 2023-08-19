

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

<?php $__env->startSection('page-script'); ?>

<script>

  var remaining_seconds = <?php echo $remaining_seconds ?>;

  var id = "<?php echo e($id); ?>";
  var c_id  = "<?php echo e($c_id); ?>";
  var w_id = "<?php echo e($w_id); ?>";
  var subscriber_minutes = "<?php echo e($subscriber_minutes); ?>";
  var publisher_id = "<?php echo e($publisher_id); ?>";
  var ad_complete_time = "<?php echo e($ad_complete_time); ?>";

  var ad_url = "<?php echo e(url('subscriber-ad')); ?>?id="+ id + "&c_id="+ c_id + "&w_id=" + w_id + "&subscriber_minutes=" + subscriber_minutes+ "&ad_complete_time="+ ad_complete_time + "&publisher_id="+ publisher_id;

  $(document).ready(function() {

    var vid = "<?php echo e(Request::get('id')); ?>";

    // Get Session start date
    var ct = new Date();
    session_start_time = new Date( ct.getTime() + remaining_seconds );

    // Set the date we're counting down to
    var countDownDate = new Date( session_start_time ).getTime();

    // Update the count down every 1 second
    var x = setInterval(function() {

      // Get today's date and time
      var now = new Date().getTime();

      // Find the distance between now and the count down date
      var distance = countDownDate - now;

      // Time calculations for days, hours, minutes and seconds
      var days = Math.floor(distance / (1000 * 60 * 60 * 24));
      var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((distance % (1000 * 60)) / 1000);

      // Output the result in an element with id="countdown_wait"
      document.getElementById("countdown_wait").innerHTML =  hours + "h " + minutes + "m " + seconds + "s " ;

      // If the count down is over, write some text 
      if( distance <= 0 ) {
        document.getElementById("countdown_wait").innerHTML =  "0h 0m 0s";
        window.location.href = ad_url;
        clearInterval(x);
      }
    }, 1000);

  });

  function pad(d) {
    return (d < 10) ? '0' + d.toString() : d.toString();
  }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>