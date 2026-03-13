<?php
session_start();

include_once "../../config/db.php";

// Check if user is logged in
if (!isset($_SESSION['user_data']['user_id'])) {
    // Show onboarding for logged-in user
    if (isset($_SESSION['temp_user'])) {
        // User is in registration process
        header("Location: ./auth/otp-verification.php");
        exit();
    }
    header("Location: ./auth/login.php");
    exit();
}

// If admin, redirect to dashboard
if ($_SESSION['user_data']['role'] === "Admin") {
    header("Location: ./roles/admin/dashboard/approvals.php");
    exit();
}

// If seller, show seller onboarding
if ($_SESSION['user_data']['role'] === "Seller") {
    // Check if seller is verified/onboarded
    $sql = "SELECT * FROM user WHERE user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':user_id' => $_SESSION['user_data']['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://kit.fontawesome.com/e9d0629a86.js" crossorigin="anonymous"></script>
    <title>Complete Your Profile</title>
</head>
<body>

<?php
include_once './components/header.php'
?>

<div class="min-h-screen max-w-5xl mx-auto flex items-center p-4">
    <div class="w-full">
        
        <div class="text-center mb-10">
            <span class="text-3xl font-medium">Complete Your Profile</span>
            <p class="text-gray-600 mt-2">Add your information to get started</p>
        </div>

        <div class="w-full rounded border-2 border-black bg-white shadow-[4px_4px_0_rgba(0,0,0,1)]">
            <form method="POST" action="./controller/update-profile.php" class="flex flex-col md:flex-row items-center justify-between p-10 gap-10">
                
                <!-- Left Side: Profile Image -->
                <div class="flex flex-col items-center space-y-4 shrink-0">
                    <div class="h-40 w-40 border-2 border-black overflow-hidden bg-gray-50 flex items-center justify-center">
                        <img id="profile-preview" src="https://via.placeholder.com/160" alt="profile-image" class="h-full w-full object-cover">
                    </div>
                    <div class="text-center">
                        <label for="select-profile-image" class="block text-sm font-medium mb-2 cursor-pointer hover:text-blue-600">
                            <i class="fa-solid fa-upload"></i>
                            <span class="text-xs">Upload profile picture</span>
                        </label>
                        <input type="file" id="select-profile-image" name="profile_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                    </div>
                </div>

                <!-- Right Side: Form Inputs -->
                <div class="space-y-5 w-full max-w-md">
                    <div>
                        <label class="block text-sm font-medium mb-2">Phone Number</label>
                        <input type="tel" name="phone" placeholder="Phone number" class="px-5 py-3 border-2 border-black w-full shadow-[2px_2px_0_rgba(0,0,0,1)] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Shipping Address</label>
                        <textarea name="address" placeholder="Shipping Address" rows="3" class="px-5 py-3 border-2 border-black w-full shadow-[2px_2px_0_rgba(0,0,0,1)] focus:outline-none"></textarea>
                    </div>

                    <?php if (isset($user) && $_SESSION['user_data']['role'] === "Seller"): ?>
                    <div>
                        <label class="block text-sm font-medium mb-2">Business Name</label>
                        <input type="text" name="business_name" placeholder="Your Business Name" class="px-5 py-3 border-2 border-black w-full shadow-[2px_2px_0_rgba(0,0,0,1)] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Business Description</label>
                        <textarea name="business_description" placeholder="Tell us about your business" rows="3" class="px-5 py-3 border-2 border-black w-full shadow-[2px_2px_0_rgba(0,0,0,1)] focus:outline-none"></textarea>
                    </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="px-5 py-3 bg-[#1C1D1D] w-full font-medium text-white shadow-[4px_4px_0_rgba(0,0,0,0.5)] hover:-translate-y-0.5 active:translate-y-1 active:shadow-none transition-all duration-100 rounded cursor-pointer uppercase tracking-wider">
                        Complete Profile
                    </button>

                    <a href="./index.php" class="block text-center text-sm text-blue-600 hover:text-blue-800">
                        Skip for now
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-preview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
</script>

</body>
</html>
