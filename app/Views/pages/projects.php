<?php
$pageTitle = $pageTitle ?? 'Projects - Team Portfolio';
$bodyClass = 'projects-page';
?>

<?= $this->include('includes/header') ?>

<main id="main">
    <div class="wrap">
        <header class="page-head">
            <h1 id="projects-title">Our Projects</h1>
            <p>Loaded from a sample array.</p>
        </header>

        <ul class="projects" aria-labelledby="projects-title">
            <?php foreach ($projects as $p): ?>
                <li class="project glass">
                    <img src="<?= esc($p['image'], 'attr') ?>" alt="" width="800" height="500" loading="lazy">
                    <div class="project-text">
                        <h3><?= esc($p['title']) ?></h3>
                        <p><?= esc($p['desc']) ?></p>
                        <dl class="roles">
                            <?php foreach ($p['roles'] as $role => $who): ?>
                                <div><dt><?= esc($role) ?></dt><dd><?= esc($who) ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</main>

<?= $this->include('includes/footer') ?>
