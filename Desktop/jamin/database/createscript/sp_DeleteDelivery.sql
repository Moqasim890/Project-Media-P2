DROP PROCEDURE IF EXISTS sp_DeleteDelivery;

DELIMITER $$

CREATE PROCEDURE sp_DeleteDelivery(IN p_Id INT)
BEGIN
    DELETE FROM ProductPerLeverancier WHERE Id = p_Id;
    SELECT ROW_COUNT() AS Affected;
END$$

DELIMITER ;
