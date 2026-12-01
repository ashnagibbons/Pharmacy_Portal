# Pharmacy Portal 2.0 — CIS 344 Final Project (Fall 2026)

A PHP and MySQL/MariaDB pharmacy portal that manages patients, pharmacists, medications, prescriptions, inventory, and sales. It is a classroom prototype and uses **fictional data only**.

**Author:** _Ashna Gibbons_ — Lehman College, CIS 344, Prof. Yanilda Peralta Ramos

## Environment

| Component | Version |
| --- | --- |
| XAMPP (macOS) | _[e.g. 8.2.4, check the XAMPP manager's Welcome tab]_ |
| Apache | Bundled with XAMPP, port **80** (default) |
| PHP | _[e.g. 8.2.4, check at http://localhost/dashboard/phpinfo.php]_ |
| Database | MariaDB **10.4.28**, port **3306** (default) |
| phpMyAdmin | Bundled with XAMPP |

No non-default ports are used.

## Project files

```text
PharmacyPortal2/
├── index.php              Entry point (loads the controller)
├── PharmacyDatabase.php   Database layer (mysqli, prepared statements)
├── PharmacyServer.php     Controller / router (?action=...)
├── schema.sql             Creates the 5 tables, keys, and constraints
├── seed.sql               Fictional sample data (6 rows per table)
├── objects.sql            Stored procedures, views, and trigger
├── README.md
└── templates/             8 PHP page templates
```

## Setup and run

1. Copy the `PharmacyPortal2` folder into XAMPP's web root:
   - macOS: `/Applications/XAMPP/xamppfiles/htdocs/PharmacyPortal2`
   - Windows: `C:\xampp\htdocs\PharmacyPortal2`
2. Open the XAMPP control panel and start **Apache** and **MySQL**.
3. Go to http://localhost/phpmyadmin/ and run the SQL scripts **in this order** (Import tab or SQL tab):
   1. `schema.sql`: creates `pharmacy_portal_db` and the tables
   2. `seed.sql`: inserts the sample data
   3. `objects.sql`: creates the procedures, views, and trigger

   If `schema.sql` is run again later, rerun `seed.sql` and `objects.sql` afterwards, because dropping the tables also removes the trigger.
4. Database connection: `PharmacyDatabase.php` reads the environment variables `PHARMACY_DB_HOST`, `PHARMACY_DB_PORT`, `PHARMACY_DB_NAME`, `PHARMACY_DB_USER`, and `PHARMACY_DB_PASSWORD`. If they are not set, it uses the XAMPP defaults (`localhost`, `3306`, `pharmacy_portal_db`, `root`, blank password). **No real credentials are stored in this repository.**
5. Open http://localhost/PharmacyPortal2/ in a browser.

## Features

| Page | URL action | Description |
| --- | --- | --- |
| Add User | `addUser` | Creates a patient or pharmacist; rejects blank or duplicate usernames |
| Add Prescription | `addPrescription` | Adds a prescription for an existing patient and medication |
| View Prescriptions | `viewPrescription` | Lists all prescriptions (JOIN with Medications) |
| Patient History | `patientHistory` | One patient's prescriptions, newest first |
| Inventory | `viewInventory` | Reads `MedicationInventoryView` |
| Low Stock | `lowStock` | Medications at or below a chosen threshold |
| Process Sale | `processSale` | Calls the `PROCESSSALE` stored procedure |

## Database objects

- **PROCESSSALE(prescriptionID, quantitySold)**: in a single transaction, checks that the prescription exists, the quantity is positive, and enough stock is available, then inserts a Sales row and reduces inventory once. On any failure all changes are rolled back and a clear error message is returned.
- **ADDORUPDATEUSER(userID, userName, contactInfo, userType)**: inserts a new user when `userID` is `NULL`, or updates the existing user with that ID. Validates the user type (`patient`/`pharmacist`), checks that the username is unique, and requires contact info for pharmacists.
- **MedicationInventoryView**: medicationID, medicationName, dosage, manufacturer, quantityAvailable.
- **PatientPrescriptionSummaryView**: patient userName, medicationName, prescribedDate, quantity, refillCount.
- **trg_stock_not_negative**: a BEFORE UPDATE trigger on Inventory that rejects any update that would make `quantityAvailable` negative.

**Pricing:** each medication has a per-unit `price` column, and `saleAmount = quantitySold × price`. Inventory is reduced only when a sale is processed, not when a prescription is created.

## Sample data and demo inputs

All names and contact details are fictional (`@example.com`).

- Successful sale: Process Sale, prescription **1**, quantity **10**. Amoxicillin stock drops from 500 to 490.
- Failed sale (insufficient stock): prescription **4**, quantity **20**. Metformin has only 8 in stock, and neither Sales nor Inventory changes.
- Low stock: a threshold of **10** returns Metformin (8) and Albuterol (3).
- Patient history: patient IDs **1** and **2** each have multiple prescriptions.
- Duplicate username: add the user `alice_moreno`.

## Troubleshooting

- **`#1558 Column count of mysql.proc is wrong`** when creating procedures: the system tables are from an older MariaDB version. Run `sudo /Applications/XAMPP/xamppfiles/bin/mysql_upgrade -u root`, restart MySQL, then rerun `objects.sql`.
- **"Table ... doesn't exist"**: run the three SQL scripts in the order shown above.
- **404 Not Found**: check that the folder name in `htdocs` matches the URL.
- **"Unable to complete the request"**: check the Apache/PHP error log in XAMPP's `logs` folder.

## Report

The PDF report (ER diagram, schema and constraints, method explanations, SQL objects, screenshots, test cases, and conclusions) is in this repository as _CIS344Final Project Report.pdf_.
