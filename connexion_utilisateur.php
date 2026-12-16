
<?php
// Permet à PHP de se souvenir que l'utilisateur est connecté lorqu'il navigue entre les pages 
session_start();

require_once "connexion.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    $requete = mysqli_prepare(
        $connexion,
        "SELECT id, pseudo, mot_de_passe, role
         FROM utilisateurs
         WHERE email = ?"
    );

    mysqli_stmt_bind_param($requete, "s", $email);
    mysqli_stmt_execute($requete);

    $resultat = mysqli_stmt_get_result($requete);
    $utilisateur = mysqli_fetch_assoc($resultat);

    if ($utilisateur && password_verify(
        $mot_de_passe,
        $utilisateur["mot_de_passe"]
    )) {

        $_SESSION["utilisateur_id"] = $utilisateur["id"];
        $_SESSION["pseudo"] = $utilisateur["pseudo"];
        $_SESSION["role"] = $utilisateur["role"];

        header("Location: index.php");
        exit();

    } else {

        $message = "Adresse e-mail ou mot de passe incorrect.";
    }

    mysqli_stmt_close($requete);
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Observatoire Céleste</title>
</head>
<body>

    <h1>Se connecter</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="connexion_utilisateur.php">

        <label for="email">Adresse e-mail :</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" id="mot_de_passe"
               name="mot_de_passe" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>

