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
        requireLogin();

        $projectId = (int) (
            $_GET['project_id'] ?? 0
        );

        $project = $this->projectModel->findById($projectId);

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $documents = $this->documentModel
            ->getByProject($projectId);

        $this->view('documents/index', [
            'project' => $project,
            'documents' => $documents
        ]);
    }

    /**
     * Show upload form.
     */
    public function upload(): void
    {
        requireLogin();

        $projectId = (int) (
            $_GET['project_id'] ?? 0
        );

        $project = $this->projectModel->findById($projectId);

        if (!$project) {
            http_response_code(404);
            echo 'Project not found.';
            return;
        }

        $this->view('documents/upload', [
            'project' => $project
        ]);
    }

    /**
     * Store an uploaded document.
     */
    public function store(): void
    {
        requireLogin();

        $projectId = (int) (
            $_POST['project_id'] ?? 0
        );

        if (!isValidUpload('document')) {
            Session::flash(
                'error',
                'Please select a valid file.'
            );

            redirectTo(
                'documents/upload?project_id='
                . $projectId
            );
        }

        $directory = STORAGE_PATH
            . '/uploads/project-documents';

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
                'documents/upload?project_id='
                . $projectId
            );
        }

        $uploadedFile = $_FILES['document'];

        $data = [
            'project_id' => $projectId,
            'uploaded_by' => Auth::id(),
            'original_name' => $uploadedFile['name'],
            'stored_name' => $fileName,
            'file_path' =>
                'storage/uploads/project-documents/'
                . $fileName,
            'file_type' => $uploadedFile['type'] ?? null,
            'file_size' => $uploadedFile['size'] ?? null,
            'description' => trim(
                $_POST['description'] ?? ''
            )
        ];

        $this->documentModel->create($data);

        Session::flash(
            'success',
            'Document uploaded successfully.'
        );

        redirectTo(
            'documents?project_id=' . $projectId
        );
    }

    /**
     * Delete a document.
     */
    public function delete(): void
    {
        requireLogin();

        $id = (int) ($_POST['id'] ?? 0);
        $projectId = (int) (
            $_POST['project_id'] ?? 0
        );

        $document = $this->documentModel->findById($id);

        if ($document) {
            $filePath = ROOT_PATH
                . '/'
                . $document['file_path'];

            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $this->documentModel->delete($id);
        }

        Session::flash(
            'success',
            'Document deleted successfully.'
        );

        redirectTo(
            'documents?project_id=' . $projectId
        );
    }
}