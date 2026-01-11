<?php 
require_once "pdoModel.php";
function getAllSide(){
    $sql="SELECT * from side";
    $stmt=setPdo()->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    return $data;
}
?>