<?php
// includes/role.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user punya role tertentu
 * @param array|string $roles
 */
function require_role($roles)
{
    if (!isset($_SESSION['role'])) {
        http_response_code(403);
        die('Akses ditolak: belum login');
    }

    if (is_string($roles)) {
        $roles = [$roles];
    }

    if (!in_array($_SESSION['role'], $roles)) {
        http_response_code(403);
        die('Akses ditolak: role tidak diizinkan');
    }
}

/**
 * Helper: cek role tanpa menghentikan script
 */
function has_role($roles): bool
{
    if (!isset($_SESSION['role'])) return false;

    if (is_string($roles)) {
        $roles = [$roles];
    }

    return in_array($_SESSION['role'], $roles);
}
