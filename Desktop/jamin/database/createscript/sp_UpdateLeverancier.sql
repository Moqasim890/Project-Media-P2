DROP PROCEDURE IF EXISTS sp_UpdateLeverancier;

DELIMITER $$

CREATE PROCEDURE sp_UpdateLeverancier(
    IN p_Id INT,
    IN p_Naam VARCHAR(60),
    IN p_ContactPersoon VARCHAR(60),
    IN p_LeverancierNummer VARCHAR(11),
    IN p_Mobiel VARCHAR(11),
    IN p_Opmerking VARCHAR(250),
    IN p_IsActief BIT
)
BEGIN
    UPDATE Leverancier
    SET Naam = p_Naam,
        ContactPersoon = p_ContactPersoon,
        LeverancierNummer = p_LeverancierNummer,
        Mobiel = p_Mobiel,
        Opmerking = p_Opmerking,
        IsActief = p_IsActief
    WHERE Id = p_Id;
    SELECT ROW_COUNT() AS Affected;
END$$

DELIMITER ;
