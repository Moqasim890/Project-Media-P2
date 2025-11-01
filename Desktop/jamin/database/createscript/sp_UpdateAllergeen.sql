DROP PROCEDURE IF EXISTS sp_UpdateAllergeen;

DELIMITER $$

CREATE PROCEDURE sp_UpdateAllergeen(
    IN p_Id INT,
    IN p_Naam VARCHAR(255),
    IN p_Omschrijving TEXT
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    UPDATE Allergeen 
    SET Naam = p_Naam,
        Omschrijving = p_Omschrijving,
        updated_at = NOW()
    WHERE Id = p_Id;

    -- Check if any row was affected
    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Allergeen with specified ID not found';
    END IF;

    COMMIT;

    -- Return the updated record
    SELECT Id, Naam, Omschrijving 
    FROM Allergeen 
    WHERE Id = p_Id;

END$$

DELIMITER ;