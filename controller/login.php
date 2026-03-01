<?php
session_start();
include_once "../config/db.php";


if(isset($_SESSION['user_data']['user_id'])){
    header("Location: ../pages/index.php");
    exit;
}



if($_SERVER['REQUEST_METHOD'] == "POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];

    if(!empty($email) && !empty($password)){
        $sql = "SELECT u.user_id, u.email, u.password, u.status, r.role_name 
                FROM user u
                JOIN role r
                ON u.role_id = r.role_id
                WHERE u.email = :email 
                ";

        $stmt = $conn->prepare($sql);

        $stmt->execute(["email"=>$email]);

       $user =  $stmt->fetch(PDO::FETCH_ASSOC);

       if($user && password_verify($password, $user["password"])){
        if($user['status'] == 'Pending'){
            echo "Your account is still pending admin approval. Please wait.";
            exit;
        }
            $_SESSION['user_data'] = [
                "user_id" =>  $user['user_id'],
                "role" =>  $user['role_name']
            ];
            header("Location: ../pages/index.php");
            exit;
       }else{
             echo "Invalid email or password.";
            exit;

       }
    }else{
        echo "alert(Please fill in all fields.)";
            exit;
    }
}