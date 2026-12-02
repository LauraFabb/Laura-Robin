<?php
require_once __DIR__ . '/../functions.php';

// Langue demandée : refusée si elle n'est pas dans la liste autorisée
$language = $_GET['lang'] ?? '';
if (!array_key_exists($language, SUPPORTED_LANGUAGES)) {
    $language = DEFAULT_LANGUAGE;
}

// Page de retour : uniquement un nom de fichier .php local (évite les redirections vers un autre site)
$page = $_GET['page'] ?? 'index.php';
if (!preg_match('/^[a-z0-9-]+\.php$/', $page)) {
    $page = 'index.php';
}

// Cookie valable 30 jours pour tout le site.
// Doit être envoyé AVANT tout affichage : ce fichier n'a donc aucun HTML.
setcookie('language', $language, time() + (30 * 24 * 60 * 60), '/');

header('Location: ' . $page);
exit;
