<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Category.php';
require_once __DIR__ . '/Product.php';

$db = new Database('localhost', 'catalog-test', 'root', '');
$categoryModel = new Category($db);
$categories = $categoryModel->allWithCounts();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Каталог товарів</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.7-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="container py-4">
  <h1 class="mb-4">Категорії і товари</h1>

  <div class="layout">
    <aside>
      <div class="list-group" id="categoryList">
        <?php foreach ($categories as $cat): ?>
          <a href="#" class="list-group-item list-group-item-action category-item" data-id="<?= (int)$cat['id'] ?>">
            <div class="d-flex justify-content-between align-items-center">
              <span><?= htmlspecialchars($cat['name']) ?></span>
              <span class="badge text-bg-secondary"><?= (int)$cat['count'] ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>

    <main>
      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
          <label for="sort" class="form-label mb-0">Сортувати:</label>
          <select id="sort" class="form-select" style="width: 200px;">
            <option value="price_asc">Спочатку дешевші</option>
            <option value="alpha">По алфавіту</option>
            <option value="new">Спочатку нові</option>
          </select>
        </div>
        <button id="clearFilters" class="btn btn-outline-secondary btn-sm">Скинути фільтри</button>
      </div>

      <div id="productList" class="row gy-3"></div>
      <div id="emptyState" class="text-muted" style="display:none;">Немає товарів за цими фільтрами.</div>
    </main>
  </div>

  <!-- Модалка для товару -->
  <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="productModalLabel">Товар</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрити"></button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрити</button>
        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>  
  <script src="assets/bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/script.js"></script>
</body>
</html>
