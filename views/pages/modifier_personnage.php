 <!-- pour recupérer toutes les images qui se trouve dans le dossiers des images -->
 <?php
    $dir = "assets/images/personnages/";
    $available_images = glob($dir . "{*.png,*.jpg,*.jpeg,*.webp}", GLOB_BRACE);
    ?>

 <div class="container py-5">
     <div class="row justify-content-center">
         <div class="col-md-10 col-lg-8">

             <div class="card border-0 shadow-sm">
                 <div class="card-body p-4">
                     <h2 class="h3 mb-4 fw-bold text-center">Éditer le Profil de <span class="text-primary fw-light"><?= htmlspecialchars($personnage['nom']) ?></span></h2>

                     <form action="modifierPersonnage" method="POST" class="needs-validation" novalidate>
                         <input type="hidden" name="id" value="<?= $personnage['id'] ?>">
                         <div class="row">
                             <div class="col-md-4 text-center mb-4">
                                 <label class="form-label fw-medium d-block text-secondary">Apparence actuelle</label>
                                 <div class="mb-3">
                                     <img src="assets/images/personnages/<?= $personnage['image'] ?>"
                                         class="img-thumbnail rounded-3 shadow-sm w-100"
                                         style="height: 250px; object-fit: cover;"
                                         id="main-preview"
                                         alt="Image guerrier">
                                 </div>
                             </div>

                             <div class="col-md-8">
                                 <div class="row g-3">
                                     <div class="col-12">
                                         <label class="form-label fw-medium text-secondary">Nom du combattant</label>
                                         <input type="text" name="name" class="form-control
                                          <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                                          value="<?= htmlspecialchars($old['name'] ?? $personnage['nom']) ?>" required>
                                         <div class="invalid-feedback"><?= $errors['name'] ?? "Le Nom est requis" ?></div>
                                     </div>

                                     <div class="col-12">
                                         <label class="form-label fw-medium text-secondary">Côté / side</label>
                                         <select name="side" class="form-select 
                                             <?= isset($errors['side']) ? 'is-invalid' : '' ?>" required>
                                             <?php $side = $old['side'] ?? $personnage['side']; ?>
                                             <option value="dark" <?= $side === 'dark' ? 'selected' : '' ?>>Ombre</option>
                                             <option value="light" <?= $side === 'light' ? 'selected' : '' ?>>Lumière</option>
                                         </select>
                                         <div class="invalid-feedback"><?= $errors['side'] ?? "Veuillez choisir un camp" ?></div>
                                     </div>

                                     <div class="col-4">
                                         <label class="form-label fw-medium text-secondary">Puissance</label>
                                         <input type="number" name="power" class="form-control
                                          <?= $errors['side'] ?? "Veuillez choisir un camp" ?>"
                                             value="<?= $old['power'] ?? $personnage['puiss'] ?>" required>
                                         <div class="invalid-feedback"><?= $errors['power'] ?? "La puissance est requise" ?></div>
                                     </div>
                                     <div class="col-4">
                                         <label class="form-label fw-medium text-secondary">Sante</label>
                                         <input type="number" name="sante" class="form-control 
                                          <?= isset($errors['sante']) ? 'is-invalid' : '' ?>"
                                             value="<?= $old['sante'] ?? $personnage['sante'] ?>" required>
                                         <div class="invalid-feedback"><?= $errors['sante'] ?? "Santé requise" ?></div>
                                     </div>
                                     <div class="col-4">
                                         <label class="form-label fw-medium text-secondary">Magie</label>
                                         <input type="number" name="magie" class="form-control 
                                         <?= isset($errors['magie']) ? 'is-invalid' : '' ?>"
                                             value="<?= $old['magie'] ?? $personnage['magie'] ?>" required>
                                         <div class="invalid-feedback"><?= $errors['magie'] ?? "Magie requise" ?></div>
                                     </div>
                                     <!-- les images disponibles a sélectionner pour être modifier-->
                                     <div class="col-12 mt-4">
                                         <label class="form-label fw-medium text-secondary border-top pt-3 d-block">Choisir une nouvelle apparence (Optionnel)</label>
                                         <div class="d-flex flex-wrap gap-2 mt-2 p-2 bg-light rounded-3 shadow-sm overflow-auto" style="max-height: 160px;">
                                             <?php foreach ($available_images as $img) : $file_name = basename($img); ?>
                                                 <div class="image-option">
                                                     <input type="radio" name="image" value="<?= $file_name ?>" id="img_<?= $file_name ?>" class="btn-check" <?= $personnage['image'] == $file_name ? 'checked' : '' ?>>
                                                     <label class="btn btn-outline-primary p-1 rounded-2" for="img_<?= $file_name ?>">
                                                         <img src="assets/images/personnages/<?= $file_name ?>" class="rounded-1" style="width: 50px; height: 50px; object-fit: cover;">
                                                     </label>
                                                 </div>
                                             <?php endforeach; ?>
                                         </div>
                                     </div>
                                     <div class="col-12 mt-4 mb-2">
                                         <div class="d-flex gap-2 justify-content-end">
                                             <a href="affichage" class="btn btn-outline-secondary fw-light px-4">Annuler</a>
                                             <button type="submit" class="btn btn-primary px-5" name="btn_final_update">Mettre à jour le profil</button>
                                         </div>
                                     </div>
                                 </div>

                             </div>
                         </div>
                     </form>
                 </div>
             </div>

         </div>
     </div>
 </div>
 
 <script>
     (() => {
         'use strict'

         // 1. Activation de la validation Bootstrap
         const form = document.querySelector('.needs-validation');
         form.addEventListener('submit', event => {
             // Si un champ 'required' est vide ou mal rempli
             if (!form.checkValidity()) {
                 event.preventDefault() // Empêche l'envoi vers le PHP
                 event.stopPropagation()
             }

             form.classList.add('was-validated')
         }, false)

     })()
 </script>
 <!-- script pour remplacer l'image du personnage par l'image qui à été sélectionner -->
 <script>
     document.querySelectorAll('input[name="image"]').forEach(input => {
         input.addEventListener('change', function() {
             const mainImg = document.getElementById('main-preview');
             mainImg.src = 'assets/images/personnages/' + this.value;
         });
     });
 </script>