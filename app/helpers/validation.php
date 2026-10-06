<?php

/**
 * Check whether a value is empty.
 */
function isRequired(mixed $value): bool
{
    return $value !== null && trim((string) $value) !== '';
}

/**
 * Check whether an email address is valid.
 */
function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check minimum string length.
 */
function hasMinLength(string $value, int $length): bool
{
    return mb_strlen(trim($value)) >= $length;
}

/**
 * Check maximum string length.
 */
function hasMaxLength(string $value, int $length): bool
{
    return mb_strlen(trim($value)) <= $length;
}

/**
 * Validate required fields.
 *
 * @param array $data Submitted form data.
 * @param array $fields Required field names.
 *
 * @return array Validation errors.
 */
function validateRequiredFields(
    array $data,
    array $fields
): array {
    $errors = [];

    foreach ($fields as $field) {
        if (
            !isset($data[$field])
            || !isRequired($data[$field])
        ) {
            $errors[$field] = 'This field is required.';
        }
    }

    return $errors;
}