
<?php

session_start();
require_once "connexion.php";

// Vérifier les droits d'administration
if (
    !isset($_SESSION["utilisateur_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: connexion_utilisateur.php");
    exit();
}

// Vérifier l'identifiant
$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    die("Connaissance introuvable.");
}

// Préparer la suppression
$requete = mysqli_prepare(
    $connexion,
    "DELETE FROM connaissances WHERE id = ?"
);

if (!$requete) {
    die("Impossible de préparer la suppression.");
}

mysqli_stmt_bind_param($requete, "i", $id);

// Exécuter la suppression
if (mysqli_stmt_execute($requete)) {

    if (mysqli_stmt_affected_rows($requete) > 0) {
        mysqli_stmt_close($requete);

        header("Location: gerer_connaissances.php");
        exit();
    } else {
        echo "Cette connaissance n'existe pas.";
    }

} else {
    echo "Impossible de supprimer cette connaissance.";
}

mysqli_stmt_close($requete);

?>
