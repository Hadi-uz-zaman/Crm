-- =====================================================================
-- Jannat Fashion Live — Ultimate ERP, Cheque & Accounts Suite
-- Complete MySQL / MariaDB Schema for cPanel (18 Tables)
-- 100% Safe & Idempotent (CREATE TABLE IF NOT EXISTS)
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+06:00';
SET FOREIGN_KEY_CHECKS = 0;

-- 1. USERS
CREATE TABLE IF NOT EXISTS `users` (
  `id` VARCHAR(64) NOT NULL,
  `name` VARCHAR(190) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password` VARCHAR(255) NOT NULL DEFAULT '',
  `role` VARCHAR(80) NOT NULL DEFAULT 'employee',
  `salary` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `join_date` DATE DEFAULT NULL,
  `monthly_target` INT NOT NULL DEFAULT 0,
  `target_commission_rate` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `permissions` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. ORDERS (Daily summaries + Cross-sell orders)
CREATE TABLE IF NOT EXISTS `orders` (
  `id` VARCHAR(64) NOT NULL,
  `employee_id` VARCHAR(64) DEFAULT NULL,
  `employee_name` VARCHAR(190) DEFAULT NULL,
  `order_number` VARCHAR(120) DEFAULT NULL,
  `customer_name` VARCHAR(190) DEFAULT NULL,
  `status` VARCHAR(60) DEFAULT NULL,
  `order_date` DATE DEFAULT NULL,
  `cross_sell` INT NOT NULL DEFAULT 0,
  `cross_sell_status` VARCHAR(60) DEFAULT NULL,
  `hold_count` INT NOT NULL DEFAULT 0,
  `no_response_count` INT NOT NULL DEFAULT 0,
  `cancelled_count` INT NOT NULL DEFAULT 0,
  `create_count` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_orders_date` (`order_date`),
  KEY `idx_orders_emp_date` (`employee_id`, `order_date`),
  KEY `idx_orders_number` (`order_number`),
  KEY `idx_orders_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. ATTENDANCE (Smart Attendance with Lunch Break & Late Tracking)
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` VARCHAR(64) NOT NULL,
  `employee_id` VARCHAR(64) DEFAULT NULL,
  `employee_name` VARCHAR(190) DEFAULT NULL,
  `date` DATE DEFAULT NULL,
  `check_in` DATETIME DEFAULT NULL,
  `check_out` DATETIME DEFAULT NULL,
  `lunch_out` DATETIME DEFAULT NULL,
  `lunch_in` DATETIME DEFAULT NULL,
  `checkin_call` VARCHAR(60) DEFAULT NULL,
  `checkout_call` VARCHAR(60) DEFAULT NULL,
  `is_late` TINYINT(1) NOT NULL DEFAULT 0,
  `late_minutes` INT NOT NULL DEFAULT 0,
  `work_note` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_attendance_date` (`date`),
  KEY `idx_attendance_emp_date` (`employee_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. NOTICES
CREATE TABLE IF NOT EXISTS `notices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notices_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. COURIER STORES
CREATE TABLE IF NOT EXISTS `courier_stores` (
  `id` VARCHAR(64) NOT NULL,
  `store_name` VARCHAR(190) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_courier_stores_name` (`store_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. COURIER DISPATCHES
CREATE TABLE IF NOT EXISTS `courier_dispatches` (
  `id` VARCHAR(64) NOT NULL,
  `store_id` VARCHAR(64) DEFAULT NULL,
  `store_name` VARCHAR(190) DEFAULT NULL,
  `parcel_count` INT NOT NULL DEFAULT 0,
  `dispatch_date` DATE DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_dispatch_date` (`dispatch_date`),
  KEY `idx_dispatch_store` (`store_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. OFFICE EXPENSES
CREATE TABLE IF NOT EXISTS `office_expenses` (
  `id` VARCHAR(64) NOT NULL,
  `expense_name` VARCHAR(255) NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `expense_date` DATE DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_expense_date` (`expense_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. ASSETS
CREATE TABLE IF NOT EXISTS `assets` (
  `id` VARCHAR(64) NOT NULL,
  `asset_name` VARCHAR(190) NOT NULL,
  `asset_type` VARCHAR(80) DEFAULT NULL,
  `assigned_to` VARCHAR(64) DEFAULT NULL,
  `assigned_to_name` VARCHAR(190) DEFAULT NULL,
  `status` VARCHAR(40) NOT NULL DEFAULT 'active',
  `purchase_date` DATE DEFAULT NULL,
  `cost` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. DAILY TARGETS
CREATE TABLE IF NOT EXISTS `daily_targets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_id` VARCHAR(64) NOT NULL,
  `employee_name` VARCHAR(190) DEFAULT NULL,
  `target_date` DATE NOT NULL,
  `confirmed_target` INT NOT NULL DEFAULT 0,
  `rate_per_confirm` DECIMAL(10,2) NOT NULL DEFAULT 2.00,
  `bonus_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `set_by` VARCHAR(190) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_targets_emp_date` (`employee_id`, `target_date`),
  KEY `idx_targets_date` (`target_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. COMMISSION SETTINGS
CREATE TABLE IF NOT EXISTS `commission_settings` (
  `id` INT NOT NULL DEFAULT 1,
  `rate_per_confirm` DECIMAL(10,2) NOT NULL DEFAULT 2.00,
  `bonus_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. BANK CHEQUES
CREATE TABLE IF NOT EXISTS `bank_cheques` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` VARCHAR(30) NOT NULL DEFAULT 'Payment',
  `mode` VARCHAR(60) DEFAULT 'A/C Payee',
  `party` VARCHAR(190) NOT NULL,
  `party_id` BIGINT UNSIGNED DEFAULT NULL,
  `phone` VARCHAR(60) DEFAULT '',
  `bank` VARCHAR(190) NOT NULL,
  `branch` VARCHAR(190) DEFAULT '',
  `number` VARCHAR(120) NOT NULL,
  `account` VARCHAR(120) DEFAULT '',
  `amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `date` DATE NOT NULL,
  `issue_date` DATE DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
  `note` TEXT DEFAULT NULL,
  `created_by` VARCHAR(190) DEFAULT '',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bank_cheques_date` (`date`),
  KEY `idx_bank_cheques_status` (`status`),
  KEY `idx_bank_cheques_party_id` (`party_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. ACCOUNTS TRANSACTIONS (Cashbook & Income/Expense Ledger)
CREATE TABLE IF NOT EXISTS `accounts_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tx_date` DATE NOT NULL,
  `tx_type` VARCHAR(30) NOT NULL DEFAULT 'Expense',
  `category` VARCHAR(120) NOT NULL DEFAULT 'General',
  `account_head` VARCHAR(80) NOT NULL DEFAULT 'Cash',
  `to_account_head` VARCHAR(80) DEFAULT '',
  `party_name` VARCHAR(190) DEFAULT '',
  `party_id` BIGINT UNSIGNED DEFAULT NULL,
  `amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `reference_no` VARCHAR(120) DEFAULT '',
  `note` TEXT DEFAULT NULL,
  `created_by` VARCHAR(190) DEFAULT '',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_accounts_tx_date` (`tx_date`),
  KEY `idx_accounts_tx_type` (`tx_type`),
  KEY `idx_accounts_tx_head` (`account_head`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. ACCOUNT PARTIES (Suppliers / Vendors / Customers)
CREATE TABLE IF NOT EXISTS `account_parties` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(190) NOT NULL,
  `party_type` VARCHAR(60) NOT NULL DEFAULT 'Supplier',
  `phone` VARCHAR(60) DEFAULT '',
  `address` TEXT DEFAULT NULL,
  `opening_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `balance_type` VARCHAR(30) NOT NULL DEFAULT 'Payable',
  `note` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_account_parties_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. PARTY LEDGER ENTRIES
CREATE TABLE IF NOT EXISTS `party_ledger_entries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `party_id` BIGINT UNSIGNED NOT NULL,
  `party_name` VARCHAR(190) NOT NULL,
  `entry_date` DATE NOT NULL,
  `entry_type` VARCHAR(30) NOT NULL DEFAULT 'Bill',
  `payment_method` VARCHAR(60) DEFAULT 'Cash',
  `cheque_id` BIGINT UNSIGNED DEFAULT NULL,
  `amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `note` TEXT DEFAULT NULL,
  `created_by` VARCHAR(190) DEFAULT '',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_party_ledger_party` (`party_id`),
  KEY `idx_party_ledger_date` (`entry_date`),
  CONSTRAINT `fk_party_ledger_party` FOREIGN KEY (`party_id`) REFERENCES `account_parties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. PAYROLL RECORDS
CREATE TABLE IF NOT EXISTS `payroll_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pay_month` VARCHAR(10) NOT NULL,
  `employee_id` VARCHAR(64) NOT NULL,
  `employee_name` VARCHAR(190) NOT NULL,
  `employee_role` VARCHAR(80) DEFAULT '',
  `base_salary` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `cross_commission` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `confirm_commission` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `bonus` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `advance_deduction` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `late_deduction` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `net_payable` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Unpaid',
  `paid_amount` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `payment_method` VARCHAR(60) DEFAULT 'Cash',
  `paid_date` DATE DEFAULT NULL,
  `note` TEXT DEFAULT NULL,
  `updated_by` VARCHAR(190) DEFAULT '',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_payroll_month_emp` (`pay_month`, `employee_id`),
  KEY `idx_payroll_month` (`pay_month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. LEAVE REQUESTS
CREATE TABLE IF NOT EXISTS `leave_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `employee_id` VARCHAR(64) NOT NULL,
  `employee_name` VARCHAR(190) NOT NULL,
  `leave_type` VARCHAR(60) NOT NULL DEFAULT 'Casual',
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `days` INT NOT NULL DEFAULT 1,
  `reason` TEXT NOT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
  `reviewed_by` VARCHAR(190) DEFAULT '',
  `review_note` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leave_emp` (`employee_id`),
  KEY `idx_leave_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. EMPLOYEE TASKS
CREATE TABLE IF NOT EXISTS `employee_tasks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `assigned_to_id` VARCHAR(64) NOT NULL,
  `assigned_to_name` VARCHAR(190) NOT NULL,
  `assigned_by` VARCHAR(190) DEFAULT '',
  `priority` VARCHAR(30) NOT NULL DEFAULT 'Medium',
  `due_date` DATE DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
  `completed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tasks_assignee` (`assigned_to_id`),
  KEY `idx_tasks_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 18. AUDIT LOGS
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_name` VARCHAR(190) NOT NULL,
  `actor_role` VARCHAR(80) DEFAULT '',
  `module` VARCHAR(80) NOT NULL,
  `action` VARCHAR(40) NOT NULL,
  `summary` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_created` (`created_at`),
  KEY `idx_audit_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
