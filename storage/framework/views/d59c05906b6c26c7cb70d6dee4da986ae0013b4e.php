<header>
  <div class="container-fluid custom-width-fluid">
    <div class="top-header">
      <div class="row align-items-center">
        <div class="col-sm-3 col-3">
          <a href="<?php echo e(url('/')); ?>">
            <!-- <img width="150px" src="<?php echo e(asset('uploads/images/logo/logoeye.png')); ?>" alt="" class="img-fluid site-logo"> -->
            <?php if( Setting::get('site_logo') != '' ): ?>
              <img src="<?php echo e(Setting::get('site_logo')); ?>" alt="" class="img-fluid site-logo">
            <?php else: ?>
              <img src="<?php echo e(asset('frontend/images/logo.png')); ?>" alt="" class="img-fluid site-logo">
            <?php endif; ?>
          </a>
        </div>
        <div class="col-sm-3 col-4 banner-ad">
          Google Ad Here
          <?php /*<img src="<?php echo e(asset('banner-ad.png')); ?>" alt="" class="img-fluid">*/ ?>
        </div>
        <div class="col-sm-6 text-right col-5 p5">
          <!-- <a href="#" class="login-link" data-toggle="modal" data-target="#searchModal">
            <img src="<?php echo e(asset('frontend/images/search-icon.png')); ?>" alt="" class="img-fluid user-icon">Search
          </a> -->

          <div class="header-right align-items-center">
            <?php if( Auth::check() ): ?>
              <span id="one-to-one-live" style="animation: bounce 1s infinite alternate;"></span>
            <?php endif; ?>
            <a href="<?php echo e(route('user.group_session.subscriber.getWishlistSession')); ?>" class="search-btn"><i class="fa fa-heart"></i> <span class="web-text">Wishlist</span></a>
            <a href="#" data-toggle="modal" data-target="#searchModal" class="search-btn"><i class="fa fa-search"></i> <span class="web-text">Search</span></a>
              <a href="<?php echo e(route('user.featuredEvents')); ?>" class="search-btn"><i class="fa fa-calendar"></i></a>
            <?php if( Auth::check() ): ?>
              <div class="dropdown">
                <a href="#" class="user-info" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <?php if(Auth::user()->picture != ""): ?>
                    <img src="<?php echo e(Auth::user()->picture); ?>" alt="" class="img-fluid">
                  <?php else: ?>
                    <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
                  <?php endif; ?>
                  <span class="web-text"><?php echo e(Auth::user()->name); ?>

                    <?php if( Auth::user()->is_admin_verified ): ?>
                      <img src="<?php echo e(asset('uploads/verified-user.png')); ?>" class="blue-tick">
                    <?php endif; ?>
                  </span>
                </a>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <a class="dropdown-item" href="<?php echo e(route('user.profile')); ?>"><span class="dropdown-icon dropdown-icon-1"></span>PROFILE</a>
                  <a class="dropdown-item" href="<?php echo e(url('/settings')); ?>"><span class="dropdown-icon dropdown-icon-2"></span>MY ACCOUNT</a>
                  <a class="dropdown-item" href="<?php echo e(route('user.logout')); ?>"><span class="dropdown-icon dropdown-icon-3"></span>LOGOUT</a>
                </div>
              </div>
            <?php else: ?>
              <a href="<?php echo e(route('user.login.form')); ?>" class="login-link">
                <img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid user-icon">Login
              </a>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>
    <?php /* ?>
    <nav class="navbar navbar-expand-xl navbar-light bg-light">
      <!-- <a class="navbar-brand" href="#">Navbar</a> -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
          <li class="nav-item {{ (request()->is('/')) ? 'active' : '' }}">
            <a class="nav-link" href="{{ url('/') }}">Home</a>
          </li>
          @foreach( $header_categories as $key => $value )
            <li class="nav-item {{ (request()->is('category/'.$value['id'].'')) ? 'active' : '' }}">
              <a class="nav-link" href="{{ url('category') }}/{{$value['id']}}">{{ $key }} <span>{{ $value['count'] }}</span></a>
            </li>
          @endforeach
        </ul>
      </div>
    </nav>
    <?php */ ?>
  </div>
</header>