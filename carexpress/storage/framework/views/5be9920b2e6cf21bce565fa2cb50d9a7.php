<?php $__env->startSection('mailtitle'); ?>
    Reservation Confirm
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contentmail'); ?>
    <main class="p-6">
        <h3 class="text-center text-xl font-semibold mb-4">Reservation Information</h3>
        <p class="mb-4">Bonjour M. <?php echo e($lastname); ?>,</p>
        <p class="mb-4">
            Votre reservation <?php echo e($reservation); ?> a été confirmé avec succès. <br>
            Merci de votre confiance..
        </p>
        <p class="mb-4">
            Cordialement,<br>
            L'administrateur.
        </p>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.templatemail', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/emails/ConfirmReservation.blade.php ENDPATH**/ ?>