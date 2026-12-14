<?php
$pageTitle = 'Contact - Ignacio, Dizon & Selda';
$pageDescription = 'Contact information and message form for our team.';
$bodyClass = 'contact-page';
$members = [
    ['name' => 'Katrina Joyce Ignacio', 'role' => 'Technical Writer', 'img' => 'katrina.jpg', 'email' => 'katrinajoyceignacio@gmail.com', 'phone' => '0928 869 7809',    'tel' => '+639288697809'],
    ['name' => 'Janon Timothy Dizon',   'role' => 'System Analyst',   'img' => 'janon.jpg',   'email' => 'dizonjanon220@gmail.com',       'phone' => '+63 992 886 3678', 'tel' => '+639928863678'],
    ['name' => 'Mark Benedict Selda',   'role' => 'Programmer',       'img' => 'mark.jpg',    'email' => 'markbenedictselda8@gmail.com',  'phone' => '0910 097 8630',    'tel' => '+639100978630'],
];
$errors = session()->getFlashdata('errors');
?>

<?= $this->include('includes/header') ?>

<main id="main">
    <div class="wrap">
        <header class="page-head">
            <h1 id="contact-title">Contact us</h1>
            <p>Reach out to any team member for collaboration or opportunities.</p>
        </header>

        <ul class="people-contact" aria-labelledby="contact-title">
            <?php foreach ($members as $m): ?>
                <li class="contact-card glass">
                    <img class="avatar" src="<?= base_url('assets/img/' . $m['img']) ?>" alt="" loading="lazy">
                    <h2><?= esc($m['name']) ?></h2>
                    <p class="role"><?= esc($m['role']) ?></p>
                    <p class="detail"><?= esc($m['email']) ?><br><?= esc($m['phone']) ?></p>
                    <div class="actions">
                        <a class="action" href="tel:<?= esc($m['tel'], 'attr') ?>"><?= icon('phone') ?>Call</a>
                        <a class="action" href="mailto:<?= esc($m['email'], 'attr') ?>"><?= icon('mail') ?>Email</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <section class="section form-wrap" aria-labelledby="form-title">
            <div class="group">
                <h3 id="form-title">Send us a message</h3>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="banner banner-ok" role="status">
                        <?= icon('check') ?>
                        <p><?= esc(session()->getFlashdata('success')) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="banner banner-err" role="alert">
                        <?= icon('alert') ?>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('contact/submit') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="list glass">
                        <div class="row field">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" value="<?= esc(old('name') ?? '', 'attr') ?>" placeholder="Juan Dela Cruz" autocomplete="name" required>
                        </div>
                        <div class="row field">
                            <label for="email">Your Email</label>
                            <input type="email" id="email" name="email" value="<?= esc(old('email') ?? '', 'attr') ?>" placeholder="you@example.com" autocomplete="email" required>
                        </div>
                        <div class="row field stack">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Write your message" required><?= esc(old('message') ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-filled">Send Message</button>
                    </div>
                </form>
            </div>

            <p class="source">This portfolio is built with CodeIgniter 4 and managed with Git. <a href="https://github.com/Benedict12355/portfolio-jkb" target="_blank" rel="noopener">See the source code on GitHub</a></p>
        </section>
    </div>
</main>

<?= $this->include('includes/footer') ?>
