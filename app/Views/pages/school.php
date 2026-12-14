<?php
$pageTitle = 'Our School - City College of Calapan';
$pageDescription = 'Vision, Mission, Philosophy, and Core Values of City College of Calapan.';
$bodyClass = 'school-page';
?>

<?= $this->include('includes/header') ?>

<main id="main">
    <section class="section" aria-labelledby="school-title">
        <div class="wrap split">
            <div class="split-head">
                <h2 id="school-title">Our School</h2>
                <p>City College of Calapan — Vision, Mission, Philosophy, and Core Values.</p>
            </div>

            <div class="profile-main">
                <div class="block">
                    <h3>Vision</h3>
                    <p class="prose">Center of quality and equitable education in the 21st century for environmentally responsible, culture advocate, morally upright, and empowered citizen.</p>
                </div>

                <div class="block">
                    <h3>Mission</h3>
                    <ul class="plain">
                        <li>To provide opportunities and learning environment that nurtures critical thinking and innovation, interdisciplinary studies and global perspective into industry-alligned curricula.</li>
                        <li>To conduct and disseminate research on diverse issues for the progress of Calapan City and in response to the UN Sustainable Development Goals.</li>
                        <li>To deliver responsive and sustainable extension services to address the diverse needs of communities through collaboration with partners and stakeholders.</li>
                    </ul>
                </div>

                <div class="block">
                    <h3>Philosophy</h3>
                    <p class="prose">A diverse and empowered community of transformed self-determined life-long learning.</p>
                </div>

                <div class="block">
                    <h3>Core Values</h3>
                    <p class="prose">Catalyst of Community Change through Discipline, Leadership, and Character.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>