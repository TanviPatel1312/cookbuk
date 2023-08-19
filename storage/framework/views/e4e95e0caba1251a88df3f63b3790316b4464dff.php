<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="<?php echo e(asset('frontend/js/jquery-3.2.1.slim.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/popper.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jquery.jcarousel.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/datepicker.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/jstz.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jquery.jcarousel-swipe.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jcarousel.responsive.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/jquery.validate.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/additional-methods.min.js')); ?>" ></script>
<script src="<?php echo e(asset('common/js/sweetalert.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/toastr.min.js')); ?>"></script>
<!-- <script src="<?php echo e(asset('assets/js/gijgo.js')); ?>"></script> -->
<script src="<?php echo e(asset('common/js/moment-with-locales.min.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(asset('common/js/select2.min.js')); ?>" ></script>
<script src="<?php echo e(asset('assets/js/selectjs.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>

<script type="text/javascript">
  function isCorrectKey(evt)
  {
    var arr=['1','2','3','4','5','6','7','8','9','0'];
    var charCode = (evt.which) ? evt.which : event.keyCode;
    if ((String.fromCharCode(charCode) =='_'  && evt.shiftKey == true))
      return false;
    else if ((String.fromCharCode(charCode) =='_'  && evt.shiftKey == true) || (arr.indexOf( String.fromCharCode(charCode) ) > -1) )
      return true;
    else if ( charCode == 8 )
      return true;
    else
      return false;
  }

  $(document).ready( function() {

    jQuery( document ).ajaxStart(function() {
      $('#spinner').removeClass('inactive');
      $('#spinner1').removeClass('inactive');
      $("#submit-btn").prop('disabled', true);
    });
    jQuery( document ).ajaxStop(function() {
      $('#spinner').addClass('inactive');
      $('#spinner1').addClass('inactive');
      $("#submit-btn").prop('disabled', false);
    });

    // check if user is live in session
    function checkUserLive()
    {
      $.ajax({
        method: "GET",
        url: "<?php echo e(route('user.userLiveOneToOne')); ?>",
        dataType:'JSON',
        success: function( resp )
        {
          if( resp.error == false ) {
            $("#one-to-one-live").empty();
            $("#one-to-one-live").attr( "visibility", "visible" );

            var html_data = '<a href="'+ resp.liveURL +'" class="search-btn"><i class="fa fa-globe"></i> <span class="web-text">Live</span></a>';
            $("#one-to-one-live").html(html_data);

          } else {
            $("#one-to-one-live").empty();
            $("#one-to-one-live").attr( "visibility", "hidden" );
          }
        }
      });
    }

    setInterval( checkUserLive, 3000 );
    
    // $("#filter_location_input").select2();
    get_countries();
    get_ethnicity();

    function get_countries()
    {
      $.ajax({
        method: "GET",
        dataType:'json',
        url: "<?php echo e(route('countries')); ?>",
        data: {  senderid: "4" }
      })
      .done( function( msg ) {
        var html = '<option selected disabled >Select Country</option>';
        $.each( msg, function(k, v) {
          html +='<option value="'+v.id+'">' + v.name  + '</option>';
        });
        $('#filter_location_input').html(html);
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
        var html='<option selected disabled>Selected Ethnicity</option>';
        $.each(msg, function(k, v) {
          html +='<option value="'+v.id+'">' + v.ethnicity  + '</option>';
        });
        $('#filter_ethnicity_input').html(html);
      });
    }

    function searchFilter(ftype)
    {
      $.ajax({
        method: "POST",
        dataType:'html',
        url: "<?php echo e(route('topfilter')); ?>",
        data: {
          filter: ftype,
          countryname: $('#filter_location_input').val(),
          customtxt: $('#filtet_input_custom').val(),
          'ethnicity': $('#filter_ethnicity_input').val()
        }
      })
      .done(function( msg ) {
        $('#ajaxfilter-loader').html(msg);
        $('.top-left').show();
        $('.top-right').show();
        $('.bottom-right').show();
        $('.bottom-left').show();
        $('#searchModal'). modal('hide')
      });
    }

    $('#liveFor').timepicker({
      uiLibrary: 'bootstrap4',
      iconsLibrary: 'fontawesome',
      format : 'HH:MM tt',
      change: function(e) {
        var liveMinutes = moment(e.target.value, 'HH:mm:ss').diff(moment(moment(), 'HH:mm:ss'), 'minutes');

        if(liveMinutes == 'Invalid date' || liveMinutes <= 0){
          $('#liveMinutes').val('00');
        }else{
          $('#liveMinutes').val(liveMinutes);   
        }
        setInterval(function(){ 
          if($('#liveFor').val() != ''){
            var liveMinutes = moment($('#liveFor').val(), 'HH:mm:ss').diff(moment(moment(), 'HH:mm:ss'), 'minutes');
            if(liveMinutes == 'Invalid date' || liveMinutes <= 0){
              $('#liveMinutes').val('00');
            }else{
              $('#liveMinutes').val(liveMinutes);   
            }
          }
        }, 60000);
      }
    });

    $('#golive-form').validate({
      debug: false,
      errorClass: "valError",
      rules: {
      },
      messages: {
      },
      errorElement: 'span',
      errorPlacement: function (error, element) {
        if( element.attr("name") == "liveFor" ) {
          error.insertAfter( "#div-liveFor" )
        } else if( element.attr("name") == "liveMinutes" ) {
          error.insertAfter( "#div-liveMinutes" );
        } else if( element.attr("name") == "amount" ) {
          error.insertAfter( "#div-amount" );
        } else if( element.attr("name") == "talkPerUser" ) {
          error.insertAfter( "#div-talkPerUser" );
        } else {
          error.insertAfter( element );
        }
      },
      submitHandler: function (e) {
        return true;
      },
    });

    $('#golive-form').submit( function(e) {
      if( $(this).valid() ) {
        $("#submitButton").attr("disabled", true);
      }
    });

    // Open go live popup modal with data from table
    $(document).on( 'click', '.golive', function(e) {
      e.preventDefault();
      $.ajax({
        type: "GET",
        url: "<?php echo e(route('user.publisher.setup')); ?>",
        dataType: "JSON",
        success: function( resp )
        {
          if( resp.error == false ) {
            var data = resp.data;
            
            $("#Amount").val( data.perminute );
            $("#talkPerUser").val( data.max_minpersession );

            $("#GOLiveModal").modal("show");
          } else {
            toastr.error( resp.message );
          }
          
        }
      });
    });

  });
</script>

<script>
  <?php if(Session::has('err_message')): ?>
    toastr.error("<?php echo e(Session::get('err_message')); ?>");
  <?php endif; ?>
</script>

<!-- for fix footer jquery -->
<script> 
  
    $( document ).ready(function() { 
      if ($(document).height() > $(window).height()) { 
          setTimeout('$("footer").css( "position", "relative" )'); 
      } 
      else { 
        setTimeout('$("footer").css( "position", "fixed" )'); 
        setTimeout('$("footer").css( "bottom", "0" )'); 
      } 
    });
</script>

<?php echo $__env->yieldContent('page-script'); ?>
