CREATE TABLE projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    client_id INT UNSIGNED NOT NULL,

    project_code VARCHAR(50) NULL UNIQUE,

    project_name VARCHAR(255) NOT NULL,

    project_type ENUM(
        'PAST',
        'ACTIVE'
    ) NOT NULL DEFAULT 'ACTIVE',

    reception_source VARCHAR(150) NULL,

    director VARCHAR(150) NULL,

    staff_coordinator VARCHAR(150) NULL,

    project_manager VARCHAR(150) NULL,

    purpose TEXT NULL,

    objectives TEXT NULL,

    scope TEXT NULL,

    description TEXT NULL,

    start_date DATE NULL,

    expected_end_date DATE NULL,

    actual_end_date DATE NULL,

    expected_duration INT UNSIGNED NULL,

    actual_duration INT UNSIGNED NULL,

    status ENUM(
        'PLANNED',
        'IN_PROGRESS',
        'ON_HOLD',
        'COMPLETED',
        'CANCELLED'
    ) NOT NULL DEFAULT 'PLANNED',

    priority ENUM(
        'LOW',
        'MEDIUM',
        'HIGH',
        'URGENT'
    ) NULL,

    progress_percentage DECIMAL(5,2) NOT NULL DEFAULT 0.00,

    tech_stack TEXT NULL,

    budget DECIMAL(15,2) NULL,

    payment_status ENUM(
        'NOT_APPLICABLE',
        'PENDING',
        'PARTIAL',
        'PAID'
    ) NULL,

    payment_date DATE NULL,

    remaining_amount DECIMAL(15,2) NULL,

    remaining_payment_date DATE NULL,

    risks TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_projects_client
        FOREIGN KEY (client_id)
        REFERENCES clients(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);