<?php
$pageTitle = 'Contact - Ignacio, Dizon & Selda';
$pageDescription = 'Contact information and message form for our team.';
$bodyClass = 'contact-page';
?>

<?= $this->include('includes/header') ?>

<main id="main">
    <section class="section" aria-labelledby="contact-title">
        <div class="wrap split">
            <div class="split-head">
                <h2 id="contact-title">Contact us</h2>
                <p>Reach out to any team member for collaboration or opportunities.</p>
            </div>

            <div>
                <table class="contacts">
                    <thead>
                        <tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Phone</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Katrina Joyce Ignacio <span class="role">Technical Writer</span></th>
                            <td><a href="mailto:katrinajoyceignacio@gmail.com">katrinajoyceignacio@gmail.com</a></td>
                            <td class="tel"><a href="tel:+639288697809">0928 869 7809</a></td>
                        </tr>
                        <tr>
                            <th scope="row">Janon Timothy Dizon <span class="role">System Analyst</span></th>
                            <td><a href="mailto:dizonjanon220@gmail.com">dizonjanon220@gmail.com</a></td>
                            <td class="tel"><a href="tel:+639928863678">+63 992 886 3678</a></td>
                        </tr>
                        <tr>
                            <th scope="row">Mark Benedict Selda <span class="role">Programmer</span></th>
                            <td><a href="mailto:markbenedictselda8@gmail.com">markbenedictselda8@gmail.com</a></td>
                            <td class="tel"><a href="tel:+639100978630">0910 097 8630</a></td>
                        </tr>
                    </tbody>
                </table>

                <div class="block" style="margin-top: 3rem;">
                    <h3>Send us a message</h3>
                    
                    <?php if(session()->getFlashdata('success')): ?>
                        <div style="padding: 1rem; background: #e2edeb; color: #1e6b73; border-radius: 6px; margin-bottom: 1.5rem;">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(session()->getFlashdata('errors')): ?>
                        <div style="padding: 1rem; background: #fce8e8; color: #a12222; border-radius: 6px; margin-bottom: 1.5rem;">
                            <ul style="margin: 0; padding-left: 1.2rem;">
                            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('contact/submit') ?>" method="POST" style="display: grid; gap: 1rem; max-width: 36rem;">
                        <?= csrf_field() ?>
                        <div>
                            <label for="name" style="display: block; font-weight: 500; margin-bottom: 0.4rem;">Your Name</label>
                            <input type="text" id="name" name="name" value="<?= old('name') ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid #d9ddd8; border-radius: 6px; font-family: inherit;">
                        </div>
                        <div>
                            <label for="email" style="display: block; font-weight: 500; margin-bottom: 0.4rem;">Your Email</label>
                            <input type="email" id="email" name="email" value="<?= old('email') ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid #d9ddd8; border-radius: 6px; font-family: inherit;">
                        </div>
                        <div>
                            <label for="message" style="display: block; font-weight: 500; margin-bottom: 0.4rem;">Message</label>
                            <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 0.6rem; border: 1px solid #d9ddd8; border-radius: 6px; font-family: inherit;"><?= old('message') ?></textarea>
                        </div>
                        <div>
                            <button type="submit" style="background: #1e6b73; color: #fff; border: none; padding: 0.75rem 1.5rem; border-radius: 6px; font-weight: 500; cursor: pointer; font-family: inherit;">Send Message</button>
                        </div>
                    </form>
                </div>

                <p class="source" style="margin-top: 2rem;">This portfolio is built with CodeIgniter 4 and managed with Git. <a href="https://github.com/Benedict12355/portfolio-jkb" target="_blank" rel="noopener">See the source code on GitHub</a></p>
            </div>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>