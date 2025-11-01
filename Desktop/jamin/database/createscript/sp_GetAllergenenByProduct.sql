DROP PROCEDURE IF EXISTS sp_GetAllergenenByProduct;

DELIMITER $$

CREATE PROCEDURE sp_GetAllergenenByProduct(IN p_ProductId INT)
BEGIN
    SELECT a.Id, a.Naam, a.Omschrijving
    FROM ProductPerAllergeen ppa
    JOIN Allergeen a ON ppa.AllergeenId = a.Id
    WHERE ppa.ProductId = p_ProductId
    ORDER BY a.Naam ASC;
END$$

DELIMITER ;
