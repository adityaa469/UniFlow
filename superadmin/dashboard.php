<?php
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/../config/db.php";

$page_title = "Overview";
$active = "overview";

// Role counts
$counts = ["student" => 0, "teacher" => 0, "admin" => 0, "super_admin" => 0];
$result = $conn->query("SELECT role, COUNT(*) AS c FROM users GROUP BY role");
while ($row = $result->fetch_assoc()) {
    if (isset($counts[$row["role"]])) {
        $counts[$row["role"]] = (int) $row["c"];
    }
}
$totalUsers = array_sum($counts);

// Upcoming events count
$upcomingEvents = 0;
$ev = $conn->query(
    "SELECT COUNT(*) AS c FROM events
     WHERE status = 'published' AND start_date >= CURDATE()"
);
if ($ev && ($r = $ev->fetch_assoc())) {
    $upcomingEvents = (int) $r["c"];
}

// Published announcements count
$pubAnnouncements = 0;
$an = $conn->query(
    "SELECT COUNT(*) AS c FROM announcements WHERE status = 'published'"
);
if ($an && ($r = $an->fetch_assoc())) {
    $pubAnnouncements = (int) $r["c"];
}

// Recent activity
$activity = $conn->query(
    "SELECT a.action, a.details, a.created_at, u.name AS actor
     FROM activity_log a
     LEFT JOIN users u ON u.id = a.user_id
     ORDER BY a.id DESC LIMIT 6"
);
?>

<div class="page-header">
    <div>
        <h1>Super administration overview</h1>
        <p class="subtitle">
            Monitor your university community and keep the portal running
            smoothly.
        </p>
    </div>
    <div class="actions">
        <a class="btn" href="people.php">Manage people</a>
        <a class="btn primary" href="people.php?new=1">Add person</a>
    </div>
</div>

<div class="stats">
    <div class="stat">
        <div class="label">Total students</div>
        <div class="value"><?= $counts["student"] ?></div>
        <div class="note">Student portal accounts</div>
    </div>
    <div class="stat">
        <div class="label">Total teachers</div>
        <div class="value"><?= $counts["teacher"] ?></div>
        <div class="note">Teacher portal accounts</div>
    </div>
    <div class="stat">
        <div class="label">Administrators</div>
        <div class="value"><?= $counts["admin"] + $counts["super_admin"] ?></div>
        <div class="note">Admin &amp; super admin accounts</div>
    </div>
    <div class="stat">
        <div class="label">Upcoming events</div>
        <div class="value"><?= $upcomingEvents ?></div>
        <div class="note">Published events ahead</div>
    </div>
</div>

<div class="cols">
    <div>
        <div class="quick-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 0;">
            <a class="quick-card" href="people.php">
                <h3>People management</h3>
                <p>Admit members, manage roles and remove inactive accounts.</p>
                <span class="more">Manage people &rarr;</span>
            </a>
            <a class="quick-card" href="events.php">
                <h3>Events &amp; registrations</h3>
                <p>Review upcoming events, organisers and registration activity.</p>
                <span class="more">Manage events &rarr;</span>
            </a>
            <a class="quick-card" href="announcements.php">
                <h3>University announcements</h3>
                <p>Publish important notices and keep the whole campus informed.</p>
                <span class="more">Manage announcements &rarr;</span>
            </a>
            <a class="quick-card" href="settings.php">
                <h3>System settings</h3>
                <p>Portal preferences, access policies and notifications.</p>
                <span class="more">Manage settings &rarr;</span>
            </a>
        </div>
    </div>

    <div class="card">
        <h2>System activity</h2>
        <p class="card-sub">Recent administrative actions.</p>

        <?php if ($activity && $activity->num_rows > 0): ?>
            <?php while ($a = $activity->fetch_assoc()): ?>
                <div class="activity-item">
                    <div class="dot"></div>
                    <div>
                        <div class="action"><?= e(ucwords(str_replace("_", " ", $a["action"]))) ?></div>
                        <div class="details">
                            <?= e($a["details"] ?? "") ?>
                            <?= $a["actor"] ? " — " . e($a["actor"]) : "" ?>
                        </div>
                        <div class="time"><?= e(date("M j, g:i A", strtotime($a["created_at"]))) ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty">No activity recorded yet.</p>
        <?php endif; ?>

        <a class="more" href="settings.php" style="display:inline-block; margin-top:14px; font-size:13px; font-weight:600; color:var(--primary); text-decoration:none;">View system settings &rarr;</a>
    </div>
</div>

<div class="status-bar">
    <span><span class="ok">All systems operational</span> &nbsp;·&nbsp; Portal access: normal</span>
    <span>Published notices: <?= $pubAnnouncements ?> &nbsp;·&nbsp; Total accounts: <?= $totalUsers ?></span>
</div>

<?php
if ($activity) $activity->close();
$conn->close();
require_once __DIR__ . "/includes/footer.php";
?>
