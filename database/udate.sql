ALTER TABLE `x_products`
    ADD COLUMN `cost_bh` INT(11) NULL DEFAULT '0' COMMENT 'Giá vốn bán hàng' AFTER `cost_price`;