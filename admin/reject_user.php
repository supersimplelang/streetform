<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';


if(isset($_GET['user_id'])){
    $id = $_GET['user_id'];

     
    $stmt_user = $conn->prepare("SELECT email, first_name,last_name FROM user WHERE user_id =:id ");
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
                $mail->Body    = "Sorry ".$user_data['first_name'].", your account has been <b>Rejected</b> by the admin!";
                $mail->send();
                 header("Location: index.php?page=approvals");
                exit;
        } catch (Exception $e) {
                echo "Error: {$mail->ErrorInfo}";
                exit;
        }
         
    }  
    }
}

