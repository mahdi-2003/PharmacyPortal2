USE pharmacy_portal_db;
CREATE VIEW MedicationInventoryView AS
SELECT m.medicationId, m.medicationName, m.dosage, m.manufacturer, i.quantityAvailable
FROM Medications m JOIN Inventory i ON m.medicationId = i.medicationId;
CREATE VIEW PatientPrescriptionSummaryView AS
SELECT u.userName AS patientUsername, m.medicationName, p.prescribedDate, p.quantity, p.refillCount
FROM Prescriptions p JOIN Users u ON p.userId = u.userId
JOIN Medications m ON p.medicationId = m.medicationId
WHERE u.userType = 'patient';
DELIMITER $$
CREATE TRIGGER PreventNegativeInventory
BEFORE UPDATE ON Inventory FOR EACH ROW
BEGIN
    IF NEW.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Inventory cannot be negative';
    END IF;
END$$
DELIMITER ;
