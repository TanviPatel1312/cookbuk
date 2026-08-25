@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <!-- inner page content -->
  <section class="inner-page-wrap pay-per-minute-wrapper">
    <div class="container">
      <div class="row justify-content-center">
        
        <div class="col-md-9">
          <h2 class="box-title">Stripe Connect Account</h2>
          @include('notification.notify')

          <form name="connect-form" id="connect-form" method="POST">
            <label class="form-label">User Name <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/user-icon.png') }}" alt="" class="img-fluid"></span>
              </div>
              <input type="text" name="name" id="name" class="form-control border-0" placeholder="User Name" value="{{ Auth::user()->name }}">
            </div>
            <div id="div-name"></div>

            <div class="row">

              <div class="col-md-6">
                <label class="form-label">Email <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/email-icon-2.png') }}" alt="" class="img-fluid"></span>
                  </div>
                  <input type="email" name="email" id="email" readonly class="form-control border-0" placeholder="Email" value="{{ Auth::user()->email }}">
                </div>
                <div id="div-email"></div>
              </div>
              
              <div class="col-md-6">
                <label class="form-label">Country <span class="valError">*</span></label>
                <div class="input-group input-border mb-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/flag-icon.png') }}" alt="" class="img-fluid"></span>                         
                  </div>
                  <select readonly name="country" id="country" class="form-control custom-select border-0" autocomplete="off" >
                    <option disabled>Select Country</option>
                    @foreach( $countries as $key => $value )
                    <option <?php if( $value['id'] == Auth::user()->country ) { echo "Selected"; } ?> value="{{ $value['id'] }}">{{ ucfirst( $value['name'] ) }}</option>
                    @endforeach
                  </select>
                </div>
                <div id="div-country"></div>
              </div>

            </div>
            <div class="text-center mt-4 mb-4">
              @if( empty( $account )  )
                <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Submit</button>
              @endif
              @if( !empty( $account ) && $account['payouts_enabled'] == '' && count( $account['requirements']['currently_due'] ) == 1 )
                <a href="{{ route('user.stripe.connect.external_account') }}" class="btn btn-default big-btn black-btn min-wid-btn">Add Bank Details</a>
              @endif
              @if( !empty( $account ) && count( $account['requirements']['currently_due'] ) > 0 )
                <a id="update-kyc" href="javascript:void(0)" class="btn btn-default big-btn black-btn min-wid-btn">Update KYC</a>
              @endif

              @if( !empty( $account ) && $account['payouts_enabled'] == 1 )
                Your KYC is completed
              @endif
            </div>
          </form>

          <!-- DELETE STRIPE CONNECT ACCOUNT -->
          <?php /* ?>
          <form name="connect-delete" id="connect-delete" method="POST">
            <label class="form-label">Connect Id <span class="valError">*</span></label>
            <div class="input-group input-border mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text input-prepend"><img src="{{ asset('frontend/images/user-icon.png') }}" alt="" class="img-fluid"></span>
              </div>
              <input required type="text" name="acc_id" id="acc_id" class="form-control border-0" value="{{ Auth::user()->stripeAccountId }}" >
            </div>
            <div id="div-acc_id"></div>

            <div class="text-center mt-5 mb-4">
              <button type="submit" class="btn btn-default big-btn min-wid-btn mr-3">Delete</button>
            </div>
          </form>
          <?php */ ?>
        </div>

      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>

@endsection

@push('scripts')
@endpush

@section('page-script')
<script type="text/javascript">

  $(document).ready( function() {

    $('#country').select2();

    /* Form validation edit profile */
    $("#connect-form").validate({
      errorClass: "valError",
      rules: {
        name: {
          required: true
        },
        email: {
          required: true,
          email: true
        },
        country: {
          required: true
        }
      },
      messages: {
        name: {
          required: "Name is required!"
        },
        email: {
          required: "Email is required!"
        },
        country: {
          required: "Country is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "name" ) {
          error.insertAfter( "#div-name" );
        } else if( element.attr("name") == "email" ) {
          error.insertAfter( "#div-email" );
        } else if( element.attr("name") == "dob" ) {
          error.insertAfter( "#div-dob" );
        } else if( element.attr("name") == "country" ) {
          error.insertAfter( "#div-country" );
        } else if( element.attr("name") == "state" ) {
          error.insertAfter( "#div-state" );
        } else if( element.attr("name") == "occupation" ) {
          error.insertAfter( "#div-occupation" );
        } else if( element.attr("name") == "city" ) {
          error.insertAfter( "#div-city" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit update profile form */
    $(document).on( 'submit', '#connect-form', function(e) {
      e.preventDefault();
      if( $(this).valid() )
      {
        $.ajax({
          type: "POST",
          url: "{{ route('user.stripe.connect.create') }}",
          data: new FormData(this),
          dataType: "JSON",
          cache: false,
          contentType: false,
          processData: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
              window.location.href = resp.redirect_url;
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }
      
    });

    $("#connect-delete").validate({
      errorClass: "valError",
      rules: {
        acc_id: {
          required: true
        }
      },
      messages: {
        acc_id: {
          required: "Account id is required!"
        }
      },
      errorPlacement: function( error, element ) {
        if( element.attr("name") == "acc_id" ) {
          error.insertAfter( "#div-acc_id" );
        } else {
          error.insertAfter( element );
        }
      }
    });

    /* Submit delete connect account form */
    $(document).on( 'submit', '#connect-delete', function(e) {
      e.preventDefault();
      if( $(this).valid() )
      {
        $.ajax({
          type: "POST",
          url: "{{ route('user.stripe.delete.account') }}",
          data: new FormData(this),
          dataType: "JSON",
          cache: false,
          contentType: false,
          processData: false,
          success: function( resp )
          {
            console.log( resp );
            if( resp.error == false ) {
              toastr.success( resp.message );
            } else {
              toastr.error( resp.message );
            }
          }
        });
      }      
    });

    /* Submit update kyc request */
    $(document).on( 'click', '#update-kyc', function(e) {
      e.preventDefault();
      $.ajax({
        type: "GET",
        url: "{{ route('user.stripe.connect.update_kyc') }}",
        dataType: "JSON",
        success: function( resp )
        {
          console.log( resp );
          if( resp.error == false ) {
            toastr.success( resp.message );
            window.location.href = resp.redirect_url;
          } else {
            toastr.error( resp.message );
          }
        },
        beforeSend: function () {
          $("#update-kyc").addClass( 'inactiveLink' );
        },
        complete: function () {
          $("#update-kyc").removeClass( 'inactiveLink' );
        }
      });     
    });
  });
</script>
@endsection