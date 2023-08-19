<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
<!-- custom CSS -->
<link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/jquery.mCustomScrollbar.css') }}">
<link rel="icon" type="image/png" href="{{ Setting::get( 'site_icon', asset( 'favicon.png' ) ) }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/jcarousel.responsive.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/fullcalendar.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/datepicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/default.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/media.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}">
<link rel="stylesheet" href="{{ asset('common/css/custom.css') }}">
<link rel="stylesheet" href="{{ asset('common/css/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-css/plugins/select2/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/extras.css') }}">
<link rel="stylesheet" href="{{ asset('common/plugins/timepicki/css/timepicki.css') }}">
<link rel="stylesheet" href="{{ asset('common/css/freshslider.min.css') }}">
@stack('styles')