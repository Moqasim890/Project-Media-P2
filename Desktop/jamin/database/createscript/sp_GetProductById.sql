DROP PROCEDURE IF EXISTS sp_GetProductById;

DELIMITER $$

CREATE PROCEDURE sp_GetProductById(IN p_Id INT)
BEGIN
    SELECT P.Id, P.Naam, P.Barcode, P.Opmerking, P.IsActief, P.DatumAangemaakt, P.DatumGewijzigd
    FROM Product P
    WHERE P.Id = p_Id
    LIMIT 1;
END$$

DELIMITER ;
