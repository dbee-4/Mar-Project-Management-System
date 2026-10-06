<?php

/**
 * Check whether a file upload was provided.
 */
function hasUploadedFile(string $field): bool
{
    return isset($_FILES[$field])
        && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE;
}

/**
 * Check whether the uploaded file was successful.
 */
function isValidUpload(string $field): bool
{
    return isset($_FILES[$field])
        && $_FILES[$field]['error'] === UPLOAD_ERR_OK;
}

/**
 * Get the uploaded file extension.
 */
function uploadedFileExtension(string $field): ?string
{
    if (!isset($_FILES[$field]['name'])) {
        return null;
    }

    return strtolower(
        pathinfo(
            $_FILES[$field]['name'],
            PATHINFO_EXTENSION
        )
    );
}

/**
 * Generate a unique filename.
 */
function generateUploadName(string $originalName): string
{
    $extension = pathinfo(
        $originalName,
        PATHINFO_EXTENSION
    );

    $name = bin2hex(random_bytes(16));

    if ($extension !== '') {
        $name .= '.' . strtolower($extension);
    }

    return $name;
}

/**
 * Move an uploaded file to a destination directory.
 */
function storeUploadedFile(
    string $field,
    string $directory
): ?string {
    if (!isValidUpload($field)) {
        return null;
    }

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $originalName = $_FILES[$field]['name'];

    $fileName = generateUploadName($originalName);

    $destination = rtrim($directory, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR
        . $fileName;

    if (
        !move_uploaded_file(
            $_FILES[$field]['tmp_name'],
            $destination
        )
    ) {
        return null;
    }

    return $fileName;
}