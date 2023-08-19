<?php if( Auth::check() ): ?>

<div class="fix-sidebar">
  <ul>
    <li><a href="<?php echo e(route('user.dashboard')); ?>"><span class="sidebar-icon sidebar-icon-1"></span></a></li>
    <li><a href="<?php echo e(route('user.group_session.publisher.list')); ?>"><span class="sidebar-icon sidebar-icon-2"></span></a></li>
    <!-- <li><a href="javascript:void(0)" data-toggle="modal" data-target="#SidebarClockModal"><span class="sidebar-icon sidebar-icon-2"></span></a></li> -->
    <li class="video-mrg">
      <?php if( Auth::check() ): ?>
        <a href="javascript:void(0)" class="golive">
          <span class="video-icon"><span class="sidebar-icon sidebar-icon-3"></span></span>
        </a>
      <?php else: ?>
        <a href="{{ route( 'user.login.form' )">
          <span class="video-icon"><span class="sidebar-icon sidebar-icon-3"></span></span>
        </a>
      <?php endif; ?>
    </li>    
    <li><a href="javascript:void(0)" data-toggle="modal" data-target="#SidebarMessagesModal"><!-- <i class="fa fa-envelope"></i> --><span class="sidebar-icon sidebar-icon-4"></span></a></li>
    <li><a href="<?php if(Auth::check()){ ?><?php echo e(url('/settings')); ?><?php }else{?><?php echo e(route('user.login.form')); ?><?php }?>"><!-- <i class="fa fa-user"></i> --><span class="sidebar-icon sidebar-icon-5"></span></a></li>    
  </ul>
</div>

<!-- Go live modal -->
<div class="modal fade" id="GOLiveModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">GO LIVE</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?php echo e(route('user.live_video.broadcast')); ?>" id="golive-form">
          <input type="hidden" name="channel_id" value="0">
          <input type="hidden" name="user_id" value="<?php echo e(Auth::user()->id); ?>">
          <input type="hidden" id="title" name="title" value="live" >
          <input type="hidden" id="reqType-0" name="payment_status" value="1">
          <input id="description" name="description"  type="hidden" value="Go Live streamer"/>

          <a href="<?php echo e(url('subscription/payperminute')); ?>" class="click-here-link">CLICK HERE TO CHANGE PAYMENT AMOUNT OR MINUTE</a>

          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="is_chat_only" name="is_chat_only">
            <label class="form-check-label form-label" for="is_chat_only">Is Chat Only Session?</label>
          </div>

          <label class="form-label"><?php echo e(tr('payment')); ?> <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text input-prepend">$</span>
            </div>
            <input type="text" class="form-control border-0" placeholder="Amount" readonly id="Amount" name="amount" value="" pattern="[0-9]{0,}" required min="1" max="1000">
            <div class="input-group-append">
              <span class="input-group-text input-append">/ 1 Minute</span>
            </div>
          </div>
          <div id="div-amount"></div>

          <label class="form-label">How long do you want to go live? <span class="valError">*</span></label>
          <div class="input-group time-icon input-border mb-3">
            <input type="text" class="form-control border-0" readonly id="liveFor" name="liveFor"  id="liveFor" required>
          </div>
          <div id="div-liveFor"></div>

          <label class="form-label">Minutes you will be live for: <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
            </div>
            <input type="text" class="form-control border-0" id="liveMinutes" name="liveMinutes" data-msg-min="Please select a time in the future" min="1" data-rule-minlength="1" readonly required>
            <div class="input-group-append">
              <span class="input-group-text input-append">Minutes</span>
            </div>
          </div>
          <div id="div-liveMinutes"></div>

          <label class="form-label">In minutes, how long do you want to speak to one user? <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/clock-icon-2.png')); ?>" alt="" class="img-fluid"></span>
            </div>
            <input name="talkPerUser" id="talkPerUser" type="text" class="form-control border-0" readonly required min="1" value="">
            <div class="input-group-append">
              <span class="input-group-text input-append">Minutes</span>
            </div>
          </div>
          <div id="div-talkPerUser"></div>

          <div class="text-center mt-5 mb-5">
            <?php if(Setting::get('broadcast_by_user') == 1 || Auth::user()->is_master_user == 1): ?>
              <button class="btn btn-default big-btn" type="submit" id="submitButton" name="submitButton">
                <img src="<?php echo e(asset('frontend/images/video-icon-2.png')); ?>" alt="" class="img-fluid mr-2">GO LIVE
              </button>
            <?php else: ?>
            <button class="btn btn-danger big-btn" type="button" onclick="return alert('Broadcast option is disabled by   <?php if(Setting::get('site_name')): ?> <?php echo e(Setting::get('site_name')); ?> <?php else: ?> <?php echo e(tr('site_name')); ?> <?php endif; ?> .');">
                <img src="<?php echo e(asset('frontend/images/video-icon-2.png')); ?>" alt="" class="img-fluid mr-2">GO LIVE
              </button>
            <?php endif; ?>
            <span style="color:#000;" class="or"> OR </span>
            <a class="btn btn-default big-btn" href="<?php echo e(route('user.group_session.publisher.calendar')); ?>" id="createSession" name="createSession">
              <img src="<?php echo e(asset('frontend/images/video-icon-2.png')); ?>" alt="" class="img-fluid mr-2">CREATE GROUP SESSION
            </a>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
<!-- / Go live modal -->
<?php endif; ?>
