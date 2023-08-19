@extends('frontend.templates.frontend')
@push('scripts')
    <script src="{{ asset('common/js/lightgallery.js') }}"></script>
    <script src="{{ asset('common/plugins/fullcalendar/js/moment.min.js') }}"></script>
    <script src="{{ asset('common/plugins/fullcalendar/js/fullcalendar.min.js') }}"></script>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="{{ asset('admin-css/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-css/plugins/datatables/dataTables.bootstrap.min.js') }}"></script>
@endpush
@push('styles')
    <link rel="stylesheet" href="{{ asset('common/css/lightgallery.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/user-card.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin-css/plugins/datatables/dataTables.bootstrap.css') }}">
    <link rel='stylesheet' type="text/css" href="{{ asset('common/plugins/fullcalendar/css/fullcalendar.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/pagination.css') }}">
@endpush
@section('content')
    <div id="main-content">
        <!-- inner page content -->
        <section class="inner-page-wrap user-card-section" id="all-category">
            <div class="container custom-container" style="color: white;">
                <h2 class="section-title">All Countries <span class="title-gradient"></span></h2>
                <div class="row">
                    @foreach($countries as $country)
                        <?php
                        $count_user=\App\User::where('country',$country['id'])->where('is_active','Yes')->count();
                        ?>
                        <div class="col-sm-6 col-md-4 col-lg-3 padding">
                            <a href="{{ url('country/'.$country['id']) }}" >
                                <span id="category-name">{{$country['name']}}</span> <span id="category-count">{{$count_user}}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- / inner page content -->
    </div>
@endsection