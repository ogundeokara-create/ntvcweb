<?php 
// About Page - pages/about.php
include '../includes/header.php'; 
?>

<!-- College Overview -->
<section class="overview">
  <h2>College Overview</h2>
  <p>N.T.V.C. College was established to provide vocational and technical education. Our mission is to empower students with skills for prosperity and community development.</p>
</section>

<!-- Vision & Mission -->
<section class="vision-mission">
  <h2>Vision & Mission</h2>
  <div class="two-column">
    <div>
      <h3>Vision</h3>
      <p>To be a leading institution in technical and vocational education, recognized globally for excellence.</p>
    </div>
    <div>
      <h3>Mission</h3>
      <p>To provide quality training that equips learners with practical skills for industry and community development.</p>
    </div>
  </div>
</section>

<!-- Core Values -->
<section class="values">
  <h2>Core Values</h2>
  <ul>
    <li>Integrity</li>
    <li>Innovation</li>
    <li>Excellence</li>
    <li>Community Service</li>
    <li>Collaboration</li>
  </ul>
</section>

<!-- Leadership Profiles -->
<section class="leadership">
  <h2>Leadership</h2>
  <div class="leadership-grid">
    <div class="leader-card">
      <img src="../assets/images/profile-placeholder.jpg" alt="Principal">
      <h3>Dr. Jane Doe</h3>
      <p>Principal</p>
      <p>Experienced educator with 20 years in vocational training.</p>
    </div>
    <div class="leader-card">
      <img src="../assets/images/profile-placeholder.jpg" alt="Deputy Principal">
      <h3>Mr. John Smith</h3>
      <p>Deputy Principal</p>
      <p>Specialist in curriculum development and student affairs.</p>
    </div>
    <div class="leader-card">
      <img src="../assets/images/profile-placeholder.jpg" alt="Head of Department">
      <h3>Ms. Mary Ann</h3>
      <p>Head of Engineering Department</p>
      <p>Passionate about innovation and applied sciences.</p>
    </div>
  </div>
</section>

<!-- Sub Pages Links -->
<section class="subpages">
  <h2>Explore More</h2>
  <div class="subpage-links">
    <a href="history.php">History</a>
    <a href="governance.php">Governance</a>
    <a href="departments.php">Departments</a>
    <a href="community.php">Community Engagement</a>
  </div>
</section>

<?php 
// Include footer and scripts
include '../includes/footer.php'; 
include '../includes/scripts.php'; 
?>