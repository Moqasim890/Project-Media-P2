DROP PROCEDURE IF EXISTS sp_CreateAllergeen;

DELIMITER $$

CREATE PROCEDURE sp_CreateAllergeen(
    IN p_name         VARCHAR(50)
   ,IN p_description  VARCHAR(255)
)
BEGIN

    INSERT INTO Allergeen(
        naam
       ,omschrijving 
    )
    VALUES (p_name, p_description);

    SELECT LAST_INSERT_ID() AS new_id;

END$$

DELIMITER ;

-- ========================================
-- Delete Allergeen
DELIMITER $$

DROP PROCEDURE IF EXISTS sp_DeleteAllergeen$$

CREATE PROCEDURE sp_DeleteAllergeen(
    IN p_id INT
)
BEGIN
    DELETE FROM Allergeen
    WHERE   Id = p_id;

    SELECT ROW_COUNT() AS affected;
END$$

DELIMITER ;