-- Step: 01
-- Goal: Create a new database jamin
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 03            11-12-2026      Jasper                      BE Opdracht 04 - Magazijn Jamin (7 tabellen + Drop ninja's & Hom Ken Food)
-- **********************************************************************************/

DROP DATABASE IF EXISTS `jamin`;
CREATE DATABASE IF NOT EXISTS `jamin`;
USE `jamin`;

-- Step: 02
-- Goal: Create table Product
-- **********************************************************************************
DROP TABLE IF EXISTS `ProductPerLeverancier`;
DROP TABLE IF EXISTS `ProductPerAllergeen`;
DROP TABLE IF EXISTS `Magazijn`;
DROP TABLE IF EXISTS `Leverancier`;
DROP TABLE IF EXISTS `Contact`;
DROP TABLE IF EXISTS `Allergeen`;
DROP TABLE IF EXISTS `Product`;

CREATE TABLE `Product`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `Naam` VARCHAR(100) NOT NULL,
    `Barcode` VARCHAR(13) NOT NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_Product_Id` PRIMARY KEY (`Id`),
    CONSTRAINT `UQ_Product_Barcode` UNIQUE (`Barcode`)
) ENGINE=InnoDB;

-- Step: 03
-- Goal: Fill table Product with data
-- **********************************************************************************
INSERT INTO `Product` (`Id`, `Naam`, `Barcode`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) VALUES
    (1, 'Mintnopjes', '8719587231278', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 'Schoolkrijt', '8719587326713', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 'Honingdrop', '8719587327836', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 'Zure Beren', '8719587321441', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 'Cola Flesjes', '8719587321237', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (6, 'Turtles', '8719587322245', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (7, 'Witte Muizen', '8719587328256', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (8, 'Reuzen Slangen', '8719587325641', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (9, 'Zoute Rijen', '8719587322739', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (10, 'Winegums', '8719587327527', 0, 'Wordt niet meer geproduceerd', SYSDATE(6), SYSDATE(6)),
    (11, 'Drop Munten', '8719587322345', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (12, 'Kruis Drop', '8719587322265', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (13, 'Zoute Ruitjes', '8719587323256', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (14, 'Drop ninja''s', '8719587323277', 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 04
-- Goal: Create table Allergeen
-- **********************************************************************************
CREATE TABLE `Allergeen`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `Naam` VARCHAR(50) NOT NULL,
    `Omschrijving` VARCHAR(250) NOT NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_Allergeen_Id` PRIMARY KEY (`Id`)
) ENGINE=InnoDB;

-- Step: 05
-- Goal: Fill table Allergeen with data
-- **********************************************************************************
INSERT INTO `Allergeen` (`Id`, `Naam`, `Omschrijving`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) VALUES
    (1, 'Gluten', 'Dit product bevat gluten', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 'Gelatine', 'Dit product bevat gelatine', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 'AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 'Lactose', 'Dit product bevat lactose', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 'Soja', 'Dit product bevat soja', 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 06
-- Goal: Create table Contact (BE-opdracht 03)
-- **********************************************************************************
CREATE TABLE `Contact`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `Straat` VARCHAR(100) NOT NULL,
    `Huisnummer` VARCHAR(10) NOT NULL,
    `Postcode` VARCHAR(10) NOT NULL,
    `Stad` VARCHAR(100) NOT NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_Contact_Id` PRIMARY KEY (`Id`)
) ENGINE=InnoDB;

-- Step: 07
-- Goal: Fill table Contact with data
-- **********************************************************************************
INSERT INTO `Contact` (`Id`, `Straat`, `Huisnummer`, `Postcode`, `Stad`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) VALUES
    (1, 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 'Den Dolderpad', '2', '1067RC', 'Utrecht', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 'Bertrand Russellhof', '21', '2034AP', 'Den Haag', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 'Leon van Bonstraat', '213', '145XC', 'Lunteren', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (6, 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras', 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 08
-- Goal: Create table Leverancier (met ContactId FK)
-- **********************************************************************************
CREATE TABLE `Leverancier`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `Naam` VARCHAR(100) NOT NULL,
    `ContactPersoon` VARCHAR(100) NOT NULL,
    `LeverancierNummer` VARCHAR(20) NOT NULL,
    `Mobiel` VARCHAR(15) NOT NULL,
    `ContactId` INT UNSIGNED NULL DEFAULT NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_Leverancier_Id` PRIMARY KEY (`Id`),
    CONSTRAINT `UQ_Leverancier_LeverancierNummer` UNIQUE (`LeverancierNummer`),
    CONSTRAINT `FK_Leverancier_ContactId_Contact_Id`
        FOREIGN KEY (`ContactId`) REFERENCES `Contact` (`Id`)
) ENGINE=InnoDB;

