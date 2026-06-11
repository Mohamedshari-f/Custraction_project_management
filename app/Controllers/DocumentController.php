<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\DocumentModel;
use App\Models\ProjectModel;

class DocumentController extends Controller
{
    private DocumentModel $documents;
    private ProjectModel $projects;

    private array $categories = ['contract', 'boq', 'drawing', 'permit', 'invoice', 'report', 'other'];

    public function __construct()
    {
        $this->documents = new DocumentModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('documents.view');

        $projectId = !empty($_GET['project_id']) ? (int) $_GET['project_id'] : null;
        $category = $_GET['category'] ?? '';
        $search = trim($_GET['search'] ?? '');

        if ($search) {
            $items = $this->documents->search($search, $projectId);
        } elseif ($category) {
            $items = $this->documents->getByCategory($category, $projectId);
        } elseif ($projectId) {
            $items = $this->documents->getByProject($projectId);
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $pagination = $this->documents->paginate($page, 15, '1=1', [], 'created_at DESC');
            $items = $pagination['items'];
        }

        $this->view('documents/index', [
            'documents' => $items,
            'pagination' => $pagination ?? null,
            'projects' => $this->projects->all('project_name ASC'),
            'projectId' => $projectId,
            'category' => $category,
            'categories' => $this->categories,
            'search' => $search,
        ]);
    }

    public function upload(): void
    {
        $this->requirePermission('documents.manage');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $this->processUpload();
            return;
        }

        $this->view('documents/upload', [
            'projects' => $this->projects->getActive(),
            'categories' => $this->categories,
        ]);
    }

    public function download(int $id): void
    {
        $this->requirePermission('documents.view');

        $document = $this->documents->find($id);
        if (!$document) {
            flash('error', 'Document not found.');
            $this->redirect('documents');
        }

        $filePath = dirname(__DIR__, 2) . '/public/uploads/' . ltrim($document['file_path'], '/');
        if (!file_exists($filePath)) {
            flash('error', 'File not found on server.');
            $this->redirect('documents');
        }

        AuditLog::log(Auth::id(), 'download', "Downloaded document: {$document['title']}", 'documents', $id);

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($document['file_path']) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function version(int $id): void
    {
        $this->requirePermission('documents.manage');
        $this->validateCsrf();

        $document = $this->documents->find($id);
        if (!$document) {
            flash('error', 'Document not found.');
            $this->redirect('documents');
        }

        if (empty($_FILES['file']['name'])) {
            flash('error', 'Please select a file to upload.');
            $this->redirect('documents');
        }

        Database::insert('document_versions', [
            'document_id' => $id,
            'version' => (int) $document['version'],
            'file_path' => $document['file_path'],
            'uploaded_by' => Auth::id(),
        ]);

        $newPath = $this->uploadFile($_FILES['file'], 'documents');
        if (!$newPath) {
            flash('error', 'File upload failed.');
            $this->redirect('documents');
        }

        $newVersion = (int) $document['version'] + 1;
        $this->documents->update($id, [
            'file_path' => $newPath,
            'file_size' => (int) ($_FILES['file']['size'] ?? 0),
            'version' => $newVersion,
            'uploaded_by' => Auth::id(),
        ]);

        AuditLog::log(Auth::id(), 'version', "Uploaded new version (v{$newVersion}): {$document['title']}", 'documents', $id);

        flash('success', "Document updated to version {$newVersion}.");
        $this->redirect('documents');
    }

    public function search(): void
    {
        $this->requirePermission('documents.view');

        $term = trim($_GET['q'] ?? '');
        $projectId = !empty($_GET['project_id']) ? (int) $_GET['project_id'] : null;

        if ($term === '') {
            $this->redirect('documents');
        }

        $params = 'search=' . urlencode($term);
        if ($projectId) {
            $params .= '&project_id=' . $projectId;
        }

        $this->redirect('documents?' . $params);
    }

    public function show(int $id): void
    {
        $this->requirePermission('documents.view');

        $document = $this->documents->getWithVersions($id);
        if (!$document) {
            flash('error', 'Document not found.');
            $this->redirect('documents');
        }

        $this->view('documents/show', ['document' => $document]);
    }

    private function processUpload(): void
    {
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? '';
        $projectId = !empty($_POST['project_id']) ? (int) $_POST['project_id'] : null;
        $description = trim($_POST['description'] ?? '');

        $errors = $this->validate(['title' => $title], ['title' => 'required']);

        if (!in_array($category, $this->categories, true)) {
            $errors['category'] = 'Invalid category.';
        }

        if (empty($_FILES['file']['name'])) {
            $errors['file'] = 'File is required.';
        }

        if ($errors) {
            flash('errors', $errors);
            $this->redirect('documents/upload');
        }

        $filePath = $this->uploadFile($_FILES['file'], 'documents');
        if (!$filePath) {
            flash('error', 'File upload failed.');
            $this->redirect('documents/upload');
        }

        $id = $this->documents->create([
            'project_id' => $projectId,
            'title' => $title,
            'category' => $category,
            'file_path' => $filePath,
            'file_size' => (int) ($_FILES['file']['size'] ?? 0),
            'version' => 1,
            'description' => $description,
            'uploaded_by' => Auth::id(),
        ]);

        AuditLog::log(Auth::id(), 'upload', "Uploaded document: {$title}", 'documents', $id);

        flash('success', 'Document uploaded successfully.');
        $this->redirect('documents');
    }
}
