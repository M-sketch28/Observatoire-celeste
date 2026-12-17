<?php

session_start();
require_once "connexion.php";

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: connexion_utilisateur.php");
    exit();
}

// Un cookie de favoris par utilisateur, sous la forme "3,1,4"
$nom_cookie = "favoris_" . (int) $_SESSION["utilisateur_id"];
$favoris = array_values(array_unique(array_filter(array_map("intval", explode(",", (string) ($_COOKIE[$nom_cookie] ?? ""))))));

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);
    $sans = array_values(array_diff($favoris, [$id]));

    if ($action === "ajouter" && $id > 0) {
        $favoris = array_merge($sans, [$id]);
    } elseif ($action === "premier" && $id > 0) {
        $favoris = array_merge([$id], $sans);
    } elseif ($action === "retirer") {
        $favoris = $sans;
    } elseif ($action === "vider") {
        $favoris = [];
    }

    $options = ["expires" => $favoris ? time() + 2592000 : time() - 3600, "httponly" => true, "samesite" => "Lax"];
    setcookie($nom_cookie, implode(",", $favoris), $options);
    header("Location: favoris.php");
    exit();
}

$liste = mysqli_query($connexion, "SELECT c.id, c.titre, GROUP_CONCAT(m.nom SEPARATOR ', ') AS mots
    FROM connaissances c
    LEFT JOIN connaissance_mot_cle l ON l.connaissance_id = c.id
    LEFT JOIN mots_cles m ON m.id = l.mot_cle_id
    GROUP BY c.id, c.titre");

$par_id = [];
foreach (mysqli_fetch_all($liste, MYSQLI_ASSOC) as $ligne) {
    $par_id[$ligne["id"]] = $ligne["titre"];
}
mysqli_data_seek($liste, 0);

$titres = [];
foreach ($favoris as $id) {
    if (isset($par_id[$id])) {
        $titres[] = $par_id[$id];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mes favoris</title>
</head>
<body class="page-auth">
    <div class="carte-auth">
        <h1>Mes favoris</h1>
        <?php while ($c = mysqli_fetch_assoc($liste)): ?>
            <form method="POST" class="connaissance-admin">
                <h2><?= htmlspecialchars($c["titre"]) ?></h2>
                <p><?= htmlspecialchars((string) $c["mots"]) ?></p>
                <input type="hidden" name="id" value="<?= (int) $c["id"] ?>">
                <?php if (in_array((int) $c["id"], $favoris, true)): ?>
                    <button name="action" value="retirer">★ Retirer des favoris</button>
                    <button name="action" value="premier">Placer en premier</button>
                <?php else: ?>
                    <button name="action" value="ajouter">☆ Ajouter aux favoris</button>
                <?php endif; ?>
            </form>
        <?php endwhile; ?>
        <form method="POST"><button name="action" value="vider">Effacer tous mes favoris</button></form>
        <p>Mes favoris, dans l'ordre : <?= htmlspecialchars(implode(", ", $titres)) ?></p>
        <div class="auth-liens"><a href="index.php">Retour à l'observatoire</a></div>
    </div>
</body>
</html>
