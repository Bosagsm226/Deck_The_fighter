<?php
// require_once "C:\wamp64\www\php\Perso\MVC\app\models\sideModel.php";
require_once "C:\wamp64\www\php\Perso\MVC\app\models\personnageModel.php";
require_once "utilities.php";
function  arene()
{
    $personnages = getAllPersonnage();
    $data_page = [
        "description" => 'page de combat des perso ',
        "title" => 'Arene de Combat',
        "view" => '../views/pages/arene.php',
        "layout" => '../views/components/layout.php',
        "personnages" => $personnages
    ];
    drawPage($data_page);
}


function logiqueVainqueur()
{
    session_start();

    if (isset($_POST['lancer'])) {
        $p1_brut = $_POST['id_p1'] ?? 0;
        $p2_brut = $_POST['id_p2'] ?? 0;
        $p1_id = filter_var($p1_brut, FILTER_VALIDATE_INT);
        $p2_id = filter_var($p2_brut, FILTER_VALIDATE_INT);
        // Si l'un des deux IDs est vide
        if (empty($p1_id) || empty($p2_id)) {
            $_SESSION['error_fight'] = "⚠️ Impossible de combattre seul ! Choisis deux guerriers.";
            header("Location: arene_combat");
            exit;
        }
        $p1 = getOnePersonnage($p1_id);
        $p2 = getOnePersonnage($p2_id);

        // --- CONFIGURATION INITIALE ---
        $pv1 = (int)$p1['sante'];
        $pv2 = (int)$p2['sante'];
        $logs = [];
        $tour = 1;
        $resultat = [];

        // --- DÉTERMINATION DE L'INITIATIVE ---
        // Le plus rapide (plus de magie) attaque en premier
        if ($p1['magie'] >= $p2['magie']) {
            $attaquant = &$p1;
            $pv_att = &$pv1;
            $defenseur = &$p2;
            $pv_def = &$pv2;
        } else {
            $attaquant = &$p2;
            $pv_att = &$pv2;
            $defenseur = &$p1;
            $pv_def = &$pv1;
        }

        // --- BOUCLE DE COMBAT ---
        while ($pv1 > 0 && $pv2 > 0 && $tour <= 30) {

          // 900 / 40 = 22.5% de chance max. C'est beaucoup plus réaliste !
            $chanceEsquive = $defenseur['magie'] / 40;
            // Sécurité supplémentaire : on s'assure que ça ne dépasse jamais 25%
            if ($chanceEsquive > 25) {
                $chanceEsquive = 25;
            }

            if (rand(1, 100) <= $chanceEsquive) {
                $logs[] = [
                    'tour' => $tour,
                    'msg' => "💨 <strong>{$defenseur['nom']}</strong> a esquivé l'attaque de {$attaquant['nom']} !",
                    'type' => 'miss'
                ];
            } else {
                // 2. Calcul des Dégâts
                // Base : Puissance / 5
                // Défense virtuelle : Santé Max / 20
                $baseDegats = ($attaquant['puiss'] / 5) * (rand(85, 115) / 100);
                $defenseVirtuelle = $defenseur['sante'] / 20;

                $degatsFinaux = round(max(10, $baseDegats - $defenseVirtuelle));
                $pv_def -= $degatsFinaux;

                $logs[] = [
                    'tour' => $tour,
                    'msg' => "⚔️ <strong>{$attaquant['nom']}</strong> frappe {$defenseur['nom']} : <span class='text-danger'>-{$degatsFinaux} PV</span>",
                    'type' => 'hit'
                ];
            }

            if ($pv_def <= 0) break;

            // 3. Changement de rôle pour le tour suivant
            // On inverse l'attaquant et le défenseur
            $tempAtt = &$attaquant;
            $tempPvAtt = &$pv_att;
            $attaquant = &$defenseur;
            $pv_att = &$pv_def;
            $defenseur = &$tempAtt;
            $pv_def = &$tempPvAtt;

            $tour++;
        }

        $winner = ($pv1 > 0) ? $p1 : $p2;

        $resultat['logs'] = $logs;
        $resultat['winner'] = $winner;
        return $resultat;
    } else {
        // Cas où l'utilisateur tente d'accéder au fichier directement par l'URL
        $_SESSION['error_fight'] = "Accès refusé : vous devez lancer le combat depuis l'arène.";
        header("Location: arene_combat");
        exit;
    }
}
function  resultatCombat()
{
    $resultat = logiqueVainqueur();
    $winner = $resultat['winner'];
    $logs = $resultat['logs'];

    $data_page = [
        "description" => 'page de resultat du combat ',
        "title" => 'Resultat du Combat',
        "view" => '../views/pages/resultat_combat.php',
        "layout" => '../views/components/layout.php',
        "winner" => $winner,
        "logs" => $logs
    ];
    drawPage($data_page);
}
