<?php $__env->startSection('otherpart'); ?>
    <!-- LIST OF ITEM -->
    <div class="admin">
        <!-- TITRE -->
        <div class="title">
            <p class="title">Listes des reçus</p>
        </div>

        <!-- RECHERCHE ET FILTRES -->
        <div class="search">
            <form action="#">
                <!-- barre de recherche -->
                <div>
                    <input type="date" name="" id="" />
                    <button type="submit">Rechercher</button>
                </div>
            </form>
        </div>

        <!-- AJOUTER -->
        <div class="register">
            <button style="display:  none;"></button>
            <button class="refresh">refresh @</button>
        </div>

        <!-- REPERES -->
        <div class="repere-client">
            <p>Numero</p>
            <p>Facture</p>
            <p>Reservation</p>
            <p>Montant total</p>
            <p>Montant Versé</p>
            <p>Montant Restant</p>
            <p>Action</p>
        </div>

        <!-- LISTE DES PATIENTS -->
        <div class="list-client">
            <!-- Patient -->
            <?php $__currentLoopData = $receiveds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $received): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="client">
                    <p><?php echo e($received->numreceived); ?></p>
                    <p><?php echo e($received->facture->numfacture); ?></p>
                    <p><?php echo e($received->facture->reservation->numreservation); ?></p>
                    <p><?php echo e($received->facture->montant_total); ?></p>
                    <p><?php echo e($received->montant_verse); ?></p>
                    <p><?php echo e($received->restant); ?></p>
                    <div>
                        <?php
                            $encryptednumreceived = Crypt::encrypt($received->numreceived);
                        ?>
                        <a target="_blank" href="<?php echo e(route('pdf.received', $encryptednumreceived)); ?>"><button class="set"><i class="fa-solid fa-print"></i></button></a>
                        
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            <div>
                <a href="#"><button class="pre">
                        << </button></a>
                <a href="#"><button class="post">>></button></a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('notification'); ?>
    <!-- NOTIFICATION -->
    <div class="admining">
        <!-- ajouter un admin -->
        <div class="admining-box">
            <p>Enregistrer un reçu </p>
            <form>
                <label>choisissez le client</label>
                <select name="">
                    <option value=""></option>
                    <option value="">GEORGES PAUL</option>
                    <option value="">DELACROIX ERIC</option>
                    <option value="">DUCHESS REINE</option>
                </select>

                <label>choisissez la voiture</label>
                <select name="">
                    <option value=""></option>
                    <option value="">GEORGES PAUL</option>
                    <option value="">DELACROIX ERIC</option>
                    <option value="">DUCHESS REINE</option>
                </select>

                <label>choisissez la facture</label>
                <select name="">
                    <option value=""></option>
                    <option value="">FACTURE-1</option>
                    <option value="">FACTURE-2</option>
                    <option value="">FACTURE-3</option>
                </select>

                <label>Mode de paiement</label>
                <select name="">
                    <option value=""></option>
                    <option value="">Carte visa</option>
                    <option value="">Moyen mobile</option>
                    <option value="">Physique</option>
                </select>

                <label for=""></label>
                <input type="number" name="" placeholder="Montant a payé">

                <button type="submit">Valider</button>
            </form>
        </div>
        <!-- Annuler l'enregistrenent -->
        <div class="admining-cancel">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
    <!-- supprimer un element -->
    <div class="delete">
        <div class="delete-box">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <p>Voulez-vous supprimer ce reçu ?</p>
            <button>Confirmer</button>
        </div>
        <div class="delete-cancel">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scriptjs'); ?>
    <script src="<?php echo e(asset('js/dashboard/dashboard.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashcustomer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/client/list-recu.blade.php ENDPATH**/ ?>