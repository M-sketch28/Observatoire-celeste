<?php

define("SANS_BASE", true);
require_once "connexion.php";

function executer($connexion, $sql)
{
    if (!mysqli_query($connexion, $sql)) {
        error_log("Installation : " . mysqli_error($connexion));
        die("L'installation a échoué. Consulte le journal d'erreurs PHP.");
    }
}

$base = str_replace("`", "", $base_de_donnees);
executer($connexion, "CREATE DATABASE IF NOT EXISTS `$base` CHARACTER SET utf8mb4");
mysqli_select_db($connexion, $base);

executer($connexion, "CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_inscription DATETIME NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB");

executer($connexion, "CREATE TABLE IF NOT EXISTS domaines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB");

executer($connexion, "CREATE TABLE IF NOT EXISTS connaissances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    domaine_id INT NOT NULL,
    FOREIGN KEY (domaine_id) REFERENCES domaines(id)
) ENGINE=InnoDB");

executer($connexion, "CREATE TABLE IF NOT EXISTS mots_cles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB");

executer($connexion, "CREATE TABLE IF NOT EXISTS connaissance_mot_cle (
    connaissance_id INT NOT NULL,
    mot_cle_id INT NOT NULL,
    PRIMARY KEY (connaissance_id, mot_cle_id),
    FOREIGN KEY (connaissance_id) REFERENCES connaissances(id) ON DELETE CASCADE,
    FOREIGN KEY (mot_cle_id) REFERENCES mots_cles(id) ON DELETE CASCADE
) ENGINE=InnoDB");

executer($connexion, "INSERT IGNORE INTO mots_cles (nom) VALUES ('Science'), ('Découverte'), ('Cerveau')");

executer($connexion, "INSERT IGNORE INTO domaines (nom)
    VALUES ('Nature'), ('Esprit'), ('Cosmos'), ('Sommeil & Rêves')");

// Quelques connaissances de départ, seulement si la table est vide
$total = mysqli_fetch_row(mysqli_query($connexion, "SELECT COUNT(*) FROM connaissances"));
if ($total[0] == 0) {
    $exemples = [
        ["Le fonctionnement des écosystèmes", "Un écosystème réunit des êtres vivants et leur environnement, qui interagissent constamment.", "Nature"],
        ["Les mécanismes de la mémoire", "La mémoire permet au cerveau d'acquérir, de conserver et de récupérer des informations.", "Esprit"],
        ["La naissance des étoiles", "Les étoiles naissent dans d'immenses nuages de gaz et de poussières appelés nébuleuses.", "Cosmos"],
        ["Pourquoi rêvons-nous ?", "Les rêves sont des expériences vécues pendant le sommeil, liées à la mémoire et aux émotions.", "Sommeil & Rêves"]
    ];
    $requete = mysqli_prepare($connexion, "INSERT INTO connaissances (titre, description, domaine_id)
        SELECT ?, ?, id FROM domaines WHERE nom = ?");
    foreach ($exemples as $exemple) {
        mysqli_stmt_bind_param($requete, "sss", $exemple[0], $exemple[1], $exemple[2]);
        mysqli_stmt_execute($requete);
    }
}

// Premier administrateur : possible uniquement tant qu'il n'en existe aucun
$admins = mysqli_fetch_row(mysqli_query($connexion, "SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin'"));
$admin_existe = $admins[0] > 0;
$message = "";

if (!$admin_existe && $_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $passe = $_POST["mot_de_passe"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($passe) < 8) {
        $message = "Adresse valide et mot de passe d'au moins 8 caractères requis.";
    } else {
        $hash = password_hash($passe, PASSWORD_DEFAULT);
        $requete = mysqli_prepare($connexion, "INSERT INTO utilisateurs
            (pseudo, email, mot_de_passe, date_inscription, role)
            VALUES ('Admin', ?, ?, NOW(), 'admin')");
        mysqli_stmt_bind_param($requete, "ss", $email, $hash);
        if (mysqli_stmt_execute($requete)) {
            $admin_existe = true;
        } else {
            $message = "Cette adresse est déjà utilisée.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Installation - Observatoire Céleste</title>
</head>
<body class="page-auth">
    <div class="carte-auth">
        <h1>Installation</h1>
        <p class="auth-description">La base de données est prête.</p>
        <?php if ($message !== ""): ?>
            <p class="message-auth"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <?php if (!$admin_existe): ?>
            <form method="POST">
                <div class="champ-auth">
                    <label for="email">E-mail de l'administrateur</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="champ-auth">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>
                </div>
                <button type="submit" class="bouton-auth">Créer l'administrateur</button>
            </form>
        <?php else: ?>
            <div class="auth-liens"><a href="connexion_utilisateur.php">Se connecter</a></div>
        <?php endif; ?>
    </div>
</body>
</html>
