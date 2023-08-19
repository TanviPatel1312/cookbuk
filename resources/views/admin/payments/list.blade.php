@extends('layouts.admin')

@section('title', "Payments")

@section('content-header') 

{{"Payments"}} 

{{-- <a href="#" id="help-popover" class="btn btn-danger" style="font-size: 14px;font-weight: 600" title="{{tr('any_help')}}">{{tr('help')}}</a> --}}

<div id="help-content" style="display: none">

    <ul class="popover-list">
        <li><span class="text-green"><i class="fa fa-check-circle"></i></span> - {{tr('paid_subscribed_user')}}</li>
        <li><span class="text-red"><i class="fa fa-times"></i></span> - {{tr('unpaid_subscribed_user')}}</li>
        <li><b>{{tr('redeems')}} - </b> {{tr('current_wallet_amount_user')}} </li>
        <li><b>{{tr('validity_days')}} - </b> {{tr('expiry_days_subscription_user')}}</li>

    </ul>
    
</div>

@endsection

{{-- @section('breadcrumb')
    <li><a href="{{route('admin.dashboard')}}"><i class="fa fa-dashboard"></i>{{tr('home')}}</a></li>
    <li class="active"><i class="fa fa-user"></i> {{tr('users')}}</li>
@endsection --}}

@section('content')


	@include('notification.notify')

	<div class="row">
        <div class="col-xs-12">
          <div class="box box-primary">
          	<div class="box-header label-primary">
                <b style="font-size:18px;">{{"Payments"}}</b>

                {{-- <a href="{{route('admin.users.create')}}" class="btn btn-default pull-right">{{tr('add_user')}}</a> --}}

                <!-- EXPORT OPTION START -->

					{{-- @if(count($users) > 0 ) --}}
	                
		                {{-- <ul class="admin-action btn btn-default pull-right" style="margin-right: 20px">
		                 	
							<li class="dropdown">
				                <a class="dropdown-toggle" data-toggle="dropdown" href="#">
				                  {{tr('export')}} <span class="caret"></span>
				                </a>
				                <ul class="dropdown-menu">
				                  	<li role="presentation">
				                  		<a role="menuitem" tabindex="-1" href="{{route('admin.users.export' , ['format' => 'xls'])}}">
				                  			<span class="text-red"><b>{{tr('excel_sheet')}}</b></span>
				                  		</a>
				                  	</li>

				                  	<li role="presentation">
				                  		<a role="menuitem" tabindex="-1" href="{{route('admin.users.export' , ['format' => 'csv'])}}">
				                  			<span class="text-blue"><b>{{tr('csv')}}</b></span>
				                  		</a>
				                  	</li>
				                </ul>
							</li>
						</ul> --}}

					{{-- @endif --}}

	            <!-- EXPORT OPTION END -->
			</div>
			
            <div class="box-body table-responsive">
				<div class="row">
					<div class="col-sm-12">
						<div class="card p-3">
			
							<div class="dt-responsive">
								<div class="row">
									<div class="col-md-2 form-group">
										<label for="date_from">From Date :</label>
			
										<input type="text" class="form-control dateFrom" id="date_from" autocomplete="off"
											   readonly="">
			
									</div>
			
									<div class="col-md-2 form-group">
										<label for="date_to">To Date :</label>
			
										<input type="text" class="form-control dateTo" id="date_to" autocomplete="off" readonly="">
			
			
									</div>
			
									{{-- <div class="col-md-3 form-group">
										<label for="date_to">Status :</label>
			
										<select name="status" id="status" class="form-control">
											<option value="">Select Status</option>
											<option value="approved">Approved</option>
											<option value="pending">Pending</option>
											<option value="canceled">Canceled</option>
											<option value="expired">Expired</option>
			
										</select>
			
			
									</div> --}}
			
									<div class="col-md-3 form-group">
										<div style="margin-top: 25px;"></div>
										<button class="btn btn-danger" type="button" id="btn_clear" name="btn_clear"
												style="margin-top: 3px;">Clear
										</button>
										<button type="submit" id="search" class="btn btn-success" style="margin-top: 3px;"><i
												class="fa fa-search"></i>&nbsp;Search
										</button>
			
			
									</div>
			
			
								</div>
							</div>
			
						</div>
			
					</div>
				</div>
				<hr>
				<table 
				 class="table" id="payment_table" data-url="{{ route('admin.payments.datatablelist') }}"  style="width: 100%;">
					<thead class="thead-dark">
						<tr>
							<th style="width:5%">No</th>
							<th style="width:10%">Payment Id</th>
							<th style="width:10%">Date</th>
							<th style="width:20%">name</th>
							<th style="width:5%">Payment Mode</th>
							<th style="width:5%">Amount</th>
							<th  data-orderable="false" class="status">Status</th>
							{{-- <th style="width:5%" data-orderable="false" class="text-center">Action</th> --}}
						</tr>
					</thead>
				   
				</table>
            </div>
          </div>
        </div>
    </div>

@endsection


@section('scripts')

<script src="{{ asset('assets/js/payment-datatable.js') }}"></script>

@endsection
