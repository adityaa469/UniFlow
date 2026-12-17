
<?php

require_once __DIR__ . "/config/db.php";

// Set the Super Admin password
$username = "superadmin";
$newPassword = "UniFlow@123";

// Generate a fresh password hash
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Update the database
$sql = "UPDATE users
        SET password = ?
        WHERE username = ?
        AND role = 'super_admin'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashedPassword, $username);

if ($stmt->execute()) {

    if ($stmt->affected_rows === 1) {
        echo "SUCCESS: Super Admin password updated!<br>";

        // Verify the saved password
        if (password_verify($newPassword, $hashedPassword)) {
            echo "SUCCESS: Password verification passed.";
        }

    } else {
        echo "No user was updated. Check the username and role.";
    }

} else {
    echo "Database update failed.";
}

$stmt->close();
$conn->close();

?>
