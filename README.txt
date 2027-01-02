MEDISTOCK PHARMACY MANAGEMENT SYSTEM
====================================

Technology
- PHP 8+
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- PDO database access

INSTALLATION ON XAMPP (WINDOWS)
1. Install/start XAMPP.
2. Copy the extracted PharmacyManagementSystem folder into:
   C:\xampp\htdocs\PharmacyManagementSystem
3. Start Apache and MySQL in the XAMPP Control Panel.
4. Open app/config.php and update database username/password if yours differ.
   Default XAMPP settings: host 127.0.0.1, database pharmacy_management,
   username root, blank password.
5. Visit:
   http://localhost/PharmacyManagementSystem/public/
6. The application creates the database tables and sample data on first run.

DEMO ACCOUNTS
Administrator: admin@medistock.test / Admin@123
Pharmacist: pharmacist@medistock.test / Demo@123

FEATURES
- Dashboard with daily/monthly sales, gross profit estimate, stock value/alerts.
- Medicine catalogue, categories, suppliers, SKU, prices, quantity, expiry.
- Stock restocking with supplier, received quantity, unit cost, expiry date, automatic stock update and purchase history.
- Point of sale with multi-item cart, discount, payment method and stock deduction.
- Prevents sale of expired medicines and overselling stock.
- Customer register.
- Expense tracking.
- Date-filtered sales and profit reports; print-friendly output.
- Expiry tracking dashboard for expired stock and products expiring within 90 days.
- Stronger checkout validation, duplicate-line stock aggregation and safer login session handling.
- Printable sales receipts.
- Audit log foundation.
- Responsive dark interface with light mode toggle and chart.

IMPORTANT LIMITATIONS
This is a development/demo project, not a production pharmacy dispensing or accounting
platform. Live MySQL/browser testing is required after installation. It does not yet
integrate M-Pesa, eTIMS, insurer APIs, barcode hardware, prescription verification,
controlled-drug registers, batch-level stock costing, formal purchase-order approvals, or
role-level permissions on every action. Validate medicine handling and all legal,
professional and privacy requirements before operational use. Never rely on demo data
for real dispensing decisions. Change demo passwords and secure the installation. The login form no longer pre-fills demo credentials; use admin@medistock.test / Admin@123 and pharmacist@medistock.test / Demo@123 only on a fresh demo database, then change these passwords before use.

DATABASE
Database: pharmacy_management
Tables are created automatically by app/config.php and init_db().
A reference schema.sql is in database/.

UPDATE NOTES
- Roles: Cashier = dashboard, sales, customers. Pharmacist = also medicines, purchases, suppliers, expiry. Admin = everything. Edit can() in app/functions.php to change.
- After 5 wrong passwords an account locks for 15 minutes.
- Database columns are added automatically on first load. Back up your database before upgrading.
- One expiry date is kept per medicine (the earliest). Full batch tracking is not yet included.

VERSION 3
- Batches: earliest expiry sells first. Existing stock becomes one batch called OPENING. Correct batches under Medicines > Edit.
- Void/refund: request on the receipt; an Admin approves. Whole sale only. Refund the money by hand.
- Backups: one per day on first use, in /backups (last 30 kept). Copy them off this computer. For a schedule, run: C:\xampp\php\php.exe backup.php
- Barcode: put the barcode in the SKU field; use a USB scanner in the Scan box.
- Prescriptions: tick "Prescription only" on each such medicine (none are ticked by default).
- M-Pesa: fill app/integrations.php (needs PHP curl). Untested against Safaricom.
- eTIMS: NOT included.

VERSION 5
- Cash-up (Cash only), Customer Credit (set a limit per customer first; default 0), Stock Take, Reorder List, Slow Stock.
- Partial returns: Admin only, on the receipt. Refunds come from the original cashier's drawer in cash-up.
- A return changes the original sale's figures; a credit sale counts as revenue on the day of sale.
