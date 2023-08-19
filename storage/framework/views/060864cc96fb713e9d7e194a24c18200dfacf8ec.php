<?php $__env->startSection('styles'); ?>
<style type="text/css">
.history-image{ 
    width: 30% !important;
}
.history-title {
    width: 65% !important;
}
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<div class="video-block section-padding">
  <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> Profile</h6>
        </div>
     </div>
     
     <style>
	 .profile-title .row{ margin-bottom:8px}
	 </style>
    <div class="col-md-12">
    <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12">
                <?php if(Auth::user()->picture): ?>
                    <img src="<?php echo e(Auth::user()->picture); ?>" onError="this.onerror=null;this.src='<?php echo e(asset('placeholder.png')); ?>';" class="img-fluid">
                <?php else: ?>
                    <img src="<?php echo e(asset('placeholder.png')); ?>"  class="img-fluid">
                <?php endif; ?>     
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="profile-title"  style="font-size:16px">
                    <div class="row"> 
                     	<div class="col-1 col-sm-1"> <i class="fa fa-user"></i></div> 
                    	<div class="col-9 col-sm-10"> <?php echo e(Auth::user()->name); ?></div>
                    </div>
                    <?php if(Auth::user()->login_by == 'manual'): ?>
                    <div class="row"> 
                     	<div class="col-1 col-sm-1 col-xs-2"> <i class="fa fa-envelope"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9"> <?php echo e(Auth::user()->email); ?></div>
                    </div>
                    <?php endif; ?>
                   
                     
                    <div class="row"> 
                     	<div class="col-1  col-sm-1 col-xs-2"> <i class="fas fa-user-md"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9"><?php echo e(isset(Auth::user()->occupation_name->name) ? Auth::user()->occupation_name->name:""); ?></div>
                    </div>

					<div class="row"> 
                     	<div class="col-1  col-sm-1 col-xs-2"> <i class="fa fa-map-marker" aria-hidden="true"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9">

                         <div>
                        <?php if(isset(Auth::user()->address)): ?><?php echo e(Auth::user()->address); ?> <?php else: ?> <?php echo e('Address Not Mentioned'); ?><?php endif; ?></div>
                        <?php if(isset(Auth::user()->citys->ethnicity )): ?><?php echo e(Auth::user()->citys->ethnicity); ?> <?php else: ?> <?php echo e('Ethnicity Not Mentioned'); ?><?php endif; ?>
                        <?php if(isset(Auth::user()->countrys->name)): ?><?php echo e(Auth::user()->countrys->name); ?> <?php else: ?> <?php echo e('country Not Mentioned'); ?><?php endif; ?>
                        <?php if(isset(Auth::user()->states->name)): ?><?php echo e(Auth::user()->states->name); ?> <?php else: ?> <?php echo e('state Not Mentioned'); ?><?php endif; ?>
                      
                        </div>
                    </div>

                    <div class="row"> 
                     	<div class="col-1 col-sm-1 col-xs-2"> <i class="fa fa-calendar"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-9">
                    <?php 

                    if (!empty(Auth::user()->dob) && Auth::user()->dob != "0000-00-00") {

                        $dob = date('d-m-Y', strtotime(Auth::user()->dob));

                    } else {

                        $dob = "00-00-0000";
                    }

                    echo $dob;

                    ?></div>
                    </div>
                   <div class="row"> 
                     	<div class="col-1 col-sm-1 col-xs-2"><i class="fa fa-file"></i></div> 
                    	<div class="col-9 col-sm-10 col-xs-10" style="font-size:90%"><?php echo e(Auth::user()->description); ?></div>
                    </div>  

                    
                </div>
            </div>
            
            <!---- wish list comes here--->
        <?php /*?>    
            <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="single-video-right">
               <div class="row">
                  <div class="col-md-12">
                      
                     <div class="main-title">
                       
                        <h6>{{tr('wishlist')}}</h6>
                     </div>
                  </div>
                  <div class="col-md-12">
                   @if(count($wishlist->items) > 0)
                    @foreach($wishlist->items as $suggestion)
                     <div class="video-card video-card-list">
                        <div class="video-card-image"> 
                           <a  class="video-close" onclick="return confirm('Are you sure?');" href="{{route('user.delete.wishlist' , array('video_tape_id' => $suggestion->video_tape_id))}}"><i class="fas fa-times-circle"></i></a>
                           <a class="play-icon" href="{{$suggestion->url}}"><i class="fas fa-play-circle"></i></a>
                           <a href="{{$suggestion->url}}"><img class="img-fluid" src="{{$suggestion->video_image}}" alt=""></a>
                           
                           @if($suggestion->ppv_amount > 0)
                                @if(!$suggestion->ppv_status)
                                <div class="amount">{{tr('pay')}} - {{Setting::get('currency')}}{{$suggestion->ppv_amount}}</div>
                                @endif
                             @endif
                           
                           <div class="time"> {{$suggestion->duration}}</div>
                        </div>
                        <div class="video-card-body">
                        
                           <div class="video-title">
                              <a href="{{$suggestion->url}}">{{$suggestion->title}}</a>
                           </div>
                           <div class="video-page text-success">
                             <a href="{{route('user.channel',$suggestion->channel_id)}}">{{$suggestion->channel_name}}</a>
                           </div>
                           <div class="video-view">
                              {{$suggestion->watch_count}} {{tr('views')}} &nbsp;<i class="fas fa-calendar-alt"></i> {{$suggestion->created_at}} 
                           </div>
                           <small class="rating no-margin mt-5">
                                 <span class="rating1"><i @if($suggestion->ratings >= 1) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 2) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 3) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 4) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                                 <span class="rating1"><i @if($suggestion->ratings >= 5) style="color:#ff0000" @endif class="fa fa-star" aria-hidden="true"></i></span>
                              </small>
                        </div>
                     </div>
                   
                   @endforeach
                   @endif

                  </div>
               </div>
                        </div>
            	</div>
            
            
          <?php */?>  
            
            
            
            
            
            
        </div>
        
        
        <div class="row"> 
            <div class="col-sm-12">
                <br/>
                <br/>
                <a href="<?php echo e(route('user.update.profile')); ?>" class="btn-primary btn-sm"><?php echo e(tr('edit_profile')); ?></a>
                <br/><br/><br/>
        	</div>
        </div>
        
         
    	
    </div>
    	
    
</div>

</div>





 

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>