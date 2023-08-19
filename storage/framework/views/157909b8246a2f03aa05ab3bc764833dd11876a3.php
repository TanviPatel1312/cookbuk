<?php $__env->startSection('styles'); ?>
<style type="text/css">
.history-image{ 
    width: 30% !important;
}
.history-title {
    width: 65% !important;
}
</style>


<style type="text/css">
    .auto_select_height {

  }
  

  .select2-container .select2-selection--single {
      height: 40px;
      font-family: 'Arial', Verdana;
  }
  
  /* add select 2 */
  .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 26px;
      position: absolute;
      top: 7px;
      right: 1px;
      width: 20px;
  }
  
  .select2-container--default .select2-selection--single .select2-selection__rendered {
      /* color: #666666; */
      /* line-height: 34px; */
      padding: 4px;
  }
  
  .select2-container--default .select2-selection--single {
      background-color: #fff;
      border: 1px solid #aaa;
      border-radius: 0;
      /* border-radius: 4px; */
  }
  
  .select2-container .select2-selection--single {
    font-family: 'Arial', Verdana;
    font-size: 12px;
    box-sizing: border-box;
    display: block;
    min-height: 40px;
    border-color: #d2d6de;
    /* color: #666666 !important; */
    outline: 0;
  }
  
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    /* color: #666666 !important; */
      font-size: 13px;
  }
  
  .select2-container--default .select2-selection--single .select2-selection__placeholder {
    /* color: #666666 !important; */
    font-family: 'Arial', Verdana !important;
    font-size: 13px;
    
  }

  .select2-container--default .select2-selection--single .select2-selection__arrow {
 
    top: 6px !important;
  
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #716b6b  !important;
    line-height: 32px !important;
}

.select2-container--default .select2-search--dropdown .select2-search__field {  
    outline: 0;
}
  
  </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" />
<link rel="stylesheet" href="<?php echo e(asset('admin-css/plugins/datepicker/datepicker3.css')); ?>">

<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>



