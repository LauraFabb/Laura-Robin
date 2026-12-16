<?php
require __DIR__ . '/../autoloader.php';
require_once __DIR__ . '/../functions.php';

use Utilisateurs\UtilisateursManager;

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$utilisateursManager = new UtilisateursManager();
$email   = '';
$envoye  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';

    $utilisateur = $utilisateursManager->trouverParEmail($email);

    if ($utilisateur !== null) {
        $token = $utilisateursManager->creerReinitialisation($utilisateur->getId());

        $message = "Bonjour {$utilisateur->getPrenom()},

Pour choisir un nouveau mot de passe, ouvre ce lien (valable 1 heure) :
" . lienSite('reinitialiser-mot-de-passe.php?token=' . $token) . "

Si tu n'as pas demandé de réinitialisation, ignore ce message.";

        envoyerMail($utilisateur->getEmail(), $utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), "Réinitialisation de ton mot de passe FYNJ", $message);
    }

    // Même message que le compte existe ou non (comme pour la connexion)
    $envoye = true;
}
?>
<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', ['title' => t('auth.forgot.title') . ' | FYNJ']); ?>

<body>
    <?php render('header', ['current' => 'connexion.php']); ?>

    <main>
        <section>
            <div class="wrap">
                <div class="auth-card">
                    <h1><?= te('auth.forgot.title') ?></h1>

                    <?php if ($envoye) { ?>
                        <p><?= te('auth.forgot.sent') ?></p>
                    <?php } else { ?>
                        <p><?= te('auth.forgot.intro') ?></p>

                        <form action="mot-de-passe-oublie.php" method="POST">
                            <div class="form-field">
                                <label for="email"><?= te('auth.email') ?></label>
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" maxlength="150" autocomplete="email" required>
                            </div>
                            <button type="submit" class="btn btn-red"><?= te('auth.forgot.submit') ?></button>
                        </form>
                    <?php } ?>

                    <p class="auth-switch"><a href="connexion.php"><?= te('auth.login.submit') ?></a></p>
                </div>
            </div>
        </section>
    </main>

    <?php render('footer'); ?>
</body>

</html>
