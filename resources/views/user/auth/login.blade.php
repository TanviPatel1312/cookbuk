@extends('layouts.user.focused')

@section('content')

	 <section class="login-main-wrapper">
         <div class="container-fluid pl-0 pr-0">
            <div class="row no-gutters">
               <div class="col-md-5 p-5 bg-white full-height" style="margin:0px auto; padding-top:20px">
                  <div class="login-main-left" >
                     <div class="text-center mb-5 login-main-left-header pt-4">
                       gfthfhfg
                        <a href="{{route('user.dashboard')}}" class="">
                                @if(Setting::get('site_logo'))
                                    <img src="{{Setting::get('site_logo')}}" class="img-fluid">
                                @else
                                    <img src="{{asset('logo.png')}}" class="img-fluid">
                                @endif
                            </a>
                        @if((config('services.facebook.client_id') && config('services.facebook.client_secret'))
            || (config('services.twitter.client_id') && config('services.twitter.client_secret'))
            || (config('services.google.client_id') && config('services.google.client_secret')))

            <div class="social-form">
                <div class="social-btn">

                    @if(config('services.facebook.client_id') && config('services.facebook.client_secret'))
                        <div class="social-fb" style="margin-bottom:10px">
                            <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                                <input type="hidden" value="facebook" name="provider" id="provider">
                                <a href="#">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fab fa-facebook-square"></i>&nbsp;&nbsp;{{tr('login_via_fb')}}
                                    </button>
                                </a>
                            </form>
                        </div>

                    @endif

                    @if(config('services.twitter.client_id') && config('services.twitter.client_secret'))

                        <div class="social-twitter" style="margin-bottom:10px">
                            <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                            <input type="hidden" value="twitter" name="provider" id="provider">
                            <a href="#">
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fab fa-twitter-square"></i>&nbsp;&nbsp;{{tr('login_via_twitter')}}
                                </button>
                            </a>
                            </form>
                        </div>

                    @endif

                    @if(config('services.google.client_id') && config('services.google.client_secret'))
                        
                        <div class="social-google" style="margin-bottom:10px">
                            <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                                <input type="hidden" value="google" name="provider" id="provider">
                                <a href="#">
                                    <button type="submit" class="btn btn-danger btn-block">
                                        <i class="fab fa-google"></i>&nbsp;&nbsp;{{tr('login_via_google')}}
                                    </button>
                                </a>
                            </form>
                        </div>

                    @endif

                </div><!--end of social-btn-->          
            </div><!--end of socila-form-->

            <p class="col-xs-12 divider1">OR</p>

        @endif 
                        <h5 class="mt-3 mb-3">{{tr('login')}}</h5>
                       <?php /*?> <p>It is a long established fact that a reader <br> will be distracted by the readable.</p><?php */?>
                       
                       
                       
                      <div>
                      {!! csrf_field() !!}

                        @if($errors->has('email') || $errors->has('password'))
                            <div data-abide-error="" class="alert callout">
                                <p>
                                    <i class="fa fa-exclamation-triangle"></i> 
                                    <strong> 
                                        @if($errors->has('email')) 
                                            {{ $errors->first('email') }}
                                        @else 
                                            {{$errors->first('password')}}
                                        @endif
                                    </strong>
                                </p>
                            </div>
                        @endif
                       @include('notification.notify')
                      </div> 
                       
                       
                     </div>
                    <form class="signup-form login-form" role="form" method="POST" action="{{ url('/login') }}">
                        <div class="form-group">
                           <label>{{tr('email')}}</label>
                            
                           <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp" placeholder="{{tr('email')}}" required> 
                        </div>
                        <div class="form-group">
                           <label>{{tr('password')}}</label>

                    <input type="password" name="password" class="form-control" id="password" placeholder="{{tr('password')}}" required>
                            <span class="form-error">
                                @if ($errors->has('password'))
                                    <strong>{{ $errors->first('password') }}</strong>
                                @endif
                            </span>
                        </div>
                        <div class="mt-4">
                           <div class="row">
                              <div class="col-12">
                                 <button type="submit" class="btn btn-outline-primary btn-block btn-lg signup-submit">{{tr('submit')}}</button>
                              </div>
                           </div>
                        </div>
                        <input type="hidden" name="timezone" value="" id="userTimezone">
                     </form>
                     <div class="text-center mt-5">
                        <p class="light-gray">{{tr('new_account')}} <a href="{{route('user.register.form')}}">{{tr('register')}}</a>  | <a href="{{ url('/password/reset') }}">{{tr('forgot_password')}}</a></p>
                     </div>
                  </div>
               </div>
               <?php /*?>
               <div class="col-md-7">
                  <div class="login-main-right bg-white p-5 mt-5 mb-5">
                     <div class="owl-carousel owl-carousel-login">
                        <div class="item">
                           <div class="carousel-login-card text-center">
                              <img src="img/login.png" class="img-fluid" alt="LOGO">
                              <h5 class="mt-5 mb-3">​Watch videos offline</h5>
                              <p class="mb-4">when an unknown printer took a galley of type and scrambled<br> it to make a type specimen book. It has survived not <br>only five centuries</p>
                           </div>
                        </div>
                        <div class="item">
                           <div class="carousel-login-card text-center">
                              <img src="img/login.png" class="img-fluid" alt="LOGO">
                              <h5 class="mt-5 mb-3">Download videos effortlessly</h5>
                              <p class="mb-4">when an unknown printer took a galley of type and scrambled<br> it to make a type specimen book. It has survived not <br>only five centuries</p>
                           </div>
                        </div>
                        <div class="item">
                           <div class="carousel-login-card text-center">
                              <img src="img/login.png" class="img-fluid" alt="LOGO">
                              <h5 class="mt-5 mb-3">Create GIFs</h5>
                              <p class="mb-4">when an unknown printer took a galley of type and scrambled<br> it to make a type specimen book. It has survived not <br>only five centuries</p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <?php */?>
               
            </div>
         </div>
      </section>
      
	  
	  




















