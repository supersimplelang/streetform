<?php
session_start();
if(!isset( $_SESSION['temp_user'])){
    header("Location: login.php");
    exit;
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

<?php
include "../components/header.php";

?>

<div class="container h-screen flex items-center justify-center -translate-y-10">
    <div class="max-w-sm w-full">
        <form method="POST" action="../controller/verify_otp.php">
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