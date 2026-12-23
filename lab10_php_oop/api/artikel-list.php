<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        header('Allow: GET');
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
        exit;
    }

    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;
    $perPage = ($perPage && $perPage > 0) ? min($perPage, 50) : 5;
    $keyword = trim((string) ($_GET['q'] ?? ''));

    $db = new Database();
    $result = $db->getArticlesPaginated($page, $perPage, $keyword);

    if ($result['total_pages'] > 0 && $page > $result['total_pages']) {
        $page = $result['total_pages'];
        $result = $db->getArticlesPaginated($page, $perPage, $keyword);
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $result['items'],
        'pagination' => [
            'page' => $result['page'],
            'per_page' => $result['per_page'],
            'total' => $result['total'],
            'total_pages' => $result['total_pages']
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan pada server.']);
}
