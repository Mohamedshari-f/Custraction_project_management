<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\BudgetModel;
use App\Models\ProjectModel;
use App\Services\BudgetService;

class BudgetController extends Controller
{
    private BudgetModel $budgets;
    private ProjectModel $projects;

    private array $categories = ['materials', 'labor', 'equipment', 'miscellaneous'];

    public function __construct()
    {
        $this->budgets = new BudgetModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('budgets.view');

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $projects = $this->projects->all('project_name ASC');
        $budgetData = null;

        if ($projectId) {
            $budgetData = BudgetService::getProjectSummary($projectId);
            $adjustments = Database::fetchAll(
                'SELECT ba.*, u.name AS adjusted_by_name, b.category
                 FROM budget_adjustments ba
                 JOIN budgets b ON ba.budget_id = b.id
                 LEFT JOIN users u ON ba.adjusted_by = u.id
                 WHERE b.project_id = ?
                 ORDER BY ba.created_at DESC',
                [$projectId]
            );
        }

        $this->view('budgets/index', [
            'projects' => $projects,
            'projectId' => $projectId,
            'budgetData' => $budgetData,
            'adjustments' => $adjustments ?? [],
            'categories' => $this->categories,
        ]);
    }

    public function allocate(): void
    {
        $this->requirePermission('budgets.manage');
        $this->validateCsrf();

        $projectId = (int) ($_POST['project_id'] ?? 0);
        $category = $_POST['category'] ?? '';
        $amount = (float) ($_POST['amount'] ?? 0);

        if (!$projectId || !in_array($category, $this->categories, true) || $amount <= 0) {
            flash('error', 'Invalid allocation data.');
            $this->redirect('budgets?project_id=' . $projectId);
        }

        BudgetService::allocateBudget($projectId, $category, $amount);

        AuditLog::log(
            Auth::id(),
            'allocate',
            "Allocated budget: {$category} = " . format_currency($amount),
            'budgets',
            $projectId,
            null,
            ['category' => $category, 'amount' => $amount]
        );

        flash('success', 'Budget allocated successfully.');
        $this->redirect('budgets?project_id=' . $projectId);
    }

    public function adjust(): void
    {
        $this->requirePermission('budgets.manage');
        $this->validateCsrf();

        $budgetId = (int) ($_POST['budget_id'] ?? 0);
        $type = $_POST['adjustment_type'] ?? '';
        $amount = (float) ($_POST['amount'] ?? 0);
        $reason = trim($_POST['reason'] ?? '');
        $projectId = (int) ($_POST['project_id'] ?? 0);

        if (!$budgetId || !in_array($type, ['increase', 'decrease'], true) || $amount <= 0 || $reason === '') {
            flash('error', 'Invalid adjustment data.');
            $this->redirect('budgets?project_id=' . $projectId);
        }

        $budget = $this->budgets->find($budgetId);
        if (!$budget) {
            flash('error', 'Budget not found.');
            $this->redirect('budgets');
        }

        BudgetService::adjustBudget($budgetId, $type, $amount, $reason, (int) Auth::id());

        AuditLog::log(
            Auth::id(),
            'adjust',
            "Budget {$type}: " . format_currency($amount) . " for {$budget['category']}",
            'budgets',
            $budgetId,
            null,
            ['type' => $type, 'amount' => $amount, 'reason' => $reason]
        );

        flash('success', 'Budget adjusted successfully.');
        $this->redirect('budgets?project_id=' . ($projectId ?: $budget['project_id']));
    }

    public function show(int $projectId): void
    {
        $this->requirePermission('budgets.view');

        $project = $this->projects->find($projectId);
        if (!$project) {
            flash('error', 'Project not found.');
            $this->redirect('budgets');
        }

        $summary = BudgetService::getProjectSummary($projectId);

        $this->view('budgets/show', [
            'project' => $project,
            'summary' => $summary,
        ]);
    }
}
