<?php
require __DIR__ . '/../autoloader.php';
require_once __DIR__ . '/../functions.php';

use Utilisateurs\UtilisateursManager;

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$utilisateursManager = new UtilisateursManager();
$email  = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On n'accepte que du texte (voir inscription.php)
    $email      = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $motDePasse = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';

    $utilisateur = $utilisateursManager->trouverParEmail($email);

    // Même message que l'email soit inconnu ou le mot de passe faux :
    // on ne dit pas à un inconnu quels emails ont un compte.
    if ($utilisateur !== null && $utilisateur->verifierMotDePasse($motDePasse)) {
        login($utilisateur);
        header('Location: index.php');
        exit;
    }

    $errors[] = t('auth.error.credentials');
}
?>
<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', ['title' => t('auth.login.title') . ' | FYNJ']); ?>

<body>
    <?php render('header', ['current' => 'connexion.php']); ?>

    <main>
        <section>
            <div class="wrap">
                <div class="auth-card">
                    <h1><?= te('auth.login.title') ?></h1>

                    <?php if (!empty($errors)) { ?>
                        <div class="form-errors" role="alert">
                            <ul>
                                <?php foreach ($errors as $error) { ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>

                    <form action="connexion.php" method="POST">
                        <div class="form-field">
                            <label for="email"><?= te('auth.email') ?></label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" maxlength="255" autocomplete="email" required>
                        </div>
                        <div class="form-field">
                            <label for="mot_de_passe"><?= te('auth.password') ?></label>
                            <input type="password" id="mot_de_passe" name="mot_de_passe" maxlength="72" autocomplete="current-password" required>
                        </div>
                        <button type="submit" class="btn btn-red"><?= te('auth.login.submit') ?></button>
                    </form>

                    <p class="auth-switch"><a href="mot-de-passe-oublie.php"><?= te('auth.forgot.link') ?></a></p>
                    
                    <p class="auth-switch"><?= te('auth.no_account') ?> <a href="inscription.php"><?= te('auth.register.submit') ?></a></p>
                </div>
            </div>
        </section>
    </main>

    <?php render('footer'); ?>
</body>

</html>