-- Step: 09
-- Goal: Fill table Leverancier with data (De Bron IsActief = 0 voor Scenario 02)
-- **********************************************************************************
INSERT INTO `Leverancier` (`Id`, `Naam`, `ContactPersoon`, `LeverancierNummer`, `Mobiel`, `ContactId`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) VALUES
    (1, 'Venco', 'Bert van Linge', 'L1029384719', '06-28493827', 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 'Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734', 2, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 'Haribo', 'Sven Stalman', 'L1029324748', '06-24383291', 3, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 'Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823', 4, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 'De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234', 5, 0, 'Technische storing bij wijzigen', SYSDATE(6), SYSDATE(6)),
    (6, 'Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456', 6, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (7, 'Hom Ken Food', 'Hom Ken', 'L1029234599', '06-23458477', NULL, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 10
-- Goal: Create table Magazijn
-- **********************************************************************************
CREATE TABLE `Magazijn`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ProductId` INT UNSIGNED NOT NULL,
    `VerpakkingsEenheid` DECIMAL(4,1) NOT NULL,
    `AantalAanwezig` INT UNSIGNED NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_Magazijn_Id` PRIMARY KEY (`Id`),
    CONSTRAINT `UQ_Magazijn_ProductId` UNIQUE (`ProductId`),
    CONSTRAINT `FK_Magazijn_ProductId_Product_Id`
        FOREIGN KEY (`ProductId`) REFERENCES `Product` (`Id`)
) ENGINE=InnoDB;

-- Step: 11
-- Goal: Fill table Magazijn with data
-- **********************************************************************************
INSERT INTO `Magazijn` (`Id`, `ProductId`, `VerpakkingsEenheid`, `AantalAanwezig`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) VALUES
    (1, 1, 5.0, 453, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 2, 2.5, 400, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 3, 5.0, 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 4, 1.0, 800, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 5, 3.0, 234, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (6, 6, 2.0, 345, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (7, 7, 1.0, 795, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (8, 8, 10.0, 233, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (9, 9, 2.5, 123, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (10, 10, 3.0, NULL, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (11, 11, 2.0, 367, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (12, 12, 1.0, 467, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (13, 13, 5.0, 20, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 12
-- Goal: Create table ProductPerAllergeen
-- **********************************************************************************
CREATE TABLE `ProductPerAllergeen`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ProductId` INT UNSIGNED NOT NULL,
    `AllergeenId` INT UNSIGNED NOT NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_ProductPerAllergeen_Id` PRIMARY KEY (`Id`),
    CONSTRAINT `UQ_ProductPerAllergeen_Product_Allergeen` UNIQUE (`ProductId`, `AllergeenId`),
    CONSTRAINT `FK_ProductPerAllergeen_ProductId_Product_Id`
        FOREIGN KEY (`ProductId`) REFERENCES `Product` (`Id`),
    CONSTRAINT `FK_ProductPerAllergeen_AllergeenId_Allergeen_Id`
        FOREIGN KEY (`AllergeenId`) REFERENCES `Allergeen` (`Id`)
) ENGINE=InnoDB;

-- Step: 13
-- Goal: Fill table ProductPerAllergeen with data
-- **********************************************************************************
INSERT INTO `ProductPerAllergeen` (`Id`, `ProductId`, `AllergeenId`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) VALUES
    (1, 1, 2, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 1, 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 1, 3, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 3, 4, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 6, 5, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (6, 9, 2, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (7, 9, 5, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (8, 10, 2, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (9, 12, 4, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (10, 13, 1, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (11, 13, 4, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (12, 13, 5, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (13, 14, 5, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 14
-- Goal: Create table ProductPerLeverancier
-- **********************************************************************************
CREATE TABLE `ProductPerLeverancier`
(
    `Id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `LeverancierId` INT UNSIGNED NOT NULL,
    `ProductId` INT UNSIGNED NOT NULL,
    `DatumLevering` DATE NOT NULL,
    `Aantal` INT UNSIGNED NOT NULL,
    `DatumEerstVolgendeLevering` DATE NULL,
    `IsActief` BIT NOT NULL DEFAULT 1,
    `Opmerking` VARCHAR(250) NULL DEFAULT NULL,
    `DatumAangemaakt` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    `DatumGewijzigd` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT `PK_ProductPerLeverancier_Id` PRIMARY KEY (`Id`),
    CONSTRAINT `FK_ProductPerLeverancier_LeverancierId_Leverancier_Id`
        FOREIGN KEY (`LeverancierId`) REFERENCES `Leverancier` (`Id`),
    CONSTRAINT `FK_ProductPerLeverancier_ProductId_Product_Id`
        FOREIGN KEY (`ProductId`) REFERENCES `Product` (`Id`)
) ENGINE=InnoDB;

-- Step: 15
-- Goal: Fill table ProductPerLeverancier with data
-- **********************************************************************************
INSERT INTO `ProductPerLeverancier`
    (`Id`, `LeverancierId`, `ProductId`, `DatumLevering`, `Aantal`, `DatumEerstVolgendeLevering`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`)
VALUES
    (1, 1, 1, '2023-04-09', 23, '2023-04-16', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (2, 1, 1, '2023-04-18', 21, '2023-04-25', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (3, 1, 2, '2023-04-09', 12, '2023-04-16', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (4, 1, 3, '2023-04-10', 11, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (5, 2, 4, '2023-04-14', 16, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (6, 2, 4, '2023-04-21', 23, '2023-04-28', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (7, 2, 5, '2023-04-14', 45, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (8, 2, 6, '2023-04-14', 30, '2023-04-21', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (9, 3, 7, '2023-04-12', 12, '2023-04-19', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (10, 3, 7, '2023-04-19', 23, '2023-04-26', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (11, 3, 8, '2023-04-10', 12, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (12, 3, 9, '2023-04-11', 1, '2023-04-18', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (13, 4, 10, '2023-04-16', 24, '2023-04-30', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (14, 5, 11, '2023-04-10', 47, '2023-04-17', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (15, 5, 11, '2023-04-19', 60, '2023-04-26', 1, NULL, SYSDATE(6), SYSDATE(6)),
    (16, 5, 12, '2023-04-11', 45, NULL, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (17, 5, 13, '2023-04-12', 23, NULL, 1, NULL, SYSDATE(6), SYSDATE(6)),
    (18, 7, 14, '2023-04-14', 20, NULL, 1, NULL, SYSDATE(6), SYSDATE(6));

-- Step: 16
-- Goal: Create Stored Procedures (Opdracht 02 + Opdracht 03)
-- **********************************************************************************
DELIMITER $$

DROP PROCEDURE IF EXISTS `spGetLeveranciersOverzicht`$$
CREATE PROCEDURE `spGetLeveranciersOverzicht`()
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier ppl ON l.Id = ppl.LeverancierId
    GROUP BY l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalVerschillendeProducten DESC, l.Naam ASC;
END$$

DROP PROCEDURE IF EXISTS `spGetGeleverdeProductenByLeverancier`$$
CREATE PROCEDURE `spGetGeleverdeProductenByLeverancier`(IN p_LeverancierId INT UNSIGNED)
BEGIN
    SELECT 
        p.Id AS ProductId,
        p.Naam AS NaamProduct,
        p.IsActief,
        m.AantalAanwezig,
        m.VerpakkingsEenheid,
        MAX(ppl.DatumLevering) AS LaatsteLevering
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON ppl.ProductId = p.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE ppl.LeverancierId = p_LeverancierId
    GROUP BY p.Id, p.Naam, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheid
    ORDER BY m.AantalAanwezig DESC;
END$$

DROP PROCEDURE IF EXISTS `spGetLeveringProductDetails`$$
CREATE PROCEDURE `spGetLeveringProductDetails`(
    IN p_LeverancierId INT UNSIGNED,
    IN p_ProductId INT UNSIGNED
)
BEGIN
    SELECT 
        p.Id AS ProductId,
        p.Naam AS ProductNaam,
        p.IsActief,
        l.Id AS LeverancierId,
        l.Naam AS LeverancierNaam,
        l.ContactPersoon,
        l.Mobiel,
        m.AantalAanwezig,
        m.VerpakkingsEenheid
    FROM Product p
    CROSS JOIN Leverancier l ON l.Id = p_LeverancierId
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE p.Id = p_ProductId;
END$$

DROP PROCEDURE IF EXISTS `spAddProductLevering`$$
CREATE PROCEDURE `spAddProductLevering`(
    IN p_LeverancierId INT UNSIGNED,
    IN p_ProductId INT UNSIGNED,
    IN p_Aantal INT UNSIGNED,
    IN p_DatumEerstVolgendeLevering DATE
)
BEGIN
    DECLARE v_IsActief BIT;
    DECLARE v_ProductNaam VARCHAR(100);
    DECLARE v_LeverancierNaam VARCHAR(100);

    SELECT IsActief, Naam INTO v_IsActief, v_ProductNaam
    FROM Product WHERE Id = p_ProductId;

    SELECT Naam INTO v_LeverancierNaam
    FROM Leverancier WHERE Id = p_LeverancierId;

    IF v_IsActief = 0 THEN
        SELECT 
            0 AS Success, 
            CONCAT('Het product ', v_ProductNaam, ' van de leverancier ', v_LeverancierNaam, ' wordt niet meer geproduceerd') AS Message;
    ELSE
        UPDATE Magazijn
        SET AantalAanwezig = COALESCE(AantalAanwezig, 0) + p_Aantal,
            DatumGewijzigd = NOW(6)
        WHERE ProductId = p_ProductId;

        INSERT INTO ProductPerLeverancier
            (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd)
        VALUES
            (p_LeverancierId, p_ProductId, CURDATE(), p_Aantal, p_DatumEerstVolgendeLevering, 1, NULL, NOW(6), NOW(6));

        SELECT 
            1 AS Success, 
            'Levering succesvol toegevoegd' AS Message;
    END IF;
END$$

DROP PROCEDURE IF EXISTS `spGetLeveranciersWijzigenOverzicht`$$
CREATE PROCEDURE `spGetLeveranciersWijzigenOverzicht`(
    IN p_Limit INT UNSIGNED,
    IN p_Offset INT UNSIGNED
)
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        l.IsActief,
        (SELECT COUNT(*) FROM Leverancier) AS TotalCount
    FROM Leverancier l
    ORDER BY l.Id ASC
    LIMIT p_Limit OFFSET p_Offset;
END$$

DROP PROCEDURE IF EXISTS `spGetLeverancierDetailsById`$$
CREATE PROCEDURE `spGetLeverancierDetailsById`(IN p_LeverancierId INT UNSIGNED)
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        l.ContactId,
        l.IsActief,
        c.Straat,
        c.Huisnummer,
        c.Postcode,
        c.Stad
    FROM Leverancier l
    LEFT JOIN Contact c ON l.ContactId = c.Id
    WHERE l.Id = p_LeverancierId;
END$$

DROP PROCEDURE IF EXISTS `spUpdateLeverancierDetails`$$
CREATE PROCEDURE `spUpdateLeverancierDetails`(
    IN p_LeverancierId INT UNSIGNED,
    IN p_Naam VARCHAR(100),
    IN p_ContactPersoon VARCHAR(100),
    IN p_LeverancierNummer VARCHAR(20),
    IN p_Mobiel VARCHAR(15),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer VARCHAR(10),
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(100)
)
BEGIN
    DECLARE v_IsActief BIT;
    DECLARE v_ContactId INT UNSIGNED;

    SELECT IsActief, ContactId INTO v_IsActief, v_ContactId
    FROM Leverancier
    WHERE Id = p_LeverancierId;

    IF v_IsActief IS NULL THEN
        SELECT 
            0 AS Success,
            'Leverancier niet gevonden.' AS Message;
    ELSEIF v_IsActief = 0 THEN
        SELECT 
            0 AS Success,
            'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.' AS Message;
    ELSE
        UPDATE Leverancier
        SET Naam = p_Naam,
            ContactPersoon = p_ContactPersoon,
            LeverancierNummer = p_LeverancierNummer,
            Mobiel = p_Mobiel,
            DatumGewijzigd = NOW(6)
        WHERE Id = p_LeverancierId;

        IF v_ContactId IS NOT NULL THEN
            UPDATE Contact
            SET Straat = p_Straat,
                Huisnummer = p_Huisnummer,
                Postcode = p_Postcode,
                Stad = p_Stad,
                DatumGewijzigd = NOW(6)
            WHERE Id = v_ContactId;
        END IF;

        SELECT 
            1 AS Success,
            'De wijzigingen zijn doorgevoerd' AS Message;
    END IF;
END$$

DROP PROCEDURE IF EXISTS `spGetAllergenenLijst`$$
CREATE PROCEDURE `spGetAllergenenLijst`()
BEGIN
    SELECT 
        Id,
        Naam,
        Omschrijving
    FROM Allergeen
    WHERE IsActief = 1
    ORDER BY Naam ASC;
END$$

DROP PROCEDURE IF EXISTS `spGetProductenMetAllergenenPaginated`$$
CREATE PROCEDURE `spGetProductenMetAllergenenPaginated`(
    IN p_AllergeenId INT UNSIGNED,
    IN p_Limit INT UNSIGNED,
    IN p_Offset INT UNSIGNED
)
BEGIN
    SELECT 
        p.Id AS ProductId,
        p.Naam AS NaamProduct,
        a.Id AS AllergeenId,
        a.Naam AS NaamAllergeen,
        a.Omschrijving,
        m.AantalAanwezig,
        (
            SELECT COUNT(*)
            FROM ProductPerAllergeen ppa2
            INNER JOIN Product p2 ON ppa2.ProductId = p2.Id
            INNER JOIN Allergeen a2 ON ppa2.AllergeenId = a2.Id
            WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR a2.Id = p_AllergeenId)
        ) AS TotalCount
    FROM ProductPerAllergeen ppa
    INNER JOIN Product p ON ppa.ProductId = p.Id
    INNER JOIN Allergeen a ON ppa.AllergeenId = a.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR a.Id = p_AllergeenId)
    ORDER BY p.Naam ASC, a.Naam ASC
    LIMIT p_Limit OFFSET p_Offset;
END$$

DROP PROCEDURE IF EXISTS `spGetLeverancierByProductId`$$
CREATE PROCEDURE `spGetLeverancierByProductId`(IN p_ProductId INT UNSIGNED)
BEGIN
    SELECT DISTINCT
        p.Id AS ProductId,
        p.Naam AS ProductNaam,
        l.Id AS LeverancierId,
        l.Naam AS NaamLeverancier,
        l.ContactPersoon,
        l.Mobiel,
        c.Stad,
        c.Straat,
        c.Huisnummer
    FROM Product p
    INNER JOIN ProductPerLeverancier ppl ON p.Id = ppl.ProductId
    INNER JOIN Leverancier l ON ppl.LeverancierId = l.Id
    LEFT JOIN Contact c ON l.ContactId = c.Id
    WHERE p.Id = p_ProductId
    LIMIT 1;
END$$

DELIMITER ;
