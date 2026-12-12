<?php
session_start();
include 'db_connect.php';

require_admin();

if (!csrf_valid($_GET['token'] ?? null)) {
    http_response_code(403);
    die("Permintaan tidak valid (CSRF). Muat ulang halaman lalu coba lagi.");
}

$username = (string)($_GET['id'] ?? '');

// Protect the default admin account and the currently logged-in account from deletion
if ($username === 'admingff' || $username === $_SESSION['user']['username']) {
    header("Location: index.php?table=customer");
    exit();
}

try {
    // Keep the history and stock intact when a transaction exists.
    $deleted = db_exec($kon, "DELETE FROM users WHERE username = ?
        AND NOT EXISTS (SELECT 1 FROM transactions WHERE username = ?)", 'ss', [$username, $username]);
    $status = $deleted->affected_rows ? 'deleted' : 'in_use';
    header("Location: index.php?table=customer&status=" . $status);
    exit();
} catch (mysqli_sql_exception $e) {
    error_log('Delete user failed: ' . $e->getMessage());
    die("Gagal menghapus user.");
}
