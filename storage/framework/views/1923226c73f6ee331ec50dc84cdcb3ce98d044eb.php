<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- filter category page -->
  <section class="common-padding mt-135">
    <div class="container-fluid custom-width-fluid more-padding">
      <div class="row mb-3">
        <div class="col-sm-12 col-md-6 col-12">
          <?php if( !empty( $categoryData ) ): ?>
            <h2 class="section-title"><?php echo e($categoryData->name); ?> <span class="title-gradient"></span></h2>
          <?php else: ?>
            <h2 class="section-title">Other<span class="title-gradient"></span></h2>
          <?php endif; ?>
        </div>
      </div>
      <div class="row">
        <?php if( !empty( $categoryData ) ): ?>
          <input type="hidden" name="category_id" id="category_id" value="<?php echo e($categoryData->id); ?>">
        <?php else: ?>
          <input type="hidden" name="category_id" id="category_id" value="0">
        <?php endif; ?>
        <?php if( count( $all_videos ) > 0 ): ?>
          <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="row" id="users-section">
              <?php foreach( $all_videos as $video ): ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                  <div class="single-streamer">
                    <div class="thumb-img">
                        <a class="video-block" style="position: relative"  href="<?php echo e($video['video_url']); ?>">
                            <div class="video-block-main">
                                <video height="150" autoplay muted playsinline><source src="<?php echo e($video['video_url']); ?>"></video>
                                <i class="fa fa-play"></i>
                            </div>
                        </a>
                    </div>
                    <h4><?php echo e(strtoupper( $video['video_title'] )); ?></h4>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <!-- / filter category page -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  $(document).ready( function() {
    var logged_in = "<?php echo e(Auth::check()); ?>";
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>