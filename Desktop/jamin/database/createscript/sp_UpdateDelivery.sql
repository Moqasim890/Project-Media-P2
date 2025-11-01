DROP PROCEDURE IF EXISTS sp_UpdateDelivery;

DELIMITER $$

CREATE PROCEDURE sp_UpdateDelivery(
    IN p_Id INT,
    IN p_LeverancierId INT,
    IN p_ProductId INT,
    IN p_DatumLevering DATE,
    IN p_Aantal INT,
    IN p_DatumEerstVolgendeLevering DATE,
    IN p_Opmerking VARCHAR(250),
    IN p_IsActief BIT
)
BEGIN
    UPDATE ProductPerLeverancier
    SET LeverancierId = p_LeverancierId,
        ProductId = p_ProductId,
        DatumLevering = p_DatumLevering,
        Aantal = p_Aantal,
        DatumEerstVolgendeLevering = p_DatumEerstVolgendeLevering,
        Opmerking = p_Opmerking,
        IsActief = p_IsActief
    WHERE Id = p_Id;
    SELECT ROW_COUNT() AS Affected;
END$$

DELIMITER ;
