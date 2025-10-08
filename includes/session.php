<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$site_url = 'http://localhost/AJ/';

function check_session_and_role($allowed_role) {
    global $site_url;
    if (!isset($_SESSION['login'])) {
        header('Location: ' . $site_url . 'login.php'); // Fixed: Changed 'login.php' to 'login.php' to ensure correct redirection.
        exit;
    }

    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != $allowed_role) {
        $user_type = $_SESSION['user_type'];
        header('Location: ' . $site_url . $user_type . '/dashboard.php');
        exit();
    }
}
?>