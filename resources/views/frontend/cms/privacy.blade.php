@extends('frontend.templates.frontend')

@section('content')
<div id="main-content">
  <!-- inner page content -->
  <section class="common-padding mt-135">
    <div class="container">
      <div class="row mb-1">
        <div class="col-sm-12 col-md-6 col-12">
          <h2 class="section-title">PRIVACY <span class="title-gradient"></span></h2>
        </div>
      </div>
      <hr class="border-color mt-0">
      <div class="">
        <div class="term-box">
          {!! html_entity_decode($content) !!}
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
  });
</script>
@endsection