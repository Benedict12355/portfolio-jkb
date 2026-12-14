<?= $this->include('includes/header') ?>

<header id="header" class="header dark-background d-flex flex-column">
    <?= $this->include('includes/sidebar') ?>
</header>

<main class="main">
    <section class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Our Projects</h2>
            <p>Loaded from a sample array.</p>
        </div>
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">
                <?php foreach($projects as $p): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="team-photo-card h-100">
                        <div class="team-photo-wrap mb-3" style="aspect-ratio: 16/9;">
                            <img src="<?= $p['image'] ?>" alt="<?= $p['title'] ?>" class="img-fluid">
                        </div>
                        <h4><?= $p['title'] ?></h4>
                        <p class="text-muted small mb-3"><strong>Roles:</strong> <?= $p['roles'] ?></p>
                        <p class="small"><?= $p['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>