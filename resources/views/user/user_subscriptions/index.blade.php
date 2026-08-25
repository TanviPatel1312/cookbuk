@extends('layouts.user')


@section('content')







<div class="video-block section-padding">
@include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> {{tr('subscriptions')}} </h6>
        </div>
     </div>
     <div class="col-md-12">
     <div class="row">
         <div class="col-6 ">
         <a href="{{route('user.channel', $channel_details->id)}}"> {{$channel_details->name}}</a>
         
        </div>
        <div class="col-6   pull-right" style="text-align:right">
                                    @if($channel_details->user_id == Auth::user()->id)
    
                                        <a href="{{route('user.user_subscriptions.create', ['channel_id' => $channel_details->id])}}" class="btn btn-default active pull-right">	<i class="fa fa-plus"></i> <b>{{tr('add_subscription')}}</b>
                                        </a>
    
                                    @else 
    
                                        <a href="{{route('user.user_subscriptions.history', ['channel_id' => $channel_details->id])}}" class="btn btn-success active pull-right">	<i class="fa fa-eye"></i> <b>{{tr('my_plans')}}</b>
    
                                        </a>
    
                                    @endif
               </div>
     
     </div>
     </div>
     
     
     
     
     	@if(count($user_subscriptions) > 0)
									
		@foreach($user_subscriptions as $s =>   $subscription)
        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
            <div class="new-subs-card">
                <div class="new-subs-card-img">
                    <img src="{{asset('images/subscriptions-blue.png')}}" alt="{{$subscription->title}}">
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
                @if(Auth::user()->id == $subscription->user_id)

                <div>
                    <a href="{{route('user.user_subscriptions.edit', ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $subscription->channel_id])}}" class="btn btn-primary active   text-uppercase btn-flat">
                        <i class="fa fa-pencil"></i> {{tr('edit')}}
                    </a>

                    <a href="{{route('user.user_subscriptions.delete', ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $subscription->channel_id])}}" class="btn btn-info active  text-uppercase btn-flat" onclick="return confirm('Are you sure?')">
                        <i class="fa fa-trash"></i> {{tr('delete')}}
                    </a>

                    <a href="{{route('user.user_subscriptions.subscribers', ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $subscription->channel_id])}}" class="btn btn-primary active   text-uppercase btn-flat">
                        {{tr('subscribers')}} ({{$subscription->total_subscription}})
                    </a>

                </div>

                @else

                    <div>
                        <a href="{{route('user.user_subscriptions.invoice' , ['user_subscription_id' => $subscription->user_subscription_id, 'channel_id' => $channel_details->id])}}" class="btn btn-sm btn-primary subscribe-btn">
                            {{tr('choose_plan')}}
                        </a>
                    </div>

                @endif
                
                
                
                     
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
