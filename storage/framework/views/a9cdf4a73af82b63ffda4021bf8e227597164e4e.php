<?php $__env->startSection('title', tr('profile')); ?>

<?php $__env->startSection('content-header', tr('profile')); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <?php /* <li><a href="<?php echo e(route('admin.dashboard')); ?>"><i class="fa fa-dashboard"></i><?php echo e(tr('home')); ?></a></li>
    <li class="active"><i class="fa fa-diamond"></i> <?php echo e(tr('account')); ?></li> */ ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>

    <div class="row">

        <div class="col-md-4">

            <div class="box box-primary">

                <div class="box-body box-profile">

                    <img class="profile-user-img img-responsive img-circle" src="<?php if(Auth::guard('admin')->user()->admin_image): ?> <?php echo e(Auth::guard('admin')->user()->admin_image); ?> <?php else: ?> <?php echo e(asset('placeholder.png')); ?> <?php endif; ?>" alt="User profile picture">

                    <h3 class="profile-username text-center"><?php echo e(Auth::guard('admin')->user()->name); ?></h3>

                    <p class="text-muted text-center"><?php echo e(tr('admin')); ?></p>

                    <ul class="list-group list-group-unbordered">
                        <li class="list-group-item">
                            <b><?php echo e(tr('username')); ?></b> <a class="pull-right"><?php echo e(Auth::guard('admin')->user()->name); ?></a>
                        </li>
                        <li class="list-group-item">
                            <b><?php echo e(tr('email')); ?></b> <a class="pull-right"><?php echo e(Auth::guard('admin')->user()->email); ?></a>
                        </li>

                        <li class="list-group-item">
                            <b><?php echo e(tr('mobile')); ?></b> <a class="pull-right"><?php echo e(Auth::guard('admin')->user()->mobile); ?></a>
                        </li>

                        <li class="list-group-item">
                            <b><?php echo e(tr('address')); ?></b> <a class="pull-right"><?php echo e(Auth::guard('admin')->user()->address); ?></a>
                        </li>

                        <?php /* <li class="list-group-item"> */ ?>

                            <?php /* <a href="<?php echo e(route('master.login')); ?>" class="btn btn-success"><?php echo e(tr('login_as_user')); ?></a> */ ?>

                        <?php /* </li> */ ?>
                        
                    </ul>
                
                </div>

            </div>

        </div>

         <div class="col-md-8">
            <div class="nav-tabs-custom">

                <ul class="nav nav-tabs">
                    <li class="active"><a href="#adminprofile" data-toggle="tab"><?php echo e(tr('update_profile')); ?></a></li>
                    <li><a href="#image" data-toggle="tab"><?php echo e(tr('upload_image')); ?></a></li>
                    <li><a href="#password" data-toggle="tab"><?php echo e(tr('change_password')); ?></a></li>
                </ul>
               
                <div class="tab-content">
                   
                    <div class="active tab-pane" id="adminprofile" >

                        <form  id="adminprofileForm" class="form-horizontal adminprofile" action="<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.profile')); ?>" method="POST" enctype="multipart/form-data" role="form">

                            <input type="hidden" name="id" value="<?php echo e(Auth::guard('admin')->user()->id); ?>">

                            <div class="form-group">
                                <label for="name" required class="col-sm-2 control-label"><?php echo e(tr('username')); ?> <span class="restric">*</span></label>

                                <div class="col-sm-10">
                                  <input type="text" class="form-control" id="name"  name="name" value="<?php echo e(Auth::guard('admin')->user()->name); ?>" placeholder="<?php echo e(tr('username')); ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="col-sm-2 control-label"><?php echo e(tr('email')); ?> <span class="restric">*</span></label>

                                <div class="col-sm-10">
                                  <input type="email" required value="<?php echo e(Auth::guard('admin')->user()->email); ?>" name="email" class="form-control" id="email" placeholder="<?php echo e(tr('email')); ?>">
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="mobile" class="col-sm-2 control-label"><?php echo e(tr('mobile')); ?> <span class="restric">*</span></label>

                                <div class="col-sm-10">
                                  <input type="text" value="<?php echo e(Auth::guard('admin')->user()->mobile); ?>" name="mobile" class="form-control" id="mobile" placeholder="<?php echo e(tr('mobile')); ?>" pattern="[0-9]{6,}">
                                  <small style="color:brown"><?php echo e(tr('mobile_note')); ?></small>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address" class="col-sm-2 control-label"><?php echo e(tr('address')); ?> <span class="restric">*</span></label>

                                <div class="col-sm-10">
                                  <input type="text" value="<?php echo e(Auth::guard('admin')->user()->address); ?>" name="address" class="form-control" id="address" placeholder="<?php echo e(tr('address')); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-offset-2 col-sm-10">
                                    <?php /* <?php if(Setting::get('admin_delete_control') == 1): ?> */ ?>
                                        <?php /* <button type="submit" class="btn btn-danger" disabled><?php echo e(tr('submit')); ?></button> */ ?>
                                    <?php /* <?php else: ?> */ ?>
                                        <button type="submit" name="submit" class="btn btn-danger"><?php echo e(tr('submit')); ?></button>
                                    <?php /* <?php endif; ?> */ ?>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="tab-pane" id="image">

                        <form id="imageForm" class="form-horizontal" action="<?php echo e(route('admin.save.profile')); ?>" method="POST" enctype="multipart/form-data" role="form">

                            <input type="hidden" name="id" value="<?php echo e(Auth::guard('admin')->user()->id); ?>">

                            <?php /* <?php if(Auth::guard('admin')->user()->picture): ?> */ ?>
                                <img style="height: 90px; margin-bottom: 15px; border-radius:2em;" src="<?php echo e(Auth::guard('admin')->user()->admin_image); ?>">
                          

                            <div class="form-group">
                                <label for="picture" class="col-sm-2 control-label"><?php echo e(tr('picture')); ?></label>

                                <div class="col-sm-10">
                                  <input type="file" required  name="picture" id="picture_image"  data-rule-accept="jpg,png,jpeg"
                                  data-msg-accept="Only image type jpg/png/jpeg is allowed."
                                  data-rule-filesize="5000000"
                                  data-msg-filesize="File size must be less than 5mb">
                                  <?php /* <p class="help-block"><?php echo e(tr('image_validate')); ?> <?php echo e(tr('image_square')); ?></p> */ ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-offset-2 col-sm-10">
                                    <?php /* <?php if(Setting::get('admin_delete_control') == 1): ?>  */ ?>
                                        <?php /* <button type="submit" class="btn btn-danger" disabled><?php echo e(tr('submit')); ?></button> */ ?>
                                    <?php /* <?php else: ?>  */ ?>
                                        <button type="submit" name="submit" class="btn btn-danger"><?php echo e(tr('submit')); ?></button>
                                    <?php /* <?php endif; ?> */ ?>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="tab-pane" id="password">

                        <form id="passwordForm" class="form-horizontal" action="<?php echo e(route('admin.change.password')); ?>" method="POST" enctype="multipart/form-data" role="form">

                            <input type="hidden" name="id" value="<?php echo e(Auth::guard('admin')->user()->id); ?>">

                            <div class="form-group">
                                <label for="old_password" class="col-sm-3 control-label"><?php echo e(tr('old_password')); ?> <span class="restric">*</span></label>

                                <div class="col-sm-8">
                                  <input required type="password" class="form-control" name="old_password" id="old_password" placeholder="<?php echo e(tr('old_password')); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password" class="col-sm-3 control-label"><?php echo e(tr('new_password')); ?>  <span class="restric">*</span></label>

                                <div class="col-sm-8">
                                  <input required type="password" class="form-control" name="password" id="password_change" placeholder="<?php echo e(tr('new_password')); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="confirm_password" class="col-sm-3 control-label"><?php echo e(tr('confirm_password')); ?>  <span class="restric">*</span></label>

                                <div class="col-sm-8">
                                  <input required type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="<?php echo e(tr('confirm_password')); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-offset-2 col-sm-10">
                                    <?php /* <?php if(Setting::get('admin_delete_control') == 1): ?> */ ?>
                                        <?php /* <button type="submit" class="btn btn-danger" disabled><?php echo e(tr('submit')); ?></button> */ ?>
                                    <?php /* <?php else: ?> */ ?>
                                        <button type="submit" name="submit" class="btn btn-danger"><?php echo e(tr('submit')); ?></button>
                                    <?php /* <?php endif; ?> */ ?>
                                </div>
                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>
