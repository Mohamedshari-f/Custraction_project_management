<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class InventoryModel extends Model
{
    protected string $table = 'inventory';

    public function getByMaterial(int $materialId): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table} WHERE material_id = ?",
            [$materialId]
        );
    }

    public function getWithMaterial(): array
    {
        return Database::fetchAll(
            "SELECT i.*, m.material_name, m.category, m.unit, m.reorder_level, m.unit_cost
             FROM {$this->table} i
             JOIN materials m ON i.material_id = m.id
             ORDER BY m.material_name ASC"
        );
    }

    public function getLowStock(): array
    {
        return Database::fetchAll(
            "SELECT i.*, m.material_name, m.category, m.unit, m.reorder_level
             FROM {$this->table} i
             JOIN materials m ON i.material_id = m.id
             WHERE i.stock_status IN ('low_stock', 'out_of_stock')
             ORDER BY i.quantity ASC"
        );
    }

    public function updateQuantity(int $materialId, float $quantity): int
    {
        return Database::update(
            $this->table,
            ['quantity' => $quantity],
            'material_id = ?',
            [$materialId]
        );
    }

    public function updateStockStatus(int $materialId, string $status): int
    {
        return Database::update(
            $this->table,
            ['stock_status' => $status],
            'material_id = ?',
            [$materialId]
        );
    }
}
