DROP PROCEDURE IF EXISTS sp_GetAllLeveranciers;

DELIMITER $$

CREATE PROCEDURE sp_GetAllLeveranciers()
BEGIN
    SELECT L.Id, L.Naam, L.ContactPersoon, L.LeverancierNummer, L.Mobiel, L.IsActief, L.DatumAangemaakt, L.DatumGewijzigd
    FROM Leverancier L
    ORDER BY L.Naam ASC;
END$$

DELIMITER ;
