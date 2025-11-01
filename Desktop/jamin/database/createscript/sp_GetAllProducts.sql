DROP PROCEDURE IF EXISTS sp_GetAllProducts;

DELIMITER $$

CREATE PROCEDURE sp_GetAllProducts()
BEGIN
    SELECT P.Id, P.Naam, P.Barcode, P.Opmerking, P.IsActief, P.DatumAangemaakt, P.DatumGewijzigd
    FROM Product P
    ORDER BY P.Barcode ASC;
END$$

DELIMITER ;
