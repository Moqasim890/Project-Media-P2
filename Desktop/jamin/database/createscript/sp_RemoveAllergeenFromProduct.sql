DROP PROCEDURE IF EXISTS sp_RemoveAllergeenFromProduct;

DELIMITER $$

CREATE PROCEDURE sp_RemoveAllergeenFromProduct(
    IN p_ProductId INT,
    IN p_AllergeenId INT
)
BEGIN
    DELETE FROM ProductPerAllergeen WHERE ProductId = p_ProductId AND AllergeenId = p_AllergeenId;
    SELECT ROW_COUNT() AS Affected;
END$$

DELIMITER ;
