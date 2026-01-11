<style>
    .fighter-card {
        width: 260px;
        transition: all 0.3s ease;
        border: none !important;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .fighter-img-container {
        height: 130px;
        overflow: hidden;
        position: relative;
        background-color: #f0f0f0;
    }

    .stat-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #6c757d;
    }
</style>

<div class="card fighter-card shadow-sm">
    <div class="fighter-img-container">
        <img src="assets/images/personnages/dragon.jpg" class="card-img-top object-fit-cover h-100" alt="Fighter">
        <span class="badge position-absolute top-0 end-0 m-2 bg-dark">Ombre</span>
    </div>

    <div class="card-body p-3">
        <h6 class="fw-bold mb-3">Nom du Guerrier</h6>

        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="stat-label">Puissance</span>
                <span style="font-size: 0.75rem;" class="fw-bold text-primary">450 pts</span>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-primary" style="width: 45%"></div>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="stat-label">Santé</span>
                <span style="font-size: 0.75rem;" class="fw-bold text-danger">800 PV</span>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-danger" style="width: 80%"></div>
            </div>
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="stat-label">Magie</span>
                <span style="font-size: 0.75rem;" class="fw-bold text-success">500 PM</span>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-success" style="width: 50%"></div>
            </div>
        </div>

        <div class="d-flex gap-1">
            <a href="#" class="btn btn-light border btn-sm flex-grow-1 p-1" style="font-size: 0.7rem;">
                <i class="fas fa-edit text-primary"></i>
            </a>
            <a href="#" class="btn btn-outline-danger btn-sm p-1" style="font-size: 0.7rem;">
                <i class="fas fa-trash"></i>
            </a>
        </div>
    </div>
</div>