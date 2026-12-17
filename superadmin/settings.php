<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/../config/db.php";

$page_title = "System settings";
$active = "settings";

$message = "";
$messageType = "";

// Load current settings
$settings = [];
$res = $conn->query("SELECT `key`, `value` FROM settings");
while ($row = $res->fetch_assoc()) {
    $settings[$row["key"]] = $row["value"];
}

function sval($settings, $key, $default = "") {
    return $settings[$key] ?? $default;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = [
        "university_name",
        "academic_year",
        "default_language",
        "student_admissions",
        "teacher_admissions",
        "teacher_event_publishing",
        "activity_history",
        "account_removal",
    ];

    $upsert = $conn->prepare(
        "INSERT INTO settings (`key`, `value`) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)"
    );

    foreach ($fields as $f) {
        $value = trim($_POST[$f] ?? "");
        $upsert->bind_param("ss", $f, $value);
        $upsert->execute();
    }
    $upsert->close();

    $log = $conn->prepare(
        "INSERT INTO activity_log (user_id, action, details) VALUES (?, 'settings_updated', 'System settings saved')"
    );
    $log->bind_param("i", $_SESSION["user_id"]);
    $log->execute();
    $log->close();

    header("Location: settings.php?saved=1");
    exit();
}

$conn->close();
require_once __DIR__ . "/includes/header.php";
?>

<div class="page-header">
    <div>
        <h1>System settings</h1>
        <p class="subtitle">
            Manage portal preferences, access policies and university
            notifications.
        </p>
    </div>
</div>

<?php if (isset($_GET["saved"])): ?>
    <div class="notice success">Settings saved successfully.</div>
<?php endif; ?>

<form method="POST">

<div class="card">
    <h2>University preferences</h2>
    <p class="card-sub">
        These preferences are used across student, teacher, admin and
        super admin portals.
    </p>

    <div class="form-grid">
        <div class="form-group">
            <label for="university_name">University name</label>
            <input type="text" id="university_name" name="university_name"
                   value="<?= e(sval($settings, "university_name", "Kathmandu University")) ?>">
        </div>
        <div class="form-group">
            <label for="academic_year">Academic year</label>
            <input type="text" id="academic_year" name="academic_year"
                   value="<?= e(sval($settings, "academic_year", "2026-27")) ?>">
        </div>
        <div class="form-group">
            <label for="default_language">Default portal language</label>
            <select id="default_language" name="default_language">
                <option <?= sval($settings, "default_language", "English") === "English" ? "selected" : "" ?>>English</option>
                <option <?= sval($settings, "default_language") === "नेपाली" ? "selected" : "" ?>>नेपाली</option>
            </select>
        </div>
    </div>
</div>

<div class="card">
    <h2>Portal access</h2>
    <p class="card-sub">Control who can register and access each portal.</p>

    <div class="form-grid">
        <div class="form-group">
            <label for="student_admissions">Student admissions</label>
            <select id="student_admissions" name="student_admissions">
                <?php foreach (["Enabled", "Admin approval required", "Disabled"] as $opt): ?>
                    <option <?= sval($settings, "student_admissions", "Enabled") === $opt ? "selected" : "" ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
            <div class="hint">New students require approval before portal access.</div>
        </div>
        <div class="form-group">
            <label for="teacher_admissions">Teacher admissions</label>
            <select id="teacher_admissions" name="teacher_admissions">
                <?php foreach (["Enabled", "Admin approval required", "Disabled"] as $opt): ?>
                    <option <?= sval($settings, "teacher_admissions", "Enabled") === $opt ? "selected" : "" ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
            <div class="hint">Verify staff records before granting portal access.</div>
        </div>
        <div class="form-group">
            <label for="teacher_event_publishing">Teacher event publishing</label>
            <select id="teacher_event_publishing" name="teacher_event_publishing">
                <option <?= sval($settings, "teacher_event_publishing", "Enabled") === "Enabled" ? "selected" : "" ?>>Enabled</option>
                <option <?= sval($settings, "teacher_event_publishing") === "Disabled" ? "selected" : "" ?>>Disabled</option>
            </select>
            <div class="hint">Teachers can create and publish campus events.</div>
        </div>
    </div>
</div>

<div class="card">
    <h2>Security &amp; records</h2>
    <p class="card-sub">Account and activity policies for all portals.</p>

    <div class="form-grid">
        <div class="form-group">
            <label for="activity_history">Activity history</label>
            <select id="activity_history" name="activity_history">
                <option <?= sval($settings, "activity_history", "On") === "On" ? "selected" : "" ?>>On</option>
                <option <?= sval($settings, "activity_history") === "Off" ? "selected" : "" ?>>Off</option>
            </select>
            <div class="hint">Record account, event and announcement changes.</div>
        </div>
        <div class="form-group">
            <label for="account_removal">Account removal</label>
            <select id="account_removal" name="account_removal">
                <option <?= sval($settings, "account_removal", "Require confirmation") === "Require confirmation" ? "selected" : "" ?>>Require confirmation</option>
                <option <?= sval($settings, "account_removal") === "Immediate" ? "selected" : "" ?>>Immediate</option>
            </select>
            <div class="hint">Academic records are retained when portal access is revoked.</div>
        </div>
    </div>

    <div class="form-row">
        <a class="btn" href="dashboard.php">Discard changes</a>
        <button type="submit" class="btn primary">Save changes</button>
    </div>
</div>

<div class="info-banner">
    <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
    <div>
        <div class="info-title">Settings apply university-wide</div>
        <div class="info-text">
            After saving, changes affect all portal roles and security policies across UniFlow.
        </div>
    </div>
</div>

</form>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
