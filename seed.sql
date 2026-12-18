USE pharmacy_portal_db;
-- Run once against a fresh schema; inventory reflects the three historical sales.
INSERT INTO Users (userName, contactInfo, userType) VALUES
('patient_alex', 'alex@example.test', 'patient'),
('patient_jordan', 'jordan@example.test', 'patient'),
('patient_taylor', 'taylor@example.test', 'patient'),
('pharmacist_sam', 'sam@example.test', 'pharmacist');
INSERT INTO Medications (medicationName, dosage, manufacturer, unitPrice) VALUES
('ExampleMed A', '10 mg', 'Demo Pharma', 5.25),
('ExampleMed B', '20 mg', 'Sample Pharma', 8.00),
('ExampleMed C', '50 mg', 'Demo Labs', 12.50);
INSERT INTO Prescriptions (userId, medicationId, dosageInstructions, quantity, refillCount) VALUES
(1, 1, 'Fictional demo instructions', 15, 2),
(2, 2, 'Fictional demo instructions', 20, 1),
(3, 3, 'Fictional demo instructions', 10, 0);
INSERT INTO Inventory (medicationId, quantityAvailable) VALUES (1, 98), (2, 17), (3, 8);
INSERT INTO Sales (prescriptionId, quantitySold, saleAmount) VALUES
(1, 2, 10.50), (2, 3, 24.00), (3, 2, 25.00);
