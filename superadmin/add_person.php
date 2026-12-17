<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/../config/db.php";

$page_title = "Add person";
$active = "people";

$message = "";
$messageType = "";
$old = ["name" => "", "username" => "", "email" => "", "role" => "student"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role     = $_POST["role"] ?? "student";

    $old = compact("name", "username", "email", "role");

    $validRoles = ["student", "teacher", "admin", "super_admin"];

    if ($name === "" || $username === "" || $email === "" || $password === "") {
        $message = "Please fill in all fields.";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        $messageType = "error";
    } elseif (!in_array($role, $validRoles, true)) {
        $message = "Invalid role selected.";
        $messageType = "error";
    } else {
        $check = $conn->prepare(
            "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1"
        );
        $check->bind_param("ss", $username, $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $message = "Username or email already exists.";
            $messageType = "error";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
                "INSERT INTO users (name, username, email, password, role)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssss", $name, $username, $email, $hashed, $role);

            if ($stmt->execute()) {
                $newId = $conn->insert_id;
                $log = $conn->prepare(
                    "INSERT INTO activity_log (user_id, action, details)
                     VALUES (?, 'person_added', ?)"
                );
                $details = "$name ($username) added as " . ucwords(str_replace("_", " ", $role));
                $log->bind_param("is", $_SESSION["user_id"], $details);
                $log->execute();
                $log->close();

                header("Location: people.php?added=1");
                exit();
            } else {
                $message = "Could not create the account. Please try again.";
                $messageType = "error";
            }
            $stmt->close();
        }
        $check->close();
    }
}
require_once __DIR__ . "/includes/header.php";
?>

<div class="page-header">
    <div>
        <h1>Add person</h1>
        <p class="subtitle">
            Admit a new member to the UniFlow portal. They will be able to log
            in immediately with the credentials below.
        </p>
    </div>
    <div class="actions">
        <a class="btn" href="people.php">Back to people</a>
    </div>
</div>

<div class="card" style="max-width: 640px;">

    <?php if ($message !== ""): ?>
        <div class="notice <?= $messageType ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Full name <span class="req">*</span></label>
                <input type="text" id="name" name="name" required
                       value="<?= e($old["name"]) ?>">
            </div>

            <div class="form-group">
                <label for="username">Username <span class="req">*</span></label>
                <input type="text" id="username" name="username" required
                       value="<?= e($old["username"]) ?>">
                <div class="hint">Used to log in. Must be unique.</div>
            </div>

            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" required
                       value="<?= e($old["email"]) ?>">
            </div>

            <div class="form-group">
                <label for="role">Role <span class="req">*</span></label>
                <select id="role" name="role">
                    <option value="student" <?= $old["role"] === "student" ? "selected" : "" ?>>Student</option>
                    <option value="teacher" <?= $old["role"] === "teacher" ? "selected" : "" ?>>Teacher</option>
                    <option value="admin" <?= $old["role"] === "admin" ? "selected" : "" ?>>Admin</option>
                    <option value="super_admin" <?= $old["role"] === "super_admin" ? "selected" : "" ?>>Super Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Password <span class="req">*</span></label>
                <input type="password" id="password" name="password" required minlength="8">
                <div class="hint">At least 8 characters. Stored as a secure hash.</div>
            </div>
        </div>

        <div class="form-row">
            <a class="btn" href="people.php">Cancel</a>
            <button type="submit" class="btn primary">Add person</button>
        </div>

    </form>
</div>

<?php
$conn->close();
require_once __DIR__ . "/includes/footer.php";
?>
