<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $data = $db->getAllArticles();
        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === 'POST') {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $newId = $db->insertArticle($judul, $isi);
        if ($newId !== false) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $newId
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Judul dan isi wajib diisi'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $db->updateArticle($id, $judul, $isi);
        echo json_encode(['success' => true, 'message' => 'Artikel berhasil diperbarui'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === 'DELETE') {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $affected = $db->deleteArticle($id);
        if ($affected > 0) {
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil dihapus'], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Artikel tidak ditemukan'], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ], JSON_UNESCAPED_UNICODE);
}