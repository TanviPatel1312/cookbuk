@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135 session-over">
    <div class="container">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">SESSION OVER <span class="title-gradient"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">
      <div class="">
        <div class="term-box">
          <h4>Your session is over. Thank you.</h4>
          <a href="{{ url('/') }}" class="btn btn-default mt-2">Home</a>
          <a href="{{ route('user.payment.history') }}" class="btn btn-default mt-2">Payments</a>
        </div>
      </div>
    </div>
  </section>
  <!-- / inner page content -->
</div>
@endsection

@section('page-script')
<script type="text/javascript">
  $(document).ready( function() {
    if (window.history && window.history.pushState) {

      $(window).on('popstate', function() {
        var hashLocation = location.hash;
        var hashSplit = hashLocation.split("#!/");
        var hashName = hashSplit[1];

        if(hashName !== '') {
          var hash = window.location.hash;
          if( hash === '' ) {
            alert('Back button was pressed.');
            window.location = '{{ url("/") }}';
            return false;
          }
        }
      });

      window.history.pushState('forward', null, './#forward');
    }
  });
</script>
@endsection