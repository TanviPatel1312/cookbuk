@extends('layouts.user')
 
@section('styles')
<link rel="stylesheet" type="text/css" href="{{asset('video-streaming/css/wizard.css')}}">

<link rel="stylesheet" href="{{asset('admin-css/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css')}}">
@endsection

@section('content')




















<div class="video-block section-padding">
                	<div class="row">
                     <div class="col-md-12">
                        <div class="main-title">
                        	 
							
         				</div>
                     </div>

		 

 
        <!--      Wizard container        -->
          <div class="col-sm-12">
                 
             <style type="text/css">
			 	.upload-video .fab{ font-size:200px}
				.upload-video .far{ font-size:200px}
				.text-primary{color:#007bff !important;}
			 </style>    
                 
                 
                 
            <div class="wizard-header text-center mx-auto">
              <h5 class="wizard-title">  {{tr('upload_video')}}  </h5>
               <p>{{tr('video_short_notes' , Setting::get('site_name'))}}</p>
            </div>
                 
                 <form action="{{Setting::get('admin_delete_control') ? '' : route('user.video_save')}}" method="post" id="video_form" enctype="multipart/form-data">
                 
                <input type="hidden" name="video_type" id="video_type" required />
				<input type='button' class='btn btn-fill btn-danger btn-next' name='next' value='Next'  style="display: none" id="first_btn"/> 
                <input type="hidden" name="channel_id" id="channel_id" value="{{$id}}">
				<input type="hidden" name="id" id="main_id">
         
             
               <div class="row" id="video_type_upload">
                  <div class="col-xl-3 mx-auto text-center upload-video pt-5">
                     <a onclick="saveVideoType({{VIDEO_TYPE_UPLOAD}}, {{REQUEST_STEP_PRE_1}}); $('#details').show();$('#video_type_upload').hide();" href="javascript:void(0)">
                     <h1><i class="fas fa-file-upload text-primary"  ></i></h1>
                     <h4 class="mt-5">File Upload</h4>
                     <?php /*?><p class="land">or drag and drop video files</p><?php */?>
                     </a> 
                     <div class="mt-4">
                        <a class="btn btn-outline-primary" onclick="saveVideoType({{VIDEO_TYPE_UPLOAD}}, {{REQUEST_STEP_PRE_1}}); $('#details').show();$('#video_type_upload').hide();" href="javascript:void(0)">File Upload</a>
                     </div>
                     
                  </div>
                  
                  
                  <div class="col-xl-3 mx-auto text-center upload-video pt-5 pb-5">
                     <a onclick="saveVideoType({{VIDEO_TYPE_YOUTUBE}}, {{REQUEST_STEP_PRE_1}});$('#details').show();$('#video_type_upload').hide(); " href="javascript:void(0)">
                     <h1><i class="fab fa-youtube-square  text-primary" style="color:#F00"></i></h1>
                     <h4 class="mt-5">YouTube Link</h4>
                     <?php /*?><p class="land">or drag and drop video files</p><?php */?>
                     </a>
                     <div class="mt-4">
                        <a class="btn btn-outline-primary" onclick="saveVideoType({{VIDEO_TYPE_UPLOAD}}, {{REQUEST_STEP_PRE_1}});$('#details').show();$('#video_type_upload').hide();" href="javascript:void(0)">YouTube Link</a>
                     </div>
                  </div>
                  
                  
                  <div class="col-xl-3 mx-auto text-center upload-video pt-5 pb-5">
                      <a onclick="saveVideoType({{VIDEO_TYPE_YOUTUBE}}, {{REQUEST_STEP_PRE_1}});$('#details').show();$('#video_type_upload').hide();" href="javascript:void(0)">
                      <h1><i class="fas fa-file-video text-primary"></i></h1>
                     <h4 class="mt-5">Others</h4> 
                      </a>
                      <div class="mt-4">
                      <a onclick="saveVideoType({{VIDEO_TYPE_OTHERS}},{{REQUEST_STEP_PRE_1}});$('#details').show();$('#video_type_upload').hide();" class="btn btn-outline-primary" href="javascript:void(0)">Upload Video</a>
                     </div>
                  </div>
                  
                  
               </div>
             
            <!-- /.container-fluid -->
            <!-- Sticky Footer -->
             
          	<div class="tab-pane" id="details" style="display:none">
                  <div class="">
                      <h4 class="info-text">{{tr('start_basics_details')}}</h4>
                      <input type="hidden" name="channel_id" id="channel_id" value="{{$id}}">

                      <input type="hidden" name="id" id="main_id">
                  </div>
                 
                 
                  <div class="row">
                    
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <label for="name" class="control-label">{{tr('title')}} * </label>
                        
                            <input type="text" required class="form-control" id="title" name="title" placeholder="{{tr('video_title')}}">
                         
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                       
                        <label for="video" class="control-label">{{tr('sub_title')}}</label>
                        
                        
                        <input type="file" id="subtitle" name="subtitle" style="width: 100%;overflow: hidden;" onchange="checksrt(this, this.id)">
                        <p class="help-block">{{tr('subtitle_validate')}}</p>

                         
                       
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label for="datepicker" class="">{{tr('18_users')}} </label>

                            <div class="clearfix"></div>

                            <input type="checkbox" name="age_limit" value="1"> {{tr('yes')}}

                            <p class="help-block">{{tr('age_limit_note')}}</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                      <div class="form-group">
                            <label for="name" class="control-label">{{tr('publish_type')}}</label>&nbsp;&nbsp;
                             <div class="clearfix"></div>
                              
                              <input type="radio" onchange="checkPublishType(this.value)" name="video_publish_type" id="video_publish_type" value="{{PUBLISH_NOW}}" checked class='video_publish_type_class' required> {{tr('publish_now')}} &nbsp;
                              <input type="radio" onchange="checkPublishType(this.value)" name="video_publish_type" id="video_publish_type" value="{{PUBLISH_LATER}}" class="video_publish_type_class" required /> {{tr('publish_later')}}
                              
                       </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                      <div class="form-group" style="display: none;" id="publish_time_div">
                          <label for="datepicker" class="">{{tr('publish_time')}} * </label>
                          <input type="text" name="publish_time" placeholder="dd-mm-yyyy hh:ii" class="form-control pull-right" id="datepicker" readonly>
                      </div>
                    </div>

                    <div class="clearfix"></div>
                    <div class="col-lg-12">
                    <div class="row">

                      <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                         
                          <label for="video" class="control-label">{{tr('category')}} * </label>
                          <div>

                            <select id="category_id" name="category_id" class="form-control select2" required data-placeholder="{{tr('select_category')}}*" style="width: 100% !important">
                                @foreach($categories as $category)
                                      <option value="{{$category->category_id}}">{{$category->category_name}}</option>
                                    @endforeach
                            </select>

                          </div>
                       
                      </div>

                      <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                         
                          <label for="video" class="control-label">{{tr('tags')}}</label>
                          
                              
                            <select id="tag_id" name="tag_id[]" class="form-control select2" data-placeholder="{{tr('select_tags')}}" multiple style="width: 100% !important">
                                @foreach($tags as $tag)
                                      <option value="{{$tag->tag_id}}">{{$tag->tag_name}}</option>
                                @endforeach
                            </select>


                          
                       
                      </div>       
                    </div>
                    </div>
                    
                    
                    
                    
                    <div class="clearfix"></div>
                    
                    
                     
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" style="display: none;" id="duration_div">
                      <div class="form-group">
                          <label>{{tr('duration')}} * : </label><small> 
                          {{tr('duration_note')}}</small>
                          <div class="clearfix"></div>
                          <div class="input-group">
                              <div class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                              </div>
                              <input type="text" name="duration" class="form-control" data-inputmask="'alias': 'hh:mm:ss'" data-mask id="duration">
                          </div>
                      </div>
                    </div>

                    <div class="clearfix"></div>
                    <div class="col-lg-12">
                      <label for="name" class="control-label">{{tr('description')}} *</label>
                      </div>  
                      <div class="col-sm-12 col-lg-12">
                          
                              <textarea placeholder="{{tr('description')}}" rows="5" required class="form-control cke" id="description" name="description" ></textarea>
                      </div>
                    

                    <div class="clearfix"></div>

                      <div class="col-lg-12">

                          <div class="pull-left">

                             <input type='button' class='btn  btn-fill btn-default btn-wd' name='previous' value='Previous' id="previous" onclick="$('#details').hide();$('#video_type_upload').show()"/>

                          </div>

                          <div class="pull-right">  

                              <input type='button' class='btn btn-fill btn-danger btn-wd' name='next' value='Next' <?php /*?>onclick="countNext('description')" <?php */?> onclick="if({{VIDEO_TYPE_UPLOAD}}==1){$('#captain').show();}else{$('#select_image').show(); }$('#details').hide();$('#video_type_upload').hide();"/>

                          </div>
                       
                          <div class="clearfix"></div>
                      </div>
                   
                  </div>
               
            </div>
         
             
             
             <div class="tab-pane" id="captain"  style="display:none">
                                    <h4 class="info-text">{{tr('do_upload')}}</h4>

                                    <div class="row" id="others_video_upload_section" style="display: none;">

                                        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                            <p>{{tr('video_type')}} - <span id="selected_video_type"></span></p>

                                        </div> -->

                                        <div class="clearfix"></div>

                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                            <div class="form-group">

                                                <label for="other_video" class="">{{tr('video')}} * </label>

                                                <input type="url" class="form-control" id="other_video" name="other_video" placeholder="{{tr('video')}}">

                                            </div>

                                        </div>

                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                            <label>Choose Image</label>

                                            <input type="file" name="other_image" id="other_image" class="form-control" accept="image/png, image/jpeg">

                                        </div>

                                    </div>


                                    <div class="" id="file_video_upload_section">
                                        <div class="dropify-wrapper" onclick="VideoFile({{Setting::get('admin_delete_control')}});">
                                          <div class="dropify-message">
                                            <span class="file-icon">
                                              <i class="fas fa-upload"></i>
                                            </span>
                                            <p>{{tr('click_here')}}</p>
                                          </div>
                                          <div class="dropify-preview">
                                              <span class="dropify-render">
                                              </span>
                                          </div>
                                        </div>

                                        @if(Setting::get('admin_delete_control')) 

                                        @else
                                        <?php /*?>"video/mp4,video/mov,video/mov,video/3gpp,video/3gp,video/mpeg,audio/3gp"<?php */?> 
                                        <input id="video_file" type="file" name="video" style="display: none;" accept="video/*,video/3gp" onchange="$('#submit_btn').click();" required>
                                        @endif

                                        <br>
                                        <div class="progress" class="col-sm-12">
                                            <div class="bar"></div >
                                            <div class="percent">0%</div >
                                        </div>

                                        <input type="submit" name="submit" id="submit_btn" style="display: none">
                                        <br><br>
                                    </div>
									
                                    <div class="col-lg-12">


                                        <div class="pull-left">

                                           <input type='button' class='btn btn-previous btn-fill btn-default btn-wd' name='previous' value='Previous' id="previous"  onclick="$('#captain').hide();$('#video_type_upload').show()" />

                                        </div>

                                        <div class="pull-right">  

                                            <input type='button' class='btn btn-fill btn-danger btn-wd' name='next' value='Next'    id="next_btn"  onclick="$('#captain').hide();$('#select_image').show()" />

                                            <button type='submit' class='btn btn-fill btn-danger btn-wd finish' name='finish' value='Finish' id="manual_finish" style="display: none;" >{{tr('finish')}}</button>

                                        </div>

                                        

                                        <div class="clearfix"></div>

                                        <br>

                                        
                                    </div>
                                </div>
                 
              <div class="tab-pane" id="select_image" style="display:none">
                                    <div class="row">
                                        <h4 class="info-text">{{tr('select_image_short_notes')}}</h4>
                                        <div class="col-sm-12" id="select_image_div">

                                        </div>
                                    </div>


                                    <div class="clearfix"></div>

                                    <br>

                                     <div class="">


                                        <div class="pull-left">

                                           <input type='button' class='btn btn-previous btn-fill btn-default btn-wd' name='previous' value='Previous' id="previous"  onclick="if({{VIDEO_TYPE_UPLOAD}}==1){$('#select_image').hide();$('#captain').show()}else{$('#select_image').hide();$('#details').hide(); }" />

                                        </div>

                                        <div class="pull-right">  

                                            <input type='button' class='btn btn-finish btn-fill btn-danger btn-wd final' name='finish' value='Finish' onclick="redirect()" />

                                        </div>

                                        <br>

                                        <div class="clearfix"></div>
                                    </div>
                                </div>   
                 
                 
              
              
              </form>   
                 
                 
                 
                 
                 
                 
            </div>
     
    
    </div>
    		
</div>
<!-- <div class="overlay">
    <div id="loading-img"></div>
</div> -->
@endsection

@section('scripts')

<script src="{{asset('admin-css/plugins/bootstrap-datetimepicker/js/moment.min.js')}}"></script> 
<script type="text/javascript" src="{{asset('streamtube/js/jquery.bootstrap.js')}}"></script>
<script type="text/javascript" src="{{asset('streamtube/js/jquery.validate.min.js')}}"></script>
<script src="{{asset('streamtube/js/material-bootstrap-wizard.js')}}"></script>
<script src="{{asset('admin-css/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js')}}"></script> 
<script src="{{asset('streamtube/js/jquery-form.js')}}"></script>

<script src="https://cdn.ckeditor.com/4.5.5/standard/ckeditor.js"></script>
<script src="https://cdn.ckeditor.com/4.5.5/standard/adapters/jquery.js"></script>
<script>
    //CKEDITOR.replace( 'description' );
 
$(document).ready(function(e) {
   $( 'textarea.cke' ).ckeditor({
	toolbar: [
		 	// Defines
		 // Defines toolbar group without name.
		{ name: 'paragraph', items: [ 'Bold', 'Italic' ,'NumberedList', 'BulletedList', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight','Link', 'Unlink', ] },
		'/',// Line break - next group will be placed in new line.
		 
	]
});
});
</script>
 
<script>
  
     $("#abort_btn").hide();

    function abortVideo() {

      var id = $("#main_id").val();

      /*if (id != '' && id != undefined) {


      } else {*/

        window.location.reload(true);

      //}

    }
    

   function redirect() {

      var e = $('#video_file');
      e.wrap('<form>').closest('form').get(0).reset();
      e.unwrap();

      var formData = new FormData($("#video_form")[0]);

      $.ajax({

          method : 'post',
          url : "{{route('user.upload_video_image')}}",
          data : formData,
          async: false,
          cache: false,
          contentType: false,
          processData: false,
          success : function(data) {
              if (data.success)  {
                  console.log(data);

                  if(data.message) {

                      var messages = $('#flash_message_ajax');

                      var responseMessage = '<div class="alert alert-success">'+
                    '<button type="button" class="close" data-dismiss="alert">&times;</button>'+
                    '<strong><i class="glyphicon glyphicon-ok-sign push-5-r"></</strong> '+ data.message +
                    '</div>';

                    $(messages).html(responseMessage);
                  }

                  window.location.href = '/channel/'+$("#channel_id").val()+"#videos";
              } else {
                  alert(data.error_messages);
              }
          }
      });

      // window.location.href = '/channel/'+$("#channel_id").val();
   } 

   function removePicture(idx) {

      $("#image_div_id_"+idx).show();

      $("#preview_image_div_"+idx).hide();

      $("#preview_"+idx).hide();

      var e = $('#img_'+idx);
      e.wrap('<form>').closest('form').get(0).reset();
      e.unwrap();


      return false;

   }

   function loadFile(event, id, idx){

       $("#image_div_id_"+idx).hide();

       $("#preview_image_div_"+idx).show();

       $("#preview_"+idx).show();

       $("#remove_circle_"+idx).show();

        // alert(event.files[0]);
        var reader = new FileReader();
        reader.onload = function(){
          var output = document.getElementById(id);
          // alert(output);
          output.src = reader.result;
           //$("#imagePreview").css("background-image", "url("+this.result+")");
        };
        reader.readAsDataURL(event.files[0]);
    }

    function saveAsDefault(main_id, value, idx, count, image) {

        for(var i = 0; i < count; i++) {

          $("#btn_"+i).removeClass('btn-success'); 

          $("#btn_"+i).addClass('btn-danger');

          $("#btn_"+i).html("Make Default"); 

        }

        if ($("#btn_"+idx).find('btn-danger')) {

          $("#btn_"+idx).removeClass('btn-danger');

          $("#btn_"+idx).addClass('btn-success');

          $("#btn_"+idx).html("Marked Default"); 

        } else {

          $("#btn_"+idx).removeClass('btn-success');

          $("#btn_"+idx).addClass('btn-danger');

          $("#btn_"+idx).html("Make Default"); 
        }

        console.log(value);

        console.log(idx);

        $.ajax({

          type: "post",

          url : "{{route('user.save_default_img')}}",

          data : {id : value, idx : idx, img : image, video_tape_id : main_id},

          success : function(data) {

              console.log("Object "+data);

              console.log(data);
          },

          error:function(data) {

            console.log(data);

          }

        })

    }

    function checkPublishType(val){
        $("#publish_time_div").hide();
        $("#datepicker").prop('required',false);
        $("#datepicker").val("");
        if(val == 2) {
            $("#publish_time_div").show();
            $("#datepicker").prop('required',true);
        }
    }
    var now = new Date();

    now.setHours(now.getHours())
    $('#datepicker').datetimepicker({
        autoclose:true,
        format : 'dd-mm-yyyy hh:ii p',
        startDate:now,
		showMeridian: true,
    });


    /*$('form').submit(function () {
       window.onbeforeunload = null;
    });
    window.onbeforeunload = function() {
         return "Data will be lost if you leave the page, are you sure?";
    };*/


    var bar = $('.bar');
    var percent = $('.percent');

    var error = "";

    $('form').ajaxForm({
        beforeSend: function() {
            // alert("BeforeSend");
            var percentVal = '0%';
            bar.width(percentVal)
            percent.html(percentVal);
            $("#next_btn").val("Wait Progressing...");
            $("#next_btn").attr('disabled', true);
            $("#video_file").attr('disabled', true);
            $("#abort_btn").show();
            $('.finish').hide();
        },
        uploadProgress: function(event, position, total, percentComplete) {
            console.log(total);
            console.log(position);
            console.log(event);
            var percentVal = percentComplete + '%';
            bar.width(percentVal)
            percent.html(percentVal);
            if (percentComplete == 100) {
                $("#next_btn").val("Video Uploading...");
                // $(".overlay").show();
                $("#next_btn").attr('disabled', true);
                $("#video_file").attr('disabled', true);
            }
        },
        complete: function(xhr) {
            bar.width("100%");
            percent.html("100%");
           //  $(".overlay").show();
            $("#video_file").removeAttr('disabled');

            if (error == "") {

                $("#next_btn").val("Next");
                $("#next_btn").attr('disabled', false);
                console.log(xhr);
                $("#abort_btn").hide();

            }  else {

              $("#next_btn").val("Next");

                $("#next_btn").attr('disabled', false);
                $("#video_file").attr('disabled', false);

                var percentVal = '0%';
                bar.width(percentVal)
                percent.html(percentVal);
                
            }

            $(".finish").show();

        },
        error : function(xhr, result) {

        },
        success : function(xhr) {

          console.log(xhr);

            if (xhr.success) {

              if(typeof xhr.data != 'undefined') {

                  if (xhr.path) {

                    console.log("inside " +xhr.data);

                    $("#select_image_div").html(xhr.path);

                    $("#main_id").val(xhr.data.id);

                    $("#abort_btn").hide();

                    $(".btn-next").click();

                    $(".final").show();

                  } else {

                      console.log(xhr);

                      if(xhr.message) {

                          var messages = $('#flash_message_ajax');

                          var responseMessage = '<div class="alert alert-success">'+
                        '<button type="button" class="close" data-dismiss="alert">&times;</button>'+
                        '<strong><i class="glyphicon glyphicon-ok-sign push-5-r"></</strong> '+ xhr.message +
                        '</div>';

                        $(messages).html(responseMessage);
                      }

                      window.location.href = '/channel/'+$("#channel_id").val()+"#videos";

                  }
              } else {

                  alert(xhr.message);

                  $(".finish").show();

              }

            } else {

                error = 1;

                alert(xhr.error_messages);

                return false;

            }
        },
    }); 


/**
 * Clear the selected files 
 * @param id
 */
function clearSelectedFiles(id) {
    e = $('#'+id);
    e.wrap('<form>').closest('form').get(0).reset();
    e.unwrap();
}

function checksrt(e,id) {

    console.log(e.files[0].type);

    console.log(e.files[0].type == '');

    if(e.files[0].type == "application/x-subrip" || e.files[0].type == '') {


    } else {

     //   alert("Please select '.srt' files");

      //  clearSelectedFiles(id);

    }

    return false;
}


/**
 * Function Name : saveVideoType()
 * To save second step of the job details
 * 
 * @var category_id Category Id (Dynamic values)
 * @var step        Step Position 2
 *
 * @return Json response
 */
function saveVideoType(video_type, step) {

    $("#video_type").val(video_type);

    $("#duration_div").hide();

    $("#duration").attr('required', false);

    if (video_type != 1) {

      $("#duration_div").show();

      $("#duration").attr('required', true);
    }

   // display_fields();

   // $("#next_btn").click();

   countNext();
}




function countNext(desc_present) {

  var video_type = $("#video_type").val();

  $("#next_btn").hide();

  $("#manual_finish").hide();

  if(desc_present == 'description') {
	
    var description = CKEDITOR.instances['description'].getData();

    if (description == '') {

      alert("Description should not be blank");

      return false;

    } else {

        $("#description").val(description);
		$('#details').hide();$('#video_type_upload').hide();$('#select_image').hide();

    }
  }


  if (video_type == 1) {

	 
	
    $('#others_video_upload_section').hide();

    $('#file_video_upload_section').show();

    $("#next_btn").show();

  } else {
		

    $('#others_video_upload_section').show();

    $('#file_video_upload_section').hide();

    $("#manual_finish").show();

  }

 // $("#first_btn").click();


/*  var active_class = $(".wizard-navigation li.active").attr('id');

  alert(active_class);

  if (active_class == 2) {

      $('.ctn').hide();

  } */
}

function VideoFile(admin_delete_control) {

    if (admin_delete_control) {


    } else {

        $('#video_file').click(); return false;

    }

    return false;

}

window.setTimeout(function(){

$("#first_btn").hide();

}, 1000);


</script>

@endsection