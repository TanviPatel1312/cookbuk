@extends('layouts.user')

@section('content')


<div class="video-block section-padding">
@include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> {{tr('delete_account_heading')}}</h6>
        </div>
     </div>
     <div class="col-md-12">
      <p> <strong style="color: brown">Note:</strong> {{tr('delete_account_content')}}</p>
      
      
     <div class="sign-up login-page" style="display:block; margin:0px auto; max-width:400px"> 

                        @if($errors->has('password'))
                            <div data-abide-error="" class="alert callout">
                                <p>
                                    <i class="fa fa-exclamation-triangle"></i> 
                                    <strong> 
                                        @if($errors->has('password')) 
                                            $errors->first('password')
                                        @endif
                                    </strong>
                                </p>
                            </div>
                        
                        @endif

                        <form class="signup-form login-form" role="form" method="POST" action="{{ route('user.delete.account.process') }}">

                            <div class="form-group">
                                <label for="password">{{tr('password')}}</label>
                                <input type="password" required name="password" class="form-control" id="password" placeholder="{{tr('password')}}">

                                <span class="form-error">
                                    @if ($errors->has('password'))
                                        <strong>{{ $errors->first('password') }}</strong>
                                    @endif
                                </span>

                            </div>

                            <div class="change-pwd">
                            
                                @if(Setting::get('admin_delete_control') == 1)

                                    <button type="button" disabled class="btn btn-primary signup-submit">{{tr('delete')}}</button>

                                @else

                                    <button type="submit" class="btn btn-primary signup-submit">{{tr('delete')}}</button>

                                @endif

                            </div>  
                
                        </form>
                    </div>
      
      
      
      
      
      
      
      
      
      
      
     </div>
  </div>
</div>









 

@endsection
