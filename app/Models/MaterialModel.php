<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class MaterialModel extends Model
{
    protected string $table = 'materials';

    public function getWithInventory(): array
    {
        return Database::fetchAll(
            "SELECT m.*, i.quantity, i.stock_status, i.last_updated
             FROM {$this->table} m
             LEFT JOIN inventory i ON m.id = i.material_id
             ORDER BY m.material_name ASC"
        );
    }

    public function findByBarcode(string $barcode): ?array
    {
        return Database::fetch(
            "SELECT m.*, i.quantity, i.stock_status
             FROM {$this->table} m
             LEFT JOIN inventory i ON m.id = i.material_id
             WHERE m.barcode = ?",
            [$barcode]
        );
    }

    public function getWithInventoryById(int $id): ?array
    {
        return Database::fetch(
            "SELECT m.*, i.quantity, i.stock_status, i.last_updated
             FROM {$this->table} m
             LEFT JOIN inventory i ON m.id = i.material_id
             WHERE m.id = ?",
            [$id]
        );
    }

    public function getByCategory(string $category): array
    {
        return Database::fetchAll(
            "SELECT m.*, i.quantity, i.stock_status
             FROM {$this->table} m
             LEFT JOIN inventory i ON m.id = i.material_id
             WHERE m.category = ?
             ORDER BY m.material_name ASC",
            [$category]
        );
    }

    public function search(string $term): array
    {
        $like = '%' . $term . '%';

        return Database::fetchAll(
            "SELECT m.*, i.quantity, i.stock_status
             FROM {$this->table} m
             LEFT JOIN inventory i ON m.id = i.material_id
             WHERE m.material_name LIKE ?
                OR m.category LIKE ?
                OR m.barcode LIKE ?
                OR m.supplier LIKE ?
             ORDER BY m.material_name ASC",
            [$like, $like, $like, $like]
        );
    }
}
