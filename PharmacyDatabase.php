<?php
/**
 * CIS 344 — Pharmacy Portal 2.0
 * Database access layer. Database methods for the classroom demo.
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
        $sql = 'SELECT p.prescriptionId, p.userId, p.medicationId,
                       m.medicationName, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationId = p.medicationId
                ORDER BY p.prescribedDate DESC';
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** WORKING EXAMPLE: look up a patient safely using a prepared statement. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userId, userName, contactInfo, userType
             FROM Users WHERE userName = ? AND userType = 'patient'"
        );
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** Validate patient and medication, then create a prescription. */
    public function addPrescription(
        string $patientUserName,
        int $medicationId,
        string $dosageInstructions,
        int $quantity
    ): int {
        $patientUserName = trim($patientUserName);
        $dosageInstructions = trim($dosageInstructions);
        if ($patientUserName === '' || mb_strlen($patientUserName) > 45
            || $medicationId < 1 || $quantity < 1 || mb_strlen($dosageInstructions) > 200) {
            throw new InvalidArgumentException('Provide a valid patient, medication, quantity and instructions.');
        }
        $patient = $this->findPatientByUsername($patientUserName);
        if ($patient === null) {
            throw new DomainException('Patient username not found.');
        }
        $stmt = $this->connection->prepare('SELECT medicationId FROM Medications WHERE medicationId = ?');
        $stmt->bind_param('i', $medicationId);
        $stmt->execute();
        $medication = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$medication) {
            throw new DomainException('Medication ID not found.');
        }
        $patientId = (int) $patient['userId'];
        $stmt = $this->connection->prepare(
            'INSERT INTO Prescriptions (userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount)
             VALUES (?, ?, NOW(), ?, ?, 0)'
        );
        $stmt->bind_param('iisi', $patientId, $medicationId, $dosageInstructions, $quantity);
        $stmt->execute();
        $newId = (int) $stmt->insert_id;
        $stmt->close();
        return $newId;
    }

    /** Validate and safely create a user; the unique key protects against duplicates. */
    public function addUser(string $userName, string $contactInfo, string $userType): int
    {
        $userName = trim($userName);
        $contactInfo = trim($contactInfo);
        if ($userName === '' || mb_strlen($userName) > 45 || mb_strlen($contactInfo) > 200) {
            throw new InvalidArgumentException('Username must be 1–45 characters and contact at most 200.');
        }
        if (!in_array($userType, ['patient', 'pharmacist'], true)) {
            throw new InvalidArgumentException('Select a valid user type.');
        }
        $stmt = $this->connection->prepare(
            'INSERT INTO Users (userName, contactInfo, userType) VALUES (?, ?, ?)'
        );
        $stmt->bind_param('sss', $userName, $contactInfo, $userType);
        try {
            $stmt->execute();
            return (int) $stmt->insert_id;
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() === 1062) {
                throw new DomainException('Username already exists.');
            }
            throw $error;
        } finally {
            $stmt->close();
        }
    }

    /** Retrieve the required view as associative rows. */
    public function medicationInventory(): array
    {
        return $this->connection->query(
            'SELECT medicationId, medicationName, dosage, manufacturer, quantityAvailable
             FROM MedicationInventoryView ORDER BY medicationId'
        )->fetch_all(MYSQLI_ASSOC);
    }

    /** Return one real patient's prescriptions, newest first. */
    public function getPatientPrescriptionHistory(int $patientId): array
    {
        if ($patientId < 1) {
            throw new InvalidArgumentException('Enter a positive patient ID.');
        }
        $check = $this->connection->prepare(
            "SELECT userId FROM Users WHERE userId = ? AND userType = 'patient'"
        );
        $check->bind_param('i', $patientId);
        $check->execute();
        $patient = $check->get_result()->fetch_assoc();
        $check->close();
        if (!$patient) {
            throw new DomainException('Patient ID not found.');
        }
        $stmt = $this->connection->prepare(
            "SELECT p.prescriptionId, p.userId, u.userName, p.medicationId, m.medicationName,
                    p.prescribedDate, p.dosageInstructions, p.quantity, p.refillCount
             FROM Prescriptions p
             JOIN Users u ON p.userId = u.userId
             JOIN Medications m ON p.medicationId = m.medicationId
             WHERE u.userType = 'patient' AND p.userId = ?
             ORDER BY p.prescribedDate DESC, p.prescriptionId DESC"
        );
        $stmt->bind_param('i', $patientId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Stock at or below the chosen threshold. */
    public function getLowStockMedications(int $threshold): array
    {
        if ($threshold < 0) {
            throw new InvalidArgumentException('Threshold must be nonnegative.');
        }
        $stmt = $this->connection->prepare(
            'SELECT m.medicationId, m.medicationName, m.dosage, m.manufacturer, i.quantityAvailable
             FROM Medications m JOIN Inventory i ON m.medicationId = i.medicationId
             WHERE i.quantityAvailable <= ? ORDER BY i.quantityAvailable, m.medicationId'
        );
        $stmt->bind_param('i', $threshold);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** The procedure owns the transaction and stock update. */
    public function processSale(int $prescriptionId, int $quantitySold): void
    {
        if ($prescriptionId < 1 || $quantitySold < 1) {
            throw new InvalidArgumentException('Prescription ID and sale quantity must be positive.');
        }
        $stmt = $this->connection->prepare('CALL ProcessSale(?, ?)');
        $stmt->bind_param('ii', $prescriptionId, $quantitySold);
        try {
            $stmt->execute();
            while ($stmt->more_results() && $stmt->next_result()) {
                $result = $stmt->get_result();
                if ($result instanceof mysqli_result) {
                    $result->free();
                }
            }
        } catch (mysqli_sql_exception $error) {
            if ((int) $error->getCode() === 1644) {
                $allowed = ['Invalid sale quantity', 'Prescription not found', 'Insufficient inventory'];
                if (in_array($error->getMessage(), $allowed, true)) {
                    throw new DomainException($error->getMessage());
                }
                throw new DomainException('Sale rejected. No changes were saved.');
            }
            throw $error;
        } finally {
            $stmt->close();
        }
    }
}
