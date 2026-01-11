<!-- on lance la sesssion pour pouvoir accéder au message -->
<?php session_start(); ?>
<!--message de succès qui s'affiche si un personnage à été ajouté correctement -->
<?php if (isset($_SESSION['success_ajout'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2 fs-4"></i>
            <div>
                <strong>Victoire !</strong> <?= $_SESSION['success_ajout'] ?>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success_ajout']); // ON DÉTRUIT LA VARIABLE IMMÉDIATEMENT 
    ?>
<?php endif; ?>
<!--message de succès qui s'affiche si un personnage à été supprimé correctement -->
<?php if (isset($_SESSION['success_delete'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2 fs-4"></i>
            <div>
                <strong>Good !</strong> .<?= $_SESSION['success_delete'] ?>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success_delete']); // ON DÉTRUIT LA VARIABLE IMMÉDIATEMENT 
    ?>
<?php endif; ?>
<?php if (isset($_SESSION['error_delete'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2 fs-4"></i>
            <div>
                <strong>Oups !</strong> . <?= $_SESSION['error_delete'] ?>.
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['error_delete']); // ON DÉTRUIT LA VARIABLE IMMÉDIATEMENT 
    ?>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Tous les Combattants</h2>
        <p class="text-muted small">Consultez et gérez les statistiques de vos guerriers.</p>
    </div>

    <div class="bg-white shadow-sm border rounded-pill px-3 py-2">
        <span class="text-muted small fw-bold">TOTAL :</span>
        <span class="badge bg-primary rounded-circle"><?= $data_page['totalFighters'] ?></span>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4 p-2">
    <div class="d-flex flex-wrap gap-2 justify-content-between">
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input type="text" class="form-control border-start-0 ps-0" placeholder="Rechercher un fighter...">
        </div>

        <div class="d-flex gap-2">
            <a href="affichage" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-filter me-1"></i> Tous
            </a>
            <a href="affichage_lumiere" class="btn btn-outline-warning btn-sm text-dark">
                <i class="fas fa-sun me-1"></i> Lumière
            </a>
            <a href="affichage_ombre" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-moon me-1"></i> Ombre
            </a>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-4 justify-content-center justify-content-md-start mb-5">

    <?php
    foreach ($personnages as $personnage) {
        include '../views/components/card.php';
    }
    ?>
</div>
<!-- affichage du modal de suppresiion des personnages -->
<script>
    const deleteModal = document.getElementById('deleteModal');

    deleteModal.addEventListener('show.bs.modal', function(event) {
        // Le bouton qui a déclenché le modal
        const button = event.relatedTarget;

        // Extraction des infos des attributs data-*
        const fighterId = button.getAttribute('data-id');
        const fighterName = button.getAttribute('data-name');

        // Mise à jour du contenu du modal
        const modalNameSpan = deleteModal.querySelector('#modal-fighter-name');
        const modalIdInput = deleteModal.querySelector('#modal-fighter-id');

        modalNameSpan.textContent = fighterName;
        modalIdInput.value = fighterId;
    });
</script>

<!-- suppression automatique du message au bout de 5secondes-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Attend que le document soit chargé
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                // Utilise l'API Bootstrap pour fermer l'alerte proprement
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000); // 5000ms = 5 secondes
        }
    });
</script>