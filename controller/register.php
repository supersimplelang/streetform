    <?php
    session_start();
    require_once "../config/db.php";

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../vendor/autoload.php';


    if(isset($_SESSION['user_id'])){
        header("Location: ../pages/index.php");
        exit;
    }

    // Register
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $fullname = $_POST["fullname"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $gender = $_POST["gender"];
        $role = $_POST["role"];

       

        if (empty($fullname) || empty($email) || empty($password) || empty($gender) || empty($role)) {
            echo "Please fill in all fields.";
            exit;
        }

    
        $check_email = "SELECT 1 FROM user WHERE email = ?  LIMIT 1";
        $check_stmt = $conn->prepare($check_email);
        $check_stmt->execute([$email]);

        $res = $check_stmt->fetchColumn();

        if($res){
            echo "User already exist";
            exit;
        }

        // Generate a 6-digit OTP
        $otp = random_int(100000, 999999);  

        $_SESSION['temp_user'] = [
            'fullname' => $fullname,
            'email' => $email,
            'password' => $password,
            'gender' => $gender,
            'role' => $role,
            'otp' => $otp,
            'expires' => time() + 600 
        ];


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
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your Verification Code';
                $mail->Body    = "Hi $fullname, your OTP code is: <b>$otp</b>";
                $mail->send();

                // echo "Registration successful! Check your email.";

            header("Location: ../pages/otp-verification.php");

            } catch (Exception $e) {
                echo "Error: {$mail->ErrorInfo}";
            }
        }else{
            echo "Something went wrong.";
        }







