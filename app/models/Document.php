<?php

class Document extends Model
{
    /**
     * Get all documents across projects.
     */
    public function getAll(): array
    {
        return $this->fetchAll(
            "SELECT
                documents.*,
                documents.original_name AS document_name,
                projects.project_name,
                users.name AS uploaded_by_name
             FROM documents
             LEFT JOIN projects ON projects.id = documents.project_id
             LEFT JOIN users ON users.id = documents.uploaded_by
             ORDER BY documents.created_at DESC"
        );
    }

    /**
     * Get documents belonging to a project.
     */
    public function getByProject(int $projectId): array
    {
        return $this->fetchAll(
            "SELECT
                documents.*,
                documents.original_name AS document_name,
                projects.project_name,
                users.name AS uploaded_by_name
             FROM documents
             LEFT JOIN projects ON projects.id = documents.project_id
             LEFT JOIN users ON users.id = documents.uploaded_by
             WHERE documents.project_id = :project_id
             ORDER BY documents.created_at DESC",
            [
                'project_id' => $projectId
            ]
        );
    }

    /**
     * Find a document by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->fetch(
            "SELECT
                documents.*,
                documents.original_name AS document_name,
                projects.project_name,
                users.name AS uploaded_by_name
             FROM documents
             LEFT JOIN projects ON projects.id = documents.project_id
             LEFT JOIN users ON users.id = documents.uploaded_by
             WHERE documents.id = :id
             LIMIT 1",
            [
                'id' => $id
            ]
        );
    }

    /**
     * Store document information.
     */
    public function create(array $data): string
    {
        $this->query(
            "INSERT INTO documents
            (
                project_id,
                uploaded_by,
                original_name,
                stored_name,
                file_path,
                file_type,
                file_size,
                description
            )
            VALUES
            (
                :project_id,
                :uploaded_by,
                :original_name,
                :stored_name,
                :file_path,
                :file_type,
                :file_size,
                :description
            )",
            [
                'project_id' => $data['project_id'],
                'uploaded_by' => $data['uploaded_by'] ?? null,
                'original_name' => $data['original_name'],
                'stored_name' => $data['stored_name'],
                'file_path' => $data['file_path'],
                'file_type' => $data['file_type'] ?? null,
                'file_size' => $data['file_size'] ?? null,
                'description' => $data['description'] ?? null
            ]
        );

        return $this->lastInsertId();
    }

    /**
     * Delete a document record.
     */
    public function delete(int $id): bool
    {
        $statement = $this->query(
            "DELETE FROM documents
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        return $statement->rowCount() > 0;
    }
}