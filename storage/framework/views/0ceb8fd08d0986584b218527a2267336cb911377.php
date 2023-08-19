<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="<?php echo e(asset('frontend/js/jquery-3.2.1.slim.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/js/freshslider.min.js')); ?>"></script>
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
<script src="<?php echo e(asset('frontend/js/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('common/plugins/timepicki/js/timepicki.js')); ?>"></script>
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>

<script type="text/javascript">
  <?php if(Session::has('err_message')): ?>
    toastr.error("<?php echo e(Session::get('err_message')); ?>");
  <?php endif; ?>

  var ckdMin = new Date().getTimezoneOffset();
  var ckdtz = -(ckdMin/60);
  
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

    var today_date = new Date();
    today_date.setDate(today_date.getDate()-1);

    var dMin = new Date().getTimezoneOffset();
    var dtz = -(dMin/60);
    $("#userTimezone").val(jstz.determine().name());

    $("#global_user_tz").val(jstz.determine().name());

    $('#cook_session_date').datepicker({
      uiLibrary: 'bootstrap4',
      format : 'yyyy-mm-dd',
      minDate:today_date
    });

    $("#unranged-value").freshslider({
      step: 5,
      value:10,
      min: 10,
      max: 180,
      onchange:function( value ) {
        $( "#cooking_time_add" ).val( value );
      }
    });
    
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

    var loadFile = function(event) {
      var reader = new FileReader();
      reader.onload = function(){
        var output = document.getElementById('snapshot');
        output.src = reader.result;
      };
      reader.readAsDataURL(event.target.files[0]);
    };

    // Open go live popup modal with data from table
    $(document).on( 'click', '.golive', function(e) {
      e.preventDefault();
      $("#GOLiveModal").modal("show");
    });

    /*for fix footer jquery*/
    if( $(document).height() > $(window).height() ) {
      setTimeout('$("footer").css( "position", "relative" )');
    } else {
      setTimeout('$("footer").css( "position", "fixed" )');
      setTimeout('$("footer").css( "bottom", "0" )');
    }
  });
</script>

<script>
  $('#cook_start_time').timepicki();
  $('#cook_end_time').timepicki();

  jQuery.validator.addMethod("decimaltrue", function (value, element) {
    return this.optional(element) || /^\d{0,4}(\.\d{0,2})?$/i.test(value);
  }, "You must include two decimal places");

  $(document).ready( function() {

    // Book session form validation
    $("#frm-cook-session").validate({
      errorClass: "valError",
      rules: {
        title: {
          required: true
        },
        session_date: {
          required: true
        },
        start_time: {
          required: true
        },
        select_timezone: {
          required: true
        },
        end_time: {
          required: true
        },
        total_user_join: {
          required: true,
          min: 1
        },
        amount: {
          //required: true,
          required: {
            depends: () => parseInt($('#session_type').val(), 10) > 0
          },
          min: 1
        },
        description: {
          required: true,
          minlength: 24
        },
        cooking_time: {
          required: true
        },
        type: {
          required: true
        }
      },
      messages: {
        title: {
          required: "Title is required!",
        },
        session_date: {
          required: "Date is required!"
        },
        select_timezone: {
          required: "TimeZone is required!"
        },
        start_time: {
          required: "Start time is required!"
        },
        end_time: {
          required: "End time is required!"
        },
        total_user_join: {
          required: "Total user can join is required!",
          min: "Please enter only digits and greater than 0!"
        },
        amount1: {
          required: "Amount is required!",
          min: "Please enter only digits and greater than 0!"
        },
        description: {
          required: "Description is required!"
        },
        cooking_time: {
          required: "Cooking time is required!"
        },
        type: {
          required: "Cooking type is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "title" ) {
          error.insertAfter( "#div-title" );
        } else if( element.attr("name") == "session_date" ) {
          error.insertAfter("#div-session_date");
        }else if( element.attr("name") == "select_timezone" ) {
            error.insertAfter( "#div-select_timezone" );
        } else if( element.attr("name") == "start_time" ) {
          error.insertAfter( "#div-start_time" );
        } else if( element.attr("name") == "end_time" ) {
          error.insertAfter( "#div-end_time" );
        } else if( element.attr("name") == "total_user_join" ) {
          error.insertAfter( "#div-total_user_join" );
        } else if( element.attr("name") == "amount" ) {
          error.insertAfter( "#div-amtfield" );
        } else if( element.attr("name") == "description" ) {
          error.insertAfter( "#div-description" );
        } else if( element.attr("name") == "cooking_time" ) {
          error.insertAfter( "#div-cooking_time" );
        } else if( element.attr("name") == "type" ) {
          error.insertAfter( "#div-type" );
        } else {
          error.insertAfter( element );
        }
      }
    });
  });
</script>
<?php echo $__env->yieldContent('page-script'); ?>