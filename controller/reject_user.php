<?php
session_start();
include_once "../config/db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';






if(isset($_GET['id'])){
    $id = $_GET['id'];


     
    $stmt_user = $conn->prepare("SELECT email, fullname FROM user WHERE user_id =:id ");
    $stmt_user->execute(['id'=>$id]);
    $user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);

    if($user_data){
        $user_email = $user_data['email'];

    $stmt = $conn->prepare( "UPDATE user
                                    SET status = 'Rejected'
                                    WHERE user_id = :id");

    $res = $stmt->execute(["id" => $id]);

    if($res){
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = "captinangelo2004@gmail.com"; 
                $mail->Password   = 'afma jpry bmok pdtx';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                   //Recipient
                $mail->setFrom('your-gmail@gmail.com', 'Street Form');
                $mail->addAddress($user_data['email']);
                $mail->isHTML(true);
                $mail->Subject = 'Account Rejected';
                $mail->Body    = "Sorry ".$user_data['fullname'].", your account has been <b>Rejected</b> by the admin!";
                $mail->send();
                header("Location: /streetform/pages/roles/admin/dashboard/approvals.php");
                exit;
        } catch (Exception $e) {
                echo "Error: {$mail->ErrorInfo}";
                exit;
        }
         
    }  
    }
}

