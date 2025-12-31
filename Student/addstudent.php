
<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }

    include_once('../dbConnection.php');
    //Checking email already exist

    if(isset($_POST['checkemail']) && isset($_POST['email'])){
        $email = $_POST['email'];
    $sql = "SELECT stu_email FROM student WHERE stu_email='$email'";
        $result = $conn->query($sql);
        $row = $result->num_rows;

        echo json_encode($row);
        exit();  // VERY IMPORTANT
    }

    // // Password validation
    // if ($password !== $confirmpassword) {
    //     echo json_encode("Password_Mismatch");
    //     exit();
    // }
    // //password length validation
    // if (strlen($password) < 8) {
    //     echo json_encode("Password_Too_Short");
    //     exit();
    // }

    //Insert Student
    if(isset($_POST['fullname']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['std_age']) && isset($_POST['std_phone']) && isset($_POST['std_gender'])){
    
    
        $email = strtolower(trim($_POST['email']));
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
        // Hash the password
        
        //insert into user table
        $userin = "INSERT INTO user (user_email, user_pwd, role) VALUES ('$email', '$password', 'student')";

        if($conn->query($userin)==TRUE){
            $fullname = $_POST['fullname'];
            $phone  = $_POST["std_phone"];
            $age    = $_POST["std_age"];
            $gender = $_POST["std_gender"];
        
            $getID = "SELECT * FROM user WHERE user_email='$email'";
            $result=$conn->query($getID);
            $rows=mysqli_fetch_assoc($result);
            $userId=$rows["user_id"];

            $stuin = "INSERT INTO student (stu_name, stu_email, stu_phone, stu_age, stu_gender, user_id) VALUES('$fullname', '$email','$phone','$age','$gender','$userId')";


            if($conn->query($stuin)===TRUE){
                echo json_encode("OK");
                exit();
            } else{
                echo json_encode(["status"=>"student_insert_failed","error"=>$conn->error]);
                exit();
            }
        }
        else{
            echo json_encode(["status"=>"user_insert_failed","error"=>$conn->error]);
            exit();
        }
    }

   //Student Login
    if(isset($_POST['checkLogemail']) && isset($_POST['stuLogEmail']) && isset($_POST['stuLogPass'])){

        $stuLogEmail = strtolower(trim($_POST['stuLogEmail']));
        $stuLogPass  = $_POST['stuLogPass'];

        // STEP 1: fetch user by email (case-insensitive) from user table
        $sql = "SELECT *
                FROM user 
                WHERE LOWER(user_email) = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $stuLogEmail);
        $stmt->execute();
        //this will prevent SQL injection by preparing the query safely

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();
            $hashed_password = $row['user_pwd'];

            // STEP 2: verify password
            if (password_verify($stuLogPass, $hashed_password)) {
                $user_id = $row['user_id'];
                $sql= "SELECT * FROM student WHERE user_id=$user_id";
                $result = $conn->query($sql);
                $data = $result->fetch_assoc();  // GET student data
                $_SESSION['is_login'] = true;
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_role'] = $row['role'];
                $_SESSION['stu_name'] = $data['stu_name'];

                echo json_encode(1);   // success
                exit;

            } 
            else {
                echo json_encode(0); 
                exit;  // invalid
            }

        } 
        else {
            echo json_encode(0);
            exit;   // invalid
        }

        $stmt->close();
        $conn->close();

    }
?>



