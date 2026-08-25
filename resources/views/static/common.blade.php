@extends('layouts.user')

@section('content')

    

<div class="video-block section-padding">
@include('notification.notify')
  <div class="row">
     <div class="col-md-12">
        <div class="main-title">
            
           <h6> @if($model) {{$model->heading}} @else {{tr('model')}} @endif</h6>
        </div>
     </div>
     <div class="col-md-12">
        @if($model) <?php echo $model->description; ?> @else {{tr('model')}} @endif
     </div>
  </div>
</div>
            
                                
@endsection