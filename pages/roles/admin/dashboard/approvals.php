<?php
session_start();
include_once "../../../../config/db.php";
include_once "../../../../controller/approvals.php";

if(!isset($_SESSION["user_data"]) || $_SESSION['user_data']['role']  !== "Admin"){
     http_response_code(404); 
    echo "<h1>404 PAGE NOT FOUND!</h1>";
    exit; 
}





?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/e9d0629a86.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Approvals</title>
</head>
<body class="bg-gray-50 font-sans text-gray-700">



<div class="flex">
  <div class="w-64 flex-shrink-0">
        <?php include "../../../../components/admin/sidebar.php" ?> 
    </div>

<div class="flex-1 h-screen overflow-y-auto">
    <?php
include "../../../../components/admin/header.php"
?>

 <main class="p-8 bg-gray-100 h-screen">   
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex flex-col border-r border-gray-100 last:border-0">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Date</span>
            <span class="text-sm font-bold text-gray-900">Today</span>
           <span class="text-xs text-gray-500">
            <?php date_default_timezone_set('Asia/Manila'); echo date('M d, Y h:i A'); ?> 
        </span>
        </div>
        <div class="flex flex-col border-r border-gray-100 last:border-0 pl-4">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-gray-800"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Users</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">
                <?php echo $total_users;?>
            </span>
        </div>
        <div class="flex flex-col border-r border-gray-100 last:border-0 pl-4">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-orange-400"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pending</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">  <?php echo $pending_user?></span>
        </div>
        <div class="flex flex-col border-r border-gray-100 last:border-0 pl-4">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Approved</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">  <?php
                 echo $approved_user;
                ?></span>
        </div>
        <div class="flex flex-col pl-4">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-red-500"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Rejected</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">  <?php echo $rejected_user;?></span>
        </div>
    </div>
       <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row justify-between items-center gap-4 mb-6">
            <div class="flex items-center gap-4 overflow-x-auto pb-2 w-full lg:w-auto">
                <button class="px-4 py-2 text-sm font-medium border-b-2 border-gray-800 text-gray-900 whitespace-nowrap">All</button>
                <button class="px-4 py-2 text-sm font-medium text-gray-400 hover:text-gray-600 whitespace-nowrap">Pending</button>
                <button class="px-4 py-2 text-sm font-medium text-gray-400 hover:text-gray-600 whitespace-nowrap">Approved</button>
                <button class="px-4 py-2 text-sm font-medium text-gray-400 hover:text-gray-600 whitespace-nowrap">Rejected</button>
            </div>
        
        <div class="flex items-center gap-3 w-full lg:w-auto">
            <div class="relative flex-grow lg:w-64">
                <input type="text" placeholder="Search Users..." class="w-full pl-10 pr-4 py-2 border border-gray-400 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
            </div>
           
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-semibold">
                <tr>

                    <th class="p-4">Image</th>
                    <th class="p-4">Fullname</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Gender</th>
                    <th class="p-4">Role</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">

                <?php

                $sql = "SELECT u.user_id, u.fullname,u.email,u.gender,r.role_name,u.status 
                        FROM user u
                        JOIN role r
                        ON u.role_id = r.role_id
                        WHERE r.role_name IN ('Customer', 'Seller') AND u.status = 'Pending'
                        ";

                $stmt = $conn->query($sql);

                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

               foreach ($users as $user): 
                    $roleClasses = match ($user['role_name']) {
                        'Seller' => 'bg-orange-50 text-orange-500',
                        'Customer'  => 'bg-blue-50 text-blue-500',
                        default    => 'bg-gray-50 text-gray-700',
                    };
                    $statusClasses = match ($user['status']) {
                        'Approved' => 'bg-emerald-50 text-emerald-700',
                        'Pending'  => 'bg-amber-50 text-amber-700',
                        'Rejected' => 'bg-red-50 text-red-700',
                        default    => 'bg-gray-50 text-gray-700',
                    };

                    $dotClasses = match ($user['status']) {
                        'Approved' => 'bg-emerald-500',
                        'Pending'  => 'bg-amber-700',
                        'Rejected' => 'bg-red-500',
                        default    => 'bg-gray-500',
                    };
               
               ?>

               
                   <tr class="hover:bg-gray-50">
                    <td class="p-4">
                         <div class="w-10 h-10 rounded-full bg-pink-100 overflow-hidden border border-gray-200">
                                <img src="https://i.pravatar.cc" alt="avatar">
                        </div>
                    </td>
                    <td class="p-4">
                            <span class="font-medium text-gray-900"><?php echo htmlspecialchars($user['fullname'])?></span>
                    </td>
                    <td class="p-4 text-gray-500"><?php echo htmlspecialchars($user['email'])?></td>
                    <td class="p-4 text-gray-500"><?php echo htmlspecialchars($user['gender'])?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded <?php echo $roleClasses;?> text-xs font-bold uppercase"><?php echo htmlspecialchars($user['role_name'])?></span>
                    </td>
                    <td class="p-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium ${}<?php echo $statusClasses;?>">
                            <span class="w-1 h-3 rounded-full <?php echo $dotClasses;?>"></span> <?php echo htmlspecialchars(string: $user['status'])?>
                        </span>
                    </td>
                    <?php if($user["status"] == "Pending"):?>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="../../../../controller/approve_pending_user.php?id=<?php echo $user['user_id'];?>" class="p-1.5 hover:bg-emerald-100 rounded text-gray-400 text-lg cursor-pointer">
                                        <i class="fas fa-check text-emerald-700"></i>    
                                        </a>
                                <a href="../../../../controller/reject_pending_user.php?id=<?php echo $user['user_id'];?>" class="p-1.5 hover:bg-gray-100 rounded text-red-400 text-lg cursor-pointer">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                 <?php endif;?> 

               <?php endforeach;?>        
                    
            </tbody>
        </table>
    </div>
               </main>
</div>
</div>



 

    
</body>
</html>