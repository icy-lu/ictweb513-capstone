<?php
/** Live JSON endpoint: GET api/menu.php */
require __DIR__ . '/../db.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$sql = 'SELECT mi.id, mi.name, mi.description, mi.price, mi.image,
               mi.quantity_remaining, mi.rating, c.name AS category
        FROM menu_items mi
        LEFT JOIN categories c ON c.id = mi.category_id
        ORDER BY mi.id';
try {
    $rows = db()->query($sql)->fetchAll();
    echo json_encode([
        'status' => 'ok',
        'count'  => count($rows),
        'data'   => $rows,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Menu unavailable']);
}
