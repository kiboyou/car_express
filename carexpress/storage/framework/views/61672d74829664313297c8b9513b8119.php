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
                <p class="title">Listes des voitures</p>
            </div>
            <?php if(session('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <!-- RECHERCHE ET FILTRES -->
            <div class="search">
                <form action="#">
                    <!-- barre de recherche -->
                    <div>
                        <input type="number" placeholder="Rechercher selon numero de telephone" name=""
                            id="" />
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
            <div class="repere-client">
                <p>Identification</p>
                <p>Prix / jours</p>
                <p>Caburant</p>
                <p>vehicule</p>
                <p>Transmission</p>
                <p>disponible</p>
                <p>Actions</p>
            </div>

            <!-- LISTE DES PATIENTS -->
            <div class="list-client">
                <!-- Patient -->
                <?php $__currentLoopData = $vehicules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="client">
                        <p><?php echo e($car->matricule); ?></p>
                        <p> <?php echo e($car->prixLocation); ?> € </p>
                        <p> <?php echo e($car->carburant); ?> </p>
                        <p> <?php echo e($car->getVehiculeName()); ?> </p>
                        <p> <?php echo e($car->transmission->name); ?> </p>
                        <!-- <p class="status">NON</p> -->
                        <?php if($car->disponibilite): ?>
                            <p class="status_ok">OUI</p>
                        <?php else: ?>
                            <p class="status">NON</p>
                        <?php endif; ?>
                        <div>

                            <button class="set"
                                onclick="editCar('<?php echo e($car->matricule); ?>', '<?php echo e($car->transmission_id); ?>', '<?php echo e($car->carburant); ?>', '<?php echo e($car->prixLocation); ?>')"><i
                                    class="fa-solid fa-pen"></i></button>

                            <a href="#">
                                <button class="" style="color: red" onclick="deleteVehicule(this)"
                                    data-url="<?php echo e(route('admin.voiture.delete', ['matricule' => $car->matricule])); ?>"><i
                                        class=".los fa-solid fa-trash-can"></i></button>
                            </a>
                            <button onclick="changeAvailable(this)"
                                data-url="<?php echo e(route('admin.voiture.available', ['matricule' => $car->matricule])); ?>"
                                title="change statut"><i class=".los fa-solid fa-rotate"></i></button>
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
    
    <div class="admining">
        <!-- ajouter un admin -->
        <div class="admining-box">
            <p>Enregistrer une voiture</p>
            <form action="<?php echo e(route('vehicule.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <label for=""></label>
                <input type="text" name="matricule" placeholder="Identification de la voiture">

                <label>Enregistrer l'image</label>
                <input type="file" name="imageVehicule"
                    accept="image/jpeg, image/png, image/jpg, image/gif, image/svg+xml, image/webp, image/avif">

                <label></label>
                <select name="categorie_id">
                    <option>Choisir une categorie</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categorie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($categorie->id); ?>"> <?php echo e($categorie->name); ?> </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <label></label>
                <select name="modele_id">
                    <option value="">Choisir un modele</option>
                    <?php $__currentLoopData = $modeles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modele): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($modele->id); ?>"> <?php echo e($modele->marque->name); ?> <?php echo e($modele->name); ?> </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <label for="">Année de fabrication du vehicule</label>
                <input type="number" name="anneeFabrication" placeholder="">

                <label for="">Version du vehicule</label>
                <input type="text" name="versionVehicule" placeholder="">

                <label></label>
                <select name="transmission_id">
                    <option value="">Choisir une transmission</option>
                    <?php $__currentLoopData = $transmissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transmission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($transmission->id); ?>"> <?php echo e($transmission->name); ?> </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <label></label>
                <select name="carburant">
                    <option value="">choisir le type caburant</option>
                    <option value="essence">Essence</option>
                    <option value="diesel">Diesel</option>
                </select>

                <label for="">Prix de location</label>
                <input type="number" name="prixLocation" placeholder="">

                <button type="submit">Valider</button>
            </form>
        </div>
        <!-- Annuler l'enregistrenent -->
        <div class="admining-cancel">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
    
    <div class="admining" id="editModal" style="display: none;">
        <div class="admining-box">
            <p>Modifier une voiture</p>
            <form id="editForm" action="" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <label for=""></label>
                <input type="text" name="matricule" placeholder="Identification de la voiture" hidden>

                <label></label>
                <select name="transmission_id">
                    <option value="">Choisir une transmission</option>
                    <?php $__currentLoopData = $transmissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transmission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($transmission->id); ?>"> <?php echo e($transmission->name); ?> </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <label></label>
                <select name="carburant">
                    <option value="">choisir le type caburant</option>
                    <option value="essence">Essence</option>
                    <option value="diesel">Diesel</option>
                </select>

                <label for="">Prix de location</label>
                <input type="number" name="prixLocation" placeholder="">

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
            <p>Voulez-vous supprimer cette voiture ?</p>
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
        function editCar(matricule, transmission, carburant, prix) {
            const editModal = document.querySelector("#editModal");
            const editForm = document.querySelector("#editForm");

            // Remplir les champs du formulaire
            editForm.action = `/vehicule/${matricule}`;
            editForm.querySelector('input[name="matricule"]').value = matricule;
            editForm.querySelector('select[name="transmission_id"]').value = transmission;
            editForm.querySelector('select[name="carburant"]').value = carburant;
            editForm.querySelector('input[name="prixLocation"]').value = prix;

            // Afficher la modale
            editModal.style.display = "block";
        }

        document.querySelector(".close-form").addEventListener("click", () => {
            document.querySelector("#editModal").style.display = "none";
        });

        function changeAvailable(button) {
            const url = button.getAttribute('data-url');
            const isConfirmed = confirm("Voulez-vous modifier la disponiblite de ce vehicule ?");
            if (isConfirmed) {
                fetch(url, {
                        method: 'PUT',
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
                alert("La disponibilite du vehicule n'a pas été modifié.");
            }
        }

        function deleteVehicule(button) {
            const url = button.getAttribute('data-url');
            const isConfirmed = confirm("Voulez-vous supprimer ce vehicule ?");
            if (isConfirmed) {
                fetch(url, {
                        method: 'PUT',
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
                alert("Le vehicule n'a pas été supprimé.");
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashadmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/admin/list-voiture.blade.php ENDPATH**/ ?>