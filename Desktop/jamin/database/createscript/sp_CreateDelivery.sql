DROP PROCEDURE IF EXISTS sp_CreateDelivery;

DELIMITER $$

CREATE PROCEDURE sp_CreateDelivery(
    IN p_LeverancierId INT,
    IN p_ProductId INT,
    IN p_DatumLevering DATE,
    IN p_Aantal INT,
    IN p_DatumEerstVolgendeLevering DATE,
    IN p_Opmerking VARCHAR(250)
)
BEGIN
    INSERT INTO ProductPerLeverancier (LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering, Opmerking)
    VALUES (p_LeverancierId, p_ProductId, p_DatumLevering, p_Aantal, p_DatumEerstVolgendeLevering, p_Opmerking);
    SELECT LAST_INSERT_ID() AS Id;
END$$

DELIMITER ;
