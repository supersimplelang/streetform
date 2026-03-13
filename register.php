 <?php
  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;

 require './vendor/autoload.php';


  // Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect them to the dashboard or home page
    header("Location: ./login.php");
    exit;
  }

 
    // Register
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $firstname = $_POST["firstname"];
        $lastname = $_POST["lastname"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $gender = $_POST["gender"];
        $role = $_POST["role"];

       

        if (empty($firstname) || empty($lastname) || empty($email) || empty($password) || empty($gender) || empty($role)) {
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
            'firstname' => $firstname,
            'lastname' => $lastname,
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

            header("Location: index.php?page=otp_verification");

            } catch (Exception $e) {
                echo "Error: {$mail->ErrorInfo}";
            }
          exit;
        }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" 
  rel="stylesheet">
  <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
  <title>Register</title>
  <style>
     body {
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }
  </style>
</head>
<body>

  <div class="flex justify-center items-center ">
    <div class="max-w-md w-full py-20">
     <form action="index.php?page=register" method="POST">
    <div class="space-y-10">
        <div class="text-center">
          <h1 class="text-3xl font-bold font-inter">Sign In</h1>
        </div>
     <div class="space-y-10">

     <!-- Person Info -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <label for="firstname" class="block text-sm font-medium">FIRST NAME *</label>
         <input type="text" id="firstname" name="firstname" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="John">
      </div>
      <div>
          <label for="lastname" class="block text-sm font-medium">LAST NAME *</label>
         <input type="text" id="lastname" name="lastname" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="Doe">
      </div>
      </div>
      <div>
         <label for="email" class="block text-sm font-medium">EMAIL *</label>
         <input type="email" id="email" name="email" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="email@domain.com">
      </div>
      <div>
         <label for="password" class="block text-sm font-medium">PASSWORD *</label>
         <input type="password" id="password" name="password" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="********">
      </div>
       <!-- Gender -->
      <div class="flex items-center justify-between gap-3">
        <select name="gender" class="border px-5 py-3 shadow-[2px_2px_0_rgba(0,0,0,0.8)] text-sm w-full">
        <option value="" >SELECT GENDER</option>
        <option value="male">MALE</option>
        <option value="female">FEMALE</option>
        <option value="Prefer not to say">PREFER NOT TO SAY</option>
      </select>
      <select name="role" class="border px-5 py-3 shadow-[2px_2px_0_rgba(0,0,0,0.8)] text-sm w-full">
        <option value="">SELECT ROLE</option>
        <option value="2">Seller</option>
        <option value="3">Customer</option>
      </select>
      </div>
     </div>
     <button type="submit" class="bg-[#1C1D1D] px-5 py-2 font-bold text-white w-full cursor-pointer">Create Account</button>
     <div class="text-center"> 
      <a href="index.php?page=login" class="text-sm underline">
          <span>
          ALREADY HAVE AN ACCOUNT?
        </span>
      </a>
    </div>
     
    </div>
    </form>
   
    </div>
  
  </div>
  
</body>
</html>