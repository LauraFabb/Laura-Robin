<?php
require __DIR__ . '/../autoloader.php';
require_once __DIR__ . '/../functions.php';

use Utilisateurs\UtilisateursManager;


if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$utilisateursManager = new UtilisateursManager();
$prenom = '';
$nom    = '';
$email  = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On n'accepte que du texte : un champ envoyé sous forme de tableau
    // (email[]=...) ferait planter trim() et strlen().
    $prenom       = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
    $nom          = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
    $email        = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $motDePasse   = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';
    $confirmation = is_string($_POST['confirmation'] ?? null) ? $_POST['confirmation'] : '';


    if ($prenom === '' || $nom === '' || mb_strlen($prenom) > 100 || mb_strlen($nom) > 100) {
        $errors[] = t('auth.error.name_invalid');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors[] = t('auth.error.email_invalid');
    }
    if (mb_strlen($motDePasse) < 8) {
        $errors[] = t('auth.error.password_short');
    }

    if (strlen($motDePasse) > 72) {
        $errors[] = t('auth.error.password_long');
    }
    if ($motDePasse !== $confirmation) {
        $errors[] = t('auth.error.password_mismatch');
    }

    // 2. Création du compte (on enregistre la langue choisie sur le site)
    if (empty($errors)) {
        $id = $utilisateursManager->creer($prenom, $nom, $email, $motDePasse, getLanguage());

        if ($id === null) {
            $errors[] = t('auth.error.email_taken');
        } else {
            // Mail de confirmation d'inscription
            $message = "Bonjour {$prenom},

Ton compte FYNJ a bien été créé avec l'adresse {$email}.

À bientôt sur FYNJ !";
            envoyerMail($email, "{$prenom} {$nom}", "Bienvenue sur FYNJ", $message);

            // 3. Connexion automatique puis redirection
            login($utilisateursManager->trouverParId($id));
            // 3. Connexion automatique puis redirection

            login($utilisateursManager->trouverParId($id));
            header('Location: quiz.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', ['title' => t('auth.register.title') . ' | FYNJ']); ?>

<body>
    <?php render('header', ['current' => 'inscription.php']); ?>

    <main>
        <section>
            <div class="wrap">
                <div class="auth-card">
                    <h1><?= te('auth.register.title') ?></h1>

                    <?php if (!empty($errors)) { ?>
                        <div class="form-errors" role="alert">
                            <ul>
                                <?php foreach ($errors as $error) { ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>

                    <form action="inscription.php" method="POST">
                        <div class="form-field">
                            <label for="prenom"><?= te('auth.firstname') ?></label>
                            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" maxlength="100" autocomplete="given-name" required>
                        </div>
                        <div class="form-field">
                            <label for="nom"><?= te('auth.lastname') ?></label>
                            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" maxlength="100" autocomplete="family-name" required>
                        </div>
                        <div class="form-field">
                            <label for="email"><?= te('auth.email') ?></label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" maxlength="150" autocomplete="email" required>
                        </div>
                        <div class="form-field">
                            <label for="mot_de_passe"><?= te('auth.password') ?></label>
                            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" maxlength="72" autocomplete="new-password" required>
                        </div>
                        <div class="form-field">
                            <label for="confirmation"><?= te('auth.password_confirm') ?></label>
                            <input type="password" id="confirmation" name="confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
                        </div>
                        <button type="submit" class="btn btn-red"><?= te('auth.register.submit') ?></button>
                    </form>

                    <p class="auth-switch"><?= te('auth.has_account') ?> <a href="connexion.php"><?= te('auth.login.submit') ?></a></p>
                </div>
            </div>
        </section>
    </main>

    <?php render('footer'); ?>
</body>

</html>
