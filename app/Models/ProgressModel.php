<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class ProgressModel extends Model
{
    protected string $table = 'progress_tracking';

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT pt.*, u.name AS updated_by_name
             FROM {$this->table} pt
             LEFT JOIN users u ON pt.updated_by = u.id
             WHERE pt.project_id = ?
             ORDER BY FIELD(pt.phase, 'foundation', 'structure', 'roofing', 'electrical', 'plumbing', 'finishing')",
            [$projectId]
        );
    }

    public function getByProjectAndPhase(int $projectId, string $phase): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table}
             WHERE project_id = ? AND phase = ?",
            [$projectId, $phase]
        );
    }

    public function getProjectSummary(int $projectId): array
    {
        $phases = $this->getByProject($projectId);

        $totalPlanned = 0.0;
        $totalActual = 0.0;

        foreach ($phases as $phase) {
            $totalPlanned += (float) $phase['planned_progress'];
            $totalActual += (float) $phase['actual_progress'];
        }

        $phaseCount = count($phases);

        return [
            'phases' => $phases,
            'average_planned' => $phaseCount > 0 ? round($totalPlanned / $phaseCount, 2) : 0.0,
            'average_actual' => $phaseCount > 0 ? round($totalActual / $phaseCount, 2) : 0.0,
            'variance' => $phaseCount > 0 ? round(($totalActual - $totalPlanned) / $phaseCount, 2) : 0.0,
        ];
    }

    public function updateProgress(int $projectId, string $phase, float $actualProgress, ?int $updatedBy = null): int
    {
        $data = [
            'actual_progress' => $actualProgress,
        ];

        if ($updatedBy !== null) {
            $data['updated_by'] = $updatedBy;
        }

        return Database::update(
            $this->table,
            $data,
            'project_id = ? AND phase = ?',
            [$projectId, $phase]
        );
    }
}
