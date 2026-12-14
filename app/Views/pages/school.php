<?php
$pageTitle = 'Our School - City College of Calapan';
$pageDescription = 'Vision, Mission, Philosophy, and Core Values of City College of Calapan.';
$bodyClass = 'school-page';
?>

<?= $this->include('includes/header') ?>

<main id="main">
    <div class="wrap">
        <header class="page-head">
            <h1 id="school-title">Our School</h1>
            <p>City College of Calapan — Vision, Mission, Philosophy, and Core Values.</p>
        </header>

        <section class="profile-main" aria-labelledby="school-title" style="max-width: 46rem;">
            <div class="group">
                <h3>Vision</h3>
                <div class="list glass">
                    <div class="row row-icon">
                        <span class="tile tile-blue"><?= icon('eye') ?></span>
                        <div><p class="prose">Center of quality and equitable education in the 21st century for environmentally responsible, culture advocate, morally upright, and empowered citizen.</p></div>
                    </div>
                </div>
            </div>

            <div class="group">
                <h3>Mission</h3>
                <div class="list glass">
                    <div class="row row-icon">
                        <span class="tile tile-green"><?= icon('flag') ?></span>
                        <div><p>To provide opportunities and learning environment that nurtures critical thinking and innovation, interdisciplinary studies and global perspective into industry-alligned curricula.</p></div>
                    </div>
                    <div class="row row-icon">
                        <span class="tile tile-green"><?= icon('flag') ?></span>
                        <div><p>To conduct and disseminate research on diverse issues for the progress of Calapan City and in response to the UN Sustainable Development Goals.</p></div>
                    </div>
                    <div class="row row-icon">
                        <span class="tile tile-green"><?= icon('flag') ?></span>
                        <div><p>To deliver responsive and sustainable extension services to address the diverse needs of communities through collaboration with partners and stakeholders.</p></div>
                    </div>
                </div>
            </div>

            <div class="group">
                <h3>Philosophy</h3>
                <div class="list glass">
                    <div class="row row-icon">
                        <span class="tile tile-purple"><?= icon('book') ?></span>
                        <div><p class="prose">A diverse and empowered community of transformed self-determined life-long learning.</p></div>
                    </div>
                </div>
            </div>

            <div class="group">
                <h3>Core Values</h3>
                <div class="list glass">
                    <div class="row row-icon">
                        <span class="tile tile-pink"><?= icon('heart') ?></span>
                        <div><p class="prose">Catalyst of Community Change through Discipline, Leadership, and Character.</p></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?= $this->include('includes/footer') ?>
