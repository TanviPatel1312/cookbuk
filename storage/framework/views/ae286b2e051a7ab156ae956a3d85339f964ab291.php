<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- Banner section -->
  <section class="banner-wrapper">
    <div class="container-fluid custom-width-fluid">
      <div class="banner-img">
        <div class="container">
          <div class="banner-content">
            <h4>WELCOME TO MONEY FOR MINUTES</h4>
            <h1>Personalized videos feat. <span class="d-block">your favourite stars</span></h1>
            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. make a type specimen book.</p>
            <a href="#" data-toggle="modal" data-target="#myModal" class="video-btn hvr-pulse-grow">
              <img src="<?php echo e(asset('frontend/images/video-icon.png')); ?>" alt="" class="img-fluid">
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Banner section -->
  <!-- Streamers section -->
  <?php if( count( $all_users ) > 0 ): ?>
    <section class="streamer-wrapper common-padding">
      <div class="container-fluid custom-width-fluid">
        <div class="row align-items-center">
          <div class="col-sm-12 col-md-6 col-6">
            <h2 class="section-title">online <span class="title-gradient"></span></h2>
          </div>
          <div class="col-sm-12 col-md-6 col-6 text-right">
            <?php if( $liveusers_cnt > 5 ): ?>
              <a href="<?php echo e(url('category/0?user_ids='.$user_ids)); ?>" class="see-all-link">SEE ALL <img src="<?php echo e(asset('frontend/images/arrow-right.png')); ?>" alt="" class="img-fluid"></a>
            <?php endif; ?>
          </div>
        </div>
        <div class="row">
          <?php foreach( $all_users as $user ): ?>

          <?php //echo "<pre>";print_r($user);die; ?>
            
            <div class="col-md-3 col-md-5th" >
              <div class="single-streamer">
                <div class="thumb-img" onclick="<?php echo e($user['url']); ?>" style="cursor: pointer;" >
                  <a href="<?php echo e($user['url']); ?>">
                    <img src="<?php echo e($user['picture']); ?>" alt="" class="img-fluid streamer-img">
                  </a>
                  <span class="price">$
                    <?php echo e($user['perminute']); ?>

                    /minute
                  </span>
                </div>
                <h4><?php echo e($user['name']); ?></h4>

                <?php if( $user['description'] == '' ): ?>
                  <p>Lorem Ipsum is simply dummy text industry type specimen book.</p>
                <?php else: ?>
                  <p><?php echo e($user['description']); ?></p>
                <?php endif; ?>
                <?php /* ?>
                <div class="overlay">
                  <a href="{{ $user['url'] }}" class="text view-more-btn">VIEW MORE <span><img src="{{ asset('frontend/images/plus-icon.png') }}" alt="" class="img-fluid"></span></a>
                </div>
                <?php */ ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
  <!-- / Streamers section -->

  <!-- category section -->
  <section class="category-wrapper common-padding">
    <div class="container-fluid custom-width-fluid">
      <h2 class="section-title">CATEGORY <span class="title-gradient"></span></h2>
      <div class="jcarousel-wrapper">
        <div class="jcarousel">
          <ul>
            <?php foreach( $user_occupations as $key => $value ): ?>
              <li>
                <div class="single-category">
                  <a href="<?php echo e(url('category/'.$value['id'])); ?>">
                    <?php if( $value['picture'] == '' ): ?>
                    <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid category-img">
                    <?php else: ?>
                      <img src="<?php echo e($value['picture']); ?>" class="img-fluid category-img">
                    <?php endif; ?>
                  </a>
                  <h4 class="category-name"><?php echo e($value['name']); ?></h4>
                  <?php /* ?>
                  <div class="overlay category-overlay">
                    <a href="{{ url('category/'.$value['id']) }}" class="text view-more-btn">VIEW MORE <span><img src="{{ asset('frontend/images/plus-icon.png') }}" alt="" class="img-fluid"></span></a>
                  </div>
                  <?php */ ?>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <a href="#" class="jcarousel-control-prev"><i class="fa fa-angle-left"></i></a>
        <a href="#" class="jcarousel-control-next"><i class="fa fa-angle-right"></i></a>
        <!-- <p class="jcarousel-pagination"></p> -->
      </div>
    </div>
  </section>
  <!-- / category section -->

  <!-- Category wise user section -->
  <?php if( count( $category_users ) > 0 ): ?>
    <?php foreach( $category_users as $ke => $val ): ?>
      <section class="cricketer-wrapper common-padding">
        <div class="container-fluid custom-width-fluid">
          <div class="row align-items-center">
            <div class="col-sm-12 col-md-6 col-6">
              <h2 class="section-title"><?php echo e($val['category']); ?> <span class="title-gradient"></span></h2>
            </div>
            <div class="col-sm-12 col-md-6 col-6 text-right">
              <?php if( $val['data_cnt'] > 5 ): ?>
                <a href="<?php echo e(url('category')); ?>/<?php echo e($val['category_id']); ?>" class="see-all-link">SEE ALL <img src="<?php echo e(asset('frontend/images/arrow-right.png')); ?>" alt="" class="img-fluid"></a>
              <?php endif; ?>
            </div>
          </div>
          <div class="row">
            <?php $i=0; ?>
            <?php foreach( $val['data'] as $key => $value ): ?>
              <div class="col-md-3 col-md-5th">
                <div class="single-streamer" >
                  <a href="<?php echo e($value['url']); ?>">
                    <img src="<?php echo e($value['picture']); ?>" alt="" class="img-fluid streamer-img">
                  </a>
                  <h4><?php echo e(strtoupper( $value['name'] )); ?></h4>
                  <?php if( $value['description'] == '' ): ?>
                    <p>Lorem Ipsum is simply dummy text industry type specimen book.</p>
                  <?php else: ?>
                    <p><?php echo e($value['description']); ?></p>
                  <?php endif; ?>
                  <?php /* ?>
                  <div class="overlay">
                    <a href="{{ $value['url'] }}" class="text view-more-btn">VIEW MORE <span><img src="{{ asset('frontend/images/plus-icon.png') }}" alt="" class="img-fluid"></span></a>
                  </div>
                  <?php */ ?>
                </div>
              </div>
              <?php $i++;if($i==5) break; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endforeach; ?>
  <?php endif; ?>
  <!-- / Category wise User section -->
  
  <!-- news price text section -->
  <?php /* ?>
  <section class="news-price-wrapper">
    <div class="container z-index">
      <h2>WE HAVE SPECIAL NEWS & PRIZES ONLY
      FOR OUR BIGGEST POISON FANS!</h2>
    </div>
  </section>
  <?php */ ?>
  <!-- / news price text section -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-script'); ?>

<script type="text/javascript">
  $(document).ready( function() {
    
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>