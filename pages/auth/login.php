  <?php
  session_start();

  // Check if the user is already logged in
if (isset($_SESSION['user_data'])) {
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <title>Login</title>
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

    <div class="h-screen flex justify-center items-center ">
      <div class="max-w-md w-full -translate-y-20">
      <form action="../../controller/login.php" method="POST">
      <div class="space-y-10">
          <div class="text-center">
            <h1 class="text-3xl font-bold font-inter">Sign In</h1>
          </div>
      <div class="space-y-10">
        <div class="">
          <input type="email" name="email"  class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="E-mail address" required>
        </div>
        <div class="">
          <input type="password" name="password" class="px-2 py-3 border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full text-sm" placeholder="Password" required>
        </div>
      </div>
      <button type="submit" class="bg-[#1C1D1D] hover:bg-[#000000] px-5 py-2 font-bold text-white w-full cursor-pointer">Sign In</button>
        <p class="text-center text-sm">
          <a href="register.php" class="underline">I DON'T HAVE AN ACCOUNT YET</a>
        </p>
      </div>
      </form>
    
      </div>
    
    </div>
    
  </body>
  </html>