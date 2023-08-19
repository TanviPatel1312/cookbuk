<?php $__env->startSection('content'); ?>





<div class="video-block section-padding">
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> My Account</h6>
        </div>
     </div>
     
       	
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                  <a href="<?php echo e(route('user.profile')); ?>"><img src="<?php echo e(Auth::user()->picture); ?>" onError="this.onerror=null;this.src='<?php echo e(asset('placeholder.png')); ?>';" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.profile')); ?>" class="settings-link"><?php echo e(tr('view_profile')); ?></a>
                  </div> 
               </div>
            </div>
         </div>
         
         
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="<?php echo e(route('user.subscription.payperminute')); ?>"><img src="<?php echo e(asset('images/subscription-history.png')); ?>" onError="this.onerror=null;this.src='<?php echo e(asset('placeholder.png')); ?>';" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.subscription.payperminute')); ?>" class="settings-link">Amount Setup</a>
                  </div> 
               </div>
            </div>
         </div>
        
        
        
         <?php /*?> 
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="{{route('user.subscription.history')}}"><img src="{{asset('images/subscription-history.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.subscription.history')}}" class="settings-link">{{tr('my_plans')}}</a>
                  </div> 
               </div>
            </div>
         </div>
        
      <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="{{route('user.subscriptions')}}"><img src="{{asset('images/subscription.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.subscriptions')}}" class="settings-link">{{tr('subscriptions')}}</a>
                  </div> 
               </div>
            </div>
         </div>
	  
	   <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="{{route('user.wishlist')}}"><img src="{{asset('images/heart.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.wishlist')}}" class="settings-link">{{tr('wishlists')}}</a>
                  </div> 
               </div>
            </div>
         </div>
       
       
       
       <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="{{route('user.spam-videos')}}"><img src="{{asset('images/spam.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.spam-videos')}}" class="settings-link">{{tr('spam')}}</a>
                  </div> 
               </div>
            </div>
         </div>
     	
        
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="{{route('user.channels.subscribed')}}"><img src="{{asset('images/computer.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.channels.subscribed')}}" class="settings-link">{{tr('subscribed_channels')}}</a>
                  </div> 
               </div>
            </div>
         </div>
         
         
         
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                 <a href="{{route('user.history')}}"><img src="{{asset('images/history1.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.history')}}" class="settings-link">{{tr('history')}}</a>
                  </div> 
               </div>
            </div>
         </div>
         
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="{{route('user.redeems')}}"><img src="{{asset('images/redeems.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.redeems')}}" class="settings-link">{{tr('redeem')}}</a>
                  </div> 
               </div>
            </div>
         </div>
         <?php */?>
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="<?php echo e(route('user.card.card_details')); ?>"><img src="<?php echo e(asset('images/card.png')); ?>" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.card.card_details')); ?>" class="settings-link"><?php echo e(tr('cards')); ?></a>
                  </div> 
               </div>
            </div>
         </div>
         
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="<?php echo e(route('user.getpaid.history')); ?>"><img src="<?php echo e(asset('images/subscription-history.png')); ?>" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.getpaid.history')); ?>" class="settings-link">History</a>
                  </div> 
               </div>
            </div>
         </div>
         
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="<?php echo e(route('user.payment.history')); ?>"><img src="<?php echo e(asset('images/history1.png')); ?>" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.payment.history')); ?>" class="settings-link">Payments</a>
                  </div> 
               </div>
            </div>
         </div>
         
         
          <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="<?php echo e(route('user.change.password')); ?>"><img src="<?php echo e(asset('images/change.png')); ?>" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.change.password')); ?>" class="settings-link"><?php echo e(tr('change_password')); ?></a>
                  </div> 
               </div>
            </div>
         </div>
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="<?php echo e(route('user.logout')); ?>"><img src="<?php echo e(asset('images/logout.png')); ?>" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="<?php echo e(route('user.logout')); ?>" class="settings-link"><?php echo e(tr('logout')); ?></a>
                  </div> 
               </div>
            </div>
         </div>
       <?php /*?>  
         <div class="col-xl-3 col-sm-6 mb-3">
            <div class="channels-card">
               <div class="channels-card-image">
                <a href="{{route('user.delete.account')}}" @if(Auth::user()->login_by != 'manual') onclick="return confirm('Are you sure? . Once you deleted account, you will lose your history and wishlist details.')" @endif><img src="{{asset('images/trash.png')}}" class="settings-card-img"></a>
               </div>
               <div class="channels-card-body">
                  <div class="channels-title">
                     <a href="{{route('user.delete.account')}}" @if(Auth::user()->login_by != 'manual') onclick="return confirm('Are you sure? . Once you deleted account, you will lose your history and wishlist details.')" @endif class="settings-link">{{tr('delete_account')}}</a>
                  </div> 
               </div>
            </div>
         </div>
         <?php */?>
         
  </div>
