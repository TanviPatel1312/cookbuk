 
<footer class="sticky-footer" style="width:100% ; margin-left:0px">
    <section class="section-padding footer-list">
         <div class="container">
            <div class="row">
				<div class="col-sm-3 col-md-3 col-lg-3">
            <div class="tube-image text-center">
                @if(Setting::get('site_logo'))
                    <img src="{{Setting::get('site_logo')}}" class="img-fluid">
                @else
                    <img src="{{asset('logo.png')}}" class="img-fluid">
                @endif
            </div>                                 
        </div><!--end of col-sm-2-->

				<div class="col-sm-9 col-md-9 col-lg-9 foot-content">

				<ul class="term">
                <?php $pages = pages();?>
                @if (count($pages) > 0)
                    @foreach($pages as $page) 
                        <li><a  href="{{route('page_view', $page->id)}}" style="text-transform: capitalize;">{{$page->title}}</a></li> | 
                    @endforeach
                @endif
                <li><a href="{{url('/')}}" >&#169; {{date('Y')}} @if(Setting::get('site_name')) {{Setting::get('site_name') }} @else {{tr('site_name')}} @endif</a></li>
            </ul>
        </div>   
			</div><!--end of footer1-->
		</div>
	</section>
</footer>
