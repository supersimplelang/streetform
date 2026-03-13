<?php
session_start();

// Check if user is logged in and is a seller
if (!isset($_SESSION['user_data']['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

if ($_SESSION['user_data']['role'] !== "Seller") {
    header("Location: ../../index.php");
    exit();
}

include_once "../../../../config/db.php";

$seller_id = $_SESSION['user_data']['user_id'];

// Get seller's products
$sql_products = "SELECT p.*, COUNT(pi.image_id) as image_count
                FROM product p
                LEFT JOIN product_images pi ON p.product_id = pi.product_id
                WHERE p.seller_id = :seller_id
                GROUP BY p.product_id
                ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql_products);
$stmt->execute([':seller_id' => $seller_id]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total stats
$sql_stats = "SELECT 
    COUNT(DISTINCT p.product_id) as total_products,
    COUNT(DISTINCT o.order_id) as total_orders,
    SUM(CASE WHEN o.order_status = 'Completed' THEN o.total_amount ELSE 0 END) as total_revenue
FROM product p
LEFT JOIN orders o ON p.product_id = o.product_id
WHERE p.seller_id = :seller_id";

$stmt = $conn->prepare($sql_stats);
$stmt->execute([':seller_id' => $seller_id]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Seller Dashboard</title>
</head>
<body>
    <?php include "../../../../components/header.php"; ?>

    <div class="max-w-7xl mx-auto p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold mb-2">Seller Dashboard</h1>
            <p class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['user_data']['first_name']); ?>!</p>
        </div>

        <!-- Stats Section -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500 text-sm font-semibold mb-2">TOTAL PRODUCTS</h3>
                <p class="text-3xl font-bold"><?php echo $stats['total_products'] ?? 0; ?></p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500 text-sm font-semibold mb-2">TOTAL ORDERS</h3>
                <p class="text-3xl font-bold"><?php echo $stats['total_orders'] ?? 0; ?></p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500 text-sm font-semibold mb-2">TOTAL REVENUE</h3>
                <p class="text-3xl font-bold">₱<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></p>
            </div>
        </section>

        <!-- Products Section -->
        <section class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Your Products</h2>
                <a href="add-product.php" class="px-4 py-2 bg-black text-white rounded hover:bg-gray-800 transition">
                    Add New Product
                </a>
            </div>

            <?php if (count($products) > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Product Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Category</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Price</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Stock</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Created</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo htmlspecialchars($product['name']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo htmlspecialchars($product['category'] ?? 'N/A'); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900">₱<?php echo number_format($product['price'], 2); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo $product['stock'] ?? 0; ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <a href="edit-product.php?id=<?php echo $product['product_id']; ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <a href="delete-product.php?id=<?php echo $product['product_id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="p-6 text-center text-gray-500">
                <p>You haven't added any products yet.</p>
                <a href="add-product.php" class="mt-4 inline-block px-4 py-2 bg-black text-white rounded hover:bg-gray-800 transition">
                    Add Your First Product
                </a>
            </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
