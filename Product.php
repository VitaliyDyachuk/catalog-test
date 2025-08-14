<?php
class Product {
    private $db;
    public function __construct(Database $db) {
        $this->db = $db;
    }
    public function getById($id) {
        $sql = "SELECT * FROM products WHERE id = ?";
        return $this->db->query($sql, [$id])->fetch(PDO::FETCH_ASSOC);
    }
    public function getByCategory($categoryId = null, $sort = 'price_asc') {
        $orderBy = match($sort) {
            'price_asc' => 'price ASC',
            'alpha'     => 'name ASC',
            'new'       => 'created_at DESC',
            default     => 'price ASC'
        };

        $params = [];
        $sql = "SELECT * FROM products";
        if ($categoryId) {
            $sql .= " WHERE category_id = ?";
            $params[] = $categoryId;
        }
        $sql .= " ORDER BY $orderBy";
        return $this->db->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }
}
