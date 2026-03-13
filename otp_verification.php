<?php
if(!isset( $_SESSION['temp_user'])){
    header("Location: index.php?page=login");
    exit;
}


if(!isset( $_SESSION['temp_user'])){
    header("Location: index.php?page=login.php");
    exit;
}

if(isset($_POST['verify'])){
    $user_otp = $_POST['otp_input'];
    $temp_user = $_SESSION['temp_user'];


    if($user_otp == $temp_user['otp'] && time() < $temp_user['expires']){
        $sql = "INSERT INTO user(first_name,last_name ,email,password,gender,role_id) VALUES(?,?,?,?,?,?)";
        $password_hashed = password_hash($temp_user['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare($sql);
        if($stmt->execute([$temp_user['firstname'],$temp_user['lastname'],$temp_user['email'],$password_hashed,$temp_user['gender'],$temp_user['role']])){
            unset($_SESSION['temp_user']);
            echo "Email verified! Your account is now pending admin approval.";
                
            header("Location: index.php?page=login");
            exit;
        }
    } else{
            header("Location: index.php?page=otp_verification.php?error=invalid_or_expired");
        exit;   
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>OTP Verification Form</title>
</head>
<body>

<div class="container h-screen flex items-center justify-center -translate-y-10">
    <div class="max-w-sm w-full">
        <form method="POST" action="index.php?page=otp_verification">
           <div class="space-y-5">
                <div class="">
                    <label for="otp_input" class="block text-2xl font-medium text-center mb-10">OTP Verification</label>
                    <input type="text" id="otp_input" name="otp_input" placeholder="Enter 6-digit OTP" class="border px-5 py-3 shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full"required>
                </div>
                 <button type="submit" name="verify" class="shadow bg-[#1C1D1D] hover:bg-gray-800 px-5 py-3 text-white font-medium text-sm w-full rounded cursor-pointer">Verify & Register</button>
           </div>
         </form>
    </div>  
</div>
    
</body>
</html>