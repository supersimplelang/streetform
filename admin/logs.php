<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> </style>
</head>
<body class="bg-white text-black antialiased">
    <div class="flex min-h-screen">
    

        <!-- Main Content -->
        <main class="flex-1 p-12">
            <header class="flex justify-between items-end mb-12">
                <h2 class="text-4xl font-light tracking-tight">System Logs</h2>
                <span class="text-[10px] uppercase font-bold border border-black px-2 py-1">Real-time Monitoring</span>
            </header>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-black text-[10px] uppercase tracking-[0.2em] font-bold">
                            <th class="py-4">Timestamp</th>
                            <th class="py-4">User Role</th>
                            <th class="py-4">Action Taken</th>
                            <th class="py-4">Entity Affected</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-6 font-mono text-xs">2023-10-24 14:02</td>
                            <td class="py-6 uppercase text-[10px] font-bold">Seller</td>
                            <td class="py-6 italic">Created New Transaction</td>
                            <td class="py-6">Product #882 (Linen Shirt)</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-6 font-mono text-xs">2023-10-24 13:45</td>
                            <td class="py-6 uppercase text-[10px] font-bold">Customer</td>
                            <td class="py-6 italic">Finalized Purchase</td>
                            <td class="py-6">Order #TRX-9901</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
