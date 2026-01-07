<?php



session_start(); // or db.php include

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}



// add this code to every page to make it send anyone back to login if they arent logged


if ($_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit;
}

// This for admin pages to prevent access 

?>
