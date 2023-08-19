<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">FAQ's <span class="title-gradient"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">
      <div class="">
        <?php if( count( $faqs ) > 0 ): ?>
          <div class="faqs-box">
            <div id="accordion" class="myaccordion">

              <?php foreach( $faqs as $key => $value ): ?>
                <?php if( ( $key % 2 ) == 0  ): ?>
                  <div class="card">
                    <div class="card-header" id="headingOne">
                      <h2 class="mb-0">
                        <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapse<?php echo e($value['id']); ?>" aria-expanded="false" aria-controls="collapseOne">
                          <?php echo e($value['title']); ?>

                          <span class="fa-stack fa-sm">
                            <i class="fa fa-plus"></i>
                          </span>
                        </button>
                      </h2>
                    </div>
                    <div id="collapse<?php echo e($value['id']); ?>" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                      <div class="card-body">
                        <?php echo html_entity_decode( $value['content'] ); ?>

                      </div>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="card">
                    <div class="card-header grey-faq" id="headingTwo">
                      <h2 class="mb-0">
                        <button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapse<?php echo e($value['id']); ?>" aria-expanded="false" aria-controls="collapseTwo">
                          <?php echo e($value['title']); ?>

                          <span class="fa-stack fa-2x">
                            <i class="fa fa-plus"></i>
                          </span>
                        </button>
                      </h2>
                    </div>
                    <div id="collapse<?php echo e($value['id']); ?>" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion" style="">
                      <div class="card-body">
                        <?php echo html_entity_decode( $value['content'] ); ?>

                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>

            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>
<script type="text/javascript">
  $(document).ready( function() {    
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>