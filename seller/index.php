<?php

$page = isset($_GET['page']) ? $_GET['page'] : 'analytics';

// Whitelist allowed pages for security
$allowed = ['analytics', 'products', 'fulfillment', 'earnings'];

if (!in_array($page, $allowed)) {
    $page = 'analytics';
}

include $page . ".php";
?>