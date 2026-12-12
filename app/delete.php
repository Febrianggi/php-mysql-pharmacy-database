<?php
session_start();
include 'db_connect.php';

require_admin();

if (!csrf_valid($_GET['token'] ?? null)) {
    http_response_code(403);
    die("Permintaan tidak valid (CSRF). Muat ulang halaman lalu coba lagi.");
}

$kode_obat = (string)($_GET['id'] ?? '');

try {
    // Keep the history and stock intact when a transaction exists.
    $deleted = db_exec($kon, "DELETE FROM obat WHERE kode_obat = ?
        AND NOT EXISTS (SELECT 1 FROM transactions WHERE kode_obat = ?)", 'ss', [$kode_obat, $kode_obat]);
    $status = $deleted->affected_rows ? 'deleted' : 'in_use';
    header("Location: index.php?table=medicine&status=" . $status);
    exit();
} catch (mysqli_sql_exception $e) {
    error_log('Delete obat failed: ' . $e->getMessage());
    die("Gagal menghapus data obat.");
}
