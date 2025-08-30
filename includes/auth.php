<?php
function require_login(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (!isset($_SESSION['user'])) {
        header('Location: /index.php');
        exit;
    }
}