<?php /*?>


<div class="login-space">

    <div class="common-form login-common text-center">



        @include('notification.notify')

        <div class="signup-head">
            <h3>{{tr('login')}}</h3>
        </div><!--end  of signup-head-->

        @if((config('services.facebook.client_id') && config('services.facebook.client_secret'))
            || (config('services.twitter.client_id') && config('services.twitter.client_secret'))
            || (config('services.google.client_id') && config('services.google.client_secret')))

            <div class="social-form">
                <div class="social-btn">

                    @if(config('services.facebook.client_id') && config('services.facebook.client_secret'))
                        <div class="social-fb">
                            <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                                <input type="hidden" value="facebook" name="provider" id="provider">
                                <a href="#">
                                    <button type="submit">
                                        <i class="fa fa-facebook"></i>&nbsp;&nbsp;{{tr('login_via_fb')}}
                                    </button>
                                </a>
                            </form>
                        </div>

                    @endif

                    @if(config('services.twitter.client_id') && config('services.twitter.client_secret'))

                        <div class="social-twitter">
                            <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                            <input type="hidden" value="twitter" name="provider" id="provider">
                            <a href="#">
                                <button type="submit">
                                    <i class="fa fa-twitter"></i>&nbsp;&nbsp;{{tr('login_via_twitter')}}
                                </button>
                            </a>
                            </form>
                        </div>

                    @endif

                    @if(config('services.google.client_id') && config('services.google.client_secret'))
                        
                        <div class="social-google">
                            <form class="social-form form-horizontal" role="form" method="POST" action="{{ route('SocialLogin') }}">
                                <input type="hidden" value="google" name="provider" id="provider">
                                <a href="#">
                                    <button type="submit">
                                        <i class="fa fa-google-plus"></i>&nbsp;&nbsp;{{tr('login_via_google')}}
                                    </button>
                                </a>
                            </form>
                        </div>

                    @endif

                </div><!--end of social-btn-->          
            </div><!--end of socila-form-->

            <p class="col-xs-12 divider1">OR</p>

        @endif

        <div class="sign-up login-page">
            {!! csrf_field() !!}

            @if($errors->has('email') || $errors->has('password'))
                <div data-abide-error="" class="alert callout">
                    <p>
                        <i class="fa fa-exclamation-triangle"></i> 
                        <strong> 
                            @if($errors->has('email')) 
                                {{ $errors->first('email') }}
                            @else 
                                {{$errors->first('password')}}
                            @endif
                        </strong>
                    </p>
                </div>
            @endif

            <form class="signup-form login-form" role="form" method="POST" action="{{ url('/login') }}">
                <div class="form-group">

                    <label for="email">{{tr('email')}}</label>

                    <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp" placeholder="{{tr('email')}}" required> 
                    
                </div>

                <div class="form-group">

                    <label for="password">{{tr('password')}}</label>

                    <input type="password" name="password" class="form-control" id="password" placeholder="{{tr('password')}}" required>

                    <span class="form-error">
                        @if ($errors->has('password'))
                            <strong>{{ $errors->first('password') }}</strong>
                        @endif
                    </span>

                </div>

                <input type="hidden" name="timezone" value="" id="userTimezone">

                <div class="change-pwd">
                    <button type="submit" class="btn btn-primary signup-submit">{{tr('submit')}}</button>
                </div>  
                <p>{{tr('new_account')}} <a href="{{route('user.register.form')}}">{{tr('register')}}</a></p>
                <p> <a href="{{ url('/password/reset') }}">{{tr('forgot_password')}}</a></p>           
            </form>
        </div><!--end of sign-up-->

    </div><!--end of common-form-->  

</div><!--end of form-background-->

<?php */?>


@endsection

@section('scripts')

<script src="{{asset('assets/js/jstz.min.js')}}"></script>
<script>
    
    $(document).ready(function() {

        var dMin = new Date().getTimezoneOffset();
        var dtz = -(dMin/60);
        // alert(dtz);
        $("#userTimezone").val(jstz.determine().name());
    });

</script>

@endsection
