<?php session_start();
if (isset($_SESSION['error_fight'])): ?>
    <div class="container mt-3">
        <div class="alert alert-warning alert-dismissible fade show border-start border-4 border-warning shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= $_SESSION['error_fight']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['error_fight']); // On efface le message après l'affichage 
    ?>
<?php endif; ?>
<div class="container-fluid py-4 bg-light min-vh-100">
    <section class="battle-zone py-5 shadow-inner" style="background-color: #f8f9fa; border-top: 2px solid #dee2e6;">
        <h3 class="text-center my-5 text-bg-danger">sélectionnez les combattants dans la liste en bas </h3>
        <div class="container">
            <form action="resultat_combat" method="POST">
                <div class="row align-items-center">

                    <div class="col-md-5">
                        <div class="battle-slot" id="slot-1">
                            <div id="preview-p1" class="slot-content">
                                <div class="placeholder-text">Joueur 1</div>
                            </div>
                            <input type="hidden" name="id_p1" id="input-p1" required>
                        </div>
                    </div>

                    <div class="col-md-2 text-center my-4 my-md-0">
                        <div class="vs-circle">
                            <span class="vs-text">VS</span>
                        </div>
                        <button type="submit" name="lancer" class="btn btn-danger btn-lg mt-4 fw-bold px-5 shadow-sm btn-fight">
                            LANCER
                        </button>
                    </div>

                    <div class="col-md-5">
                        <div class="battle-slot" id="slot-2">
                            <div id="preview-p2" class="slot-content">
                                <div class="placeholder-text">Joueur 2</div>
                            </div>
                            <input type="hidden" name="id_p2" id="input-p2" required>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>

    <section class="selection-area mb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                <h3 class="fw-bold text-uppercase m-0" style="letter-spacing: 2px;">Vos Champions</h3>
                <span class="badge bg-dark">Cliquez pour envoyer au combat</span>
            </div>

            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4 scroll-container">
                <?php foreach ($personnages as $personnage): ?>
                    <div class="col" onclick="choisirCombattant(this)" style="cursor: pointer;">
                        <?php include '../views/components/arena_card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</div>
<script>
    let currentTurn = 1;

    function choisirCombattant(element) {
        const card = element.querySelector('.select-fighter-card');
        const id = card.getAttribute('data-id');

        // On clone le contenu pour l'arène
        const visualClone = card.cloneNode(true);

        // On ajuste le clone pour qu'il soit plus grand dans l'arène
        visualClone.style.transform = "scale(1.2)";
        visualClone.querySelector('img').style.height = "200px"; // On agrandit l'image

        const preview = document.getElementById('preview-p' + currentTurn);
        const input = document.getElementById('input-p' + currentTurn);
        const slot = document.getElementById('slot-' + currentTurn);

        // Animation d'entrée
        preview.style.opacity = '0';
        setTimeout(() => {
            preview.innerHTML = '';
            preview.appendChild(visualClone);
            preview.style.opacity = '1';
            input.value = id;

            // Feedback visuel sur le slot sélectionné
            slot.style.border = "2px solid #ff4b2b";
            slot.style.boxShadow = "0 0 20px rgba(255, 75, 43, 0.2)";

            currentTurn = (currentTurn === 1) ? 2 : 1;
        }, 200);
    }
</script>


<!--script pour verifier que des personnages on bien éte sélectionnez -->
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const p1 = document.getElementById('input-p1').value;
        const p2 = document.getElementById('input-p2').value;

        if (!p1 || !p2) {
            e.preventDefault(); // Annule l'envoi du formulaire

            // // Optionnel : Une petite alerte stylée
            // alert("Attention ! Il manque un combattant dans l'arène.");

            // Ou mieux, on fait clignoter les slots vides en rouge
            if (!p1) document.getElementById('slot-1').style.borderColor = 'red';
            if (!p2) document.getElementById('slot-2').style.borderColor = 'red';
        }
    });
</script>