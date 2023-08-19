<?php $__env->startSection( 'title', tr('settings') ); ?>
<?php $__env->startSection( 'content-header' ); ?>
<?php echo e(tr('settings')); ?>

<a href="#" id="help-popover" class="btn btn-danger" style="font-size: 14px;font-weight: 600" title="<?php echo e(tr('any_help')); ?>"><?php echo e(tr('help')); ?></a>

<div id="help-content" style="display: none">
  <ul class="popover-list">
    <li><b><?php echo e(tr('paypal_')); ?> </b><?php echo e(tr('minimum_amount')); ?></li>
    <li><b><?php echo e(tr('stripe')); ?></b><?php echo e(tr('minimum_accepted')); ?>- <a target="_blank" href="https://stripe.com/docs/currencies"><?php echo e(tr('check_refrences')); ?></a></li>
    <li><b><span class="text-uppercase"><?php echo e(tr('other_settings')); ?></span> - <?php echo e(tr('multi_channel_status')); ?> - </b> <span style="color: green"><?php echo e(tr('checked')); ?></span> -<?php echo e(tr('user_create_n_channels')); ?></li>
    <li><b><span class="text-uppercase"><?php echo e(tr('other_settings')); ?> </span>- <?php echo e(tr('multi_channel_status')); ?> - </b> <span style="color: red"><?php echo e(tr('un_checked')); ?></span> -<?php echo e(tr('user_create_only_one_channel')); ?> <span style="color: #a735a7"><?php echo e(tr('note')); ?>: <?php echo e(tr('Previously_note_channel')); ?> </span></li>
    <li><b><span class="text-uppercase"><?php echo e(tr('other_settings')); ?> </span>- <?php echo e(tr('multi_channel_status')); ?> - </b> <span style="color: red"><?php echo e(tr('un_checked')); ?></span><?php echo e(tr('user_create_only_one_channel')); ?><span style="color: #a735a7"><?php echo e(tr('note')); ?> : <?php echo e(tr('Previously_note_channel')); ?></span></li>
  </ul>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('common/css/croppie.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo $__env->make('notification.notify', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
  </div>

  <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 streamview-tab-container">

    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 streamview-tab-menu">

      <div class="list-group">
        <a href="#sitesection" class="list-group-item active text-left">
          <?php echo e(tr('site_settings')); ?>

        </a>

        <a href="#revenuesection" class="list-group-item text-left">
          <?php echo e(tr('revenue_settings')); ?>

        </a>

        <a href="#revenuesection" class="list-group-item text-left">
          Tokbox Settings
        </a>

        <a href="#socialsection" class="list-group-item text-left">
          <?php echo e(tr('social_settings')); ?>

        </a>

        <a href="#paymentsection" class="list-group-item text-left">
          <?php echo e(tr('payment_settings')); ?>

        </a>

        <a href="#emailsection" class="list-group-item text-left">
          <?php echo e(tr('email_settings')); ?>

        </a>

        <a href="#companysection" class="list-group-item text-left">
          Contact Settings
        </a>

        <a href="#othersection" class="list-group-item text-left">
          <?php echo e(tr('other_settings')); ?>

        </a>

      </div>
    </div>

    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9 streamview-tab">

      <!-- Site section -->
      <div id="sitesection" class="streamview-tab-content active">

        <form name="formsiteSetting" id="formsiteSetting" method="POST" enctype="multipart/form-data" role="form">

          <div class="box-body">

            <div class="row">

              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('site_settings')); ?></b></h3>
                <hr>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="sitename"><?php echo e(tr('site_name')); ?></label>
                  <input type="text" class="form-control" name="site_name" value="<?php echo e(Setting::get('site_name')); ?>" id="sitename" placeholder="<?php echo e(tr('enter_site_name')); ?>">
                </div>

                <div class="form-group">
                  <label for="exampleInputFile"><?php echo e(tr('site_logo')); ?></label>
                  <input type="file" id="upload" name="site_logo" accept="image/png">
                  <p class="help-block">Please enter .png images only.</p>
                  <img id="img_site_logo" style="height: auto; width:175px;margin-bottom: 15px;" src="<?php echo e(Setting::get('site_logo')); ?>">
                  <div id="div-picture"></div>
                  <input type="hidden" name="site_logo_path" id="site_logo_path" value="">
                </div>

              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <?php if(Setting::get('site_icon')): ?>
                  <img style="" src="<?php echo e(Setting::get('site_icon')); ?>">
                  <?php endif; ?>
                  <label for="site_icon"><?php echo e(tr('site_icon')); ?></label>
                  <input type="file" id="site_icon" name="site_icon" accept="image/png, image/jpeg">
                  <p class="help-block"><?php echo e(tr('image_notes')); ?></p>
                </div> 
              </div>

            </div>

          </div>

          <!-- /.box-body -->

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>
            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>

        </form>

      </div>

      <!-- Revenue settings -->
      <div id="revenuesection" class="streamview-tab-content">

        <form name="formRevenueSetting" id="formRevenueSetting" method="POST" enctype="multipart/form-data" role="form">
          <div class="box-body">

            <div class="row">

              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('revenue_settings')); ?></b></h3>
                <hr>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="admin_commission">Admin Commission</label>
                  <input type="text" min="0" class="form-control" name="admin_commission" id="admin_commission" pattern="[0-9]{0,}" value="<?php echo e(Setting::get('admin_commission')); ?>"  placeholder="Admin PPV Commision" onkeypress='return event.charCode >= 48 && event.charCode <= 57'>
                </div>
                <div id="div-admin_commission"></div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="user_commission">User Commission</label>
                  <input type="text" class="form-control" name="user_commission" id="user_commission" readonly value="<?php echo e(Setting::get('user_commission')); ?>" onkeypress='return event.charCode >= 48 && event.charCode <= 57'>
                </div>
                <div id="div-user_commission"></div>
              </div>

              <div class="clearfix"></div>

            </div>

          </div>

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>

            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>

        </form>

      </div>

      <!-- Tokbox settings -->
      <div id="tokboxsection" class="streamview-tab-content">

        <form name="formTokboxSetting" id="formTokboxSetting" method="POST" enctype="multipart/form-data" role="form">
          <div class="box-body">

            <div class="row">

              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b>Tokbox Setting</b></h3>
                <hr>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="admin_commission">Tokbox Key <span class="valError">*</span></label>
                  <input type="text" min="0" class="form-control" name="tokbox_key" id="tokbox_key" pattern="" value="<?php echo e(Setting::get('tokbox_key')); ?>" placeholder="Tokbox Key" >
                </div>
                <div id="div-tokbox_key"></div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="user_commission">Tokbox Secret <span class="valError">*</span></label>
                  <input type="text" class="form-control" name="tokbox_secret" id="tokbox_secret" value="<?php echo e(Setting::get('tokbox_secret')); ?>" >
                </div>
                <div id="div-tokbox_secret"></div>
              </div>

              <div class="clearfix"></div>

            </div>

          </div>

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>

            <?php if(Setting::get('admin_delete_control') == 1): ?>
              <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
              <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>

        </form>

      </div>

      <!-- Social settings -->
      <div id="socialsection" class="streamview-tab-content">

        <form name="formSocialAuthSetting" id="formSocialAuthSetting" method="POST" enctype="multipart/form-data" role="form">
          <div class="box-body">

            <div class="row">

              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('social_settings')); ?></b></h3>
                <hr>
              </div>

              <div class="col-md-12">
                <h5 class="sub-title" ><?php echo e(tr('fb_settings')); ?></h5>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="fb_client_id"><?php echo e(tr('FB_CLIENT_ID')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" name="fb_client_id" id="fb_client_id" placeholder="<?php echo e(tr('FB_CLIENT_ID')); ?>" value="<?php echo e(Setting::get('fb_client_id')); ?>">
                </div>
                <div id="div-fb_client_id"></div>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="fb_client_secret"><?php echo e(tr('FB_CLIENT_SECRET')); ?> <span class="valError">*</span></label>    
                  <input type="text" class="form-control" name="fb_client_secret" id="fb_client_secret" placeholder="<?php echo e(tr('FB_CLIENT_SECRET')); ?>" value="<?php echo e(Setting::get('fb_client_secret')); ?>">
                </div>
                <div id="div-fb_client_secret"></div>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="fb_call_back"><?php echo e(tr('FB_CALL_BACK')); ?> <span class="valError">*</span></label>    
                  <input type="text" class="form-control" name="fb_call_back" id="fb_call_back" placeholder="<?php echo e(tr('FB_CALL_BACK')); ?>" value="<?php echo e(Setting::get('fb_call_back')); ?>">
                </div>
                <div id="div-fb_call_back"></div>
              </div>

              <div class="clearfix"></div>

              <div class="col-md-12">
                <h5 class="sub-title" ><?php echo e(tr('google_settings')); ?></h5>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="google_client_id"><?php echo e(tr('GOOGLE_CLIENT_ID')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" name="google_client_id" id="google_client_id" placeholder="<?php echo e(tr('GOOGLE_CLIENT_ID')); ?>" value="<?php echo e(Setting::get('google_client_id')); ?>">
                </div>
                <div id="div-google_client_id"></div>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="google_client_secret"><?php echo e(tr('GOOGLE_CLIENT_SECRET')); ?> <span class="valError">*</span></label>    
                  <input type="text" class="form-control" name="google_client_secret" id="google_client_secret" placeholder="<?php echo e(tr('GOOGLE_CLIENT_SECRET')); ?>" value="<?php echo e(Setting::get('google_client_secret')); ?>">
                </div>
                <div id="div-google_client_secret"></div>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="google_call_back"><?php echo e(tr('GOOGLE_CALL_BACK')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" name="google_call_back" id="google_call_back" placeholder="<?php echo e(tr('GOOGLE_CALL_BACK')); ?>" value="<?php echo e(Setting::get('google_call_back')); ?>">
                </div>
                <div id="div-google_call_back"></div>
              </div>

              <div class='clearfix'></div>

            </div>

          </div>

          <div class="box-footer">


            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>

            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>

        </form>
      </div>

      <!-- Payment settings -->
      <div id="paymentsection" class="streamview-tab-content">

        <form name="formPaymentSetting" id="formPaymentSetting" method="POST" enctype="multipart/form-data" role="form">

          <div class="box-body">

            <div class="row">

              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('payment_settings')); ?></b></h3>
                <hr>
              </div>

              <div class="col-md-12">
                <h5 class="sub-title" ><?php echo e(tr('stripe_settings')); ?></h5>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="stripe_publishable_key"><?php echo e(tr('stripe_publishable_key')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" name="stripe_publishable_key" id="stripe_publishable_key" placeholder="<?php echo e(tr('stripe_publishable_key')); ?>" value="<?php echo e(Setting::get('stripe_publishable_key')); ?>">
                </div>
                <div id="div-stripe_publishable_key"></div>
              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="stripe_secret_key"><?php echo e(tr('stripe_secret_key')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" name="stripe_secret_key" id="stripe_secret_key" placeholder="<?php echo e(tr('stripe_secret_key')); ?>" value="<?php echo e(Setting::get('stripe_secret_key')); ?>">
                </div>
                <div id="div-stripe_secret_key"></div>
              </div>

            </div>

          </div>

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>

            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>
        </form>

      </div>

      <!-- Email settings -->
      <div id="emailsection" class="streamview-tab-content">
        <form name="formEmailSetting" id="formEmailSetting" method="POST" enctype="multipart/form-data" role="form">

          <div class="box-body">

            <div class="row">

              <div class="col-md-12">

                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('email_settings')); ?></b></h3>

                <hr>

              </div>

              <div class="col-md-6">

                <div class="form-group">
                  <label for="MAIL_DRIVER"><?php echo e(tr('MAIL_DRIVER')); ?> <span class="valError">*</span></label>
                  <input type="text" value="<?php echo e(Setting::get('mail_driver')); ?>" class="form-control" name="mail_driver" id="mail_driver" placeholder="Enter <?php echo e(tr('MAIL_DRIVER')); ?>">
                  <div id="div-mail_driver"></div>
                </div>

                <div class="form-group">
                  <label for="MAIL_HOST"><?php echo e(tr('MAIL_HOST')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" value="<?php echo e(Setting::get('mail_host')); ?>" name="mail_host" id="mail_host" placeholder="<?php echo e(tr('MAIL_HOST')); ?>">
                  <div id="div-mail_host"></div>
                </div>

                <div class="form-group">
                  <label for="MAIL_PORT"><?php echo e(tr('MAIL_PORT')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" value="<?php echo e(Setting::get('mail_port')); ?>" name="mail_port" id="mail_port" placeholder="<?php echo e(tr('MAIL_PORT')); ?>">
                  <div id="div-mail_port"></div>
                </div>

              </div>

              <div class="col-md-6">

                <div class="form-group">
                  <label for="MAIL_USERNAME"><?php echo e(tr('MAIL_USERNAME')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" value="<?php echo e(Setting::get('mail_username')); ?>" name="mail_username" id="mail_username" placeholder="<?php echo e(tr('MAIL_USERNAME')); ?>">
                  <div id="div-mail_username"></div>
                </div>

                <div class="form-group">
                  <label for="MAIL_PASSWORD"><?php echo e(tr('MAIL_PASSWORD')); ?> <span class="valError">*</span></label>
                  <input type="password" class="form-control" name="mail_password" id="mail_password" placeholder="<?php echo e(tr('MAIL_PASSWORD')); ?>" value="<?php echo e(setting::get('mail_password')); ?>">
                  <div id="div-mail_password"></div>
                </div>

                <div class="form-group">
                  <label for="MAIL_ENCRYPTION"><?php echo e(tr('MAIL_ENCRYPTION')); ?> <span class="valError">*</span></label>
                  <input type="text" class="form-control" value="<?php echo e(Setting::get('mail_encryption')); ?>" name="mail_encryption" id="mail_encryption" placeholder="<?php echo e(tr('MAIL_ENCRYPTION')); ?>">
                  <div id="div-mail_encryption"></div>
                </div>  
              </div>

            </div>

          </div>

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>

            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>

          </div>

        </form>
      </div>

      <!-- Company Settings  -->
      <div id="companysection" class="streamview-tab-content">

        <form name="formContactsSetting" id="formContactsSetting" method="POST" enctype="multipart/form-data" role="form">

          <div class="box-body">
            <div class="row">
              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('company_site_settings')); ?></b></h3>
                <hr>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="facebook_link">Company Email</label>
                  <input type="email" class="form-control" name="company_email" id="company_email"
                  value="<?php echo e(Setting::get('company_email')); ?>" placeholder="Company Email">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="facebook_link">Company Mobile</label>
                  <input type="text" max="13" class="form-control" name="company_mobile" id="company_mobile"
                  value="<?php echo e(Setting::get('company_mobile')); ?>" placeholder="Company Mobile">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="facebook_link">Company Address</label>
                  <input type="text" class="form-control" name="company_address" id="company_address"
                  value="<?php echo e(Setting::get('company_address')); ?>" placeholder="Company Address">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="facebook_link"><?php echo e(tr('facebook_link')); ?></label>
                  <input type="url" class="form-control" name="facebook_link" id="facebook_link"
                  value="<?php echo e(Setting::get('facebook_link')); ?>" placeholder="<?php echo e(tr('facebook_link')); ?>">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="linkedin_link"><?php echo e(tr('linkedin_link')); ?></label>
                  <input type="url" class="form-control" name="linkedin_link" value="<?php echo e(Setting::get('linkedin_link')); ?>" id="linkedin_link" placeholder="<?php echo e(tr('linkedin_link')); ?>">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="twitter_link"><?php echo e(tr('twitter_link')); ?></label>
                  <input type="url" class="form-control" name="twitter_link" value="<?php echo e(Setting::get('twitter_link')); ?>" id="twitter_link" placeholder="<?php echo e(tr('twitter_link')); ?>">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="google_plus_link"><?php echo e(tr('google_plus_link')); ?></label>
                  <input type="url" class="form-control" name="google_plus_link" value="<?php echo e(Setting::get('google_plus_link')); ?>" id="google_plus_link" placeholder="<?php echo e(tr('google_plus_link')); ?>">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="pinterest_link"><?php echo e(tr('pinterest_link')); ?></label>
                  <input type="url" class="form-control" name="pinterest_link" value="<?php echo e(Setting::get('pinterest_link')); ?>" id="pinterest_link" placeholder="<?php echo e(tr('pinterest_link')); ?>">
                </div>
              </div>
              <div class="clearfix"></div>

            </div>

          </div>

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>
            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Other Settings -->
      <div id="othersection" class="streamview-tab-content">
        <form name="formOtherSetting" id="formOtherSetting" method="POST" enctype="multipart/form-data" role="form">

          <div class="box-body"> 
            <div class="row"> 

              <div class="col-md-12">
                <h3 class="settings-sub-header text-uppercase"><b><?php echo e(tr('other_settings')); ?></b></h3>
                <hr>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="payment_type"><?php echo e(tr('payment_type')); ?></label>
                  <?php $type = Setting::get('payment_type') ;?>
                  <select id="payment_type" name="payment_type" class="form-control">
                    <option value="stripe" <?php if($type == 'stripe'): ?> selected <?php endif; ?> ><?php echo e(tr('stripe')); ?></option>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="payment_type"><?php echo e(tr('currency')); ?></label>
                  <?php $currency = Setting::get('currency') ;?>
                  <select id="currency" name="currency" class="form-control">
                    <option value="$" <?php if( $currency == "$" ): ?> selected <?php endif; ?> >Dollar</option>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="payment_type"><?php echo e(tr('default_lang')); ?></label>
                  <?php $default_lang = Setting::get('default_lang') ;?>
                  <select id="default_lang" name="default_lang" class="form-control">
                    <option value="en" <?php if( $default_lang == "en" ): ?> selected <?php endif; ?> >English</option>
                  </select>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="form-group">
                  <label for="google_analytics">Maximum Age Limit for Registration </label>
                  <input type="number" class="form-control" id="max_register_age_limit" name="max_register_age_limit" value="<?php echo e(Setting::get('max_register_age_limit')); ?>">
                </div>
              </div>

              <div class="col-lg-12">
                <div class="form-group">
                  <label for="google_analytics">Copyright Text </label>
                  <input type="text" class="form-control" id="copyright_texts" name="copyright_texts" value="<?php echo e(Setting::get('copyright_texts')); ?>">
                </div>
              </div>

              <div class="col-lg-12">
                <div class="form-group">
                  <label for="google_analytics"><?php echo e(tr('google_analytics')); ?></label>
                  <textarea class="form-control" id="google_analytics" name="google_analytics"><?php echo e(Setting::get('google_analytics')); ?></textarea>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="form-group">
                  <label for="header_scripts"><?php echo e(tr('header_scripts')); ?></label>
                  <textarea class="form-control" id="header_scripts" name="header_scripts"><?php echo e(Setting::get('header_scripts')); ?></textarea>
                </div>
              </div> 

              <div class="col-lg-12">
                <div class="form-group">
                  <label for="body_scripts"><?php echo e(tr('body_scripts')); ?></label>
                  <textarea class="form-control" id="body_scripts" name="body_scripts"><?php echo e(Setting::get('body_scripts')); ?></textarea>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="form-group" id="divVideo">
                  <label for="ad_path">Default Ad Video</label>
                  <input type="file" class="form-control" name="ad_path" id="ad_path" accept="video/mp4">
                  <p class="help-block">Upload only .mp4 video file.</p>
                  <div id="div-picture"></div>
                  <?php if( Setting::get('ad_default') != '' ): ?>
                  <video width="320" height="auto" controls>
                    <source id="ad-src" src="<?php echo e(Setting::get('ad_default')); ?>" type="video/mp4">
                  </video>
                  <?php endif; ?>
                </div>
              </div>

            </div>
          </div>
          <!-- /.box-body -->

          <div class="box-footer">

            <button type="reset" class="btn btn-warning"><?php echo e(tr('reset')); ?></button>

            <?php if(Setting::get('admin_delete_control') == 1): ?>
            <button type="submit" class="btn btn-primary pull-right" disabled><?php echo e(tr('submit')); ?></button>
            <?php else: ?>
            <button type="submit" class="btn bg-blue pull-right"><?php echo e(tr('submit')); ?></button>
            <?php endif; ?>
          </div>
        </form>
      </div>

    </div>
    
  </div>

  <div class="clearfix"></div>

</div>

<!-- Upload Site Logo Modal -->
<div id="uploadSiteLogoModal" class="modal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Crop Logo</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12 text-center">
            <div id="profile_preview"></div>
          </div>
        </div>
        <div class="text-center mt-2">
          <button class="btn btn-primary big-btn crop-picture" type="button" id="uploadProfile" name="uploadProfile">CROP & UPLOAD</button>
        </div>
      </div>
      
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/additional-methods.min.js')); ?>" ></script>
<script src="<?php echo e(asset('common/js/croppie.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<script>

  /*** Bind croppie with preview section ***/
  $site_logo_crop = $('#profile_preview').croppie({
    showZoomer: true,
    enableResize: true,
    enableOrientation: true,
    mouseWheelZoom: 'ctrl',
    viewport: {
      width:300,
      height:300,
      type:'square' //circle
    },
    boundary:{
      width:310,
      height:310
    }
  });

  /**** on selecting profile picture from file input, bind it with croppie preview ***/
  $('#upload').on('change', function(){
    var reader = new FileReader();
    reader.onload = function (event) {
      $site_logo_crop.croppie('bind', {
        url: event.target.result
      }).then(function(){
        console.log('jQuery bind complete');
      });
    }
    reader.readAsDataURL(this.files[0]);
    $('#uploadSiteLogoModal').modal('show');
  });

  /*** On crop button click, send request data to crop post route where cropped image is saved in folder and name of image is returned.***/
  $('.crop-picture').click(function(event){
    $site_logo_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){
      $.ajax({
        url:"<?php echo e(route('admin.sitesettings.croplogo')); ?>",
        type: "POST",
        data:{ "image": response, "_token" : "<?php echo e(csrf_token()); ?>" },
        success:function(data)
        {
          $('#uploadSiteLogoModal').modal('hide');

          $('#img_site_logo').css( "display", "block" );
          $('#img_site_logo').attr( "src", data );
          $('#site_logo_path').val( data );
        }
      });
    })
  });

  $('#admin_commission').on('keyup' , function() {
    var admin_commission = $('#admin_commission').val();
    if( admin_commission <= 100 ) {
      var user_commission = $('#user_commission');
      var commission = 100 - admin_commission;
      user_commission.val(commission);
    } else {
      $('#admin_commission').val(0);
    }
  });

  $(document).ready(function() {

    $("div.streamview-tab-menu>div.list-group>a").click(function(e) {
      e.preventDefault();
      $(this).siblings('a.active').removeClass("active");
      $(this).addClass("active");
      var index = $(this).index();
      $("div.streamview-tab>div.streamview-tab-content").removeClass("active");
      $("div.streamview-tab>div.streamview-tab-content").eq(index).addClass("active");
    });

    // Submit site settings page
    $( "#formsiteSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.sitesettings')); ?>";

      $.ajax({
        type: "POST",
        url: url,
        data: new FormData( this ),
        dataType: "JSON",
        cache: false,
        processData: false,
        contentType: false,
        success: function( resp )
        {
          // console.log( resp );
          toastr.success( resp.message );
        }
      });
    });

    // Submit revenue settings page
    $("#formRevenueSetting").validate({
      errorClass: "valError",
      rules: {
        admin_commission: {
          required: true,
          number: true,
          minlength: 0,
        },
        user_commission: {
          required: true,
          number: true
        }
      },
      messages: {
        admin_commission: {
          required: "Admin commission is required!",
          number: "Must enter digits!",
          minlength: "Minimum 0 is required!"
        },
        user_commission: {
          required: "User commission is required!",
          number: "Must enter digits!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "admin_commission" ) {
          error.insertAfter( "#div-admin_commission" );
        } else if( element.attr("name") == "user_commission" ) {
          error.insertAfter( "#div-user_commission" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    $( "#formRevenueSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.revenuesettings')); ?>";

      $.ajax({
        type: "POST",
        url: url,
        data: new FormData( this ),
        dataType: "JSON",
        cache: false,
        processData: false,
        contentType: false,
        success: function( resp )
        {
          // console.log( resp );
          toastr.success( resp.message );
        }
      });
    });

    // Validate tokbox form
    $("#formTokboxSetting").validate({
      errorClass: "valError",
      rules: {
        tokbox_key: {
          required: true
        },
        tokbox_secret: {
          required: true
        }
      },
      messages: {
        tokbox_key: {
          required: "Tokbox key is required!"
        },
        tokbox_secret: {
          required: "Tokbox secret is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "tokbox_key" ) {
          error.insertAfter( "#div-tokbox_key" );
        } else if( element.attr("name") == "tokbox_secret" ) {
          error.insertAfter( "#div-tokbox_secret" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Submit revenue settings page
    $( "#formTokboxSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.tokboxsettings')); ?>";
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: url,
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            // console.log( resp );
            toastr.success( resp.message );
          }
        });
      }
    });

    // Validate social auth settings form
    $("#formSocialAuthSetting").validate({
      errorClass: "valError",
      rules: {
        fb_client_id: {
          required: true
        },
        fb_client_secret: {
          required: true
        },
        fb_call_back: {
          required: true
        },
        google_client_id: {
          required: true
        },
        google_client_secret: {
          required: true
        },
        google_call_back: {
          required: true
        }        
      },
      messages: {
        fb_client_id: {
          required: "Facebook client id is required!"
        },
        fb_client_secret: {
          required: "Facebook client secret is required!"
        },
        fb_call_back: {
          required: "Facebook call back url is required!"
        },
        google_client_id: {
          required: "Google client id is required!"
        },
        google_client_secret: {
          required: "Google client secret is required!"
        },
        google_call_back: {
          required: "Google call back url is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "fb_client_id" ) {
          error.insertAfter( "#div-fb_client_id" );
        } else if( element.attr("name") == "fb_client_secret" ) {
          error.insertAfter( "#div-fb_client_secret" );
        } else if( element.attr("name") == "fb_call_back" ) {
          error.insertAfter( "#div-fb_call_back" );
        } else if( element.attr("name") == "google_client_id" ) {
          error.insertAfter( "#div-google_client_id" );
        } else if( element.attr("name") == "google_client_secret" ) {
          error.insertAfter( "#div-google_client_secret" );
        } else if( element.attr("name") == "google_call_back" ) {
          error.insertAfter( "#div-google_call_back" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Submit social auth settings page
    $( "#formSocialAuthSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.socialauthsettings')); ?>";
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: url,
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            // console.log( resp );
            toastr.success( resp.message );
          }
        });
      }      
    });

    // Validate payments settings form
    $("#formPaymentSetting").validate({
      errorClass: "valError",
      rules: {
        stripe_secret_key: {
          required: true
        },
        stripe_publishable_key: {
          required: true
        }
      },
      messages: {
        stripe_secret_key: {
          required: "Stripe secret key is required!"
        },
        stripe_publishable_key: {
          required: "Stripe publishable key is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "stripe_secret_key" ) {
          error.insertAfter( "#div-stripe_secret_key" );
        } else if( element.attr("name") == "stripe_publishable_key" ) {
          error.insertAfter( "#div-stripe_publishable_key" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Submit social auth settings page
    $( "#formPaymentSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.stripesettings')); ?>";
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: url,
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            // console.log( resp );
            toastr.success( resp.message );
          }
        });
      }      
    });

    // Validate Email settings form
    $("#formEmailSetting").validate({
      errorClass: "valError",
      rules: {
        mail_driver: {
          required: true
        },
        mail_host: {
          required: true
        },
        mail_port: {
          required: true
        },
        mail_username: {
          required: true
        },
        mail_password: {
          required: true
        },
        mail_encryption: {
          required: true
        }
      },
      messages: {
        mail_driver: {
          required: "Mail driver is required!"
        },
        mail_host: {
          required: "Mail host is required!"
        },
        mail_port: {
          required: "Mail port is required!"
        },
        mail_username: {
          required: "Mail username is required!"
        },
        mail_password: {
          required: "Mail password is required!"
        },
        mail_encryption: {
          required: "Mail encryption is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "mail_driver" ) {
          error.insertAfter( "#div-mail_driver" );
        } else if( element.attr("name") == "mail_host" ) {
          error.insertAfter( "#div-mail_host" );
        } else if( element.attr("name") == "mail_port" ) {
          error.insertAfter( "#div-mail_port" );
        } else if( element.attr("name") == "mail_username" ) {
          error.insertAfter( "#div-mail_username" );
        } else if( element.attr("name") == "mail_password" ) {
          error.insertAfter( "#div-mail_password" );
        } else if( element.attr("name") == "mail_encryption" ) {
          error.insertAfter( "#div-mail_encryption" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Submit email settings page
    $( "#formEmailSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.emailsettings')); ?>";
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: url,
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            // console.log( resp );
            toastr.success( resp.message );
          }
        });
      }      
    });

    // Submit contacts settings page
    $( "#formContactsSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.contactssettings')); ?>";
      $.ajax({
        type: "POST",
        url: url,
        data: new FormData( this ),
        dataType: "JSON",
        cache: false,
        processData: false,
        contentType: false,
        success: function( resp )
        {
            // console.log( resp );
            toastr.success( resp.message );
          }
        });      
    });

    // Submit other settings page
    $( "#formOtherSetting" ).submit( function(e) {
      e.preventDefault();
      var url = "<?php echo e((Setting::get('admin_delete_control') == 1) ? '' : route('admin.save.othersettings')); ?>";
      $.ajax({
        type: "POST",
        url: url,
        data: new FormData( this ),
        dataType: "JSON",
        cache: false,
        processData: false,
        contentType: false,
        success: function( resp )
        {
          $('#ad-src').attr('src', resp.data);
          $("#divVideo video")[0].load();
          toastr.success( resp.message );
        }
      });      
    });

  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make( 'layouts.admin' , array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>