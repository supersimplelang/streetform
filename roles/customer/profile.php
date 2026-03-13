<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_data']['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include_once "../../../../config/db.php";

$user_id = $_SESSION['user_data']['user_id'];

// Get user details
$sql = "SELECT u.*, r.role_name FROM user u
        JOIN role r ON u.role_id = r.role_id
        WHERE u.user_id = :user_id";

$stmt = $conn->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user's orders
$sql_orders = "SELECT o.* FROM orders o
              WHERE o.user_id = :user_id
              ORDER BY o.created_at DESC
              LIMIT 10";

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
    <title>My Account</title>
</head>
<body>
    <?php include "../../../../components/header.php"; ?>

    <div class="max-w-7xl mx-auto p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 rounded-full bg-gray-300 mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">
                                <?php echo strtoupper(substr($user['first_name'], 0, 1)); ?>
                            </span>
                        </div>
                        <h3 class="font-bold text-lg"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                        <p class="text-gray-600 text-sm"><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                            <?php echo htmlspecialchars($user['role_name']); ?>
                        </span>
                    </div>

                    <nav class="space-y-2">
                        <a href="profile.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">
                            My Profile
                        </a>
                        <a href="orders.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">
                            My Orders
                        </a>
                        <a href="settings.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">
                            Settings
                        </a>
                        <a href="../../../../controller/logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 rounded">
                            Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="md:col-span-3 space-y-6">
                <!-- Profile Section -->
                <section class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold mb-6">My Profile</h2>
                    <form class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['first_name']); ?>" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['last_name']); ?>" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Male" <?php echo $user['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo $user['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo $user['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-black text-white rounded hover:bg-gray-800 transition">
                            Save Changes
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</body>
</html>
