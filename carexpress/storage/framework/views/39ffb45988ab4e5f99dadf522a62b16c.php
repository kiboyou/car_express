<?php $__env->startSection('otherpart'); ?>
    <!-- INFORMATIONS & CHARTS BOARD -->
    <div class="info">
        <!-- TITRE -->
        <p class="title">statistiques</p>
        <!-- BOX DES STATS -->
        <div class="box">

            <!-- CADRE -->
            <div>
                <p>Nombre de reservation : </p>
                <p><?php echo e($nbreReservation); ?></p>
            </div>

            <!-- CADRE -->
            <div>
                <p>Nombre de facture : </p>
                <p><?php echo e($nbreFacture); ?></p>
            </div>

            <!-- CADRE -->
            <div>
                <p>Nombre de reçu : </p>
                <p><?php echo e($nbreReceived); ?></p>
            </div>

            <!-- CADRE -->
            <div>
                <p>NOMBRE TOTAL : </p>
                <p><?php echo e($nbreReservation+$nbreFacture+$nbreReceived); ?></p>
            </div>

            <!-- GRAPHIQUE -->
            <!-- <div></div> -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashcustomer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/client/dashboard.blade.php ENDPATH**/ ?>