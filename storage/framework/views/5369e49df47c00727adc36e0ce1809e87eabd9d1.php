<?php $__env->startSection('styles'); ?>

<link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datepicker/datepicker3.css')); ?>">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>




	 <section class="login-main-wrapper" style="height:100%">
         <div class="container-fluid pl-0 pr-0">
            <div class="row no-gutters">
               <div class="col-md-5 p-5 bg-white " style="margin:0px auto; padding-top:20px">
                  <div class="login-main-left" >
                     <div class="text-center mb-5 login-main-left-header pt-4">
                       
                        <a href="<?php echo e(route('user.dashboard')); ?>" class="">
                                <?php if(Setting::get('site_logo')): ?>
                                    <img src="<?php echo e(Setting::get('site_logo')); ?>" class="img-fluid">
                                <?php else: ?>
                                    <img src="<?php echo e(asset('logo.png')); ?>" class="img-fluid">
                                <?php endif; ?>
                            </a>
                        <?php if((config('services.facebook.client_id') && config('services.facebook.client_secret'))
            || (config('services.twitter.client_id') && config('services.twitter.client_secret'))
            || (config('services.google.client_id') && config('services.google.client_secret'))): ?>

            <div class="social-form">
                <div class="social-btn">

                    <?php if(config('services.facebook.client_id') && config('services.facebook.client_secret')): ?>
                        <div class="social-fb" style="margin-bottom:10px">
                            <form class="social-form form-horizontal" role="form" method="POST" action="<?php echo e(route('SocialLogin')); ?>">
                                <input type="hidden" value="facebook" name="provider" id="provider">
                                <a href="#">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fab fa-facebook-square"></i>&nbsp;&nbsp;<?php echo e(tr('login_via_fb')); ?>

                                    </button>
                                </a>
                            </form>
                        </div>

                    <?php endif; ?>

                    <?php if(config('services.twitter.client_id') && config('services.twitter.client_secret')): ?>

                        <div class="social-twitter" style="margin-bottom:10px">
                            <form class="social-form form-horizontal" role="form" method="POST" action="<?php echo e(route('SocialLogin')); ?>">
                            <input type="hidden" value="twitter" name="provider" id="provider">
                            <a href="#">
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fab fa-twitter-square"></i>&nbsp;&nbsp;<?php echo e(tr('login_via_twitter')); ?>

                                </button>
                            </a>
                            </form>
                        </div>

                    <?php endif; ?>

                    <?php if(config('services.google.client_id') && config('services.google.client_secret')): ?>
                        
                        <div class="social-google" style="margin-bottom:10px">
                            <form class="social-form form-horizontal" role="form" method="POST" action="<?php echo e(route('SocialLogin')); ?>">
                                <input type="hidden" value="google" name="provider" id="provider">
                                <a href="#">
                                    <button type="submit" class="btn btn-danger btn-block">
                                        <i class="fab fa-google"></i>&nbsp;&nbsp;<?php echo e(tr('login_via_google')); ?>

                                    </button>
                                </a>
                            </form>
                        </div>

                    <?php endif; ?>

                </div><!--end of social-btn-->          
            </div><!--end of socila-form-->

            <p class="col-xs-12 divider1">OR</p>

        <?php endif; ?> 
                        <h5 class="mt-3 mb-3"><?php echo e(tr('signup')); ?></h5>
                       <?php /*?> <p>It is a long established fact that a reader <br> will be distracted by the readable.</p><?php */?>
                       
                       
                       
                      <div>
                         <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
                       
                      </div> 
                       
                       
                     </div>
                     <form class="signup-form" role="form" method="POST" action="<?php echo e(url('/register')); ?>">

                    <?php echo csrf_field(); ?>

					 
                    <?php if($errors->has('email') || $errors->has('name') || $errors->has('password_confirmation') ||$errors->has('password') || $errors->has('age_limit')): ?>
                        <div data-abide-error="" class="alert callout">
                            <p>
                                <i class="fa fa-exclamation-triangle"></i> 
                                <strong> 
                                    <?php if($errors->has('email')): ?> 
                                        <?php echo e($errors->first('email')); ?>

                                    <?php endif; ?>

                                    <?php if($errors->has('name')): ?> 
                                        <?php echo e($errors->first('name')); ?>

                                    <?php endif; ?>

                                    <?php if($errors->has('age_limit')): ?> 
                                        <?php echo e($errors->first('age_limit')); ?>

                                    <?php endif; ?>

                                    <?php if($errors->has('password')): ?> 
                                        <?php echo e($errors->first('password')); ?>

                                    <?php endif; ?>

									<?php if($errors->has('country')): ?> 
                                        <?php echo e($errors->first('country')); ?>

                                    <?php endif; ?>
									<?php if($errors->has('state')): ?> 
                                        <?php echo e($errors->first('state')); ?>

                                    <?php endif; ?>


                                    <?php if($errors->has('password_confirmation')): ?>
                                        <?php echo e($errors->has('password_confirmation')); ?>

                                    <?php endif; ?>

                                </strong>
                            </p>
                        </div>
                        
                      
                   
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="name"><?php echo e(tr('name')); ?></label>
                        <input type="text" required name="name" class="form-control" id="name" aria-describedby="emailHelp" placeholder="<?php echo e(tr('name')); ?>" pattern="[a-zA-Z0-9\s]+" title="<?php echo e(tr('username_notes')); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email"><?php echo e(tr('email')); ?></label>
                        <input type="email" required name="email" class="form-control" id="email" aria-describedby="emailHelp" placeholder="<?php echo e(tr('email')); ?>">
                    </div>
				
                	<div class="form-group">
                        <label for="email">Occupation</label>
                        <select   required name="occupation" class="form-control" id="occupation"  placeholder="Select Occupation">
                        <option value=""></option>
                        </select>
                    </div>
                
                <div class="form-group">
                        <label for="email">Ethnicity</label>
                        <select   required name="ethnicity" class="form-control" id="ethnicity"  placeholder="Select ethnicity">
                        <option value=""></option>
                        </select>
                    </div>
                
               		<div class="form-group">
                        <label for="email"><?php echo e(tr('country')); ?></label>
                        <select   required name="country" class="form-control" id="country"   placeholder="Select <?php echo e(tr('country')); ?>" onchange="get_states()">
                        
                        </select>
                    </div>
                
                	<div class="form-group">
                        <label for="email"><?php echo e(tr('state')); ?></label>
                        <select   required name="state" class="form-control" id="state"   placeholder="Select <?php echo e(tr('state')); ?>">
                        
                        </select>
                    </div>
                
                
                    <div class="form-group">
                        <label for="dob"><?php echo e(tr('dob')); ?></label>
                        <input type="text" name="dob" class="form-control" placeholder="<?php echo e(tr('enter_dob')); ?>" id="dob" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="password"><?php echo e(tr('password')); ?></label>
                        <input type="password" required name="password" min="6" class="form-control" id="password" placeholder="<?php echo e(tr('password')); ?>">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password"><?php echo e(tr('confirm_password')); ?></label>
                        <input type="password" required name="password_confirmation" min="6" class="form-control" id="confirm_password" placeholder="<?php echo e(tr('confirm_password')); ?>">
                    </div>

                    <input type="hidden" name="timezone" value="" id="userTimezone">

                    <div class="change-pwd">
                        <button type="submit" class="btn btn-outline-primary btn-block btn-lg signup-submit"><?php echo e(tr('submit')); ?></button>
                    </div>  
                         
                </form>
                     <div class="text-center mt-5">
                        <p class="light-gray"><?php echo e(tr('already_account')); ?> <a href="<?php echo e(route('user.login.form')); ?>"><?php echo e(tr('login')); ?></a></p>
                     </div>
                  </div>
               </div>
                
               
            </div>
         </div>
      </section>
      
	
    <script language="javascript">
	
	$(document).ready(function(e) {
       get_countries()
	   get_occupation()
	   get_ethnicity()
    });
	
	function get_countries()
	{
		$.ajax({
				  method: "GET",
				  dataType:'json',
				  url: "<?php echo e(route('countries')); ?>",
				  data: {  senderid: "4" }
				})
				  .done(function( msg ) {
						//console.log(msg)
						//$.each(msg, function() {
							var html='<option value="">Select Country</option>';
						  $.each(msg, function(k, v) {
							 html +='<option value="'+v.id+'">' + v.name  + '</option>';
							//console.log(k)
							//console.log(v)
						  });
						  $('#country').html(html);
						//});
				  });
	}
	
	function get_states()
	{
		$.ajax({
				  method: "POST",
				  dataType:'json',
				  url: "<?php echo e(route('states')); ?>",
				  data: {  id: $('#country').val() }
				})
				  .done(function( msg ) {
						//console.log(msg)
						//$.each(msg, function() {
							var html='<option value="">Select State</option>';
						  $.each(msg, function(k, v) {
							 html +='<option value="'+v.id+'">' + v.name  + '</option>';
							//console.log(k)
							//console.log(v)
						  });
						  $('#state').html(html);
						//});
				  });
	}
	function get_occupation()
	{
		$.ajax({
				  method: "GET",
				  dataType:'json',
				  url: "<?php echo e(route('occupations')); ?>",
				  data: {   }
				})
				  .done(function( msg ) {
						 console.log(msg)
						//$.each(msg, function() {
							var html='<option value="">Select Occupation</option>';
						  $.each(msg, function(k, v) {
							 html +='<option value="'+v.occptitle+'">' + v.occptitle  + '</option>';
							 
						  });
						  $('#occupation').html(html);
						//});
				  });
	}
	function get_ethnicity()
	{
		$.ajax({
				  method: "GET",
				  dataType:'json',
				  url: "<?php echo e(route('ethnicity')); ?>",
				  data: {   }
				})
				  .done(function( msg ) {
						 console.log(msg)
						//$.each(msg, function() {
							var html='<option value="">Select ethnicity</option>';
						  $.each(msg, function(k, v) {
							 html +='<option value="'+v.id+'">' + v.ethnicity  + '</option>';
							 
						  });
						  $('#ethnicity').html(html);
						//});
				  });
	}
	</script>  
	  














  <!--form-background end-->

<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>

<script src="<?php echo e(asset('assets/js/jstz.min.js')); ?>"></script>

<script src="<?php echo e(asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')); ?>"></script> 

<script type="text/javascript">

    $(document).ready(function() {

        var max_age_limit = "<?php echo e(Setting::get('max_register_age_limit' , 18)); ?>";

        max_age_limit = max_age_limit ? "-"+max_age_limit+"y" : "-15y";

        $('#dob').datepicker({
            autoclose:true,
            format : 'dd-mm-yyyy',
            endDate: max_age_limit,
        });

        var dMin = new Date().getTimezoneOffset();

        var dtz = -(dMin/60);
        $("#userTimezone").val(jstz.determine().name());
    });

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.focused', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>