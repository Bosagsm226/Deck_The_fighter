<div class="d-flex justify-content-between align-items-center mb-4 p-4 rounded-3 shadow-sm" 
     style="background: linear-gradient(135deg, #fff9e6 0%, #ffffff 100%); border-left: 5px solid #ffc107;">
    <div>
        <h2 class="fw-bold mb-0 text-uppercase" style="color: #856404;">
            <i class="fas fa-sun me-2"></i> Ordre de la Lumière
        </h2>
        <p class="text-muted small mb-0">Les protecteurs du royaume et gardiens de la paix.</p>
    </div>
    
    <div class="text-end">
        <span class="d-block text-muted small text-uppercase fw-bold">Disponibles</span>
        <h3 class="fw-bold mb-0 text-warning"><?=$data_page['totalLightFighters'] ?></h3>
    </div>
</div>

<div class="d-flex flex-wrap gap-4 justify-content-start mb-5">

    <?php 
       foreach ($personnages as $personnage) { 
           include '../views/components/card.php'; 
       } 
    
       ?>

</div>

<div class="mt-4">
    <a href="affichage" class="btn btn-outline-warning btn-sm text-dark">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste complète
    </a>
</div>