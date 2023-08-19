<?php $__env->startSection('title', "Payments"); ?>

<?php $__env->startSection('content-header'); ?> 

<?php echo e("Payments"); ?> 

<?php /* <a href="#" id="help-popover" class="btn btn-danger" style="font-size: 14px;font-weight: 600" title="<?php echo e(tr('any_help')); ?>"><?php echo e(tr('help')); ?></a> */ ?>

<div id="help-content" style="display: none">

    <ul class="popover-list">
        <li><span class="text-green"><i class="fa fa-check-circle"></i></span> - <?php echo e(tr('paid_subscribed_user')); ?></li>
        <li><span class="text-red"><i class="fa fa-times"></i></span> - <?php echo e(tr('unpaid_subscribed_user')); ?></li>
        <li><b><?php echo e(tr('redeems')); ?> - </b> <?php echo e(tr('current_wallet_amount_user')); ?> </li>
        <li><b><?php echo e(tr('validity_days')); ?> - </b> <?php echo e(tr('expiry_days_subscription_user')); ?></li>

    </ul>
    
</div>

<?php $__env->stopSection(); ?>

<?php /* <?php $__env->startSection('breadcrumb'); ?>
    <li><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="fa fa-dashboard"></i><?php echo e(tr('home')); ?></a></li>
    <li class="active"><i class="fa fa-user"></i> <?php echo e(tr('users')); ?></li>
<?php $__env->stopSection(); ?> */ ?>

<?php $__env->startSection('content'); ?>


	<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

	<div class="row">
        <div class="col-xs-12">
          <div class="box box-primary">
          	<div class="box-header label-primary">
                <b style="font-size:18px;"><?php echo e("Payments"); ?></b>

                <?php /* <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-default pull-right"><?php echo e(tr('add_user')); ?></a> */ ?>

                <!-- EXPORT OPTION START -->

					<?php /* <?php if(count($users) > 0 ): ?> */ ?>
	                
		                <?php /* <ul class="admin-action btn btn-default pull-right" style="margin-right: 20px">
		                 	
							<li class="dropdown">
				                <a class="dropdown-toggle" data-toggle="dropdown" href="#">
				                  <?php echo e(tr('export')); ?> <span class="caret"></span>
				                </a>
				                <ul class="dropdown-menu">
				                  	<li role="presentation">
				                  		<a role="menuitem" tabindex="-1" href="<?php echo e(route('admin.users.export' , ['format' => 'xls'])); ?>">
				                  			<span class="text-red"><b><?php echo e(tr('excel_sheet')); ?></b></span>
				                  		</a>
				                  	</li>

				                  	<li role="presentation">
				                  		<a role="menuitem" tabindex="-1" href="<?php echo e(route('admin.users.export' , ['format' => 'csv'])); ?>">
				                  			<span class="text-blue"><b><?php echo e(tr('csv')); ?></b></span>
				                  		</a>
				                  	</li>
				                </ul>
							</li>
						</ul> */ ?>

					<?php /* <?php endif; ?> */ ?>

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
			
									<?php /* <div class="col-md-3 form-group">
										<label for="date_to">Status :</label>
			
										<select name="status" id="status" class="form-control">
											<option value="">Select Status</option>
											<option value="approved">Approved</option>
											<option value="pending">Pending</option>
											<option value="canceled">Canceled</option>
											<option value="expired">Expired</option>
			
										</select>
			
			
									</div> */ ?>
			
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
				 class="table" id="payment_table" data-url="<?php echo e(route('admin.payments.datatablelist')); ?>"  style="width: 100%;">
					<thead class="thead-dark">
						<tr>
							<th style="width:5%">No</th>
							<th style="width:10%">Payment Id</th>
							<th style="width:10%">Date</th>
							<th style="width:20%">name</th>
							<th style="width:5%">Payment Mode</th>
							<th style="width:5%">Amount</th>
							<th  data-orderable="false" class="status">Status</th>
							<?php /* <th style="width:5%" data-orderable="false" class="text-center">Action</th> */ ?>
						</tr>
					</thead>
				   
				</table>
            </div>
          </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>

<script src="<?php echo e(asset('assets/js/payment-datatable.js')); ?>"></script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>