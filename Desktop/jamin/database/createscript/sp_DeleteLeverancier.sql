DROP PROCEDURE IF EXISTS sp_DeleteLeverancier;

DELIMITER $$

CREATE PROCEDURE sp_DeleteLeverancier(IN p_Id INT)
BEGIN
    DELETE FROM Leverancier WHERE Id = p_Id;
    SELECT ROW_COUNT() AS Affected;
END$$

DELIMITER ;
