# Jannat Fashion Live — Ultimate ERP, Sales CRM & Accounts Suite

A modern, lightweight, and mobile-responsive **Business ERP, Sales CRM & Accounts Suite** built for e-commerce and telesales operations. Powered by a fast single-page frontend (**HTML5 / CSS3 / Vanilla JS**) and a secure **PHP PDO + MySQL** backend designed for effortless **cPanel** deployment.

---

## Key Features

### Sales, Confirm & Cross-Sell Priority
- **Confirm & Cross-Sell Spotlight:** Executive summary cards highlighting Confirmed Orders, Cross-Sell totals, Cross-to-Confirm Ratio (%), and Dual Commission (`Cross + Confirm`).
- **Auto-Paginated Live Leaderboard:** Accurately ranks top performers across 10,000+ records with Today / 7 Days / Monthly filters and Return exclusion toggle.
- **Cross-Sell Command Hub:** Fast progressive rendering, segmented status filters (`In Courier`, `Delivered`, `Return`), employee breakdown strip, slab-based commission calculation, and inline status updates.
- **Daily Targets & Dual Commission:** Set per-employee daily Confirm targets, custom rates, bonuses, and automated slab-based Cross-Sell commission reports.

### Finance, Banking & Accounts
- **Bank Cheque Manager & Calendar:** Track Payment/Receive cheques, due date reminders, interactive monthly calendar markers, and status management (`Pending`, `Cleared`, `Bounced`, `Cancelled`).
- **Cashbook & Multi-Account Ledger:** Track `Income`, `Expense`, and `Transfer` transactions across `Cash`, `Bank`, `bKash`, `Nagad`, and `Rocket`.
- **Party / Supplier Due Tracker:** Manage suppliers, vendors, and customers with automatic opening balance + bills vs. payments ledger.
- **Auto Payroll & Printable Payslips:** One-click monthly salary sheet combining Basic Salary + Cross Commission + Confirm Commission + Bonus − Deductions, with printable payslips and Cashbook sync.
- **P&L Analytics:** Interactive Chart.js revenue vs. expense trends and category breakdowns.

### HR, Team Operations & Governance
- **Granular User Access Control:** Per-user module visibility and Edit/Delete permission toggles with one-click role presets (`Manager`, `Cross & Confirm Lead`, `Accountant`, `Courier Staff`, `Employee`).
- **Full Manager Edit & Delete:** Clean modal editors and delete controls across orders, cross-sells, attendance, leave requests, tasks, courier dispatches, expenses, assets, notices, accounts, and audit logs.
- **Smart Attendance & Leave Management:** Check-in/out with call-number logging, late detection, lunch break duration tracking, and leave approval workflow.
- **Courier Dispatch, Tasks, Expenses, Assets & Notices:** Complete day-to-day office management in one dashboard.
- **Activity / Audit Log:** Automatic audit trail for operational accountability.
- **Modern UI/UX:** Compact short-form layout, Light & Dark modes, Excel (`.xlsx`) & Print/PDF exports, and responsive mobile bottom navigation.

---

## Tech Stack
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, [Chart.js](https://www.chartjs.org/), [SheetJS (XLSX)](https://sheetjs.com/), Font Awesome
- **Backend:** PHP 7.4+ / 8.x (PDO Prepared Statements, HttpOnly Session Auth, Whitelisted Schema)
- **Database:** MySQL / MariaDB (18-table InnoDB schema with `utf8mb4`)

---

## Quick Setup (cPanel / LAMP)

1. **Create MySQL Database & User**
   - In cPanel → **Manage MySQL Databases**, create a database and user, and grant **ALL PRIVILEGES**.
2. **Import Schema**
   - Open cPanel → **phpMyAdmin**, select your database, and import [`mysql_schema.sql`](./mysql_schema.sql).
3. **Configure Database Credentials**
   - Copy `config.example.php` to `config.php` and update `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
4. **Upload Files**
   - Upload `index.html`, `cpanel-db-shim.js`, `api.php`, `config.php`, and `.htaccess` to your domain or subdomain document root.
5. **Create Your First Manager Account**
   - Insert an initial manager row into the `users` table via phpMyAdmin (e.g., `role = 'manager'`), then sign in via your domain!
6. **Health Check**
   - Visit `https://yourdomain.com/api.php?action=ping` — it should return `{"ok":true,"database":"...","users":...}`.

---

## Security Notes
- `.htaccess` blocks direct web access to `config.php`, `.sql`, `.json`, `.log`, and `.bak` files.
- All database queries use strict table/column whitelisting and PDO prepared statements.
- Never commit your real `config.php` or production SQL dumps to GitHub (already excluded in `.gitignore`).
