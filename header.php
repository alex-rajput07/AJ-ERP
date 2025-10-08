<?php
// session_start() must be the very first thing in your script, before any HTML.
if (session_status() === PHP_SESSION_NONE) { session_start(); }

include_once('includes/config.php');

// If the user is already logged in and tries to access the login page, redirect them to their dashboard.
// This prevents them from seeing the login page again when they are already authenticated.
if (isset($_SESSION['login']) && $_SESSION['login'] === true && basename($_SERVER['PHP_SELF']) === 'login.php') {
    header('Location: ' . $_SESSION['user_type'] . '/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AJ ERP System</title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
  <!-- Google Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
  <!-- Bootstrap core CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
  <!-- Material Design Bootstrap -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/css/mdb.min.css" rel="stylesheet">
  <!-- Animate.css for animations -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <!-- JQuery -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <style>
    .btn{
      margin:0;
    }
  </style>
</head>
<body>
