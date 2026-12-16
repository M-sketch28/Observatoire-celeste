
<?php
// vérifie qu el'utilisateur est bioone connecté pour pouvoir accéder au index.php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["utilisateur_id"])) {

    header("Location: connexion_utilisateur.php");
    exit();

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

   <script src="script.js"></script>

</body>
</html>