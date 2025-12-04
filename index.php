<?php require './elements/header.php' ?>

<section class="container-fluid py-5 px-4">

<!-- Titre + Boutons -->
<div class="row align-items-center mb-3">
    <div class="col-md-6 col-12 mb-2 mb-md-0">
        <h5 class="fw-bold mb-0">Listes des invités</h5>
    </div> 
    <div class="col-md-6 col-12">
        <div class="d-flex justify-content-md-end justify-content-start flex-wrap gap-2">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fas fa-folder-plus"></i> Nouveau
            </button>

            <div id="export-buttons"></div> 
        </div>
    </div>
</div>

<div class="dropdown-divider border-warning mb-3"></div>

<!-- Table -->
<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table id="orderTable"
                   class="table table-striped table-bordered table-hover align-middle w-100 small">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Province</th>
                        <th>Région</th>
                        <th>District</th>
                        <th>Fokontany</th>
                        <th>Lieu</th>
                        <th>Téléphone</th>
                        <th>Effectif</th>
                        <th>Cotisation</th>
                        <th>Autre</th>
                        <th>Remarque</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <!-- Pas de tbody ici -->
            </table>
        </div>
    </div>
</div>

</section>


    <?php require "./elements/modal.php" ?>

    <?php require "./elements/update_modal.php" ?>

    <?php require './elements/footer.php' ?>
    
