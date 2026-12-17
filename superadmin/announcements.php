<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/../config/db.php";

$page_title = "Announcements";
$active = "announcements";

$message = "";
$messageType = "";

// Create announcement
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["create"])) {
    $title    = trim($_POST["title"] ?? "");
    $msg      = trim($_POST["message"] ?? "");
    $audience = trim($_POST["audience"] ?? "All university students");
    $category = trim($_POST["category"] ?? "Academic");
    $publish  = $_POST["publish_on"] ?? "Immediately";
    $emailOn  = isset($_POST["email_notification"]) ? 1 : 0;
    $status   = isset($_POST["save_draft"]) ? "draft" : "published";

    if ($title === "" || $msg === "") {
        $message = "Title and message are required.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO announcements
             (title, message, audience, category, publish_on, status, email_notification, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssssii",
            $title, $msg, $audience, $category, $publish, $status, $emailOn,
            $_SESSION["user_id"]
        );
        if ($stmt->execute()) {
            $log = $conn->prepare(
                "INSERT INTO activity_log (user_id, action, details) VALUES (?, 'announcement_created', ?)"
            );
            $details = "Announcement \"$title\" " . ($status === "draft" ? "saved as draft" : "published");
            $log->bind_param("is", $_SESSION["user_id"], $details);
            $log->execute();
            $log->close();
            header("Location: announcements.php?saved=1");
            exit();
        }
        $message = "Could not save the announcement.";
        $messageType = "error";
        $stmt->close();
    }
}

// Archive (soft-delete via status)
if (isset($_GET["archive"])) {
    $id = (int) $_GET["archive"];
    $conn->query("UPDATE announcements SET status = 'archived' WHERE id = $id");
    header("Location: announcements.php");
    exit();
}

$showForm = isset($_GET["compose"]);

$drafts = 0;
$published = 0;
$announcements = $conn->query(
    "SELECT a.*, u.name AS author
     FROM announcements a
     LEFT JOIN users u ON u.id = a.created_by
     WHERE a.status != 'archived'
     ORDER BY a.id DESC"
);
while ($r = $announcements->fetch_assoc()) {
    if ($r["status"] === "draft") $drafts++;
    if ($r["status"] === "published") $published++;
}
$announcements->data_seek(0);

$conn->close();
require_once __DIR__ . "/includes/header.php";
?>

<div class="page-header">
    <div>
        <h1>Announcements</h1>
        <p class="subtitle">
            Create and manage notices for students, teachers and the university
            community.
        </p>
    </div>
    <div class="actions">
        <span class="badge draft">Drafts (<?= $drafts ?>)</span>
        <span class="badge published">Published (<?= $published ?>)</span>
        <a class="btn primary" href="announcements.php?compose=1">+ New announcement</a>
    </div>
</div>

<?php if ($message !== ""): ?>
    <div class="notice <?= $messageType ?>"><?= e($message) ?></div>
<?php endif; ?>
<?php if (isset($_GET["saved"])): ?>
    <div class="notice success">Announcement saved.</div>
<?php endif; ?>

<?php if ($showForm): ?>

<div class="card">
    <h2>New announcement</h2>
    <p class="card-sub">Fields marked * are required.</p>

    <form method="POST">
        <input type="hidden" name="create" value="1">

        <div class="form-grid">
            <div class="form-group">
                <label for="title">Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="audience">Audience</label>
                <select id="audience" name="audience">
                    <option>All university students</option>
                    <option>All teachers</option>
                    <option>All university students &amp; teachers</option>
                    <option>Administrators only</option>
                </select>
            </div>
            <div class="form-group">
                <label for="category">Category <span class="req">*</span></label>
                <select id="category" name="category">
                    <option>Academic</option>
                    <option>Examinations</option>
                    <option>Events</option>
                    <option>General</option>
                </select>
            </div>
            <div class="form-group">
                <label for="publish_on">Publish on</label>
                <select id="publish_on" name="publish_on">
                    <option>Immediately</option>
                    <option>Schedule later</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="message">Message <span class="req">*</span></label>
            <textarea id="message" name="message" rows="5" required
                placeholder="Write the announcement shown to your audience."></textarea>
        </div>

        <div class="form-group">
            <label style="display:flex; align-items:center; gap:8px; font-weight:500;">
                <input type="checkbox" name="email_notification" value="1" style="width:auto;">
                Email notification: On
            </label>
            <div class="hint">Email the audience when this notice is published.</div>
        </div>

        <div class="form-row">
            <a class="btn" href="announcements.php">Cancel</a>
            <button type="submit" name="save_draft" value="1" class="btn">Save draft</button>
            <button type="submit" class="btn primary">Publish notice</button>
        </div>
    </form>
</div>

<?php else: ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Announcement</th>
                    <th>Category</th>
                    <th>Audience</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($announcements->num_rows > 0): ?>
                    <?php while ($a = $announcements->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?= e($a["title"]) ?></strong>
                                <div class="sub" style="font-size:12px; color:var(--muted); margin-top:2px;">
                                    <?= e(mb_strimwidth($a["message"], 0, 90, "…")) ?>
                                </div>
                            </td>
                            <td><span class="badge category"><?= e($a["category"]) ?></span></td>
                            <td style="font-size:13px; color:var(--muted);"><?= e($a["audience"]) ?></td>
                            <td><span class="badge <?= e($a["status"]) ?>"><?= e(ucfirst($a["status"])) ?></span></td>
                            <td>
                                <a class="btn small" href="announcements.php?archive=<?= (int) $a["id"] ?>"
                                   onclick="return confirm('Archive this announcement?');">Archive</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="empty">No announcements yet. Create your first one.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="info-banner">
    <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
    <div>
        <div class="info-title">Publishing and archiving are recorded</div>
        <div class="info-text">
            Published notices appear on the university announcements page. Changes
            to published notices are recorded for administrators.
        </div>
    </div>
</div>

<?php endif; ?>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
