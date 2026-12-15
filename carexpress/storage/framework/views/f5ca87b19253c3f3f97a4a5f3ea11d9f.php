<?php $__env->startSection('right'); ?>
    <div class="rigth">
        <!-- ADMIN INFO -->
        <div class="head">
            <?php echo $__env->make('includes.dashadminhead', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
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
                <button style="display:  none;">ajouter +</button>
                <button class="refresh">refresh @</button>
            </div>

            <!-- REPERES -->
            <div class="repere-client">
                <p>Client</p>
                <p>Numero de facture</p>
                <p>Numero de reservation </p>
                <p>nombre de jours</p>
                <p>Montant</p>
                <p>Total</p>
                <p>Actions</p>
            </div>

            <!-- LISTE DES PATIENTS -->
            <div class="list-client">
                <!-- Patient -->
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="client">
                        <p><?php echo e($invoice->reservation->customer->codeclient); ?></p>
                        <p><?php echo e($invoice->numfacture); ?></p>
                        <p><?php echo e($invoice->reservation->numreservation); ?></p>
                        <p><?php echo e($invoice->nombre_jour); ?></p>
                        <p><?php echo e($invoice->montant); ?></p>
                        <p><?php echo e($invoice->montant_total); ?></p>
                        <!-- <p class="status_ok">valider</p> -->
                        <div>
                            <?php
                                $encryptednumfacture = Crypt::encrypt($invoice->numfacture);
                            ?>
                            <a href="<?php echo e(route('admin.facture.pdf', $encryptednumfacture)); ?>"><button class="set"><i
                                        class="fa-solid fa-print"></i></button></a>
                            <?php if($invoice->montantrestant == 0): ?>
                                <button class="set" disabled
                                    onclick="makePaiement('<?php echo e($invoice->numfacture); ?>', '<?php echo e($invoice->montantrestant); ?>')"><i
                                        class="fa-solid fa-credit-card"></i></button>
                            <?php else: ?>
                                <button class="set"
                                    onclick="makePaiement('<?php echo e($invoice->numfacture); ?>', '<?php echo e($invoice->montantrestant); ?>')"><i
                                        class="fa-solid fa-credit-card"></i></button>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>


            <!-- PAGINATION -->
            <div class="pagination">
                <div>
                    <?php if (isset($component)) { $__componentOriginald9373deb1a5851d9b00ecd5c1ba52da9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald9373deb1a5851d9b00ecd5c1ba52da9 = $attributes; } ?>
<?php $component = App\View\Components\Pagination::resolve(['varmodele' => $invoices] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Pagination::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald9373deb1a5851d9b00ecd5c1ba52da9)): ?>
<?php $attributes = $__attributesOriginald9373deb1a5851d9b00ecd5c1ba52da9; ?>
<?php unset($__attributesOriginald9373deb1a5851d9b00ecd5c1ba52da9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald9373deb1a5851d9b00ecd5c1ba52da9)): ?>
<?php $component = $__componentOriginald9373deb1a5851d9b00ecd5c1ba52da9; ?>
<?php unset($__componentOriginald9373deb1a5851d9b00ecd5c1ba52da9); ?>
<?php endif; ?>
                </div>
            </div>


        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('notification'); ?>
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

<?php $__env->startSection('jscustom'); ?>
    <script src="<?php echo e(asset('js/dashboard/dashboard.js')); ?>"></script>
    
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scriptjs'); ?>
    <script>
        function makePaiement(numfacture, montant) {
            const editModal = document.querySelector("#editModalPaiment");
            const editForm = document.querySelector("#editFormPaiment");

            // Remplir les champs du formulaire
            // const paiementUrl = "<?php echo e(route('admin.facture.paiment', ['numfacture' => 'NUMFACTURE_PLACEHOLDER'])); ?>";
            // editForm.action = paiementUrl.replace('NUMFACTURE_PLACEHOLDER', numfacture);
            const paiementUrl = "<?php echo e(route('admin.facture.paiment')); ?>";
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

<?php echo $__env->make('layouts.dashadmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/admin/list-facture.blade.php ENDPATH**/ ?>