</div>

<style >
.channels-card-image img  { background: #fff none repeat scroll 0 0;
border-radius: 0px;
box-shadow:none;}
</style>






<?php /*?>




<div class="y-content">

	<div class="row content-row">

		 @include('layouts.user.nav') 

		<div class="page-inner col-sm-9 col-md-10">

			@include('notification.notify')

			<div class="new-history">

                <div><h4 class="settings">{{tr('settings')}}</h4></div>

                <div class="row">
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<div class="settings-card carg-lg">
                			<div class="text-center">
                				<img src="{{Auth::user()->picture}}" class="settings-card-img">
                				<h4 class="settings-head">{{Auth::user()->name}}</h4>
                				<p class="settings-subhead">{{Auth::user()->email}}</p>
                				<a href="{{route('user.profile')}}" class="settings-link">{{tr('view_profile')}}</a>
                			</div>
                		</div>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.subscriptions')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/subscription.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('subscriptions')}}</h4>
	                					 
	                				</div>
	                			</div>
	                		</div>
                		</a>
                		<a href="{{route('user.subscription.history')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/subscription-history.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('my_plans')}}</h4>
	                					 
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.wishlist')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/heart.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('wishlists')}}</h4>
	                					 
	                				</div>
	                			</div>
	                		</div>
                		</a>
                		<a href="{{route('user.spam-videos')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/spam.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('spam')}}</h4>
	                					 
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.channels.subscribed')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/computer.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('subscribed_channels')}}</h4>
	                					<!-- <p class="settings-subhead">1 channel</p> -->
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.history')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/history1.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('history')}}</h4>
	                					<!-- <p class="settings-subhead">15 videos</p> -->
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.ppv.history')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/dollar.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('ppv_history')}}</h4>
	                					<!-- <p class="settings-subhead">15 videos</p> -->
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.card.card_details')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/card.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('cards')}}</h4>
	                					<!-- <p class="settings-subhead">2 cards added</p> -->
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.redeems')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/redeems.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head">{{tr('redeem')}}</h4>
	                					<!-- <p class="settings-subhead">total amount $120</p> -->
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.change.password')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/change.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head settings-mt-1">{{tr('change_password')}}</h4>
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.delete.account')}}" @if(Auth::user()->login_by != 'manual') onclick="return confirm('Are you sure? . Once you deleted account, you will lose your history and wishlist details.')" @endif>
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/trash.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head settings-mt-1">{{tr('delete_account')}}</h4>
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                	<div class="col-sm-6 col-md-4 col-lg-4">
                		<a href="{{route('user.logout')}}">
	                		<div class="settings-card">
	                			<div class="display-inline">
	                				<div class="settings-left">
	                					<img src="{{asset('images/logout.png')}}" class="settings-icon">
	                				</div>
	                				<div class="settings-right">
	                					<h4 class="settings-head settings-mt-1">{{tr('logout')}}</h4>
	                				</div>
	                			</div>
	                		</div>
                		</a>
                	</div>
                </div>

            </div>

		</div>

	</div>

</div>

<?php */?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make( 'layouts.user' , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>