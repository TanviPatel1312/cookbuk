@extends('layouts.user')

@section('content')

   <div class="video-block section-padding">
                	<div class="row">
                     
                     
                     

           <?php /*?> @include('layouts.user.nav')<?php */?>

            @include('user.user_subscriptions._form')

        </div>
    </div>

@endsection