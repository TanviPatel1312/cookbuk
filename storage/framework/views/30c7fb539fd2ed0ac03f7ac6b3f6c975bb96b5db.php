<?php if(!Auth::check()): ?> 

<style type="text/css">
    
.mobile-header li {

    width: 19% !important;

}
</style>


<?php endif; ?>


<nav class="navbar navbar-expand navbar-light bg-white static-top osahan-nav sticky-top">
         &nbsp;&nbsp; 
         <?php /*?><button class="btn btn-link btn-sm text-secondary order-1 order-sm-0" id="sidebarToggle">
         <i class="fas fa-bars"></i>
         </button><?php */?> &nbsp;&nbsp;
         
         <a href="<?php echo e(route('user.dashboard')); ?>" class="navbar-brand mr-1"> 
                <?php if(Setting::get('site_logo')): ?>
                    <img src="<?php echo e(Setting::get('site_logo')); ?>" class="img-fluid logo-img"  >
                <?php else: ?>
                    <img src="<?php echo e(asset('logo.png')); ?>" class="img-fluid logo-img"  >
                <?php endif; ?>
            </a>
         
         <?php /*?><a class="navbar-brand mr-1" href="index.html"><img class="img-fluid" alt="" src="{{asset('video-streaming/img/logo.png')}}"></a><?php */?>
         <!-- Navbar Search -->
         <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-5 my-2 my-md-0 osahan-navbar-search" action="<?php echo e(route('search-all')); ?>" id="userSearch">
            <?php /*?><div class="input-group" >
               <input type="text" id="auto_complete_search" name="key" class="search-query form-control" required placeholder="{{tr('search')}}" />
               <div class="input-group-append">
                  <button class="btn btn-light"   id="close-btn"  type="submit">
                  <i class="fas fa-search"></i> 
                  </button>
               </div>
            </div><?php */?>
         </form>
         <!-- Navbar -->
         <ul class="navbar-nav ml-auto ml-md-0 osahan-right-navbar">
         
         	
            
            <li class="nav-item mx-1">
           
           <a class="nav-link" href="javascript:void(0)" title="" data-toggle="modal" data-target="#start_broadcast_filter">
           	<i class="fas fa-fw fa-search "></i>
            Search
           </a>
            </li>
            
         	<?php if(Auth::check()): ?>
           		 
            
            
            <li class="nav-item dropdown no-arrow osahan-right-navbar-user">
               <a class="nav-link dropdown-toggle user-dropdown-link" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               <?php if(Auth::user()->picture != ""): ?>
                    <img class="profile-image" src="<?php echo e(Auth::user()->picture); ?>" onError="this.onerror=null;this.src='<?php echo e(asset('placeholder.png')); ?>';">
                <?php else: ?>
                    <img class="profile-image" src="<?php echo e(asset('placeholder.png')); ?>">
                <?php endif; ?> 
               <?php echo e(Auth::user()->name); ?> 
               
               </a>
               <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                  <a class="dropdown-item" href="<?php echo e(route('user.profile')); ?>"><i class="fas fa-fw fa-user-circle"></i> &nbsp; Profile</a>
                  
                  <a class="dropdown-item"href="<?php echo e(url('/settings')); ?>"><i class="fas fa-fw fa-cog"></i> &nbsp; My Account</a>
                  
                  <?php /*?><a class="dropdown-item" href="{{route('user.logout')}}" onclick="return confirm('{{tr("logout_confirmation")}}')"><i class="fas fa-fw fa-sign-out-alt"></i> &nbsp; {{tr('logout')}}</a><?php */?>
               </div>
            </li>
            <?php else: ?>
            
            <li class="nav-item">
             	<div class="y-button">
                    <a href="<?php echo e(route('user.login.form')); ?>" class="y-signin"><?php echo e(tr('login')); ?></a>
                </div>
               
            </li>
            <?php endif; ?>
         </ul>
      </nav>



