<?php $__env->startSection('content'); ?>
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-md-3 text-center">
          <div class="profile-img">
            <?php if( Auth::user()->picture != '' ): ?>
              <img src="<?php echo e(asset(Auth::user()->picture)); ?>" alt="" class="img-fluid">
            <?php else: ?>
              <img src="<?php echo e(asset('placeholder.png')); ?>" alt="" class="img-fluid">
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-9">
          <h2 class="box-title">LIST OF SESSION</h2>
          <a href="<?php echo e(route('user.group_session.publisher.calendar')); ?>" class="btn btn-default message-btn"><img src="<?php echo e(asset('frontend/images/back-icon.png')); ?>" alt="" class="img-fluid email-icon">Add New Session</a>

          <div id="session-section">
          <?php if( count( $session_list ) > 0 ): ?>
            <?php foreach( $session_list as $key => $value ): ?>              
              <div class="data-list">
                <div class="list-box">
                  <h2 class="sml-ttl"><?php echo e(ucWords( $value['title'] )); ?></h2>
                  <?php if( $value['status'] == 0 ): ?>
                    <a href="<?php echo e(url('groupsession/publisher/waiting')); ?>/<?php echo e($value['unique_id']); ?>">Start</a>
                  <?php endif; ?>
                  <?php if( $value['users_joined'] == 0 ): ?>
                    <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="edit">Edit</a>
                    <a href="javascript:void(0)" id="<?php echo e($value['id']); ?>" class="delete">Delete</a>
                  <?php endif; ?>
                </div>
                <div class="date-time">
                  <ul>
                    <li class="first"><?php echo e($value['session_date']); ?></li>
                    <li class="rgt-bdr">Start Time: <?php echo e($value['start_time']); ?></li>
                    <li>End Time: <?php echo e($value['end_time']); ?></li>
                  </ul>
                </div>
                <div class="date-time">
                  <ul>
                    <li class="rgt-bdr">Number of Joining Users: <span><?php echo e($value['users_joined']); ?>/<?php echo e($value['total_user_join']); ?></span></li>
                    <li>Payment Amount: <span class="red">$<?php echo e($value['amount']); ?></span> </li>
                  </ul>
                </div>
                <p><?php echo e($value['description']); ?></p>
              </div>

            <?php endforeach; ?>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</section>
  <!-- / inner page content -->
</div>

<!-- modal-booking-form -->
<div class="modal fade" id="booking-form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-width">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Session Booking</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST" name="session-form" id="session-form">
          <input type="hidden" name="id" id="id">
          <input type="hidden" name="timezone" value="" id="userTimezone">

          <label class="form-label">Title of Session <span class="valError">*</span></label>
          <div class="input-group input-border mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-icon.png')); ?>" alt="" class="img-fluid"></span>
            </div>
            <input type="text" name="title" id="session_title" class="form-control border-0" >
          </div>
          <div id="div-title"></div>

          <label class="form-label">Session Date <span class="valError">*</span></label>
          <div class="input-group input-border mb-3 datepicker">
            <input readonly type="text" id="session_date" name="session_date" class="form-control border-0"
            placeholder="Date of birth">
          </div>
          <div id="div-session_date"></div>

          <div class="row">
            <div class="col-md-6">
              <label class="form-label">Start Time <span class="valError">*</span></label>
              <div class="input-group input-border mb-3 timepicker">
                <input readonly type="text" name="start_time" id="start_time" class="form-control border-0 st-picker"
                placeholder="00:00">
              </div>
              <div id="div-start_time"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label">End Time <span class="valError">*</span></label>
              <div class="input-group input-border mb-3 timepicker">
                <input readonly type="text" name="end_time" id="end_time" class="form-control border-0 et-picker"
                placeholder="00:00">
              </div>
              <div id="div-end_time"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Maximum Number of Joining Users <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/user-number.png')); ?>" alt="" class="img-fluid"></span>                         
                </div>
                <input type="text" name="total_user_join" id="total_user_join" class="form-control border-0" placeholder="Number of Users" value="" onkeypress='return event.charCode >= 48 && event.charCode <= 57'>
              </div>
              <div id="div-total_user_join"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Flat Joining Fee <span class="valError">*</span></label>
              <div class="input-group input-border mb-3">
                <div class="input-group-prepend">
                  <span class="input-group-text input-prepend"><img src="<?php echo e(asset('frontend/images/doller-sign.png')); ?>" alt="" class="img-fluid"></span>                         
                </div>
                <input type="text" name="amount" id="amount" class="form-control border-0" placeholder="Joining fees">
              </div>
              <div id="div-amtfield"></div>              
            </div>

          </div>
          <label class="form-label">Description</label>
          <div class="input-group input-border mb-3">                            
            <textarea name="description" id="session_desc" class="form-control border-0" rows="3" placeholder="Type here...."></textarea>
          </div>
          <div class="text-center mt-5 mb-4">
            <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Submit</button>
            <button type="reset" class="btn btn-default big-btn black-btn min-wid-btn">RESET</button>
          </div>
        </form>              
      </div>
    </div>
  </div>
