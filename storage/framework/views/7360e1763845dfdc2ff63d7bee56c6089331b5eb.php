<?php $__env->startSection('title', tr('users')); ?>

<?php $__env->startSection('content-header'); ?> 

<?php echo e(tr('users')); ?> 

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
                <b style="font-size:18px;"><?php echo e(tr('users')); ?></b>

                <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-default pull-right"><?php echo e(tr('add_user')); ?></a>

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
				<table 
				 class="table" id="user_table" data-url="<?php echo e(route('admin.users.datatablelist')); ?>"  style="width: 100%;">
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

<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>



<script src="<?php echo e(asset('assets/js/user-datatable.js')); ?>"></script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>