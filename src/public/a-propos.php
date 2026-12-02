<?php require_once __DIR__ . '/../functions.php'; ?>
<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', [
    'title'       => t('about.title') . ' | FYNJ',
    'description' => t('about.description'),
    'css'         => 'a-propos',
]); ?>

<body>

<?php render('header', ['current' => 'a-propos.php']); ?>

    <main>
        <!-- HERO -->
        <section class="hero">
            <div class="wrap">
                <div>
                    <p class="eyebrow"><?= te('about.eyebrow') ?></p>
                    <h1><?= te('about.heading') ?></h1>
                    <p class="lead"><?= te('about.lead') ?></p>
                    <p class="meta"><?= te('about.meta') ?></p>
                </div>
                <div class="panel">
                    <p class="eyebrow"><?= te('about.panel.eyebrow') ?></p>
                    <h2><?= te('about.panel.line1') ?><br><?= te('about.panel.line2') ?><br><?= te('about.panel.line3') ?></h2>
                    <hr>
                    <p><?= te('about.panel.text') ?></p>
                </div>
            </div>
        </section>

        <!-- POINT DE DÉPART -->
        <section class="start">
            <div class="wrap">
                <div>
                    <p class="eyebrow"><?= te('about.start.eyebrow') ?></p>
                    <h2><?= te('about.start.title') ?></h2>
                </div>
                <div class="txt">
                    <p><?= te('about.start.text1') ?></p>
                    <p><?= te('about.start.text2') ?></p>
                </div>
            </div>
        </section>

        <!-- APPROCHE -->
        <section>
            <div class="wrap">
                <p class="eyebrow"><?= te('about.approach.eyebrow') ?></p>
                <h2><?= te('about.approach.title') ?></h2>
                <p class="muted"><?= te('about.approach.sub') ?></p>
                <div class="steps">
                    <article class="step">
                        <p class="n">01</p>
                        <h3><?= te('about.approach.1.title') ?></h3>
                        <p><?= te('about.approach.1.text') ?></p>
                    </article>
                    <article class="step">
                        <p class="n">02</p>
                        <h3><?= te('about.approach.2.title') ?></h3>
                        <p><?= te('about.approach.2.text') ?></p>
                    </article>
                    <article class="step">
                        <p class="n">03</p>
                        <h3><?= te('about.approach.3.title') ?></h3>
                        <p><?= te('about.approach.3.text') ?></p>
                    </article>
                </div>
            </div>
        </section>

        <!-- ENGAGEMENTS -->
        <section class="commit">
            <div class="wrap">
                <div class="intro">
                    <p class="eyebrow"><?= te('about.commit.eyebrow') ?></p>
                    <h2><?= te('about.commit.title1') ?><br><?= te('about.commit.title2') ?></h2>
                    <p><?= te('about.commit.text') ?></p>
                </div>
                <dl>
                    <div>
                        <dt><?= te('about.commit.1.title') ?></dt>
                        <dd><?= te('about.commit.1.text') ?></dd>
                    </div>
                    <div>
                        <dt><?= te('about.commit.2.title') ?></dt>
                        <dd><?= te('about.commit.2.text') ?></dd>
                    </div>
                    <div>
                        <dt><?= te('about.commit.3.title') ?></dt>
                        <dd><?= te('about.commit.3.text') ?></dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- APPEL À L'ACTION -->
        <div class="final">
            <div class="wrap">
                <h2><?= te('about.final.title') ?></h2>
                <p><?= te('about.final.text') ?></p>
                <a class="btn btn-black" href="quiz.php"><?= te('about.final.button') ?></a>
            </div>
        </div>
    </main>

<?php render('footer'); ?>

</body>

</html>
