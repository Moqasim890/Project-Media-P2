DROP PROCEDURE IF EXISTS sp_GetLeverancierById;

DELIMITER $$

CREATE PROCEDURE sp_GetLeverancierById(IN p_Id INT)
BEGIN
    SELECT L.Id, L.Naam, L.ContactPersoon, L.LeverancierNummer, L.Mobiel, L.IsActief, L.DatumAangemaakt, L.DatumGewijzigd
    FROM Leverancier L
    WHERE L.Id = p_Id
    LIMIT 1;
END$$

DELIMITER ;
