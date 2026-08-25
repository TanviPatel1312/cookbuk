@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      <i class="fa fa-users userIcon"></i>
      <div class="offline-chat">
        <div class="row no-gutters">
          <div class="col-sm-4 right-border">
            <div class="user-top">
              <div class="row align-items-center">
                <div class="col-6">
                  @if( Auth::user()->picture == '' )
                    <img class="user-img" src="{{ asset('placeholder.png') }}" alt="">
                  @else
                    <img class="user-img" src="{{ Auth::user()->picture }}" alt="">
                  @endif
                </div>
                <div class="col-6">
                  <ul class="comments">
                    <li>
                      <i class="fa fa-comments"></i>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-8">
            <div class="user-top">
              <div class="row align-items-center">
                <div class="col-sm-12">
                  <ul class="comments user-align">
                    <li>
                      @if( count( $all_users ) > 0 )
                        @if( $all_users[0]['picture'] == '' )
                          <img class="user-img" id="chat-user" src="{{ asset('placeholder.png') }}" alt="">
                        @else
                          <img class="user-img" id="chat-user" src="{{ $all_users[0]['picture'] }}" alt="">
                        @endif
                      @endif
                    </li>                    
                    @if( count( $all_users ) > 0 )
                      <li id="username">{{ $all_users[0]['name'] }}
                        @if( $all_users[0]['is_admin_verified'] )
                          <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                        @endif
                      </li>
                    @endif
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row no-gutters position-relative">
          <div class="col-sm-4 right-border mobile-users">
            <div class="form-group search-padding position-relative">
              <input name="search_by_name" id="search_by_name" type="text" class="form-control" placeholder="Search">
              <i class="fa fa-search"></i>
            </div>
            <ul class="user-chat-list mCustomScrollbar">
              <div id="user-area">
                @if( count( $all_users ) > 0 )
                  @foreach( $all_users as $key => $value )
                    <li id="{{ $value['id'] }}" class="get_chat">
                      <div class="row align-items-center">
                        <div class="col-3 col-lg-2">
                          @if( $value['picture'] != '' )
                            <img class="user-img" src="{{ $value['picture'] }}" alt="">
                          @else
                            <img class="user-img" src="{{ asset('placeholder.png') }}" alt="">
                          @endif
                        </div>
                        <div class="col-8">{{ $value['name'] }}
                          @if( $value['is_admin_verified'] )
                            <img src="{{ asset('uploads/verified-user.png') }}" class="blue-tick">
                          @endif
                        </div>
                      </div>
                    </li>
                  @endforeach
                @endif
              </div>
            </ul>
          </div>
          <div class="col-sm-8">
            <div class="text-center prev-msg">
              <a href="#">Click on Username To Get Chat History!</a>
            </div>
            <ul class="message-list mCustomScrollbar">
              <div id="text-area">
              @if( count( $all_users ) > 0 )
                @if( count( $all_users[0]['chat_history'] ) > 0 )
                  @foreach( $all_users[0]['chat_history'] as $key => $value )
                    <?php $msg_class = ( $value["from_user_id"] == Auth::id() ) ? '' : 'reply'; ?>
                    <li class="{{$msg_class}}" >
                      <p>{{ $value['chat_message'] }}</p>
                      <span class="time">{{ $value['created_at'] }}</span>
                    </li>
                  @endforeach
                @endif
              @endif
              </div>
            </ul>
            <div class="chat-textbox">
              <form name="sendTextForm" id="sendTextForm" method="POST">
                <input type="hidden" name="to_user_id" id="to_user_id" value="{{ $all_users[0]['id'] }}" >
                <ul>
                  <?php /* ?>
                    <li>
                      <i class="fa fa-smile-o"></i>
                    </li>
                  <?php */ ?>
                  <li class="text-width">
                    <div class="form-group mb-0">
                      <input name="chat_message" id="chat_message" type="text" class="form-control" placeholder="Type here...">
                    </div>
                  </li>
                  <li>
                    <button class="btn" type="submit"><i class="fa fa-send"></i></button>
                  </li>
                </ul>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/chat.css') }}">
@endpush

@push('scripts')
<script type="text/javascript" src="{{ asset('frontend/js/jquery.mCustomScrollbar.concat.min.js') }}"></script>
@endpush

