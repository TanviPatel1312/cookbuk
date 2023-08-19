

<ul>
<?php if(count($waitList)): ?>
	<?php foreach($waitList as $key=>$image): ?>
			<li>
				<img src="<?php echo e($image->picture); ?>" alt="" onerror="this.onerror=null; this.src='<?php echo e(asset('placeholder.png')); ?>'">
				<h5><?php echo e($image->name); ?></h5>
			  </li>
			
	<?php endforeach; ?>

<?php endif; ?>

  <li class="queue-img">
	<!-- <img src="images/queue.png" alt=""> -->
	<h5><span><?php echo e($total_count); ?></span> in queue</h5>
  </li>


</ul>

 