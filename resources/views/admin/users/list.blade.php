@extends('layouts.admin')

@section('title', tr('users'))

@section('content-header') 

{{tr('users')}} 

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
                <b style="font-size:18px;">{{tr('users')}}</b>

                <a href="{{route('admin.users.create')}}" class="btn btn-default pull-right">{{tr('add_user')}}</a>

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
				<table 
				 class="table" id="user_table" data-url="{{ route('admin.users.datatablelist') }}"  style="width: 100%;">
					<thead class="thead-dark">
						<tr>
							<th style="width:5%">No</th>
							<th style="width:10%">Image</th>
							<th style="width:10%">Name</th>
							<th style="width:20%">Email</th>
							<th style="width:5%" data-orderable="false" class="status">Status</th>
							<th style="width:5%" data-orderable="false" class="text-center">Action</th>
						</tr>
					</thead>
				   
				</table>
            </div>
          </div>
        </div>
    </div>

@endsection


@section('scripts')



<script src="{{ asset('assets/js/user-datatable.js') }}"></script>

@endsection
