DROP PROCEDURE IF EXISTS sp_GetAllergeenById;

DELIMITER $$

CREATE PROCEDURE sp_GetAllergeenById(
    IN p_Id INT
)
BEGIN
    SELECT Id, Naam, Omschrijving 
    FROM Allergeen 
    WHERE Id = p_Id;
END$$

DELIMITER ;