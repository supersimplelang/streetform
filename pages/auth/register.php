 <?php
  session_start();

  // Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect them to the dashboard or home page
    header("Location: ./index.php");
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
  <?php
     include "../../components/header.php"
  ?>

  <div class="flex justify-center items-center ">
    <div class="max-w-md w-full py-20">
     <form action="../controller/register.php" method="POST">
    <div class="space-y-10">
        <div class="text-center">
          <h1 class="text-3xl font-bold font-inter">Sign In</h1>
        </div>
     <div class="space-y-10">

     <!-- Person Info -->
      <div>
          <label for="fullname" class="block text-sm font-medium">FULL NAME *</label>
         <input type="text" id="fullname" name="fullname" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="John Doe">
      </div>
      <div>
         <label for="email" class="block text-sm font-medium">EMAIL *</label>
         <input type="email" id="email" name="email" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="email@domain.com">
      </div>
      <div>
         <label for="password" class="block text-sm font-medium">PASSWORD *</label>
         <input type="password" id="password" name="password" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="********">
      </div>
      <!-- <div>
        <label for="mobile" class="block text-sm font-medium">MOBILE *</label>
         <input type="text" id="mobile" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="+639123456789">
      </div> -->
      <!-- <div>
        <label for="birthday" class="block text-sm font-medium">BIRTHDAY *</label>
         <input type="date" id="birthday" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm text-gray-500" placeholder="MM/DD/YYYY">
      </div> -->

       <!-- Gender -->
      <div class="flex items-center justify-between gap-10">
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
      <!-- Province -->
      <!-- <div>
        <label for="birthday" class="block text-sm font-medium">PROVINCE *</label>
         <select name="" id="" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm text-gray-500">
          <option value="">Select Province</option>
          <option value="Misamis Occidental">Misamis Occidental</option>
          <option value="Misamis Oriental">Misamis Oriental</option>
          <option value="Bukidnon">Bukidnon</option>
          <option value="Lanao del Norte">Lanao del Norte</option>
          <option value="Lanao del Sur">Lanao del Sur</option>
         </select>
      </div> -->

      <!-- City -->
      <!-- <div>
        <label for="birthday" class="block text-sm font-medium">CITY *</label>
         <select name="" id="" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm text-gray-500">
          <option value="">Select City</option>
          <option value="Ozamiz City">Ozamiz City</option>
          <option value="Cagayan de Oro">Cagayan de Oro</option>
          <option value="Tangub">Tangub</option>
         </select>
      </div>
       -->
     </div>
     <button type="submit" class="bg-[#1C1D1D] px-5 py-2 font-bold text-white w-full cursor-pointer">Create Account</button>
     <div class="text-center"> 
      <a href="./login.php" class="text-sm underline">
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