

<?php

// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: connexion_utilisateur.php");
    exit();
}

// Se connecter à la base de données
require_once "connexion.php";

// Récupérer toutes les connaissances et leur domaine
$requete = mysqli_query(
    $connexion,
    "SELECT connaissances.id,
            connaissances.titre,
            connaissances.description,
            domaines.nom AS domaine
     FROM connaissances
     INNER JOIN domaines
     ON connaissances.domaine_id = domaines.id
     ORDER BY connaissances.id"
);

// Stocker les connaissances dans un tableau
$connaissances = [];

while ($connaissance = mysqli_fetch_assoc($requete)) {
    $connaissances[] = $connaissance;
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    
    <title>L'Observatoire Céleste</title>
</head>
<body>

   <nav class="menu-compte">
      <?php if ($_SESSION["role"] === "admin"): ?>
         <a href="admin.php">Administration</a>
      <?php endif; ?>
      <a href="favoris.php">Favoris</a>
      <a href="deconnexion.php">Déconnexion</a>
      <a href="supprimer_compte.php">Supprimer mon compte</a>
   </nav>

   <div id="vue-celeste">

    <div id="monde-celeste">

        <div id="nuages-nebuleuse"></div>

        <div id="carte-celeste"></div>

    </div>

</div>

   <div id="fiche-connaissance" class="fiche-cachee">
    <button id="fermer-fiche">×</button>
    <h2 id="titre-connaissance"></h2>
    <p id="domaine-connaissance"></p>
    <p id="description-connaissance"></p>
   </div>

   <div id="controles-zoom">
      <button id="zoom-plus" aria-label="Zoomer">+</button>
      <button id="zoom-moins" aria-label="Dézoomer">−</button>
   </div>

   <h1 class="titre-observatoire">
    L'Observatoire Céleste
   </h1>

   <script>
    const connaissances = <?= json_encode(
        $connaissances,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
      ) ?>;
   </script>

   <script src="script.js"></script>

</body>
</html>