<?php require_once __DIR__ . '/../functions.php'; ?>

<!DOCTYPE html>
<html lang="<?= getLanguage() ?>">

<?php render('head', [
    'title'       => t('index.title') . ' | FYNJ',
    'description' => t('index.description'),
    'css'         => 'accueil',
]); ?>

<body>

    <?php render('header', ['current' => 'index.php']); ?>

    <main>
        <!-- HERO -->
        <section class="hero">
            <div class="wrap">
                <div>
                    <span class="badge"><?= te('index.badge') ?></span>
                    <h1>Find Your Numeric Job</h1>
                    <p class="lead"><?= te('index.lead') ?></p>
                    <div class="cta">
                        <a class="btn btn-red" href="quiz.php"><?= te('index.cta_quiz') ?></a>
                        <a class="btn btn-white" href="#metiers"><?= te('index.cta_jobs') ?></a>
                    </div>
                    <div class="proof">
                        <div class="avatars" aria-hidden="true">
                            <span class="avatar--orange"></span>
                            <span class="avatar--violet"></span>
                            <span class="avatar--red"></span>
                        </div>
                        <span><?= te('index.proof_tested', ['count' => 38]) ?></span>
                        <span><?= te('index.proof_data') ?></span>
                    </div>
                </div>

                <div class="hero-card">
                    <span class="tag"><?= te('index.card.tag') ?></span>
                    <h2><?= te('index.card.profile') ?></h2>
                    <div class="bars">
                        <div><b><?= te('index.card.creativity') ?> <span>92%</span></b><em style="--v: 92%"></em></div>
                        <div><b><?= te('index.card.analysis') ?> <span>78%</span></b><em style="--v: 78%"></em></div>
                        <div><b><?= te('index.card.human') ?> <span>64%</span></b><em class="bar--red" style="--v: 64%"></em></div>
                    </div>
                    <div class="match">
                        <small><?= te('index.compatible', ['percent' => 94]) ?></small>
                        <strong>UX Designer</strong>
                        <span><?= te('index.card.strength') ?></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- CHIFFRES CLÉS -->
        <div class="stats">
            <div class="wrap">
                <p><strong>24</strong><?= te('index.stats.jobs') ?></p>
                <p><strong>10</strong><?= te('index.stats.fields') ?></p>
                <p><strong>4</strong><?= te('index.stats.criteria') ?></p>
                <p><strong>100%</strong><?= te('index.stats.free') ?></p>
            </div>
        </div>

        <!-- ÉTAPES -->
        <section>
            <div class="wrap">
                <p class="eyebrow"><?= te('index.steps.eyebrow') ?></p>
                <h2 class="title"><?= te('index.steps.title') ?></h2>
                <p class="sub"><?= te('index.steps.sub') ?></p>
                <div class="grid3">
                    <article class="step">
                        <div class="ico" aria-hidden="true">✦</div>
                        <h3><?= te('index.steps.1.title') ?></h3>
                        <p><?= te('index.steps.1.text') ?></p>
                    </article>
                    <article class="step">
                        <div class="ico" aria-hidden="true">◎</div>
                        <h3><?= te('index.steps.2.title') ?></h3>
                        <p><?= te('index.steps.2.text') ?></p>
                    </article>
                    <article class="step">
                        <div class="ico" aria-hidden="true">➜</div>
                        <h3><?= te('index.steps.3.title') ?></h3>
                        <p><?= te('index.steps.3.text') ?></p>
                    </article>
                </div>
            </div>
        </section>

        <!-- MÉTIERS -->
        <section id="metiers" class="jobs">
            <div class="wrap">
                <div class="jobs-head">
                    <h2 class="title"><?= te('index.jobs.title') ?></h2>
                    <a href="catalogue.php"><?= te('index.jobs.all') ?></a>
                </div>
                <div class="grid3">
                    <article class="job">
                        <div class="top">
                            <div><span class="pct"><?= te('index.compatible', ['percent' => 94]) ?></span><h3>UX Designer</h3></div>
                            <button type="button" class="save" aria-label="<?= te('index.jobs.save') ?>">▢</button>
                        </div>
                        <div class="facts">
                            <div><?= te('index.jobs.salary') ?><b>CHF 92k</b></div>
                            <div><?= te('index.jobs.aptitude') ?><b><?= te('index.level.average') ?></b></div>
                            <div><?= te('index.jobs.ai_risk') ?><b><?= te('index.risk.low') ?></b></div>
                        </div>
                        <div class="tags"><span><?= te('index.tag.research') ?></span><span><?= te('index.tag.prototyping') ?></span></div>
                        <div class="foot"><a href="fiche-categorie.php"><?= te('index.jobs.sheet') ?></a><span><?= te('index.jobs.compare') ?></span></div>
                    </article>
                    <article class="job">
                        <div class="top">
                            <div><span class="pct"><?= te('index.compatible', ['percent' => 88]) ?></span><h3>Data Analyst</h3></div>
                            <button type="button" class="save" aria-label="<?= te('index.jobs.save') ?>">▢</button>
                        </div>
                        <div class="facts">
                            <div><?= te('index.jobs.salary') ?><b>CHF 105k</b></div>
                            <div><?= te('index.jobs.aptitude') ?><b><?= te('index.level.high') ?></b></div>
                            <div><?= te('index.jobs.ai_risk') ?><b><?= te('index.risk.medium') ?></b></div>
                        </div>
                        <div class="tags"><span>SQL</span><span><?= te('index.tag.visualization') ?></span></div>
                        <div class="foot"><a href="fiche-categorie.php"><?= te('index.jobs.sheet') ?></a><span><?= te('index.jobs.compare') ?></span></div>
                    </article>
                    <article class="job">
                        <div class="top">
                            <div><span class="pct"><?= te('index.compatible', ['percent' => 86]) ?></span><h3>Creative Technologist</h3></div>
                            <button type="button" class="save" aria-label="<?= te('index.jobs.save') ?>">▢</button>
                        </div>
                        <div class="facts">
                            <div><?= te('index.jobs.salary') ?><b>CHF 96k</b></div>
                            <div><?= te('index.jobs.aptitude') ?><b><?= te('index.level.high') ?></b></div>
                            <div><?= te('index.jobs.ai_risk') ?><b><?= te('index.risk.low') ?></b></div>
                        </div>
                        <div class="tags"><span><?= te('index.tag.creative_code') ?></span><span>3D / XR</span></div>
                        <div class="foot"><a href="fiche-categorie.php"><?= te('index.jobs.sheet') ?></a><span><?= te('index.jobs.compare') ?></span></div>
                    </article>
                </div>
            </div>
        </section>

        <!-- TÉMOIGNAGE -->
        <section class="testi">
            <div class="wrap">
                <div class="photo" role="img" aria-label="<?= te('index.testi.photo_alt', ['name' => 'Sarah Anselmann']) ?>"></div>
                <div>
                    <span class="alert"><?= te('index.testi.badge') ?></span>
                    <blockquote><?= te('index.testi.quote') ?></blockquote>
                    <p class="who"><strong>Sarah Anselmann</strong><span><?= te('index.testi.role') ?></span></p>
                </div>
            </div>
        </section>

        <!-- APPEL À L'ACTION -->
        <div class="final">
            <div class="wrap">
                <h2><?= te('index.final.title') ?></h2>
                <p><?= te('index.final.text') ?></p>
                <a class="btn btn-black" href="quiz.php"><?= te('index.final.button') ?></a>
            </div>
        </div>
    </main>

    <?php render('footer'); ?>

</body>

</html>
