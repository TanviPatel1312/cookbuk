@extends('layouts.user.focused')

@section('content')
    <?php

        if( config('mail.username') &&  config('mail.password')) {

            $disabled = false;

        } else {

            $disabled = true;
        }

    ?>
 <section class="login-main-wrapper">
	  
	  
	  
	  
         <div class="container-fluid pl-0 pr-0">
            <div class="row no-gutters">
               <div class="col-md-5 p-5 bg-white full-height" style="margin:0px auto; padding-top:20px">
                  <div class="login-main-left" >
                     <div class="text-center mb-5 login-main-left-header pt-4">
                       
                        <a href="{{route('user.dashboard')}}" class="">
                                @if(Setting::get('site_logo'))
                                    <img src="{{Setting::get('site_logo')}}" class="img-fluid">
                                @else
                                    <img src="{{asset('logo.png')}}" class="img-fluid">
                                @endif
                            </a>
     					<h5 class="mt-3 mb-3">{{tr('forgot_password')}}</h5>
     </div>
     
     @include('notification.notify')
     
     
     
     <form class="signup-form login-form" method="post" action="{{ $disabled ? '' : route(
                'user.forgot.password') }}">
                     {!! csrf_field() !!}

                     @if($disabled)

                        <p>{{tr('forgot_password_note')}}</p>    

                     @endif

                    @if($errors->has('email'))
                        <div data-abide-error="" class="alert callout">
                            <p>
                                <i class="fa fa-exclamation-triangle"></i> 
                                <strong> 
                                    @if($errors->has('email')) 
                                        {{ $errors->first('email') }}
                                    @endif
                                </strong>
                            </p>
                        </div>
                    @endif
                    <div class="form-group">
                        <label for="exampleInputEmail1">{{tr('email')}}</label>
                        <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter Your email">
                    </div>

                    <div class="change-pwd">    
                        @if($disabled)
                        <button type="button" class="btn btn-outline-primary btn-block btn-lg signup-submit" disabled>{{tr('submit')}}</button>
                        @else
                        <button type="submit" class="btn btn-outline-primary btn-block btn-lg signup-submit">{{tr('submit')}}</button>
                        @endif
                    </div>          
                    <p>{{tr('already_account')}} <a href="{{route('user.login.form')}}">{{tr('login')}}</a></p>         
                </form>
     
     
     
      
         </div>
         
         		</div>
            </div>
         </div>
</section>
      
     
      
    

@endsection
