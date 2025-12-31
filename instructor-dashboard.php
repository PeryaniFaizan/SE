<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instructor Dashboard - LearnEase</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['is_admin_login'])) {
    header("Location: adminlogin.php");
    exit();
}
?>

  <!-- Navigation Bar -->
  <nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo">Learn<span>Ease</span></a>
        <ul class="nav-links">
            <li><a href="instructor-dashboard.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="Admin/admincourses.php">Courses</a></li>
        </ul>
        <div class="nav-actions" style="display: flex; align-items: center;">
            <span style="margin-right: 1.5rem; color: #2C3E50;">
                👨‍🏫 <?php echo $_SESSION['admin_name']; ?>
            </span>
            
            <a href="logout.php" class="btn btn-outline" style="margin-right: 1rem;">Logout</a>

            <!-- <a href="Admin/changepassword.php/" 
               style="text-decoration: none; color: #34495E; font-size: 0.9rem; font-weight: 600; transition: color 0.3s ease;"
               onmouseover="this.style.color='#3498DB';" 
               onmouseout="this.style.color='#34495E';">
               Change Password
            </a> -->
        </div>
    </div>
  </nav>

  <!-- Dashboard Header -->
  <section style="background: linear-gradient(135deg, #4A90E2 0%, #50C878 100%); color: white; padding: 3rem 0;">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
          <h1 style="color: white;">Instructor Dashboard 📊</h1>
          <p style="color: white; font-size: 1.1rem;">Manage your courses and engage with students</p>
        </div>
        <a href="newcourse.php" class="btn btn-accent" style="padding: 1rem 2rem;">+ Create New Course</a>
      </div>
    </div>
  </section>

  <!-- Dashboard Stats -->
  <section>
    <div class="container">
      <div class="grid grid-4">
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #4A90E2; margin-bottom: 0.5rem;">8</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Active Courses</h3>
        </div>
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #50C878; margin-bottom: 0.5rem;">2,847</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Total Students</h3>
        </div>
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #F39C12; margin-bottom: 0.5rem;">42</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Total Lessons</h3>
        </div>
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #E74C3C; margin-bottom: 0.5rem;">156</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Hours of Content</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- My Courses Section -->
  <section style="background-color: white;">
    <div class="container">
      <h2>My Courses</h2>
      <div class="grid grid-2">
        <div class="card">
          <div style="display: flex; gap: 1rem;">
            <img src="https://via.placeholder.com/150x100/4A90E2/FFFFFF?text=Web+Dev" alt="Course" style="border-radius: 5px; width: 150px; height: 100px; object-fit: cover;">
            <div style="flex: 1;">
              <div style="display: flex; justify-content: space-between; align-items: start;">
                <h3 class="card-title" style="font-size: 1.2rem;">Complete Web Development</h3>
                <span class="badge badge-success">Published</span>
              </div>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">🎓 1,234 students enrolled</p>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">📚 24 lessons</p>
              <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                <a href="course.php" class="btn btn-primary" style="font-size: 0.85rem;">View Details</a>
                <a href="#" class="btn btn-outline" style="font-size: 0.85rem;">Edit</a>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div style="display: flex; gap: 1rem;">
            <img src="https://via.placeholder.com/150x100/50C878/FFFFFF?text=Advanced" alt="Course" style="border-radius: 5px; width: 150px; height: 100px; object-fit: cover;">
            <div style="flex: 1;">
              <div style="display: flex; justify-content: space-between; align-items: start;">
                <h3 class="card-title" style="font-size: 1.2rem;">Advanced JavaScript</h3>
                <span class="badge badge-success">Published</span>
              </div>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">🎓 856 students enrolled</p>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">📚 18 lessons</p>
              <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                <a href="course.php" class="btn btn-primary" style="font-size: 0.85rem;">View Details</a>
                <a href="#" class="btn btn-outline" style="font-size: 0.85rem;">Edit</a>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div style="display: flex; gap: 1rem;">
            <img src="https://via.placeholder.com/150x100/F39C12/FFFFFF?text=React" alt="Course" style="border-radius: 5px; width: 150px; height: 100px; object-fit: cover;">
            <div style="flex: 1;">
              <div style="display: flex; justify-content: space-between; align-items: start;">
                <h3 class="card-title" style="font-size: 1.2rem;">React Masterclass</h3>
                <span class="badge badge-warning">Draft</span>
              </div>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">🎓 0 students enrolled</p>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">Currently being developed</p>
              <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                <a href="#" class="btn btn-secondary" style="font-size: 0.85rem;">Continue Editing</a>
                <a href="#" class="btn btn-outline" style="font-size: 0.85rem;">Preview</a>
              </div>
            </div>
          </div>
        </div>

        <div class="card" style="border: 2px dashed #E0E0E0; display: flex; align-items: center; justify-content: center; min-height: 150px;">
          <div style="text-align: center;">
            <div style="font-size: 3rem; color: #4A90E2; margin-bottom: 0.5rem;">+</div>
            <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">Create New Course</h3>
            <p style="color: #7F8C8D; margin-bottom: 1rem;">Share your knowledge with students worldwide</p>
            <a href="#" class="btn btn-primary">Get Started</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Recent Activity & Pending Actions -->
  <section>
    <div class="container">
      <div class="grid grid-2">
        <div>
          <h2>Pending Reviews</h2>
          <div class="card mb-1">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">JavaScript Project - Module 5</h3>
                <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">12 submissions pending</p>
              </div>
              <a href="#" class="btn btn-primary" style="font-size: 0.85rem;">Review</a>
            </div>
          </div>

          <div class="card mb-1">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">Final Project Submissions</h3>
                <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">8 submissions pending</p>
              </div>
              <a href="#" class="btn btn-primary" style="font-size: 0.85rem;">Review</a>
            </div>
          </div>

          <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">Student Questions</h3>
                <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">5 unanswered questions</p>
              </div>
              <a href="#" class="btn btn-primary" style="font-size: 0.85rem;">Answer</a>
            </div>
          </div>
        </div>

        <div>
          <h2>Recent Enrollments</h2>
          <div class="card mb-1">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">Sarah Miller</h3>
                <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">Enrolled in Complete Web Development</p>
              </div>
              <span style="font-size: 0.8rem; color: #7F8C8D;">2h ago</span>
            </div>
          </div>

          <div class="card mb-1">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">James Wilson</h3>
                <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">Enrolled in Advanced JavaScript</p>
              </div>
              <span style="font-size: 0.8rem; color: #7F8C8D;">5h ago</span>
            </div>
          </div>

          <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">Emma Davis</h3>
                <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">Enrolled in Complete Web Development</p>
              </div>
              <span style="font-size: 0.8rem; color: #7F8C8D;">1d ago</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Quick Actions -->
  <section style="background-color: white;">
    <div class="container">
      <h2>Quick Actions</h2>
      <div class="grid grid-4">
        <a href="Admin/lesson.php" class="card text-center" style="text-decoration: none; color: inherit;">
          <div style="font-size: 3rem; color: #4A90E2; margin-bottom: 0.5rem;">📝</div>
          <h3 style="font-size: 1.1rem;">Add Lesson</h3>
          <p style="font-size: 0.9rem;">Create new content</p>
        </a>

        <a href="#" class="card text-center" style="text-decoration: none; color: inherit;">
          <div style="font-size: 3rem; color: #50C878; margin-bottom: 0.5rem;">📊</div>
          <h3 style="font-size: 1.1rem;">View Analytics</h3>
          <p style="font-size: 0.9rem;">Track performance</p>
        </a>

        <a href="#" class="card text-center" style="text-decoration: none; color: inherit;">
          <div style="font-size: 3rem; color: #F39C12; margin-bottom: 0.5rem;">💬</div>
          <h3 style="font-size: 1.1rem;">Messages</h3>
          <p style="font-size: 0.9rem;">Chat with students</p>
        </a>

        <a href="#" class="card text-center" style="text-decoration: none; color: inherit;">
          <div style="font-size: 3rem; color: #E74C3C; margin-bottom: 0.5rem;">⚙️</div>
          <h3 style="font-size: 1.1rem;">Settings</h3>
          <p style="font-size: 0.9rem;">Manage preferences</p>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
   <?php 
  include('./footer.php');
  ?>
</body>
</html>
