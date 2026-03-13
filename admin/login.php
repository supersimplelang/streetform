<?php
include '../config/db.php';

if(isset($_SESSION['admin-info'])){
    header("Location: index.php?page=dashboard");
    exit();
}


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    print_r($password);

    if(empty($username) || empty($password)){
        echo "Please fill in all fields";
        exit;
    }


$stmt = $conn->prepare(
    'SELECT a.admin_id,  u.username, u.email,u.password, u.gender , r.role_name
            FROM user u
            JOIN admin a
            ON u.user_id = a.user_id
            JOIN role r
            ON r.role_id = u.role_id
            WHERE u.username =  :username');

$stmt->execute(['username' => $username]);

$checkAdmin = $stmt->fetch(PDO::FETCH_ASSOC);

if($checkAdmin && password_verify($password, $checkAdmin['password'])){
        $_SESSION['admin-info'] = [
            'admin_id' => $checkAdmin['admin_id'],
            'username' => $checkAdmin['username'],
            'role' => $checkAdmin['role_name'],
        ];
        // print_r($_SESSION['admin-info']);
        header('Location: index.php?page=dashboard');
        exit;
}

        echo 'Wrong username or password';
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Admin Login</title>
</head>
<body>

<div class="h-screen bg-black/50 flex items-center justify-center">
    <div class="max-w-sm mx-auto w-full shadow-[2px_2px_10px_rgba(0,0,0,0.8)] rounded">
        <div class="bg-gray-100 p-5 rounded-lg">
            <form action="login.php" method="POST">
                <h1 class="text-xl font-medium mb-5">
                    <span>Admin</span>
                </h1>
               <div class="space-y-3">
                    <div>
                    <label for="username" class="block">
                        <span class="text-sm font-medium">Username *</span>
                    </label>
                    <input id="username" name="username" type="text" class="border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full rounded px-2 py-2">
                </div>
                <div>
                    <label for="password" class="block">
                        <span class="text-sm font-medium">Password *</span>
                    </label>
                    <input id="password" name="password" type="password" class="border shadow-[2px_2px_0_rgba(0,0,0,0.8)] w-full rounded px-2 py-2">
                </div>
                <button type="submit" class="bg-black/80 hover:bg-black/50 py-2 w-full rounded-lg text-white cursor-pointer">Login</button>
               </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>