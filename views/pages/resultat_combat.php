<div class="container py-5">
    <div class="text-center mb-5 animate__animated animate__fadeIn">
        <h1 class="display-3 fw-bold text-uppercase shadow-text">Fin du Duel</h1>
        <div class="badge bg-danger px-4 py-2 fs-5 shadow-sm">KO TECHNIQUE</div>
    </div>

    <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
            <div class="winner-card p-5 text-center shadow-lg h-100 position-relative overflow-hidden">
                <div class="victory-light"></div>
                <h2 class="text-warning fw-bold mb-4"><i class="fas fa-crown me-2"></i>LE VAINQUEUR</h2>

                <div class="winner-display mx-auto mb-4" style="max-width: 320px;">
                    <?//php $personnage=$winner;include '../views/components/card.php'; (avec le gagnant) 
                    ?>
                    <div class="card p-4 border-0 shadow bg-white rounded-4">
                        <img src="assets/images/personnages/<?= $winner['image'] ?>" class="rounded-3 mb-3" alt="Gagnant">
                        <h3 class="fw-bold"><?= $winner['nom'] ?></h3>
                        <p class="text-muted">Le dernier debout dans l'arène</p>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="arene_combat" class="btn btn-primary btn-lg px-4 round-pill shadow" style="position: relative; z-index: 9999 !important;">
                        <i class="fas fa-redo me-2"></i>REREVANCHE
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="battle-logs p-4 bg-dark text-white rounded-4 shadow-lg h-100">
                <h4 class="border-bottom border-secondary pb-3 mb-4 fw-bold">
                    <i class="fas fa-scroll me-2 text-info"></i>DÉROULEMENT
                </h4>

                <div class="battle-log-container" style="max-height: 500px; overflow-y: auto; background: #1a1a1a; padding: 15px; border-radius: 10px;">
                    <?php foreach ($logs as $index => $log): ?>
                        <div class="log-entry mb-2 p-2 animate__animated animate__fadeInLeft" style="border-left: 4px solid <?= ($log['type'] == 'hit') ? '#ff4b2b' : '#00d2ff' ?>; background: rgba(255,255,255,0.05);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary mb-1">Tour <?= $log['tour'] ?></span>
                                <small class="text-muted">#<?= $index + 1 ?></small>
                            </div>
                            <p class="mb-0 text-white" style="font-size: 0.95rem;">
                                <?= $log['msg'] ?>
                            </p>
                        </div>
                    <?php endforeach; ?>

                    <div class="alert alert-success mt-4 text-center fw-bold">
                        🏆 Victoire de <?= htmlspecialchars($winner['nom']) ?> !
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
