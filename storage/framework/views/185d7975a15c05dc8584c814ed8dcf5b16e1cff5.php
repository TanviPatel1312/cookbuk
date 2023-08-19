<?php
/**
 * Created by PhpStorm.
 * User: aravinth
 * Date: 5/7/15
 * Time: 11:58 AM
 */
?>

<?php if(Session::has('flash_message_ajax')): ?>

<div class="alert alert-success"  >
    <button type="button" class="close" data-dismiss="alert">×</button>
    <?php echo e(Session::get('flash_message_ajax')); ?>

</div>

<?php \Session::forget('flash_message_ajax');  ?>

<?php endif; ?>

<div id="flash_message_ajax"></div>

<?php if(Session::has('flash_errors')): ?>
    <?php if(is_array(Session::get('flash_errors'))): ?>
        <div class="alert alert-danger" >
            <button type="button" class="close" data-dismiss="alert">×</button>
            <ul>
            <?php foreach(Session::get('flash_errors') as $errors): ?>
                <?php if(is_array($errors)): ?>
                    <?php foreach($errors as $error): ?>
                        <li> <?php echo  $error ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li> <?php echo  $errors ?> </li>
                <?php endif; ?>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert alert-danger" >
            <button type="button" class="close" data-dismiss="alert">×</button>
            <?php echo  Session::get('flash_errors') ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php if(Session::has('flash_error')): ?>
    <div class="alert alert-danger">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <?php echo  Session::get('flash_error') ?>
    </div>
<?php endif; ?>

<?php if(Session::has('flash_error_mail')): ?>
    <div class="alert alert-danger">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <?php echo e(Session::get('flash_error_mail')); ?>

    </div>

    <?php \Session::forget('flash_error_mail'); ?>
<?php endif; ?>


<?php if(Session::has('flash_success')): ?>
    <div class="alert alert-success"  >
        <button type="button" class="close" data-dismiss="alert">×</button>
        <?php echo e(Session::get('flash_success')); ?>

    </div>
<?php endif; ?>
