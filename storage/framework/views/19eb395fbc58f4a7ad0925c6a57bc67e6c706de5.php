<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <style>
        .owl-carousel h4 {
            height: 10rem;
            background: #009688;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 70px;
            color: #fff;
            margin: 10px;
            border-radius: 10px;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div id="main-content" class="banner-wrapper">
        <!-- category section -->
        <section class="category-wrapper top-padding" id="div-category">
            <div class="container-fluid custom-width-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-12 col-md-6 col-6">
                        <h2 class="section-title">COUNTRIES <span class="title-gradient"></span></h2>
                    </div>
                    <?php /*<div class="col-sm-12 col-md-6 col-6 text-right test">
                        <a href="<?php echo e(url('all-countries')); ?>" class="see-all-link">SEE ALL</a>
                    </div>*/ ?>
                </div>
                <div class="row align-items-center">
                    <div class="col-sm-12 col-md-10 col-12">
                        <div class="owl-carousel owl-theme">
                            <?php foreach( array_chunk($countries, 2) as $group): ?>
                                <?php $count=count($group); ?>
                                <div class="item">
                                    <div class="single-category ">
                                        <a href="<?php echo e(url('country/'.$group[0]['id'])); ?>">
                                            <?php if( $group[0]['flag'] == '' ): ?>
                                                <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid country-flag-img">
                                            <?php else: ?>
                                                <img src="<?php echo e($group[0]['flag']); ?>" class="img-fluid country-flag-img">
                                            <?php endif; ?>
                                        </a>
                                        <h2 class="country-name"><?php echo e($group[0]['name']); ?></h2>
                                    </div>
                                    <?php if($count==2): ?>
                                        <div class="single-category ">
                                            <a href="<?php echo e(url('country/'.$group[1]['id'])); ?>">
                                                <?php if( $group[1]['flag'] == '' ): ?>
                                                    <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid country-flag-img">
                                                <?php else: ?>
                                                    <img src="<?php echo e($group[1]['flag']); ?>" class="img-fluid country-flag-img">
                                                <?php endif; ?>
                                            </a>
                                            <h2 class="country-name"><?php echo e($group[1]['name']); ?></h2>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?php echo e(url('all-countries')); ?>" class="see-all-sessions">SEE ALL</a>
                    </div>
                    <div class="col-sm-12 col-md-2 col-12 banner-ad">
                        Google Ad Here
                        <?php /*<img src="<?php echo e(asset('your-ad-here.webp')); ?>" alt="" class="img-fluid">*/ ?>
                        <?php /*<img src="<?php echo e(asset('ad-here.png')); ?>" alt="" class="img-fluid">*/ ?>
                    </div>
                </div>
            </div>
        </section>
        <!-- / category section -->

        <!-- category section -->
        <?php if( count( $category_users ) > 0 ): ?>
            <?php foreach( $category_users as $ke => $val ): ?>
                <?php if( $val['data_cnt'] > 0 ): ?>
                    <section class="category-wrapper" id="div-category">
                        <div class="container-fluid custom-width-fluid">
                            <?php /*<h2 class="section-title">LIVE SESSIONS <span class="title-gradient"></span></h2>*/ ?>
                            <h2 class="section-title"><span><img class="live-image" src="<?php echo e(asset('assets/img/live.png')); ?>" alt="" style="height: 24px;margin-bottom: 7px;"></span><span class="title-gradient"></span></h2>
                            <div class="jcarousel-wrapper">
                                <div class="jcarousel" style="margin: 0">
                                    <ul id="ul-category">
                                        <?php $i=0; ?>
                                        <?php foreach( $val['event'] as $key => $value ): ?>
                                            <?php $i++; ?>
                                            <li>
                                                <div class="single-streamer" >
                                                    <a href="<?php echo e(route('user.liveSessionDetail',['id'=>$value['encryptVideoId']])); ?>">
                                                        <?php /*<a href="<?php echo e($value['url']); ?>">*/ ?>
                                                        <?php /*<a href="<?php echo e(route('user.group_session.subscriber.sessionDetails',['id'=>$value['video_unique_id']])); ?>">*/ ?>
                                                        <img src="<?php echo e($value['video_picture']); ?>" alt="" class="img-fluid streamer-img">
                                                    </a>
                                                    <h4><?php echo e(ucfirst( $value['video_title'] )); ?>

                                                        <?php /*<?php if( $value['is_admin_verified'] ): ?>
                                                          <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                                                        <?php endif; ?>*/ ?>
                                                    </h4>
                                                    <p class="live-video-time"><?php echo e($value['video_date']); ?>, <?php echo e($value['video_start_time']); ?></p>
                                                </div>
                                            </li>
                                            <?php if($i==6){$i=0;} ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <a href="#" class="jcarousel-control-prev"><i class="fa fa-angle-left"></i></a>
                                <a href="#" class="jcarousel-control-next"><i class="fa fa-angle-right"></i></a>
                                <?php if( $val['data_cnt'] > 0 ): ?>
                                    <a href="<?php echo e(url('live-sessions')); ?>" class="see-all-sessions">SEE ALL <img src="<?php echo e(asset('frontend/images/arrow-right-blue.png')); ?>" alt="" class="img-fluid"></a>
                            <?php endif; ?>
                            <?php /*  <div class="col-6 text-right live-session-see-all">

                              </div>*/ ?>
                            <!-- <p class="jcarousel-pagination"></p> -->
                            </div>
                        </div>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    <!-- / category section -->

        <!-- recipe section -->
        <?php if( count( $recipes ) > 0 ): ?>
            <section class="category-wrapper" id="div-category">
                <div class="container-fluid custom-width-fluid">
                    <h2 class="section-title">RECIPES<span class="title-gradient"></span></h2>
                    <div class="row align-items-center">
                        <div class="col-sm-12 col-md-10 col-12">
                            <div class="jcarousel-wrapper">
                                <div class="jcarousel" style="margin: 0">
                                    <ul id="ul-category">
                                        <?php $i=0; ?>
                                        <?php foreach( $recipes as $key => $value ): ?>
                                            <?php $i++;
                                            $recipe_id=Crypt::encrypt( $value['id']);?>
                                            <li>
                                                <div class="single-streamer" >
                                                    <a href="<?php echo e(route('user.recipeDetail',['id'=>$recipe_id])); ?>">
                                                        <img <?php if($value['feature_image']): ?> src="<?php echo e($value['feature_image']); ?>"  <?php else: ?> src="<?php echo e(asset('/images/live_stream.jpg')); ?>" <?php endif; ?> alt="<?php echo e($value['title']); ?>" class="img-fluid streamer-img">
                                                    </a>
                                                    <h4><?php echo e(ucfirst( $value['title'] )); ?></h4>
                                                    <p class="live-video-time"><?php echo e(ucfirst(getOccupation($value['category_id']))); ?></p>
                                                </div>
                                            </li>
                                            <?php if($i==6){$i=0;} ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <a href="#" class="jcarousel-control-prev"><i class="fa fa-angle-left"></i></a>
                                <a href="#" class="jcarousel-control-next"><i class="fa fa-angle-right"></i></a>
                                <?php if( count( $recipes ) > 0 ): ?>
                                    <a href="<?php echo e(route('user.allRecipes')); ?>" class="see-all-sessions">SEE ALL <?php /*<img src="<?php echo e(asset('frontend/images/arrow-right-blue.png')); ?>" alt="" class="img-fluid">*/ ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-2 col-12 banner-ad">
                            <?php /*<img src="<?php echo e(asset('your-ad-here.webp')); ?>" alt="" class="img-fluid">*/ ?>
                            <?php /*<img src="<?php echo e(asset('ad-here.png')); ?>" alt="" class="img-fluid">*/ ?>
                            Google Ad Here
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    <!-- / recipe section -->

        <!-- Category wise user section -->
        <?php if( count( $category_videos ) > 0 ): ?>
            <?php foreach( $category_videos as $ke => $val ): ?>
                <?php if( $val['data_cnt'] > 0 ): ?>
                    <section class="cricketer-wrapper ">
                        <div class="container-fluid custom-width-fluid">
                            <div class="row align-items-center">
                                <div class="col-sm-12 col-md-6 col-6">
                                    <h2 class="section-title">Videos <span class="title-gradient"></span></h2>
                                </div>
                                <div class="col-sm-12 col-md-6 col-6 text-right">
                                    <a href="<?php echo e(url('all-countries')); ?>" class="see-all-link">SEE ALL <?php /*<img src="<?php echo e(asset('frontend/images/arrow-right-blue.png')); ?>" alt="" class="img-fluid">*/ ?></a>
                                </div>
                            </div>
                            <div class="row">
                                <?php $i=0; ?>
                                <?php foreach( $val['data'] as $key => $value ): ?>
                                    <?php $i++; ?>
                                    <div class="col-md-3 col-sm-12 mt-3 pl-1 pr-1">
                                        <div class="single-streamer" >
                                            <a class="video-block" style="position: relative"  href="<?php echo e($value['video_url']); ?>">
                                                <div class="video-block-main">
                                                    <video class="vid-height" height="150" autoplay muted playsinline><source src="<?php echo e($value['video_url']); ?>"></video>
                                                    <i class="fa fa-play"></i>
                                                </div>
                                            </a>
                                            <div class="video-user-info flag-set">
                                                <div class="user-prof-img"><img src="<?php echo e(getUserCountryFlag($val['users'][$key]['country_id'])); ?>"></div>
                                                <div class="user-prof-data">
                                                    <h4><?php echo e(ucfirst( $value['video_title'] )); ?></h4>
                                                    <?php /*<p><?php echo e($val['users'][$key]['name']); ?></p>*/ ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if($i==12 || $i==28 || $i==32 || $i==48 || $i==52 || $i==68 || $i==72 || $i==88 || $i==92 || $i==108 || $i==124 || $i==128 || $i==144): ?>
                                        <div class="col-md-12 col-sm-12 mt-3 pl-1 pr-1 banner-ad">
                                            Google Ad Here
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    <!-- / Category wise User section -->
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-script'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script type="text/javascript">
        $(document).ready( function() {
            $('.owl-carousel').owlCarousel({
                loop:true,
                margin:5,
                autoplay:false,
                nav:true,
                responsive:{
                    0:{
                        items:4
                    },
                    414:{
                        items:4
                    },
                    768:{
                        items:6
                    },
                    991:{
                        items:10
                    }
                }
            })
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>