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

// ── Actions admin : ajouter / supprimer une catégorie ───────
// On vérifie le rôle CÔTÉ SERVEUR : cacher les boutons ne suffit pas,
// quelqu'un pourrait envoyer le formulaire à la main.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter') {
        $nom         = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
        $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';
        $salaireMin  = (int) ($_POST['salaire_min'] ?? 0);
        $salaireMax  = (int) ($_POST['salaire_max'] ?? 0);
        $risqueIa    = (int) ($_POST['risque_ia'] ?? 0);

        if ($nom !== '' && $description !== '' && $risqueIa >= 1 && $risqueIa <= 5) {
            $categoriesManager->ajouter($nom, $description, $salaireMin, $salaireMax, $risqueIa);
        }
    }

    if ($action === 'supprimer') {
        $categoriesManager->supprimer((int) ($_POST['id'] ?? 0));
    }

    // Redirection après le POST : un rechargement de page ne renvoie pas le formulaire
    header('Location: catalogue.php');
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

                <!-- ZONE ADMIN : visible seulement si le rôle en session est "admin" -->
                <?php if (isAdmin()) { ?>
                    <div class="auth-card">
                        <h2><?= te('admin.add_title') ?></h2>
                        <form action="catalogue.php" method="POST">
                            <input type="hidden" name="action" value="ajouter">
                            <div class="form-field">
                                <label for="nom"><?= te('admin.name') ?></label>
                                <input type="text" id="nom" name="nom" maxlength="100" required>
                            </div>
                            <div class="form-field">
                                <label for="description"><?= te('admin.description') ?></label>
                                <input type="text" id="description" name="description" required>
                            </div>
                            <div class="form-field">
                                <label for="salaire_min"><?= te('admin.salary_min') ?></label>
                                <input type="number" id="salaire_min" name="salaire_min" min="0" required>
                            </div>
                            <div class="form-field">
                                <label for="salaire_max"><?= te('admin.salary_max') ?></label>
                                <input type="number" id="salaire_max" name="salaire_max" min="0" required>
                            </div>
                            <div class="form-field">
                                <label for="risque_ia"><?= te('admin.ai_risk') ?></label>
                                <input type="number" id="risque_ia" name="risque_ia" min="1" max="5" required>
                            </div>
                            <button type="submit" class="btn btn-red"><?= te('admin.add') ?></button>
                        </form>
                    </div>
                <?php } ?>

                <div class="categorie-grid">
                    <?php foreach ($categories as $categorie) { ?>
                        <?php
                        $cid          = $categorie->getId();
                        // Nom et description traduits dans translations/ (clé selon l'id de la catégorie)
                        $nom          = te('categorie.' . $cid . '.nom');
                        $description  = te('categorie.' . $cid . '.description');
                        // Catégorie ajoutée par l'admin : pas de traduction, on affiche le texte de la base
                        if ($nom === 'categorie.' . $cid . '.nom') {
                            $nom         = htmlspecialchars($categorie->getNom());
                            $description = htmlspecialchars($categorie->getDescription());
                        }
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

                            <?php if (isAdmin()) { ?>
                                <form action="catalogue.php" method="POST" onsubmit="return confirm('<?= te('admin.confirm_delete') ?>');">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?= $cid ?>">
                                    <button type="submit" class="btn btn-red"><?= te('admin.delete') ?></button>
                                </form>
                            <?php } ?>
                        </article>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

<?php render('footer'); ?>

</body>

</html>

