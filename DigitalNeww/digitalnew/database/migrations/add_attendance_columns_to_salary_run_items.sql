-- Add attendance-related columns to salary_run_items table

ALTER TABLE `salary_run_items` 
ADD COLUMN `attendance_deduction_amount` DECIMAL(10, 2) DEFAULT 0.00 AFTER `net_amount`,
ADD COLUMN `attendance_deduction_hours` DECIMAL(10, 2) DEFAULT 0.00 AFTER `attendance_deduction_amount`,
ADD COLUMN `expected_hours` DECIMAL(10, 2) DEFAULT 0.00 AFTER `attendance_deduction_hours`,
ADD COLUMN `actual_hours` DECIMAL(10, 2) DEFAULT 0.00 AFTER `expected_hours`,
ADD COLUMN `shortfall_hours` DECIMAL(10, 2) DEFAULT 0.00 AFTER `actual_hours`;

