<?php
include_once '../../../../config/db.php';

$sql = "SELECT 
            COUNT(CASE WHEN r.role_name IN ('Customer', 'Seller') THEN 1 END) AS total,
            COUNT(CASE WHEN u.status = 'Pending' THEN 1 END) AS pending,
            COUNT(CASE WHEN u.status = 'Approved' THEN 1 END) AS approved,
            COUNT(CASE WHEN u.status = 'Rejected' THEN 1 END) AS rejected
        FROM user u
        JOIN role r ON u.role_id = r.role_id";

$counts = $conn->query($sql)->fetch(PDO::FETCH_ASSOC);

// Now you have all variables in one array:
$total_users   = $counts['total'];
$pending_user  = $counts['pending'];
$approved_user = $counts['approved'];
$rejected_user = $counts['rejected'];
?>
