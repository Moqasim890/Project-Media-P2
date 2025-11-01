-- ========================================
-- Database Create Script voor Jamin Magazijn
-- ========================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS jamin_io_sd_2024a 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE jamin_io_sd_2024a;

-- ========================================
-- Drop tables if they exist (in correct order due to foreign keys)
-- ========================================
DROP TABLE IF EXISTS ProductPerAllergeen;
DROP TABLE IF EXISTS ProductPerLeverancier;
DROP TABLE IF EXISTS Product;
DROP TABLE IF EXISTS Leverancier;

-- ========================================
-- Create Leverancier Table
-- ========================================
CREATE TABLE Leverancier (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    Naam VARCHAR(60) NOT NULL,
    ContactPersoon VARCHAR(60) NOT NULL,
    LeverancierNummer VARCHAR(11) NOT NULL UNIQUE,
    Mobiel VARCHAR(11) NOT NULL,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- ========================================
-- Create Product Table
-- ========================================
CREATE TABLE Product (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    Naam VARCHAR(255) NOT NULL,
    Barcode VARCHAR(13) NOT NULL UNIQUE,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- ========================================
-- Create ProductPerLeverancier Table
-- ========================================
CREATE TABLE ProductPerLeverancier (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    LeverancierId INT NOT NULL,
    ProductId INT NOT NULL,
    DatumLevering DATE NOT NULL,
    Aantal INT NOT NULL,
    DatumEerstVolgendeLevering DATE NULL,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    
    -- Foreign Key Constraints
    FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id) ON DELETE CASCADE,
    FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE
);

-- ========================================
-- Create ProductPerAllergeen Table
-- ========================================
CREATE TABLE ProductPerAllergeen (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    ProductId INT NOT NULL,
    AllergeenId INT NOT NULL,
    IsActief BIT DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    
    -- Foreign Key Constraints
    FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE,
    FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id) ON DELETE CASCADE
);

-- ========================================
-- Insert Test Data - Leveranciers
-- ========================================
INSERT INTO Leverancier (Id, Naam, ContactPersoon, LeverancierNummer, Mobiel) VALUES
(1, 'Venco', 'Bert van Linge', 'L1029384719', '06-28493827'),
(2, 'Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734'),
(3, 'Haribo', 'Sven Stalman', 'L1029324748', '06-24383291'),
(4, 'Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823'),
(5, 'De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234');

-- ========================================
-- Insert Test Data - Products
-- ========================================
INSERT INTO Product (Id, Naam, Barcode) VALUES
(1, 'Mintnopjes', '8719587231278'),
(2, 'Schoolkrijt', '8719587326713'),
(3, 'Honingdrop', '8719587327836'),
(4, 'Zure Beren', '8719587321441'),
(5, 'Cola Flesjes', '8719587321237'),
(6, 'Turtles', '8719587322245'),
(7, 'Witte Muizen', '8719587328256'),
(8, 'Reuzen Slangen', '8719587325641'),
(9, 'Zoute Rijen', '8719587322739'),
(10, 'Winegums', '8719587327527'),
(11, 'Drop Munten', '8719587322345'),
(12, 'Kruis Drop', '8719587322265'),
(13, 'Zoute Ruitjes', '8719587323256');

-- ========================================
-- Insert Test Data - ProductPerLeverancier
-- ========================================
INSERT INTO ProductPerLeverancier (Id, LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering) VALUES
(1, 1, 1, '2024-10-09', 23, '2024-10-16'),
(2, 1, 1, '2024-10-18', 21, '2024-10-25'),
(3, 1, 2, '2024-10-09', 12, '2024-10-16'),
(4, 1, 3, '2024-10-10', 11, '2024-10-17'),
(5, 2, 4, '2024-10-14', 16, '2024-10-21'),
(6, 2, 4, '2024-10-21', 23, '2024-10-28'),
(7, 2, 5, '2024-10-14', 45, '2024-10-21'),
(8, 2, 6, '2024-10-14', 30, '2024-10-21'),
(9, 3, 7, '2024-10-12', 12, '2024-10-19'),
(10, 3, 7, '2024-10-19', 23, '2024-10-26'),
(11, 3, 8, '2024-10-10', 12, '2024-10-17'),
(12, 3, 9, '2024-10-11', 1, '2024-10-18'),
(13, 4, 10, '2024-10-16', 24, '2024-10-30'),
(14, 5, 11, '2024-10-10', 47, '2024-10-17'),
(15, 5, 11, '2024-10-19', 60, '2024-10-26'),
(16, 5, 12, '2024-10-11', 45, NULL),
(17, 5, 13, '2024-10-12', 23, NULL);

-- ========================================
-- Insert Test Data - ProductPerAllergeen
-- ========================================
INSERT INTO ProductPerAllergeen (Id, ProductId, AllergeenId) VALUES
(1, 1, 2),  -- Mintnopjes - Gelatine
(2, 1, 1),  -- Mintnopjes - Gluten
(3, 1, 3),  -- Mintnopjes - AZO-Kleurstof
(4, 3, 4),  -- Honingdrop - Lactose
(5, 6, 5),  -- Turtles - Soja
(6, 9, 2),  -- Zoute Rijen - Gelatine
(7, 9, 5),  -- Zoute Rijen - Soja
(8, 10, 2), -- Winegums - Gelatine
(9, 12, 4), -- Kruis Drop - Lactose
(10, 13, 1), -- Zoute Ruitjes - Gluten
(11, 13, 4), -- Zoute Ruitjes - Lactose
(12, 13, 5); -- Zoute Ruitjes - Soja

-- ========================================
-- Update existing Allergeen table with system fields if needed
-- ========================================
-- First check if the system fields exist, if not add them
SET @exist := (SELECT COUNT(*) FROM information_schema.COLUMNS 
               WHERE TABLE_SCHEMA = 'jamin_io_sd_2024a' 
               AND TABLE_NAME = 'Allergeen' 
               AND COLUMN_NAME = 'IsActief');

SET @sqlstmt := IF(@exist > 0, 'SELECT ''System fields already exist in Allergeen table''',
    'ALTER TABLE Allergeen 
     ADD COLUMN IsActief BIT DEFAULT 1 AFTER Omschrijving,
     ADD COLUMN Opmerking VARCHAR(250) NULL AFTER IsActief,
     ADD COLUMN DatumAangemaakt DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) AFTER Opmerking,
     ADD COLUMN DatumGewijzigd DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) AFTER DatumAangemaakt');

PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ========================================
-- Verification Queries (Optional - to test the data)
-- ========================================
-- SELECT 'Leveranciers:' AS Info;
-- SELECT * FROM Leverancier;

-- SELECT 'Products:' AS Info;
-- SELECT * FROM Product ORDER BY Barcode;

-- SELECT 'Product Leveringen:' AS Info;
-- SELECT ppl.*, l.Naam as LeverancierNaam, p.Naam as ProductNaam 
-- FROM ProductPerLeverancier ppl
-- JOIN Leverancier l ON ppl.LeverancierId = l.Id
-- JOIN Product p ON ppl.ProductId = p.Id
-- ORDER BY ppl.DatumLevering;

-- SELECT 'Product Allergenen:' AS Info;
-- SELECT ppa.*, p.Naam as ProductNaam, a.Naam as AllergeenNaam
-- FROM ProductPerAllergeen ppa
-- JOIN Product p ON ppa.ProductId = p.Id
-- JOIN Allergeen a ON ppa.AllergeenId = a.Id
-- ORDER BY p.Naam;

-- ========================================
-- Script completed successfully
-- ========================================
SELECT 'Jamin Magazijn database successfully created and populated!' AS Status;