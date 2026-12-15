<?php $__env->startSection('mailtitle'); ?>
    Reservation confirmation
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contentmail'); ?>
    <main class="p-6">
        <h3 class="text-center text-xl font-semibold mb-4">Reservation Information</h3>
        <p class="mb-4">Bonjour M. <?php echo e($lastname); ?>,</p>
        <p class="mb-4">
            Votre reservation a été effectué avec succès. <br>
            Vous devez la confirmer dans un delai de 24h sinon elle sera annulé.
        </p>
        <p class="mb-4">
            Vos informations importantes: <br>
            Numero de reservation est: <strong><?php echo e($reservation); ?></strong> <br>
            Numero de facture est: <strong><?php echo e($facture); ?></strong> <br>
            Veuillez les conserver précieusement. <br>
            Nous vous remercions pour votre confiance et nous vous souhaitons une agréable expérience sur notre site. <br>
        </p>
        <p class="mb-4">
            Cordialement,<br>
            L'administrateur.
        </p>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.templatemail', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/emails/reservationconfirmation.blade.php ENDPATH**/ ?>