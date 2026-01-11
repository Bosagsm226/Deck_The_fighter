<?php 
require_once "pdoModel.php";
function getAllPersonnage(){
    $sql="SELECT * from personnage";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $datas;
}
function getOnePersonnage($id){
    $sql="SELECT * from personnage WHERE id=:id";
    $stmt=setPdo()->prepare($sql);
    $stmt->bindParam(":id",$id,PDO::PARAM_INT);
    $stmt->execute();
    $perso = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $perso;
}
function getdarkPersonnage(){
    $sql="SELECT * from personnage where side='dark'";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $datas;
}

function getLightPersonnage(){
    $sql="SELECT * from personnage where side='light'";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $datas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $datas;
}
function totalFighters(){
    $sql="SELECT count(*) as totalFighters from personnage";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $totalFighters = $stmt->fetchColumn();
    $stmt->closeCursor();
    return $totalFighters;
}
function totalDarkFighters(){
    $sql="SELECT count(*) as totalFighters from personnage where side ='dark'";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $totalFighters = $stmt->fetchColumn();
    $stmt->closeCursor();
    return $totalFighters;
}
function totalLightFighters(){
    $sql="SELECT count(*) as totalFighters from personnage where side ='light'";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $totalFighters = $stmt->fetchColumn();
    $stmt->closeCursor();
    return $totalFighters;
}
?>