<?php

// Lit la réponse du serveur SMTP et vérifie son code
function smtp_attendre($flux, $code)
{
    do {
        $ligne = fgets($flux, 515);
    } while ($ligne !== false && substr($ligne, 3, 1) === "-");

    return $ligne !== false && substr($ligne, 0, 3) === $code;
}

function smtp_commande($flux, $commande, $code)
{
    fwrite($flux, $commande . "\r\n");
    return smtp_attendre($flux, $code);
}

// Envoie un mail ; renvoie false en cas d'échec ou sans configuration
function envoyer_mail($destinataire, $sujet, $texte)
{
    if (!file_exists(__DIR__ . "/config.local.php")) {
        return false;
    }
    require __DIR__ . "/config.local.php";

    if (empty($smtp_serveur) || preg_match("/[\r\n<>]/", $destinataire)) {
        return false;
    }

    $flux = @stream_socket_client($smtp_serveur, $numero, $erreur, 10);
    if (!$flux) {
        error_log("SMTP : " . $erreur);
        return false;
    }
    stream_set_timeout($flux, 10);

    $message = "From: <$smtp_utilisateur>\r\nTo: <$destinataire>\r\n"
        . "Subject: =?UTF-8?B?" . base64_encode($sujet) . "?=\r\n"
        . "Date: " . date("r") . "\r\n"
        . "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($texte)) . ".";

    $ok = smtp_attendre($flux, "220")
        && smtp_commande($flux, "EHLO localhost", "250")
        && smtp_commande($flux, "AUTH LOGIN", "334")
        && smtp_commande($flux, base64_encode($smtp_utilisateur), "334")
        && smtp_commande($flux, base64_encode($smtp_mot_de_passe), "235")
        && smtp_commande($flux, "MAIL FROM:<$smtp_utilisateur>", "250")
        && smtp_commande($flux, "RCPT TO:<$destinataire>", "250")
        && smtp_commande($flux, "DATA", "354")
        && smtp_commande($flux, $message, "250");

    fwrite($flux, "QUIT\r\n");
    fclose($flux);

    if (!$ok) {
        error_log("SMTP : envoi refusé");
    }
    return $ok;
}