@section('page-script')
<script type="text/javascript">
  $(document).ready( function() {

    var logged_in = "{{ Auth::check() }}";

    // Save text message
    $("#sendTextForm").submit( function(e) {
      e.preventDefault();

      var msg = $("#chat_message").val();

      if( msg != '' ) {
        $.ajax({
          type: "POST",
          url: "{{ route('user.chat.save') }}",
          data: new FormData( this ),
          cache: false,
          processData: false,
          contentType: false,
          success: function( resp )
          {
            // console.log( resp );
            $("#to_user_id").val( resp.to_user_id );

            if( resp.error == false ) {

              $("#chat_message").val("");

              var data = resp.data;
              console.log( data );

              var html_data = '';

              for( var i = 0; i < data.length; i++ ) {

                var msg_class = data[i].from_user_id == "{{ Auth::id() }}" ? '' : 'reply';

                html_data += '<li class="'+ msg_class +'">';
                html_data += '<p>'+ data[i].chat_message +'</p>';
                html_data += '<span class="time">'+ data[i].created_at +'</span>';
                html_data += '</li>';
              }

              $("#text-area").empty();
              $("#text-area").html(html_data);

              $(".message-list.mCustomScrollbar").mCustomScrollbar("update");
              $(".message-list.mCustomScrollbar").mCustomScrollbar("scrollTo", "bottom");

              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
            }
          }
        });
      } else {
        toastr.error( "Message is required!" )
      }
    });

    // Fetch chat history for selected user
    $(document).on( 'click', '.get_chat', function(e) {
      e.preventDefault();

      var to_user_id = $(this).attr("id");
      $("#to_user_id").val( to_user_id );

      $.ajax({
        type: "get",
        url: "{{ url('offline-chat/get') }}/"+to_user_id,
        dataType: "JSON",
        success: function( resp )
        {
          $("#chat-user").attr( "src", resp.user_profile );
          
          if( resp.is_admin_verified ) {
            var uname = resp.username;
            uname += ' <img src="{{ asset("uploads/verified-user.png") }}" class="blue-tick">';
            $("#username").html( uname );
          } else {
            $("#username").html( resp.username );
          }

          var html_data = '';

          if( resp.error == false ) {

            $("#chat_message").val("");

            var data = resp.data;

            for( var i = 0; i < data.length; i++ ) {

              var msg_class = data[i].from_user_id == "{{ Auth::id() }}" ? '' : 'reply';

              html_data += '<li class="'+ msg_class +'">';
              html_data += '<p>'+ data[i].chat_message +'</p>';
              html_data += '<span class="time">'+ data[i].created_at +'</span>';
              html_data += '</li>';
            }
                        
          } else {
            html_data += '<div class="alert alert-danger mt-20"><strong>No chat history found!</strong></div>';
          }

          $("#text-area").empty();
          $("#text-area").html(html_data);
          $(".message-list.mCustomScrollbar").mCustomScrollbar("update");
          $(".message-list.mCustomScrollbar").mCustomScrollbar("scrollTo", "bottom");
        }
      });
    });

    // Search user by name
    $(document).on( 'keypress', '#search_by_name', function(e) {

      if( !logged_in ) {
        toastr.error("You must be logged in to access this feature!");
      }

      var term = $(this).val();
      
      $.ajax({
        type: "POST",
        url: "{{ route('user.chat.searchByName') }}",
        data: { term:term },
        dataType: "JSON",
        success: function( resp )
        {
          var html_data = '';
          $("#text-area").empty();
          $(".message-list.mCustomScrollbar").mCustomScrollbar("update");
          $(".message-list.mCustomScrollbar").mCustomScrollbar("scrollTo", "bottom");

          if( resp.error == false )
          {
            var data = resp.data;
            for( var i = 0; i < data.length; i++ ) {
              html_data += '<li id="'+ data[i].id +'" class="get_chat">';
              html_data += '<div class="row align-items-center">';
              
              html_data += '<div class="col-2">';
              if( data[i].picture == '' ) {
                html_data += '<img class="user-img" id="chat-user" src="{{ asset("placeholder.png") }}" alt="">';
              } else {
                html_data += '<img class="user-img" id="chat-user" src="'+ data[i].picture +'" alt="">';
              }
              html_data += '</div>';

              html_data += '<div class="col-8">'+ data[i].name;
              if( data[i].is_admin_verified ) {
                html_data += '<img src="{{ asset("uploads/verified-user.png") }}" class="blue-tick">';
              }
              html_data += '</div>';

              html_data += '</div>';
              html_data += '</li>';
            }
          } else {            
            html_data += '<div class="alert alert-danger mt-20"><strong>No Users Found!</strong></div>';
          }

          $("#user-area").empty();
          $("#user-area").html( html_data );
        }
      });
    });
  });

  $('.userIcon').click(function(){
    $('.mobile-users').toggleClass('mobile-users-open');
  });

</script>
@endsection