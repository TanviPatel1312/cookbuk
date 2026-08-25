@extends('layouts.user')


@section('content')




<div class="video-block section-padding">
@include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> {{tr('subscriptions')}}</h6>
        </div>
     </div>
     
       @if(count($subscriptions) > 0)
        @foreach($subscriptions as $s => $subscription)
        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
            <div class="new-subs-card">
                <div class="new-subs-card-img">
                    <img src="{{asset('images/subscriptions1.png')}}" alt="{{$subscription->title}}">
                    <div class="new-subs-card-title">
                        <div>
                            <h2 class="amt">
                                <span class="sign">{{ Setting::get('currency')}}</span>
                                <span class="cash"><strong>{{$subscription->amount}}</strong></span>
                                <span class="period"> / {{$subscription->plan}} month</span>
                            </h2>
                            <h4 class="title">{{$subscription->title}}</h4>
                        </div>
                    </div>
                </div>
                <div class="new-subs-card-details">
                    
                    <?php echo $subscription->description; ?>
                </div>
                <div>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="{{route('user.subscription.invoice' , ['s_id' => $subscription->id])}}" class="btn btn-primary btn-block">{{tr('choose_plan')}}</a>
                </div>
            </div>
        </div>
        @endforeach

        @else
        <div class="col-xs-12">
        	<img src="{{asset('images/no-result.jpg')}}" class="img-responsive auto-margin">
        </div>
    	@endif
     
  </div>
</div>
 





 

@endsection
