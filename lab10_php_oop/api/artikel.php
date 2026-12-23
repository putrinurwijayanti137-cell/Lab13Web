<?php
// Endpoint REST API Praktikum 12. Output endpoint selalu JSON.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function apiResponse($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function readJsonInput() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) apiResponse(400, ['success'=>false, 'message'=>'Body JSON tidak valid.']);
    return $data;
}
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
if (!in_array($method, $allowed, true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    apiResponse(405, ['success'=>false, 'message'=>'Method tidak diizinkan.']);
}
try {
    $db = new Database();
    if ($method === 'GET') {
        $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
        if (isset($_GET['id']) && (!$id || $id < 1)) apiResponse(400, ['success'=>false, 'message'=>'ID tidak valid.']);
        if ($id) {
            $article = $db->getArticle($id);
            if (!$article) apiResponse(404, ['success'=>false, 'message'=>'Artikel tidak ditemukan.']);
            apiResponse(200, ['success'=>true, 'data'=>$article]);
        }
        apiResponse(200, ['success'=>true, 'data'=>$db->getAllArticles()]);
    }

    // Semua operasi tulis membutuhkan login dan token CSRF.
    if (!Auth::check()) apiResponse(401, ['success'=>false, 'message'=>'Silakan login terlebih dahulu.']);
    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        apiResponse(403, ['success'=>false, 'message'=>'Token CSRF tidak valid. Muat ulang halaman.']);
    }
    $input = ($method === 'DELETE' && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) === 0) ? [] : readJsonInput();
    if ($method === 'POST') {
        $judul = trim((string)($input['judul'] ?? ''));
        $isi = trim((string)($input['isi'] ?? ''));
        if ($judul === '' || $isi === '') apiResponse(400, ['success'=>false, 'message'=>'Judul dan isi wajib diisi.']);
        if (mb_strlen($judul) > 150) apiResponse(400, ['success'=>false, 'message'=>'Judul maksimal 150 karakter.']);
        $id = $db->createArticle($judul, $isi);
        apiResponse(201, ['success'=>true, 'message'=>'Artikel berhasil ditambahkan.', 'id'=>$id]);
    }
    $id = filter_var($_GET['id'] ?? ($input['id'] ?? null), FILTER_VALIDATE_INT);
    if (!$id || $id < 1) apiResponse(400, ['success'=>false, 'message'=>'ID tidak valid.']);
    if ($method === 'PUT' || $method === 'PATCH') {
        $old = $db->getArticle($id);
        if (!$old) apiResponse(404, ['success'=>false, 'message'=>'Artikel tidak ditemukan.']);
        $judul = trim((string)($input['judul'] ?? ($method === 'PATCH' ? $old['judul'] : '')));
        $isi = trim((string)($input['isi'] ?? ($method === 'PATCH' ? $old['isi'] : '')));
        if ($judul === '' || $isi === '') apiResponse(400, ['success'=>false, 'message'=>'Judul dan isi wajib diisi.']);
        if (mb_strlen($judul) > 150) apiResponse(400, ['success'=>false, 'message'=>'Judul maksimal 150 karakter.']);
        $db->updateArticle($id, $judul, $isi);
        apiResponse(200, ['success'=>true, 'message'=>'Artikel berhasil diperbarui.']);
    }
    if ($method === 'DELETE') {
        if (!$db->getArticle($id)) apiResponse(404, ['success'=>false, 'message'=>'Artikel tidak ditemukan.']);
        $db->deleteArticle($id);
        apiResponse(200, ['success'=>true, 'message'=>'Artikel berhasil dihapus.']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    apiResponse(500, ['success'=>false, 'message'=>'Terjadi kesalahan pada server.']);
}
