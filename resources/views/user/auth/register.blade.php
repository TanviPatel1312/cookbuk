@extends('layouts.user.focused')

@section('styles')

<style type="text/css">
    .auto_select_height {

  }
  

  .select2-container .select2-selection--single {
      height: 40px;
      font-family: 'Arial', Verdana;
  }
  
  /* add select 2 */
  .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 26px;
      position: absolute;
      top: 7px;
      right: 1px;
      width: 20px;
  }
  
  .select2-container--default .select2-selection--single .select2-selection__rendered {
      /* color: #666666; */
      /* line-height: 34px; */
      padding: 4px;
  }
  
  .select2-container--default .select2-selection--single {
      background-color: #fff;
      border: 1px solid #aaa;
      border-radius: 0;
      /* border-radius: 4px; */
  }
  
  .select2-container .select2-selection--single {
    font-family: 'Arial', Verdana;
    font-size: 12px;
    box-sizing: border-box;
    display: block;
    min-height: 40px;
    border-color: #d2d6de;
    outline: 0;
    /* color: #666666 !important; */
  }
  
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    /* color: #666666 !important; */
      font-size: 13px;
  }
  
  .select2-container--default .select2-selection--single .select2-selection__placeholder {
    /* color: #666666 !important; */
    font-family: 'Arial', Verdana !important;
    font-size: 13px;
    
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
 
    top: 6px !important;
  
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #716b6b  !important;
    line-height: 32px !important;
}

.select2-container--default .select2-search--dropdown .select2-search__field {  
    outline: 0;
}
  
  </style>

<link rel="stylesheet" href="{{asset('admin-css/plugins/datepicker/datepicker3.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" />
@endsection

