<?php
include '../api/database.php';
include '../api/dbtest.php';
include '../class/portfolio.php'; 

// Create database connection
$database = new Database();
$conn = $database->getConnection();

// Check connection status
$test = new dbtest($conn);
$connectionStatus = $test->checkConnection();

// Initialize the Profile class once (it handles both profile and contact data)
$portfolioObj = new Profile($conn);

// Separate variables for your sections
$profile = $portfolioObj->profile_data ?? [];
$contact = $portfolioObj->contact_data ?? [];
$skills = $portfolioObj->skills_data ?? [];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Portfolio System</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    
    <!-- SCREEN 1: LANDING SPLASH CARD -->
    <div id="landing-screen" class="splash-container" style="display: none;">
        <div class="splash-card">
            <h1>MY PORTFOLIO WEBSITE</h1>
            <button onclick="openPortfolio()" class="btn-open">OPEN</button>
        </div>
    </div>

    <!-- SCREEN 2: MAIN PORTFOLIO DASHBOARD -->
    <div id="main-dashboard" class="dashboard-container">
        
        <!-- Navigation Header -->
        <header class="dash-header">
            <div class="logo">MY PORTFOLIO</div>
            <nav class="dash-nav">
                <a href="#" onclick="showSection('home')">HOME</a>
                <a href="#" onclick="showSection('about')">ABOUT ME</a>
                <a href="#" onclick="showSection('skills-section')">SKILLS</a>
                <a href="#" onclick="showSection('projects')">PROJECTS</a>
                <a href="#" onclick="showSection('contact')">CONTACT</a>
                <a href="#" onclick="showSection('education')">EDUCATION</a>
            
            </nav>
        </header>

         <!-- Main Content Layout -->
           <main class="dash-content">
              <!-- 1. The main card wrapper starts here -->
            <div class="grid-split">
        
             <!-- 2. Left side (Image/Avatar Box) -->
             <div class="image-box">
               <div class="cms-avatar-circle">
                  <img src="mypic.jpeg" alt="Goberlyn Bongabong" class="cms-avatar-img">
                 </div>
              <h3 class="cms-avatar-name">Goberlyn Bongabong</h3>
              <p class="cms-avatar-details">BSCS - 3A | WMSU</p>
          </div>

                <div class="info-box">
                    <section id="home-section" class="content-section">
                        <h2>Welcome to My Dynamic Portfolio</h2>
                        <p>Hi, I'm a Computer Science student at Western Mindanao State University. This portfolio is my first fully custom system built from scratch using PHP, a relational database, and modern web design techniques. Explore my profile to learn more about my technical journey!</p>
                    </section>
                    
                    <section id="about-section" class="content-section" style="display:none;">
                       <h2>About Me</h2>
                    
                      <div class="about-container">
                       <!-- Full Name Card -->
                          <div class="about-card">
                          <div class="about-label">Full_name</div>
                          <div class="about-value"><?php echo htmlspecialchars($profile['full_name']); ?></div>
                      </div>

                     <!-- Age Card -->
                      <div class="about-card">
                          <div class="about-label">Age</div>
                          <div class="about-value"><?php echo htmlspecialchars($profile['age']); ?></div>
                      </div>

                     <!-- Course & Year Card -->
                      <div class="about-card">
                         <div class="about-label">Course & Year</div>
                           <div class="about-value"><?php echo htmlspecialchars($profile['course_year']); ?></div>
                      </div>

                      <!-- Occupation Card -->
                         <div class="about-card">
                         <div class="about-label">Occupation</div>
                         <div class="about-value"><?php echo htmlspecialchars($profile['occupation'] ?? 'Student'); ?></div>
                      </div>
                    </section>

                    <section id="skills-section" class="content-section" style="display:none;">
                       <h2>Technical Skills</h2>
                       <p>Core technologies and tools I work with.</p>
                       
                     <div class="about-container">

                       <!-- Skill Card 1: Programming -->
                        <div class="about-card">
                              <div class="about-label">Programming</div>
                              <div class="about-value">PHP, Python, JavaScript (Basic)</div>
                         </div>

                       <!-- Skill Card 2: Databases -->
                        <div class="about-card">
                             <div class="about-label">Databases</div>
                             <div class="about-value">MariaDB, MySQL, XAMPP, phpMyAdmin, SQL Queries</div>
                         </div>

                       <!-- Skill Card 3: Frontend & Design -->
                       <div class="about-card">
                             <div class="about-label">Web & Design</div>
                              <div class="about-value">HTML, CSS, Visual Studio Code, Git, Responsive Layouts</div>
                         </div>
                      </div>
                  </section>

                  <!-- EDUCATION -->
                      <section id="education-section" class="content-section" style="display:none;">
                             <h2>Education</h2>
                             <p>My academic background.</p>

                        <div class="about-container">
                            <div class="about-card">
                              <div class="about-label">2026 - 2027(current)</div>
                             <div class="about-value">BS Computer Science, Western Mindanao State University Main Campus</div>
                         </div>

                             <div class="about-card">
                              <div class="about-label">2023 - 2024</div>
                             <div class="about-value">BS Computer Science, ESU-Siay Western Mindanao State University</div>
                         </div>

                         <div class="about-card">
                             <div class="about-label">2021 - 2023</div>
                             <div class="about-value"> Balucanan Senior High School</div>
                          </div>

                          <div class="about-card">
                             <div class="about-label">2017 - 2021</div>
                             <div class="about-value">Bulawan National High School</div>
                          </div>

                         <div class="about-card">
                              <div class="about-label">2011 - 2017</div>
                              <div class="about-value">Guiwan Elementary School</div>
                             </div>
                        </section>

                        <section id="projects-section" class="content-section" style="display:none;">
                             <h2>Projects</h2>
                             <p>Things I've built.</p>

                          <div class="project-card">
                            <div class="project-thumb"></div>
                                <div class="project-body">
                                <h3>Sherlock: Lost and Found Website</h3>
                                <p>A WMSU campus lost and found website where students report lost or found items and browse them. Group project.</p>
                          <div class="project-tags">
                             <span>PHP</span>
                             <span>MySQL</span>
                             <span>HTML/CSS</span>
                         </div>
                         <a href="https://github.com/jennekemagsayo-creator/sherlock" target="_blank" class="project-link">View code</a>
                      </div>
                    </div>
                     </section>

                  <!-- CONTACT -->
                 <section id="contact-section" class="content-section" style="display:none;">
                       <h2>Contact Me</h2>
                        
                       <!-- Email Card -->
                     <div class="contact-card">
                         <div class="contact-label">Email</div>
                         <div class="contact-value"><?php echo htmlspecialchars($contact['email'] ?? 'goberlynbongs2004@gmail.com'); ?></div>
                     </div>

                     <!-- Phone Number Card -->
                     <div class="contact-card">
                         <div class="contact-label">Phone #</div>
                         <div class="contact-value"><?php echo htmlspecialchars($contact['phone_number'] ?? '09368529321'); ?></div>
                     </div>
                 </section>


                </div>
            </div>
        </main>
    </div>
    <script src="portfolio.js"></script>
</body>
</html>
