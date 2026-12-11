-- Stored Procedures Script - BE-opdracht 03 - Magazijn Jamin
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            28-11-2026      Jasper                      Opdracht 02 + Opdracht 03 Stored Procedures
-- **********************************************************************************

USE `jamin`;

DELIMITER $$

-- ============================================================
-- Opdracht 02 Stored Procedures
-- ============================================================

-- Procedure 1: Overzicht van alle leveranciers gesorteerd op aantal verschillende producten aflopend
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

-- Procedure 2: Geleverde verschillende producten van een leverancier gesorteerd op Aantal in Magazijn aflopend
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

-- Procedure 3: Ophalen leveringsdetails voor het invoerscherm 'Levering Product'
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

-- Procedure 4: Toevoegen van een nieuwe levering en bijwerken van de magazijnvoorraad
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

-- ============================================================
-- Opdracht 03 Stored Procedures (Wijzigen Leverancier + Pagination)
-- ============================================================

-- Procedure 5: Server-side gepagineerd overzicht van leveranciers (max 4 records per pagina)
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

-- Procedure 6: Ophalen van alle leverancier- en contactgegevens (Wireframe-03 & Wireframe-04)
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

-- Procedure 7: Wijzigen van leverancier- en contactgegevens
-- Controleert IsActief: bij IsActief = 0 (zoals De Bron) wordt een technische storing teruggegeven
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
        -- Scenario 02: Technische storing simuleren wanneer IsActief = 0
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

-- ============================================================
-- Opdracht 04 Stored Procedures (Overzicht Allergenen + Pagination)
-- ============================================================

-- Procedure 8: Ophalen van alle actieve allergenen voor keuzelijst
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

-- Procedure 9: Gepagineerd overzicht van producten die allergenen bevatten (max 4 per pagina, gesorteerd A-Z op Naam Product)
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

-- Procedure 10: Ophalen leverancier- en contactgegevens van een product (Wireframe-03 & Wireframe-04)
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

