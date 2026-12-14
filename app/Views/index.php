<?php
// Page-specific variables
$pageTitle       = 'Team Portfolio - Ignacio | Dizon | Selda';
$pageDescription = 'Team portfolio of three Information Systems students.';
$bodyClass       = 'index-page';
?>

<?= $this->include('includes/header') ?>

<main id="main">

    <!-- ==================== HERO + PROCESS ==================== -->
    <section id="hero" class="hero" aria-labelledby="hero-title">
        <div class="wrap">
            <h1 id="hero-title">We document, design and build information systems.</h1>
            <p class="lede">Three Information Systems students with complementary skills, working together to deliver complete system solutions.</p>

            <!-- Our development process, drawn as a data flow diagram -->
            <ol class="flow" id="process" aria-label="Our development process">
                <li class="proc glass">
                    <div class="proc-id"><span>1.0</span></div>
                    <div class="proc-body">
                        <h2>Documentation</h2>
                        <p>Planning, requirement gathering and writing of project workflows.</p>
                    </div>
                    <div class="proc-who"><a href="#katrina">Katrina</a></div>
                    <div class="df" aria-hidden="true"><span>requirements</span></div>
                </li>
                <li class="proc glass">
                    <div class="proc-id"><span>2.0</span></div>
                    <div class="proc-body">
                        <h2>Analysis &amp; Design</h2>
                        <p>System architecture, DFDs, ERDs and process models.</p>
                    </div>
                    <div class="proc-who"><a href="#janon">Janon</a></div>
                    <div class="df" aria-hidden="true"><span>system models</span></div>
                </li>
                <li class="proc glass">
                    <div class="proc-id"><span>3.0</span></div>
                    <div class="proc-body">
                        <h2>Development</h2>
                        <p>Clean code in C#, Java or web technologies.</p>
                    </div>
                    <div class="proc-who"><a href="#mark">Mark</a></div>
                    <div class="df" aria-hidden="true"><span>working build</span></div>
                </li>
                <li class="proc glass">
                    <div class="proc-id"><span>4.0</span></div>
                    <div class="proc-body">
                        <h2>Testing</h2>
                        <p>Tested together until it is bug-free, secure and user-friendly.</p>
                    </div>
                    <div class="proc-who">The whole team</div>
                    <div class="df df-back" aria-hidden="true"><span>fixes</span></div>
                </li>
            </ol>
        </div>
    </section>

    <!-- ==================== THE TEAM ==================== -->
    <section id="team" class="section" aria-labelledby="team-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="team-title">The team</h2>
                <p>A group of Information Systems students with complementary skills in technical writing, system analysis, and software development.</p>
            </div>

            <ul class="people">
                <li class="person glass">
                    <img src="<?= base_url('assets/img/katrina.jpg') ?>" alt="Portrait of Katrina Joyce Ignacio" width="1536" height="2048" loading="lazy">
                    <div class="person-text">
                        <h3>Katrina Joyce Ignacio</h3>
                        <p class="role">Technical Writer</p>
                        <p class="sum">Specializes in organizing and communicating project plans, workflows, and documentation.</p>
                        <a class="btn btn-tinted" href="#katrina">View profile</a>
                    </div>
                </li>
                <li class="person glass">
                    <img src="<?= base_url('assets/img/janon.jpg') ?>" alt="Portrait of Janon Timothy Dizon" width="720" height="864" loading="lazy">
                    <div class="person-text">
                        <h3>Janon Timothy Dizon</h3>
                        <p class="role">System Analyst</p>
                        <p class="sum">Skilled in programming, system documentation, process modeling, and solution design.</p>
                        <a class="btn btn-tinted" href="#janon">View profile</a>
                    </div>
                </li>
                <li class="person glass">
                    <img src="<?= base_url('assets/img/mark.jpg') ?>" alt="Portrait of Mark Benedict Selda" width="1080" height="1440" loading="lazy">
                    <div class="person-text">
                        <h3>Mark Benedict Selda</h3>
                        <p class="role">Programmer</p>
                        <p class="sum">Experienced in software, web, and mobile app development with a focus on functional solutions.</p>
                        <a class="btn btn-tinted" href="#mark">View profile</a>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- ==================== KATRINA ==================== -->
    <section id="katrina" class="section" aria-labelledby="katrina-name">
        <div class="wrap profile">
            <aside class="contact-card glass">
                <img class="avatar" src="<?= base_url('assets/img/katrina.jpg') ?>" alt="" width="1536" height="2048" loading="lazy">
                <h2 id="katrina-name">Katrina Joyce Ignacio</h2>
                <p class="role">Technical Writer</p>
                <div class="actions">
                    <a class="action" href="tel:+639288697809"><?= icon('phone') ?>Call</a>
                    <a class="action" href="mailto:katrinajoyceignacio@gmail.com"><?= icon('mail') ?>Email</a>
                </div>
                <p class="sum">An innovative Information Systems student experienced in organizing, documenting, and communicating project plans, workflows, and results in System Analysis and Design.</p>
                <dl class="list">
                    <div class="row kv"><dt>Phone</dt><dd>0928 869 7809 / 0985 398 78562</dd></div>
                    <div class="row kv"><dt>Email</dt><dd><a href="mailto:katrinajoyceignacio@gmail.com">katrinajoyceignacio@gmail.com</a></dd></div>
                    <div class="row kv"><dt>Address</dt><dd>Sitio Dalig, Brgy. Batino, Calapan City, Oriental Mindoro 5200</dd></div>
                    <div class="row kv"><dt>Languages</dt><dd>English (Fluent), Filipino (Native)</dd></div>
                </dl>
            </aside>

            <div class="profile-main">
                <div class="group">
                    <h3>Technical skills &amp; technologies</h3>
                    <dl class="list glass">
                        <div class="row skill"><dt>Documentation &amp; Writing</dt><dd>Technical Writing, System Documentation, User Manuals, Project Proposals</dd></div>
                        <div class="row skill"><dt>Project Management</dt><dd>Agile Methodologies, Workflow Planning, Team Leadership, Task Delegation</dd></div>
                        <div class="row skill"><dt>Analysis &amp; Modeling</dt><dd>Requirements Gathering, Process Modeling (Use Cases, DFDs)</dd></div>
                        <div class="row skill"><dt>Tools &amp; Software</dt><dd>Microsoft Office Suite, Google Workspace, Basic Troubleshooting</dd></div>
                    </dl>
                </div>

                <div class="group">
                    <h3>Experience</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Project Manager</h4><span class="when">2025 – 2026</span></div>
                            <p class="where">System Analysis and Design Course</p>
                            <ul><li>Led a team of members to plan and execute a full project.</li></ul>
                        </div>
                    </div>
                </div>

                <div class="group">
                    <h3>Education</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Bachelor of Science in Information Systems</h4><span class="when">2024 – Present</span></div>
                            <p class="where">City College of Calapan</p>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>Technical-Vocational-Livelihood Education – Agri-Fishery Arts</h4><span class="when">2022 – 2024</span></div>
                            <p class="where">Managpi National High School</p>
                        </div>
                    </div>
                </div>

                <div class="group">
                    <h3>Achievements</h3>
                    <div class="list glass">
                        <div class="row"><div class="row-head"><h4>With Honors</h4><span class="when">2019–2020, 2021–2022</span></div></div>
                        <div class="row"><div class="row-head"><h4>With High Honors</h4><span class="when">2022–2023</span></div></div>
                        <div class="row"><div class="row-head"><h4>NC II Passer</h4><span class="when">2023–2024</span></div></div>
                    </div>
                </div>

                <div class="group">
                    <h3>References</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Lotis A. Lopez</h4><span class="when">0926 522 0237</span></div>
                            <p class="where">Secondary Public Teacher / Master Teacher I</p>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>Apple Joyce Malapote</h4><span class="when">0935 638 3213</span></div>
                            <p class="where">Professional Trainer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== JANON ==================== -->
    <section id="janon" class="section" aria-labelledby="janon-name">
        <div class="wrap profile">
            <aside class="contact-card glass">
                <img class="avatar" src="<?= base_url('assets/img/janon.jpg') ?>" alt="" width="720" height="864" loading="lazy">
                <h2 id="janon-name">Janon Timothy A. Dizon</h2>
                <p class="role">System Analyst</p>
                <div class="actions">
                    <a class="action" href="tel:+639928863678"><?= icon('phone') ?>Call</a>
                    <a class="action" href="mailto:dizonjanon220@gmail.com"><?= icon('mail') ?>Email</a>
                </div>
                <p class="sum">Specializing in computer programming with skills in C, C#, Java, and JavaScript, as well as web design and system development.</p>
                <dl class="list">
                    <div class="row kv"><dt>Phone</dt><dd>+63 992 886 3678</dd></div>
                    <div class="row kv"><dt>Email</dt><dd><a href="mailto:dizonjanon220@gmail.com">dizonjanon220@gmail.com</a></dd></div>
                    <div class="row kv"><dt>Address</dt><dd>Quezon Dr, Salong, Calapan</dd></div>
                    <div class="row kv"><dt>Languages</dt><dd>English (Basic), Filipino (Native)</dd></div>
                </dl>
            </aside>

            <div class="profile-main">
                <div class="group">
                    <h3>Profile</h3>
                    <div class="list glass">
                        <div class="row"><p class="prose">Specializing in computer programming, with skills in C, C#, Java, and JavaScript, as well as web design and system development. A quick learner who easily understands new concepts, analyzes requirements, and adapts to different system processes — contributing effectively to system analysis, documentation, and solution design.</p></div>
                    </div>
                </div>

                <div class="group">
                    <h3>Technical skills &amp; technologies</h3>
                    <dl class="list glass">
                        <div class="row skill"><dt>Programming Languages</dt><dd>C, C#, Java, JavaScript</dd></div>
                        <div class="row skill"><dt>Frontend Development</dt><dd>HTML, CSS, JavaScript</dd></div>
                        <div class="row skill"><dt>System Analysis &amp; Design</dt><dd>Data Flow Diagrams (DFD), Entity Relationship Diagrams (ERD), Use Cases, Process Modeling</dd></div>
                        <div class="row skill"><dt>Development Tools</dt><dd>Visual Studio, VS Code, Prototyping/Wireframing Tools</dd></div>
                        <div class="row skill"><dt>Soft Skills</dt><dd>Analytical Thinking, Adaptability, Communication Skills, Team Collaboration, Time Management</dd></div>
                    </dl>
                </div>

                <div class="group">
                    <h3>Experience</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Admin Assistant (Work Immersion)</h4><span class="when">2024</span></div>
                            <ul>
                                <li>Administered the enrollment process for incoming Senior High School students while managing and updating academic status and records.</li>
                                <li>Facilitated completion and submission of requirements related to personal academic records and documentation.</li>
                                <li>Supported development of an online enrollment form and a real-time status update system for employer use.</li>
                            </ul>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>System Analyst (Academic Project)</h4><span class="when">2025 – 2026</span></div>
                            <ul>
                                <li>Analyzed project requirements by gathering user needs and identifying system objectives.</li>
                                <li>Created system documentation including use cases, process flows, and requirement specifications.</li>
                                <li>Designed system models such as Data Flow Diagrams (DFD) and Entity Relationship Diagrams (ERD).</li>
                                <li>Collaborated with team members to improve system functionality and user experience.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="group">
                    <h3>Education</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Secondary School</h4><span class="when">2017 – 2024</span></div>
                            <p class="where">Oriental Mindoro National High School</p>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>Primary School</h4><span class="when">2012 – 2017</span></div>
                            <p class="where">Salong Elementary School</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== MARK ==================== -->
    <section id="mark" class="section" aria-labelledby="mark-name">
        <div class="wrap profile">
            <aside class="contact-card glass">
                <img class="avatar" src="<?= base_url('assets/img/mark.jpg') ?>" alt="" width="1080" height="1440" loading="lazy">
                <h2 id="mark-name">Mark Benedict Selda</h2>
                <p class="role">Programmer</p>
                <div class="actions">
                    <a class="action" href="tel:+639100978630"><?= icon('phone') ?>Call</a>
                    <a class="action" href="mailto:markbenedictselda8@gmail.com"><?= icon('mail') ?>Email</a>
                </div>
                <p class="sum">Motivated Information Technology student with experience in software development, web development, database projects, and mobile application development.</p>
                <dl class="list">
                    <div class="row kv"><dt>Phone</dt><dd>0910 097 8630</dd></div>
                    <div class="row kv"><dt>Email</dt><dd><a href="mailto:markbenedictselda8@gmail.com">markbenedictselda8@gmail.com</a></dd></div>
                    <div class="row kv"><dt>Address</dt><dd>Lalud, Calapan City</dd></div>
                </dl>
            </aside>

            <div class="profile-main">
                <div class="group">
                    <h3>Technical skills &amp; technologies</h3>
                    <dl class="list glass">
                        <div class="row skill"><dt>Programming Languages</dt><dd>Java, C#, C, Visual Basic, JavaScript</dd></div>
                        <div class="row skill"><dt>Frontend Development</dt><dd>HTML, CSS, JavaScript</dd></div>
                        <div class="row skill"><dt>Backend Development</dt><dd>Java (OOP), C# (.NET)</dd></div>
                        <div class="row skill"><dt>Database Management</dt><dd>SQL, CRUD Operations, Database Connectivity</dd></div>
                        <div class="row skill"><dt>Development Tools</dt><dd>Notepad++, Visual Studio, Eclipse, VS Code, Unity</dd></div>
                        <div class="row skill"><dt>Software &amp; Frameworks</dt><dd>Unity (Mobile Game Development), .NET Framework</dd></div>
                    </dl>
                </div>

                <div class="group">
                    <h3>Soft skills</h3>
                    <ul class="chips list glass">
                        <li>Problem Solving</li>
                        <li>Logical Thinking</li>
                        <li>Teamwork</li>
                        <li>Adaptability</li>
                        <li>Attention to Detail</li>
                        <li>Continuous Learning</li>
                    </ul>
                </div>

                <div class="group">
                    <h3>Experience</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Mobile Game Developer (Work Immersion Project)</h4><span class="when">2024 – 2025</span></div>
                            <ul>
                                <li>Participated in the development of a mathematics mobile game for the OMNHS Mathematics Department.</li>
                                <li>Assisted in application design and implementation.</li>
                                <li>Collaborated with team members during development and testing phases.</li>
                                <li>Contributed ideas for improving user experience and functionality.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="group">
                    <h3>Academic projects</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Java Programming Projects</h4><span class="when">2024 – 2025</span></div>
                            <p class="where">Grade 11, 1st Year, and 2nd Year College</p>
                            <ul>
                                <li>Developed applications using Java fundamentals and object-oriented programming concepts.</li>
                                <li>Implemented user input handling, calculations, and file operations.</li>
                            </ul>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>Web-Based System Project</h4></div>
                            <p class="where">Grade 12 and 1st Year College</p>
                            <ul>
                                <li>Developed web applications using HTML, CSS, and JavaScript.</li>
                                <li>Integrated database functionality for storing and managing records.</li>
                            </ul>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>C# Database Project</h4></div>
                            <p class="where">Grade 12 and 2nd Year</p>
                            <ul>
                                <li>Created database-driven applications using C#.</li>
                                <li>Implemented CRUD (Create, Read, Update, Delete) operations.</li>
                                <li>Worked with database connectivity and user interface design.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="group">
                    <h3>Education</h3>
                    <div class="list glass">
                        <div class="row">
                            <div class="row-head"><h4>Bachelor of Science in Information Systems</h4><span class="when">2024 – Present</span></div>
                            <p class="where">City College of Calapan</p>
                        </div>
                        <div class="row">
                            <div class="row-head"><h4>Technical-Vocational-Livelihood – Information and Communications Technology</h4><span class="when">2022 – 2024</span></div>
                            <p class="where">Oriental Mindoro National High School</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TEAM PROJECTS ==================== -->
    <section id="projects" class="section" aria-labelledby="projects-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="projects-title">Team projects</h2>
                <p>The academic systems and applications we have built together as a team.</p>
            </div>

            <ul class="projects">
                <li class="project glass">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800&auto=format&fit=crop" alt="" width="800" height="500" loading="lazy">
                    <div class="project-text">
                        <h3>Campus Enrollment System</h3>
                        <p>A web-based system designed to streamline the enrollment process for Senior High School students, featuring real-time status updates and automated document verification.</p>
                        <dl class="roles">
                            <div><dt>Project Manager</dt><dd>Katrina</dd></div>
                            <div><dt>System Analyst</dt><dd>Janon</dd></div>
                            <div><dt>Lead Developer</dt><dd>Mark</dd></div>
                        </dl>
                    </div>
                </li>
                <li class="project glass">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=800&auto=format&fit=crop" alt="" width="800" height="500" loading="lazy">
                    <div class="project-text">
                        <h3>MathQuest Mobile Game</h3>
                        <p>An interactive 2D mobile game developed for the Mathematics Department to help students practice problem-solving skills through gamification and rewarding level systems.</p>
                        <dl class="roles">
                            <div><dt>Technical Writer</dt><dd>Katrina</dd></div>
                            <div><dt>System Designer</dt><dd>Janon</dd></div>
                            <div><dt>Game Developer</dt><dd>Mark</dd></div>
                        </dl>
                    </div>
                </li>
                <li class="project glass">
                    <img src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?q=80&w=800&auto=format&fit=crop" alt="" width="800" height="500" loading="lazy">
                    <div class="project-text">
                        <h3>Faculty Management System</h3>
                        <p>A C# desktop application integrated with a SQL database. The system features full CRUD (Create, Read, Update, Delete) functionality, allowing administrators to seamlessly add new faculty members, view staff directories, update records, and remove entries.</p>
                        <dl class="roles">
                            <div><dt>Documentation Lead</dt><dd>Katrina</dd></div>
                            <div><dt>Database Architect</dt><dd>Janon</dd></div>
                            <div><dt>C# Programmer</dt><dd>Mark</dd></div>
                        </dl>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- ==================== CERTIFICATION ==================== -->
    <section id="certifications" class="section" aria-labelledby="cert-title">
        <div class="wrap">
            <div class="section-head">
                <h2 id="cert-title">Certification</h2>
                <p>Professional development and skills validation completed by our team.</p>
            </div>
            <div class="cert glass">
                <span class="tile tile-orange"><?= icon('seal') ?></span>
                <div>
                    <h3>CSS Certificate</h3>
                    <p class="who">Issued to Katrina Joyce Ignacio, Janon Timothy Dizon and Mark Benedict Selda</p>
                    <p class="desc">Successfully completed the CSS (Customer Service Skills) Training and Assessment, validating our ability to deliver exceptional client communication and support.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?= $this->include('includes/footer') ?>
