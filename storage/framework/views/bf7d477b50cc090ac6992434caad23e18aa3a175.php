<?php $__env->startSection('content'); ?>









<div class="video-block section-padding">
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
           <div class="btn-group float-right right-action">
               
           </div>
           <h6>Pay per Minute Settings</h6>
        </div>
     </div>


     <div class="col-xl-3 col-sm-6 mb-3"  style="margin:0px auto">
        <form method="post" action="<?php echo e(route('user.subscription.payperminute_update')); ?>"> 
        <div class="form-group radio-btn text-left" style="color:#666">
            <label class="control-label col-xs-12 col-sm-12 zero-padding">
                Enter Amount between $1 to $1000 per each minute
            </label>
        </div>

        <div class="clearfix"></div>
        <div class="input-group mb-3"   id="price">
          <div class="input-group-prepend">
            <span class="input-group-text">$</span>
          </div>
          
          <input id="Amount" name="amount" value="<?php echo ($userinfo->perminute > 0)?$userinfo->perminute:'1';?>" type="number" placeholder="Amount" pattern="[0-9]{0,}" class="form-control signup-form1" onkeypress="return isCorrectKey(event)" onchange="if(this.value <=0){this.value='1'} else if(this.value > 1000){this.value='1000'}" min="1" style="height:38px" max="1000">
          <div class="input-group-append">
            <span class="input-group-text">/ 1 Minute</span>
          </div>
        </div>


        <div class="form-group radio-btn text-left" style="color:#666">
          <label class="control-label col-xs-12 col-sm-12 zero-padding"  >
            Maximum  Number of minutes per session/per person
          </label>
      </div>
      <div class="clearfix"></div>
      <div class="input-group mb-3"   id="price">
         
        <div class="input-group-prepend">
          <span class="input-group-text">Maximum</span>
        </div>
        <input id="max_minpersession" name="max_minpersession" value="<?php echo ($userinfo->max_minpersession > 0)?$userinfo->max_minpersession:'1';?>" type="number" placeholder="Enter " pattern="[0-9]{0,}" class="form-control signup-form1" onkeypress="return isCorrectKey(event)" onchange="if(this.value <=0){this.value='1'} else if(this.value > 30){this.value='30'}" min="1" style="height:38px" max="1000">
        <div class="input-group-append">
          <span class="input-group-text"> Minute / Person</span>
        </div>
      </div>
  
        
<!-- ======amount===== -->
      <div class="input-group mb-3">    
      <button class="btn btn-primary" type="submit" id="submitButton" name="submitButton">Update</button>
      </div>          


</form>              
</div>
   
    
      
  </div>
                   
               </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>