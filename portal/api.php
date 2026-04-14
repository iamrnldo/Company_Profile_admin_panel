<?php
// portal/api.php

// Tangkap semua error, jangan tampilkan sebagai HTML
error_reporting(0);
ini_set('display_errors', 0);

// Selalu output JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Fungsi response error
function jsonError($message)
{
    echo json_encode([
        'status'  => 'error',
        'message' => $message,
        'hash'    => '',
        'time'    => date('Y-m-d H:i:s'),
    ]);
    exit;
}

// Load config
$configPath = __DIR__ . '/../config/database.php';
if (!file_exists($configPath)) {
    jsonError('Config file tidak ditemukan: ' . $configPath);
}

require_once $configPath;

// Koneksi database
try {
    $conn = getConnection();
} catch (Exception $e) {
    jsonError('Koneksi DB gagal: ' . $e->getMessage());
}

if (!$conn) {
    jsonError('Koneksi database null');
}

// Tabel dan kolom waktu
$tableColumns = [
    'hero'               => 'updated_at',
    'kata_pengantar'     => 'updated_at',
    'visi'               => 'updated_at',
    'misi'               => 'created_at',
    'product_categories' => 'updated_at',
    'product_images'     => 'created_at',
    'contact'            => 'updated_at',
    'clients'            => 'created_at',
    'projects'           => 'updated_at',
];

$timestamps = [];
$rowCounts  = [];
$errors     = [];

foreach ($tableColumns as $table => $column) {
    // Cek tabel ada
    $checkTable = $conn->query("SHOW TABLES LIKE '$table'");
    if (!$checkTable || $checkTable->num_rows === 0) {
        $errors[]           = "Tabel '$table' tidak ditemukan";
        $timestamps[$table] = 0;
        $rowCounts[$table]  = 0;
        continue;
    }

    // Cek kolom ada
    $checkCol = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    if (!$checkCol || $checkCol->num_rows === 0) {
        // Coba kolom alternatif
        $altCol   = ($column === 'updated_at') ? 'created_at' : 'updated_at';
        $checkAlt = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$altCol'");

        if ($checkAlt && $checkAlt->num_rows > 0) {
            $column = $altCol;
        } else {
            // Tidak ada kolom waktu sama sekali, pakai COUNT saja
            $timestamps[$table] = 0;
            $res = $conn->query("SELECT COUNT(*) as total FROM `$table`");
            $rowCounts[$table]  = $res ? (int)$res->fetch_assoc()['total'] : 0;
            continue;
        }
    }

    // Ambil MAX timestamp
    $res = $conn->query("SELECT MAX(`$column`) as last_update FROM `$table`");
    if ($res) {
        $row                = $res->fetch_assoc();
        $timestamps[$table] = !empty($row['last_update'])
            ? strtotime($row['last_update'])
            : 0;
    } else {
        $timestamps[$table] = 0;
        $errors[]           = "Query gagal pada tabel '$table': " . $conn->error;
    }

    // Hitung jumlah row
    $res = $conn->query("SELECT COUNT(*) as total FROM `$table`");
    $rowCounts[$table] = $res ? (int)$res->fetch_assoc()['total'] : 0;
}

$conn->close();

$latestTimestamp = !empty($timestamps) ? max($timestamps) : time();
$hash            = md5(json_encode($timestamps) . json_encode($rowCounts));

echo json_encode([
    'status'    => 'ok',
    'timestamp' => $latestTimestamp,
    'hash'      => $hash,
    'counts'    => $rowCounts,
    'time'      => date('Y-m-d H:i:s', $latestTimestamp),
    'errors'    => $errors, // untuk debug
]);