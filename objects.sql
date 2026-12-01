USE pharmacy_portal_db;

DROP VIEW IF EXISTS MedicationInventoryView;
DROP VIEW IF EXISTS PatientPrescriptionSummaryView;
DROP TRIGGER IF EXISTS trg_stock_not_negative;
DROP PROCEDURE IF EXISTS PROCESSSALE;
DROP PROCEDURE IF EXISTS ADDORUPDATEUSER;

DELIMITER $$
CREATE PROCEDURE PROCESSSALE(
    IN p_prescriptionID int,
    IN p_quantitySold int
)
BEGIN

    DECLARE v_medicationID INT DEFAULT NULL;
    
    DECLARE v_medicationPrice DECIMAL(10,2) DEFAULT NULL;

    DECLARE v_quantityAvailable INT DEFAULT NULL;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
        BEGIN 
            ROLLBACK;
            RESIGNAL;
        END;


    IF p_quantitySold IS NULL OR p_quantitySold <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Quantity sold must be positive.';
    END IF;


    SELECT Prescriptions.medicationID INTO v_medicationID 
    FROM Prescriptions WHERE Prescriptions.prescriptionID = p_prescriptionID;

    IF v_medicationID IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Prescription not found.';
    END IF;

    SELECT Medications.price INTO v_medicationPrice
    FROM Medications WHERE Medications.medicationID = v_medicationID;
    
    START TRANSACTION;

    SELECT Inventory.quantityAvailable INTO v_quantityAvailable
    FROM Inventory WHERE medicationID = v_medicationID
    FOR UPDATE;

    IF v_quantityAvailable IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No inventory record for this medication.';
    END IF;
    
    IF v_quantityAvailable < p_quantitySold THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient inventory.';
    END IF;

    INSERT INTO Sales (prescriptionID, saleDate, quantitySold, saleAmount) VALUES
            (p_prescriptionID, CURRENT_DATE, p_quantitySold, p_quantitySold * v_medicationPrice);
    UPDATE Inventory SET quantityAvailable = quantityAvailable - p_quantitySold, lastUpdated = NOW()
        WHERE medicationID = v_medicationID;
    
    COMMIT;

END$$
DELIMITER ;



DELIMITER $$
CREATE PROCEDURE ADDORUPDATEUSER(
    IN p_userID INT,
    IN p_userName VARCHAR(100),
    IN p_contactInfo VARCHAR(200),
    IN p_userType VARCHAR(20)
)
BEGIN

    IF p_userName IS NULL OR TRIM(p_userName) = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No userName entered.';
    END IF;

    IF p_userType IS NULL OR p_userType NOT IN ('patient', 'pharmacist') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid user type entered. Must be patient or pharmacist.';
    END IF;

    IF p_userType = 'pharmacist' AND (p_contactInfo IS NULL OR TRIM(p_contactInfo) = '') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No contact info for a pharmacist entered. Pharmacists must have contact info.';
    END IF;

    IF EXISTS (SELECT 1 FROM Users
           WHERE userName = p_userName
             AND (p_userID IS NULL OR userID <> p_userID)) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Username already taken.';
    END IF;

    IF p_userID IS NULL THEN
        INSERT INTO Users (userName, contactInfo, userType)
        VALUES (p_userName, p_contactInfo, p_userType);
    ELSEIF EXISTS (SELECT 1 FROM Users WHERE userID = p_userID) THEN
        UPDATE Users
        SET userName = p_userName, contactInfo = p_contactInfo, userType = p_userType
        WHERE userID = p_userID;
    ELSE
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'User not found.';
    END IF;

END$$
DELIMITER ;

CREATE VIEW MedicationInventoryView AS
SELECT Medications.medicationID, Medications.medicationName, Medications.dosage, Medications.manufacturer, Inventory.quantityAvailable
FROM Medications
INNER JOIN Inventory ON Inventory.medicationID = Medications.medicationID;

CREATE VIEW PatientPrescriptionSummaryView AS
SELECT Users.userName, Medications.medicationName, Prescriptions.prescribedDate, Prescriptions.quantity, Prescriptions.refillCount
FROM Prescriptions
JOIN Users ON Users.userID = Prescriptions.userID
JOIN Medications ON Medications.medicationID = Prescriptions.medicationID;

DELIMITER $$
CREATE TRIGGER trg_stock_not_negative
BEFORE UPDATE ON Inventory
FOR EACH ROW
BEGIN
    IF New.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Cannot have negative inventory';
    END IF;
END$$
DELIMITER ;
