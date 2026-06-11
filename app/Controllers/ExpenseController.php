<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\ExpenseModel;
use App\Models\ProjectModel;
use App\Services\BudgetService;

class ExpenseController extends Controller
{
    private ExpenseModel $expenses;
    private ProjectModel $projects;

    private array $categories = [
        'material_purchase', 'fuel', 'transportation', 'equipment_rental',
        'salaries', 'utilities', 'other',
    ];

    public function __construct()
    {
        $this->expenses = new ExpenseModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('expenses.view');

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $category = $_GET['category'] ?? '';

        if ($projectId) {
            $items = $this->expenses->getByProject($projectId);
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $where = '1=1';
            $params = [];
            if ($category) {
                $where = 'category = ?';
                $params = [$category];
            }
            $pagination = $this->expenses->paginate($page, 15, $where, $params, 'expense_date DESC');
            $items = $pagination['items'];
        }

        $this->view('expenses/index', [
            'expenses' => $items,
            'pagination' => $pagination ?? null,
            'projects' => $this->projects->all('project_name ASC'),
            'projectId' => $projectId,
            'category' => $category,
            'categories' => $this->categories,
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('expenses.manage');

        $this->view('expenses/create', [
            'projects' => $this->projects->getActive(),
            'categories' => $this->categories,
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('expenses.manage');
        $this->validateCsrf();

        $data = $this->extractExpenseData();
        $errors = $this->validateExpense($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('expenses/create');
        }

        if (!empty($_FILES['receipt']['name'])) {
            $receipt = $this->uploadFile($_FILES['receipt'], 'receipts', ['pdf', 'jpg', 'jpeg', 'png']);
            if ($receipt) {
                $data['receipt_path'] = $receipt;
            }
        }

        $data['recorded_by'] = Auth::id();
        $id = $this->expenses->create($data);

        BudgetService::updateFromExpense((int) $data['project_id'], $data['category'], (float) $data['amount']);

        AuditLog::log(Auth::id(), 'create', "Created expense: {$data['expense_title']}", 'expenses', $id, null, $data);

        flash('success', 'Expense recorded successfully.');
        $this->redirect('expenses');
    }

    public function edit(int $id): void
    {
        $this->requirePermission('expenses.manage');

        $expense = $this->expenses->find($id);
        if (!$expense) {
            flash('error', 'Expense not found.');
            $this->redirect('expenses');
        }

        $this->view('expenses/edit', [
            'expense' => $expense,
            'projects' => $this->projects->getActive(),
            'categories' => $this->categories,
        ]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('expenses.manage');
        $this->validateCsrf();

        $expense = $this->expenses->find($id);
        if (!$expense) {
            flash('error', 'Expense not found.');
            $this->redirect('expenses');
        }

        $data = $this->extractExpenseData();
        $errors = $this->validateExpense($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("expenses/{$id}/edit");
        }

        if (!empty($_FILES['receipt']['name'])) {
            $receipt = $this->uploadFile($_FILES['receipt'], 'receipts', ['pdf', 'jpg', 'jpeg', 'png']);
            if ($receipt) {
                $data['receipt_path'] = $receipt;
            }
        }

        BudgetService::updateFromExpense((int) $expense['project_id'], $expense['category'], (float) $expense['amount'], true);
        $this->expenses->update($id, $data);
        BudgetService::updateFromExpense((int) $data['project_id'], $data['category'], (float) $data['amount']);

        AuditLog::log(Auth::id(), 'update', "Updated expense: {$data['expense_title']}", 'expenses', $id, $expense, $data);

        flash('success', 'Expense updated successfully.');
        $this->redirect('expenses');
    }

    public function delete(int $id): void
    {
        $this->requirePermission('expenses.manage');
        $this->validateCsrf();

        $expense = $this->expenses->find($id);
        if (!$expense) {
            flash('error', 'Expense not found.');
            $this->redirect('expenses');
        }

        BudgetService::updateFromExpense((int) $expense['project_id'], $expense['category'], (float) $expense['amount'], true);
        $this->expenses->delete($id);

        AuditLog::log(Auth::id(), 'delete', "Deleted expense: {$expense['expense_title']}", 'expenses', $id, $expense);

        flash('success', 'Expense deleted successfully.');
        $this->redirect('expenses');
    }

    private function extractExpenseData(): array
    {
        return [
            'project_id' => (int) ($_POST['project_id'] ?? 0),
            'expense_title' => trim($_POST['expense_title'] ?? ''),
            'category' => $_POST['category'] ?? '',
            'amount' => (float) ($_POST['amount'] ?? 0),
            'expense_date' => $_POST['expense_date'] ?? date('Y-m-d'),
            'description' => trim($_POST['description'] ?? ''),
        ];
    }

    private function validateExpense(array $data): array
    {
        $errors = $this->validate(
            [
                'expense_title' => $data['expense_title'],
                'amount' => (string) $data['amount'],
                'expense_date' => $data['expense_date'],
            ],
            [
                'expense_title' => 'required',
                'amount' => 'required|numeric',
                'expense_date' => 'required',
            ]
        );

        if ($data['project_id'] <= 0) {
            $errors['project_id'] = 'Project is required.';
        }

        if (!in_array($data['category'], $this->categories, true)) {
            $errors['category'] = 'Invalid category.';
        }

        if ($data['amount'] <= 0) {
            $errors['amount'] = 'Amount must be greater than zero.';
        }

        return $errors;
    }
}
