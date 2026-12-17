<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

$portal = "Admin portal";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($portal) ?> - UniFlow</title>
    <link rel="stylesheet" href="../assets/css/portal.css">
</head>
<body>
<div class="portal">
    <aside class="sidebar">
        <div class="brand">
            <svg class="brand-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 9l10-5 10 5-10 5-10-5z"/>
                <path d="M6 11v5c3.5 3 8.5 3 12 0v-5"/>
                <path d="M22 9v7"/>
            </svg>
            <div>
                <span class="brand-name">Uniflow</span>
                <span class="university">KATHMANDU UNIVERSITY</span>
            </div>
        </div>
        <span class="portal-label"><?= htmlspecialchars($portal) ?></span>
        <nav>
            <a href="#" class="active">Overview</a>
            <a href="#">Events</a>
            <a href="#">Add event</a>
            <a href="#">Announcements</a>
            <a href="#">People management</a>
            <a href="#">System settings</a>
            <a href="#">About us</a>
        </nav>
        <div class="side-footer">
            Academic year 2026-27
            <a href="?logout=1">Log out</a>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <span class="date"><?= htmlspecialchars(date("D, j M Y")) ?></span>
            <div class="user">
                <span class="role-badge">Admin</span>
                <div class="avatar"><?= htmlspecialchars(strtoupper(substr($_SESSION["name"] ?? "A", 0, 2))) ?></div>
            </div>
        </header>
        <main class="content">
            <div class="page-header">
                <div>
                    <h1>Administration overview</h1>
                    <p class="subtitle">Admin portal — coming soon.</p>
                </div>
            </div>
        </main>
        <footer class="portal-footer">
            <span>&copy; 2026 Kathmandu University &middot; UniFlow</span>
            <span><a href="#">Privacy policy</a><a href="#">Contact support</a></span>
        </footer>
    </div>
</div>
</body>
</html>
