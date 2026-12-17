
<?php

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

        session_regenerate_id(true);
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

    <link rel="stylesheet" href="style.css">

    <title>Connexion - Observatoire Céleste</title>
</head>

<body class="page-auth">

    <div class="carte-auth">

        <h1>Bienvenue</h1>

        <p class="auth-description">
            Retrouve ton chemin parmi les étoiles.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message-auth">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="connexion_utilisateur.php">

            <div class="champ-auth">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Ton adresse e-mail"
                    required
                >
            </div>

            <div class="champ-auth">
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    placeholder="Ton mot de passe"
                    required
                >
            </div>

            <button type="submit" class="bouton-auth">
                Se connecter
            </button>

        </form>

        <div class="auth-liens">
            <p>Tu n'as pas encore de compte ?</p>
            <a href="inscription.php">Créer un compte</a>
        </div>

    </div>

</body>
</html>
