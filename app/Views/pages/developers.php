<?php
$pageTitle = 'Developer Info - Ignacio, Dizon & Selda';
$pageDescription = 'Details about the team members behind this portfolio.';
$bodyClass = 'developers-page';
?>

<?= $this->include('includes/header') ?>

<main id="main">
    <section class="section" aria-labelledby="dev-title">
        <div class="wrap split">
            <div class="split-head">
                <h2 id="dev-title">Developer Info</h2>
                <p>Meet the group behind this CodeIgniter 4 portfolio project.</p>
            </div>

            <div class="profile-main">
                <div class="block">
                    <h3>Group Members</h3>

                    <div class="entry">
                        <div class="entry-head"><h4>Katrina Joyce Ignacio</h4><span class="when">Technical Writer / Project Manager</span></div>
                        <p class="where">Email: <a href="mailto:katrinajoyceignacio@gmail.com">katrinajoyceignacio@gmail.com</a> | Phone: 0928 869 7809 / 0985 398 78562</p>
                        <ul>
                            <li>Specializes in organizing, documenting, and communicating project plans and workflows.</li>
                            <li>Leads the planning and requirement gathering phases of development.</li>
                        </ul>
                    </div>

                    <div class="entry">
                        <div class="entry-head"><h4>Janon Timothy A. Dizon</h4><span class="when">System Analyst</span></div>
                        <p class="where">Email: <a href="mailto:dizonjanon220@gmail.com">dizonjanon220@gmail.com</a> | Phone: +63 992 886 3678</p>
                        <ul>
                            <li>Designs system architecture, Data Flow Diagrams (DFDs), Entity Relationship Diagrams (ERDs), and process models.</li>
                            <li>Analyzes project requirements and identifies system objectives.</li>
                        </ul>
                    </div>

                    <div class="entry">
                        <div class="entry-head"><h4>Mark Benedict Selda</h4><span class="when">Programmer</span></div>
                        <p class="where">Email: <a href="mailto:markbenedictselda8@gmail.com">markbenedictselda8@gmail.com</a> | Phone: 0910 097 8630</p>
                        <ul>
                            <li>Builds software using C#, Java, and web technologies.</li>
                            <li>Experienced in database-driven applications, CRUD operations, and mobile game development.</li>
                        </ul>
                    </div>
                </div>

                <div class="block">
                    <h3>About This Project</h3>
                    <p class="prose">This portfolio is a CodeIgniter 4 web application managed with Git and deployed via GitHub. It demonstrates routing, controllers, views, and form validation without saving to a database.</p>
                    <p class="source" style="margin-top: 1rem;"><a href="https://github.com/Benedict12355/portfolio-jkb" target="_blank" rel="noopener">View source code on GitHub</a></p>
                </div>
            </div>
        </div>
    </section>
</main>

<?= $this->include('includes/footer') ?>