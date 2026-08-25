



<div class="video-block section-padding" style="width:100%">
        
     

        <div class="row">

            <div class="col-sm-12 profile-view"  style="padding:0px 20px">

                <h6 >
                    
                    @if($user_subscription_details->id) 

                        {{tr('edit_subscription')}}  

                      

                    @else 

                        {{tr('add_subscription')}}   

                        
                    @endif
				</h6>
                
                <div class="row">
                <div class="col-6">
                	 
					<a href="{{route('user.channel', $channel_details->id)}}">{{$channel_details->name}}</a>
				</div>
                <div class="col-6 text-right " style="text-align:right">
                   &nbsp;&nbsp;&nbsp;&nbsp; <a href="{{route('user.user_subscriptions.index', ['channel_id' => $channel_details->id])}}" style="float:right;letter-spacing: 0.7px" class="btn btn-success">
                        {{tr('view_subscriptions')}}
                    </a>
				</div>
                </div>
                

                @include('notification.notify')

			<div class="row">
             

                <form action="{{route('user.user_subscriptions.save')}}" method="POST" enctype="multipart/form-data" role="form" style="width:100%">

                    <div class="box-body" style="width:100%">

                         

                            @if($user_subscription_details->id) 

                            <input type="hidden" name="user_subscription_id" value="{{$user_subscription_details->id}}">

                            @endif

                            <input type="hidden" name="channel_id" value="{{$channel_details->id}}">

                            <input type="hidden" name="user_id" value="{{Auth::user()->id}}">

                            

                                <div class="form-group col-md-6">

                                    <label for="title" class="">{{tr('title')}}</label>

                                    <input type="text" required name="title" class="form-control" id="title" value="{{old('title') ?: $user_subscription_details->title}}" placeholder="{{tr('title')}}" >
                                </div>

                                <div class="form-group col-md-6">
                                    
                                    <label for="amount" class="">{{tr('amount')}}</label>

                                    <p> ( {{tr('user_subscription_admin_commission')}} {{Setting::get('user_channel_subscription_commission')}} % - <b> {{Setting::get('currency')}} <span id="admin_commission" class="text-green">{{(Setting::get('user_channel_subscription_commission') / 100) * $user_subscription_details->amount}}</span></b>)</p>

                                    <input type="number" required name="amount" class="form-control" id="amount" placeholder="{{tr('amount')}}" step="any" min="0" value="{{old('amount') ?: $user_subscription_details->amount}}">
                                
                                </div> 

                            


                            <!-- <div class="col-lg-3" style="display: none;">

                                <label for="image" class="">{{tr('image')}}</label>

                                <input type="file" name="image" class="form-control" id="image" value="{{old('image')}}" placeholder="{{tr('image')}}" accept="image/png, image/jpeg" onchange="loadFile(this, 'image_preview')" style="display: none" >

                                <div class="clearfix"></div>

                                <img id="image_preview" style="width:100%;height:150px;" src="{{$user_subscription_details->image ? $user_subscription_details->image : asset('images/subscription.jpg')}}" onclick="$('#image').click()">

                            </div> -->

                           

                                <div class="form-group col-md-6">
                                        
                                    <label for="plan" class="">{{tr('plan')}} <br>

                                    <small><span class="text-danger"><b>{{tr('plan_note')}}</b></span></small></label>

                                    <input type="number" min="1" max="12" pattern="[0-9][0-2]{2}"  required name="plan" class="form-control" id="plan" value="{{old('plan') ?: $user_subscription_details->plan}}" title="Please enter the plan months. Max : 12 months" placeholder="{{tr('plan')}}">
                                </div>

                                                 

                                <div class="form-group col-md-6">

                                    <label for="description" class="">{{tr('description')}}</label>

                                    <div class="clearfix"></div>

                                    <textarea name="description" required class="form-control" placeholder="{{tr('description')}}.">{{old('description') ?: $user_subscription_details->description}}</textarea>
                                
                                </div>
                            
                         
                    </div>

                    <div class="box-footer">
                    	<div class="form-group col-md-6">
                        <button type="submit" class="btn btn-success pull-right">{{tr('submit')}}</button>
                        </div>
                    </div>
                
                </form>

			 
            </div>
            
            
            </div>

        </div>

     

</div>

@section('scripts')
    
    <script src="http://cdn.ckeditor.com/4.5.5/standard/ckeditor.js"></script>
    
    <script>

        var admin_commission_percentage = "{{Setting::get('user_channel_subscription_commission', 0)}}";

        $('#amount').on('input', function() {

            var amount = $('#amount').val();

            var admin_commission = (admin_commission_percentage / 100) * amount;

            $('#admin_commission').html(Number((admin_commission).toFixed(3)));
            
        });



        // CKEDITOR.replace( 'ckeditor' );
    
    </script>
@endsection