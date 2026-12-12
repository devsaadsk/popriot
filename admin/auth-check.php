<?php

require_once __DIR__ . "/../config/session.php";

// Check authenticated admin session
if (!isset($_SESSION["admin_id"])) {

    header("Location: login.php");
    exit;
}

// Validate session identity
if (
    !isset($_SESSION["admin_name"]) ||
    !isset($_SESSION["admin_email"])
) {
    $_SESSION = [];

    session_destroy();

    header("Location: login.php");
    exit;
}

// Prevent browser from caching protected pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// CSRF token for protected actions
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}