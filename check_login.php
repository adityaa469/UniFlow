
<?php

require_once __DIR__ . "/config/db.php";

$username = "superadmin";
$password = "UniFlow@123";

$sql = "SELECT password FROM users WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user["password"])) {
        echo "SUCCESS: Password is correct.";
    } else {
        echo "FAILED: Password hash does not match.";
    }

} else {
    echo "FAILED: Super Admin user not found.";
}

$stmt->close();
$conn->close();

?>
