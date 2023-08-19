<?php $__env->startSection('content'); ?>
    <div id="main-content" class="banner-wrapper">
        <!-- category section -->
        <?php if( count( $category_users ) > 0 ): ?>
            <?php foreach( $category_users as $ke => $val ): ?>
                <?php if( $val['data_cnt'] > 0 ): ?>
                    <section class="category-wrapper common-padding" id="div-category">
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

        <!-- Category wise user section -->
        <?php if( count( $category_videos ) > 0 ): ?>
            <?php foreach( $category_videos as $ke => $val ): ?>
                <?php if( $val['data_cnt'] > 0 ): ?>
                    <section class="cricketer-wrapper common-padding">
                        <div class="container-fluid custom-width-fluid">
                            <div class="row align-items-center">
                                <div class="col-sm-12 col-md-6 col-6">
                                    <h2 class="section-title"><?php echo e($val['category']); ?> <span class="title-gradient"></span></h2>
                                </div>
                                <div class="col-sm-12 col-md-6 col-6 text-right">
                                    <?php if( $val['data_cnt'] > 5 ): ?>
                                        <a href="<?php echo e(url('category-video')); ?>/<?php echo e($val['encrypted_category_id']); ?>" class="see-all-link">SEE ALL <img src="<?php echo e(asset('frontend/images/arrow-right-blue.png')); ?>" alt="" class="img-fluid"></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="row">
                                <?php $i=0; ?>
                                <?php foreach( $val['data'] as $key => $value ): ?>
                                    <div class="col-md-3 col-sm-12 mt-3 pl-1 pr-1">
                                        <div class="single-streamer" >
                                            <a class="video-block" style="position: relative"  href="<?php echo e($value['video_url']); ?>">
                                                <div class="video-block-main">
                                                    <video class="vid-height" height="150" autoplay muted playsinline><source src="<?php echo e($value['video_url']); ?>"></video>
                                                    <i class="fa fa-play"></i>
                                                </div>
                                            </a>
                                            <div class="video-user-info">
                                                <div class="user-prof-img"><img src="<?php echo e($val['users'][$key]['picture']); ?>"></div>
                                                <div class="user-prof-data">
                                                    <h4><?php echo e(ucfirst( $value['video_title'] )); ?></h4>
                                                    <p><?php echo e($val['users'][$key]['name']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $i++;if($i==4) break; ?>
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

    <script type="text/javascript">
        $(document).ready( function() {

        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>