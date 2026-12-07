ALTER TABLE `x_contract`
    ADD COLUMN `cost_bh_total` INT(11) NULL DEFAULT '0' COMMENT 'Tổng tiền vốn bán hàng' AFTER `cost_price_total`;
ALTER TABLE `x_contract_detail`
    ADD COLUMN `cost_bh` INT(11) NULL DEFAULT '0' COMMENT 'Giá vốn bán hàng' AFTER `cost`;