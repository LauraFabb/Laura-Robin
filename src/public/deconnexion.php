<?php
require_once __DIR__ . '/../functions.php';

// On n'accepte que POST : un simple lien (ou une image) ne doit pas pouvoir déconnecter quelqu'un.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logout();
}

header('Location: index.php');
exit;
