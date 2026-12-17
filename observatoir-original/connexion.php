
<?php

$serveur = "localhost";  //Adresse du serveur MySQL
$utilisateur = "root";  //Identifiant MySQL
$mot_de_passe = "root"; //Mot de passe MySQL
$base_de_donnees = "observatoire"; //Nom de notre base

// Connexion à MySQL
$connexion = mysqli_connect( // établit la connexion
    $serveur,
    $utilisateur,
    $mot_de_passe,
    $base_de_donnees
);

// Vérifier la connexion
if (!$connexion) { //vérifie si elle a échoué
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

// Encodage des caractères
mysqli_set_charset($connexion, "utf8mb4"); //permet de gérer correctement les accents et caractères spéciaux

?>
