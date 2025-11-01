DROP PROCEDURE IF EXISTS sp_UpdateProduct;

DELIMITER $$

CREATE PROCEDURE sp_UpdateProduct(
    IN p_Id INT,
    IN p_Naam VARCHAR(255),
    IN p_Barcode VARCHAR(13),
    IN p_Opmerking VARCHAR(250),
    IN p_IsActief BIT
)
BEGIN
    UPDATE Product
    SET Naam = p_Naam,
        Barcode = p_Barcode,
        Opmerking = p_Opmerking,
        IsActief = p_IsActief
    WHERE Id = p_Id;
    SELECT ROW_COUNT() AS Affected;
END$$

DELIMITER ;
