<?php
$sql = "SELECT 
            COUNT(CASE WHEN r.role_name IN ('Customer', 'Seller') THEN 1 END) AS total,
            COUNT(CASE WHEN u.status = 'Pending' THEN 1 END) AS pending,
            COUNT(CASE WHEN u.status = 'Approved' THEN 1 END) AS approved,
            COUNT(CASE WHEN u.status = 'Rejected' THEN 1 END) AS rejected
        FROM user u
        JOIN role r ON u.role_id = r.role_id";

$counts = $conn->query($sql)->fetch(PDO::FETCH_ASSOC);

$total_users   = $counts['total'];
$pending_user  = $counts['pending'];
$approved_user = $counts['approved'];
$rejected_user = $counts['rejected'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

 <div class="bg-white p-5 rounded">
    <div class="space-y-5">
        <div class="">
        <span class="text-sm text-gray-500">Welcome back admin!</span>
    </div>
    <hr class="text-gray-300"/>
     <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="flex flex-col border border-gray-200 bg-gray-50 p-8 rounded">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Date</span>
            <span class="text-sm font-bold text-gray-900">Today</span>
           <span class="text-xs text-gray-500">
            <?php date_default_timezone_set('Asia/Manila'); echo date('M d, Y h:i A'); ?> 
        </span>
        </div>
        <div class="flex flex-col border border-gray-200 bg-gray-50 p-8 rounded">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-gray-800"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Users</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">
                <?php echo $total_users;?>
            </span>
        </div>
        <div class="flex flex-col border border-gray-200 bg-gray-50 p-8 rounded">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-orange-400"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pending</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">  <?php echo $pending_user?></span>
        </div>
        <div class="flex flex-col border border-gray-200 bg-gray-50 p-8 rounded">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Approved</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">
                <?php
                 echo $approved_user;
                ?>
                </span>
        </div>
        <div class="flex flex-col border border-gray-200 bg-gray-50 p-8 rounded">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-red-500"></div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Rejected</span>
            </div>
            <span class="text-2xl font-bold text-gray-900">
                <?php echo $rejected_user;?>
            </span>
        </div>
    </div>
    </div>
 </div>
    
</body>
</html>