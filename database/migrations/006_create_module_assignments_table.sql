CREATE TABLE module_assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    module_id INT UNSIGNED NOT NULL,

    project_person_id INT UNSIGNED NOT NULL,

    responsibility TEXT NULL,

    assigned_at DATE NULL,

    removed_at DATE NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_module_assignments_module
        FOREIGN KEY (module_id)
        REFERENCES modules(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_module_assignments_project_person
        FOREIGN KEY (project_person_id)
        REFERENCES project_people(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    UNIQUE KEY unique_module_person (
        module_id,
        project_person_id
    )
);