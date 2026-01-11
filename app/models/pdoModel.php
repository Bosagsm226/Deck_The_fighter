<?php 
function setPdo(){
    static $pdo;
    if($pdo===null){
        $pdo= new PDO("mysql:host=localhost; dbname=php_mvc","root","");
        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}
?>