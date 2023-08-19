
<div class="dropdown text-center">

    <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown"
       aria-haspopup="true" aria-expanded="false"></i>
   
    <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
        <?php if(isset($edit)): ?>
        <li>
            <a class="<?php echo e(isset($edit_permission) &&  $edit_permission=='1' ? '':'d-none'); ?>" href="<?php echo e($edit ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if(isset($deletedata)): ?>
        <li>
            <a class="<?php echo e(isset($edit_permission) &&  $edit_permission=='1' ? '':'d-none'); ?>" href="<?php echo e($deletedata ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-trash"></i> &nbsp; <span class="">Delete</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if(isset($editblank)): ?>
        <li>
            <a style="cursor: default;pointer-events: none; opacity: 0.5;" class="dropdown-item f-14" href="<?php echo e($editblank ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
            </a>
        </li>
        <?php endif; ?>


        <?php if(isset($view)): ?>
        <li>
            <a class="dropdown-item f-14" href="<?php echo e($view ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-eye"></i> &nbsp; <span class="">View</span>
            </a>
        </li>
        <?php endif; ?>
       

        <?php if(isset($view_front)): ?>
        <li>
            <a class="dropdown-item f-14" target="_blank" href="<?php echo e($view_front ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-eye"></i> &nbsp; <span class="">Ad Preview</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if(isset($edit_modal)): ?>
        <li>

            <a class="dropdown-item f-14 call-model"
               data-target-modal="<?php echo e($edit_modal->get('target')); ?>"
               data-id=<?php echo e($edit_modal->get('id')); ?>

                   data-url="<?php echo e($edit_modal->get('action' , 'javaqscrip:void(0)')); ?>"
               href="<?php echo e($edit_modal->get('action' , 'javaqscrip:void(0)')); ?>">
                <i class="fa fa-edit "></i> &nbsp; <span class="">Edit</span>
            </a>
        </li>
        <?php endif; ?>


        <?php if(isset($status_modal)): ?>
        <li>
            <a class="dropdown-item f-14 call-model"
               data-target-modal="<?php echo e($status_modal->get('target')); ?>"
               data-id=<?php echo e($status_modal->get('id')); ?>

                   data-url="<?php echo e($status_modal->get('action' , 'javaqscrip:void(0)')); ?>"
               href="<?php echo e($status_modal->get('action' , 'javaqscrip:void(0)')); ?>">
                <i class="fa fa-edit "></i> &nbsp; <span class="">Change Status</span>
            </a>
        </li>
        <?php endif; ?>
        <?php if(isset($status_view_modal)): ?>
        <li>
            <a class="dropdown-item f-14 call-model"
               data-target-modal="<?php echo e($status_view_modal->get('target')); ?>"
               data-id=<?php echo e($status_view_modal->get('id')); ?>

                   data-url="<?php echo e($status_view_modal->get('action' , 'javaqscrip:void(0)')); ?>"
               href="<?php echo e($status_view_modal->get('action' , 'javaqscrip:void(0)')); ?>">
                <i class="far fa-eye "></i> &nbsp; <span class="">View Remark</span>
            </a>
        </li>
        <?php endif; ?>


        <?php if(isset($delete)): ?>
        <li>
            <a class="dropdown-item f-14 delete-confrim"
               data-id=<?php echo e($delete->get('id')); ?>  href="<?php echo e($delete->get('action' , 'javaqscrip:void(0)')); ?>">
                <i class="fa fa-trash-alt"></i> &nbsp; <span class="">Delete</span>
            </a>
        </li>
        <?php endif; ?>
         <?php if(isset($marksold)): ?>
         <li>
            <a class="dropdown-item f-14"  onclick="return confirm('Are you sure you want to mark as sold?');" href="<?php echo e($marksold ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-check-circle"></i> &nbsp; <span class="">Mark as Sold</span>
            </a>
         </li>
        <?php endif; ?>
        <?php if(isset($markblank)): ?>
        <li>
            <a  style=" cursor: default;pointer-events: none; opacity: 0.5;"  class="dropdown-item f-14"  onclick="return confirm('Are you sure you want to mark as sold?');" href="<?php echo e($markblank ?? 'javascrip:void(0)'); ?>">
                <i class="fa fa-check-circle"></i> &nbsp; <span class="">Mark as Sold</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if(isset($view_modal)): ?>
        <li>
            <a class="dropdown-item f-14 call-model"
               data-target-modal="<?php echo e($view_modal->get('target')); ?>"
               data-id=<?php echo e($view_modal->get('id')); ?>

                   data-url="<?php echo e($view_modal->get('action' , 'javaqscrip:void(0)')); ?>"
               href="<?php echo e($view_modal->get('action' , 'javaqscrip:void(0)')); ?>">
                <i class="fa fa-eye"></i> &nbsp; <span class="">View</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
    </div>




   