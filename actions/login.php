<?php
// session_start() must be the very first thing in your script.
if (session_status() === PHP_SESSION_NONE) { session_start(); }

include_once('../includes/config.php');

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password  = trim($_POST['password']); // Trim whitespace from the password.
  
  // Prepare the SQL statement.
  $stmt = mysqli_prepare($db_conn, "SELECT * FROM `accounts` WHERE `email` = ?");

  // Always check if mysqli_prepare was successful before proceeding.
  if ($stmt === false) {
    die("<h1>Database Query Failed</h1><p>The database query could not be prepared. Please check the table name and columns in your SQL query and ensure the 'accounts' table exists.</p><p><strong>MySQL Error:</strong> " . mysqli_error($db_conn) . "</p>");
  }

  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  mysqli_stmt_close($stmt);

  if ($result && mysqli_num_rows($result) > 0)
  {
    // Fetch as an associative array instead of an object.
    // This can resolve very rare data type issues with password_verify().
    $user = mysqli_fetch_assoc($result);

    // Aggressively clean the hash from the database to remove any non-printable
    // characters or invisible whitespace (like a BOM) that might have been saved.
    $clean_hash = preg_replace('/[^\x20-\x7E]/', '', $user['password']);

    if (password_verify($password, $clean_hash)) {
      // --- SUCCESS! Password matches. ---
      $_SESSION['login'] = true;
      $_SESSION['session_id'] = uniqid();
      
      $_SESSION['user_type'] = $user['type'];
      $_SESSION['user_id'] = $user['id'];

      // Security: Regenerate session ID to prevent session fixation attacks.
      session_regenerate_id(true);

      header('Location: ../'.$user['type'].'/dashboard.php');
      exit();
    }
  }

  // If login fails for any reason, set an error message and redirect back.
  $_SESSION['error_msg'] = 'Invalid Credentials. Please try again.';
  header('Location: ../login.php');
  exit();
}
else {
    // Redirect to login if the form was not submitted.
    header('Location: ../login.php');
    exit();
}
?>