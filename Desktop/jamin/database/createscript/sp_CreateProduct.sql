DROP PROCEDURE IF EXISTS sp_CreateProduct;

DELIMITER $$

CREATE PROCEDURE sp_CreateProduct(
    IN p_Naam VARCHAR(255),
    IN p_Barcode VARCHAR(13),
    IN p_Opmerking VARCHAR(250)
)
BEGIN
    INSERT INTO Product (Naam, Barcode, Opmerking)
    VALUES (p_Naam, p_Barcode, p_Opmerking);
    SELECT LAST_INSERT_ID() AS Id;
END$$

DELIMITER ;
