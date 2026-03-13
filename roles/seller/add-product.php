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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Add New Product</title>
</head>
<body>
    <?php include "../../../../components/header.php"; ?>

    <div class="max-w-4xl mx-auto p-8">
        <h1 class="text-3xl font-bold mb-8">Add New Product</h1>

        <form method="POST" action="../../../../controller/add-product.php" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-black">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                    <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-black">
                        <option value="">Select Category</option>
                        <option value="Men - Tops">Men - Tops</option>
                        <option value="Men - Bottoms">Men - Bottoms</option>
                        <option value="Men - Scents">Men - Scents</option>
                        <option value="Men - Outerwear">Men - Outerwear</option>
                        <option value="Women - Tops">Women - Tops</option>
                        <option value="Women - Bottoms">Women - Bottoms</option>
                        <option value="Women - Scents">Women - Scents</option>
                        <option value="Women - Outerwear">Women - Outerwear</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                    <input type="number" name="price" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-black">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stock *</label>
                    <input type="number" name="stock" required class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-black">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-black"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Images</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded">
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-black text-white rounded hover:bg-gray-800 transition">
                    Add Product
                </button>
                <a href="dashboard.php" class="px-6 py-2 border border-gray-300 rounded hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html>
