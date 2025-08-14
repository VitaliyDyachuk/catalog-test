<?php
require_once __DIR__ . '/Database.php';

class Category {
    private Database $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function allWithCounts(): array {
        $sql = "SELECT c.id, c.name, COUNT(p.id) as count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id, c.name
                ORDER BY c.name ASC";
        return $this->db->query($sql)->fetchAll();
    }
}
