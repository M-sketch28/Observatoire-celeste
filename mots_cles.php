<?php

session_start();
require_once "connexion.php";

if (!isset($_SESSION["utilisateur_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: connexion_utilisateur.php");
    exit();
}

if (!isset($_SESSION["jeton"])) {
    $_SESSION["jeton"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && hash_equals($_SESSION["jeton"], (string) ($_POST["jeton"] ?? ""))) {
    $action = $_POST["action"] ?? "";
    $nom = trim($_POST["nom"] ?? "");
    $id = (int) ($_POST["id"] ?? 0);
    $requete = false;

    if ($action === "ajouter" && $nom !== "") {
        $requete = mysqli_prepare($connexion, "INSERT INTO mots_cles (nom) VALUES (?)");
        mysqli_stmt_bind_param($requete, "s", $nom);
    } elseif ($action === "modifier" && $nom !== "") {
        $requete = mysqli_prepare($connexion, "UPDATE mots_cles SET nom = ? WHERE id = ?");
        mysqli_stmt_bind_param($requete, "si", $nom, $id);
    } elseif ($action === "supprimer") {
        $requete = mysqli_prepare($connexion, "DELETE FROM mots_cles WHERE id = ?");
        mysqli_stmt_bind_param($requete, "i", $id);
    }

    if ($requete) {
        $message = mysqli_stmt_execute($requete)
            ? "Modification enregistrée."
            : "Impossible : ce nom existe déjà ou l'élément est encore utilisé.";
    }
}

$lignes = mysqli_query($connexion, "SELECT id, nom FROM mots_cles ORDER BY nom");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mots-clés</title>
</head>
<body class="page-auth">
    <div class="carte-auth">
        <h1>Mots-clés</h1>
        <p class="message-auth"><?= htmlspecialchars($message) ?></p>
        <form method="POST" class="champ-auth">
            <input type="hidden" name="jeton" value="<?= $_SESSION["jeton"] ?>">
            <input type="text" name="nom" maxlength="100" placeholder="Nouveau nom" required>
            <button name="action" value="ajouter">Ajouter</button>
        </form>
        <?php while ($ligne = mysqli_fetch_assoc($lignes)): ?>
            <form method="POST" class="champ-auth">
                <input type="hidden" name="jeton" value="<?= $_SESSION["jeton"] ?>">
                <input type="hidden" name="id" value="<?= (int) $ligne["id"] ?>">
                <input type="text" name="nom" maxlength="100" value="<?= htmlspecialchars($ligne["nom"]) ?>" required>
                <button name="action" value="modifier">Modifier</button>
                <button name="action" value="supprimer">Supprimer</button>
            </form>
        <?php endwhile; ?>
        <div class="auth-liens"><a href="admin.php">Retour à l'administration</a></div>
    </div>
</body>
</html>
