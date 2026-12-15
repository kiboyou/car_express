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
                <p class="title">Listes des reservation</p>
            </div>

            <!-- RECHERCHE ET FILTRES -->
            <div class="search">
                <form action="#">
                    <!-- barre de recherche -->
                    <div>
                        <input type="date" placeholder="Rechercher selon numero de telephone" name=""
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
                <p>Client</p>
                <p>Voiture</p>
                <p>Date de reservation</p>
                <p>Date de debut</p>
                <p>Date de fin</p>
                <p>Status</p>
                <p>Actions</p>
            </div>

            <!-- LISTE DES PATIENTS -->
            <div class="list-client">
                <!-- Patient -->
                <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="client">
                        <p><?php echo e($reservation->customer->codeclient); ?></p>
                        <p><?php echo e($reservation->vehicule->getVehiculeName()); ?></p>
                        <p><?php echo e($reservation->created_at); ?></p>
                        <p><?php echo e($reservation->debutlocation); ?></p>
                        <p><?php echo e($reservation->finlocation); ?></p>
                        <?php if($reservation->statut_reservation == 'en attente'): ?>
                            <p class="status">En attente...</p>
                        <?php elseif($reservation->statut_reservation == 'en cours'): ?>
                            <p class="status_progress">En cours...</p>
                        <?php elseif($reservation->statut_reservation == 'confirme'): ?>
                            <p class="status_ok">Confirmé</p>
                        <?php elseif($reservation->statut_reservation == 'annule'): ?>
                            <p class="status_cancel">Annulé.</p>
                        <?php endif; ?>
                        <div>
                            <?php if($reservation->statut_reservation == 'en attente'): ?>
                                <button style="color: green"
                                    data-url="<?php echo e(route('reservation.confirm', $reservation->numreservation)); ?>"
                                    onclick="confirmReservation(this)"><i class="fa-solid fa-square-check"></i></button>
                                <button style="color: red"
                                    data-url="<?php echo e(route('reservation.cancel', $reservation->numreservation)); ?>"
                                    onclick="cancelReservation(this)"><i class=".los fa-solid fa-ban"></i></button>
                            <?php elseif($reservation->statut_reservation == 'en cours'): ?>
                                <button style="color: gray" disabled><i class="fa-solid fa-square-check"></i></button>
                                <button style="color: red"
                                    data-url="<?php echo e(route('reservation.cancel', $reservation->numreservation)); ?>"
                                    onclick="cancelReservation(this)"><i class=".los fa-solid fa-ban"></i></button>
                            <?php elseif($reservation->statut_reservation == 'confirme'): ?>
                                <button style="color: gray" disabled><i class="fa-solid fa-square-check"></i></button>
                                <button style="color: red"
                                    data-url="<?php echo e(route('reservation.cancel', $reservation->numreservation)); ?>"
                                    onclick="cancelReservation(this)"><i class=".los fa-solid fa-ban"></i></button>
                            <?php elseif($reservation->statut_reservation == 'annule'): ?>
                                <button style="color: gray" disabled><i class="fa-solid fa-square-check"></i></button>
                                <button style="color: gray" disabled><i class=".los fa-solid fa-ban"></i></button>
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
<?php $component = App\View\Components\Pagination::resolve(['varmodele' => $reservations] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
            <p>Enregistrer une reservation</p>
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

                <label for="datedebut">date de debut</label>
                <input type="date" name="" placeholder="Date de naissance" id="datedebut">

                <label for="datefin">date de fin</label>
                <input type="date" name="" placeholder="Date de naissance" id="datefin">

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
            <p>Voulez-vous supprimer cette reservation ?</p>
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
        function confirmReservation(button) {
            const url = button.getAttribute('data-url');
            const isConfirmed = confirm("Voulez-vous confirmer la reservation ?");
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
                alert("La reservation n'a pas été confirmé.");
            }
        }

        function cancelReservation(button) {
            const url = button.getAttribute('data-url');
            const isConfirmed = confirm("Voulez-vous annuler la reservation ?");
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
                alert("La reservation n'a pas été annule.");
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashadmin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/dashboard/admin/list-reservation.blade.php ENDPATH**/ ?>