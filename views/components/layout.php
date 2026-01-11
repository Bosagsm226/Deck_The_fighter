<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="<?= $description ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <?php if ($title == "page d'affichage" || $title == 'page d\'affichage de l\'ombre' || $title == 'page d\'affichage de lumière' || $title == 'page d\'ajout de personnage') { ?>
        <link rel="stylesheet" href="assets/css/card.css">
    <?php } ?>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if ($title == 'Resultat du Combat') { ?>
        <link rel="stylesheet" href="assets/css/resultat_combat.css">
    <?php } else if ($title == 'Arene de Combat') { ?>
        <link rel="stylesheet" href="assets/css/arene.css">
    <?php } ?>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <?php require_once "nav.php"; ?>

            <main class="col-md-9 ms-sm-auto  col-lg-10 main-content">

                <div class="header-title d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold"><?= $title ?> </h2>
                    <span class="badge bg-dark">Admin Panel</span>
                </div>

                <div class="content-body">
                    <?= $content ?>
                </div>
            </main>
        </div>
        <?php require_once "footer.php"; ?>
    </div>


    <!-- script pour le modal de suppression des card-->
    <script>

    </script>
</body>

</html>