</div>
<!-- / modal-booking-form -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('frontend/js/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('frontend/js/fullcalendar.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page-script'); ?>

<script>

  var dMin = new Date().getTimezoneOffset();
  var dtz = -(dMin/60);
  $("#userTimezone").val(jstz.determine().name());

  var today_date = new Date();
  today_date.setDate( today_date.getDate()-1 );

  $('#session_date').datepicker({
    uiLibrary: 'bootstrap4',
    format : 'yyyy-mm-dd',
    minDate:today_date
  });

  $('.st-picker').timepicker({
    uiLibrary: 'bootstrap4',
  });

  $('.et-picker').timepicker({
    uiLibrary: 'bootstrap4'
  });

  jQuery.validator.addMethod("decimaltrue", function (value, element) {
    return this.optional(element) || /^\d{0,4}(\.\d{0,2})?$/i.test(value);
  }, "You must include two decimal places");

  // Open edit session modal
  $(document).on( 'click', '.edit', function(e) {
    e.preventDefault();

    var id = $(this).attr("id");

    $.ajax({
      type: "GET",
      url: "<?php echo e(url('groupsession/edit')); ?>/"+id,
      dataType: "JSON",
      success: function( resp )
      {
        // console.log( resp );
        if( resp.error == false ) {
          var data = resp.data;

          $("#id").val( data.id );
          $("#session_title").val( data.title );
          $("#session_date").val( data.session_date );
          $("#start_time").val( data.start_time );
          $("#end_time").val( data.end_time );
          $("#total_user_join").val( data.total_user_join );
          $("#amount").val( data.amount );
          $("#session_desc").val( data.description );

          $("#booking-form").modal("show");

        } else {
          toastr.error( resp.message );
        }
      }
    });
  });

  // Update session form validation
  $("#session-form").validate({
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
      end_time: {
        required: true
      },
      total_user_join: {
        required: true
      },
      amount: {
        required: true,
        min: 1,
        decimaltrue: true
      }
    },
    messages: {
      title: {
        required: "Title is required!",
      },
      session_date: {
        required: "Date is required!"
      },
      start_time: {
        required: "Start time is required!"
      },
      end_time: {
        required: "End time is required!"
      },
      total_user_join: {
        required: "Total user can join is required!"
      },
      amount: {
        required: "Amount is required!",
        min: "Please enter only digits and greater than 0!"
      }
    },
    errorPlacement: function( error, element ) {
      if( element.attr("name") == "title" ) {
        error.insertAfter( "#div-title" );
      } else if( element.attr("name") == "session_date" ) {
        error.insertAfter( "#div-session_date" );
      } else if( element.attr("name") == "start_time" ) {
        error.insertAfter( "#div-start_time" );
      } else if( element.attr("name") == "end_time" ) {
        error.insertAfter( "#div-end_time" );
      } else if( element.attr("name") == "total_user_join" ) {
        error.insertAfter( "#div-total_user_join" );
      } else if( element.attr("name") == "amount" ) {
        error.insertAfter( "#div-amtfield" );
      } else {
        error.insertAfter( element );
      }
    }
  });

  // Update group session
  $("#session-form").submit( function(e) {
    e.preventDefault();

    if( $(this).valid() ) {
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('user.group_session.publisher.update')); ?>",
        data: new FormData( this ),
        dataType: "JSON",
        cache: false,
        processData: false,
        contentType: false,
        success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {

              var data = resp.data;

              if( data.length > 0 ) {
                var html_data = '';

                for( var i = 0; i < data.length; i++ ) {
                  html_data += '<div class="data-list">';
                  html_data += '<div class="list-box">';
                  html_data += '<h2 class="sml-ttl">' + data[i].title + '</h2>';

                  if( data[i].status == 0 ) {
                    html_data += '<a href="<?php echo e(url("groupsession/publisher/waiting")); ?>/'+ data[i].unique_id +'">Start</a>';
                  }

                  if( data[i].users_joined == 0 ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="edit">Edit</a>';
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="delete">Delete</a>';
                  }

                  html_data += '</div>';
                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="first">'+ data[i].session_date +'</li>';
                  html_data += '<li class="rgt-bdr">Start Time: '+ data[i].start_time +'</li>';
                  html_data += '<li>End Time: '+ data[i].end_time +'</li>';
                  html_data += '</ul>';
                  html_data += '</div>';

                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="rgt-bdr">Number of Joining Users: <span>'+ data[i].users_joined +'/'+ data[i].total_user_join +'</span></li>';
                  html_data += '<li>Payment Amount: <span class="red">$'+ data[i].amount +'</span> </li>';
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<p>'+ data[i].description +'</p>';
                  html_data += '</div>';
                }

                $("#session-section").empty();
                $("#session-section").html(html_data);
              } else {
                $("#session-section").empty();
              }

              $("#booking-form").modal("hide");

              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
            }
          }
      });
    }
  });

  /* Delete session */
  $(document).on( 'click', '.delete', function(e) {
    e.preventDefault();
    var id = $(this).attr("id");
    var url = "<?php echo e(url('groupsession/delete')); ?>/"+id;
    var timezone = $("#userTimezone").val();

    swal({
      title: "Sure want to delete?",
      text: "You will not be able to recover this once deleted!",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $.ajax({
          type: "DELETE",
          url: url,
          data: { timezone: timezone },
          dataType: "JSON",
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {

              var data = resp.data;

              if( data.length > 0 ) {
                var html_data = '';

                for( var i = 0; i < data.length; i++ ) {
                  html_data += '<div class="data-list">';
                  html_data += '<div class="list-box">';
                  html_data += '<h2 class="sml-ttl">' + data[i].title + '</h2>';
                  
                  if( data[i].status == 0 ) {
                    html_data += '<a href="<?php echo e(url("groupsession/publisher/waiting")); ?>/'+ data[i].unique_id +'">Start</a>';
                  }

                  if( data[i].users_joined == 0 ) {
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="edit">Edit</a>';
                    html_data += '<a href="javascript:void(0)" id="'+ data[i].id +'" class="delete">Delete</a>';
                  }

                  html_data += '</div>';
                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="first">'+ data[i].session_date +'</li>';
                  html_data += '<li class="rgt-bdr">Start Time: '+ data[i].start_time +'</li>';
                  html_data += '<li>End Time: '+ data[i].end_time +'</li>';
                  html_data += '</ul>';
                  html_data += '</div>';

                  html_data += '<div class="date-time">';
                  html_data += '<ul>';
                  html_data += '<li class="rgt-bdr">Number of Joining Users: <span>'+ data[i].users_joined +'/'+ data[i].total_user_join +'</span></li>';
                  html_data += '<li>Payment Amount: <span class="red">$'+ data[i].amount +'</span> </li>';
                  html_data += '</ul>';
                  html_data += '</div>';
                  html_data += '<p>'+ data[i].description +'</p>';
                  html_data += '</div>';
                }

                $("#session-section").empty();
                $("#session-section").html(html_data);
              } else {
                $("#session-section").empty();
              }

              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
            }
          }
        });
      } 
      else {
        swal("Cancelled", "Your session is safe :)", "error");
      }
    });
  });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.templates.frontend', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>