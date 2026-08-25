

<ul>
@if(count($waitList))
	@foreach($waitList as $key=>$image)
			<li>
				<img src="{{$image->picture}}" alt="" onerror="this.onerror=null; this.src='{{asset('placeholder.png')}}'">
				<h5>{{$image->name}}</h5>
			  </li>
			
	@endforeach

@endif

  <li class="queue-img">
	<!-- <img src="images/queue.png" alt=""> -->
	<h5><span>{{$total_count}}</span> in queue</h5>
  </li>


</ul>

 