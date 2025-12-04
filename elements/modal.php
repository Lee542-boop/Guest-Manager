<!-- Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0 rounded-4">

            <!-- Header -->
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold" id="createModalLabel">
                    <i class="fas fa-file-invoice-dollar me-2"></i> Nouvelle facture
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body px-4 py-3">
                <form method="post" id="formOrder" class="needs-validation" novalidate>

                    <!-- Nom & Prénom -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom</label>
                            <input type="text" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : ''?>" name="name" placeholder="Entrer votre nom">
                            <?php if(isset($errors['nom'])): ?>
                                <div class="invalid-feedback"><?= $errors['nom'] ?></div>
                            <?php endif ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prénom</label>
                            <input type="text" class="form-control <?= isset($errors['prenom']) ? 'is-invalid' : ''?>" name="firstname" placeholder="Entrer votre prénom">
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="number" class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : ''?>" name="tel" placeholder="Entrer votre numéro">
                        </div>
                    </div>

                    <!-- Localisation -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Province</label>
                            <input type="text" class="form-control <?= isset($errors['province']) ? 'is-invalid' : ''?>" name="province" placeholder="Province">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Région</label>
                            <input type="text" class="form-control <?= isset($errors['region']) ? 'is-invalid' : ''?>" name="region" placeholder="Région">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">District</label>
                            <input type="text" class="form-control <?= isset($errors['district']) ? 'is-invalid' : ''?>" name="district" placeholder="District">
                        </div>
                    </div>

                    <!-- Fokontany & Lieu -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fokontany</label>
                            <input type="text" class="form-control <?= isset($errors['fokontany']) ? 'is-invalid' : ''?>" name="fokontany" placeholder="Fokontany">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lieu</label>
                            <input type="text" class="form-control <?= isset($errors['lieu']) ? 'is-invalid' : ''?>" name="place" placeholder="Lieu">
                        </div>
                    </div>

                    <!-- Effectif & Cotisation -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Effectif</label>
                            <input type="number" class="form-control <?= isset($errors['effectif']) ? 'is-invalid' : ''?>" name="total" placeholder="Effectif">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cotisation</label>
                            <input type="number" class="form-control <?= isset($errors['cotisation']) ? 'is-invalid' : ''?>" name="cotisation" placeholder="Cotisation">
                        </div>
                    </div>

                    <!-- Autre -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Autre</label>
                            <input type="text" class="form-control" name="other" placeholder="Autre">
                        </div>
                    </div>

                    <!-- Remarque -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Remarque</label>
                        <textarea class="form-control" name="remark" rows="3" placeholder="Vos remarques..."></textarea>
                    </div>

                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer bg-light">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Annuler
                </button>

                <button class="btn btn-primary" name="create" id="create">
                    <i class="fas fa-plus"></i> Ajouter
                </button>
            </div>

        </div>
    </div>
</div>
