
<?php

session_start();

require_once "connexion.php";
require_once "mots_cles_fonctions.php";

// Vérifier les droits d'administration
if (!isset($_SESSION["utilisateur_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: connexion_utilisateur.php");
    exit();
}

$message = "";

// Enregistrer une connaissance
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $domaine_id = (int) ($_POST["domaine_id"] ?? 0);

    if ($titre === "" || $description === "" || $domaine_id <= 0) {

        $message = "Tous les champs sont obligatoires.";

    } else {

        $requete = mysqli_prepare(
            $connexion,
            "INSERT INTO connaissances (titre, description, domaine_id)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $requete,
            "ssi",
            $titre,
            $description,
            $domaine_id
        );

        if (mysqli_stmt_execute($requete)) {
            enregistrer_mots_cles($connexion, mysqli_insert_id($connexion), $_POST["mots_cles"] ?? []);
            $message = "La connaissance a été ajoutée avec succès !";
        } else {
            $message = "Une erreur est survenue.";
        }

        mysqli_stmt_close($requete);
    }
}

// Récupérer les domaines
$resultat = mysqli_query(
    $connexion,
    "SELECT id, nom FROM domaines ORDER BY nom"
);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Ajouter une connaissance</title>
</head>

<body class="page-auth">

    <div class="carte-auth">

        <h1>Nouvelle connaissance</h1>

        <p class="auth-description">
            Ajoute une nouvelle étoile à l'Observatoire.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message-auth">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="ajouter_connaissance.php">

            <div class="champ-auth">
                <label for="titre">Titre de la connaissance</label>
                <input
                    type="text"
                    id="titre"
                    name="titre"
                    placeholder="Exemple : La naissance des étoiles"
                    required
                >
            </div>

            <div class="champ-auth">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Décris cette connaissance..."
                    required
                ></textarea>
            </div>

            <div class="champ-auth">
                <label for="domaine_id">Domaine</label>

                <select id="domaine_id" name="domaine_id" required>

                    <option value="">Choisir un domaine</option>

                    <?php while ($domaine = mysqli_fetch_assoc($resultat)): ?>

                        <option value="<?= $domaine["id"] ?>">
                            <?= htmlspecialchars($domaine["nom"]) ?>
                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <?php cases_mots_cles($connexion, 0); ?>

            <button type="submit" class="bouton-auth">
                Ajouter la connaissance
            </button>

        </form>

        <div class="auth-liens">
            <a href="admin.php">Retour à l'administration</a>
        </div>

    </div>

</body>
</html>
