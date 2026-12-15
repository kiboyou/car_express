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
                <p class="title">Listes des Categories</p>
            </div>

            <!-- RECHERCHE ET FILTRES -->
            <div class="search">
                <form action="#">
                    <!-- barre de recherche -->
                    <div>
                        <input type="text" name="" id="" placeholder="Rechercher une Categorie" />
                        <button type="submit">Rechercher</button>
                    </div>
                </form>
            </div>

            <!-- AJOUTER -->
            <div class="register">
                <button>ajouter +</button>
                <button class="refresh">refresh @</button>
            </div>

            <!-- REPERES -->
            <div class="repere-client marque">
                <p>Id</p>
                <p>Nom de la Categorie</p>

                <p>Actions</p>
            </div>

            <!-- LISTE DES PATIENTS -->
            <div class="list-client">
                <!-- Patient -->
                <?php
                    $counter = 1;
                ?>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categorie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="client marque">
                        <p><?php echo e($counter++); ?></p>
                        <p><?php echo e($categorie->name); ?></p>

                        <div>
                            
                            <button style="color: red" onclick="deleteMarque(this)" data-url="<?php echo e(route('admin.categorie.delete', ['idcategorie' =>$categorie->id])); ?>"><i class=".los fa-solid fa-trash-can"></i></button>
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
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('notification'); ?>
    <div class="admining admining_marque">
        <!-- ajouter un model -->
        <div class="admining-box">
            <p>Enregistrer une Categorie</p>
            <form method="POST" action="<?php echo e(route('admin.categorie.store')); ?>">
                <?php echo csrf_field(); ?>
                <label for=""></label>
                <input type="text" name="name" placeholder="Entrez le nom de la Categorie">

                <button type="submit">Valider</button>
            </form>
        </div>

        <!-- Annuler l'enregistrenent -->
        <div class="admining-cancel marque">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
    <!-- supprimer un element -->
    <div class="delete">
        <div class="delete-box">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <p>Voulez-vous supprimer cette Categorie?</p>
            <button>Confirmer</button>
        </div>
        <div class="delete-cancel">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('jscustom'); ?>
    <script src="<?php echo e(asset('js/dashboard/dashboard.js')); ?>"></script>
    <script src="<?php echo e(asset('js/dashboard/dashboard-car.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scriptjs'); ?>
    <script>
        function deleteMarque(button) {
            const url = button.getAttribute('data-url');
            const isConfirmed = confirm("Voulez-vous supprimer cette categorie ?");
            if (isConfirmed) {
                fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            // Actualiser la page ou mettre à jour l'interface utilisateur si nécessaire
                            location.reload();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        alert("There was an error processing your request.");
                    });
            } else {
                alert("La categorie n'a pas été supprimé.");
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashadmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/admin/list-categorie.blade.php ENDPATH**/ ?>