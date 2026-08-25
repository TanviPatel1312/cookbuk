
@extends( 'layouts.user' )


@section( 'styles' )

<link rel="stylesheet" type="text/css" href="{{asset('streamtube/css/custom-style.css')}}"> 

@endsection



@section('content')

<script type="text/javascript">

	history.pushState(null, document.title, location.href);
	window.addEventListener('popstate', function (event)
	{
	  history.pushState(null, document.title, location.href);
	});
  
  </script>



<div class="video-block section-padding">


			@include('notification.notify')

			<div class="invoice p-5">
				<div class="row" > 
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
						<div class="text-center invoice1 white-bg">
						 	<div class="row">
                            
						 		<!-- <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 invoice-img" style=" ">
                                <img src="{{$streamer->picture}}" class="image-fluid"/>
							 		 <div class="row" style="margin-top:10px; margin-bottom:10px">
                                    	<div class="col-12 text-center">
							 			 
										 	<span class=" " style="color:#FFF;background: rgb(54,64,236);
background: linear-gradient(180deg, rgba(54,64,236,0.2553221117548582) 0%, rgba(0,9,255,0.3365546047520571) 100%); padding:5px 20px ; border-radius:50px; font-size:18px">{{$streamer->name}}</span>
										 	 
									 	 
                                    </div>
                                    </div>      
									 
                                    <div class="row">
                                    	<div class="col-12 text-center">
                                        	{{$streamer->description}} 
                                        </div>
                                    </div>
								</div> -->
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
									<div class="d-flex flex-row  rounded">
										<div class="p-0 w-25">
											<img src="{{$streamer->picture}}" class="img-fluid border-0 rounded-circle" />
											<h4 class="text-primary mb-0 text-left text-uppercase media-user-name">{{$streamer->name}}</h4>
										</div>
										<div class="pl-3 pt-2 pr-2 pb-2 w-75 media-user-detail">
												<ul class="m-0 float-left mt-5 smallText ul-details" style="font-size:20px; list-style: none; margin:0; padding: 0">
						                            <li class="text-center"> 12</li>
						                            <li>FOLLOWERS</li>
						                        </ul>
						                        <ul class="m-0 float-left mt-5 pl-2 smallText ul-details" style="font-size:20px; list-style: none; margin:0; padding: 0">
						                            <li class="text-center"> {{Setting::get('currency')}}{{$streamer->perminute}}</li>
						                            <li>PER MINUTES</li>
						                        </ul>
												<p class="text-right m-0 mt-5 ul-details">
						                            <a href="#" class="btn btn-primary">
						                            	<i class="far fa-envelope"></i> 
						                            	<span class="button-text">Message</span>
						                        	</a>
						                        </p>
										</div>
									</div>
									<p class="text-info mb-1 text-justify">{{$streamer->description}}</p>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 white-bg">

									


									<div class="spacing1">
									 	 <form action="{{route('user.live-videos.payment-url', ['id'=>$video->id])}}" method="post">
                                        <table  class="table text-left  top-space table-sripped">
									 		<tbody>
									 			
											    <tr  class="danger">
												    <td>Amount Per Minute </td>
												    <td class="text-right" width="100px"> {{Setting::get('currency')}} {{$streamer->perminute}}</td>
											    </tr>
											    <tr id="coupon_value_tr" style="display: none">
											        <td>{{tr('coupon_value')}}</td>
											        <td id="coupon_value"></td>
											    </tr>

											    <tr id="coupon_amount_tr" style="display: none">
											        <td>{{tr('coupon_amount')}}</td>
											        <td> {{Setting::get('currency')}}<span id="coupon_amount_val"></span></td>
											    </tr>
											    
                                                
                                               <tr  class="danger">
												    <td>Number of Minutes</td>
												    <td class="text-right">
													<input id="minutes"
													 name="minutes"
													 readonly
													  {{-- value="1" --}}
													   type="number"
													   value="{{$streamer->max_minpersession}}"
														placeholder="Amount"
														 pattern="[0-9]{0,}"
														  class="form-control signup-form1"
														   onkeypress="return isCorrectKey(event)" 
														   onchange="calculate_amount(this)"
															min="1"
															 style="height:22px;text-align:right; padding:2px; line-height:10px" max="{{$streamer->max_minpersession}}" /></td>
											    </tr>
                                               
                                               
                                                <tr>
											        <td>{{tr('total')}}</td>
											        <td class="text-right"> {{Setting::get('currency')}} <span id="remaining_amount">{{$streamer->perminute}}</span></td>
											    </tr> 
										    </tbody>
										</table>
										
									   

									    	<!-- coupon code -->
											<div class="input-group coupon-code" style="display:none">
											    <input id="coupon_code" type="text" class="form-control" name="coupon_code" placeholder="{{tr('coupon_code')}}">
											    <button class="input-group-addon btn btn-danger" type="button" onclick="applyCouponPPV()">{{tr('apply')}}</button>
											</div>
											<!-- coupon code -->

											<?php /*?><h4 class="no-margin black-clr top" style="margin-top:10px; margin-bottom:10px">{{tr('payment_options')}}</h4><?php */?>

									    	<?php /*?><div style="text-align:left">
												<label class="radio1">
												    <input id="radio1" type="radio" name="payment_type" checked value="1">
													<span class="outer"><span class="inner"></span></span>{{tr('paypal')}}
												</label>
											</div><?php */?>
											<div class="clear-fix"></div>

											@if(Setting::get('payment_type') == 'stripe')
											<div style="text-align:left;display:none">
											    <label class="radio1">
												    <input id="radio2" type="radio" name="payment_type"  checked value="2">
												    <span class="outer"><span class="inner"></span></span>{{tr('card_payment')}}
												</label>
											</div>

											@endif
											<div class="clear-fix"></div>
											<div class="text-right top">
												<button class="btn btn-danger" id="my_button">
													<i class="fa fa-credit-card"></i> &nbsp; {{tr('pay_now')}}
												</button>
											</div>
				 						</form>
			 						</div>
								</div>
							 </div>
						</div>
					</div>
				</div>
			</div>
			<!-- =========INVOICE TEMPLATE ENDS========= -->
			 

