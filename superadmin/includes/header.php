<?php
// Expects: $page_title, $active (nav key), $portal_label
require_once __DIR__ . "/auth.php";

$nav = [
    "overview" => [
        "label" => "Overview",
        "href"  => "dashboard.php",
        "icon"  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
    ],
    "people" => [
        "label" => "People management",
        "href"  => "people.php",
        "icon"  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    ],
    "events" => [
        "label" => "Events",
        "href"  => "events.php",
        "icon"  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    ],
    "announcements" => [
        "label" => "Announcements",
        "href"  => "announcements.php",
        "icon"  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 13v-2z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>',
    ],
    "settings" => [
        "label" => "System settings",
        "href"  => "settings.php",
        "icon"  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
    ],
];

$portalLabelText = $portal_label ?? "Super admin portal";
$currentPageTitle = $page_title ?? "Overview";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($currentPageTitle) ?> - UniFlow</title>
    <link rel="stylesheet" href="../assets/css/portal.css">
</head>

<body class="superadmin-theme">

<div class="portal">

    <aside class="sidebar">

        <div class="brand">
            <svg class="brand-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 9l10-5 10 5-10 5-10-5z"/>
                <path d="M6 11v5c3.5 3 8.5 3 12 0v-5"/>
                <path d="M22 9v7"/>
            </svg>
            <span class="brand-name">Uniflow</span>
        </div>

        <div class="portal-meta">
            <span class="university">KATHMANDU UNIVERSITY</span>
            <span class="portal-label"><?= e($portalLabelText) ?></span>
        </div>

        <nav>
            <?php foreach ($nav as $key => $item): ?>
                <a href="<?= $item["href"] ?>" class="<?= ($active ?? "") === $key ? "active" : "" ?>">
                    <?= $item["icon"] ?>
                    <span><?= e($item["label"]) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="side-links">
            <a href="about.php" class="<?= ($active ?? "") === "about" ? "active" : "" ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4a3 3 0 0 1 6 0v4"/></svg>
                <span>About us</span>
            </a>
        </div>

        <div class="side-footer">
            <span>Academic year 2026&ndash;27</span>
            <a href="?logout=1">Log out</a>
        </div>

    </aside>

    <div class="main">

        <header class="topbar">
            <div class="breadcrumb">
                <span><?= e($portalLabelText) ?></span>
                <span class="sep">&rsaquo;</span>
                <span class="current"><?= e($currentPageTitle) ?></span>
            </div>

            <div class="topbar-right">
                <span class="date"><?= e(date("D, j M Y")) ?></span>
                <span class="topbar-divider" aria-hidden="true"></span>
                <div class="user">
                    <div class="avatar"><?= e(initials($_SESSION["name"] ?? "SA")) ?></div>
                    <div>
                        <div class="user-name"><?= e($_SESSION["name"] ?? "Super Admin") ?></div>
                        <div class="user-role">Super admin</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
