DROP PROCEDURE IF EXISTS sp_GetDeliveriesByProduct;

DELIMITER $$

CREATE PROCEDURE sp_GetDeliveriesByProduct(IN p_ProductId INT)
BEGIN
    SELECT ppl.Id, ppl.LeverancierId, ppl.ProductId, ppl.DatumLevering, ppl.Aantal, ppl.DatumEerstVolgendeLevering, ppl.Opmerking, l.Naam as LeverancierNaam
    FROM ProductPerLeverancier ppl
    JOIN Leverancier l ON ppl.LeverancierId = l.Id
    WHERE ppl.ProductId = p_ProductId
    ORDER BY ppl.DatumLevering ASC;
END$$

DELIMITER ;
