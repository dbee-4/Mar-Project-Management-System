CREATE TABLE tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    module_id INT UNSIGNED NOT NULL,

    module_assignment_id INT UNSIGNED NULL,

    task_name VARCHAR(255) NOT NULL,

    description TEXT NULL,

    start_date DATE NULL,

    expected_end_date DATE NULL,

    actual_end_date DATE NULL,

    expected_duration DECIMAL(10,2) NULL,

    actual_duration DECIMAL(10,2) NULL,

    progress_percentage DECIMAL(5,2) NOT NULL DEFAULT 0.00,

    priority ENUM(
        'LOW',
        'MEDIUM',
        'HIGH',
        'URGENT'
    ) NULL,

    status ENUM(
        'PENDING',
        'IN_PROGRESS',
        'COMPLETED',
        'ON_HOLD',
        'CANCELLED'
    ) NOT NULL DEFAULT 'PENDING',

    dependencies TEXT NULL,

    milestone VARCHAR(255) NULL,

    deliverable TEXT NULL,

    remarks TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_tasks_module
        FOREIGN KEY (module_id)
        REFERENCES modules(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_tasks_module_assignment
        FOREIGN KEY (module_assignment_id)
        REFERENCES module_assignments(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);