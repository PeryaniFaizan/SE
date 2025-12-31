<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnEase - Your Path to Knowledge</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Navigation Bar -->
  <?php 
  include('./header.php');
  ?>

  <!-- Hero Section -->
  <section class="hero" style="background: linear-gradient(135deg, #4A90E2 0%, #50C878 100%); color: white; padding: 5rem 0;">
    <div class="container text-center">
      <h1 style="font-size: 3rem; color: white;">Welcome to LearnEase</h1>
      <p style="font-size: 1.3rem; margin-bottom: 2rem; color: white;">Unlock your potential with expert-led courses</p>
      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="register.php" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1.1rem;">Get Started Free</a>
        <a href="about.php" class="btn btn-outline" style="padding: 1rem 2rem; font-size: 1.1rem; border-color: white; color: white;">Learn More</a>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section>
    <div class="container">
      <h2 class="text-center">Why Choose LearnEase?</h2>
      <div class="grid grid-3">
        <div class="card text-center">
          <div style="font-size: 3rem; color: #4A90E2; margin-bottom: 1rem;">📚</div>
          <h3>Expert Instructors</h3>
          <p>Learn from industry professionals with real-world experience</p>
        </div>
        <div class="card text-center">
          <div style="font-size: 3rem; color: #50C878; margin-bottom: 1rem;">⏰</div>
          <h3>Learn at Your Pace</h3>
          <p>Access courses anytime, anywhere, on any device</p>
        </div>
        <div class="card text-center">
          <div style="font-size: 3rem; color: #F39C12; margin-bottom: 1rem;">🎓</div>
          <h3>Earn Certificates</h3>
          <p>Get recognized for your achievements with course certificates</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Courses Section -->
  <section style="background-color: white;">
    <div class="container">
      <h2 class="text-center">Featured Courses</h2>
      <div class="grid grid-3">
        <div class="card">
          <img src="https://via.placeholder.com/400x200/4A90E2/FFFFFF?text=Web+Development" alt="Web Development" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Complete Web Development</h3>
            <span class="badge badge-primary">Beginner</span>
          </div>
          <div class="card-body">
            <p>Master HTML, CSS, JavaScript, and modern web frameworks</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-top: 0.5rem;">Instructor: Sarah Johnson</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/50C878/FFFFFF?text=Data+Science" alt="Data Science" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Data Science Fundamentals</h3>
            <span class="badge badge-warning">Intermediate</span>
          </div>
          <div class="card-body">
            <p>Learn Python, statistics, and machine learning basics</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-top: 0.5rem;">Instructor: Dr. Michael Chen</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/F39C12/FFFFFF?text=Digital+Marketing" alt="Digital Marketing" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Digital Marketing Mastery</h3>
            <span class="badge badge-success">All Levels</span>
          </div>
          <div class="card-body">
            <p>SEO, social media, content marketing, and analytics</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-top: 0.5rem;">Instructor: Lisa Anderson</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section style="background-color: #2C3E50; color: white; text-align: center;">
    <div class="container">
      <h2 style="color: white;">Ready to Start Learning?</h2>
      <p style="font-size: 1.2rem; color: white; margin-bottom: 2rem;">Join thousands of students already learning on LearnEase</p>
      <a href="register.php" class="btn btn-secondary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">Create Free Account</a>
    </div>
  </section>

  <!-- Footer -->
   <?php 
  include('./footer.php');
  ?>
</body>
</html>
