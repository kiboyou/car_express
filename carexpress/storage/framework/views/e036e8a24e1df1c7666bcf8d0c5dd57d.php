<?php $__env->startSection('right'); ?>
    <div class="rigth">
        <!-- ADMIN INFO -->
        <div class="head">
            <?php echo $__env->make('includes.dashadminhead', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>;
        </div>
        <!-- INFORMATIONS & CHARTS BOARD -->
        <div class="info">
            <!-- TITRE -->
            <p class="title">statistiques</p>
            <!-- BOX DES STATS -->
            <div class="box">
                <!-- CADRE -->
                <div>
                    <p>Nombre de client : </p>
                    <p><?php echo e($nbreClient); ?></p>
                </div>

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
                    <p>Nombre d'inventaire : </p>
                    <p><?php echo e($nbreInventaire); ?></p>
                </div>

                <!-- CADRE -->
                <div>
                    <p>Nombre de Gestionnaire : </p>
                    <p><?php echo e($nbrePersonnel); ?></p>
                </div>

                <!-- CADRE -->
                <div>
                    <p>Nombre de voiture : </p>
                    <p><?php echo e($nbreVehicule); ?></p>
                </div>

                <!-- CADRE -->
                <div>
                    <p>NOMBRE TOTAL : </p>
                    <p><?php echo e($nbreVehicule+$nbreClient+$nbreReservation+$nbreFacture+$nbreInventaire+$nbrePersonnel+$nbreReceived); ?></p>
                </div>

                <!-- GRAPHIQUE -->
                <!-- <div></div> -->
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashadmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/admin/dashboard.blade.php ENDPATH**/ ?>