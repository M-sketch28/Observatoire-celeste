
<?php

require_once "connexion.php";
require_once "mail.php";

$message = "";
$inscription_reussie = false;

// Vérifier si le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pseudo = trim($_POST["pseudo"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";

    // Vérifier les champs
    if ($pseudo === "" || $email === "" || $mot_de_passe === "") {

        $message = "Tous les champs sont obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "L'adresse e-mail n'est pas valide.";

    } elseif (strlen($mot_de_passe) < 8) {

        $message = "Le mot de passe doit contenir au moins 8 caractères.";

    } else {

        // Vérifier si l'adresse e-mail existe déjà
        $requete = mysqli_prepare(
            $connexion,
            "SELECT id FROM utilisateurs WHERE email = ?"
        );

        mysqli_stmt_bind_param($requete, "s", $email);
        mysqli_stmt_execute($requete);
        mysqli_stmt_store_result($requete);

        if (mysqli_stmt_num_rows($requete) > 0) {

            $message = "Cette adresse e-mail est déjà utilisée.";

        } else {

            // Sécuriser le mot de passe
            $mot_de_passe_hash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );

            // Enregistrer le nouvel utilisateur
            $insertion = mysqli_prepare(
                $connexion,
                "INSERT INTO utilisateurs
                (pseudo, email, mot_de_passe, date_inscription, role)
                VALUES (?, ?, ?, NOW(), 'utilisateur')"
            );

            mysqli_stmt_bind_param(
                $insertion,
                "sss",
                $pseudo,
                $email,
                $mot_de_passe_hash
            );

            if (mysqli_stmt_execute($insertion)) {

                $message = "Ton compte a été créé avec succès !";
                $inscription_reussie = true;

                if (!envoyer_mail($email, "Bienvenue à l'Observatoire", "Ton compte a bien été créé. Bonne exploration !")) {
                    $message .= " (Le mail de confirmation n'a pas pu être envoyé.)";
                }

            } else {

                $message = "Une erreur est survenue lors de l'inscription.";
            }

            mysqli_stmt_close($insertion);
        }

        mysqli_stmt_close($requete);
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Inscription - Observatoire Céleste</title>
</head>

<body class="page-auth">

    <div class="carte-auth">

        <h1>Rejoins l'observatoire</h1>

        <p class="auth-description">
            Crée ton compte et commence ton voyage parmi les étoiles.
        </p>

        <?php if ($message !== ""): ?>
            <p class="message-auth">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <?php if (!$inscription_reussie): ?>

            <form method="POST" action="inscription.php">

                <div class="champ-auth">
                    <label for="pseudo">Pseudo</label>
                    <input
                        type="text"
                        id="pseudo"
                        name="pseudo"
                        placeholder="Choisis ton pseudo"
                        required
                    >
                </div>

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
                        placeholder="8 caractères minimum"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit" class="bouton-auth">
                    Créer mon compte
                </button>

            </form>

        <?php else: ?>

            <div class="auth-liens">
                <a href="connexion_utilisateur.php">
                    Se connecter
                </a>
            </div>

        <?php endif; ?>

        <div class="auth-liens">
            <p>Tu as déjà un compte ?</p>
            <a href="connexion_utilisateur.php">
                Retour à la connexion
            </a>
        </div>

    </div>

</body>
</html>
