<header class="main-header">
    <!-- Logo -->
    <a href="" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><?php echo e(Setting::get('site_name')); ?></span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><?php echo e(Setting::get('site_name')); ?></span>
    </a>

    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">

        <!-- <a href="" class="btn btn-sm btn-default ml15">Hello</a> -->

        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </a>

        <div class="navbar-custom-menu">

            <ul class="nav navbar-nav">

             

                <li class="dropdown user user-menu">

                    <a href="<?php echo e(route('admin.profile')); ?>" class="dropdown-toggle" data-toggle="dropdown">
                      <img src="<?php if(Auth::guard('admin')->user()->admin_image): ?> <?php echo e(Auth::guard('admin')->user()->admin_image); ?> <?php else: ?> <?php echo e(asset('placeholder.png')); ?> <?php endif; ?>" class="user-image" alt="User Image">
                      <span class="hidden-xs"><?php echo e(Auth::guard('admin')->user()->name); ?></span>
                    </a>
                    
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img src="<?php if(Auth::guard('admin')->user()->admin_image): ?> <?php echo e(Auth::guard('admin')->user()->admin_image); ?> <?php else: ?> <?php echo e(asset('placeholder.png')); ?> <?php endif; ?>" class="img-circle" alt="User Image">

                            <p>
                              <?php echo e(Auth::guard('admin')->user()->name); ?>

                              <small><?php echo e(tr('admin')); ?></small>
                            </p>
                        </li>
                        <!-- Menu Body -->
                 
                      <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="<?php echo e(route('admin.profile')); ?>" class="btn btn-default btn-flat"><?php echo e(tr('profile')); ?></a>
                            </div>
                            <div class="pull-right">
                                <a href="<?php echo e(route('admin.logout')); ?>" class="btn btn-default btn-flat"><?php echo e(tr('logout')); ?></a>
                            </div>
                        </li>
                    </ul>
                </li>

            </ul>

        </div>
    </nav>

</header>

<style>
.nav>li>a:hover,.nav>li>a:active,.nav>li>a:focus {
    background: #fdfdfd !important;
}
</style>