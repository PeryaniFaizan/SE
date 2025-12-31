<nav class="navbar">
  <div class="container">
    <a href="index.php" class="logo">Learn<span>Ease</span></a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="courses.php">Courses</a></li>
    </ul>

    <?php
    if(session_status() === PHP_SESSION_NONE){
      session_start();
    }
      
    if(isset($_SESSION['is_login'])){
      echo '
      <div class="nav-actions">
        <a href="student-dashboard.php" class="btn btn-outline">'. 
          (isset($_SESSION['stu_name']) ? $_SESSION['stu_name'] : 'Logged In') .
        '</a>
        <a href="logout.php" class="btn btn-outline">Log Out</a>
      </div>';
    } 
    elseif(isset($_SESSION['is_admin_login'])){
      echo '
      <div class="nav-actions">
        <a href="instructor-dashboard.php" class="btn btn-outline">'. 
          (isset($_SESSION['admin_name'])? $_SESSION['admin_name'] : 'Logged In') .
        '</a>
        <a href="logout.php" class="btn btn-outline">Log Out</a>
      </div>';
    } 
    else {
      echo '
      <div class="nav-actions">
        <a href="login.php" class="btn btn-outline">Login</a>
        <a href="register.php" class="btn btn-primary">Sign Up</a>
      </div>';
    }
    ?>
  </div>
</nav>