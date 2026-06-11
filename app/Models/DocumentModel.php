<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class DocumentModel extends Model
{
    protected string $table = 'documents';

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT d.*, u.name AS uploaded_by_name
             FROM {$this->table} d
             LEFT JOIN users u ON d.uploaded_by = u.id
             WHERE d.project_id = ?
             ORDER BY d.created_at DESC",
            [$projectId]
        );
    }

    public function getByCategory(string $category, ?int $projectId = null): array
    {
        $params = [$category];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND d.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT d.*, p.project_name, u.name AS uploaded_by_name
             FROM {$this->table} d
             LEFT JOIN projects p ON d.project_id = p.id
             LEFT JOIN users u ON d.uploaded_by = u.id
             WHERE d.category = ?
               {$projectFilter}
             ORDER BY d.created_at DESC",
            $params
        );
    }

    public function getWithVersions(int $id): ?array
    {
        $document = $this->find($id);
        if (!$document) {
            return null;
        }

        $document['versions'] = Database::fetchAll(
            "SELECT dv.*, u.name AS uploaded_by_name
             FROM document_versions dv
             LEFT JOIN users u ON dv.uploaded_by = u.id
             WHERE dv.document_id = ?
             ORDER BY dv.version DESC",
            [$id]
        );

        return $document;
    }

    public function search(string $term, ?int $projectId = null): array
    {
        $like = '%' . $term . '%';
        $params = [$like, $like];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND d.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT d.*, p.project_name, u.name AS uploaded_by_name
             FROM {$this->table} d
             LEFT JOIN projects p ON d.project_id = p.id
             LEFT JOIN users u ON d.uploaded_by = u.id
             WHERE (d.title LIKE ? OR d.description LIKE ?)
               {$projectFilter}
             ORDER BY d.created_at DESC",
            $params
        );
    }
}
