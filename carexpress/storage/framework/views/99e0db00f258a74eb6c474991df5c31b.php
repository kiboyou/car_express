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
                <p class="title">Listes des inventaires</p>
            </div>
            <?php
                $user = Auth::guard('personnel')->user();
            ?>
            <!-- RECHERCHE ET FILTRES -->
            <section class="search-inventaire">
                <form action="<?php echo e(route('admin.inventaire.store')); ?>" method="POST">
                    <!-- barre de recherche -->
                    <?php echo csrf_field(); ?>
                    <div>
                        <input type="hidden" name="idpersonnel" value="<?php echo e($user->id); ?>" />
                        <label for="datedebut">Debut: </label>
                        <input type="date" name="debutinventaire" id="datedebut" />

                        <label for="datefin">Fin: </label>
                        <input type="date" name="fininventaire" id="datefin" />

                        <button type="submit">valider</button>
                    </div>
                </form>
            </section>

            <!-- AJOUTER -->
            <div class="register">
                <!-- <button>ajouter +</button>
                            <button class="refresh">refresh @</button> -->
            </div>

            <!-- REPERES -->
            <div class="repere-client">
                <p>Numero d'inventaire</p>
                <p>Date de debut</p>
                <p>Date de fin</p>
                <p>Realise Par</p>
                <p>Nombre de vehicule</p>
                <p>Actions</p>
            </div>

            <!-- LISTE DES PATIENTS -->
            <div class="list-client">
                <!-- Patient -->
                <?php $__currentLoopData = $inventaires; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventaire): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="client">
                        <p><?php echo e($inventaire->numinventaire); ?></p>
                        <p><?php echo e($inventaire->debutinventaire); ?></p>
                        <p><?php echo e($inventaire->fininventaire); ?></p>
                        <p><?php echo e($inventaire->personnel->username); ?></p>
                        <p><?php echo e($inventaire->nbrevehicule); ?></p>
                        <div>
                            <a href="<?php echo e(route('admin.inventaire.pdf',['debutinventaire' => $inventaire->debutinventaire, 'fininventaire' => $inventaire->fininventaire])); ?>"><button class="set"><i class="fa-solid fa-print"></i></button></a>
                            <!-- <a href="#"><button class="del"><i class=".los fa-solid fa-trash-can"></i></button></a> -->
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
        <div class="admining">
            <!-- ajouter un admin -->
            <div class="admining-box">
                <p>Enregistrer un client</p>
                <form>
                    <label for=""></label>
                    <input type="text" name="" placeholder="Nom">

                    <label for=""></label>
                    <input type="text" name="" placeholder="Prenom">

                    <label for=""></label>
                    <input type="email" name="" placeholder="Email">

                    <label for=""></label>
                    <input type="text" name="" placeholder="Sexe">

                    <label for=""></label>
                    <input type="text" name="" placeholder="adresse">

                    <label for=""></label>
                    <input type="date" name="" placeholder="Date de naissance">

                    <label for=""></label>
                    <input type="number" name="" placeholder="Numero de telephone">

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
                <p>Voulez-vous supprimer ce admin ?</p>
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

<?php echo $__env->make('layouts.dashadmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/admin/list-inventaire.blade.php ENDPATH**/ ?>