@extends('frontend.templates.frontend')

@section('content')
  <style type="text/css">
    *{margin: 0;padding:0px}
    .div-video{
      position: relative;
      z-index: 1;
    }
    .showLeft{
      text-shadow: none !important;
      color:#fff !important;
      padding:10px;
    }
    .icons li{
      background: none repeat scroll 0 0 #fff;
      height: 5px;
      width: 5px;
      line-height: 0;
      list-style: none outside none;
      margin-right: 0px;
      margin-top: 2px;
      vertical-align: top;
      border-radius: 50%;
      pointer-events: none;
    }
    .dropbtn {
      position: absolute;
      cursor: pointer;
      right: 0;
      padding: 10px;
    }
    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      max-width: 70px;
      overflow: auto;
      box-shadow: 0px 8px 16px 0px rgb(0 0 0 / 20%);
      z-index: 1;
      right: 30px;
      margin-top: 5px;
    }
    .dropdown-content a {
      color: black;
      padding: 5px 10px;
      text-decoration: none;
      display: block;
      font-size: 12px;
      text-align: left;
    }
    .dropdown2 {
      position: absolute;
      z-index: 999;
      top: 0px;
      right: 0px;
    }
    .div-video .fa-play {
      position: absolute;
      color: #fff;
      align-items: center;
      top: 0;
      bottom: 0;
      width: 100%;
      right: 0;
      left: 0;
      margin-top: 25%;
      font-size: 35px;
    }
    .dropdown2 a:hover {background-color: #f1f1f1}
    .show {display:block;}
    .actiondd {
      position: absolute;
      top:0px;
      right: 0px;
    }
    .action-dropdown .dm{
      min-width: 100px;
      left: inherit!important;
      right: 0px;
      margin-top: 0px!important;
    }
    
  </style>
  <div id="main-content">
    <!-- inner page content -->
    <section class="inner-page-wrap pay-per-minute-wrapper">
      <div class="container">
        <div class="row">
          <div class="col-6">
            <h2 class="box-title">Video Gallery</h2>
          </div>
          <div class="col-6">
            {{--<a href="{{route('user.profile')}}" class="btn btn-default message-btn"><img src="{{ asset('frontend/images/arrow-left.png') }}" alt="" class="img-fluid email-icon ">Back To Profile</a>--}}
            <a href="javascript:void(0)" class="btn btn-default message-btn add-video" id="{{ $user_id }}"><img src="{{ asset('frontend/images/plus-icon.png') }}" alt="" class="img-fluid email-icon ">Add Video</a>
          </div>
        </div>
        <div class="row align-items-center">
          @if( count( $user_videos ) > 0 )
            <?php $i=0; ?>
            @foreach( $user_videos as $key => $value )
              <?php $i++; ?>
              <div class="col-md-3 col-sm-6 pr-1 pl-1 text-center mt-3">
                <div class="div-video">
                  <i class="fa fa-play"></i>
                  <a href="{{ $value['video_path'] }}">
                    <video loop controls="true" class="vid-height" height="150" autoplay muted playsinline poster="video_thumbnail/thumbanil.jpg" src="video/video.mp4">
                      <source src="{{ $value['video_path'] }}" type="video/mp4">
                      <source src="{{ $value['video_path'] }}" type="video/webm">
                      <source src="{{ $value['video_path'] }}" type="video/mov">
                    </video>
                  </a>

                  <div class="dropdown action-dropdown actiondd">
                    <a class="btn btn-light" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                      <i class="fa fa-ellipsis-v test"></i>
                    </a>
                  
                    <div class="dropdown-menu dm">
                      <a class="dropdown-item edit" href="javascript:;" id="{{ $value['id'] }}">Edit</a>
                      <a class="dropdown-item delete-video" href="javascript:;" id="{{ $value['id'] }}">Delete</a>
                    </div>
                  </div>

                  <!-- three dot menu -->
                  {{-- <div class="dropdown2">
                    <!-- three dots -->
                   

                    <ul class="dropbtn icons btn-right showLeft" onclick="showDropdown({{$i}})">
                      <li></li>
                      <li></li>
                      <li></li>
                    </ul> --}}
                    <!-- menu -->
                    {{-- <div id="myDropdown-{{$i}}" class="dropdown-content"> --}}
                      {{--<a href="#home">Watch</a>--}}
                      {{-- <a href="javascript:;" id="{{ $value['id'] }}" class="edit">Edit</a>
                      <a id="{{ $value['id'] }}"  class="delete-video" href="javascript:;">Delete</a> --}}
                    {{-- </div> --}}
                  {{-- </div> --}}
                </div>
                <h4 class="sml-ttl">{{ ucWords( $value['title'] ) }}</h4>
                <h6>{{ucWords( getOccupation($value['category_id']) )}}</h6>
              </div>
            @endforeach
          @else
            <div class="col-md-12">
              <div class="alert alert-danger mt-20"><strong>No Videos Uploaded!</strong></div>
            </div>
          @endif
        </div>
      </div>
    </section>
    <!-- / inner page content -->
  </div>

  <!-- add-video-form -->
  <div class="modal fade" id="add_video-form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content modal-color">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add New Video</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body p-4 overflow-auto">
          <form name="add_video" id="add_video" method="post" enctype="multipart/form-data" class="overflow-hidden md-form">
            <div class="profile-details">
              <div class="profile-box pt-0">
                <p>Title of Video</p>
                <ul class="user-data">
                  <input type="text" name="title" id="title" class="form-control border-0" required>
                </ul>
                <div id="div-title"></div>
              </div>
              <div class="profile-box">
                <p>Category</p>
                <ul class="user-data">
                  <?php
                  $occupations = DB::table('occupations')->where('status',1)->get();
                  ?>
                  <select name="select_category" id="select_category" class="form-control custom-select border-0" autocomplete="off" required>
                    <option>Select Category</option>
                    @foreach($occupations as $occupation)
                      <option value="{{ $occupation->id }}">{{ $occupation->name}}</option>
                    @endforeach
                  </select>
                </ul>
              </div>
              <div class="profile-box pt-2">
                <label class="form-label">Meal<span class="valError">*</span></label>
                <div class="input-group mb-3">
                  <select name="meal[]" id="meal" class="form-control custom-select border-0" autocomplete="off" multiple required>
                    <option disabled selected>Select Meal</option>
                    @foreach( $meal as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['meal_name'] ) }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="profile-box pt-2">
                <label class="form-label">Dish<span class="valError">*</span></label>
                <div class="input-group mb-3"> 
                  <select name="dish" id="dish" class="form-control custom-select input-border" autocomplete="off" required>
                    <option selected disabled>Select Dish</option>
                    @foreach( $dish as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['dish_name'] ) }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="profile-box pt-2">
                <label class="form-label">Diet <span class="valError">*</span></label>
                <div class="input-group mb-3">
                  <select name="diet[]" id="diet" class="form-control custom-select input-border" autocomplete="off" multiple required>
                    <option selected disabled>Select Diet</option>
                    @foreach( $diet as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['diet_name'] ) }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="profile-box pt-2">
                <label class="form-label">Cuisine <span class="valError">*</span></label>
                <div class="input-group mb-3">
                  <select name="cuisine[]" id="cuisine" class="form-control custom-select input-border" autocomplete="off" multiple required>
                    <option selected disabled>Select Cuisine</option>
                    @foreach( $cuisine as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['cuisine_name'] ) }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="profile-box pt-2">
                <p>Select Video <span>(Maximum size: 250MB)</span></p>
                <ul class="user-data">
                  <input type="file" name="video" id="video" class="form-control border-0" >
                </ul>
              </div>
              <div id="videoSourceWrapper" style="display: none">
                <video style="width: 100%;height: 300px;" controls>
                  <source id="videoSource" src="" />
                </video>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="text-center mt-3 mb-3">
                    <input type="hidden" value="{{$user_id}}" name="user_id" id="user_id">
                    <button class="btn btn-default big-btn" type="submit" id="addVideo">Add Video <i class="fa fa-spinner fa-spin inactive" id="addVideo-spinner"></i></button>
                  </div>
                </div>
              </div>

            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / add-video-form -->

  <!-- edit-video-form -->
  <div class="modal fade" id="edit_video-form" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-width">
      <div class="modal-content modal-color">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Edit Video</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body p-4 overflow-auto">
          <form method="POST" name="edit-form" id="edit-form" enctype="multipart/form-data" class="overflow-hidden md-form">
            <input type="hidden" name="edit_id" id="edit_id">
            <input type="hidden" name="video_path" value="" id="video_path">

            <label class="form-label">Title<span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <input type="text" name="edit_title" id="edit_title" class="form-control border-0" >
            </div>
            <div id="edit_div-title"></div>

            <label class="form-label">Category <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <?php
              $occupations = DB::table('occupations')->where('status',1)->get();
              ?>
              <select name="edit_select_category" id="edit_select_category" class="form-control custom-select border-0" autocomplete="off" >
                <option>Select Category</option>
                @foreach($occupations as $occupation)
                  <option value="{{ $occupation->id }}">{{ $occupation->name}}</option>
                @endforeach
              </select>
            </div>
            <div id="edit_div-select_category"></div>
              <label class="form-label">Meal <span class="valError">*</span></label>
              <div class="input-group mb-3">
                <select name="edit_meal[]" id="edit_meal" class="form-control custom-select input-border" autocomplete="off" multiple>
                  <option disabled hidden>Select Meal</option>
                  @foreach( $meal as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['meal_name'] ) }}</option>
                    @endforeach
                </select>
              </div>
              <label class="form-label">Dish<span class="valError">*</span></label>
              <div class="input-group mb-3"> 
                <select name="edit_dish" id="edit_dish" class="form-control custom-select input-border" autocomplete="off">
                  <option selected disabled>Select Dish</option>
                  @foreach( $dish as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['dish_name'] ) }}</option>
                    @endforeach
                </select>
              </div>
              <label class="form-label"> Diet<span class="valError">*</span></label>
              <div class="input-group mb-3">
                <select name="edit_diet[]" id="edit_diet" class="form-control custom-select input-border" autocomplete="off" multiple>
                  <option disabled hidden>Select Diet</option>
                  @foreach( $diet as $key => $value )
                  <option value="{{ $value['id'] }}">{{ ucfirst( $value['diet_name'] ) }}</option>
                @endforeach
                </select>
              </div>
              <label class="form-label"> Cuisine<span class="valError">*</span></label>
              <div class="input-group mb-3">
                <select name="edit_cuisine[]" id="edit_cuisine" class="form-control custom-select input-border" autocomplete="off" multiple>
                  <option disabled hidden>Select Cuisine</option>
                  @foreach( $cuisine as $key => $value )
                      <option value="{{ $value['id'] }}">{{ ucfirst( $value['cuisine_name'] ) }}</option>
                    @endforeach
                </select>
              </div>
            <label class="form-label">Video <span>(Maximum size: 200MB)</span></label>
            <div class="input-group input-border mb-3">
              <input type="file" name="edit_video" id="edit_video" class="form-control border-0" accept="video/*" >
            </div>
            <div id="edit_videoSourceWrapper">
              <video style="width: 100%; height:500px" controls>
                <source id="edit_videoSource" src="" />
              </video>
            </div>

            <div class="text-center mt-5 mb-4">
              <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3" id="submit-btn">Submit<i class="fa fa-spinner fa-spin inactive" id="editVideo-spinner"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- / edit-video-form -->
