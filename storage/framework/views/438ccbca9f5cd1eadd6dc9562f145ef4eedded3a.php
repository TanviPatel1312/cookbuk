<footer class="front-footer" style="position: relative !important;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-12">
        <?php /* ?>
        <h4>JOIN OUR MAILING LIST</h4>
        <p class="member-text">Be the first to know about the newest stars and best deals</p>
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Emal Address" aria-label="Emal Address">
          <div class="input-group-append">
            <a href="#" class="input-group-text send-btn"><i class="fa fa-paper-plane"></i></a>
          </div>
        </div>
        <?php */ ?>
        <hr class="border-color">
        <div class="row">
          <div class="col-sm-7 text-left border-right border-color">
            <ul class="footer-links">
              <li><a href="<?php echo e(route('user.cms.faq')); ?>">FAQ</a></li>
              <li><a href="<?php echo e(route('user.cms.privacy')); ?>">Privacy</a></li>
              <li><a href="<?php echo e(route('user.cms.terms')); ?>">Terms</a></li>
              <?php /* ?><li><a href="#">Team</a></li><?php */ ?>
              <!-- <li><a href="#">Merch</a></li> -->
            </ul>
            <ul class="social-icons">
              <li><a href="#"><i class="fa fa-facebook"></i></a></li>
              <li><a href="#"><i class="fa fa-instagram"></i></a></li>
              <li><a href="#"><i class="fa fa-twitter"></i></a></li>
              <li><a href="#"><i class="fa fa-envelope"></i></a></li>
            </ul>
          </div>
          <div class="col-sm-5 text-right">
            <h5 class="member-text">Ready to become a Member</h5>
            <?php if( Auth::check() ): ?>
              <a href="javascript:void(0)" data-toggle="modal" data-target="#EnrollModal" class="btn btn-default mt-2">ENROLL AS TALENT</a>              
            <?php else: ?>
              <a href="<?php echo e(route('user.register.form')); ?>" class="btn btn-default mt-2">ENROLL AS TALENT</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-btm">
    <p>© <?php echo e(date("Y")); ?> . <?php echo e(Setting::get('copyright_texts')); ?></p>
  </div>
</footer>

<!-- search modal -->
<div class="modal fade search-modal" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">FILTER</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
        <ul class="nav nav-tabs nav-fill" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <a class="nav-link active" id="custom-tab" data-toggle="tab" href="#custom" role="tab" aria-controls="home" aria-selected="true">SEARCH BY USERNAME</a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link" id="location-tab" data-toggle="tab" href="#location" role="tab" aria-controls="profile" aria-selected="false">SEARCH BY LOCATION</a>
          </li>
          <?php /* ?>
          <li class="nav-item" role="presentation">
            <a class="nav-link" id="ethnicity-tab" data-toggle="tab" href="#ethnicity" role="tab" aria-controls="contact" aria-selected="false">ETHNICITY</a>
          </li>
          <?php */ ?>
        </ul>

        <div class="tab-content mtb-40" id="myTabContent">
          <div class="tab-pane fade show active" id="custom" role="tabpanel" aria-labelledby="custom-tab">
            <form action="<?php echo e(route('user.search.filter')); ?>" name="formSearch" id="formSearch" method="POST">
              <input type="hidden" name="filter_type" id="filter_type" value="custom">
              <div class="input-group input-border mb-3">
                <input required id="search_term" name="search_term" type="text" class="form-control border-0" placeholder="Enter username here....">
                <div class="input-group-append">
                  <button type="submit" class="input-group-text input-append search-btn-small"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
          <div class="tab-pane fade" id="location" role="tabpanel" aria-labelledby="location-tab">
            <form action="<?php echo e(route('user.search.filter')); ?>" name="formSearch" id="formSearch" method="POST">
              <input type="hidden" name="filter_type" id="filter_type" value="location">
              <div class="input-group input-border mb-3">
                <select id="filter_location_input" name="filter_location_input" class="form-control custom-select" >
                  <option selected disabled>Select Location</option>
                </select>
                <div class="input-group-append">
                  <button type="submit" class="input-group-text input-append search-btn-small"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
          <div class="tab-pane fade" id="ethnicity" role="tabpanel" aria-labelledby="ethnicity-tab">
            <form action="<?php echo e(route('user.search.filter')); ?>" name="formSearch" id="formSearch" method="POST">
              <input type="hidden" name="filter_type" id="filter_type" value="ethenicity">
              <div class="input-group input-border mb-3">
                <select required id="filter_ethnicity_input" name="filter_ethnicity_input" class="form-control custom-select" >
                  <option selected disabled>Select Ethnicity</option>
                </select>
                <div class="input-group-append">
                  <button type="submit" class="input-group-text input-append search-btn-small"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Messages modal -->
<div class="modal fade" id="SidebarMessagesModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">MESSAGES</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>                    
      </div>
      <div class="modal-body">
        <label class="form-label">Coming Soon</label>
      </div>
    </div>
  </div>
</div>
<!-- / Messages modal -->

<!-- Clock modal -->
<div class="modal fade" id="SidebarClockModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">REPORT</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>                    
      </div>
      <div class="modal-body">
        <label class="form-label">Coming Soon</label>
      </div>
    </div>
  </div>
</div>
<!-- / Clock modal -->

<!-- Enroll talent modal -->
<div class="modal fade" id="EnrollModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">ENROLL AS TALENT</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>                    
      </div>
      <div class="modal-body">
        <label class="form-label">You are already registerd.</label>
      </div>
    </div>
  </div>
</div>
<!-- / Enroll talent modal -->


