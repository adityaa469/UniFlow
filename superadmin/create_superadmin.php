
<?php
require_once __DIR__ . "/../config/db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        empty($name) ||
        empty($username) ||
        empty($email) ||
        empty($password)
    ) {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } else {

        // Check whether a Super Admin already exists
        $check = $conn->prepare(
            "SELECT id FROM users WHERE role = 'super_admin' LIMIT 1"
        );
        $check->execute();
        $existing = $check->get_result();

        if ($existing->num_rows > 0) {
            $message = "A Super Admin account already exists.";
            $messageType = "error";

        } else {

            // Check duplicate username or email
            $checkUser = $conn->prepare(
                "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1"
            );
            $checkUser->bind_param("ss", $username, $email);
            $checkUser->execute();

            if ($checkUser->get_result()->num_rows > 0) {
                $message = "Username or email already exists.";
                $messageType = "error";

            } else {

                // Hash password automatically
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Create Super Admin
                $sql = "INSERT INTO users
                        (name, username, email, password, role)
                        VALUES (?, ?, ?, ?, 'super_admin')";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "ssss",
                    $name,
                    $username,
                    $email,
                    $hashedPassword
                );

                if ($stmt->execute()) {
                    $message = "Super Admin account created successfully! You can now log in.";
                    $messageType = "success";
                } else {
                    $message = "Account creation failed.";
                    $messageType = "error";
                }

                $stmt->close();
            }

            $checkUser->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Super Admin - UniFlow</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(15,40,66,0.08);
        }

        h1 {
            font-size: 25px;
            margin-bottom: 10px;
            color: #0f2842;
        }

        .subtitle {
            color: #667587;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #213146;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dfe4eb;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #245b90;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #245b90;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1c3958;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #edf6f1;
            color: #286a50;
        }

        .error {
            background: #fdeeee;
            color: #ad4040;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Create Super Admin</h1>

    <p class="subtitle">
        Set up the initial UniFlow administrator account.
    </p>

    <?php if ($message !== ""): ?>
        <div class="message <?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($messageType !== "success"): ?>

    <form method="POST">

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            required
        >

        <button type="submit">Create Super Admin</button>

    </form>

    <?php endif; ?>

</div>

</body>
</html>
