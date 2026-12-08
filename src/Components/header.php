<?php
// Paramètre attendu : $current = fichier de la page courante (ex. 'index.php')
$current = $current ?? '';

// Page affichée, pour revenir dessus après un changement de langue
$page = basename($_SERVER['PHP_SELF']);

$links = [
    'index.php'     => 'nav.home',
    'catalogue.php' => 'nav.jobs',
    'quiz.php'      => 'nav.quiz',
    'a-propos.php'  => 'nav.about',
];
?>
<header class="nav">
    <div class="wrap">
        <a class="logo" href="index.php"><i>◆</i>FYNJ</a>

        <nav aria-label="Navigation principale">
            <ul>
                <?php foreach ($links as $file => $key) { ?>
                    <li>
                        <a href="<?= $file ?>" <?= $current === $file ? 'aria-current="page"' : '' ?>><?= htmlspecialchars(t($key)) ?></a>
                    </li>
                <?php } ?>
            </ul>
        </nav>

        <div class="actions">
            <div class="lang-switch" aria-label="<?= htmlspecialchars(t('nav.language')) ?>">
                <?php foreach (SUPPORTED_LANGUAGES as $code => $label) { ?>
                    <a href="langue.php?lang=<?= $code ?>&amp;page=<?= urlencode($page) ?>"
                        <?= getLanguage() === $code ? 'aria-current="true"' : '' ?>
                        lang="<?= $code ?>"><?= $label ?></a>
                <?php } ?>
            </div>

            <?php if (isLoggedIn()) { ?>
                <form class="logout-form" action="deconnexion.php" method="POST">
                    <button type="submit" class="btn btn-white"><?= htmlspecialchars(t('auth.logout')) ?></button>
                </form>
            <?php } else { ?>
                <a class="btn btn-white" href="connexion.php"><?= htmlspecialchars(t('nav.login')) ?></a>
            <?php } ?>

            <a class="btn btn-red" href="quiz.php"><?= htmlspecialchars(t('nav.discover')) ?></a>
        </div>
    </div>
</header>
