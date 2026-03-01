<?php
session_start();
include_once "../config/db.php";


if(!isset( $_SESSION['temp_user'])){
    header("Location: ../../pages/login.php");
    exit;
}

if(isset($_POST['verify'])){
    $user_otp = $_POST['otp_input'];
    $temp_user = $_SESSION['temp_user'];


    if($user_otp == $temp_user['otp'] && time() < $temp_user['expires']){
        $sql = "INSERT INTO user(fullname,email,password,gender,role_id) VALUES(?,?,?,?,?)";
        $password_hashed = password_hash($temp_user['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare($sql);
        if($stmt->execute([$temp_user['fullname'],$temp_user['email'],$password_hashed,$temp_user['gender'],$temp_user['role']])){
            unset($_SESSION['temp_user']);
            echo "Email verified! Your account is now pending admin approval.";
                
            header("Location: ../pages/login.php");
            exit;
        }
    } else{
            header("Location: ../pages/otp-verification.php?error=invalid_or_expired");
        exit;
    }
}
