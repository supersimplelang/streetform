<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_data']['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include_once "../../../../config/db.php";

$user_id = $_SESSION['user_data']['user_id'];

// Get user's orders
$sql_orders = "SELECT o.* FROM orders o
              WHERE o.user_id = :user_id
              ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql_orders);
$stmt->execute([':user_id' => $user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>My Orders</title>
</head>
<body>
    <?php include "../../../../components/header.php"; ?>

    <div class="max-w-7xl mx-auto p-8">
        <h1 class="text-3xl font-bold mb-8">My Orders</h1>

        <?php if (count($orders) > 0): ?>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Order ID</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Amount</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium">#<?php echo $order['order_id']; ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td class="px-6 py-4 text-sm font-medium">₱<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                <?php echo htmlspecialchars($order['order_status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="order-details.php?id=<?php echo $order['order_id']; ?>" class="text-blue-600 hover:text-blue-800">
                                View Details
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            <p>You haven't placed any orders yet.</p>
            <a href="../../productList.php" class="mt-4 inline-block px-4 py-2 bg-black text-white rounded hover:bg-gray-800 transition">
                Start Shopping
            </a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
