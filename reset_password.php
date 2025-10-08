<?php
// Include the database configuration
include('includes/config.php');

// --- Configuration ---
$emailToUpdate = '11@example.com';
$newPassword = '1111';
// ---------------------

echo '<div style="font-family: sans-serif; line-height: 1.6;">';
echo "<h1>Admin Password Reset Script</h1>";

// 1. Generate a new, guaranteed-correct hash for the password
$newHash = password_hash($newPassword, PASSWORD_DEFAULT);

if (!$newHash) {
    die('<p style="color: red;"><strong>Error:</strong> Could not generate a new password hash. Please check your PHP installation.</p>');
}

echo "<p>Attempting to update password for: <strong>" . htmlspecialchars($emailToUpdate, ENT_QUOTES, 'UTF-8') . "</strong></p>";
echo "<p>New password will be: <strong>" . htmlspecialchars($newPassword, ENT_QUOTES, 'UTF-8') . "</strong></p>";
echo "<p>Generated Hash:<br><code>" . htmlspecialchars($newHash, ENT_QUOTES, 'UTF-8') . "</code></p>";
echo "<hr>";

// 2. Prepare and execute the database update
$stmt = mysqli_prepare($db_conn, "UPDATE `accounts` SET `password` = ? WHERE `email` = ?");

if ($stmt === false) {
    die('<p style="color: red;"><strong>Database Error:</strong> Could not prepare the update statement. Please check your table and column names.</p><p><strong>MySQL Error:</strong> ' . mysqli_error($db_conn) . '</p>');
}

mysqli_stmt_bind_param($stmt, "ss", $newHash, $emailToUpdate);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo '<p style="color: green; font-weight: bold;">✅ SUCCESS: The password has been updated in the database.</p>';
        echo '<p>You should now be able to log in.</p>';
    } else {
        echo '<p style="color: orange; font-weight: bold;">⚠️ WARNING: The query ran, but no rows were updated. This means the user with email "' . htmlspecialchars($emailToUpdate, ENT_QUOTES, 'UTF-8') . '" was not found in the database.</p>';
    }
} else {
    echo '<p style="color: red;"><strong>Database Error:</strong> Failed to execute the update statement.</p>';
    echo '<p><strong>MySQL Error:</strong> ' . mysqli_stmt_error($stmt) . '</p>';
}

mysqli_stmt_close($stmt);
mysqli_close($db_conn);

echo "<hr>";
echo '<p><strong>Next Step:</strong> Please try to <a href="login.php">log in now</a> with the email and password shown above.</p>';
echo '</div>';
?>