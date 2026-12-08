<?php

use Utilisateurs\Utilisateur;

/**
 * La session doit démarrer AVANT tout affichage (sinon le cookie de session ne peut
 * pas être envoyé). On le fait donc ici, au chargement de functions.php, qui est
 * inclus tout en haut de chaque page.
 */
function startSessionIfNeeded(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,    // JavaScript ne peut pas lire le cookie de session
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

startSessionIfNeeded();

// ── Clés de session (convention de l'équipe) ────────────────
//   $_SESSION['user_id']   : int
//   $_SESSION['user_role'] : 'utilisateur' | 'admin'

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUserId(): ?int
{
    return isLoggedIn() ? (int) $_SESSION['user_id'] : null;
}

function isAdmin(): bool
{
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

/** À appeler après une connexion réussie. */
function login(Utilisateur $utilisateur): void
{
    // Nouvel identifiant de session : empêche la "fixation de session"
    session_regenerate_id(true);

    $_SESSION['user_id']   = $utilisateur->getId();
    $_SESSION['user_role'] = $utilisateur->getRole();
}

function logout(): void
{
    $_SESSION = [];

    // Supprime aussi le cookie de session côté navigateur
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }

    session_destroy();
}

/** Bloque une page réservée aux utilisateurs connectés. */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: connexion.php');
        exit;
    }
}

/** Bloque une page réservée aux admins. */
function requireAdmin(): void
{
    requireLogin();

    if (!isAdmin()) {
        http_response_code(403);
        exit('Accès refusé.');
    }
}
