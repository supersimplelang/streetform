    <?php
    ob_start(); 
    session_start();
    include "../config/db.php";

    // if(!isset($_SESSION['admin-info']['role']) && $_SESSION['admin-info']['role'] != 'Admin' ){
    //     header('Location: login.php');
    //     exit;
    // }

    // print_r($_SESSION['admin-info'])
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://kit.fontawesome.com/e9d0629a86.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <title>Admin</title>
    </head>
    <body>

    <header class="sticky top-0 z-10 w-full bg-gray-100 shadow-[2px_2px_0_rgba(0,0,0,0.8)]">
    <div class="h-10 flex items-center justify-between px-8">

    <div class="">
        <span class="text-md font-medium">Street Form</span>
    </div>
            <nav>
                <ul class="flex items-center gap-4">
                    <li class="relative">
                        <button class="px-4 py-2 text-xs font-medium text-gray-500 hover:text-white hover:bg-gray-800 rounded-md transition-all">
                            Notifications
                        </button>
                     
                            <span class="h-1 w-1 p-2 text-xs text-white bg-red-500 rounded-full absolute top-0 right-0 flex items-center justify-center">10</span>
                    </li>
                    <li>
                        <button class="px-4 py-2 text-xs font-medium text-gray-500 hover:text-white hover:bg-gray-800 rounded-md transition-all">
                            Profile
                        </button>
                    </li>
                    <li>
                        <select name="" id="" class="py-2 px-2">
                            <option>Admin</option>
                            <option >
                                <a href="/streetform/controller/logout.php" class="bg-gray-600 px-5 py-2 text-sm font-semibold text-white hover:bg-gray-500 rounded-md shadow-sm transition-all cursor-pointer">
                            Profile
                        </a>
                    </option>
                            <option name="logout">
                                <a href="logout.php" class="bg-gray-600 px-5 py-2 text-sm font-semibold text-white hover:bg-gray-500 rounded-md shadow-sm transition-all cursor-pointer">
                            Logout
                        </a>
                    </option>
                        </select>
                    </li>
                </ul>
            </nav>
    </div>
    </header>

    <div class="flex">
        <aside class="sticky top-0 h-screen flex-shrink-0 border-r w-40 flex flex-col bg-[#1C1D1D] text-white shadow-lg">

        <nav class="mt-6 ">
            <ul class="space-y-2">
                <li>
                    <a href="index.php?page=dashboard" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-gray-400">
                        <i class="fas fa-columns"></i>
                        <span class="text-sm">DASHBOARD</span>
                    </a>
                </li>
                <li class="group">
                <a href="index.php?page=pending_users" 
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
                        <i class="fas fa-hourglass-half group-hover:animate-spin"></i>
                    <span class="text-sm">PENDING USERS</span>
                </a>
                </li>
                <li class="group">
                <a href="index.php?page=categories" 
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
                        <i class="fas fa-hourglass-half group-hover:animate-spin"></i>
                    <span class="text-sm">Categories</span>
                </a>
                </li>
                <li class="group">
                    <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400 ">
                        <i class="fas fa-bell group-hover:animate-bounce"></i>
                        <span class="text-sm">NOTIFICATIONS</span>
                    </a>
                </li>
                <li class="group">
                    <a href="index.php?page=logs" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
                        <i class="fas fa-history group-hover:animate-[spin_1s_linear_infinite_reverse]"></i>
                        <span class="text-sm">LOGS</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
                        <i class="fas fa-gear"></i>

                        <span class="text-sm">SETTINGS</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <main id="main-field" class="flex-1 p-8 bg-gray-200">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        include $_GET['page'].'.php';
        ?>
    </main>
    </div>

        
    </body>
    </html>