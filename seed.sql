USE pharmacy_portal_db;

INSERT INTO Users (userID, userName, contactInfo, userType) VALUES 
    (1, 'alice_moreno', 'alice.moreno@example.com', 'patient'), 
    (2, 'brian_chen', 'brian.chen@example.com', 'patient'), 
    (3, 'carla_diaz', 'carla.diaz@example.com', 'patient'), 
    (4, 'dev_patel', 'dev.patel@example.com', 'patient'), 
    (5, 'rx_evans', 'r.evans@example.com', 'pharmacist'), 
    (6, 'rx_kim', 's.kim@example.com', 'pharmacist');
INSERT INTO Medications (medicationID, medicationName, dosage, manufacturer, price) VALUES 
    (1, 'Amoxicillin', 500, 'Bluepeak Labs', .5), 
    (2, 'Lisinopril', 10, 'Hudson Generics', .25), 
    (3, 'Metformin', 500, 'Northwind Pharma', .2), 
    (4, 'Atorvastatin', 20, 'Bluepeak Labs', .4), 
    (5, 'Albuterol', .9, 'Hudson Generics', 25), 
    (6, 'Sertraline', 50, 'Northwind Pharma', .35);
INSERT INTO Prescriptions (prescriptionID, userID, medicationID, prescribedDate, 
                           dosageInstructions, quantity, refillCount) VALUES 
    (1, 1, 1, '2026-10-02', '1 capsule every 8 hours for 10 days', 30, 0), 
    (2, 2, 2, '2026-10-10', '1 tablet daily', 30, 3), 
    (3, 1, 6, '2026-10-20', '1 tablet daily', 30, 5), 
    (4, 3, 3, '2026-11-01', '1 tablet twice daily with meals', 60, 2), 
    (5, 4, 5, '2026-11-05', 'Inhale 2 times every 4-6 hours as needed', 2, 1), 
    (6, 2, 4, '2026-11-15', '1 tablet at bedtime', 30, 3);
INSERT INTO Inventory (inventoryID, medicationID, quantityAvailable, lastUpdated) VALUES 
    (1, 1, 500, '2026-11-20'), 
    (2, 2, 300, '2026-11-20'), 
    (3, 3, 8, '2026-11-20'), 
    (4, 4, 150, '2026-11-20'), 
    (5, 5, 3, '2026-11-20'), 
    (6, 6, 12, '2026-11-20');
INSERT INTO Sales (saleID, prescriptionID, saleDate, quantitySold, saleAmount) VALUES 
    (1, 1, '2026-10-02', 30, 15.00), 
    (2, 2, '2026-10-10', 30, 7.50), 
    (3, 3, '2026-10-21', 30, 10.50), 
    (4, 2, '2026-11-09', 30, 7.50), 
    (5, 5, '2026-11-05', 1, 25.00), 
    (6, 6, '2026-11-15', 30, 12.00);