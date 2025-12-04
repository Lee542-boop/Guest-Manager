<!-- Update Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0 rounded-4">

            <!-- Header -->
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title fw-bold" id="updateModalLabel">
                    <i class="fas fa-edit me-2"></i> Modifier facture
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body px-4 py-3">
                <form method="post" id="formUpdateOrder" class="needs-validation" novalidate>

                    <input type="hidden" name="id" id="editId">

                    <!-- Nom & Prénom -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom</label>
                            <input id="editName" type="text"
                                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : ''?>"
                                   name="name" placeholder="Nom">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prénom</label>
                            <input id="editFirstname" type="text"
                                   class="form-control <?= isset($errors['firstname']) ? 'is-invalid' : ''?>"
                                   name="firstname" placeholder="Prénom">
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input id="editTel" type="number"
                                   class="form-control <?= isset($errors['tel']) ? 'is-invalid' : ''?>"
                                   name="tel" placeholder="Téléphone">
                        </div>
                    </div>

                    <!-- Localisation -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Province</label>
                            <input id="editProvince" type="text"
                                   class="form-control <?= isset($errors['province']) ? 'is-invalid' : ''?>"
                                   name="province" placeholder="Province">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Région</label>
                            <input id="editRegion" type="text"
                                   class="form-control <?= isset($errors['region']) ? 'is-invalid' : ''?>"
                                   name="region" placeholder="Région">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">District</label>
                            <input id="editDistrict" type="text"
                                   class="form-control <?= isset($errors['district']) ? 'is-invalid' : ''?>"
                                   name="district" placeholder="District">
                        </div>
                    </div>

                    <!-- Fokontany & Lieu -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fokontany</label>
                            <input id="editFokontany" type="text"
                                   class="form-control <?= isset($errors['fokontany']) ? 'is-invalid' : ''?>"
                                   name="fokontany" placeholder="Fokontany">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lieu</label>
                            <input id="editPlace" type="text"
                                   class="form-control <?= isset($errors['place']) ? 'is-invalid' : ''?>"
                                   name="place" placeholder="Lieu">
                        </div>
                    </div>

                    <!-- Effectif & Cotisation -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Effectif</label>
                            <input id="editTotal" type="number"
                                   class="form-control <?= isset($errors['total']) ? 'is-invalid' : ''?>"
                                   name="total" placeholder="Effectif">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cotisation</label>
                            <input id="editCotisation" type="number"
                                   class="form-control <?= isset($errors['cotisation']) ? 'is-invalid' : ''?>"
                                   name="cotisation" placeholder="Cotisation">
                        </div>
                    </div>

                    <!-- Autre -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Autre</label>
                            <input id="editOther" type="text" class="form-control" name="other" placeholder="Autre">
                        </div>
                    </div>

                    <!-- Remarque -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Remarque</label>
                        <textarea id="editRemark" class="form-control" name="remark" rows="3"
                                  placeholder="Vos remarques..."></textarea>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer bg-light px-0">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Annuler
                        </button>

                        <button type="submit" class="btn btn-warning" name="update" id="update">
                            <i class="fas fa-sync"></i> Mettre à jour
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
