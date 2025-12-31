<?php
// 1. Session and Connection
include('../dbConnection.php');
session_start();

// Redirect if not logged in
if (!isset($_SESSION['is_admin_login'])) {
    header("Location: adminlogin.php");
    exit();
}

// 2. FIXED DELETE LOGIC (Moved to top)
if(isset($_REQUEST['delete'])) {
    // Changed 'id' to 'course_id' to match your form input
    $course_id = $_REQUEST['course_id']; 
    $sql = "DELETE FROM course WHERE course_id = $course_id";
    
    if($conn->query($sql) === TRUE) {
        // Refresh page to show the updated table
        echo '<meta http-equiv="refresh" content="0;URL=?deleted" />';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instructor Dashboard - LearnEase</title>
  <link rel="stylesheet" href="/LearnEase/S.E_Project-main/styles.css">
</head>
<body>

  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="logo">Learn<span>Ease</span></a>
      <!-- <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="instructor-dashboard.php">Dashboard</a></li>
      </ul> -->
      <div class="nav-actions">
        <span style="margin-right: 1rem; color: #2C3E50;">👨‍🏫 <?php echo $_SESSION['admin_name']; ?></span>
        <a href="logout.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </nav>

  <section style="margin: 2rem 0;">
    <div class="container">
      <div class="card" style="padding: 1.5rem; overflow-x: auto; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2 style="margin-bottom: 1.5rem; color: #2C3E50;">📦 Recent Course Orders</h2>
        
        <?php
        $sql = "SELECT * FROM course";
        $result = $conn->query($sql);
        if($result->num_rows > 0) {
        ?>
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
          <thead>
            <tr style="background-color: #f8f9fa; text-align: left;">
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">Order Id</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">Course Id</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">Author</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">Order Date</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6; text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr style="border-bottom: 1px solid #eee;">
      <td style="padding: 1rem; font-weight: bold;"><?php echo $row['course_id']; ?></td>
      <td style="padding: 1rem;"><?php echo $row['course_name']; ?></td>
      <td style="padding: 1rem;"><?php echo $row['course_author']; ?></td>
      <td style="padding: 1rem;">Rs. <?php echo $row['course_price']; ?></td>
      
      <td style="padding: 1rem;">
        <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">

         <form action="editcourse.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to edit this course?');" style="margin: 0;"> 
          <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
          <a href="editcourse.php?id=<?php echo $row['course_id']; ?>" 
             style="background: #3498DB; color: white; padding: 0.5rem; border-radius: 5px; text-decoration: none; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; width: 35px; height: 35px;" 
             title="Edit Course">✏️</a>
          </form>

          <form method="POST" onsubmit="return confirm('Are you sure you want to delete this course?');" style="margin: 0;">
            <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
            <button type="submit" name="delete" 
                    style="background: #E74C3C; color: white; border: none; padding: 0.5rem; border-radius: 5px; cursor: pointer; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; width: 35px; height: 35px;" 
                    title="Delete Course">🗑️</button>
          </form>
          
        </div>
      </td>
    </tr>
  <?php } ?>
</tbody>
        </table>
        <?php 
        } else {
            echo "0 Results";
        } if(isset($_REQUEST['delete'])) {
          $sql="DELETE FROM course WHERE course_id={$_REQUEST['id']}";
        }
        // Closing the if statement properly
        ?>
      </div>
    </div>
  </section>

  <a href="addcourse.php" 
     style="position: fixed; bottom: 40px; right: 40px; background: linear-gradient(135deg, #3498DB, #2ECC71); color: white; width: 65px; height: 65px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; text-decoration: none; box-shadow: 0 6px 15px rgba(52, 152, 219, 0.4); z-index: 1000; transition: all 0.3s ease;"
     onmouseover="this.style.transform='scale(1.1) rotate(90deg)';"
     onmouseout="this.style.transform='scale(1) rotate(0deg)';"
  >➕</a>

</body>
</html>