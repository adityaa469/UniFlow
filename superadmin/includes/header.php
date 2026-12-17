<?php
// Expects: $page_title, $active (nav key), $portal_label
require_once __DIR__ . "/auth.php";

$nav = [
    "overview"       => ["label" => "Overview",          "href" => "dashboard.php"],
    "people"         => ["label" => "People management", "href" => "people.php"],
    "announcements"  => ["label" => "Announcements",     "href" => "announcements.php"],
    "events"         => ["label" => "Events",            "href" => "events.php"],
    "settings"       => ["label" => "System settings",   "href" => "settings.php"],
    "about"          => ["label" => "About us",          "href" => "about.php"],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? "UniFlow") ?> - UniFlow</title>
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

        <span class="portal-label"><?= e($portal_label ?? "Super admin portal") ?></span>

        <nav>
            <?php foreach ($nav as $key => $item): ?>
                <a href="<?= $item["href"] ?>" class="<?= ($active ?? "") === $key ? "active" : "" ?>">
                    <?= e($item["label"]) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="side-footer">
            Academic year 2026-27
            <a href="?logout=1">Log out</a>
        </div>

    </aside>

    <div class="main">

        <header class="topbar">
            <span class="date"><?= e(date("D, j M Y")) ?></span>
            <div class="user">
                <div>
                    <div class="user-name"><?= e($_SESSION["name"] ?? "") ?></div>
                </div>
                <span class="role-badge">Super Admin</span>
                <div class="avatar"><?= e(initials($_SESSION["name"] ?? "SA")) ?></div>
            </div>
        </header>

        <main class="content">
