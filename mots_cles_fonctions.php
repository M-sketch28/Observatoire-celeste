<?php

// Remplace les mots-clés liés à une connaissance
function enregistrer_mots_cles($connexion, $connaissance_id, $choix)
{
    $suppression = mysqli_prepare($connexion, "DELETE FROM connaissance_mot_cle WHERE connaissance_id = ?");
    mysqli_stmt_bind_param($suppression, "i", $connaissance_id);
    mysqli_stmt_execute($suppression);

    $ajout = mysqli_prepare($connexion, "INSERT IGNORE INTO connaissance_mot_cle (connaissance_id, mot_cle_id) VALUES (?, ?)");
    foreach ((array) $choix as $mot_cle_id) {
        $mot_cle_id = (int) $mot_cle_id;
        mysqli_stmt_bind_param($ajout, "ii", $connaissance_id, $mot_cle_id);
        mysqli_stmt_execute($ajout);
    }
}

// Affiche les cases à cocher
function cases_mots_cles($connexion, $connaissance_id)
{
    $requete = mysqli_prepare($connexion, "SELECT m.id, m.nom, l.mot_cle_id AS coche
        FROM mots_cles m
        LEFT JOIN connaissance_mot_cle l ON l.mot_cle_id = m.id AND l.connaissance_id = ?
        ORDER BY m.nom");
    mysqli_stmt_bind_param($requete, "i", $connaissance_id);
    mysqli_stmt_execute($requete);
    $resultat = mysqli_stmt_get_result($requete);

    echo "<fieldset class=\"champ-auth\"><legend>Mots-clés</legend>";
    while ($mot = mysqli_fetch_assoc($resultat)) {
        echo "<label><input type=\"checkbox\" name=\"mots_cles[]\" value=\"" . (int) $mot["id"] . "\""
            . ($mot["coche"] ? " checked" : "") . "> " . htmlspecialchars($mot["nom"]) . "</label> ";
    }
    echo "</fieldset>";
}
