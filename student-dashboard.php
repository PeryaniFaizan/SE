<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard - LearnEase</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Navigation Bar -->
    <?php 
  include('./header.php');
  ?>

  <!-- Dashboard Header -->
   
  <section style="background: linear-gradient(135deg, #4A90E2 0%, #50C878 100%); color: white; padding: 3rem 0;">
    <div class="container">
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
          <h1 style="color: white; margin: 0;">Welcome back, <?php echo isset($_SESSION['stu_name']) ? $_SESSION['stu_name'] : "Student"; ?> ! 👋</h1>
          <p style="color: white; font-size: 1.1rem; margin-top: 0.5rem;">Continue your learning journey</p>
        </div>
        
        <a href="#" class="btn" 
           style="background: rgba(255, 255, 255, 0.2); 
                  color: white; 
                  border: 1px solid white; 
                  padding: 0.8rem 1.5rem; 
                  border-radius: 8px; 
                  text-decoration: none; 
                  font-weight: bold; 
                  transition: 0.3s;
                  display: inline-flex;
                  align-items: center;
                  gap: 8px;">
           👤 View Profile
        </a>
      </div>
    </div>
  </section>

  <!-- Dashboard Stats -->
  <section>
    <div class="container">
      <div class="grid grid-4">
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #4A90E2; margin-bottom: 0.5rem;">5</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Enrolled Courses</h3>
        </div>
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #50C878; margin-bottom: 0.5rem;">3</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Completed</h3>
        </div>
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #F39C12; margin-bottom: 0.5rem;">12</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Certificates</h3>
        </div>
        <div class="card text-center">
          <div style="font-size: 2.5rem; color: #E74C3C; margin-bottom: 0.5rem;">156</div>
          <h3 style="font-size: 1.1rem; color: #7F8C8D;">Learning Hours</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- My Courses Section -->
  <section style="background-color: white;">
    <div class="container">
      <h2>Continue Learning</h2>
      <div class="grid grid-2">
        <div class="card">
          <div style="display: flex; gap: 1rem;">
            <img src="https://via.placeholder.com/150x100/4A90E2/FFFFFF?text=Web+Dev" alt="Course" style="border-radius: 5px; width: 150px; height: 100px; object-fit: cover;">
            <div style="flex: 1;">
              <h3 class="card-title" style="font-size: 1.2rem;">Complete Web Development</h3>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">Instructor: Sarah Johnson</p>
              <div style="margin-bottom: 0.5rem;">
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.3rem;">
                  <span>Progress</span>
                  <span style="font-weight: bold;">68%</span>
                </div>
                <div class="progress-bar">
                  <div class="progress-fill" style="width: 68%;"></div>
                </div>
              </div>
              <a href="course.php" class="btn btn-primary" style="font-size: 0.9rem;">Continue</a>
            </div>
          </div>
        </div>

        <div class="card">
          <div style="display: flex; gap: 1rem;">
            <img src="https://via.placeholder.com/150x100/50C878/FFFFFF?text=Data+Sci" alt="Course" style="border-radius: 5px; width: 150px; height: 100px; object-fit: cover;">
            <div style="flex: 1;">
              <h3 class="card-title" style="font-size: 1.2rem;">Data Science Fundamentals</h3>
              <p style="color: #7F8C8D; font-size: 0.9rem; margin-bottom: 0.5rem;">Instructor: Dr. Michael Chen</p>
              <div style="margin-bottom: 0.5rem;">
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.3rem;">
                  <span>Progress</span>
                  <span style="font-weight: bold;">42%</span>
                </div>
                <div class="progress-bar">
                  <div class="progress-fill" style="width: 42%;"></div>
                </div>
              </div>
              <a href="course.php" class="btn btn-primary" style="font-size: 0.9rem;">Continue</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Upcoming Assignments -->
  <section>
    <div class="container">
      <div class="grid grid-2">
        <div>
          <h2>Upcoming Assignments</h2>
          <div class="card mb-1">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">JavaScript Project</h3>
                <p style="font-size: 0.9rem; color: #7F8C8D; margin: 0;">Complete Web Development</p>
              </div>
              <span class="badge badge-warning">Due in 3 days</span>
            </div>
          </div>

          <div class="card mb-1">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">Data Analysis Quiz</h3>
                <p style="font-size: 0.9rem; color: #7F8C8D; margin: 0;">Data Science Fundamentals</p>
              </div>
              <span class="badge badge-primary">Due in 5 days</span>
            </div>
          </div>

          <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <h3 style="font-size: 1.1rem; margin-bottom: 0.3rem;">Marketing Campaign</h3>
                <p style="font-size: 0.9rem; color: #7F8C8D; margin: 0;">Digital Marketing Mastery</p>
              </div>
              <span class="badge badge-success">Due in 1 week</span>
            </div>
          </div>
        </div>

        <div>
          <h2>Recent Activity</h2>
          <div class="card mb-1">
            <div style="border-left: 4px solid #50C878; padding-left: 1rem;">
              <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">✅ Completed: CSS Flexbox Lesson</h3>
              <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">2 hours ago</p>
            </div>
          </div>

          <div class="card mb-1">
            <div style="border-left: 4px solid #4A90E2; padding-left: 1rem;">
              <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">📝 Submitted: Python Assignment</h3>
              <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">Yesterday</p>
            </div>
          </div>

          <div class="card">
            <div style="border-left: 4px solid #F39C12; padding-left: 1rem;">
              <h3 style="font-size: 1rem; margin-bottom: 0.3rem;">🎓 Earned Certificate</h3>
              <p style="font-size: 0.85rem; color: #7F8C8D; margin: 0;">3 days ago</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Recommended Courses -->
  <section style="background-color: white;">
    <div class="container">
      <h2>Recommended for You</h2>
      <div class="grid grid-3">
        <div class="card">
          <img src="https://via.placeholder.com/400x200/F39C12/FFFFFF?text=Python" alt="Python" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <h3 style="font-size: 1.1rem;">Python for Beginners</h3>
          <p style="font-size: 0.9rem; color: #7F8C8D;">Start your programming journey with Python</p>
          <p style="font-size: 0.9rem; color: #7F8C8D; margin-top: 0.5rem;">Instructor: Robert Martinez</p>
          <div style="margin-top: 1rem;">
            <span class="badge badge-primary">Beginner</span>
          </div>
          <a href="course.php" class="btn btn-secondary mt-1" style="width: 100%;">Enroll for Free</a>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/E74C3C/FFFFFF?text=Design" alt="Design" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <h3 style="font-size: 1.1rem;">UI/UX Design Basics</h3>
          <p style="font-size: 0.9rem; color: #7F8C8D;">Learn to create beautiful user interfaces</p>
          <p style="font-size: 0.9rem; color: #7F8C8D; margin-top: 0.5rem;">Instructor: Emma Davis</p>
          <div style="margin-top: 1rem;">
            <span class="badge badge-primary">Beginner</span>
          </div>
          <a href="course.php" class="btn btn-secondary mt-1" style="width: 100%;">Enroll for Free</a>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/9B59B6/FFFFFF?text=Mobile" alt="Mobile" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <h3 style="font-size: 1.1rem;">Mobile App Development</h3>
          <p style="font-size: 0.9rem; color: #7F8C8D;">Build iOS and Android apps from scratch</p>
          <p style="font-size: 0.9rem; color: #7F8C8D; margin-top: 0.5rem;">Instructor: James Wilson</p>
          <div style="margin-top: 1rem;">
            <span class="badge badge-warning">Intermediate</span>
          </div>
          <a href="course.php" class="btn btn-secondary mt-1" style="width: 100%;">Enroll for Free</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
 <?php 
  include('./footer.php');
  ?>
</body>
</html>
