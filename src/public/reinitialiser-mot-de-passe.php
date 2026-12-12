<?php
require __DIR__ . '/../autoloader.php';
require_once __DIR__ . '/../functions.php';

use Utilisateurs\UtilisateursManager;

$utilisateursManager = new UtilisateursManager();

// Le token arrive dans l'URL (lien du mail), puis dans un champ caché du formulaire
$token  = is_string($_POST['token'] ?? $_GET['token'] ?? null) ? ($_POST['token'] ?? $_GET['token']) : '';
$valide = $token !== '' && $utilisateursManager->trouverIdParToken($token) !== null;
$fini   = false;
$errors = [];

if ($valide && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $motDePasse   = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';
    $confirmation = is_string($_POST['confirmation'] ?? null) ? $_POST['confirmation'] : '';

    // Mêmes règles que pour l'inscription
    if (mb_strlen($motDePasse) < 8) {
        $errors[] = t('auth.error.password_short');
    }
    if (strlen($motDePasse) > 72) {
        $errors[] = t('auth.error.password_long');
    }
    if ($motDePasse !== $confirmation) {
        $errors[] = t('auth.error.password_mismatch');
    }

    if (empty($errors)) {
        $fini = $utilisateursManager->changerMotDePasse($token, $motDePasse);
    }
}
?>
<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', ['title' => t('auth.reset.title') . ' | FYNJ']); ?>

<body>
    <?php render('header', ['current' => 'connexion.php']); ?>

    <main>
        <section>
            <div class="wrap">
                <div class="auth-card">
                    <h1><?= te('auth.reset.title') ?></h1>

                    <?php if ($fini) { ?>
                        <p><?= te('auth.reset.done') ?></p>
                        <p class="auth-switch"><a href="connexion.php"><?= te('auth.login.submit') ?></a></p>

                    <?php } else if (!$valide) { ?>
                        <div class="form-errors" role="alert">
                            <ul>
                                <li><?= te('auth.reset.invalid') ?></li>
                            </ul>
                        </div>
                        <p class="auth-switch"><a href="mot-de-passe-oublie.php"><?= te('auth.forgot.link') ?></a></p>

                    <?php } else { ?>
                        <?php if (!empty($errors)) { ?>
                            <div class="form-errors" role="alert">
                                <ul>
                                    <?php foreach ($errors as $error) { ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        <form action="reinitialiser-mot-de-passe.php" method="POST">
                            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                            <div class="form-field">
                                <label for="mot_de_passe"><?= te('auth.password') ?></label>
                                <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" maxlength="72" autocomplete="new-password" required>
                            </div>
                            <div class="form-field">
                                <label for="confirmation"><?= te('auth.password_confirm') ?></label>
                                <input type="password" id="confirmation" name="confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
                            </div>
                            <button type="submit" class="btn btn-red"><?= te('auth.reset.submit') ?></button>
                        </form>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

    <?php render('footer'); ?>
</body>

</html>