<div id="start_broadcast_filter" class="modal fade" role="dialog">
    <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
        <div class="modal-header  ">
            
            <h5 class="modal-title text-uppercase text-center">Filter</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body body-modal">
		<ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="filter-custom-tab" data-toggle="tab" href="#filter-custom" role="tab" aria-controls="filter-custom" aria-selected="true">Custom Search</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="filter-location-tab" data-toggle="tab" href="#filter-location" role="tab" aria-controls="filter-location" aria-selected="false">Search By Location</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="filter-ethnicity-tab" data-toggle="tab" href="#filter-ethnicity" role="tab" aria-controls="filter-ethnicity" aria-selected="false">Ethnicity</a>
          </li>  
        </ul>
        <div class="tab-content" id="myTabContent">
          <div class="tab-pane fade show active" id="filter-custom" role="tabpanel" aria-labelledby="filter-custom-tab">
          	<div class="row" style="margin-top:20px">
            <div class="col-md-12">
            <div class="input-group mb-3"  >
            	 
            	<input id="filtet_input_custom" name="filtet_input_custom" class="form-control" value="" type="text" placeholder="Enter"  />
                <div class="input-group-append">
                <span class="input-group-text" onclick="searchFilter('custom')"><i class="fas fa-fw fa-search "></i></span>
              </div>
            </div>
            </div>
            
            
            
            </div>
          </div>
          <div class="tab-pane fade" id="filter-location" role="tabpanel" aria-labelledby="filter-location-tab">
          
          <div class="row" style="margin-top:20px">
            <div class="col-md-12">
            <div class="input-group mb-3"  >
            	<select id="filter_location_input" name="filter_location_input" class="form-control" >
                 
                </select>
                <div class="input-group-append" style="">
                <span class="input-group-text" onclick="searchFilter('location')"><i class="fas fa-fw fa-search "></i></span>
              </div>
          </div>
          </div>
          </div>
          </div>
          <div class="tab-pane fade" id="filter-ethnicity" role="tabpanel" aria-labelledby="filter-ethnicity-tab">
          
          <div class="row" style="margin-top:20px">
            <div class="col-md-12">
            <div class="input-group mb-3"  >
            	<select id="filter_ethnicity_input" name="filter_ethnicity_input" class="form-control" >
                 
                </select>
                <div class="input-group-append" style="">
                <span class="input-group-text" onclick="searchFilter('ethnicity')"><i class="fas fa-fw fa-search "></i></span>
              </div>
          </div>
          </div>
          </div>
          </div> 
        </div>
         

             
 			
      </div>

      <div class="clearfix"></div>
    </div>

  </div>
 </div>
<script language="javascript">
	
	$(document).ready(function(e) {
       get_countries()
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
							 
						  });
						  $('#filter_location_input').html(html);
						  
						//});
				  });
	}
	function get_ethnicity()
	{
		$.ajax({
				  method: "GET",
				  dataType:'json',
				  url: "<?php echo e(route('ethnicity')); ?>",
				  data: {  senderid: "4" }
				})
				  .done(function( msg ) {
						//console.log(msg)
						//$.each(msg, function() {
							var html='<option value="">All</option>';
						  $.each(msg, function(k, v) {
							 html +='<option value="'+v.id+'">' + v.ethnicity  + '</option>';
							 
						  });
						  $('#filter_ethnicity_input').html(html);
						  
						//});
				  });
	}
	
	function searchFilter(ftype)
	{
		
		$.ajax({
				  method: "POST",
				  dataType:'html',
				  url: "<?php echo e(route('topfilter')); ?>",
				  data: {  filter: ftype,countryname:$('#filter_location_input').val(),customtxt:$('#filtet_input_custom').val() ,'ethnicity':$('#filter_ethnicity_input').val()}
				})
				  .done(function( msg ) {
						//console.log(msg)
						//$.each(msg, function() {
					  $('#ajaxfilter-loader').html(msg);
					  $('.top-left').show();
						$('.top-right').show();
						$('.bottom-right').show();
						$('.bottom-left').show();
						$('#start_broadcast_filter'). modal('hide')
						//});
				  });
	}
	</script>

