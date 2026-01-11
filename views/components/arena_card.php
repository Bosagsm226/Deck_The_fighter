<div class="card select-fighter-card shadow-sm border-0" data-id="<?= $personnage['id'] ?>">
    <div class="card-img-wrapper position-relative">
        <img src="assets/images/personnages/<?= $personnage['image'] ?>" class="card-img-top" alt="Champion">
        <?php if ($personnage['side'] === 'dark') : ?>
            <span class="badge position-absolute top-0 end-0 m-2 bg-dark">Ombre</span>
        <?php else :  ?>
            <span class="badge position-absolute top-0 end-0 m-2 bg-light text-dark">Lumière</span>
        <?php endif; ?>
    </div>
    
    <div class="card-body p-2">
        <h6 class="text-center fw-bold mb-2 text-truncate"><?= $personnage['nom'] ?></h6>
        
        <div class="mini-stats">
            <div class="d-flex justify-content-between mb-1" style="font-size: 0.65rem;">
                <span><i class="fas fa-bolt text-warning"></i> <?= $personnage['puiss'] ?></span>
                <span><i class="fas fa-heart text-danger"></i> <?= $personnage['sante'] ?></span>
                <span><i class="fas fa-magic text-success"></i> <?= $personnage['magie'] ?></span>
            </div>
            <div class="progress-stacked" style="height: 4px;">
                <div class="progress" style="width: 33%"><div class="progress-bar bg-warning"></div></div>
                <div class="progress" style="width: 33%"><div class="progress-bar bg-danger"></div></div>
                <div class="progress" style="width: 34%"><div class="progress-bar bg-success"></div></div>
            </div>
        </div>
    </div>
</div>