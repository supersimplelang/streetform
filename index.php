<?php
session_start();
include "./config/db.php";


$page = $_GET['page'] ?? 'home';



  switch ($page) {
    case 'product_details':
     
      break;
    
    default:
      
      break;
  }






?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://kit.fontawesome.com/e9d0629a86.js" crossorigin="anonymous"></script>
    <title>Streetform</title>
    
</head>
<body>
    <header class="sticky top-0 flex justify-between items-center px-10 py-5 shadow bg-[#1C1D1D] text-white z-10">
       
       <div class="explore">
       <a href="index.php?page=productList" class="p-2 flex flex-col justify-center items-center"> 
        <img src="./assets/streetform-images/EXPLORE_White_small.webp" class="size-8">
        <span class="text-xs">EXPLORE</span>
        </a>
       </div>


       <div class="relative group">
        <a href="index.php?page=home" class="text-2xl font-bold ">STREET FORM</a>
        <span class="absolute top-full left-1/2 transform   -translate-x-1/2 w-max opacity-0 group-hover:opacity-100  border border-white px-4 py-1 rounded text-xs transition-opacity duration-300">Home</span>
       </div>

       <div class="navbar text-xs flex items-center">

       <?php if (isset($_SESSION['user_data']['user_id'])):?>

      <!-- Shown only when Logged In -->
        <a href="index.php?page=logout" class="p-2 flex flex-col justify-center items-center">
          <img src="./assets/streetform-images/logoutbtn.png" class="size-8 ">
            <span class="text-xs">LOGOUT</span>
        </a>
       <?php else:?>
      <a href="index.php?page=login" class="p-2 flex flex-col justify-center items-center">
                  <img src="./assets/streetform-images/ACCOUNT_White_small.avif" class="size-8">
                  <span class="text-xs">ACCOUNT</span>
              </a>
       <?php endif;?>
        <a href="index.php?page=favorite" class="p-2 flex flex-col justify-center items-center">
            <img src="./assets/streetform-images/FAVORITES_White_small.avif" class="size-8">
            <span class="text-xs">FAVORITES</span>
        </a>
        <a href="index.php?page=bag" class="p-2 flex flex-col justify-center items-center cursor-pointer">
            <img src="./assets/streetform-images/BAG_White_small.avif" class="size-8">
            <span class="text-xs">BAG</span>
       </a>
       </div>
    </header>




<main id="main-field">

  <?php
  $page = $_GET['page'] ?? 'home';



  switch ($page) {
    case 'product_list':
      include "./productList.php";
      break;
    
    default:
      break;
  }




  ?>
  </main>


<el-dialog>
  <dialog id="drawer" aria-labelledby="drawer-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-hidden bg-transparent not-open:hidden backdrop:bg-transparent">
    <el-dialog-backdrop class="absolute inset-0 bg-gray-500/75 transition-opacity duration-500 ease-in-out data-closed:opacity-0"></el-dialog-backdrop>

    <div tabindex="0" class="absolute inset-0 pl-10 focus:outline-none sm:pl-16">
      <el-dialog-panel class="ml-auto block size-full max-w-md transform transition duration-500 ease-in-out data-closed:translate-x-full sm:duration-700">
        <div class="flex h-full flex-col overflow-y-auto bg-white shadow-xl">
          <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
            <div class="flex items-start justify-between">
              <h2 id="drawer-title" class="text-lg font-medium text-gray-900">Shopping cart</h2>
</body>
</html>

                    <div class="ml-4 flex flex-1 flex-col">
                      <div>
                        <div class="flex justify-between text-base font-medium text-gray-900">
                          <h3>
                            <a href="#">Zip Tote Basket</a>
                          </h3>
                          <p class="ml-4">$140.00</p>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">White and black</p>
                      </div>
                      <div class="flex flex-1 items-end justify-between text-sm">
                        <p class="text-gray-500">Qty 1</p>

                        <div class="flex">
                          <button type="button" class="font-medium text-indigo-600 hover:text-indigo-500">Remove</button>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
            <div class="flex justify-between text-base font-medium text-gray-900">
              <p>Subtotal</p>
              <p>$262.00</p>
            </div>
            <p class="mt-0.5 text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
            <div class="mt-6">
              <a href="#" class="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-xs hover:bg-indigo-700">Checkout</a>
            </div>
            <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
              <p>
                or
                <button type="button" command="close" commandfor="drawer" class="font-medium text-indigo-600 hover:text-indigo-500">
                  Continue Shopping
                  <span aria-hidden="true"> &rarr;</span>
                </button>
              </p>
            </div>
          </div>
        </div>
      </el-dialog-panel>
    </div>
  </dialog>
</el-dialog>
 <!-- Footer Space -->
    <footer class="bg-gray-100 py-20 mt-20 text-center">
        <div class="text-xs font-black uppercase tracking-[0.5em] text-gray-400">© 2026 StreetForm Fashion. All Rights Reserved.</div>
    </footer>
</body>
</html>