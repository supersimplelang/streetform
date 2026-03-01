<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <aside class="sticky top-0 h-screen flex-shrink-0 border-r w-64 flex flex-col bg-[#1C1D1D] text-white shadow-lg">
    <div class="py-6 text-center border-b border-gray-700">
        <a href="#" class="text-lg font-semibold tracking-wide">ADMIN</a>
    </div>

    <nav class="mt-6 px-4">
        <ul class="space-y-2">
            <li>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
                    <i class="fas fa-columns"></i>
                    <span class="text-sm">DASHBOARD</span>
                </a>
            </li>
            <li class="group">
            <a href="/streetform/pages/roles/admin/dashboard/approvals.php" 
                 class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
                    <i class="fas fa-hourglass-half group-hover:animate-spin"></i>
                <span class="text-sm">PENDING USERS</span>
            </a>
            </li>
            <li class="group">
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400 ">
                    <i class="fas fa-bell group-hover:animate-bounce"></i>
                    <span class="text-sm">NOTIFICATIONS</span>
                </a>
            </li>
            <li class="group">
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-blue-400">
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
</body>
</html>