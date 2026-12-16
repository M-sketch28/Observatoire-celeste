
<?php

session_start();

// Détruire la session de l'utilisateur
session_destroy();

// Retourner à la page de connexion
header("Location: connexion_utilisateur.php");
exit();

?>
