<?php $__env->startSection('scriptjs'); ?>
    <script src="<?php echo e(asset('js/dashboard/dashboard.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashcustomer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/client/parametre.blade.php ENDPATH**/ ?>