<?php
require __DIR__ . '/../autoloader.php';
require_once __DIR__ . '/../functions.php';

use Questions\QuestionsManager;
use Reponses\ReponsesManager;

use Categories\CategoriesManager;
use Utilisateurs\UtilisateursManager;

$questionsManager = new QuestionsManager();
$reponsesManager  = new ReponsesManager();

$idUtilisateur = $_SESSION['user_id'] ?? null;

if (!$idUtilisateur) {
    header('Location: connexion.php');
    exit();
}

$questions = $questionsManager->getAll();
$reponses  = $reponsesManager->getByUtilisateur($idUtilisateur);
$echelle   = $reponsesManager->getEchelle();
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reponses = $_POST['reponses'] ?? [];
    $errors   = $reponsesManager->valider($questions, $reponses);

    if (empty($errors)) {
        // On garde seulement les réponses des questions qui existent
        $reponsesValides = [];
        foreach ($questions as $question) {
            $reponsesValides[$question->getId()] = $reponses[$question->getId()];
        }

        $reponsesManager->enregistrer($idUtilisateur, $reponsesValides);
        $utilisateur = (new UtilisateursManager())->trouverParId($idUtilisateur);
        $categories  = (new CategoriesManager())->getAllClassees($reponsesManager->getProfil($idUtilisateur));

        $liste = '';
        foreach (array_slice($categories, 0, 3) as $categorie) {
            $liste .= "- {$categorie->getNom()} ({$categorie->getScore()} %)\n";
        }

        $message = "Bonjour {$utilisateur->getPrenom()},

Voici les catégories qui te correspondent le mieux :
{$liste}
Retrouve tous tes résultats sur FYNJ : " . lienSite('catalogue.php');

        envoyerMail($utilisateur->getEmail(), $utilisateur->getPrenom() . ' ' . $utilisateur->getNom(), "Ton résultat du quiz FYNJ", $message);

        
        header('Location: catalogue.php');
        exit;
    }
}

$nbQuestions = count($questions);
$nbReponses = count($reponses);
?>

<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', [
    'title'       => t('quiz.title') . ' | FYNJ',
    'description' => t('quiz.description'),
    'css'         => 'quiz',
]); ?>


<body>

    <?php render('header', ['current' => 'quiz.php']); ?>

    <div class="container">
        <!-- HERO -->
        <div class="hero">
            <h2><?= te('quiz.heading') ?></h2>
            <p><?= te('quiz.intro', ['count' => $nbQuestions]) ?></p>
        </div>

        <!-- ERREURS -->
        <?php if (!empty($errors)) { ?>
            <div class="error-box">
                <p><strong><?= te('quiz.errors') ?></strong></p>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    </div>

    <main class="main">
        <form action="quiz.php" method="POST" id="quiz-form">

            <section class="container question-list">
                <?php foreach ($questions as $question) { ?>
                    <?php
                    $qid   = $question->getId();
                    $ordre = $question->getOrdre();
                    $texte = htmlspecialchars($question->getTexte());
                    // Aide avec l'IA (n°5)
                    $valeurChoisie = $reponses[$qid] ?? 0;
                    ?>
                    <div class="question-card" id="question-<?= $qid ?>">
                        <span class="question-number"><?= te('quiz.question', ['number' => $ordre, 'total' => $nbQuestions]) ?></span>
                        <h3 class="question-text"><?= $texte ?></h3>

                        <div class="answer-grid">
                            <?php foreach (array_keys($echelle) as $valeur) { ?>
                                <div>
                                    <input
                                        type="radio"
                                        name="reponses[<?= $qid ?>]"
                                        id="q<?= $qid ?>-<?= $valeur ?>"
                                        value="<?= $valeur ?>"
                                        class="choice-input"
                                        required
                                        <?= $valeurChoisie == $valeur ? 'checked' : '' ?>>
                                    <label for="q<?= $qid ?>-<?= $valeur ?>" class="answer-card">
                                        <span class="answer-value"><?= $valeur ?></span>
                                        <span class="answer-label"><?= te('quiz.scale.' . $valeur) ?></span>
                                    </label>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </section>

            <section class="container">
                <div class="selection-summary">
                    <button type="submit" class="btn-primary">
                        <?= te('quiz.submit') ?>
                    </button>
                </div>
            </section>
        </form>
    </main>

<?php render('footer'); ?>

</body>

</html>
