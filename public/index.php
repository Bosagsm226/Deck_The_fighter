<?php
require_once "../app/controllers/pagesControllers.php";
require_once "../app/controllers/utilities.php";
require_once "../app/controllers/crudControllers.php";
require_once "../app/controllers/areneControllers.php";
if (empty($_GET['url'])) {
    $page = 'acceuil';
} else {
    // explode permet de recupérer les élements de l'url séparer par le / et les stockes individuellement dans un tableau 
    /* et filter_var supprime tous les caractères qui n'ont
     rien à faire dans une URL (comme les accents, les espaces mal placés ou les balises HTML).*/

    $path = explode("/", filter_var($_GET['url'], FILTER_SANITIZE_URL));
    $page = $path[0];
}

try {
    switch ($page) {
        case 'acceuil':
            acceuilPage();
            break;
        case 'arene_combat':
            arene();
            break;
        case 'resultat_combat':
            resultatCombat();
            break;
        case 'connexion':
            connexionPage();
            break;
        case 'ajout':
            ajoutPage();
            break;
        case 'affichage':
            affichageTotalPage();
            break;
        case 'createPersonnage':
            storeFighter($_POST);
            break;
        case 'deletePersonnage':
            // On récupère l'ID ici
            $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
            deletePersonnage($id);
            break;
        case 'modifierPersonnage':
            // showArray($_POST);
            // $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);  
            modifierPersonnage();
            break;
        case 'affichage_ombre':
            affichageDarkPage();
            break;
        case 'affichage_lumiere':
            affichageLightPage();
            break;

        default:
            throw new Exception(" Page introuvable !! ");
            break;
    }
} catch (Exception $e) {
    // On définit un style minimaliste pour que ce ne soit pas "merdique"
    echo "
    <div style='font-family: sans-serif; text-align: center; padding: 50px; color: #333;'>
        <div style='max-width: 500px; margin: 0 auto; border: 1px solid #ffcccc; background: #fff5f5; padding: 20px; border-radius: 10px;'>
            <h1 style='color: #d9534f; margin-bottom: 10px;'>⚠️ Erreur Système</h1>
            <p style='font-size: 16px; line-height: 1.5;'>Une erreur critique est survenue lors du chargement de l'application.</p>
            <div style='background: #eee; padding: 10px; border-radius: 5px; font-family: monospace; font-size: 13px; margin: 20px 0;'>
                " . htmlspecialchars($e->getMessage()) . "
            </div>
            <a href='index.php' style='display: inline-block; padding: 10px 20px; background: #5bc0de; color: white; text-decoration: none; border-radius: 5px;'>Retourner à l'accueil</a>
        </div>
    </div>";
    exit; // On arrête le script ici
}
