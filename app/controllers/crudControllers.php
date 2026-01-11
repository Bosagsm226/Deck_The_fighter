<?php
require_once "C:\wamp64\www\php\Perso\MVC\app\models\crudModel.php";
require_once "C:\wamp64\www\php\Perso\MVC\app\models\personnageModel.php";
function storeFighter($postData)
{
    // 1. Définition des règles (Ta source de vérité) [cite: 2025-12-28]
    $rules = [
        'name'   => ['type' => 'string', 'min' => 3,   'label' => 'Le nom'],
        'side'   => ['type' => 'string', 'min' => 3,   'label' => 'Le coté'],
        'power'  => ['type' => 'int',    'min' => 0,   'max' => 900, 'label' => 'La puissance'],
        'health' => ['type' => 'int',    'min' => 0,   'max' => 900, 'label' => 'La santé'],
        'magie'  => ['type' => 'int',    'min' => 0,   'max' => 900, 'label' => 'La magie'],
        'image'  => ['type' => 'string', 'label' => 'L\'avatar']
    ];

    $errors = [];
    $cleanData = [];

    // 2. Nettoyage et Validation (La police) [cite: 2026-01-03]
    foreach ($rules as $field => $constraints) {
        $value = $postData[$field] ?? null;

        if (is_null($value) || trim($value) === "") {
            $errors[] = $constraints['label'] . " est obligatoire.";
            continue;
        }

        if ($constraints['type'] === 'int') {
            $value = filter_var($value, FILTER_VALIDATE_INT);
            if ($value === false || $value < $constraints['min'] || $value > $constraints['max']) {
                $errors[] = $constraints['label'] . " doit être entre {$constraints['min']} et {$constraints['max']}.";
            }
        } else {
            // Protection XSS pour le texte [cite: 2026-01-03]
            $value = htmlspecialchars(trim($value));
        }

        $cleanData[$field] = $value;
    }
    session_start();
    // 3. Action finale
    if (empty($errors)) {
        // Si c'est propre, on appelle le MODEL pour l'insertion
        // C'est ici que tu appelles ta fonction SQL :
        $success = insertPersoIntoDb($cleanData);

        if ($success) {
            $_SESSION['success_ajout'] = " Votre nouveau guerrier a été créé avec succès et est prêt au combat.";
            header('Location: affichage');
            exit();
        } else {
            $errors[] = "Erreur lors de l'enregistrement en base de données.";
        }
    }

    // Si on arrive ici, c'est qu'il y a eu des erreurs

    $_SESSION['errors'] = $errors;
    header('Location: ajout');
    exit();
}

function deletePersonnage($id)
{
    // on lance la session pour stocker les message de succès 
    session_start();
    // 1. Sécurité : on vérifie que l'ID n'est pas vide ou faux
    if (!$id) {
        $_SESSION['invalid_id'] = " L'id est incorect .";
        header('Location: affichage');
        exit();
    }

    // 2. Appel du Model pour la suppression SQL
    // On passe l'ID à la fonction qui parle à la base de données
    $success = deletePersonnageFromDb($id);

    // 3. Gestion du résultat et redirection
    if ($success) {
        $_SESSION['success_delete'] = " Votre  guerrier a été supprimé avec succès  .";
        header('Location: affichage');
    } else {
        $_SESSION['error_delete'] = " La suppression n'a pas pu se faire  .";
        header('Location: affichage');
    }
    exit();
}


function modifierPersonnage(/*$id*/)
{

if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // 1. RÉCUPÉRATION DE L'ID DEPUIS LE POST
    // Qu'on vienne de la liste ou qu'on vienne de valider le formulaire, l'ID est là.
    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);

    if (!$id) {
        header('Location: affichage');
        exit();
    }

    // 2. TRAITEMENT DE LA MISE À JOUR
    // On ne rentre ici que si on a cliqué sur le bouton de validation finale
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_final_update'])) {
        
        $rules = [
            'name'  => ['required' => true, 'min' => 3, 'type' => 'string'],
            'power' => ['required' => true,  'min_val' => 0, 'max_val' => 900, 'type' => 'int'],
            'sante' => ['required' => true, 'min_val' => 1, 'max_val' => 900, 'type' => 'int'],
            'magie' => ['required' => true, 'min_val' => 0, 'max_val' => 900,'type' => 'int'],
            'side'  => ['required' => true, 'options' => ['light', 'dark'],  'type' => 'string'],
            'image' => ['type' => 'string']
        ];

        $errors = [];
        $cleanData = ['id' => $id];

        foreach ($rules as $fieldName => $constraints) {
            $value = isset($_POST[$fieldName]) ? trim($_POST[$fieldName]) : null;

            // --- Validation ---
            if (!empty($constraints['required']) && ($value === '' || $value === null)) {
                $errors[$fieldName] = "Ce champ est obligatoire.";
                continue;
            }
            // Vérification : Valeur numérique (min_val)
            if (isset($constraints['min_val']) && (int)$value < $constraints['min_val']) {
                $errors[$fieldName] = "La valeur doit être au moins {$constraints['min_val']}.";
            }
             //  Vérification : Options autorisées (pour le SELECT)
            if (isset($constraints['options']) && !in_array($value, $constraints['options'])) {
                $errors[$fieldName] = "Option invalide.";
            }
           // Vérification : Longueur de texte (min)
            if (isset($constraints['min']) && strlen($value) < $constraints['min']) {
                $errors[$fieldName] = "Trop court (min {$constraints['min']} caractères).";
            }
            // ... (Ajoute tes autres tests min, min_val ici comme avant) ...

            // --- Nettoyage ---
            // 6. STOCKAGE SI PAS D'ERREUR
            // Si après tous les tests, il n'y a pas d'erreur pour ce champ, on le nettoie et on le garde
            if (!isset($errors[$fieldName])) {
                if ($fieldName === 'image' && empty($value)) continue;
                $cleanData[$fieldName] = ($constraints['type'] === 'int') ? (int)$value : htmlspecialchars($value);
            }
        }

        if (empty($errors)) {
            if (modifierPersonnageFromDB($cleanData)) {
                $_SESSION['success'] = 'update_ok';
                header('Location: affichage');
                exit();
            }
        } else {
            $_SESSION['error_message'] = "Le formulaire contient des erreurs, veuillez les corriger.";
            // En mode 100% POST, on ne peut pas facilement rediriger vers soi-même 
            // sans perdre l'ID. On va donc laisser le script continuer pour 
            // réafficher le formulaire avec les erreurs.
        }
    }



    $personnage = getOnePersonnage($id);
    $data_page = [
        "description" => 'page de Modification des personnages  ',
        "title" => 'page de modifaction ',
        "view" => '../views/pages/modifier_personnage.php',
        "layout" => '../views/components/layout.php',
        "personnage" => $personnage,
        "errors"     => $errors ?? [], // On passe les erreurs directes du traitement
        "old"   =>$_POST
        
    ];
    drawPage($data_page);
}
