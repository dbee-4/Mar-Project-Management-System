CREATE TABLE daily_work_reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    task_id INT UNSIGNED NOT NULL,

    user_id INT UNSIGNED NOT NULL,

    report_date DATE NOT NULL,

    work_description TEXT NOT NULL,

    hours_spent DECIMAL(5,2) NULL,

    progress_percentage DECIMAL(5,2) NULL,

    status ENUM(
        'PENDING',
        'IN_PROGRESS',
        'COMPLETED',
        'BLOCKED'
    ) NOT NULL DEFAULT 'IN_PROGRESS',

    remarks TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_daily_reports_task
        FOREIGN KEY (task_id)
        REFERENCES tasks(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_daily_reports_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);