DROP PROCEDURE IF EXISTS sp_CreateLeverancier;

DELIMITER $$

CREATE PROCEDURE sp_CreateLeverancier(
    IN p_Naam VARCHAR(60),
    IN p_ContactPersoon VARCHAR(60),
    IN p_LeverancierNummer VARCHAR(11),
    IN p_Mobiel VARCHAR(11),
    IN p_Opmerking VARCHAR(250)
)
BEGIN
    INSERT INTO Leverancier (Naam, ContactPersoon, LeverancierNummer, Mobiel, Opmerking)
    VALUES (p_Naam, p_ContactPersoon, p_LeverancierNummer, p_Mobiel, p_Opmerking);
    SELECT LAST_INSERT_ID() AS Id;
END$$

DELIMITER ;
