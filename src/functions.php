<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/i18n.php';

function render(string $component, array $data = []): void
{
    // Le chemin est calculé avant `extract()` afin qu'une valeur de `$data`
    // ne puisse pas écraser la variable `$componentPath`.
    $componentPath = __DIR__ . '/components/' . $component . '.php';

    // `extract()` transforme les clés du tableau en variables locales à la
    // fonction. `EXTR_SKIP` empêche d'écraser les variables déjà présentes.
    extract($data, EXTR_SKIP);

    // `require` et non `require_once` : un composant peut être affiché
    // plusieurs fois dans une même page.
    require $componentPath;
}

function envoyerMail(string $destinataireEmail, string $destinataireNom, string $sujet, string $message): bool {
    $config = parse_ini_file(__DIR__ . '/config/mail.ini', true);

    if (!$config) {
        return false;
    }

    $host = $config['host'];
    $port = filter_var($config['port'], FILTER_VALIDATE_INT);
    $authentication = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
    $username = $config['username'];
    $password = $config['password'];
    $from_email = $config['from_email'];
    $from_name = $config['from_name'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->Port = $port;
        $mail->SMTPAuth = $authentication;
        if ($authentication) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $username;
            $mail->Password = $password;
        }
        $mail->CharSet = "UTF-8";
        $mail->Encoding = "base64";

        // Expéditeur et destinataire
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($destinataireEmail, $destinataireNom);

        // Contenu du mail (comme dans la solution de l'exercice du cours)
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = nl2br(htmlspecialchars($message));
        $mail->AltBody = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
function lienSite(string $page): string {
    $config = parse_ini_file(__DIR__ . '/config/mail.ini');

    return rtrim($config['site_url'] ?? '', '/') . '/' . $page;
}
