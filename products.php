<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Product.php';

header('Content-Type: application/json; charset=utf-8');

$db = new Database('localhost', 'catalog-test', 'root', '');
$productModel = new Product($db);

if (isset($_GET['id']) && $_GET['id'] !== '') {
    $id = (int)$_GET['id'];
    $product = $productModel->getById($id);

    if ($product) {
        echo json_encode($product, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } else {
        echo json_encode(['error' => 'Товар не знайдено']);
    }
    exit;
}

$cat = isset($_GET['cat']) && $_GET['cat'] !== '' ? (int)$_GET['cat'] : null;
$sort = $_GET['sort'] ?? 'price_asc';

echo json_encode(
    $productModel->getByCategory($cat, $sort),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
