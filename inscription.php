

<?php

require_once "connexion.php";

$message = "";

// Vérifier si le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Récupérer les informations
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
    <title>Inscription - Observatoire Céleste</title>
</head>
<body>

    <h1>Créer un compte</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="inscription.php">

        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required>

        <br><br>

        <label for="email">Adresse e-mail :</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>

        <br><br>

        <button type="submit">S'inscrire</button>

    </form>

</body>
</html>
