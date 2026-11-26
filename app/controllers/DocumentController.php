<?php

class DocumentController extends Controller
{
    private Document $documentModel;
    private Project $projectModel;

    public function __construct()
    {
        $this->documentModel = new Document();
        $this->projectModel = new Project();
    }

    /**
     * Show project documents.
     */
    public function index(): void
    {
        requireNonTrainee();

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $allProjects = $this->projectModel->getAll();

        if ($projectId > 0) {
            $project = $this->projectModel->findById($projectId);
            $documents = $this->documentModel->getByProject($projectId);
        } else {
            $project = null;
            $documents = $this->documentModel->getAll();
        }

        $this->view('documents/index', [
            'project' => $project,
            'projects' => $allProjects,
            'documents' => $documents,
            'pageTitle' => $project ? 'Documents: ' . $project['project_name'] : 'All Documents'
        ]);
    }

    /**
     * Show upload form.
     */
    public function upload(): void
    {
        requireNonTrainee();

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $project = $projectId > 0 ? $this->projectModel->findById($projectId) : null;
        $projects = $this->projectModel->getAll();

        $this->view('documents/upload', [
            'project' => $project,
            'projects' => $projects,
            'pageTitle' => 'Upload Document'
        ]);
    }

    /**
     * Store an uploaded document.
     */
    public function store(): void
    {
        requireNonTrainee();

        $projectId = (int) ($_POST['project_id'] ?? 0);

        if ($projectId <= 0) {
            Session::flash('error', 'Please select a project for this document.');
            redirectTo('documents/upload');
        }

        if (!isValidUpload('document')) {
            Session::flash(
                'error',
                'Please select a valid file to upload.'
            );

            redirectTo(
                'documents/upload?project_id=' . $projectId
            );
        }

        $directory = STORAGE_PATH . '/uploads/project-documents';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $fileName = storeUploadedFile(
            'document',
            $directory
        );

        if (!$fileName) {
            Session::flash(
                'error',
                'The file could not be uploaded.'
            );

            redirectTo(
                'documents/upload?project_id=' . $projectId
            );
        }

        $uploadedFile = $_FILES['document'];

        $data = [
            'project_id' => $projectId,
            'uploaded_by' => Auth::id(),
            'original_name' => $uploadedFile['name'],
            'stored_name' => $fileName,
            'file_path' => 'storage/uploads/project-documents/' . $fileName,
            'file_type' => $uploadedFile['type'] ?? null,
            'file_size' => $uploadedFile['size'] ?? null,
            'description' => trim($_POST['description'] ?? '')
        ];

        $this->documentModel->create($data);

        Session::flash(
            'success',
            'Document uploaded successfully.'
        );

        redirectTo('documents?project_id=' . $projectId);
    }

    /**
     * Delete a document.
     */
    public function delete(): void
    {
        requireNonTrainee();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $document = $this->documentModel->findById($id);
        $projectId = $document['project_id'] ?? 0;

        if (!$document) {
            Session::flash('error', 'Document not found.');
            redirectTo($projectId > 0 ? 'documents?project_id=' . $projectId : 'documents');
        }

        if (isTeamMember() && (int) ($document['uploaded_by'] ?? 0) !== Auth::id()) {
            Session::flash('error', 'Access denied. You can only delete documents that you uploaded yourself.');
            redirectTo($projectId > 0 ? 'documents?project_id=' . $projectId : 'documents');
        }

        $filePath = ROOT_PATH . '/' . $document['file_path'];

        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        $this->documentModel->delete($id);
        Session::flash(
            'success',
            'Document deleted successfully.'
        );

        redirectTo($projectId > 0 ? 'documents?project_id=' . $projectId : 'documents');
    }
}