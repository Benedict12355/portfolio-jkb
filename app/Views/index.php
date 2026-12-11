<?php
$pageTitle       = 'Team Portfolio';
$bodyClass       = 'index-page';
?>

<?= $this->include('includes/header') ?>

<!-- Wrap the sidebar in the header tag -->
<header id="header" class="header dark-background d-flex flex-column">
    <?= $this->include('includes/sidebar') ?>
</header>

<main class="main">

    <!-- ==================== HERO (No Background Image) ==================== -->
    <section id="hero" class="hero section dark-background">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2>Our Team</h2>
            <p>We are <span class="typed" data-typed-items="Technical Writer, System Analyst, Programmer, Problem Solvers">Technical Writer</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
            <p style="margin-top: 1rem; font-size: 1.1rem; color: #ddd;">
                Katrina Joyce Ignacio &nbsp;|&nbsp; Janon Timothy Dizon &nbsp;|&nbsp; Mark Benedict Selda
            </p>
        </div>
    </section>

    <!-- ==================== SHOWCASE (The ONLY 3 Pictures) ==================== -->
    <section id="showcase" class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Meet the Team</h2>
            <p>Three students with complementary skills, working together to deliver complete system solutions.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">

                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="team-photo-card text-center h-100">
                        <div class="team-photo-wrap">
                            <img src="<?= base_url('assets/img/katrina.jpg') ?>" alt="Katrina Joyce Ignacio" class="img-fluid">
                        </div>
                        <h4 class="mt-3">Katrina Joyce Ignacio</h4>
                        <p class="text-muted mb-2">Technical Writer</p>
                        <a href="#katrina" class="btn btn-sm btn-outline-primary">View Profile</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="team-photo-card text-center h-100">
                        <div class="team-photo-wrap">
                            <img src="<?= base_url('assets/img/janon.jpg') ?>" alt="Janon Timothy Dizon" class="img-fluid">
                        </div>
                        <h4 class="mt-3">Janon Timothy Dizon</h4>
                        <p class="text-muted mb-2">System Analyst</p>
                        <a href="#janon" class="btn btn-sm btn-outline-primary">View Profile</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="team-photo-card text-center h-100">
                        <div class="team-photo-wrap">
                            <img src="<?= base_url('assets/img/mark.jpg') ?>" alt="Mark Benedict Selda" class="img-fluid">
                        </div>
                        <h4 class="mt-3">Mark Benedict Selda</h4>
                        <p class="text-muted mb-2">Programmer</p>
                        <a href="#mark" class="btn btn-sm btn-outline-primary">View Profile</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== TEAM OVERVIEW (Text Only) ==================== -->
    <section id="team" class="about section">
        <div class="container section-title" data-aos="fade-up">
            <h2>The Team</h2>
            <p>A group of Information Systems students with complementary skills in technical writing, system analysis, and software development.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="resume-item text-center h-100">
                        <h4>Katrina Joyce Ignacio</h4>
                        <p><em>Technical Writer</em></p>
                        <p class="small">Specializes in organizing and communicating project plans, workflows, and documentation.</p>
                        <a href="#katrina" class="btn btn-sm btn-outline-primary">View Profile</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="resume-item text-center h-100">
                        <h4>Janon Timothy Dizon</h4>
                        <p><em>System Analyst</em></p>
                        <p class="small">Skilled in programming, system documentation, process modeling, and solution design.</p>
                        <a href="#janon" class="btn btn-sm btn-outline-primary">View Profile</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="resume-item text-center h-100">
                        <h4>Mark Benedict Selda</h4>
                        <p><em>Programmer</em></p>
                        <p class="small">Experienced in software, web, and mobile app development with a focus on functional solutions.</p>
                        <a href="#mark" class="btn btn-sm btn-outline-primary">View Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== KATRINA ==================== -->
    <section id="katrina" class="resume section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Katrina Joyce Ignacio</h2>
            <p><strong>Technical Writer</strong> — An innovative Information Systems student experienced in organizing, documenting, and communicating project plans, workflows, and results in System Analysis and Design.</p>
        </div>

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="resume-title">Contact</h3>
                    <div class="resume-item">
                        <ul>
                            <li><i class="bi bi-telephone"></i> 0928 869 7809 / 0985 398 78562</li>
                            <li><i class="bi bi-envelope"></i> katrinajoyceignacio@gmail.com</li>
                            <li><i class="bi bi-geo-alt"></i> Sitio Dalig, Brgy. Batino, Calapan City, Oriental Mindoro 5200</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Skills</h3>
                    <div class="resume-item">
                        <ul>
                            <li>Technical Writing</li>
                            <li>Project Management</li>
                            <li>Creativity</li>
                            <li>Basic Troubleshooting</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Languages</h3>
                    <div class="resume-item">
                        <ul>
                            <li>English</li>
                            <li>Filipino</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="resume-title">Experience</h3>
                    <div class="resume-item">
                        <h4>Project Manager</h4>
                        <h5>2025 – 2026</h5>
                        <p><em>System Analysis and Design Course</em></p>
                        <ul>
                            <li>Led a team of members to plan and execute a full project.</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Education</h3>
                    <div class="resume-item">
                        <h4>Bachelor of Science in Information Systems</h4>
                        <h5>2024 – Present</h5>
                        <p><em>City College of Calapan</em></p>
                    </div>
                    <div class="resume-item">
                        <h4>Technical-Vocational-Livelihood Education – Agri-Fishery Arts</h4>
                        <h5>2022 – 2024</h5>
                        <p><em>Managpi National High School</em></p>
                    </div>

                    <h3 class="resume-title">Achievements</h3>
                    <div class="resume-item">
                        <ul>
                            <li><strong>With Honors</strong> — 2019–2020, 2021–2022</li>
                            <li><strong>With High Honors</strong> — 2022–2023</li>
                            <li><strong>NC II Passer</strong> — 2023–2024</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">References</h3>
                    <div class="resume-item">
                        <ul>
                            <li>Lotis A. Lopez — Secondary Public Teacher / Master Teacher I — 0926 522 0237</li>
                            <li>Apple Joyce Malapote — Professional Trainer — 0935 638 3213</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== JANON ==================== -->
    <section id="janon" class="resume section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Janon Timothy A. Dizon</h2>
            <p><strong>System Analyst</strong> — Specializing in computer programming with skills in C, C#, Java, and JavaScript, as well as web design and system development.</p>
        </div>

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="resume-title">Contact</h3>
                    <div class="resume-item">
                        <ul>
                            <li><i class="bi bi-telephone"></i> +63 992 886 3678</li>
                            <li><i class="bi bi-envelope"></i> dizonjanon220@gmail.com</li>
                            <li><i class="bi bi-geo-alt"></i> Quezon Dr, Salong, Calapan</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Skills</h3>
                    <div class="resume-item">
                        <ul>
                            <li>Web Development</li>
                            <li>Programming Fundamentals</li>
                            <li>Analytical Thinking</li>
                            <li>Adaptability</li>
                            <li>Process Modeling</li>
                            <li>Communication Skills</li>
                            <li>Team Collaboration</li>
                            <li>Prototyping / Wireframing</li>
                            <li>Time Management</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Languages</h3>
                    <div class="resume-item">
                        <ul>
                            <li>English (Basic)</li>
                            <li>Filipino (Native)</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="resume-title">Profile</h3>
                    <div class="resume-item">
                        <p>Specializing in computer programming, with skills in C, C#, Java, and JavaScript, as well as web design and system development. A quick learner who easily understands new concepts, analyzes requirements, and adapts to different system processes — contributing effectively to system analysis, documentation, and solution design.</p>
                    </div>

                    <h3 class="resume-title">Experience</h3>
                    <div class="resume-item">
                        <h4>Admin Assistant (Work Immersion)</h4>
                        <h5>2024</h5>
                        <ul>
                            <li>Administered the enrollment process for incoming Senior High School students while managing and updating academic status and records.</li>
                            <li>Facilitated completion and submission of requirements related to personal academic records and documentation.</li>
                            <li>Supported development of an online enrollment form and a real-time status update system for employer use.</li>
                        </ul>
                    </div>
                    <div class="resume-item">
                        <h4>System Analyst (Academic Project)</h4>
                        <h5>2025 – 2026</h5>
                        <ul>
                            <li>Analyzed project requirements by gathering user needs and identifying system objectives.</li>
                            <li>Created system documentation including use cases, process flows, and requirement specifications.</li>
                            <li>Designed system models such as Data Flow Diagrams (DFD) and Entity Relationship Diagrams (ERD).</li>
                            <li>Collaborated with team members to improve system functionality and user experience.</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Education</h3>
                    <div class="resume-item">
                        <h4>Secondary School</h4>
                        <h5>2017 – 2024</h5>
                        <p><em>Oriental Mindoro National High School</em></p>
                    </div>
                    <div class="resume-item">
                        <h4>Primary School</h4>
                        <h5>2012 – 2017</h5>
                        <p><em>Salong Elementary School</em></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== MARK ==================== -->
    <section id="mark" class="resume section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Mark Benedict Selda</h2>
            <p><strong>Programmer</strong> — Motivated Information Technology student with experience in software development, web development, database projects, and mobile application development.</p>
        </div>

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="resume-title">Contact</h3>
                    <div class="resume-item">
                        <ul>
                            <li><i class="bi bi-telephone"></i> 0910 097 8630</li>
                            <li><i class="bi bi-envelope"></i> markbenedictselda8@gmail.com</li>
                            <li><i class="bi bi-geo-alt"></i> Lalud, Calapan City</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Programming Languages</h3>
                    <div class="resume-item">
                        <ul>
                            <li>Java</li>
                            <li>C#</li>
                            <li>C</li>
                            <li>Visual Basic</li>
                            <li>JavaScript</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Development Tools</h3>
                    <div class="resume-item">
                        <ul>
                            <li>Notepad++</li>
                            <li>Visual Studio</li>
                            <li>Eclipse</li>
                            <li>VS Code</li>
                            <li>Unity</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Soft Skills</h3>
                    <div class="resume-item">
                        <ul>
                            <li>Problem Solving</li>
                            <li>Logical Thinking</li>
                            <li>Teamwork</li>
                            <li>Adaptability</li>
                            <li>Attention to Detail</li>
                            <li>Continuous Learning</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="resume-title">Experience</h3>
                    <div class="resume-item">
                        <h4>Mobile Game Developer (Work Immersion Project)</h4>
                        <h5>2024 – 2025</h5>
                        <ul>
                            <li>Participated in the development of a mathematics mobile game for the OMNHS Mathematics Department.</li>
                            <li>Assisted in application design and implementation.</li>
                            <li>Collaborated with team members during development and testing phases.</li>
                            <li>Contributed ideas for improving user experience and functionality.</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Academic Projects</h3>
                    <div class="resume-item">
                        <h4>Java Programming Projects</h4>
                        <h5>2024 – 2025</h5>
                        <p><em>Grade 11, 1st Year, and 2nd Year College</em></p>
                        <ul>
                            <li>Developed applications using Java fundamentals and object-oriented programming concepts.</li>
                            <li>Implemented user input handling, calculations, and file operations.</li>
                        </ul>
                    </div>
                    <div class="resume-item">
                        <h4>Web-Based System Project</h4>
                        <p><em>Grade 12 and 1st Year College</em></p>
                        <ul>
                            <li>Developed web applications using HTML, CSS, and JavaScript.</li>
                            <li>Integrated database functionality for storing and managing records.</li>
                        </ul>
                    </div>
                    <div class="resume-item">
                        <h4>C# Database Project</h4>
                        <p><em>Grade 12 and 2nd Year</em></p>
                        <ul>
                            <li>Created database-driven applications using C#.</li>
                            <li>Implemented CRUD (Create, Read, Update, Delete) operations.</li>
                            <li>Worked with database connectivity and user interface design.</li>
                        </ul>
                    </div>

                    <h3 class="resume-title">Education</h3>
                    <div class="resume-item">
                        <h4>Bachelor of Science in Information Systems</h4>
                        <h5>2024 – Present</h5>
                        <p><em>City College of Calapan</em></p>
                    </div>
                    <div class="resume-item">
                        <h4>Technical-Vocational-Livelihood – Information and Communications Technology</h4>
                        <h5>2022 – 2024</h5>
                        <p><em>Oriental Mindoro National High School</em></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CONTACT ==================== -->
    <section id="contact" class="contact section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Contact Us</h2>
            <p>Reach out to any team member for collaboration or opportunities.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">
                <div class="col-lg-4">
                    <div class="info-item d-flex">
                        <i class="bi bi-person flex-shrink-0"></i>
                        <div>
                            <h3>Katrina Joyce Ignacio</h3>
                            <p>katrinajoyceignacio@gmail.com<br>0928 869 7809</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-item d-flex">
                        <i class="bi bi-person flex-shrink-0"></i>
                        <div>
                            <h3>Janon Timothy Dizon</h3>
                            <p>dizonjanon220@gmail.com<br>+63 992 886 3678</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-item d-flex">
                        <i class="bi bi-person flex-shrink-0"></i>
                        <div>
                            <h3>Mark Benedict Selda</h3>
                            <p>markbenedictselda8@gmail.com<br>0910 097 8630</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?= $this->include('includes/footer') ?>