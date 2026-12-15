<?php $__env->startSection('otherpart'); ?>
    <!-- LIST OF ITEM -->
    <div class="admin">
        <!-- TITRE -->
        <div class="title">
            <p class="title">Listes des factures </p>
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
            <p>Numero facture</p>
            <p>Numero Reservation</p>
            <p>nombre de jours </p>
            <p>Prix</p>
            <p>taxes</p>
            <p>Montant total</p>
            <p>Actions</p>
        </div>

        <!-- LISTE DES PATIENTS -->

        <div class="list-client">
            <!-- Patient -->
            <?php $__currentLoopData = $factures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="client">
                    <p><?php echo e($facture->numfacture); ?></p>
                    <p><?php echo e($facture->reservation->numreservation); ?></p>
                    <p><?php echo e($facture->nombre_jour); ?></p>
                    <p><?php echo e($facture->montant); ?> €</p>
                    <p><?php echo e($facture->taxes); ?></p>
                    <p><?php echo e($facture->montant_total); ?> €</p>
                    <div>
                        <!-- VALIDER -->
                        <?php
                            $encryptednumfacture = Crypt::encrypt($facture->numfacture);
                        ?>
                        <a target="_blank" href="<?php echo e(route('pdf.invoice', $encryptednumfacture)); ?>"><button class="set"><i
                                    class="fa-solid fa-print"></i></button></a>
                        <?php if($facture->montantrestant == 0 || $facture->reservation->statut_reservation == 'annule'): ?>
                            <button style="color: gray" disabled ><i class="fa-solid fa-credit-card"></i></button>
                        <?php else: ?>
                            <button class="set"
                                onclick="makePaiement('<?php echo e($facture->numfacture); ?>', '<?php echo e($facture->montantrestant); ?>')"><i
                                    class="fa-solid fa-credit-card"></i></button>
                        <?php endif; ?>
                        

                        <!-- PAS VALIDER -->
                        <!-- <a href="#"><button class="set"><i class="fa-solid fa-print"></i></button></a> -->

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div id="barcode" style="display:none;"></div>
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
            <p>Enregistrer une facture </p>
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

                <label>choisissez la reservation</label>
                <select name="">
                    <option value=""></option>
                    <option value="">RERSERVATION-1</option>
                    <option value="">RERSERVATION-2</option>
                    <option value="">RERSERVATION-3</option>
                </select>

                <label for=""></label>
                <input type="number" name="" placeholder="prix unitaire">

                <label for=""></label>
                <input type="number" name="" placeholder="Nombre de jours">

                <button type="submit">Valider</button>
            </form>
        </div>
        <!-- Annuler l'enregistrenent -->
        <div class="admining-cancel">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>

    
    <div class="admining" id="editModalPaiment" style="display: none;">
        <div class="admining-box">
            <p>Effectuer un paiment</p>
            <form id="editFormPaiment" method="POST">
                <?php echo csrf_field(); ?>
                <label for=""></label>
                <input type="text" name="facture_id" placeholder="" hidden>

                <label></label>

                <label>Montant Restant a payé</label>
                <input type="number" name="montant" disabled placeholder="Montant a payé">

                <label>Montant Versé</label>
                <input type="number" name="montant_verse" placeholder="Montant payé">

                <button type="submit">Valider</button>
            </form>
        </div>
        <div class="admining-cancel close-form">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
    <!-- supprimer un element -->
    <div class="delete">
        <div class="delete-box">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <p>Voulez-vous supprimer cette facture ?</p>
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
<?php $__env->startSection('scriptjs2'); ?>
    <script>
        function makePaiement(numfacture, montant) {
            const editModal = document.querySelector("#editModalPaiment");
            const editForm = document.querySelector("#editFormPaiment");

            // Remplir les champs du formulaire
            // const paiementUrl = "<?php echo e(route('dashcustomer.received.paiment', ['numfacture' => 'NUMFACTURE_PLACEHOLDER'])); ?>";
            // editForm.action = paiementUrl.replace('NUMFACTURE_PLACEHOLDER', numfacture);
            const paiementUrl = "<?php echo e(route('dashcustomer.received.paiment')); ?>";
            editForm.action = paiementUrl;
            // editForm.action = `/facture/paiement/${numfacture}`;
            editForm.querySelector('input[name="facture_id"]').value = numfacture;
            editForm.querySelector('input[name="montant"]').value = montant;

            // Afficher la modale
            editModal.style.display = "block";
        }
        document.querySelector(".close-form").addEventListener("click", () => {
            document.querySelector("#editModalPaiment").style.display = "none";
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashcustomer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/client/list-facture.blade.php ENDPATH**/ ?>