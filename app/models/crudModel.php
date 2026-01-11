<?php
require_once "pdoModel.php";
function insertPersoIntoDb($cleanData)
{
    $sql = "INSERT INTO personnage (nom,image,sante,magie,puiss,side) VALUES (:nom,:image,:sante,:magie,:puiss,:side)";
    $stmt = setPdo()->prepare($sql);
    $stmt->bindParam(":nom", $cleanData['name'], PDO::PARAM_STR);
    $stmt->bindParam(":image", $cleanData['image'], PDO::PARAM_STR);
    $stmt->bindParam(":sante", $cleanData['health'], PDO::PARAM_INT);
    $stmt->bindParam(":magie", $cleanData['magie'], PDO::PARAM_INT);
    $stmt->bindParam(":puiss", $cleanData['power'], PDO::PARAM_INT);
    $stmt->bindParam(":side", $cleanData['side'], PDO::PARAM_STR);
    $stmt->execute();
    $stmt->closeCursor();
    return true;
}

function deletePersonnageFromDb($id){
 $sql="DELETE FROM personnage WHERE id=:id";
 $stmt = setPdo()->prepare($sql);
 // On lie l'ID et on exécute
 $success= $stmt->execute(['id' => $id]);
 $stmt->closeCursor();
 return $success;
}

function modifierPersonnageFromDB($data):bool{
 // On prépare la requête (Dynamique pour l'image)
    $sql = "UPDATE personnage SET 
            nom = :name, 
            puiss = :power, 
            sante = :sante, 
            magie = :magie, 
            side = :side";

    // On prépare les valeurs
    $params = [
        ':name'  => $data['name'],
        ':power' => $data['power'],
        ':sante' => $data['sante'],
        ':magie' => $data['magie'],
        ':side'  => $data['side'],
        ':id'    => $data['id']
    ];

    // Si l'image est là, on l'ajoute
    if (isset($data['image'])) {
        $sql .= ", image = :image";
        $params[':image'] = $data['image'];
    }

    $sql .= " WHERE id = :id";

    // Exécution directe et sécurisée
    $stmt = setPdo()->prepare($sql);
    $result=$stmt->execute($params);
    $stmt->closeCursor();
    return $result ;
}