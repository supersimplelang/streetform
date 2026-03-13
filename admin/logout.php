<?php
// session_destroy(); 

if(isset($_POST['logout'])){
    print_r($_POST['logout']);
}

// 2. Erase all session data from the server
// header("Location: ./index.php?page=login"); // 3. Send the user away
// exit;               // Always exit to stop script execution
