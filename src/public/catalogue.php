<?php
require __DIR__ . '/../autoloader.php';
require_once __DIR__ . '/../functions.php';

use Categories\CategoriesManager;
use Reponses\ReponsesManager;

$categoriesManager = new CategoriesManager();
$reponsesManager   = new ReponsesManager();

$idUtilisateur = $_SESSION['user_id'] ?? null;

if (!$idUtilisateur) {
    header('Location: connexion.php');
    exit();
}

$profil        = $reponsesManager->getProfil($idUtilisateur);
$categories    = $categoriesManager->getAllClassees($profil);
$meilleurScore = empty($categories) ? 0 : $categories[0]->getScore();
?>

<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', [
    'title'       => t('catalogue.title') . ' | FYNJ',
    'description' => t('catalogue.description'),
    'css'         => 'catalogue',
]); ?>

<body>

<?php render('header', ['current' => 'catalogue.php']); ?>

    <main>
        <!-- EN-TÊTE DU CATALOGUE -->
        <section class="catalogue-head">
            <div class="wrap">
                <p class="eyebrow"><?= te('catalogue.eyebrow') ?></p>
                <h1><?= te('catalogue.heading') ?></h1>
                <p class="lead"><?= te('catalogue.lead') ?></p>
                <a class="btn btn-white" href="quiz.php"><?= te('catalogue.retake') ?></a>
            </div>
        </section>

        <section class="catalogue">
            <div class="wrap">

                <!-- MESSAGE SI AUCUNE CATÉGORIE NE CORRESPOND BIEN -->
                <?php if ($meilleurScore < 60) { ?>
                    <div class="notice">
                        <p><strong><?= te('catalogue.notice.title') ?></strong> <?= te('catalogue.notice.text') ?> <a href="quiz.php"><?= te('catalogue.notice.link') ?></a>.</p>
                    </div>
                <?php } ?>

                <div class="categorie-grid">
                    <?php foreach ($categories as $categorie) { ?>
                        <?php
                        $cid          = $categorie->getId();
                        // Nom et description traduits dans translations/ (clé selon l'id de la catégorie)
                        $nom          = te('categorie.' . $cid . '.nom');
                        $description  = te('categorie.' . $cid . '.description');
                        $score        = $categorie->getScore();
                        $salaire      = htmlspecialchars($categorie->getSalaireFormate());
                        $niveauRisque = $categorie->getNiveauRisqueIa();
                        ?>
                        <article class="categorie-card">
                            <div class="categorie-card__top">
                                <span class="score"><?= te('catalogue.compatible', ['percent' => $score]) ?></span>
                            </div>

                            <h2 class="categorie-nom"><?= $nom ?></h2>

                            <!-- Barre de correspondance -->
                            <div class="score-bar" aria-hidden="true">
                                <span style="width: <?= $score ?>%"></span>
                            </div>

                            <p class="categorie-desc"><?= $description ?></p>

                            <div class="facts">
                                <div><?= te('catalogue.salary') ?><b><?= $salaire ?></b></div>
                                <div><?= te('catalogue.ai_risk') ?><b class="risque risque--<?= $niveauRisque ?>"><?= te('catalogue.risk.' . $niveauRisque) ?></b></div>
                            </div>

                            <a class="categorie-link" href="fiche-categorie.php?id=<?= $cid ?>"><?= te('catalogue.sheet') ?></a>
                        </article>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

<?php render('footer'); ?>

</body>

</html>

