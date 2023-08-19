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
          <a href="<?php echo e(route( 'user.login.form' )); ?>">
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
      <div class="modal-content modal-color">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">CREATE COOK SESSION</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form method="POST" name="frm-cook-session" id="frm-cook-session" action="<?php echo e(route('user.group_session.publisher.ingredients')); ?>" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-6">
                <div class="form-check mb-3">
                  <input type="checkbox" class="form-check-input" id="is_invite_only" name="is_invite_only">
                  <label class="form-check-label form-label" for="is_invite_only">Private Cook Session?</label>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <label class="form-label">Cooking Type <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <select name="type" id="type" class="form-control border-0">
                    <option selected disabled> Select cooking type </option>
                    <option value="breakfast">Breakfast</option>
                    <option value="lunch">Lunch</option>
                    <option value="dinner">Dinner</option>
                  </select>
                </div>
                <div id="div-type"></div>
              </div>
            </div>

            <label class="form-label">Title of Session <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
              </div>
              <input type="text" name="title" id="title" class="form-control border-0" placeholder="Title of Session" value="">
            </div>
            <div id="div-title"></div>

            <label class="form-label">Session Date <span class="valError">*</span></label>
            <div class="input-group input-border mb-3 datepicker">
              <input readonly type="text" id="cook_session_date" name="session_date" class="form-control border-0"
                     placeholder="Session date" value="<?php echo e(date('Y-m-d')); ?>">
            </div>
            <div id="div-session_date"></div>

            <label class="form-label">Time Zone <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <?php
              $userTimezone=getIpTimezone();
              $timezones = DB::table('timezones')->get();
              ?>
              <select name="select_timezone" id="select_timezone" class="form-control custom-select border-0" autocomplete="off" >
                <option>Select Timezone</option>

                <?php foreach($timezones as $timezone): ?>
                  <option <?php if( $timezone->timezone == $userTimezone ) { echo "Selected"; } ?> value="<?php echo e($timezone->timezone); ?>">(<?php echo e($timezone->utc); ?>) <?php echo e($timezone->timezone); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div id="div-select_timezone"></div>

            <div class="row">
              <div class="col-md-6 col-sm-12">
                <label class="form-label">Start Time <span class="valError">*</span></label>
                <div class="mb-3">
                  <input readonly type="text" name="start_time" id="cook_start_time" class="form-control border-0 st-picker">
                </div>
                <div id="div-start_time"></div>
              </div>
              <div class="col-md-6 col-sm-12">
                <label class="form-label">End Time <span class="valError">*</span></label>
                <div class="mb-3">
                  <input readonly type="text" name="end_time" id="cook_end_time" class="form-control border-0 et-picker">
                </div>
                <div id="div-end_time"></div>
              </div>
              <div class="col-md-12 col-sm-12">
                <label class="form-label">Cooking Time( In Minutes ) <span class="valError">*</span></label>
                <div class="mb-3">
                  <div id="unranged-value"></div>
                  <input type="hidden" name="cooking_time" id="cooking_time_add" readonly class="form-control border-0">
                </div>
                <div id="div-cooking_time"></div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label for="session_type">Session Type  <span class="valError">*</span></label>
                <select name="session_type" class="form-control" id="session_type" onchange="sessionType1(this.value)">
                  <option value="1">Paid</option>
                  <option value="0">Free</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Flat Joining Fee <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/doller-sign.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="text" name="amount" id="amount1" class="form-control border-0" placeholder="Joining fees">
                </div>
                <div id="div-amtfield"></div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Maximum Number of Joining Users <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-number.png')); ?>" alt="" class="img-fluid"></span>
                  </div>
                  <input type="text" name="total_user_join" id="" class="form-control border-0" placeholder="Number of Users" value="" onkeypress='return event.charCode >= 48 && event.charCode <= 57'>
                </div>
                <div id="div-total_user_join"></div>
              </div>
              <div class="col-md-6">
                <label for="session_type">Is This Session Is For 18+ ?</label>
                <select name="adult_session" class="form-control" id="adult_session" >
                  <option value="0">No</option>
                  <option value="1">Yes</option>
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Description <span class="valError">*</span></label>
                <div class="mb-3">
                  <textarea name="description" id="description" class="form-control border-0" rows="3" placeholder="Type here...."></textarea>
                </div>
                <div id="div-description"></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Supplies</label>
                <div class="mb-3">
                  <textarea name="supplies" id="supplies_add" class="form-control border-0" rows="3" placeholder="Type here...."></textarea>
                </div>
                <div id="div-supplies"></div>
              </div>
            </div>

            <div class="text-center mt-4 mb-4">
              <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" id="submit-btn">Continue with Ingredients&nbsp;<i class="fa fa-spinner fa-spin inactive" id="spinner"></i></button>
              <button type="reset" class="btn btn-default big-btn black-btn min-wid-btn">RESET</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / Go live modal -->
<?php endif; ?>