<div class="video-block section-padding">
<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6><?php echo e(tr('edit_profile')); ?></h6>
        </div>
     </div>
    <div class="col-sm-12 col-md-12 col-lg-12 profile-view">
         
        <div class="edit-profile profile-view">
            <div class="edit-form profile-bg">
    
                <!-- <h4 class="edit-head"><?php echo e(tr('edit_profile')); ?></h4> -->
                
                <div class="image-profile edit-image">
                    <?php if(Auth::user()->picture): ?>
                    <img src="<?php echo e(Auth::user()->picture); ?>" id="img_profile">
                    <?php else: ?>
                        <img src="<?php echo e(asset('placeholder.png')); ?>" id="img_profile">
                    <?php endif; ?>    
                    <!--  <div class="edit-image-change">
                        <span class="fa-stack fa-lg">
                            <i class="fa fa-square fa-stack-2x"></i>
                            <i class="fa fa-pencil fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>  -->
                   <?php /* <p class="help-block"><?php echo e(tr('image_validate')); ?> <?php echo e(tr('image_square')); ?></p> */ ?>
                </div><!--end of image-profile-->
    
                <div class="editform-content"> 
                    <form id="profile-form"  action="<?php echo e(route('user.profile.save')); ?>" method="POST" enctype="multipart/form-data">
    
                        <div class="form-group">
                            <label for="exampleInputFile"><?php echo e(tr('upload_image')); ?></label>
                            <input type="file" name="picture" class="form-control-file" accept="image/png, image/jpeg" id="exampleInputFile" aria-describedby="fileHelp" onchange="loadFile(this,'img_profile')">
                            <p class="help-block"><?php echo e(tr('image_validate')); ?> <?php echo e(tr('image_square')); ?></p>
                        </div>
    
                        <div class="form-group">
                            <label for="username"><?php echo e(tr('username')); ?></label>
                            <input required value="<?php echo e(Auth::user()->name); ?>" name="name" type="text" class="form-control" id="username" aria-describedby="emailHelp" placeholder="<?php echo e(tr('enter_username')); ?>">
                        </div>
    					<div class="form-group">
                            <label for="username">Occupation </label>
                            <select required 
                            name="occupation"
                             class="form-control"
                              id="occupation"
                                placeholder="Select Occupation">
                           
                                <option value="">Select Occupation</option>
                                <?php foreach($occupations as  $occupation): ?>
                                                <option value="<?php echo e($occupation->id); ?>"<?php echo e($occupation->id==Auth::user()->occupation ? 'selected':''); ?>><?php echo e(isset($occupation->name) ? $occupation->name : ''); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="email">Ethnicity</label>
    
                            <select required 
                            name="city"
                             class="form-control"
                              id="city"
                                placeholder="Select Ethnicity">
                                <option value="">Select Ethnicity</option>
                                <?php foreach($ethnicities as  $city): ?>
                                <option value="<?php echo e($city->id); ?>" <?php echo e($city->id==Auth::user()->city ? 'selected':''); ?>><?php echo e(isset($city->ethnicity) ? $city->ethnicity : ''); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        
               		<div class="form-group">
                        <label for="email"><?php echo e(tr('country')); ?></label>
                        <select  
                         required
                          name="country"
                          class="form-control  country-select2"
                           id="country"  
                           data-url="<?php echo e(route('get.country')); ?>" 
                           data-clear="#city,#state"
                            >

                            <?php foreach($countrys as  $country): ?>
                            <option value="<?php echo e($country->id); ?>"><?php echo e(isset($country->name) ? $country->name : ''); ?></option>
                            <?php endforeach; ?>
                        
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="email"><?php echo e(tr('state')); ?></label>
                        <select  
                         required 
                         name="state" 
                         id="state" 
                         data-url="<?php echo e(route('get.state')); ?>" 
                         data-target="#country" 
                         data-clear="#city"
                         class="form-control state-select2"
                         
                         >
                         <?php foreach($states as  $state): ?>
                         <option value="<?php echo e($state->id); ?>"><?php echo e(isset($state->name) ? $state->name : ''); ?></option>
                         <?php endforeach; ?>
                        
                        </select>
                    </div>

                        
                    <?php /* <div class="form-group">
                        <label for="email">City</label>
                        <select required
                         name="city" 
                         data-url="<?php echo e(route('get.city')); ?>" 
                                    data-target="#state" 
                                    class="form-control city-select2" 
                         id="city" 
                        >
                        <?php foreach($citys as  $city): ?>
                        <option value="<?php echo e($city->id); ?>"><?php echo e(isset($city->name) ? $city->name : ''); ?></option>
                        <?php endforeach; ?>
                        </select>
                    </div> */ ?>

                    <div class="form-group">
                        <label for="about">Address</label>
                        <textarea name="address" class="form-control" id="address" rows="3"><?php echo e(Auth::user()->address); ?></textarea>
                    </div>
                        
                        <?php if(Auth::user()->login_by == 'manual'): ?>
    
                            <div class="form-group">
                                <label for="email"><?php echo e(tr('email')); ?></label>
                                <input type="email" value="<?php echo e(Auth::user()->email); ?>" name="email" disabled class="form-control" id="email" aria-describedby="emailHelp" placeholder="<?php echo e(tr('enter_email')); ?>">
                            
                            </div>
    
                        <?php endif; ?>
    
                        
                           
                            <input type="hidden" value="" name="mobile" class="form-control" id="mobile" aria-describedby="emailHelp"   maxlength="13">
                             
                         
    
                        <?php
    
                        if (!empty(Auth::user()->dob) && Auth::user()->dob != "0000-00-00") {
    
                            $dob = date('d-m-Y', strtotime(Auth::user()->dob));
    
                        } else {
    
                            $dob = "00-00-0000";
                        }
    
    
                        ?>
    
    
                        <div class="form-group">
                            <label for="dob"><?php echo e(tr('dob')); ?></label>
                            <input type="text" value="<?php echo e($dob); ?>" name="dob" class="form-control" placeholder="<?php echo e(tr('enter_dob')); ?>" maxlength="13" id="dob" readonly>
                        </div>
    
                              
                        <div class="form-group">
                            <label for="about"><?php echo e(tr('about_me')); ?></label>
                            <textarea name="description" class="form-control" id="description" rows="3"><?php echo e(Auth::user()->description); ?></textarea>
                        </div>
                              
                        <div class="change-pwd save-pro-btn">
                            <button type="submit" class="btn btn-primary btn-sm"><?php echo e(tr('submit')); ?></button>
    
                            <!-- <?php if(Auth::user()->login_by == 'manual'): ?>
                            <a href="<?php echo e(route('user.change.password')); ?>" class="btn btn-danger"><?php echo e(tr('change_password')); ?></a>
                            <?php endif; ?> -->
    
                        </div>                                              
    
                    </form>
                </div><!--end of editform-content-->
                    
            </div><!--end of edit-form-->                           
        </div><!--end of edit-profile-->
    </div>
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
</div>
















 

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" ></script>
<script src="<?php echo e(asset('assets/js/selectjs.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script src="<?php echo e(asset('admin-css/plugins/datepicker/bootstrap-datepicker.js')); ?>"></script> 


<script type="text/javascript">


var max_age_limit = "<?php echo e(Setting::get('max_register_age_limit' , 18)); ?>";

max_age_limit = max_age_limit ? "-"+max_age_limit+"y" : "-15y";

$('#dob').datepicker({
    autoclose:true,
    format : 'dd-mm-yyyy',
    endDate: max_age_limit,
});


function loadFile(event, id){
    // alert(event.files[0]);
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById(id);
      output.src = reader.result;
       //$("#imagePreview").css("background-image", "url("+this.result+")");
    };
    reader.readAsDataURL(event.files[0]);
}
</script>


<script>

    $(document).ready(function () {
        $('#city').select2();
        $('#occupation').select2();

        $('#profile-form').validate({
            debug: false,
       
            rules: {

            },
            messages: {
               
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.appendTo(element.parent()).addClass('text-danger');
            },
            submitHandler: function (e) {
                return true;
            },
           
         
        })


    });
</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>