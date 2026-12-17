<?php

// Réglages MySQL. Si ton ordinateur utilise d'autres identifiants, crée un fichier
// config.local.php (non envoyé sur Git) qui redéfinit ces variables.
$serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "root";
$base_de_donnees = "observatoire";

if (file_exists(__DIR__ . "/config.local.php")) {
    require __DIR__ . "/config.local.php";
}

// Gérer les erreurs nous-mêmes, sans exceptions (objets)
mysqli_report(MYSQLI_REPORT_OFF);

// install.php se connecte sans base, car elle n'existe pas encore
$base_choisie = defined("SANS_BASE") ? "" : $base_de_donnees;

$connexion = @mysqli_connect($serveur, $utilisateur, $mot_de_passe, $base_choisie);

// XAMPP / WAMP : le mot de passe de root est souvent vide
if (!$connexion && $mot_de_passe === "root") {
    $connexion = @mysqli_connect($serveur, $utilisateur, "", $base_choisie);
}

if (!$connexion) {
    error_log("MySQL : " . mysqli_connect_error());
    die("Connexion à la base impossible. Vérifie que MySQL est démarré, puis ouvre install.php.");
}

mysqli_set_charset($connexion, "utf8mb4");
