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
    <div id="landing-screen" class="splash-container">
        <div class="splash-card">
            <h1>MY PORTFOLIO WEBSITE</h1>
            <button onclick="openPortfolio()" class="btn-open">OPEN</button>
        </div>
    </div>

    <!-- SCREEN 2: MAIN PORTFOLIO DASHBOARD -->
    <div id="main-dashboard" class="dashboard-container" style="display: none;">
        
        <!-- Navigation Header -->
        <header class="dash-header">
            <div class="logo">MY PORTFOLIO</div>
            <nav class="dash-nav">
                <a href="#" onclick="showSection('home')">HOME</a>
                <a href="#" onclick="showSection('about')">ABOUT ME</a>
                <a href="#" onclick="showSection('skills-section')">SKILLS</a>
                <a href="#" onclick="showSection('contact')">CONTACT</a>
                <a href="#" onclick="showSection('cms')">CMS / MANAGE</a>
            </nav>
        </header>

         <!-- Main Content Layout -->
           <main class="dash-content">
              <!-- 1. The main card wrapper starts here -->
            <div class="grid-split">
        
             <!-- 2. Left side (Image/Avatar Box) -->
             <div class="image-box">
                 <div class="cms-avatar-circle">
                      <span class="cms-avatar-initials">GB</span>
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

                    <section id="cms-section" class="content-section" style="display:none;">
                          <h2>Update Portfolio Records</h2>
                          <p>Modify your profile, contact, and skills data directly from this interface.</p>

                          <form action="../api/portfolio_api.php" method="POST" class="cms-form">
        
                          <!-- PROFILE SECTION -->
                         <h3>Profile Information</h3>
        
                         <div class="about-card">
                             <div class="about-label">Full-name</div>
                             <div class="about-value cms-input-wrapper">
                             <input type="text" name="full_name" class="cms-input" value="<?php echo htmlspecialchars($profile['full_name']); ?>" required>
                            </div>
                     </div>

                         <div class="about-card">
                             <div class="about-label">Age</div>
                             <div class="about-value cms-input-wrapper">
                             <input type="number" name="age" class="cms-input" value="<?php echo htmlspecialchars($profile['age']); ?>" required>
                         </div>
                      </div>

                         <div class="about-card">
                             <div class="about-label">Occupation</div>
                             <div class="about-value cms-input-wrapper">
                             <input type="text" name="occupation" class="cms-input" value="<?php echo htmlspecialchars($profile['occupation'] ?? 'Student'); ?>" required>
                         </div>
                     </div>

                         <div class="about-card">
                             <div class="about-label">Course & Year</div>
                             <div class="about-value cms-input-wrapper">
                             <input type="text" name="course_year" class="cms-input" value="<?php echo htmlspecialchars($profile['course_year']); ?>" required>
                          </div>
                     </div>

                         <!-- CONTACT SECTION -->
                         <h3>Contact Information</h3>

                         <div class="about-card">
                             <div class="about-label">Email</div>
                             <div class="about-value cms-input-wrapper">
                             <input type="email" name="email" class="cms-input" value="<?php echo htmlspecialchars($contact['email'] ?? ''); ?>" required>
                         </div>
                      </div>

                         <div class="about-card">
                             <div class="about-label">Phone #</div>
                             <div class="about-value cms-input-wrapper">
                             <input type="text" name="phone_number" class="cms-input" value="<?php echo htmlspecialchars($contact['phone_number'] ?? ''); ?>" required>
                         </div>
                      </div>

                     <!-- SKILLS SECTION -->
                     <h3>Skills Configuration</h3>

                     <div class="about-card">
                         <div class="about-label">Programming</div>
                         <div class="about-value cms-input-wrapper">
                         <input type="text" name="programming" class="cms-input" value="<?php echo htmlspecialchars($skills[0]['details'] ?? ''); ?>" required>
                     </div>
                 </div>

                     <div class="about-card">
                         <div class="about-label">Databases</div>
                         <div class="about-value cms-input-wrapper">
                         <input type="text" name="databases" class="cms-input" value="<?php echo htmlspecialchars($skills[1]['details'] ?? ''); ?>" required>
                     </div>
                  </div>

                      <div class="about-card">
                         <div class="about-label">Web & Design</div>
                         <div class="about-value cms-input-wrapper">
                         <input type="text" name="web_design" class="cms-input" value="<?php echo htmlspecialchars($skills[2]['details'] ?? ''); ?>" required>
                      </div>
                 </div>

                 <!-- Save Changes Button -->
                 <div class="cms-submit-container">
                      <button type="submit" class="btn-save-changes">SAVE CHANGES</button>
                  </div>
                 </form>
              </section>

                </div>
            </div>
        </main>
    </div>
    <script src="portfolio.js"></script>
</body>
</html>
