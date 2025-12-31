<?php
// 1. Session and Connection
include('../dbConnection.php');
session_start();

// Redirect if not logged in
if (!isset($_SESSION['is_admin_login'])) {
    header("Location: adminlogin.php");
    exit();
}

$msg = "";

// 2. Handle Form Submission
if (isset($_POST['stuSubmitBtn'])) {
    // Removed stu_occ from the empty field check
    if (
        ($_POST['stu_name'] == "") || 
        ($_POST['stu_email'] == "") || 
        ($_POST['stu_pass'] == "")
    ) {
        $msg = '<div style="color: #e74c3c; margin-bottom: 1.5rem; font-weight: bold; text-align: center;">⚠️ Please Fill All Fields</div>';
    } else {
        // Removed stu_occ variable assignment
        $stu_name = $_POST['stu_name'];
        $stu_email = $_POST['stu_email'];
        $stu_pass = $_POST['stu_pass'];

        // Updated SQL: Removed stu_occ from columns and values
        $sql = "INSERT INTO student (stu_name, stu_email, stu_pass) 
                VALUES ('$stu_name', '$stu_email', '$stu_pass')";

        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("Student Admitted Successfully!"); window.location.href="student.php";</script>';
            exit();
        } else {
            $msg = '<div style="color: #e74c3c; margin-bottom: 1.5rem; font-weight: bold; text-align: center;">❌ Error: ' . $conn->error . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admit Student - LearnEase</title>
  <link rel="stylesheet" href="/LearnEase/S.E_Project-main/styles.css">
</head>
<body style="background-color: #f8f9fa;">

  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="logo">Learn<span>Ease</span></a>
      <div class="nav-actions">
        <span style="margin-right: 1rem; color: #2C3E50;">👨‍🏫 <?php echo $_SESSION['admin_name']; ?></span>
        <a href="logout.php" class="btn btn-outline">Logout</a>
      </div>
    </div>
  </nav>

  <section style="margin: 3rem 0;">
    <div class="container" style="max-width: 600px;">
      <div class="card" style="padding: 2.5rem; background: white; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.08);">
        
        <h2 style="margin-bottom: 2rem; color: #2C3E50; text-align: center;">👨‍🎓 Admit New Student</h2>
        
        <?php echo $msg; ?>

        <form action="" method="POST">
          <div style="margin-bottom: 1.2rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Student Name</label>
            <input type="text" name="stu_name" placeholder="Enter full name" required 
                   style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 6px;">
          </div>

          <div style="margin-bottom: 1.2rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Email Address</label>
            <input type="email" name="stu_email" placeholder="email@example.com" required 
                   style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 6px;">
          </div>

          <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Password</label>
            <input type="password" name="stu_pass" placeholder="Create student password" required 
                   style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 6px;">
          </div>

          <div style="display: flex; gap: 10px;">
            <button type="submit" name="stuSubmitBtn" 
                    style="flex: 3; background: linear-gradient(135deg, #2ECC71, #27AE60); color: white; border: none; padding: 1rem; border-radius: 6px; cursor: pointer; font-weight: bold;">
              ✅ Admit Student
            </button>
            <a href="student.php" 
               style="flex: 1; text-align: center; background: #f1f2f6; color: #2C3E50; padding: 1rem; border-radius: 6px; text-decoration: none; font-weight: bold; border: 1px solid #ddd;">
              Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </section>

</body>
</html>