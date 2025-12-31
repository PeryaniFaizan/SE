<?php

if(!isset($_SESSION)){
    session_start();
}
include_once('../dbConnection.php');

//Admin Login
if(isset($_POST['checkLogemail']) && isset($_POST['adminLogEmail']) && isset($_POST['adminLogPass'])){

    $adminLogEmail = $_POST['adminLogEmail'];
    $adminLogPass  = $_POST['adminLogPass'];

    $sql = "SELECT * FROM admin WHERE admin_email='$adminLogEmail' AND admin_pass='$adminLogPass'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){

        $data = $result->fetch_assoc();  // GET student data

        $_SESSION['is_admin_login'] = true;
        $_SESSION['adminLogEmail'] = $adminLogEmail;
        $_SESSION['admin_name'] = $data['admin_name']; // SAVE NAME

        echo json_encode(1);   // success
    } 
    else {
        echo json_encode(0);   // invalid
    }
}
?>