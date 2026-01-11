<div class="card fighter-card shadow-sm " data-id="<?= $personnage['id'] ?>">
    <div class="fighter-img-container">
        <img src="assets/images/personnages/<?= $personnage['image'] ?>" class="card-img-top object-fit-cover h-100" alt="Fighter">
        <?php if ($personnage['side'] === 'dark') : ?>
            <span class="badge position-absolute top-0 end-0 m-2 bg-dark">Ombre</span>
        <?php else :  ?>
            <span class="badge position-absolute top-0 end-0 m-2 bg-light text-dark">Lumière</span>
        <?php endif; ?>
    </div>

    <div class="card-body p-3">
        <h6 class="fw-bold mb-3"><?= $personnage['nom'] ?></h6>

        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="stat-label">Puissance</span>
                <span style="font-size: 0.75rem;" class="fw-bold text-primary"><?= $personnage['puiss'] ?> pts</span>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-primary" style="width: <?= ($personnage['puiss'] / 900) * 100 ?>%"></div>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="stat-label">Santé</span>
                <span style="font-size: 0.75rem;" class="fw-bold text-danger"><?= $personnage['sante'] ?> PV</span>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-danger" style="width: <?= ($personnage['sante'] / 900) * 100 ?>%"></div>
            </div>
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="stat-label">Magie</span>
                <span style="font-size: 0.75rem;" class="fw-bold text-success"><?= $personnage['magie'] ?> PM</span>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-success" style="width: <?= ($personnage['magie'] / 900) * 100 ?>%"></div>
            </div>
        </div>

        <div class="d-flex justify-content-around gap-3">
            <form action="modifierPersonnage" method="POST">
                <input type="hidden" name="id" value="<?= $personnage['id'] ?>">
                <button class="btn btn-light border btn-sm " type="submit" name="btn_update"><i class="fas fa-edit mr-4 "></i>Modifier</button>
            </form>
                 
            <!-- <a href="#" class="btn btn-light border btn-sm  p-1" style="font-size: 0.7rem;">
                <i class="fas fa-edit text-primary"></i>
            </a> -->
            <button type="button"
                class="btn btn-outline-danger btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#deleteModal"
                data-id="<?= $personnage['id'] ?>"
                data-name="<?= htmlspecialchars($personnage['nom']) ?>"
                style="font-size: 0.7rem;">
                <i class="fas fa-trash-alt"></i> Supprimer
            </button>
            <!-- <form action="deletePersonnage" method="POST">
                <input type="hidden" name="id" value="">
                <button class="btn btn-outline-danger btn-sm p-1" ><i class="fas fa-trash"></i></button>
            </form> -->
        </div>
    </div>
</div>

<!--modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer le guerrier <strong id="modal-fighter-name"></strong> ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form action="deletePersonnage" method="POST">
                    <input type="hidden" name="id" id="modal-fighter-id">
                    <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
