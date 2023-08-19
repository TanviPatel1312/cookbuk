<?php $__env->startSection('content'); ?>
<div id="main-content" class="banner-wrapper">

  <!-- banner section -->
  <section class="category-wrapper common-padding">
    <div class="container-fluid custom-width-fluid">
      <div class="jcarousel-wrapper">
        <div class="jcarousel">
          <ul>
            <?php $count = 0; ?>
            <?php foreach($banners as $banner): ?>
              <li>
                <div class="banner-item">
                  <div class="<?php if (++$count%2== 0){ echo 'banner2'; }else{ echo 'banner'; }?>">
                    <h3><?php echo e($banner['heading']); ?></h3>
                  </div>
                  <h4><?php echo e($banner['heading']); ?></h4>
                  <p><?php echo e($banner['text']); ?></p>
                </div>
              </li>
          <?php endforeach; ?>
          </ul>
        </div>
        <a href="#" class="jcarousel-control-prev" style="margin-top: 0px;"><i class="fa fa-angle-left"></i></a>
        <a href="#" class="jcarousel-control-next" style="margin-top: 0px;"><i class="fa fa-angle-right"></i></a>
        <!-- <p class="jcarousel-pagination"></p> -->
      </div>
    </div>
  </section>
  <!-- / banner section -->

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
              <a href="<?php echo e(url('category/0?user_ids='.$user_ids)); ?>" class="see-all-link">SEE ALL <img src="<?php echo e(asset('frontend/images/arrow-right-blue.png')); ?>" alt="" class="img-fluid"></a>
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
                <h4><?php echo e($user['name']); ?>

                  <?php if( $user['is_admin_verified'] ): ?>
                    <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                  <?php endif; ?>
                </h4>
                </h4>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
  <!-- / Streamers section -->

  <!-- category section -->
  <section class="category-wrapper common-padding" id="div-category">
    <div class="container-fluid custom-width-fluid">
      <h2 class="section-title">CATEGORY <span class="title-gradient"></span></h2>
      <div class="jcarousel-wrapper">
        <div class="jcarousel">
          <ul id="ul-category">
            <?php $i=0; ?>
            <?php foreach( $user_occupations as $key => $value ): ?>
              <?php $i++; ?>
              <li>
                <div class="single-category category-<?php echo e($i); ?>">
                  <a href="<?php echo e(url('category/'.$value['id'])); ?>">
                    <?php if( $value['picture'] == '' ): ?>
                    <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid category-img">
                    <?php else: ?>
                      <img src="<?php echo e($value['picture']); ?>" class="img-fluid category-img">
                    <?php endif; ?>
                  </a>
                  <h4 class="catname"><?php echo e($value['name']); ?></h4>
                </div>
              </li>
                <?php if($i==6){$i=0;} ?>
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
      <?php if( $val['data_cnt'] > 0 ): ?>
      <section class="cricketer-wrapper common-padding">
        <div class="container-fluid custom-width-fluid">
          <div class="row align-items-center">
            <div class="col-sm-12 col-md-6 col-6">
              <h2 class="section-title"><?php echo e($val['category']); ?> <span class="title-gradient"></span></h2>
            </div>
            <div class="col-sm-12 col-md-6 col-6 text-right">
              <?php if( $val['data_cnt'] > 5 ): ?>
                <a href="<?php echo e(url('category')); ?>/<?php echo e($val['category_id']); ?>" class="see-all-link">SEE ALL <img src="<?php echo e(asset('frontend/images/arrow-right-blue.png')); ?>" alt="" class="img-fluid"></a>
              <?php endif; ?>
            </div>
          </div>
          <div class="row">
            <?php $i=0; ?>
            <?php foreach( $val['event'] as $key => $value ): ?>
                <?php /*<?php echo e(dd($value)); ?>*/ ?>
              <div class="col-md-3 col-md-5th">
                <div class="single-streamer" >
                  <div class="thumb-date">
                    <a href="<?php echo e(url('groupsession/publisher-sessions')); ?>/<?php echo e($value['video_unique_id']); ?>" >GS</a>
                  </div>
                  <a href="<?php echo e($value['url']); ?>">
                    <img src="<?php echo e($value['video_picture']); ?>" alt="" class="img-fluid streamer-img">
                  </a>
                  <h4><?php echo e(strtoupper( $value['video_title'] )); ?>

                    <?php /*<?php if( $value['is_admin_verified'] ): ?>
                      <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                    <?php endif; ?>*/ ?>
                  </h4>
                  <p><?php echo e($value['video_date']); ?>/<?php echo e($value['video_start_time']); ?>/<?php echo e($value['video_end_time']); ?></p>
                </div>
              </div>
              <?php $i++;if($i==5) break; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php endif; ?>
  <!-- / Category wise User section -->
  
  <!-- news price text section -->

<!--<section class="news-price-wrapper">
    <div class="container z-index text-center">
      <h2>FEATURED EVENTS</h2>
      <a href="<?php echo e(route('user.featuredEvents')); ?>" class="btn btn-default mt-2">Check It Out</a>
    </div>
  </section>-->
  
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