<script type="text/javascript">



        $('#passwordForm').validate({
                rules: {
                    old_password: {
                        required: true,
                       
                    },
                    password_change: {
                        required: true,
                        minlength: 6
                    },
                    confirm_password: {
                        required: true,
                        minlength: 6,
			            equalTo: "#password_change"
                    }
                },
                messages: {
                    old_password: {
                        required: "Please enter current password.",
                      
                    },
                    password_change: {
                        required: "Please enter password.",
                        minlength: "Please enter atleast 6 digit."
                    },
                    confirm_password: {
                        required: "Please enter confirm password.",
                        minlength: "password must be at least 6 characters long.",
                        equalTo: "Confirm password does not match to password."

                    }
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                  error.addClass('invalid-feedback');
                  element.closest('.col-sm-8').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                  $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                  $(element).removeClass('is-invalid');
                },
                submitHandler: function () {
                    $("button[name='submit']").attr("disabled", "disabled").button('refresh');
                    return true;
                }
            });



            $('#imageForm').validate({
                rules: {
                    picture_image: {
                        required: true,
                       
                    },
                   
                },
                messages: {
                    picture_image: {
                        required: "Please select image.",
                      
                    },
               
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                  error.addClass('invalid-feedback');
                  element.closest('.col-sm-10').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                  $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                  $(element).removeClass('is-invalid');
                },
                submitHandler: function () {
                    $("button[name='submit']").attr("disabled", "disabled").button('refresh');
                    return true;
                }
            });


            $('#adminprofileForm').validate({
                rules: {
              
                   
                },
                messages: {
                   
               
                },
                errorElement: 'div',
                errorPlacement: function (error, element) {
                  error.addClass('invalid-feedback');
                  element.closest('.col-sm-10').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                  $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                  $(element).removeClass('is-invalid');
                },
                submitHandler: function () {
                    $("button[name='submit']").attr("disabled", "disabled").button('refresh');
                    return true;
                   
                }
            });


            
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>