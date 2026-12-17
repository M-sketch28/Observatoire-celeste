<?php

session_start();
require_once "connexion.php";

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: connexion_utilisateur.php");
    exit();
}

if (!isset($_SESSION["jeton"])) {
    $_SESSION["jeton"] = bin2hex(random_bytes(32));
}

$message = "";

// Le jeton empêche un autre site de déclencher la suppression
if ($_SERVER["REQUEST_METHOD"] === "POST" && hash_equals($_SESSION["jeton"], (string) ($_POST["jeton"] ?? ""))) {
    $id = (int) $_SESSION["utilisateur_id"];
    // Le compte administrateur est protégé
    $requete = mysqli_prepare($connexion, "DELETE FROM utilisateurs WHERE id = ? AND role <> 'admin'");
    mysqli_stmt_bind_param($requete, "i", $id);
    mysqli_stmt_execute($requete);

    if (mysqli_stmt_affected_rows($requete) === 1) {
        session_destroy();
        header("Location: inscription.php");
        exit();
    }
    $message = "Ce compte ne peut pas être supprimé.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Supprimer mon compte</title>
</head>
<body class="page-auth">
    <div class="carte-auth">
        <h1>Supprimer mon compte</h1>
        <p class="auth-description">Cette action est définitive.</p>
        <?php if ($message !== ""): ?>
            <p class="message-auth"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="jeton" value="<?= htmlspecialchars($_SESSION["jeton"]) ?>">
            <button type="submit" class="bouton-auth">Confirmer la suppression</button>
        </form>
        <div class="auth-liens"><a href="index.php">Annuler</a></div>
    </div>
</body>
</html>
