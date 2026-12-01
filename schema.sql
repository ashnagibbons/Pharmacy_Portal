CREATE DATABASE IF NOT EXISTS pharmacy_portal_db;
USE pharmacy_portal_db;

DROP TABLE IF EXISTS Sales;
DROP TABLE IF EXISTS Inventory;
DROP TABLE IF EXISTS Prescriptions;
DROP TABLE IF EXISTS Medications;
DROP TABLE IF EXISTS Users;

CREATE TABLE Users (userID int AUTO_INCREMENT PRIMARY KEY, 
					userName varchar(100) UNIQUE not null, 
                    contactInfo varchar(200), 
                    userType ENUM('patient', 'pharmacist') not null);
CREATE TABLE Medications (medicationID int AUTO_INCREMENT PRIMARY KEY not null,
						  medicationName varchar(100) not null,
                          dosage DECIMAL(10,2) not null,
                          manufacturer varchar(100),
                          price DECIMAL(10,2) not null);
CREATE TABLE Prescriptions (prescriptionID int AUTO_INCREMENT PRIMARY KEY, 
							userID int not null,
                            medicationID int not null, 
                            prescribedDate date not null,
                            dosageInstructions varchar(500),
                            quantity int not null CHECK (quantity > 0),
                            refillCount int,
                            FOREIGN KEY (userID) REFERENCES Users(userID),
                            FOREIGN KEY (medicationID) references Medications(medicationID));
CREATE TABLE Inventory (inventoryID int AUTO_INCREMENT primary key,
						medicationID int not null,
                        quantityAvailable int not null CHECK (quantityAvailable >= 0), 
                        lastUpdated datetime not null,
                        foreign key (medicationID) references Medications(medicationID));
CREATE TABLE Sales (saleID int AUTO_INCREMENT primary key,
					prescriptionID int not null,
                    saleDate date not null,
                    quantitySold int not null CHECK (quantitySold > 0),
                    saleAmount DECIMAL(10,2) not null,
                    foreign key (prescriptionID) references Prescriptions(prescriptionID));