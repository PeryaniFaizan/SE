<!-- <?php
// 1. Session and Database Connection
include('./dbConnection.php'); 

if(!isset($_SESSION)){
    session_start();
}

// Security: Redirect if student is not logged in
if (!isset($_SESSION['is_stu_login'])) {
    header("Location: ../index.php");
    exit();
}

$stuEmail = $_SESSION['stu_email']; // Identify student by session email
$msg = "";

// 2. Handle Profile Update Submission
if (isset($_POST['updateStuNameBtn'])) {
    // Basic validation for required fields
    if ($_POST['stuName'] == "" || $_POST['stuPass'] == "") {
        $msg = '<div style="color: #e67e22; text-align: center; font-weight: bold; margin-bottom:1rem;">⚠️ Name and Password are required</div>';
    } else {
        $stuName = $_POST['stuName'];
        $stuPass = $_POST['stuPass'];
        
        // Handle Image Upload
        $stuImg = $_FILES['stuImg']['name'];
        $stuImgTemp = $_FILES['stuImg']['tmp_name'];
        $imgFolder = '../image/student/' . $stuImg;

        if (!empty($stuImg)) {
            // Move file to directory and update DB with new image
            move_uploaded_file($stuImgTemp, $imgFolder);
            $sql = "UPDATE student SET stu_name = '$stuName', stu_pass = '$stuPass', stu_img = '$imgFolder' WHERE stu_email = '$stuEmail'";
        } else {
            // Update only name and password if no new image is selected
            $sql = "UPDATE student SET stu_name = '$stuName', stu_pass = '$stuPass' WHERE stu_email = '$stuEmail'";
        }

        if ($conn->query($sql) === TRUE) {
            $msg = '<div style="color: #27ae60; text-align: center; font-weight: bold; margin-bottom:1rem;">✅ Profile Updated Successfully!</div>';
        } else {
            $msg = '<div style="color: #e74c3c; text-align: center;">❌ Update Failed: ' . $conn->error . '</div>';
        }
    }
}

// 3. Fetch Current Student Data for Display
$sql = "SELECT * FROM student WHERE stu_email = '$stuEmail'";
$result = $conn->query($sql);
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $stuId = $row['stu_id'];
    $stuName = $row['stu_name'];
    $stuImg = $row['stu_img'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - LearnEase</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body style="background-color: #f4f7f6;">

<?php include('./header.php'); // Reusable Student Header ?>

<section style="margin: 4rem 0;">
    <div class="container" style="max-width: 600px;">
        <div class="card" style="padding: 2.5rem; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            
            <h2 style="text-align: center; color: #2C3E50; margin-bottom: 2rem;">👤 Edit Profile</h2>
            
            <?php echo $msg; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <img src="<?php echo (!empty($stuImg)) ? $stuImg : '../image/student/default.png'; ?>" 
                         alt="Profile Picture" 
                         style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #4A90E2; margin-bottom: 1rem;">
                    
                    <label style="display: block; font-size: 0.85rem; color: #7f8c8d; margin-bottom: 0.5rem;">Change Profile Photo</label>
                    <input type="file" name="stuImg" style="display: block; margin: 0 auto; font-size: 0.8rem;">
                </div>

                <div style="margin-bottom: 1.2rem;">
                    <label style="font-weight: 600; display: block; margin-bottom: 0.4rem;">Student ID</label>
                    <input type="text" value="<?php echo $stuId; ?>" readonly 
                           style="width: 100%; padding: 0.8rem; border: 1px solid #eee; background: #f9f9f9; border-radius: 6px; color: #888;">
                </div>

                <div style="margin-bottom: 1.2rem;">
                    <label style="font-weight: 600; display: block; margin-bottom: 0.4rem;">Email Address</label>
                    <input type="email" value="<?php echo $stuEmail; ?>" readonly 
                           style="width: 100%; padding: 0.8rem; border: 1px solid #eee; background: #f9f9f9; border-radius: 6px; color: #888;">
                </div>

                <div style="margin-bottom: 1.2rem;">
                    <label style="font-weight: 600; display: block; margin-bottom: 0.4rem;">Full Name</label>
                    <input type="text" name="stuName" value="<?php echo $stuName; ?>" required 
                           style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="font-weight: 600; display: block; margin-bottom: 0.4rem;">Update Password</label>
                    <input type="password" name="stuPass" value="<?php echo $row['stu_pass']; ?>" required 
                           style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 6px;">
                </div>

                <button type="submit" name="updateStuNameBtn" 
                        style="width: 100%; background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%); color: white; padding: 1rem; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1rem;">
                    Update Profile
                </button>
            </form>

        </div>
    </div>
</section>

<?php include('./footer.php'); // Footer for closing tags ?>

</body>
</html> -->