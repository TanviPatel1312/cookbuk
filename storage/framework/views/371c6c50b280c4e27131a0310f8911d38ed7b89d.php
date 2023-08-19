<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">

    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php if(Auth::guard('admin')->user()->admin_image): ?> <?php echo e(Auth::guard('admin')->user()->admin_image); ?> <?php else: ?> <?php echo e(asset('placeholder.png')); ?> <?php endif; ?>" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p><?php echo e(Auth::guard('admin')->user()->name); ?></p>
        <a href="<?php echo e(route('admin.profile')); ?>"><?php echo e(tr('admin')); ?></a>
      </div>
      <div class="clearfix" style="height: 10px;clear:both"></div>
    </div>

    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">

      <li id="dashboard" class="<?php echo e(( request()->is( 'admin' ) ) ? 'active' : ''); ?>">
        <a href="<?php echo e(route('admin.dashboard')); ?>">
          <i class="fa fa-dashboard"></i> <span><?php echo e(tr('dashboard')); ?></span>
        </a>
      </li>

      <li id="users" class="<?php echo e(( request()->is('admin/users/list') ) ? 'active' : ''); ?>">
        <a href="<?php echo e(route('admin.users')); ?>">
          <i class="fa fa-user"></i> <span>Users </span>
        </a>
      </li>

      <?php /* ?>
      <li id="payment" class="{{ ( request()->is('admin/payment') ) ? 'active' : '' }}">
        <a href="{{route('admin.payments')}}">
          <i class="fa fa-money"></i> <span>Payment </span>
        </a>
      </li>
      <?php */ ?>

      <li id="payment" class="<?php echo e(( request()->is('admin/occupations') || request()->is('admin/occupation/*') ) ? 'active' : ''); ?>" >
        <a href="<?php echo e(route('admin.occupation.index')); ?>">
          <i class="fa fa-briefcase"></i> <span>Occupations </span>
        </a>
      </li>

      <li id="ads" class="<?php echo e(( request()->is('admin/ads') || request()->is('admin/ads/*') ) ? 'active' : ''); ?>" >
        <a href="<?php echo e(route('admin.ads.index')); ?>">
          <i class="fa fa-briefcase"></i> <span>Ads </span>
        </a>
      </li>

      <li id="faqs" class="<?php echo e(( request()->is('admin/festivals') || request()->is('admin/festival/*') ) ? 'active' : ''); ?>" >
        <a href="<?php echo e(route('admin.festival.index')); ?>">
          <i class="fa fa-gift"></i> <span>Festivals </span>
        </a>
      </li>

      <?php /* ?>
      <li id="faqs" class="{{ ( request()->is('admin/events') || request()->is('admin/events/*') ) ? 'active' : '' }}" >
        <a href="{{route('admin.event.index')}}">
          <i class="fa fa-tasks"></i> <span>Featured Events </span>
        </a>
      </li>
      <?php */ ?>

      <li id="events" class="treeview <?php echo e(( request()->is('admin/events') || request()->is('admin/event/*') || request()->is('admin/festival-event') || request()->is('admin/festival-event/*') ) ? 'active' : ''); ?>">
        <a href="#">
          <i class="fa fa-globe"></i> <span>EVENTS</span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="privacy" class="<?php echo e(( request()->is('admin/events') || request()->is('admin/event/*') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.event.index')); ?>"><i class="fa fa-circle-o"></i>Featured Events</a>
          </li>
          <li id="terms" class="<?php echo e(( request()->is('admin/festival-event') || request()->is('admin/festival-event/*') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.festival.event.index')); ?>"><i class="fa fa-circle-o"></i>Festival Events</a>
          </li>
        </ul>
      </li>

      <li id="events" class="treeview <?php echo e(( request()->is('admin/ingredient') || request()->is('admin/ingredient/*') ) ? 'active' : ''); ?>">
        <a href="#">
          <i class="fa fa-globe"></i> <span>INGREDIENTS</span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="privacy" class="<?php echo e(( request()->is('admin/ingredient/categories') || request()->is('admin/ingredient/categories/*') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.ingredient.category.index')); ?>"><i class="fa fa-circle-o"></i>Categories</a>
          </li>
          <li id="terms" class="<?php echo e(( request()->is('admin/ingredient/subcategories') || request()->is('admin/ingredient/subcategories/*') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.ingredient.subcategories.index')); ?>"><i class="fa fa-circle-o"></i>Ingredients</a>
          </li>
        </ul>
      </li>
      <li id="payment" class="<?php echo e(( request()->is('admin/homebanner') || request()->is('admin/homebanner/*') ) ? 'active' : ''); ?>" >
        <a href="<?php echo e(route('admin.homebanner.index')); ?>">
          <i class="fa fa-file"></i> <span>Home Page Banner </span>
        </a>
      </li>
      <li id="faqs" class="<?php echo e(( request()->is('admin/faq') || request()->is('admin/faq/*') ) ? 'active' : ''); ?>" >
        <a href="<?php echo e(route('admin.faq.index')); ?>">
          <i class="fa fa-question-circle"></i> <span>FAQ </span>
        </a>
      </li>

      <li id="cms" class="treeview <?php echo e(( request()->is('admin/privacy') || request()->is('admin/terms') ) ? 'active' : ''); ?>">
        <a href="#">
          <i class="fa fa-globe"></i> <span>CMS</span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="privacy" class="<?php echo e(( request()->is('admin/privacy') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.cms.privacy')); ?>"><i class="fa fa-circle-o"></i>Privacy Page</a>
          </li>
          <li id="terms" class="<?php echo e(( request()->is('admin/terms') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.cms.terms')); ?>"><i class="fa fa-circle-o"></i>Terms Page</a>
          </li>
        </ul>

      </li>

      <li id="cms" class="treeview <?php echo e(( request()->is('admin/analytics/*') ) ? 'active' : ''); ?>">
        <a href="#">
          <i class="fa fa-bar-chart"></i> <span>Analytics</span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

          <li id="users_streaming_page" class="<?php echo e(( request()->is('admin/analytics/users-streaming') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.users_streaming_page')); ?>"><i class="fa fa-circle-o"></i>Users Streaming</a>
          </li>

          <li id="users_watching_streaming_page" class="<?php echo e(( request()->is('admin/analytics/users-watching-streaming') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.users_watching_streaming_page')); ?>"><i class="fa fa-circle-o"></i>Users Watching Streaming</a>
          </li>

          <li id="payments_per_country_page" class="<?php echo e(( request()->is('admin/analytics/payments-per-country') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.payments_per_country_page')); ?>"><i class="fa fa-circle-o"></i>Payment Per Country</a>
          </li>

          <li id="terms" class="<?php echo e(( request()->is('admin/analytics/top-earners') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.top_earners_page')); ?>"><i class="fa fa-circle-o"></i>Top Earners</a>
          </li>

          <li id="terms" class="<?php echo e(( request()->is('admin/analytics/top-categories') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.top_categories_page')); ?>"><i class="fa fa-circle-o"></i>Top Categories</a>
          </li>

          <li id="terms" class="<?php echo e(( request()->is('admin/analytics/country-users-streaming-from') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.country_users_streaming_from_page')); ?>"><i class="fa fa-circle-o"></i>Country Users Streaming From</a>
          </li>

          <li id="terms" class="<?php echo e(( request()->is('admin/analytics/country-users-watching-from') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.country_users_watching_from_page')); ?>"><i class="fa fa-circle-o"></i>Country Users Watching From</a>
          </li>

          <li id="terms" class="<?php echo e(( request()->is('admin/analytics/earning') ) ? 'active' : ''); ?>">
            <a href="<?php echo e(route('admin.analytics.earning_daily_page')); ?>"><i class="fa fa-circle-o"></i>Earning</a>
          </li>
          
        </ul>

      </li>

      <li id="settings" class="<?php echo e(( request()->is('admin/settings') ) ? 'active' : ''); ?>">
        <a href="<?php echo e(route('admin.settings')); ?>">
          <i class="fa fa-gears"></i> <span><?php echo e(tr('settings')); ?></span>
        </a>
      </li>

      <?php /* <li class="treeview" id="users">

        <a href="#">
          <i class="fa fa-user"></i> <span><?php echo e(tr('users')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="add-user"><a href="<?php echo e(route('admin.users.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('add_user')); ?></a></li>
          <li id="view-user"><a href="<?php echo e(route('admin.users')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_users')); ?></a></li>
        </ul>
      </li> */ ?>

      <?php /* <li class="treeview" id="channels">
        <a href="<?php echo e(route('admin.channels')); ?>">
          <i class="fa fa-tv"></i> <span><?php echo e(tr('channels')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="add-channel"><a href="<?php echo e(route('admin.channels.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('add_channel')); ?></a></li>
          <li id="view-channels"><a href="<?php echo e(route('admin.channels')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_channels')); ?></a></li>
          <li id="subscribers"><a href="<?php echo e(route('admin.channels.subscribers')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('channel_subscribers')); ?></a></li>
        </ul>

      </li> */ ?>

      <?php /* <li id="categories">
        <a href="<?php echo e(route('admin.categories.list')); ?>">
          <i class="fa fa-list"></i> <span><?php echo e(tr('categories')); ?></span> 
        </a>
      </li>

      <li id="tags">
        <a href="<?php echo e(route('admin.tags')); ?>">
          <i class="fa fa-tag"></i> <span><?php echo e(tr('tags')); ?></span> 
        </a>
      </li>
      <li id="points">
        <a href="<?php echo e(route('admin.points')); ?>">
          <i class="fa fa-tag"></i> <span><?php echo e(tr('points')); ?></span> 
        </a>
      </li> */ ?>
      <?php /* <li class="treeview" id="videos">

        <a href="<?php echo e(route('admin.videos.list')); ?>">
          <i class="fa fa-video-camera"></i> <span><?php echo e(tr('videos')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

          <li id="add-video">
            <a href="<?php echo e(route('admin.videos.create')); ?>">
              <i class="fa fa-circle-o"></i><?php echo e(tr('add_video')); ?>

            </a>
          </li>

          <li id="view-videos">
            <a href="<?php echo e(route('admin.videos.list')); ?>">
              <i class="fa fa-circle-o"></i><?php echo e(tr('view_videos')); ?>

            </a>
          </li>

          <?php if(Setting::get('is_spam')): ?>

          <li id="spam_videos">
            <a href="<?php echo e(route('admin.spam-videos')); ?>">
              <i class="fa fa-flag"></i><?php echo e(tr('spam_videos')); ?>

            </a>
          </li>

          <?php endif; ?>

          <li id="reviews">
            <a href="<?php echo e(route('admin.reviews')); ?>">
              <i class="fa fa-star"></i><?php echo e(tr('reviews')); ?>

            </a>
          </li>


        </ul>

      </li> */ ?>

      <?php /* <li class="treeview" id="live_videos">

        <a href="#">
          <i class="fa fa-video-camera"></i> <span><?php echo e(tr('live_videos')); ?></span> <i class="fa fa-angle-left pull-right"></i>

        </a>

        <ul class="treeview-menu">
          <li id="live_videos_idx"><a href="<?php echo e(route('admin.live-videos.index')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('live_videos')); ?></a></li>
          <li id="list_videos"><a href="<?php echo e(route('admin.live-videos.history')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('videos_list')); ?></a></li>
        </ul>
      </li> */ ?>

      <?php /* <li class="treeview" id="custom_live_videos">

        <a href="<?php echo e(route('admin.custom.live')); ?>">
          <i class="fa fa-wifi"></i> <span><?php echo e(tr('custom_live_videos')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="create_live_video">
            <a href="<?php echo e(route('admin.custom.live.create')); ?>">
              <i class="fa fa-circle-o"></i><?php echo e(tr('create_custom_live_video')); ?>

            </a>
          </li>

          <li id="custom_live_videos_index">
            <a href="<?php echo e(route('admin.custom.live')); ?>">
              <i class="fa fa-circle-o"></i><?php echo e(tr('custom_live_videos')); ?>

            </a>
          </li>
        </ul>

      </li> */ ?>

      <?php /* <li class="treeview" id="videos_ads">

        <a href="<?php echo e(route('admin.ads-details.index')); ?>">
          <i class="fa fa-bullhorn"></i> <span><?php echo e(tr('ads')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <li id="create-ad-videos"><a href="<?php echo e(route('admin.ads-details.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('create_ad')); ?></a></li>
          <li id="view-ads"><a href="<?php echo e(route('admin.ads-details.index')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_and_assign_ad')); ?></a></li>
          <li id="ad-videos"><a href="<?php echo e(route('admin.video_ads.list')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('assigned_ads')); ?></a></li>
        </ul>

      </li> */ ?>

      <?php /* <?php if(Setting::get('is_banner_ad')): ?>

      <li class="treeview" id="bannerads_nav">
        <a href="<?php echo e(route('admin.banner-ads.list')); ?>">
          <i class="fa fa-university"></i> <span><?php echo e(tr('banner_ads')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

          <li id="bannerads-create"><a href="<?php echo e(route('admin.banner-ads.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('create_banner_ad')); ?></a></li>

          <li id="bannerads-index"><a href="<?php echo e(route('admin.banner-ads.list')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('banner_ads')); ?></a></li>

        </ul>

      </li>

      <?php endif; ?> */ ?>

      <?php /* <?php if(Setting::get('is_banner_video')): ?>

      <li class="treeview" id="banner-videos">
        <a href="<?php echo e(route('admin.banner.videos')); ?>">
          <i class="fa fa-university"></i> <span><?php echo e(tr('banner_videos')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">
          <?php if(get_banner_count() < 6): ?>
          <li id="add-banner-video"><a href="<?php echo e(route('admin.banner.videos.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('add_video')); ?></a></li>
          <?php endif; ?>
          <li id="view-banner-videos"><a href="<?php echo e(route('admin.banner.videos')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_videos')); ?></a></li>
        </ul>

      </li>

      <?php endif; ?> */ ?>

      <?php /* <li class="treeview" id="subscriptions">

        <a href="#">
          <i class="fa fa-key"></i> <span><?php echo e(tr('subscriptions')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

          <li id="subscriptions-add"><a href="<?php echo e(route('admin.subscriptions.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('add_subscription')); ?></a></li>
          <li id="subscriptions-view"><a href="<?php echo e(route('admin.subscriptions.index')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_subscriptions')); ?></a></li>
          <li id="automatic"><a href="<?php echo e(route('admin.automatic.subscribers')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('automatic_subscribers')); ?></a></li>
          <li id="cancelled"><a href="<?php echo e(route('admin.cancelled.subscribers')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('cancelled_subscribers')); ?></a></li>
        </ul>
      </li> */ ?>

      <!-- Coupon Section-->
      <?php /* <li class="treeview" id="coupons">

        <a href="#">
          <i class="fa fa-gift"></i><span><?php echo e(tr('coupons')); ?></span><i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

          <li id="add-coupons"><a href="<?php echo e(route('admin.add.coupons')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('add_coupon')); ?></a></li>
          <li id = "view_coupons"><a href="<?php echo e(route('admin.coupon.list')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_coupon')); ?></a></li>
        </ul>
      </li> */ ?>

      <?php /* <?php if(Setting::get('redeem_control')): ?>

      <li id="redeems">
        <a href="<?php echo e(route('admin.users.redeems')); ?>">
          <i class="fa fa-trophy"></i> <span><?php echo e(tr('redeems')); ?></span> 
        </a>
      </li>

      <?php endif; ?> */ ?>

      <?php /* <li class="treeview" id="payments">

        <a href="#">
          <i class="fa fa-key"></i> <span><?php echo e(tr('payments')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

          <li id="payments-dashboard">
            <a href="<?php echo e(route('admin.revenues.dashboard')); ?>">
              <i class="fa fa-circle-o"></i>
              <?php echo e(tr('revenues')); ?>

            </a>
          </li>

          <li id="payments-subscriptions">
            <a href="<?php echo e(route('admin.revenues.subscription-payments')); ?>">
              <i class="fa fa-circle-o"></i>
              <?php echo e(tr('subscription_payments')); ?>

            </a>
          </li>

          <li id="payments-ppv">
            <a href="<?php echo e(route('admin.revenues.ppv_payments')); ?>">
              <i class="fa fa-circle-o"></i>
              <?php echo e(tr('ppv_payments')); ?>

            </a>
          </li>

          <li id="video_payments"><a href="<?php echo e(route('admin.live.videos.payments')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('live_payments')); ?></a></li>
        </ul>
      </li> */ ?>


      <?php /* <li id="settings">
        <a href="<?php echo e(route('admin.settings')); ?>">
          <i class="fa fa-gears"></i> <span><?php echo e(tr('settings')); ?></span>
        </a>
      </li> */ ?>

      <?php /* <?php if(Setting::get('admin_language_control')): ?>
      <li id="languages">
        <a href="<?php echo e(route('admin.languages.index')); ?>">
          <i class="fa fa-globe"></i> <span><?php echo e(tr('languages')); ?></span>
        </a>
      </li>
      <?php endif; ?> */ ?>

      <?php /* <li id="custom-push">
        <a href="<?php echo e(route('admin.push')); ?>">
          <i class="fa fa-send"></i> <span><?php echo e(tr('custom_push')); ?></span>
        </a>
      </li> */ ?>

      <?php /* <li class="treeview" id="viewpages">
        <a href="<?php echo e(route('admin.pages.index')); ?>">
          <i class="fa fa-book"></i> <span><?php echo e(tr('pages')); ?></span> <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
          <li id="add_page"><a href="<?php echo e(route('admin.pages.create')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('add_page')); ?></a></li>
          <li id="view_pages"><a href="<?php echo e(route('admin.pages.index')); ?>"><i class="fa fa-circle-o"></i><?php echo e(tr('view_pages')); ?></a></li>
        </ul>
      </li> */ ?>

      <?php /* <li id="profile">
        <a href="<?php echo e(route('admin.profile')); ?>">
          <i class="fa fa-diamond"></i> <span><?php echo e(tr('account')); ?></span>
        </a>
      </li> */ ?>


      <?php /* <li id="help">
        <a href="<?php echo e(route('admin.help')); ?>">
          <i class="fa fa-question-circle"></i> <span><?php echo e(tr('help_1')); ?></span>
        </a>
      </li> */ ?>

      <li>
        <a href="<?php echo e(route('admin.logout')); ?>">
          <i class="fa fa-sign-out"></i> <span><?php echo e(tr('sign_out')); ?></span>
        </a>
      </li>

    </ul>

  </section>

  <!-- /.sidebar -->

</aside>