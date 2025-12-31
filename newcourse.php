<?php
// 1. Session and Connection
include('dbConnection.php');
session_start();

if (!isset($_SESSION['is_admin_login'])) {
    header("Location: adminlogin.php");
    exit();
}

// 2. DELETE STUDENT LOGIC
if (isset($_REQUEST['delete'])) {
    $sql = "DELETE FROM student WHERE stu_id = {$_REQUEST['stu_id']}";
    if ($conn->query($sql) === TRUE) {
        // Refresh to show updated list
        echo '<meta http-equiv="refresh" content="0;URL=?deleted" />';
    }
}

// 3. DYNAMIC STATS LOGIC
// Count Courses
$sql_course = "SELECT COUNT(*) as total_courses FROM course";
$res_course = $conn->query($sql_course);
$row_course = $res_course->fetch_assoc();
$total_courses = $row_course['total_courses'];

// Count Students
$sql_stu_count = "SELECT COUNT(*) as total_stu FROM student";
$res_stu_count = $conn->query($sql_stu_count);
$row_stu_count = $res_stu_count->fetch_assoc();
$total_students = $row_stu_count['total_stu'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - LearnEase</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body style="background-color: #f8f9fa;">

<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo">Learn<span>Ease</span></a>
        <ul class="nav-links">
            <li><a href="instructor-dashboard.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="Admin/admincourses.php">Courses</a></li>
        </ul>
        <div class="nav-actions">
            <span style="margin-right: 1rem; color: #2C3E50;">
                👨‍🏫 <?php echo $_SESSION['admin_name']; ?>
            </span>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</nav>

<section style="margin-top: 2rem;">
  <div class="container">
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
      <div class="card" style="padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
        <div style="font-size: 2.5rem; color: #4A90E2; margin-bottom: 0.5rem;"><?php echo $total_courses; ?></div>
        <h3 style="font-size: 1.1rem; color: #7F8C8D;">Your Courses</h3>
      </div>
      <div class="card" style="padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
        <div style="font-size: 2.5rem; color: #50C878; margin-bottom: 0.5rem;"><?php echo $total_students; ?></div>
        <h3 style="font-size: 1.1rem; color: #7F8C8D;">Total Students</h3>
      </div>
    </div>
  </div>
</section>

<section style="margin: 2rem 0;">
    <div class="container">
      <div class="card" style="padding: 1.5rem; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow-x: auto;">
        <h2 style="margin-bottom: 1.5rem; color: #2C3E50;">👨‍🎓 Student Management</h2>
        
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
          <thead>
            <tr style="background-color: #f8f9fa; text-align: left;">
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">ID</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">Name</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6;">Email</th>
              <th style="padding: 1rem; border-bottom: 2px solid #dee2e6; text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT stu_id, stu_name, stu_email FROM student";
            $result = $conn->query($sql);

            if($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <tr style="border-bottom: 1px solid #eee;">
                  <td style="padding: 1rem; font-weight: bold;"><?php echo $row['stu_id']; ?></td>
                  <td style="padding: 1rem;"><?php echo $row['stu_name']; ?></td>
                  <td style="padding: 1rem;"><?php echo $row['stu_email']; ?></td>
                  <td style="padding: 1rem;">
                    <div style="display: flex; gap: 15px; justify-content: center;">
                      

                      <form method="POST" onsubmit="return confirm('Delete this student?');" style="margin:0;">
                        <input type="hidden" name="stu_id" value="<?php echo $row['stu_id']; ?>">
                        <button type="submit" name="delete" style="background:none; border:none; color: #E74C3C; cursor: pointer; font-size: 1.2rem;">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>

                    </div>
                  </td>
                </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding:2rem;'>No students found.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
</section>

<a href="Student/admitstudent.php" 
   style="position: fixed; bottom: 40px; right: 40px; background: #2ECC71; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; text-decoration: none; box-shadow: 0 4px 10px rgba(0,0,0,0.2); z-index: 1000;"
   title="Add New Student">
  <i class="fas fa-plus"></i>
</a>

</body>
</html>