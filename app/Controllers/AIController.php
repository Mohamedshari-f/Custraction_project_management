<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\MaterialModel;
use App\Models\ProjectModel;
use App\Services\AIService;

class AIController extends Controller
{
    private ProjectModel $projects;
    private MaterialModel $materials;

    public function __construct()
    {
        $this->projects = new ProjectModel();
        $this->materials = new MaterialModel();
    }

    public function index(): void
    {
        $this->requirePermission('ai.use');

        $this->view('ai/index', [
            'projects' => $this->projects->getActive(),
            'materials' => $this->materials->getWithInventory(),
        ]);
    }

    public function budgetAnalysis(int $projectId): void
    {
        $this->requirePermission('ai.use');

        $result = AIService::budgetAnalysis($projectId);
        $wantsJson = $this->wantsJson();

        if ($wantsJson) {
            $this->json($result);
        }

        $this->view('ai/budget-analysis', [
            'result' => $result,
            'projectId' => $projectId,
            'project' => $this->projects->find($projectId),
        ]);
    }

    public function materialForecast(int $materialId): void
    {
        $this->requirePermission('ai.use');

        $days = (int) ($_GET['days'] ?? 30);
        $result = AIService::materialForecast($materialId, $days);
        $wantsJson = $this->wantsJson();

        if ($wantsJson) {
            $this->json($result);
        }

        $this->view('ai/material-forecast', [
            'result' => $result,
            'materialId' => $materialId,
            'material' => $this->materials->getWithInventoryById($materialId),
            'days' => $days,
        ]);
    }

    public function delayPrediction(int $projectId): void
    {
        $this->requirePermission('ai.use');

        $result = AIService::delayPrediction($projectId);
        $wantsJson = $this->wantsJson();

        if ($wantsJson) {
            $this->json($result);
        }

        $this->view('ai/delay-prediction', [
            'result' => $result,
            'projectId' => $projectId,
            'project' => $this->projects->find($projectId),
        ]);
    }

    public function weeklyReport(int $projectId): void
    {
        $this->requirePermission('ai.use');

        $result = AIService::weeklyReport($projectId);
        $wantsJson = $this->wantsJson();

        if ($wantsJson) {
            $this->json($result);
        }

        $this->view('ai/weekly-report', [
            'result' => $result,
            'projectId' => $projectId,
            'project' => $this->projects->find($projectId),
        ]);
    }
}
