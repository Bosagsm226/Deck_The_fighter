<?php 
session_start(); 
// On récupère les erreurs s'il y en a, sinon on initialise un tableau vide
$errors = $_SESSION['errors'] ?? [];
// On nettoie la session pour ne pas que les messages restent au prochain rafraîchissement
unset($_SESSION['errors']);
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> Oups ! Il y a des erreurs :</h5>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php
// Chemin vers ton dossier d'images
$dir = "assets/images/personnages/";
// On récupère tous les fichiers images
$images = glob($dir . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
?>
<div class="row justify-content-center">
    <div class="col-lg-10">

        <div class="mb-4">
            <h2 class="fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Nouveau Guerrier</h2>
            <p class="text-muted">Invoquez un nouveau combattant dans l'arène.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-7">
                <div class="card form-container shadow-sm p-4">
                    <form action="createPersonnage" method="POST" class="needs-validation" novalidate>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Nom du personnage</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-ninja"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Ex: Arion l'Étincelant" required>
                                <div class="invalid-feedback">Le nom est requis</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Côté</label>
                            <div class="d-flex gap-3">
                                <?php

                                $sides = $data_page['sides'];
                                foreach ($sides as $side) {
                                    // On prépare la classe de fond selon le camp

                                    $btnClass = ($side['side'] == 'light') ? 'btn-outline-warning' : 'btn-outline-dark';
                                    $checkClass = ($side['side'] == 'light') ? 'checked' : '';
                                    $iconClass = ($side['side'] == 'light') ? 'fa-sun' : 'fa-moon'; ?>
                                    <div class="flex-grow-1">
                                        <input type="radio" class="btn-check" name="side" id="<?= $side['side'] ?>" value="<?= $side['side'] ?>" <?= $checkClass ?>>
                                        <label class="btn <?= $btnClass ?> w-100" for="<?= $side['side'] ?>">
                                            <i class="fas <?= $iconClass ?> me-2"></i><?= $side['side'] ?>
                                        </label>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Puissance (Points)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-bolt"></i></span>
                                    <input type="number" name="power" class="form-control" placeholder="0 - 900" required>
                                    <div class="invalid-feedback">La puissance est requise</div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Santé (PV)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-heart"></i></span>
                                    <input type="number" name="health" class="form-control" placeholder="0 - 900" required>
                                    <div class="invalid-feedback">La santé est requise</div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small text-uppercase">Magie (PM)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-magic"></i></span>
                                    <input type="number" name="magie" class="form-control" placeholder="0 - 900" required>
                                    <div class="invalid-feedback">La magie est requise</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-bold small text-uppercase">Choisir un avatar</label>
                            <div class="image-selector-container mb-3 p-2 border rounded bg-light" style="max-height: 200px; overflow-y: auto;">
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($images as $image):

                                        /* basename($image) : Quand glob trouve un fichier,
                                     il te donne le chemin complet (ex: assets/images/perso/guerrier.png).
                                      basename coupe tout pour ne garder que guerrier.png*/

                                        $filename = basename($image); // Récupère juste "nom.png"
                                    ?>
                                        <div class="image-option">
                                            <input type="radio" name="image" id="img_<?= $filename ?>" value="<?= $filename ?>" class="btn-check" required>
                                            <label class="btn btn-outline-primary p-1" for="img_<?= $filename ?>">
                                                <img src="<?= $image ?>" alt="<?= $filename ?>" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                            </label>

                                        </div>
                                    <?php endforeach; ?>
                                    <div class="invalid-feedback d-block mt-2" id="image-error" style="display:none !important;">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Veuillez sélectionner un avatar pour votre guerrier.
                                    </div>
                                </div>
                            </div>
                            <!-- <label class="form-label fw-bold small text-uppercase">NOM de l'avatar du personnage</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                <input type="text" name="image" class="form-control" placeholder="image.jpg" required>
                            </div> -->
                        </div>

                        <button type="submit" class="btn btn-primary btn-submit w-100">
                            CRÉER LE COMBATTANT
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="preview-placeholder shadow-sm container-fluid">
                    <!-- <div class="text-top p-4">
                        <i class="fas fa-shield-alt fa-4x mb-3 text-light"></i>
                        <h5>Aperçu de la carte</h5>
                        <p class="small">Remplissez le formulaire pour voir votre guerrier prendre vie.</p>
                    </div> -->

                    <div class="col-md-5 m-3 mb-3 ">
                        <div class="sticky-top" style="top: 20px;">
                            <h4 class="text-muted small fw-bold mb-3 text-uppercase">Aperçu en temps réel</h4>

                            <div class="card fighter-card shadow-sm ">
                                <div class="fighter-img-container" style="height: 160px; overflow: hidden; position: relative;">
                                    <img id="prev-img" src="assets/images/personnages/nobody.png" class="card-img-top object-fit-cover h-100" alt="Fighter">
                                    <span id="prev-badge" class="badge position-absolute top-0 end-0 m-2 bg-light text-dark">Lumière</span>
                                </div>

                                <div class="card-body p-3">
                                    <h6 id="prev-nom" class="fw-bold mb-3">Nom du Guerrier</h6>

                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="stat-label">Puissance</span>
                                            <span id="prev-puiss-val" style="font-size: 0.75rem;" class="fw-bold text-primary">0 pts</span>
                                        </div>
                                        <div class="progress" style="height: 4px;">
                                            <div id="prev-puiss-bar" class="progress-bar bg-primary" style="width: 0%"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="stat-label">Santé</span>
                                            <span id="prev-sante-val" style="font-size: 0.75rem;" class="fw-bold text-danger">0 PV</span>
                                        </div>
                                        <div class="progress" style="height: 4px;">
                                            <div id="prev-sante-bar" class="progress-bar bg-danger" style="width: 0%"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="stat-label">Magie</span>
                                            <span id="prev-magie-val" style="font-size: 0.75rem;" class="fw-bold text-success">0 PM</span>
                                        </div>
                                        <div class="progress" style="height: 4px;">
                                            <div id="prev-magie-bar" class="progress-bar bg-success" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- la vérification des formulaires avec js -->
<script>
    (() => {
        'use strict'

        // On récupère tous les formulaires auxquels on veut appliquer ce style
        const forms = document.querySelectorAll('.needs-validation')
        // on sélectionne tout les inputs radio des images
        const radioImages = document.querySelectorAll("input[name='image']");
        const errorMsg = document.getElementById('image-error');

        // 1. CACHER L'ERREUR DÈS QU'ON CLIQUE SUR UNE IMAGE
        radioImages.forEach(radio => {
            radio.addEventListener('change', () => {
                // if (this.checked) {
                // console.log("salut");
                // Si une image est cochée, on cache le message d'erreur immédiatement
                errorMsg.style.setProperty('display', 'none', 'important');
                // }
            });
        });


        // On boucle sur chaque formulaire pour empêcher l'envoi s'il y a une erreur
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                // On vérifie si une image est cochée
                const isImageSelected = document.querySelector('input[name="image"]:checked');

                if (!form.checkValidity() || !isImageSelected) {
                    // Si aucune image n'est cochée, on montre notre message d'erreur
                        event.preventDefault();
                        event.stopPropagation();
                        if (!isImageSelected) {
                        // console.log("je suis dans le if");
                        errorMsg.style.setProperty('display', 'block', 'important');
                    } else {
                        errorMsg.style.setProperty('display', 'none', 'important');
                    }
                }

                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sélection des inputs
        const inputNom = document.querySelector('input[name="name"]');
        const inputPuiss = document.querySelector('input[name="power"]');
        const inputSante = document.querySelector('input[name="health"]');
        const inputMagie = document.querySelector('input[name="magie"]');
        // Sélectionne tous les boutons radio d'images
        const radioImages = document.querySelectorAll('input[name="image"]');
        const prevImg = document.getElementById('prev-img');
        const radioSides = document.querySelectorAll('input[name="side"]');

        // Fonction de mise à jour
        function updatePreview() {
            // Nom
            document.getElementById('prev-nom').innerText = inputNom.value || "Nom du Guerrier";

            // Stats & Progress Bars (Base 900)
            const p = inputPuiss.value || 0;
            document.getElementById('prev-puiss-val').innerText = p + " pts";
            document.getElementById('prev-puiss-bar').style.width = (p / 900 * 100) + "%";

            const s = inputSante.value || 0;
            document.getElementById('prev-sante-val').innerText = s + " PV";
            document.getElementById('prev-sante-bar').style.width = (s / 900 * 100) + "%";

            const m = inputMagie.value || 0;
            document.getElementById('prev-magie-val').innerText = m + " PM";
            document.getElementById('prev-magie-bar').style.width = (m / 900 * 100) + "%";
        }

        // Écouteurs d'événements
        [inputNom, inputPuiss, inputSante, inputMagie].forEach(el => {
            el.addEventListener('input', updatePreview);
        });

        // Image
        radioImages.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    // On met à jour l'image de la carte à droite
                    prevImg.src = "assets/images/personnages/" + this.value;
                }
            });
        });

        // Gestion des badges (Camps)
        radioSides.forEach(radio => {
            radio.addEventListener('change', function() {
                const badge = document.getElementById('prev-badge');
                // On vérifie le texte du label associé ou la value
                if (this.nextElementSibling.innerText.toLowerCase().includes('dark')) {
                    badge.className = "badge position-absolute top-0 end-0 m-2 bg-dark";
                    badge.innerText = "Ombre";
                } else {
                    badge.className = "badge position-absolute top-0 end-0 m-2 bg-light text-dark";
                    badge.innerText = "Lumière";
                }
            });
        });
    });
</script>