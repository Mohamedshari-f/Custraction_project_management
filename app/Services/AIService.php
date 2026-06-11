<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class AIService
{
    public static function budgetAnalysis(int $projectId): array
    {
        $project = Database::fetch('SELECT * FROM projects WHERE id = ?', [$projectId]);
        if (!$project) {
            return ['error' => 'Project not found'];
        }

        $summary = BudgetService::getProjectSummary($projectId);
        $budgetUtilization = $summary['overall_utilization'];
        $progress = (float) $project['progress_percentage'];

        $analysis = [];
        $riskLevel = 'low';

        if ($budgetUtilization > $progress + 15) {
            $excess = round($budgetUtilization - $progress);
            $analysis[] = "Budget utilization is {$budgetUtilization}% while project progress is only {$progress}%. Project may exceed budget by approximately {$excess}%.";
            $riskLevel = 'high';
        } elseif ($budgetUtilization > $progress + 5) {
            $analysis[] = "Budget utilization ({$budgetUtilization}%) is ahead of progress ({$progress}%). Monitor spending closely.";
            $riskLevel = 'medium';
        } else {
            $analysis[] = "Budget utilization ({$budgetUtilization}%) is aligned with project progress ({$progress}%).";
        }

        foreach ($summary['categories'] as $cat) {
            if ($cat['utilization'] >= 90) {
                $analysis[] = ucfirst($cat['category']) . " category is at {$cat['utilization']}% utilization — critical threshold reached.";
                $riskLevel = 'high';
            }
        }

        return [
            'project' => $project['project_name'],
            'budget_utilization' => $budgetUtilization,
            'progress' => $progress,
            'risk_level' => $riskLevel,
            'analysis' => $analysis,
            'recommendations' => self::getBudgetRecommendations($budgetUtilization, $progress, $summary),
        ];
    }

    public static function materialForecast(int $materialId, int $days = 30): array
    {
        $material = Database::fetch(
            'SELECT m.*, i.quantity as current_stock
             FROM materials m
             LEFT JOIN inventory i ON m.id = i.material_id
             WHERE m.id = ?',
            [$materialId]
        );

        if (!$material) {
            return ['error' => 'Material not found'];
        }

        $usage = Database::fetch(
            'SELECT COALESCE(SUM(ih.quantity), 0) as total_used, COUNT(DISTINCT DATE(ih.created_at)) as active_days
             FROM inventory_history ih
             WHERE ih.material_id = ?
             AND ih.transaction_type IN ("stock_out", "issue")
             AND ih.created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)',
            [$materialId, $days]
        );

        $activeDays = max(1, (int) ($usage['active_days'] ?? 1));
        $dailyConsumption = (float) $usage['total_used'] / $activeDays;
        $currentStock = (float) ($material['current_stock'] ?? 0);

        $daysRemaining = $dailyConsumption > 0 ? round($currentStock / $dailyConsumption, 1) : null;

        $forecast = [];
        if ($daysRemaining !== null) {
            $forecast[] = "Daily {$material['material_name']} consumption ≈ " . round($dailyConsumption, 2) . " {$material['unit']}.";
            $forecast[] = "Current stock = {$currentStock} {$material['unit']}.";
            $forecast[] = "Current stock will last approximately {$daysRemaining} days.";
            if ($daysRemaining <= 7) {
                $forecast[] = "URGENT: Reorder immediately — stock will deplete within a week.";
            } elseif ($daysRemaining <= 14) {
                $forecast[] = "WARNING: Plan reorder within the next 2 weeks.";
            }
        } else {
            $forecast[] = "Insufficient usage data to forecast consumption for {$material['material_name']}.";
        }

        return [
            'material' => $material['material_name'],
            'current_stock' => $currentStock,
            'unit' => $material['unit'],
            'daily_consumption' => round($dailyConsumption, 2),
            'days_remaining' => $daysRemaining,
            'forecast' => $forecast,
        ];
    }

    public static function delayPrediction(int $projectId): array
    {
        $project = Database::fetch('SELECT * FROM projects WHERE id = ?', [$projectId]);
        if (!$project) {
            return ['error' => 'Project not found'];
        }

        $phases = Database::fetchAll(
            'SELECT * FROM progress_tracking WHERE project_id = ?',
            [$projectId]
        );

        $totalPlanned = 0;
        $totalActual = 0;
        $delayedPhases = [];

        foreach ($phases as $phase) {
            $totalPlanned += (float) $phase['planned_progress'];
            $totalActual += (float) $phase['actual_progress'];
            $gap = (float) $phase['planned_progress'] - (float) $phase['actual_progress'];
            if ($gap > 10) {
                $delayedPhases[] = [
                    'phase' => $phase['phase'],
                    'gap' => $gap,
                ];
            }
        }

        $phaseCount = max(1, count($phases));
        $avgPlanned = $totalPlanned / $phaseCount;
        $avgActual = $totalActual / $phaseCount;
        $progressGap = $avgPlanned - $avgActual;

        $startDate = strtotime($project['start_date']);
        $endDate = strtotime($project['end_date']);
        $totalDays = max(1, ($endDate - $startDate) / 86400);
        $elapsedDays = max(1, (time() - $startDate) / 86400);
        $expectedProgress = min(100, ($elapsedDays / $totalDays) * 100);
        $actualProgress = (float) $project['progress_percentage'];

        $estimatedDelayDays = 0;
        if ($actualProgress < $expectedProgress && $actualProgress > 0) {
            $estimatedDelayDays = (int) round(($totalDays * ($expectedProgress - $actualProgress)) / $actualProgress);
        }

        $predictions = [];
        if ($estimatedDelayDays > 0) {
            $predictions[] = "Project is estimated to be delayed by approximately {$estimatedDelayDays} days.";
        } else {
            $predictions[] = "Project is currently on track or ahead of schedule.";
        }

        if (!empty($delayedPhases)) {
            foreach ($delayedPhases as $dp) {
                $predictions[] = ucfirst(str_replace('_', ' ', $dp['phase'])) . " phase is {$dp['gap']}% behind planned progress.";
            }
        }

        return [
            'project' => $project['project_name'],
            'expected_progress' => round($expectedProgress, 1),
            'actual_progress' => $actualProgress,
            'estimated_delay_days' => $estimatedDelayDays,
            'delayed_phases' => $delayedPhases,
            'predictions' => $predictions,
            'risk_level' => $estimatedDelayDays > 30 ? 'high' : ($estimatedDelayDays > 7 ? 'medium' : 'low'),
        ];
    }

    public static function weeklyReport(int $projectId): array
    {
        $project = Database::fetch('SELECT * FROM projects WHERE id = ?', [$projectId]);
        if (!$project) {
            return ['error' => 'Project not found'];
        }

        $weekStart = date('Y-m-d', strtotime('-7 days'));
        $weekEnd = date('Y-m-d');

        $expenses = Database::fetch(
            'SELECT COALESCE(SUM(amount), 0) as total, COUNT(*) as count
             FROM expenses WHERE project_id = ? AND expense_date BETWEEN ? AND ?',
            [$projectId, $weekStart, $weekEnd]
        );

        $reports = Database::fetchAll(
            'SELECT * FROM daily_reports WHERE project_id = ? AND report_date BETWEEN ? AND ? ORDER BY report_date',
            [$projectId, $weekStart, $weekEnd]
        );

        $materialUsage = Database::fetchAll(
            'SELECT m.material_name, SUM(ih.quantity) as qty, m.unit
             FROM inventory_history ih
             JOIN materials m ON ih.material_id = m.id
             WHERE ih.transaction_type = "issue"
             AND ih.created_at BETWEEN ? AND ?
             GROUP BY m.id',
            [$weekStart . ' 00:00:00', $weekEnd . ' 23:59:59']
        );

        $budgetAnalysis = self::budgetAnalysis($projectId);
        $delayPrediction = self::delayPrediction($projectId);

        $risks = [];
        if ($budgetAnalysis['risk_level'] === 'high') {
            $risks[] = 'Budget overrun risk detected';
        }
        if ($delayPrediction['risk_level'] !== 'low') {
            $risks[] = 'Schedule delay risk identified';
        }

        $recommendations = array_merge(
            $budgetAnalysis['recommendations'] ?? [],
            $delayPrediction['estimated_delay_days'] > 0
                ? ['Accelerate delayed phases', 'Review resource allocation']
                : ['Maintain current pace']
        );

        return [
            'project' => $project['project_name'],
            'period' => "{$weekStart} to {$weekEnd}",
            'progress' => [
                'current' => $project['progress_percentage'] . '%',
                'status' => $project['status'],
            ],
            'expenses' => [
                'total' => (float) $expenses['total'],
                'count' => (int) $expenses['count'],
            ],
            'daily_reports_count' => count($reports),
            'material_usage' => $materialUsage,
            'risks' => $risks,
            'recommendations' => $recommendations,
            'summary' => self::generateWeeklySummary($project, $expenses, $reports, $risks),
        ];
    }

    private static function getBudgetRecommendations(float $utilization, float $progress, array $summary): array
    {
        $recs = [];
        if ($utilization > $progress + 10) {
            $recs[] = 'Review and reduce non-essential expenses';
            $recs[] = 'Renegotiate supplier contracts for better rates';
        }
        if ($utilization < $progress - 10) {
            $recs[] = 'Budget headroom available — consider accelerating work';
        }
        foreach ($summary['categories'] as $cat) {
            if ($cat['utilization'] >= 80) {
                $recs[] = 'Request budget adjustment for ' . $cat['category'];
            }
        }
        return $recs ?: ['Continue monitoring budget vs progress alignment'];
    }

    private static function generateWeeklySummary(array $project, array $expenses, array $reports, array $risks): string
    {
        $summary = "Weekly Report for {$project['project_name']}\n\n";
        $summary .= "Project Status: {$project['status']} at {$project['progress_percentage']}% completion.\n";
        $summary .= "Weekly Expenses: " . format_currency((float) $expenses['total']) . " across {$expenses['count']} transactions.\n";
        $summary .= "Daily Reports Submitted: " . count($reports) . ".\n\n";

        if (!empty($risks)) {
            $summary .= "Identified Risks:\n";
            foreach ($risks as $risk) {
                $summary .= "- {$risk}\n";
            }
        } else {
            $summary .= "No critical risks identified this week.\n";
        }

        return $summary;
    }
}
