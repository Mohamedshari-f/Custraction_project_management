<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\InventoryModel;
use App\Models\MaterialModel;
use App\Services\InventoryService;

class InventoryController extends Controller
{
    private MaterialModel $materials;
    private InventoryModel $inventory;

    public function __construct()
    {
        $this->materials = new MaterialModel();
        $this->inventory = new InventoryModel();
    }

    public function index(): void
    {
        $this->requirePermission('inventory.view');

        $search = trim($_GET['search'] ?? '');
        $items = $search ? $this->materials->search($search) : $this->materials->getWithInventory();
        $lowStock = $this->inventory->getLowStock();
        $totalValue = InventoryService::getTotalValuation();

        $this->view('inventory/index', [
            'materials' => $items,
            'lowStock' => $lowStock,
            'totalValue' => $totalValue,
            'search' => $search,
        ]);
    }

    public function createMaterial(): void
    {
        $this->requirePermission('inventory.manage');
        $this->view('inventory/materials/create');
    }

    public function storeMaterial(): void
    {
        $this->requirePermission('inventory.manage');
        $this->validateCsrf();

        $data = [
            'material_name' => trim($_POST['material_name'] ?? ''),
            'category' => trim($_POST['category'] ?? ''),
            'unit' => trim($_POST['unit'] ?? ''),
            'reorder_level' => (float) ($_POST['reorder_level'] ?? 0),
            'unit_cost' => (float) ($_POST['unit_cost'] ?? 0),
            'supplier' => trim($_POST['supplier'] ?? ''),
            'barcode' => trim($_POST['barcode'] ?? '') ?: null,
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = $this->validate(
            ['material_name' => $data['material_name'], 'category' => $data['category'], 'unit' => $data['unit']],
            ['material_name' => 'required', 'category' => 'required', 'unit' => 'required']
        );

        if ($data['barcode'] && $this->materials->findByBarcode($data['barcode'])) {
            $errors['barcode'] = 'Barcode already exists.';
        }

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('inventory/materials/create');
        }

        $initialQty = (float) ($_POST['initial_quantity'] ?? 0);
        $materialId = $this->materials->create($data);

        Database::insert('inventory', [
            'material_id' => $materialId,
            'quantity' => $initialQty,
            'stock_status' => $initialQty > 0 ? 'available' : 'out_of_stock',
        ]);

        if ($initialQty > 0) {
            InventoryService::stockIn($materialId, $initialQty, 'Initial stock', (int) Auth::id());
        }

        AuditLog::log(Auth::id(), 'create', "Created material: {$data['material_name']}", 'materials', $materialId, null, $data);

        flash('success', 'Material created successfully.');
        $this->redirect('inventory');
    }

    public function editMaterial(int $id): void
    {
        $this->requirePermission('inventory.manage');

        $material = $this->materials->getWithInventoryById($id);
        if (!$material) {
            flash('error', 'Material not found.');
            $this->redirect('inventory');
        }

        $this->view('inventory/materials/edit', ['material' => $material]);
    }

    public function updateMaterial(int $id): void
    {
        $this->requirePermission('inventory.manage');
        $this->validateCsrf();

        $material = $this->materials->find($id);
        if (!$material) {
            flash('error', 'Material not found.');
            $this->redirect('inventory');
        }

        $data = [
            'material_name' => trim($_POST['material_name'] ?? ''),
            'category' => trim($_POST['category'] ?? ''),
            'unit' => trim($_POST['unit'] ?? ''),
            'reorder_level' => (float) ($_POST['reorder_level'] ?? 0),
            'unit_cost' => (float) ($_POST['unit_cost'] ?? 0),
            'supplier' => trim($_POST['supplier'] ?? ''),
            'barcode' => trim($_POST['barcode'] ?? '') ?: null,
            'description' => trim($_POST['description'] ?? ''),
        ];

        $errors = $this->validate(
            ['material_name' => $data['material_name'], 'category' => $data['category'], 'unit' => $data['unit']],
            ['material_name' => 'required', 'category' => 'required', 'unit' => 'required']
        );

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("inventory/materials/{$id}/edit");
        }

        $this->materials->update($id, $data);
        InventoryService::updateStockStatus($id);

        AuditLog::log(Auth::id(), 'update', "Updated material: {$data['material_name']}", 'materials', $id, $material, $data);

        flash('success', 'Material updated successfully.');
        $this->redirect('inventory');
    }

    public function deleteMaterial(int $id): void
    {
        $this->requirePermission('inventory.manage');
        $this->validateCsrf();

        $material = $this->materials->find($id);
        if (!$material) {
            flash('error', 'Material not found.');
            $this->redirect('inventory');
        }

        $this->materials->delete($id);
        AuditLog::log(Auth::id(), 'delete', "Deleted material: {$material['material_name']}", 'materials', $id, $material);

        flash('success', 'Material deleted successfully.');
        $this->redirect('inventory');
    }

    public function stockIn(): void
    {
        $this->requirePermission('inventory.manage');
        $this->validateCsrf();

        $materialId = (int) ($_POST['material_id'] ?? 0);
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');

        if (!$materialId || $quantity <= 0) {
            flash('error', 'Invalid stock-in data.');
            $this->redirect('inventory');
        }

        InventoryService::stockIn($materialId, $quantity, $notes ?: null, (int) Auth::id());
        AuditLog::log(Auth::id(), 'stock_in', "Stock in: {$quantity} units", 'inventory', $materialId);

        flash('success', 'Stock added successfully.');
        $this->redirect('inventory');
    }

    public function stockOut(): void
    {
        $this->requirePermission('inventory.manage');
        $this->validateCsrf();

        $materialId = (int) ($_POST['material_id'] ?? 0);
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');

        if (!$materialId || $quantity <= 0) {
            flash('error', 'Invalid stock-out data.');
            $this->redirect('inventory');
        }

        if (!InventoryService::stockOut($materialId, $quantity, $notes ?: null, (int) Auth::id())) {
            flash('error', 'Insufficient stock for this operation.');
            $this->redirect('inventory');
        }

        AuditLog::log(Auth::id(), 'stock_out', "Stock out: {$quantity} units", 'inventory', $materialId);
        flash('success', 'Stock removed successfully.');
        $this->redirect('inventory');
    }

    public function history(int $materialId): void
    {
        $this->requirePermission('inventory.view');

        $material = $this->materials->getWithInventoryById($materialId);
        if (!$material) {
            flash('error', 'Material not found.');
            $this->redirect('inventory');
        }

        $history = Database::fetchAll(
            'SELECT ih.*, u.name AS performed_by_name
             FROM inventory_history ih
             LEFT JOIN users u ON ih.performed_by = u.id
             WHERE ih.material_id = ?
             ORDER BY ih.created_at DESC',
            [$materialId]
        );

        $this->view('inventory/history', [
            'material' => $material,
            'history' => $history,
        ]);
    }

    public function valuation(): void
    {
        $this->requirePermission('inventory.view');

        $valuation = InventoryService::getStockValuation();
        $total = InventoryService::getTotalValuation();

        $this->view('inventory/valuation', [
            'valuation' => $valuation,
            'total' => $total,
        ]);
    }
}
