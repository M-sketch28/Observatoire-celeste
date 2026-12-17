
<?php

session_start();
require_once "connexion.php";
require_once "mots_cles_fonctions.php";

// Vérifier les droits d'administration
if (!isset($_SESSION["utilisateur_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: connexion_utilisateur.php");
    exit();
}

// Récupérer l'identifiant
$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    die("Connaissance introuvable.");
}

$message = "";

// Enregistrer les modifications
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $domaine_id = (int) ($_POST["domaine_id"] ?? 0);

    if ($titre === "" || $description === "" || $domaine_id <= 0) {
        $message = "Tous les champs sont obligatoires.";
    } else {

        $requete = mysqli_prepare(
            $connexion,
            "UPDATE connaissances
             SET titre = ?, description = ?, domaine_id = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $requete,
            "ssii",
            $titre,
            $description,
            $domaine_id,
            $id
        );

        if (mysqli_stmt_execute($requete)) {
            enregistrer_mots_cles($connexion, $id, $_POST["mots_cles"] ?? []);
            mysqli_stmt_close($requete);
            header("Location: gerer_connaissances.php");
            exit();
        } else {
            $message = "Une erreur est survenue.";
        }

        mysqli_stmt_close($requete);
    }
}

// Récupérer la connaissance actuelle
$requete = mysqli_prepare(
    $connexion,
    "SELECT * FROM connaissances WHERE id = ?"
);

mysqli_stmt_bind_param($requete, "i", $id);
mysqli_stmt_execute($requete);

$resultat = mysqli_stmt_get_result($requete);
$connaissance = mysqli_fetch_assoc($resultat);

mysqli_stmt_close($requete);

if (!$connaissance) {
    die("Connaissance introuvable.");
}

// Récupérer les domaines
$domaines = mysqli_query(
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
    <title>Modifier une connaissance</title>
</head>

<body class="page-auth">

    <div class="carte-auth">

        <h1>Modifier une connaissance</h1>

        <p class="auth-description">
            Fais évoluer les connaissances de ton Observatoire.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message-auth">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <div class="champ-auth">
                <label for="titre">Titre de la connaissance</label>

                <input
                    type="text"
                    id="titre"
                    name="titre"
                    value="<?= htmlspecialchars($connaissance["titre"]) ?>"
                    required
                >
            </div>

            <div class="champ-auth">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    required
                ><?= htmlspecialchars($connaissance["description"]) ?></textarea>
            </div>

            <div class="champ-auth">
                <label for="domaine_id">Domaine</label>

                <select id="domaine_id" name="domaine_id" required>

                    <?php while ($domaine = mysqli_fetch_assoc($domaines)): ?>

                        <option
                            value="<?= $domaine["id"] ?>"
                            <?= $domaine["id"] == $connaissance["domaine_id"] ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars($domaine["nom"]) ?>
                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <?php cases_mots_cles($connexion, $id); ?>

            <button type="submit" class="bouton-auth">
                Enregistrer les modifications
            </button>

        </form>

        <div class="auth-liens">
            <a href="gerer_connaissances.php">
                Retour aux connaissances
            </a>
        </div>

    </div>

</body>
</html>
