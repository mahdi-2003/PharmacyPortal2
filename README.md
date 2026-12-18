# Pharmacy Portal 2.0 — CIS 344 Final Project

A local classroom prototype for managing fictional patients, pharmacists, medications, prescriptions, inventory and sales. Never enter real patient data, publish local database passwords, or deploy this prototype to the internet.

## Development environment

- macOS / XAMPP 8.2.4-0
- PHP 8.2.4, Apache 2.4.56
- MariaDB 10.4.28, phpMyAdmin 5.2.1
- Apache port 80; database port 3306; database `pharmacy_portal_db`.

The setup versions above were displayed in the student's local phpMyAdmin installation. The database was created manually in phpMyAdmin. The original stand-alone MySQL service was stopped temporarily to avoid a port conflict. XAMPP's own MariaDB service was started. A MariaDB system table upgrade was needed before the routines could be created.

## Install and run

1. Extract the folder `PharmacyPortal2` into XAMPP's document root. On Mac the location is `/Applications/XAMPP/xamppfiles/htdocs/PharmacyPortal2`. On Windows use `C:\xampp\htdocs\PharmacyPortal2`.
2. In XAMPP Manager start Apache and MySQL.
3. On a **new** installation, open http://localhost/phpmyadmin/ and import the following scripts in order: `schema.sql`, `seed.sql`, `views_triggers.sql`, `procedures.sql`. They select `pharmacy_portal_db` themselves. Do not re-import these creation/seed scripts if the database objects and rows have already been created.
4. The application reads optional environment variables `PHARMACY_DB_HOST`, `PHARMACY_DB_PORT`, `PHARMACY_DB_NAME`, `PHARMACY_DB_USER`, and `PHARMACY_DB_PASSWORD`. Defaults are localhost, 3306, pharmacy_portal_db, root and an empty password for a local XAMPP classroom installation only. Use actual local settings if different and do not commit passwords. If a different socket causes a connection problem, use host 127.0.0.1 and the configured port.
5. Open http://localhost/PharmacyPortal2/index.php. Navigate to each page.
6. Follow `TEST_PLAN.md`; record actual results and take screenshots. Prepare the required final PDF report before submitting the public GitHub repository URL.

## Main files

- `index.php`: entry point.
- `PharmacyDatabase.php`: connection, prepared SQL statements, required six completed methods.
- `PharmacyServer.php`: routes, POST and GET validation, session-based success messages, error handling.
- `templates/`: the original eight templates, shared layout and rendering helpers, and error template.
- `style.css`: simple interface styling.
- Four SQL setup scripts and TEST_PLAN.md.

## Database design

| Table | Key | Relationship and constraints |
| --- | --- | --- |
| Users | userId | Unique userName, patient/pharmacist ENUM |
| Medications | medicationId | Positive unitPrice |
| Prescriptions | prescriptionId | userId and medicationId foreign keys; positive quantity, nonnegative refills |
| Inventory | inventoryId | medicationId foreign key and unique; nonnegative quantity |
| Sales | saleId | prescriptionId foreign key; positive quantitySold, nonnegative saleAmount |

```mermaid
erDiagram
    Users ||--o{ Prescriptions : has
    Medications ||--o{ Prescriptions : prescribed_in
    Medications ||--o| Inventory : has
    Prescriptions ||--o{ Sales : produces
```

All five tables use InnoDB. Only fictional sample data are in the seed script. The three seeded sales are historical; the seeded stock amounts already reflect them.

## SQL objects

**ProcessSale(p_prescriptionId, p_quantitySold)** verifies a positive quantity, a valid prescription, and sufficient stock. It locks the relevant rows with FOR UPDATE, calculates saleAmount as quantitySold times the medication's unitPrice, inserts one sale and decrements stock once, in a transaction. COMMIT on success; ROLLBACK and RESIGNAL on failure. Stock changes on sales, not prescription creation. Example: two units of ExampleMed A at 5.25 results in 10.50.

**AddOrUpdateUser(p_userId, p_userName, p_contactInfo, p_userType)** inserts when the ID is NULL or 0 and otherwise updates an existing ID. It rejects invalid roles, blank usernames and duplicate usernames using the unique key and error handler. Example: `CALL AddOrUpdateUser(NULL, 'patient_casey', 'casey@example.test', 'patient');` Run once or use a fresh unique username.

**MedicationInventoryView** joins medications with inventory. **PatientPrescriptionSummaryView** joins patients, medications and prescriptions. **PreventNegativeInventory** rejects inventory updates below zero; the CHECK constraint also rejects negative inserts.

## PHP methods

- addPrescription: validates the patient username, positive quantity, medication existence and instruction length, uses a prepared INSERT and returns the new ID.
- addUser: validates username, contact length and role, uses prepared INSERT and converts duplicate-key errors into a friendly message.
- medicationInventory: queries MedicationInventoryView and returns associative rows.
- getPatientPrescriptionHistory: verifies patient ID, joins users, prescriptions and medications, returns that patient's records newest first.
- getLowStockMedications: joins medications and inventory, filters stock at or below a nonnegative threshold.
- processSale: validates both IDs/quantity and calls the transactional stored procedure using a prepared statement; displays only expected, safe error messages.

The eight original routes and templates are available. User-controlled HTML output is escaped. POST forms use a session token. Unexpected errors are logged on the server, never shown as raw SQL errors.

## Troubleshooting

If MariaDB cannot start because port 3306 is occupied, identify the service before stopping it. Do not delete database files. If a local XAMPP error reports error 1558 for mysql.proc, back up the database, use XAMPP's mysql_upgrade utility, then restart MySQL. If the page cannot connect, verify the database name, port, credentials and XAMPP status. The project is for local development only.
