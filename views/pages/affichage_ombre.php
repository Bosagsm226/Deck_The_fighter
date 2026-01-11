<div class="d-flex justify-content-between align-items-center mb-4 p-4 rounded-3 bg-dark text-white shadow">
    <div>
        <h2 class="fw-bold mb-0 text-uppercase tracking-wider">
            <i class="fas fa-moon me-2 text-secondary"></i> Armée de l'Ombre
        </h2>
        <p class="text-secondary small mb-0">Seuls les plus sombres guerriers figurent ici.</p>
    </div>
    
    <div class="text-end">
        <span class="d-block text-secondary small text-uppercase fw-bold">Effectifs</span>
        <h3 class="fw-bold mb-0"><?= $data_page['totalDarkFighters'] ?></h3>
    </div>
</div>

<div class="d-flex flex-wrap gap-4 justify-content-start mb-5">

    <?php 
    
    foreach ($personnages as $personnage){ 
        include '../views/components/card.php'; 
    } 
    ?>

</div>

<div class="mt-4">
    <a href="affichage" class="btn btn-outline-dark btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Voir tous les combattants
    </a>
</div>