<?php
// Page-specific variables
$pageTitle       = 'Team Portfolio - Ignacio | Dizon | Selda';
$pageDescription = 'Team portfolio of three Information Systems students.';
$bodyClass       = 'index-page';
$activeNav       = 'hero';
?>

<?= $this->include('includes/header') ?>

<header id="header" class="header dark-background d-flex flex-column">
    <?= $this->include('includes/sidebar') ?>
</header>

<main class="main">

    <!-- ==================== HERO ==================== -->
    <section id="hero" class="hero section dark-background">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2>Our Team</h2>
            <p>We are <span class="typed" data-typed-items="Technical Writer, System Analyst, Programmer, Problem Solvers">Technical Writer</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
            <p style="margin-top: 1rem; font-size: 1.1rem; color: #ddd;">
                Katrina Joyce Ignacio &nbsp;|&nbsp; Janon Timothy Dizon &nbsp;|&nbsp; Mark Benedict Selda
            </p>
        </div>
    </section>

    <!-- ==================== SHOWCASE (3 PICTURES) ==================== -->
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

    <!-- ==================== TEAM STATS ==================== -->
    <section id="stats" class="stats section dark-background" style="background-color: #040b14; padding: 40px 0;">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 text-center">

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item">
                        <i class="bi bi-people" style="color: #149ddd; font-size: 40px; margin-bottom: 10px; display: block;"></i>
                        <span data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="1" class="purecounter" style="color: #fff; font-size: 36px; font-weight: bold;"></span>
                        <p style="color: #a8a9b4;"><strong>Team Members</strong></p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item">
                        <i class="bi bi-kanban" style="color: #149ddd; font-size: 40px; margin-bottom: 10px; display: block;"></i>
                        <span data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="1" class="purecounter" style="color: #fff; font-size: 36px; font-weight: bold;"></span>
                        <p style="color: #a8a9b4;"><strong>Major Projects</strong></p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item">
                        <i class="bi bi-award" style="color: #149ddd; font-size: 40px; margin-bottom: 10px; display: block;"></i>
                        <span data-purecounter-start="0" data-purecounter-end="1" data-purecounter-duration="1" class="purecounter" style="color: #fff; font-size: 36px; font-weight: bold;"></span>
                        <p style="color: #a8a9b4;"><strong>Certification</strong></p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item">
                        <i class="bi bi-heart" style="color: #149ddd; font-size: 40px; margin-bottom: 10px; display: block;"></i>
                        <span data-purecounter-start="0" data-purecounter-end="100" data-purecounter-duration="1" class="purecounter" style="color: #fff; font-size: 36px; font-weight: bold;"></span><span style="color: #fff; font-size: 36px; font-weight: bold;">%</span>
                        <p style="color: #a8a9b4;"><strong>Dedication</strong></p>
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

    <!-- ==================== OUR PROCESS ==================== -->
    <section id="process" class="section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Our Development Process</h2>
            <p>How we collaborate to turn ideas into functional systems.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center text-center">
                
                <div class="col-lg-3 col-md-6">
                    <div class="service-item p-4 h-100" style="background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <h1 class="text-primary mb-3">1</h1>
                        <h4 class="mb-2">Documentation</h4>
                        <p class="small text-muted">Katrina leads the planning, requirement gathering, and writing of project workflows.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="service-item p-4 h-100" style="background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <h1 class="text-primary mb-3">2</h1>
                        <!-- FIXED THE AMPERSAND HERE -->
                        <h4 class="mb-2">Analysis &amp; Design</h4>
                        <p class="small text-muted">Janon designs the system architecture, DFDs, ERDs, and process models.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="service-item p-4 h-100" style="background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <h1 class="text-primary mb-3">3</h1>
                        <h4 class="mb-2">Development</h4>
                        <p class="small text-muted">Mark builds the software, writing clean code in C#, Java, or Web technologies.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="service-item p-4 h-100" style="background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                        <h1 class="text-primary mb-3">4</h1>
                        <h4 class="mb-2">Testing</h4>
                        <p class="small text-muted">We test the system together to ensure it is bug-free, secure, and user-friendly.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== KATRINA ==================== -->
    <section id="katrina" class="resume section">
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

                    <h3 class="resume-title">Technical Skills & Technologies</h3>
                    <div class="resume-item">
                        <h4>Documentation & Writing</h4>
                        <p class="mb-3">Technical Writing, System Documentation, User Manuals, Project Proposals</p>

                        <h4>Project Management</h4>
                        <p class="mb-3">Agile Methodologies, Workflow Planning, Team Leadership, Task Delegation</p>

                        <h4>Analysis & Modeling</h4>
                        <p class="mb-3">Requirements Gathering, Process Modeling (Use Cases, DFDs)</p>

                        <h4>Tools & Software</h4>
                        <p>Microsoft Office Suite, Google Workspace, Basic Troubleshooting</p>
                    </div>

                    <h3 class="resume-title">Languages</h3>
                    <div class="resume-item">
                        <ul>
                            <li>English (Fluent)</li>
                            <li>Filipino (Native)</li>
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
    <section id="janon" class="resume section light-background">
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

                    <h3 class="resume-title">Technical Skills & Technologies</h3>
                    <div class="resume-item">
                        <h4>Programming Languages</h4>
                        <p class="mb-3">C, C#, Java, JavaScript</p>

                        <h4>Frontend Development</h4>
                        <p class="mb-3">HTML, CSS, JavaScript</p>

                        <h4>System Analysis & Design</h4>
                        <p class="mb-3">Data Flow Diagrams (DFD), Entity Relationship Diagrams (ERD), Use Cases, Process Modeling</p>

                        <h4>Development Tools</h4>
                        <p class="mb-3">Visual Studio, VS Code, Prototyping/Wireframing Tools</p>

                        <h4>Soft Skills</h4>
                        <p>Analytical Thinking, Adaptability, Communication Skills, Team Collaboration, Time Management</p>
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
    <section id="mark" class="resume section">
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

                    <h3 class="resume-title">Technical Skills & Technologies</h3>
                    <div class="resume-item">
                        <h4>Programming Languages</h4>
                        <p class="mb-3">Java, C#, C, Visual Basic, JavaScript</p>

                        <h4>Frontend Development</h4>
                        <p class="mb-3">HTML, CSS, JavaScript</p>

                        <h4>Backend Development</h4>
                        <p class="mb-3">Java (OOP), C# (.NET)</p>

                        <h4>Database Management</h4>
                        <p class="mb-3">SQL, CRUD Operations, Database Connectivity</p>
                        
                        <h4>Development Tools</h4>
                        <p class="mb-3">Notepad++, Visual Studio, Eclipse, VS Code, Unity</p>

                        <h4>Software & Frameworks</h4>
                        <p>Unity (Mobile Game Development), .NET Framework</p>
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

    <!-- ==================== TEAM PROJECTS ==================== -->
    <section id="projects" class="portfolio section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Team Projects</h2>
            <p>A showcase of the academic systems and applications we have built together as a team.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">

                <!-- Project 1 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="team-photo-card h-100">
                        <div class="team-photo-wrap mb-3" style="aspect-ratio: 16/9;">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1000&auto=format&fit=crop" alt="Campus Enrollment System" class="img-fluid">
                        </div>
                        <h4 class="mb-2">Campus Enrollment System</h4>
                        <p class="text-muted small mb-3">
                            <strong>Roles:</strong> Project Manager (Katrina), System Analyst (Janon), Lead Developer (Mark)
                        </p>
                        <p class="small">
                            A web-based system designed to streamline the enrollment process for Senior High School students, featuring real-time status updates and automated document verification.
                        </p>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="team-photo-card h-100">
                        <div class="team-photo-wrap mb-3" style="aspect-ratio: 16/9;">
                            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1000&auto=format&fit=crop" alt="Math Mobile Game" class="img-fluid">
                        </div>
                        <h4 class="mb-2">MathQuest Mobile Game</h4>
                        <p class="text-muted small mb-3">
                            <strong>Roles:</strong> Technical Writer (Katrina), System Designer (Janon), Game Developer (Mark)
                        </p>
                        <p class="small">
                            An interactive 2D mobile game developed for the Mathematics Department to help students practice problem-solving skills through gamification and rewarding level systems.
                        </p>
                    </div>
                </div>

                <!-- Project 3 (Faculty CRUD) -->
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="team-photo-card h-100">
                        <div class="team-photo-wrap mb-3" style="aspect-ratio: 16/9;">
                            <img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?q=80&w=1000&auto=format&fit=crop" alt="Faculty Management System" class="img-fluid">
                        </div>
                        <h4 class="mb-2">Faculty Management System</h4>
                        <p class="text-muted small mb-3">
                            <strong>Roles:</strong> Documentation Lead (Katrina), Database Architect (Janon), C# Programmer (Mark)
                        </p>
                        <p class="small">
                            A C# desktop application integrated with a SQL database. The system features full CRUD (Create, Read, Update, Delete) functionality, allowing administrators to seamlessly add new faculty members, view staff directories, update records, and remove entries.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== CERTIFICATIONS ==================== -->
    <section id="certifications" class="section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Certifications & Achievements</h2>
            <p>Professional development and skills validation completed by our team.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 justify-content-center">
                
                <!-- CSS Certificate -->
                <div class="col-lg-6 col-md-8">
                    <div class="team-photo-card text-center h-100">
                        <div class="p-4">
                            <i class="bi bi-award" style="font-size: 50px; color: #149ddd;"></i>
                            <h4 class="mt-3">CSS Certificate</h4>
                            <p class="text-muted">Issued to: Katrina Joyce Ignacio, Janon Timothy Dizon, & Mark Benedict Selda</p>
                            <p class="small">Successfully completed the CSS (Customer Service Skills) Training and Assessment, validating our ability to deliver exceptional client communication and support.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== GITHUB CTA ==================== -->
    <section id="github-cta" class="section text-center" style="background-color: #040b14; color: #fff;">
        <div class="container" data-aos="zoom-in">
            <i class="bi bi-github" style="font-size: 50px; color: #149ddd;"></i>
            <h2 class="text-white mt-3 mb-4">Want to see the source code?</h2>
            <p class="mb-4" style="color: #a8a9b4;">This portfolio is built using CodeIgniter 4 and Bootstrap. We manage our code using Git.</p>
            <a href="https://github.com/Benedict12355/portfolio-jkb" target="_blank" class="btn btn-primary btn-lg px-5 py-3">
                Visit Our GitHub Repository
            </a>
        </div>
    </section>

    <!-- ==================== CONTACT ==================== -->
    <section id="contact" class="contact section light-background">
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