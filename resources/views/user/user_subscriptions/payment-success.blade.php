@extends( 'layouts.user' )


@section( 'styles' )

<link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/custom-style.css')}}"> 

@endsection

@section('content')

<div class="video-block section-padding">
	<div class="row">

		<div class="page-inner col-md-12">

			@include('notification.notify')

			<div class="col-xs-12 col-sm-12  col-md-12 col-lg-12">
				<div class="payment-success text-center" style="margin:0px auto">

					<img src="{{asset('images/payment-success.png')}}">

					<h1 class="red-clr">{{tr('thank_you')}}</h1>

					<h3>{{tr('payment_received')}}</h3>

					<p>{{tr('watch_now')}}</p>

					<a href="{{route('user.channel', $user_subscription_details->channel_id)}}" class="top">
						<button class="btn btn-primary"><i class="fa fa-video-camera"></i> &nbsp;{{tr('watch_video')}}</button>
					</a>
					
				</div>
			</div>

		</div>

	</div>
</div>

@endsection