<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    $configCandidates = [
        __DIR__ . '/../config.php',
        __DIR__ . '/../lab10_php_oop/config.php',
        __DIR__ . '/../lab10_php_oop/class/config.php',
    ];

    foreach ($configCandidates as $cfg) {
        if (is_file($cfg)) {
            require_once $cfg;
            break;
        }
    }

    if (isset($db) && isset($db->conn) && $db->conn instanceof mysqli) {
        $conn = $db->conn;
    } elseif (isset($conn) && $conn instanceof mysqli) {
        // pakai $conn yang sudah ada
    } elseif (isset($mysqli) && $mysqli instanceof mysqli) {
        $conn = $mysqli;
    } else {
        $dbClass = __DIR__ . '/../lab10_php_oop/class/Database.php';
        if (is_file($dbClass)) {
            require_once $dbClass;
            if (class_exists('Database')) {
                $dbObj = new Database();
                if (isset($dbObj->conn) && $dbObj->conn instanceof mysqli) {
                    $conn = $dbObj->conn;
                }
            }
        }
    }

    if (!isset($conn) || !($conn instanceof mysqli)) {
        $conn = new mysqli('127.0.0.1', 'root', '', 'latihan_oop');
        if ($conn->connect_errno) {
            throw new RuntimeException('Koneksi MySQL gagal: ' . $conn->connect_error);
        }
    }
    $conn->set_charset('utf8mb4');

    $keyword = trim($_GET['q'] ?? '');
    $page    = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 10;
    $page    = ($page && $page > 0) ? $page : 1;
    $offset  = ($page - 1) * $perPage;
    $like    = '%' . $keyword . '%';

    $countSql  = "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?";
    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param("s", $like);
    $countStmt->execute();
    $total = (int) $countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    $dataSql  = "SELECT id, judul, kategori, isi FROM artikel WHERE judul LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?";
    $dataStmt = $conn->prepare($dataSql);
    $dataStmt->bind_param("sii", $like, $perPage, $offset);
    $dataStmt->execute();
    $result = $dataStmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $dataStmt->close();

    $totalPages = (int) ceil($total / $perPage);

    ob_clean();
    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page'     => $perPage,
            'total'        => $total,
            'total_pages'  => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ], JSON_UNESCAPED_UNICODE);
}