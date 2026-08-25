<header>
  <div class="container-fluid custom-width-fluid">
    <div class="top-header">
      <div class="row align-items-center">
        <div class="col-sm-3 col-3">
          <a href="{{ url('/') }}">
            <!-- <img width="150px" src="{{ asset('uploads/images/logo/logoeye.png') }}" alt="" class="img-fluid site-logo"> -->
            @if( Setting::get('site_logo') != '' )
              <img src="{{ changeMainUrl(Setting::get('site_logo')) }}" alt="" class="img-fluid site-logo">
            @else
              <img src="{{ asset('frontend/images/logo.png') }}" alt="" class="img-fluid site-logo">
            @endif
          </a>
        </div>
        <div class="col-sm-3 col-4 banner-ad">
          Google Ad Here
          {{--<img src="{{ asset('banner-ad.png') }}" alt="" class="img-fluid">--}}
        </div>
        <div class="col-sm-6 text-right col-5 p5">
          <!-- <a href="#" class="login-link" data-toggle="modal" data-target="#searchModal">
            <img src="{{ asset('frontend/images/search-icon.png') }}" alt="" class="img-fluid user-icon">Search
          </a> -->

          <div class="header-right align-items-center">
            @if( Auth::check() )
              <span id="one-to-one-live" style="animation: bounce 1s infinite alternate;"></span>
            @endif
            <a href="{{ route('user.group_session.subscriber.getWishlistSession') }}" class="search-btn"><i class="fa fa-heart"></i> <span class="web-text">Wishlist</span></a>
            <a href="#" data-toggle="modal" data-target="#searchModal" class="search-btn"><i class="fa fa-search"></i> <span class="web-text">Search</span></a>
              <a href="{{ route('user.featuredEvents') }}" class="search-btn"><i class="fa fa-calendar"></i></a>
            @if( Auth::check() )
              <div class="dropdown">
                <a href="#" class="user-info" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  @if(Auth::user()->picture != "")
                    <img src="{{Auth::user()->picture}}" alt="" class="img-fluid">
                  @else
                    <img src="{{asset('placeholder.png')}}" alt="" class="img-fluid">
                  @endif
                  <span class="web-text">{{Auth::user()->name}}
                    @if( Auth::user()->is_admin_verified )
                      <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                    @endif
                  </span>
                </a>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                  <a class="dropdown-item" href="{{route('user.profile')}}"><span class="dropdown-icon dropdown-icon-1"></span>PROFILE</a>
                  <a class="dropdown-item" href="{{url('/settings')}}"><span class="dropdown-icon dropdown-icon-2"></span>MY ACCOUNT</a>
                  <a class="dropdown-item" href="{{ route('user.logout') }}"><span class="dropdown-icon dropdown-icon-3"></span>LOGOUT</a>
                </div>
              </div>
            @else
              <a href="{{route('user.login.form')}}" class="login-link">
                <img src="{{ asset('frontend/images/user-icon.png') }}" alt="" class="img-fluid user-icon">Login
              </a>
            @endif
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