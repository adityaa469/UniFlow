<?php
session_start();

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit();
}

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

function initials($name) {
    $parts = preg_split('/\s+/', trim($name));
    $out = "";
    foreach (array_slice($parts, 0, 2) as $p) {
        $out .= strtoupper(substr($p, 0, 1));
    }
    return $out;
}
?>