</div>
@endsection

@section('scripts')

<script>
	  localStorage.setItem('countdown','');
	  localStorage.setItem('countdown_wait','');

	  


	var totalminute='{{$streamer->max_minpersession}}';
	function calculate_amount(element)
	{
		var streameramt='{{$streamer->perminute}}';
		var totalminute='{{$streamer->max_minpersession}}';

		chkplushOne=totalminute+1;

		if(element.value <=0){
			element.value='1'
			}
			//  else if(element.value >=totalminute)
			//  {
			// 	 element.value=totalminute;
			// 	 alert('max minnute per persession is '+totalminute);
			//  }
		var total= parseInt(element.value) *  parseInt(streameramt);
		$('#remaining_amount').html(total)
	}
	
	$(document).ready(function(e) {
        calculate_amount(document.getElementById('minutes'))
    });
	
    $('#my_button').on('click', function(){

		


	// if($('#minutes').val() >=totalminute)
	// 	{  
	// 		$('#minutes').blur();
	// 			 alert('max minnute per persession is '+totalminute);
	// 			 return false;
	// 	}else{

		setTimeout(function(){
			$('#my_button').attr("disabled", true);
			}, 1000);

		// }



        // alert('paypal action');
        
    });
    function applyCouponPPV() {

    	var coupon_code = $("#coupon_code").val();

    	var video_tape_id = "{{$video->id}}";

    	var user_id = "{{Auth::check() ? Auth::user()->id : ''}}";

    	var token = "{{Auth::check() ? Auth::user()->token : ''}}";

    	$.ajax({

    		type : "post",

    		url : "{{url('userApi/apply/coupon/live-videos')}}",

    		data : {coupon_code : coupon_code, live_video_id : video_tape_id,
    				id : user_id, token : token},

    		success : function(data) {

				$("#coupon_amount_tr").hide();

				$("#coupon_value_tr").hide();

				$("#coupon_amount_val").text("");

				$("#coupon_value").text("");

				$("#remaining_amount").text("{{$video->ppv_amount}}");

    			if(data.success) {

    				$("#coupon_amount_tr").show();

    				$("#coupon_value_tr").show();

    				$("#coupon_amount_val").text(data.data.coupon_amount);

					$("#coupon_value").text(data.data.original_coupon_amount);

					$("#remaining_amount").text(data.data.remaining_amount);
    			} else {

    				alert(data.error_messages);
    			}

    		},

    		error : function(data) {


    		},
    	});
    }
</script>

@endsection