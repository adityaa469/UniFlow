<?php
$page_title = "Overview";
$active = "overview";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/../config/db.php";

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
        <span class="badge operational">All systems operational</span>
        <a class="btn" href="people.php">Manage people</a>
        <a class="btn primary" href="add_person.php">+ Add person</a>
    </div>
</div>

<div class="stats">
    <div class="stat">
        <div class="stat-top">
            <div class="label">Total students</div>
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="value"><?= $counts["student"] ?></div>
        <div class="note">Student portal accounts</div>
    </div>
    <div class="stat">
        <div class="stat-top">
            <div class="label">Total teachers</div>
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="value"><?= $counts["teacher"] ?></div>
        <div class="note">Teacher portal accounts</div>
    </div>
    <div class="stat">
        <div class="stat-top">
            <div class="label">Administrators</div>
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="value"><?= $counts["admin"] + $counts["super_admin"] ?></div>
        <div class="note">Admin &amp; super admin accounts</div>
    </div>
    <div class="stat">
        <div class="stat-top">
            <div class="label">Upcoming events</div>
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div class="value"><?= $upcomingEvents ?></div>
        <div class="note">Published events ahead</div>
    </div>
</div>

<div class="cols">
    <div>
        <div class="quick-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 0;">
            <a class="quick-card" href="people.php">
                <span class="icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <h3>People management</h3>
                <p>Admit members, manage roles and remove inactive accounts.</p>
                <span class="more">Manage people &rarr;</span>
            </a>
            <a class="quick-card" href="events.php">
                <span class="icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <h3>Events &amp; registrations</h3>
                <p>Review upcoming events, organisers and registration activity.</p>
                <span class="more">Manage events &rarr;</span>
            </a>
            <a class="quick-card" href="announcements.php">
                <span class="icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 13v-2z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                </span>
                <h3>University announcements</h3>
                <p>Publish important notices and keep the whole campus informed.</p>
                <span class="more">Manage announcements &rarr;</span>
            </a>
            <a class="quick-card" href="settings.php">
                <span class="icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                </span>
                <h3>System settings</h3>
                <p>Portal preferences, access policies and notifications.</p>
                <span class="more">Manage settings &rarr;</span>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Recent system activity</h2>
                <p class="card-sub" style="margin-bottom:0;">Recent administrative actions.</p>
            </div>
            <span class="card-date"><?= e(date("l, j F Y")) ?></span>
        </div>

        <?php if ($activity && $activity->num_rows > 0): ?>
            <?php while ($a = $activity->fetch_assoc()): ?>
                <div class="activity-item">
                    <div class="dot"></div>
                    <div class="activity-body">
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
