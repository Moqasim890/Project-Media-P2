DROP PROCEDURE IF EXISTS sp_AddAllergeenToProduct;

DELIMITER $$

CREATE PROCEDURE sp_AddAllergeenToProduct(
    IN p_ProductId INT,
    IN p_AllergeenId INT
)
BEGIN
    INSERT INTO ProductPerAllergeen (ProductId, AllergeenId)
    VALUES (p_ProductId, p_AllergeenId);
    SELECT LAST_INSERT_ID() AS Id;
END$$

DELIMITER ;
