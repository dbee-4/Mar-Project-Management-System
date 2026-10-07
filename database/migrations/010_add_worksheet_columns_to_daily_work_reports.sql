-- Migration: Add worksheet columns to daily_work_reports
ALTER TABLE daily_work_reports
    ADD COLUMN page_link VARCHAR(500) NULL AFTER work_description,
    ADD COLUMN tables_used VARCHAR(500) NULL AFTER page_link,
    ADD COLUMN new_tables_fields TEXT NULL AFTER tables_used;
