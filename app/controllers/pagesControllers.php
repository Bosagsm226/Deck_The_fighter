<?php
require_once "C:\wamp64\www\php\Perso\MVC\app\models\sideModel.php";
require_once "C:\wamp64\www\php\Perso\MVC\app\models\personnageModel.php";
require_once "utilities.php";
function acceuilPage()
{
    $sides = getAllSide();
    $totalFighters = totalFighters();
    $totalDarkFighters = totalDarkFighters();
    $totalLightFighters = totalLightFighters();
    $data_page = [
        "description" => 'page d\'accueil du site ',
        "title" => 'page d\'accueil',
        "view" => '../views/pages/acceuil.php',
        "layout" => '../views/components/layout.php',
        'sides' => $sides,
        'totalFighters' => $totalFighters,
        'totalDarkFighters' => $totalDarkFighters,
        'totalLightFighters' => $totalLightFighters
    ];
    drawPage($data_page);
}

function ajoutPage(){
    $sides = getAllSide();
     $data_page = [
        "description" => 'page d\'ajout d\'un personnage ',
        "title" => 'page d\'ajout de personnage',
        "view" => '../views/pages/ajout.php',
        'sides' => $sides,
        "layout" => '../views/components/layout.php'
    ];
    drawPage($data_page);

}

function affichageTotalPage()
{
    $sides = getAllSide();
    $totalFighters = totalFighters();
    $personnages = getAllPersonnage();

    $data_page = [
        "description" => 'page d\'affichage des fighters  ',
        "title" => 'page d\'affichage',
        "view" => '../views/pages/affichage.php',
        "layout" => '../views/components/layout.php',
        'sides' => $sides,
        'totalFighters' => $totalFighters,
        "personnages" => $personnages
    ];
    drawPage($data_page);
}

function affichageDarkPage()
{
    $totalDarkFighters = totalDarkFighters();
    $personnages = getDarkPersonnage();

    $data_page = [
        "description" => 'page d\'affichage des menbres de l\'ombre  ',
        "title" => 'page d\'affichage de l\'ombre',
        "view" => '../views/pages/affichage_ombre.php',
        "layout" => '../views/components/layout.php',
        'totalDarkFighters' => $totalDarkFighters,
        "personnages" => $personnages
    ];
    drawPage($data_page);
}
function affichageLightPage(){
    $totalLightFighters = totalLightFighters();
    $personnages = getLightPersonnage();

    $data_page = [
        "description" => 'page d\'affichage des menbres de l\'umière  ',
        "title" => 'page d\'affichage de lumière',
        "view" => '../views/pages/affichage_lumiere.php',
        "layout" => '../views/components/layout.php',
        'totalLightFighters' => $totalLightFighters,
        "personnages" => $personnages
    ];
    drawPage($data_page);
}

function connexionPage()
{

    $data_page = [
        "description" => 'page de connexion au site ',
        "title" => 'page de connexion',
        "view" => '../views/pages/connexion.php',
        "layout" => '../views/components/layout.php'
    ];

    drawPage($data_page);
}
