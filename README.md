# ⚔️ Fight Arena MVC

> **Maîtrisez vos Combattants : Gérez votre propre deck, organisez les rangs de la Lumière et de l'Ombre, et lancez des combats explosifs.**

Ce projet est une application web développée en **PHP** suivant l'architecture **MVC (Modèle-Vue-Contrôleur)**. Il permet de gérer des personnages (combattants), de les classer par faction (Ombre ou Lumière) et de simuler des affrontements dans une arène.

---

## 📋 Description détaillée

**Fight Arena MVC** est une application CRUD (Create, Read, Update, Delete) gamifiée. Elle a pour but de démontrer la mise en place d'une architecture MVC personnalisée sans l'utilisation de frameworks lourds.

L'application permet à l'utilisateur de :
-   Créer des combattants avec des attributs spécifiques (Points de vie, Force, Faction).
-   Visualiser l'ensemble des combattants ou les filtrer par camp (Ombre vs Lumière).
-   Modifier ou supprimer des combattants existants.
-   Faire combattre deux personnages dans une arène dédiée.
-   Consulter des statistiques en temps réel sur le tableau de bord.

Ce projet s'adresse aux étudiants ou développeurs souhaitant comprendre le fonctionnement interne d'un routeur et d'une structure MVC en PHP natif.

---

## 📸 Captures d'écran

| Tableau de Bord | Arène de Combat |
|:---:|:---:|
| ![Tableau de Bord](public/assets/screenshots/acceuil.png) | ![Arène](public/assets/screenshots/arene.png) |
| *Vue d'ensemble et statistiques* | *Interface de combat* |



| Affichage des personnages | Affichage des  personnages de l'ombre| Affichage des  personnages de la lumière|
|:---:|:---:|:---:|
| ![Affichage des personnages](public/assets/screenshots/affichage.png) | ![Affichage des  personnages de l'ombre](public/assets/screenshots/affichageOmbre.png) | ![Affichage des  personnages de la lumière](public/assets/screenshots/affichageLumiere.png) |
| *page d'affichage de tout les combattants* | *page d' affichage des combattants de l'ombre* | *page d' affichage des combattants de la lumière* |


| Création de Personnage | Victoire ! |
|:---:|:---:|
| ![Formulaire Ajout](public/assets/screenshots/ajout.png) | ![Ecran Victoire](public/assets/screenshots/victoire.png) |
| *Ajout d'un nouveau combattant* | *Résultat d'un combat* |

| modification de personnage | suppression de personnage |
|:---:|:---:|
| ![pade de modification](public/assets/screenshots/modification.png) | ![page de suppression](public/assets/screenshots/suppression.png) |
| *Modification de personnage* | *suppression de personnage* |


> *Note : Les images ci-dessus sont des exemples. Veuillez ajouter vos propres captures d'écran dans le dossier `assets/screenshots/`.*

---

## 🚀 Installation et Prérequis

### Prérequis
-   **Serveur Web** : Apache ou Nginx (ex: WAMP, XAMPP, MAMP).
-   **PHP** : Version 7.4 ou supérieure.
-   **MySQL** : Pour la base de données.
-   **Composer** (Optionnel, si des dépendances futures sont ajoutées).

### Installation

1.  **Cloner le projet**
    ```bash
    git clone https://github.com/votre-utilisateur/fight-arena-mvc.git
    cd fight-arena-mvc
    ```

2.  **Configuration de la Base de Données**
    -   Accédez à votre outil de gestion de base de données (ex: PhpMyAdmin).
    -   Créez une nouvelle base de données nommée `php_mvc` (ou adaptez le nom dans `app/models/pdoModel.php`).
    -   Importez le fichier SQL fourni pour créer les tables :
        -   Fichier : `config/php_mvc.sql`

3.  **Lancer le projet**
    -   Déplacez le dossier du projet dans le répertoire racine de votre serveur web (ex: `www` pour Wamp ou `htdocs` pour Xampp).
    -   Accédez à l'URL : `http://localhost/fight-arena-mvc/public/`

---

## 🎮 Usage

1.  **Tableau de bord** : À l'arrivée, vous voyez les statistiques des camps (Ombre vs Lumière).
2.  **Gestion** : Utilisez le menu de navigation pour "Afficher" la liste des combattants.
3.  **Création** : Cliquez sur "Ajout" pour créer un nouveau combattant. Choisissez son camp, ses PV et sa force.
4.  **Combat** : Rendez-vous dans l'onglet "Arène". Sélectionnez deux combattants et lancez le duel !
5.  **Résultat** : Découvrez le vainqueur et les détails du combat.

---

## ✨ Fonctionnalités

-   **Architecture MVC** : Séparation claire entre la logique (Contrôleurs), les données (Modèles) et l'affichage (Vues).
-   **Routing Personnalisé** : Gestion des URL via `public/index.php`.
-   **CRUD Complet** : Ajout, modification, suppression et affichage des personnages.
-   **Système de Factions** : Gestion des camps "Ombre" et "Lumière".
-   **Statistiques** : Comptage dynamique des combattants par camp.
-   **Interface Responsive** : Design moderne utilisant Bootstrap 5.

---

## 🛠 Technologies utilisées

-   **Langage Backend** : PHP 7+ (Natif)
-   **Base de Données** : MySQL (PDO)
-   **Frontend** : HTML5, CSS3, JavaScript
-   **Framework CSS** : Bootstrap 5
-   **Icônes** : FontAwesome

---

## 🤝 Contribuer

Les contributions sont les bienvenues !
1.  Forkez le projet.
2.  Créez votre branche de fonctionnalité (`git checkout -b feature/AmazingFeature`).
3.  Commitez vos changements (`git commit -m 'Add some AmazingFeature'`).
4.  Pushez sur la branche (`git push origin feature/AmazingFeature`).
5.  Ouvrez une Pull Request.

---

## 📝 Licence

Distribué sous la licence MIT. Voir `LICENSE` pour plus d'informations.

---

## 📌 Notes

Ce projet est une application de démonstration académique.
-   L'architecture MVC est faite "maison" pour des besoins pédagogiques.
-   Assurez-vous que l'URL rewriting est activé sur votre serveur Apache (.htaccess inclus dans `public/`).

---
*Réalisé avec ❤️ par [Votre Nom/Pseudo]*
