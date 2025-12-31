<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Courses - LearnEase</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Navigation Bar -->
    <?php 
  include('./header.php');
  ?>

  <!-- Page Header -->
  <section style="background: linear-gradient(135deg, #4A90E2 0%, #50C878 100%); color: white; padding: 3rem 0;">
    <div class="container text-center">
      <h1 style="font-size: 2.5rem; color: white;">Explore Our Courses</h1>
      <p style="font-size: 1.2rem; color: white;">Discover thousands of courses taught by expert instructors</p>
    </div>
  </section>

  <!-- Filters and Search -->
  <section>
    <div class="container">
      <div class="card">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 1rem; align-items: end;">
          <div class="form-group" style="margin: 0;">
            <label for="search">Search Courses</label>
            <input type="text" id="search" class="form-control" placeholder="What do you want to learn?">
          </div>
          <div class="form-group" style="margin: 0;">
            <label for="category">Category</label>
            <select id="category" class="form-control">
              <option value="">All Categories</option>
              <option value="web-dev">Web Development</option>
              <option value="data-science">Data Science</option>
              <option value="marketing">Digital Marketing</option>
              <option value="design">Design</option>
              <option value="business">Business</option>
            </select>
          </div>
          <div class="form-group" style="margin: 0;">
            <label for="level">Level</label>
            <select id="level" class="form-control">
              <option value="">All Levels</option>
              <option value="beginner">Beginner</option>
              <option value="intermediate">Intermediate</option>
              <option value="advanced">Advanced</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Course Grid -->
  <section style="background-color: white;">
    <div class="container">
      <h2>All Courses</h2>
      <div class="grid grid-3">
        <div class="card">
          <img src="https://via.placeholder.com/400x200/4A90E2/FFFFFF?text=Web+Development" alt="Web Development" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Complete Web Development</h3>
            <span class="badge badge-primary">Beginner</span>
          </div>
          <div class="card-body">
            <p>Master HTML, CSS, JavaScript, and modern web frameworks</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Sarah Johnson</p>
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
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Dr. Michael Chen</p>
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
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Lisa Anderson</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/E74C3C/FFFFFF?text=UI+UX+Design" alt="UI/UX Design" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">UI/UX Design Basics</h3>
            <span class="badge badge-primary">Beginner</span>
          </div>
          <div class="card-body">
            <p>Learn to create beautiful user interfaces</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Emma Davis</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/9B59B6/FFFFFF?text=Mobile+Dev" alt="Mobile Development" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Mobile App Development</h3>
            <span class="badge badge-warning">Intermediate</span>
          </div>
          <div class="card-body">
            <p>Build iOS and Android apps from scratch</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: James Wilson</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/1ABC9C/FFFFFF?text=Python" alt="Python" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Python for Beginners</h3>
            <span class="badge badge-primary">Beginner</span>
          </div>
          <div class="card-body">
            <p>Start your programming journey with Python</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Robert Martinez</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/E67E22/FFFFFF?text=Photography" alt="Photography" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Photography Masterclass</h3>
            <span class="badge badge-success">All Levels</span>
          </div>
          <div class="card-body">
            <p>Master camera settings, composition, and editing</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Maria Garcia</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/34495E/FFFFFF?text=SQL" alt="SQL" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">SQL Database Design</h3>
            <span class="badge badge-warning">Intermediate</span>
          </div>
          <div class="card-body">
            <p>Master database design and SQL queries</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: David Kim</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>

        <div class="card">
          <img src="https://via.placeholder.com/400x200/C0392B/FFFFFF?text=Business" alt="Business" style="width: 100%; border-radius: 5px; margin-bottom: 1rem;">
          <div class="card-header">
            <h3 class="card-title">Business Strategy</h3>
            <span class="badge badge-warning">Intermediate</span>
          </div>
          <div class="card-body">
            <p>Learn to build and grow successful businesses</p>
            <p style="font-size: 0.9rem; color: #7F8C8D; margin-bottom: 0.5rem;">Instructor: Amanda Brown</p>
            <a href="course.php" class="btn btn-primary mt-1" style="width: 100%;">Enroll for Free</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section style="background-color: #2C3E50; color: white; text-align: center;">
    <div class="container">
      <h2 style="color: white;">Can't Find What You're Looking For?</h2>
      <p style="font-size: 1.2rem; color: white; margin-bottom: 2rem;">Suggest a course topic or become an instructor and teach it yourself!</p>
      <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="register.php" class="btn btn-secondary" style="padding: 1rem 2rem;">Become an Instructor</a>
        <a href="#" class="btn btn-outline" style="padding: 1rem 2rem; border-color: white; color: white;">Suggest a Course</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
   <?php 
  include('./footer.php');
  ?>
</body>
</html>
