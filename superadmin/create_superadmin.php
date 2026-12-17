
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
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f5f7fa;
            color: #213247;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 34px;
            border: 1px solid #dde5ed;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(16, 41, 67, 0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .brand-icon {
            width: 24px;
            height: 24px;
            color: #102943;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 700;
            color: #102943;
            line-height: 1.1;
        }

        .university {
            display: block;
            font-size: 9.5px;
            letter-spacing: 1.1px;
            color: #586a80;
            margin-top: 2px;
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #213247;
            letter-spacing: -0.2px;
        }

        .subtitle {
            font-size: 14px;
            color: #586a80;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #213247;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dfe5ec;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            font-family: inherit;
            color: #213247;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus {
            outline: none;
            border-color: #255b91;
            box-shadow: 0 0 0 3px rgba(37, 91, 145, 0.12);
        }

        button {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            background: #173657;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 4px;
            transition: background 0.15s ease;
        }

        button:hover {
            background: #102943;
        }

        .message {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 500;
        }

        .success {
            background: #e9f4ee;
            color: #27654e;
        }

        .error {
            background: #fdeeee;
            color: #ad4040;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand">
        <svg class="brand-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 9l10-5 10 5-10 5-10-5z"/>
            <path d="M6 11v5c3.5 3 8.5 3 12 0v-5"/>
            <path d="M22 9v7"/>
        </svg>
        <div>
            <span class="brand-name">Uniflow</span>
            <span class="university">KATHMANDU UNIVERSITY</span>
        </div>
    </div>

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
