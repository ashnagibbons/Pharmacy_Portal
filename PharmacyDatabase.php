<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (STUDENT STARTER)
 * Database access layer. Complete the marked TODO methods.
 * Expected tables: Users, Medications, Prescriptions, Inventory, Sales.
 * Expected view: MedicationInventoryView.
 * Uses the schema from the project handout; no real patient information.
 */
class PharmacyDatabase
{
    private mysqli $connection;

    public function __construct()
    {
        // Set these environment variables, or replace the defaults locally.
        // Never commit real credentials to a public repository.
        $host = getenv('PHARMACY_DB_HOST') ?: 'localhost';
        $port = (int) (getenv('PHARMACY_DB_PORT') ?: 3306);
        $name = getenv('PHARMACY_DB_NAME') ?: 'pharmacy_portal_db';
        $user = getenv('PHARMACY_DB_USER') ?: 'root';
        $password = getenv('PHARMACY_DB_PASSWORD') ?: '';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host, $user, $password, $name, $port);
        $this->connection->set_charset('utf8mb4');
    }

    /** WORKING EXAMPLE: retrieve prescriptions and medication names with a JOIN. */
    public function getAllPrescriptions(): array
    {
        $sql = 'SELECT p.prescriptionID, p.userID, p.medicationID,
                       m.medicationName, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationID = p.medicationID
                ORDER BY p.prescribedDate DESC';
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** WORKING EXAMPLE: look up a patient safely using a prepared statement. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userID, userName, contactInfo, userType
             FROM Users WHERE userName = ? AND userType = 'patient'"
        );
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** STUDENT TASK 1: complete prescription creation. */
    public function addPrescription(
        string $patientUserName,
        int $medicationId,
        string $dosageInstructions,
        int $quantity,
        int $refillCount = 0
    ): int {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be positive.');
        }
        if ($medicationId < 1){
            throw new InvalidArgumentException('MedicationID must be positive.');
        }

        if ($refillCount < 0){
            throw new InvalidArgumentException('Refill count must be 0 or greater.');
        }

        $patient = $this->findPatientByUsername($patientUserName);
        if ($patient === null){
            throw new InvalidArgumentException('Patient not found.');
        }
        $userID = (int) $patient['userID'];

        $stmt = $this->connection->prepare('SELECT 1 FROM Medications WHERE medicationID = ?');
        $stmt->bind_param('i', $medicationId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row === null){
            throw new InvalidArgumentException('Medication not found.');
        }

        $stmt = $this->connection->prepare(
            'INSERT INTO Prescriptions (userID, medicationID, prescribedDate, dosageInstructions, quantity, refillCount)
            VALUES (?, ?, CURRENT_DATE, ?, ?, ?)'
        );
        $stmt->bind_param('iisii', $userID, $medicationId, $dosageInstructions, $quantity, $refillCount);
        $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();
        return $newId;
    }

    /** STUDENT TASK 2: add a user, validating the user type and duplicates. */
    public function addUser(string $userName, string $contactInfo, string $userType): int
    {
        $userName = trim($userName);
        if ($userName === ''){
            throw new InvalidArgumentException('Username is blank.');
        }
        if (!in_array($userType, ['patient', 'pharmacist'], true)){
            throw new InvalidArgumentException('User type must be patient or pharmacist.');
        }

        try{
            $stmt = $this->connection->prepare('INSERT INTO Users (userName, contactInfo, userType) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $userName, $contactInfo, $userType);
            $stmt->execute();
            $newId = $stmt->insert_id;
            $stmt->close();
            return $newId;
        }
        catch (mysqli_sql_exception $e){
            if ($e->getCode()===1062){
                throw new InvalidArgumentException('Username already exists.');
            }
            throw $e;
        }
    }

    /** STUDENT TASK 3: query the required database view. */
    public function medicationInventory(): array
    {
        $result = $this->connection->query('SELECT * FROM MedicationInventoryView');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** STUDENT TASK 4: patient-specific prescription history using JOINs. */
    public function getPatientPrescriptionHistory(int $patientId): array
    {
        $stmt = $this->connection->prepare('
        SELECT p.prescriptionID, m.medicationName, m.dosage, p.prescribedDate,
               p.dosageInstructions, p.quantity, p.refillCount
        FROM Prescriptions p
        JOIN Medications m ON m.medicationID = p.medicationID
        WHERE p.userID = ?
        ORDER BY prescribedDate DESC, p.prescriptionID DESC');
        
        $stmt->bind_param('i', $patientId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** STUDENT TASK 5: low-stock report with a configurable threshold. */
    public function getLowStockMedications(int $threshold): array
    {
        if ($threshold < 0){
            throw new InvalidArgumentException('Threshold cannot be less than 0.');
        }
        $stmt = $this->connection->prepare('
        SELECT m.medicationID, m.medicationName, m.dosage, m.manufacturer, i.quantityAvailable
        FROM Medications m
        JOIN Inventory i ON i.medicationID = m.medicationID
        WHERE i.quantityAvailable <= ?
        ORDER BY i.quantityAvailable ASC');
        $stmt->bind_param('i', $threshold);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    
    }

    /** STUDENT TASK 6: call a transactional MySQL ProcessSale procedure. */
    public function processSale(int $prescriptionId, int $quantitySold): void
    {
        // TODO: validate both ints are >= 1, throw InvalidArgumentException otherwise
        if ($prescriptionId < 1){
            throw new InvalidArgumentException('Prescription ID invalid.');
        }
        if ($quantitySold < 1){
            throw new InvalidArgumentException('Quantity sold invalid.');
        }

        try {
            $stmt = $this->connection->prepare('CALL PROCESSSALE(?, ?)');
            $stmt->bind_param('ii', $prescriptionId, $quantitySold);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1644) {
                throw new RuntimeException($e->getMessage());
            }
            throw new RuntimeException('The sale could not be processed.');   // hide other DB details
        }
    }
}