@endsection
@push('styles')
  <link rel="stylesheet" type="text/css" href="{{ asset('common/plugins/timepicki/css/timepicki.css') }}">
@endpush
@push('scripts')
  <script src="{{ asset('frontend/js/moment.min.js') }}"></script>
  <script src="{{ asset('frontend/js/fullcalendar.min.js') }}"></script>
  <script src="{{ asset('common/plugins/timepicki/js/timepicki.js') }}"></script>
@endpush
@section('page-script')
  <script>
    function changeLanguage(language) {
      var element = document.getElementById("url");
      element.value = language;
      element.innerHTML = language;
    }

    function showDropdown(val) {
      var id='myDropdown-'+val;
      document.getElementById(id).classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
      if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        var i;
        for (i = 0; i < dropdowns.length; i++) {
          var openDropdown = dropdowns[i];
          if (openDropdown.classList.contains('show')) {
            openDropdown.classList.remove('show');
          }
        }
      }
    }
  </script>
  <script>
    jQuery( document ).ajaxStart(function() {
      $('#addVideo-spinner').removeClass('inactive');
      $("#addVideo").prop('disabled', true);
    });
    jQuery( document ).ajaxStop(function() {
      $('#addVideo-spinner').addClass('inactive');
      $("#addVideo").prop('disabled', false);
    });

    jQuery( document ).ajaxStart(function() {
      $('#editVideo-spinner').removeClass('inactive');
      $("#submit-btn").prop('disabled', true);
    });
    jQuery( document ).ajaxStop(function() {
      $('#editVideo-spinner').addClass('inactive');
      $("#submit-btn").prop('disabled', false);
    });

    // Open Add new video popup modal
    $(document).on( 'click', '.add-video', function(e) {
      e.preventDefault();
      $('#meal').select2();
      $('#diet').select2();
      $('#cuisine').select2();
      // $('#dish').select2();
      // $('#select_category').select2();
      var id = $(this).attr("id");

      $.ajax({
        type: "GET",
        url: "{{ url('user/add_video') }}",
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          if( resp.error == false ) {
            $("#add_video-form").modal("show");
          } else {
            toastr.error( resp.message );
          }
        }
      });
    });

    // Upload video form validation
    $("#add_video").validate({
      errorClass: "valError",
      rules: {
        title: {
          required: true
        },
        select_category: {
          required: true
        },meal: {
          required: true
        },dish: {
          required: true
        },diet: {
          required: true
        },cuisine: {
          required: true
        },
        video: {
          required: true,
        }
      },
      messages: {
        title: {
          required: "Title is required!",
        },
        select_category: {
          required: "Category is required!"
        },meal: {
          required: "Meal is required!"
        },dish: {
          required: ""
        },diet: {
          required: "Diet is required!"
        },cuisine: {
          required: "Cuisine is required!"
        },
        video: {
          required: "Video is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "title" ) {
          error.insertAfter( "#div-title" );
        }if( element.attr("name") == "select_category" ) {
          error.insertAfter( "#div-select_category" );
        }if( element.attr("name") == "video" ) {
          error.insertAfter( "#div-video" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    // Upload video
    $(document).on( 'submit', '#add_video', function(e) {
      e.preventDefault();
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "{{ route('user.addVideo') }}",
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              window.location.reload();
              $("#add_video-form").modal("hide");
              toastr.success( resp.message );
            }else{
              toastr.error( resp.message );
              window.location.reload();
            }
          }
        });
      }
    });

    /* Delete Video */
    $(document).on( 'click', '.delete-video', function(e) {
      e.preventDefault();
      var id = $(this).attr("id");

      swal({
        title: "Sure want to delete video?",
        text: "You will not be able to recover this once deleted!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
              .then((willDelete) => {
                if (willDelete) {
                  $.ajax({
                    url: "{{ url('profile/video/delete') }}/"+id,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function( resp )
                    {
                      if(resp.error == false){
                        toastr.success(resp.message).css("width","100%");
                        window.location.reload();
                      }  else {
                        toastr.error(resp.message).css("width","100%");
                      }
                    }
                  });
                }
                else {
                  swal("Cancelled", "Your event is safe :)", "error");
                }
              });
    });

    /* Edit Video */
    $(document).on( 'click', '.edit', function(e) {
      e.preventDefault();
      var id = $(this).attr("id");

      $.ajax({
        type: "GET",
        url: "{{ url('user/edit-video') }}/"+id,
        dataType: "JSON",
        success: function( resp )
        {
          if( resp.error == false ) {
            var data = resp.data;
            var $source = $('#edit_videoSource');
            $("#edit_id").val( data.id );
            $("#video_path").val( data.video_path );
            $("#edit_title").val( data.title );
            $("#edit_dish").val( data.dish );
            $("#edit_diet").val( data.diet );
          const split_meal = data.meal.split(",");
          const split_diet = data.diet.split(",");
          const split_cuisine = data.cuisine.split(",");
           $("#edit_meal").val(split_meal );
           $("#edit_diet").val(split_diet );
           $("#edit_cuisine").val(split_cuisine );
        
            //$("#edit_videoSource").src( data.video_path );
            $source[0].src = data.video_path;
            $source.parent()[0].load();
            $('#edit_select_category option[value="' +  data.category_id +'"]').prop("selected", true);
            $('#edit_dish option[value="' +  data.dish +'"]').prop("selected", true);
            $.each(split_meal, function(key, value) {
              $('#edit_dish option[value="' +  value +'"]').prop("selected", true);
            }); 
            $.each(split_diet, function(key, value) {
              $('#edit_diet option[value="' +  value +'"]').prop("selected", true);
            });
            $.each(split_cuisine, function(key, value) {
              $('#edit_cuisine option[value="' +  value +'"]').prop("selected", true);
            });
            $("#edit_video-form").modal("show");
          }else{
            toastr.error( resp.message );
          }
        }
      });
    });
    
    // Upload video form validation
    $("#edit-form").validate({
      errorClass: "valError",
      rules: {
        edit_title: {
          required: true
        },
        edit_select_category: {
          required: true
        }
      },
      messages: {
        edit_title: {
          required: "Title is required!",
        },
        edit_select_category: {
          required: "Category is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "edit_title" ) {
          error.insertAfter( "#edit_div-title" );
        } else if( element.attr("name") == "edit_select_category" ) {
          error.insertAfter( "#edit_div-select_category" );
        } else if( element.attr("dish") == "edit_dish" ) {
          error.insertAfter( "#edit_div-select_dish" );
        }else if( element.attr("meal") == "edit_meal" ) {
          error.insertAfter( "#edit_div-select_meal" );
        }else if( element.attr("dish") == "edit_diet" ) {
          error.insertAfter( "#edit_div-select_diet" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    $(document).on( 'submit', '#edit-form', function(e) {
      e.preventDefault();
      $('#edit_meal').select2();
      $('#edit_diet').select2();
      $('#edit_cuisine').select2();
      var id = $('#edit_id').val();
      if( $(this).valid() ) {
        $.ajax({
          type: "POST",
          url: "{{ url('user/update-video') }}/"+id,
          data: new FormData( this ),
          dataType: "JSON",
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              window.location.reload();
              $("#edit_video-form").modal("hide");
              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
              window.location.reload();
            }
          }
        });
      }
    });

    var $edit_source = $('#edit_videoSource');
    var edit_vid = document.createElement('edit_video');

    var $source = $('#videoSource');
    var vid = document.createElement('video');

    document.querySelector('#edit_video').addEventListener('change', function() {
      // create url to use as the src of the video
      var fileURL = URL.createObjectURL( this.files[0] );

      edit_vid.src = fileURL;
      var extension = this.files[0].type;
      if(!(extension=='video/mp4' || extension!=='video/webm' || extension!=='video/ogg') ){
        toastr.error( "Video extension must be MP4/WebM/Ogg." );
        $source[0].src = '';
        $source.parent()[0].load();
        $("#videoSourceWrapper").css( "display", "none" );
        $("#video").val("");
      }else {
        var file_size = parseFloat(((this.files[0].size / 1024) / 1024));
        if (file_size > 200) {
          toastr.error("Video siize can not be greater than 200 Mb");
          $source[0].src = '';
          $source.parent()[0].load();
          $("#videoSourceWrapper").css("display", "none");
          $("#video").val("");
        } else {
          // wait for duration to change from NaN to the actual duration
          edit_vid.ondurationchange = function () {
            var vid_duration = this.duration;

            //$("#trailor_duration").val( vid_duration );

            if (vid_duration > 6000) {
              toastr.error("Video duration can not be greater than 10 minutes");
              $edit_source[0].src = '';
              $edit_source.parent()[0].load();
              $("#edit_videoSourceWrapper").css("display", "none");
              $("#edit_video").val("");
            } else {
              $edit_source[0].src = fileURL;
              $edit_source.parent()[0].load();
              $("#edit_videoSourceWrapper").css("display", "block");
            }
          };
        }
      }
    });
    document.querySelector('#video').addEventListener('change', function() {
      // create url to use as the src of the video
      var fileURL = URL.createObjectURL( this.files[0] );
      vid.src = fileURL;
      var extension = this.files[0].type;

      if(!(extension=='video/mp4' || extension!=='video/webm' || extension!=='video/ogg') ){
        toastr.error( "Video extension must be MP4/WebM/Ogg." );
        $source[0].src = '';
        $source.parent()[0].load();
        $("#videoSourceWrapper").css( "display", "none" );
        $("#video").val("");
      }else{
      var file_size=parseFloat(((this.files[0].size/1024)/1024));
      if(file_size>200) {
        toastr.error( "Video size can not be greater than 200Mb" );
        $source[0].src = '';
        $source.parent()[0].load();
        $("#videoSourceWrapper").css( "display", "none" );
        $("#video").val("");
      }else{
        // wait for duration to change from NaN to the actual duration
        vid.ondurationchange = function() {
          var vid_duration = this.duration;
          /*var vid_size = this.size;
          alert(vid_size);*/
          //alert(this.duration);
          //$("#trailor_duration").val( vid_duration );

          if( vid_duration > 600 ) {
            toastr.error( "Video duration can not be greater than 10 minutes" );
            $source[0].src = '';
            $source.parent()[0].load();
            $("#videoSourceWrapper").css( "display", "none" );
            $("#video").val("");
          } else {
            $source[0].src = fileURL;
            $source.parent()[0].load();
            $("#videoSourceWrapper").css( "display", "block" );
          }
        };
      }
      }
    });
  </script>
@endsection