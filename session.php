<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$site_url = 'http://localhost/AJ/';

// This function is for pages INSIDE the admin folder
function check_admin_session() {
    global $site_url;
    // If not logged in, or not an admin, redirect to the main login page.
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || $_SESSION['user_type'] !== 'admin') {
        header('Location: ' . $site_url . 'login.php');
        exit;
    }
}
?>