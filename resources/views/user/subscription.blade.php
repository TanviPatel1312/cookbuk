@extends( 'layouts.user' )


@section( 'styles' )

<link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/custom-style.css')}}"> 

@endsection

@section('content')


<div class="video-block section-padding">
@include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> </h6>
        </div>
     </div>
     <div class="col-md-12">
       <div class="payment-success text-center">
            <img src="{{asset('images/payment-success.png')}}">
            <h1 class="red-clr">{{tr('thank_you')}}</h1>
            <h3>{{tr('payment_received')}}</h3>
            <p>{{tr('watch_now')}}</p>
            <a href="{{route('user.dashboard')}}" class="top">
                <button class="btn btn-danger"><i class="fa fa-video-camera"></i> &nbsp;{{tr('watch_video')}}</button>
            </a>
        </div>
     </div>
  </div>
</div>


@endsection