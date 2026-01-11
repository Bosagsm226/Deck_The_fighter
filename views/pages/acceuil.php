<div class="p-5 mb-4 bg-dark text-white rounded-3 shadow">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Maîtrisez vos Combattants</h1>
        <p class="col-md-8 fs-4">Gérez votre propre deck de combattants, organisez les rangs de la Lumière et de l'Ombre, et organisez des combats explosifs.</p>
        <hr class="my-4 border-secondary">
        <div class="d-flex gap-3">
            <a href="affichage" class="btn btn-primary btn-lg px-4">
                <i class="fas fa-users me-2"></i>Voir la liste
            </a>
            <a href="ajout" class="btn btn-outline-light btn-lg px-4">
                <i class="fas fa-plus me-2"></i>Ajouter un perso
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-shield-alt fa-2x text-primary"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-0">Total Fighters</h6>
                    <h3 class="fw-bold mb-0"><?= $data_page['totalFighters'] ?></h3> </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-warning border-4">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-sun fa-2x text-warning"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-0">Camp Lumière</h6>
                    <h3 class="fw-bold mb-0"><?= $data_page['totalLightFighters'] ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 border-start border-dark border-4">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 bg-dark bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-moon fa-2x text-dark"></i>
                </div>
                <div class="ms-3">
                    <h6 class="text-muted mb-0">Camp Ombre</h6>
                    <h3 class="fw-bold mb-0"><?= $data_page['totalDarkFighters'] ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h4 class="fw-bold mb-3"><i class="fas fa-code me-2 text-primary"></i>État du projet</h4>
    <p class="text-muted">
        Cette interface utilise une architecture <strong>MVC</strong>. Le contrôleur récupère les données du modèle et injecte cette vue dans le template <code>layout.php</code> grâce à la fonction <code>ob_start()</code>.
    </p>
    <div class="progress" style="height: 10px;">
        <div class="progress-bar bg-success" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <small class="text-muted mt-2 d-block">Progression du CRUD : 65% terminé</small>
</div>