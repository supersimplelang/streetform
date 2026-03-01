<?php
session_start();    // 1. Resume the current session
session_destroy();  // 2. Erase all session data from the server
header("Location: /streetform/pages/auth/login.php"); // 3. Send the user away
exit;               // Always exit to stop script execution
