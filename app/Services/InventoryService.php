<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class InventoryService
{
    public static function updateStockStatus(int $materialId): void
    {
        $material = Database::fetch(
            'SELECT m.reorder_level, i.quantity
             FROM materials m
             JOIN inventory i ON m.id = i.material_id
             WHERE m.id = ?',
            [$materialId]
        );

        if (!$material) {
            return;
        }

        $status = 'available';
        if ($material['quantity'] <= 0) {
            $status = 'out_of_stock';
        } elseif ($material['quantity'] <= $material['reorder_level']) {
            $status = 'low_stock';
        }

        Database::update('inventory', ['stock_status' => $status], 'material_id = ?', [$materialId]);
    }

    public static function stockIn(int $materialId, float $quantity, ?string $notes, int $userId): bool
    {
        $inventory = Database::fetch('SELECT * FROM inventory WHERE material_id = ?', [$materialId]);
        if (!$inventory) {
            Database::insert('inventory', [
                'material_id' => $materialId,
                'quantity' => $quantity,
                'stock_status' => 'available',
            ]);
            $previousQty = 0;
            $newQty = $quantity;
        } else {
            $previousQty = (float) $inventory['quantity'];
            $newQty = $previousQty + $quantity;
            Database::update('inventory', ['quantity' => $newQty], 'material_id = ?', [$materialId]);
        }

        self::logHistory($materialId, 'stock_in', $quantity, $previousQty, $newQty, null, null, $notes, $userId);
        self::updateStockStatus($materialId);
        return true;
    }

    public static function stockOut(int $materialId, float $quantity, ?string $notes, int $userId): bool
    {
        $inventory = Database::fetch('SELECT * FROM inventory WHERE material_id = ?', [$materialId]);
        if (!$inventory || $inventory['quantity'] < $quantity) {
            return false;
        }

        $previousQty = (float) $inventory['quantity'];
        $newQty = $previousQty - $quantity;
        Database::update('inventory', ['quantity' => $newQty], 'material_id = ?', [$materialId]);

        self::logHistory($materialId, 'stock_out', $quantity, $previousQty, $newQty, null, null, $notes, $userId);
        self::updateStockStatus($materialId);
        return true;
    }

    public static function issueMaterial(int $materialId, float $quantity, int $requestId, int $userId): bool
    {
        $inventory = Database::fetch('SELECT * FROM inventory WHERE material_id = ?', [$materialId]);
        if (!$inventory || $inventory['quantity'] < $quantity) {
            return false;
        }

        $previousQty = (float) $inventory['quantity'];
        $newQty = $previousQty - $quantity;
        Database::update('inventory', ['quantity' => $newQty], 'material_id = ?', [$materialId]);

        self::logHistory($materialId, 'issue', $quantity, $previousQty, $newQty, 'material_request', $requestId, 'Material issued via request', $userId);
        self::updateStockStatus($materialId);
        return true;
    }

    public static function getStockValuation(): array
    {
        return Database::fetchAll(
            'SELECT m.material_name, m.category, m.unit, m.unit_cost,
                    i.quantity, (i.quantity * m.unit_cost) as total_value, i.stock_status
             FROM inventory i
             JOIN materials m ON i.material_id = m.id
             ORDER BY total_value DESC'
        );
    }

    public static function getTotalValuation(): float
    {
        $result = Database::fetch(
            'SELECT SUM(i.quantity * m.unit_cost) as total
             FROM inventory i JOIN materials m ON i.material_id = m.id'
        );
        return (float) ($result['total'] ?? 0);
    }

    private static function logHistory(
        int $materialId,
        string $type,
        float $quantity,
        float $previousQty,
        float $newQty,
        ?string $refType,
        ?int $refId,
        ?string $notes,
        int $userId
    ): void {
        Database::insert('inventory_history', [
            'material_id' => $materialId,
            'transaction_type' => $type,
            'quantity' => $quantity,
            'previous_qty' => $previousQty,
            'new_qty' => $newQty,
            'reference_type' => $refType,
            'reference_id' => $refId,
            'notes' => $notes,
            'performed_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