@section('content')




	 <section class="login-main-wrapper" style="height:100%">
         <div class="container-fluid pl-0 pr-0">
            <div class="row no-gutters">
               <div class="col-md-5 p-5 bg-white " style="margin:0px auto; padding-top:20px">
                  <div class="login-main-left" >
                     <div class="text-center mb-5 login-main-left-header pt-4">
                       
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
                        <h5 class="mt-3 mb-3">{{tr('signup')}}</h5>
                       <?php /*?> <p>It is a long established fact that a reader <br> will be distracted by the readable.</p><?php */?>
                       
                       
                       
                      <div>
                         @include('notification.notify')
                       
                      </div> 
                       
                       
                     </div>
                     <form class="signup-form" role="form" method="POST" action="{{ url('/register') }}" id="signup-form">

                    {!! csrf_field() !!}
					 
                    @if($errors->has('email') || $errors->has('name') || $errors->has('password_confirmation') ||$errors->has('password') || $errors->has('age_limit'))
                        <div data-abide-error="" class="alert callout">
                            <p>
                                <i class="fa fa-exclamation-triangle"></i> 
                                <strong> 
                                    @if($errors->has('email')) 
                                        {{ $errors->first('email') }}
                                    @endif

                                    @if($errors->has('name')) 
                                        {{ $errors->first('name') }}
                                    @endif

                                    @if($errors->has('age_limit')) 
                                        {{$errors->first('age_limit')}}
                                    @endif

                                    @if($errors->has('password')) 
                                        {{$errors->first('password')}}
                                    @endif

									@if($errors->has('country')) 
                                        {{$errors->first('country')}}
                                    @endif
									@if($errors->has('state')) 
                                        {{$errors->first('state')}}
                                    @endif


                                    @if($errors->has('password_confirmation'))
                                        {{ $errors->has('password_confirmation') }}
                                    @endif

                                </strong>
                            </p>
                        </div>
                        
                      
                   
                    @endif

                    <div class="form-group">
                        <label for="name">{{tr('name')}}</label>
                        <input type="text" required name="name" class="form-control" id="name" aria-describedby="emailHelp" placeholder="{{tr('name')}}">
                    </div>
                    <div class="form-group">
                        <label for="email">{{tr('email')}}</label>
                        <input type="email" required name="email" class="form-control" id="email" aria-describedby="emailHelp" placeholder="{{tr('email')}}">
                    </div>
				
                	<div class="form-group">
                        <label for="email">Occupation</label>

                        <select required 
                        name="occupation"
                         class="form-control"
                          id="occupation"
                            placeholder="Select Occupation">
                            <option value="">Select Occupation</option>
                            @foreach($occupations as  $occupation)
                                            <option value="{{$occupation->id}}">{{ $occupation->name or '' }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-group">
                        <label for="email">Ethnicity</label>

                        <select required 
                        name="city"
                         class="form-control"
                          id="city"
                            placeholder="Select Ethnicity">
                            <option value="">Select Ethnicity</option>
                            @foreach($ethnicities as  $city)
                            <option value="{{$city->id}}">{{ $city->ethnicity or '' }}</option>
                            @endforeach
                        </select>
                    </div>
                
            
                
               		<div class="form-group">
                        <label for="email">{{tr('country')}}</label>
                        <select  
                         required
                          name="country"
                          class="form-control  country-select2"
                           id="country"  
                           data-url="{{ route('get.country') }}" 
                           {{-- data-clear="#city,#state" --}}
                           data-clear="#state"
                            >
                        
                        </select>
                    </div>
                
                	<div class="form-group">
                        <label for="email">{{tr('state')}}</label>
                        <select  
                         required 
                         name="state" 
                         id="state" 
                         data-url="{{ route('get.state') }}" 
                         data-target="#country" 
                         {{-- data-clear="#city" --}}
                         class="form-control state-select2"
                         
                         >
                        
                        </select>
                    </div>

                    {{-- <div class="form-group">
                        <label for="email">City</label>
                        <select required
                         name="city" 
                         data-url="{{ route('get.city') }}" 
                                    data-target="#state" 
                                    class="form-control city-select2" 
                         id="city" 
                        >
                        <option value=""></option>
                        </select>
                    </div> --}}
                
                
                    <div class="form-group">
                        <label for="dob">{{tr('dob')}}</label>
                        <input type="text" readonly name="dob" class="form-control" placeholder="{{tr('enter_dob')}}" id="dob" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="password">{{tr('password')}}</label>
                        <input type="password" required name="password"  class="form-control" id="password" placeholder="{{tr('password')}}">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">{{tr('confirm_password')}}</label>
                        <input type="password" required name="password_confirmation"  class="form-control" id="password_confirmation" placeholder="{{tr('confirm_password')}}">
                    </div>

                    <input type="hidden" name="timezone" value="" id="userTimezone">

                    <div class="change-pwd">
                        <button type="submit" class="btn btn-outline-primary btn-block btn-lg signup-submit">{{tr('submit')}}</button>
                    </div>  
                         
                </form>
                     <div class="text-center mt-5">
                        <p class="light-gray">{{tr('already_account')}} <a href="{{route('user.login.form')}}">{{tr('login')}}</a></p>
                     </div>
                  </div>
               </div>
                
               
            </div>
         </div>
      </section>
      
	
      <div id="commonvalidation" data-validation="{{ url('common_check_exist') }}"></div>
	

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" ></script>
    <script src="{{ asset('assets/js/selectjs.js') }}"></script>


  <!--form-background end-->

@endsection


@section('scripts')

<script src="{{asset('assets/js/jstz.min.js')}}"></script>

<script src="{{asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')}}"></script> 

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {

    $.validator.addMethod("pwcheck", function(value) {
            return /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/.test(value) // consists of only these
        });
    $('#occupation').select2();
    $('#city').select2();
});
    $(document).ready(function() {
     
        var max_age_limit = "{{Setting::get('max_register_age_limit' , 18)}}";
   
        max_age_limit = max_age_limit ? "-"+max_age_limit+"y" : "-15y";
      

        $('#dob').datepicker({
            autoclose:true,
            format : 'dd-mm-yyyy',
            endDate: max_age_limit,
        });

        var dMin = new Date().getTimezoneOffset();

        var dtz = -(dMin/60);
        $("#userTimezone").val(jstz.determine().name());
    });
    

</script>





<script>

    $(document).ready(function () {


        $('#signup-form').validate({
            debug: false,
       
            rules: {
                email: {
                required: true,
                remote: {
                    async: false,
                    url:  $('#commonvalidation').attr('data-validation'),
                    type: "post",
                    data: {
                        form_field: function () {
                            return $("#email").val();
                        },
                        id: function ()
                        {
                            return $("#id").val();
                        },
                        db_field: function () {
                            return 'email';
                        },
                        table: function () {
                            return 'users';
                        },
                      
                    }
                }
            },
            password: {
                required: true,
                minlength: 6
                },
              password_confirmation: {
                required: true,
                minlength: 6,
                equalTo: "#password"
                }

            },
            messages: {
                email: {
                remote:"Email already exists."
            },     password: {
                        minlength: "Please enter atleast 6 characters."
                    },
                     password_confirmation: {
                        minlength: "password must be at least 6 characters long.",
                        equalTo: "Confirm password does not match to password."

                    }
               
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.appendTo(element.parent()).addClass('text-danger');
            },
            submitHandler: function (e) {
                return true;
            },
           
         
        })


    });
</script>

@endsection