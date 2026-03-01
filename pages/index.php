<?php
session_start();

// 1. Kick out users who aren't logged in at all
if (!isset($_SESSION['user_data']['user_id'])) {
    header("Location: ./auth/login.php");
    exit();
}

// 2. Redirect Admins to their specific dashboard
// Removed isset(...) === "Admin" because isset returns true/false
if ($_SESSION['user_data']['role'] === "Admin") {
    header("Location: ./roles/admin/dashboard/approvals.php");
    exit(); 
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <title>Home</title>
</head>
<body>
    <?php
    include "../components/header.php";
    ?>

   <section class="flex items-center">
    <div class="relative w-full aspect-[2/1]">
        <div class="">
            <img src="../assets/DOTCOM_DESKTOP_2000x1000_91b4f289-d914-4bb0-ba7e-918ad5d51946.webp" class="hidden sm:block w-full h-full">
            <img src="../assets/DOTCOM_MOBILE_500x1000_43188c2b-5a9f-47b5-b049-67285eea19ae.webp" class="block sm:hidden w-full h-full">
        </div>
        <div class="absolute bottom-20 left-1/2 -translate-x-1/2 font-bold text-lg">
            <button class="px-8 py-3 bg-black/50 text-white rounded">SHOP NOW</button>
        </div>
    </div>
   </section>



   <section class="min-h-screen">
    <div class="relative w-full aspect-[2/1] ">
        <div>
            <img src="../assets/2000x1000_men_women.jpg" class="hidden sm:block w-full h-full">
             <img src="../assets/500x1000_men_women.webp" class="block sm:hidden w-full h-full">
        </div>

         <div class="absolute bottom-20 left-1/2 -translate-x-1/2 right-0 ">
             
           <div class="flex flex-col gap-2 sm:justify-between sm:flex-row font-bold text-lg">
             <a href="men-categories.php" class="px-5 py-3 bg-black/50 active:bg-black/70 text-white rounded cursor-pointer">SHOP MEN</a>

            <button class="px-5 py-3 bg-black/50 text-white  active:bg-black/70 rounded cursor-pointer">SHOP LADIES</button>
           </div>
        </div>
        
    </div>
    
   </section>

   
    
</body>
</html>