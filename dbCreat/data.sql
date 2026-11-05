CREATE TABLE `items` (
  `idi` int(30) UNSIGNED NOT NULL,
  'groupItem' varchar(250) DEFAULT NULL,
  `itemName` varchar(250) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `vat` double DEFAULT NULL,
  `finalPrice` double DEFAULT NULL,
  `image` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
insert into `items` (`idi`, `groupItem`, `itemName`, `price`, `vat`, `finalPrice`, `image`) 
values 
('بروست', 'حبة بروست عادي', 28.90, 5.10, 34.00, NULL),
('بروست', 'نص بروست عادي', 14.45, 2.55, 17.00, NULL),
('بروست', 'نص بروست حراق', 14.45, 2.55, 17.00, NULL),
('بروست', 'حبة بروست الحراق', 28.90, 5.10, 34.00, NULL),
('بروست', 'صحن مسحب عادي', 14.45, 2.55, 17.00, NULL),
('بروست', 'صحن مسحب حراق', 14.45, 2.55, 17.00, NULL),
('بروست', 'صحن سمك حراق', 14.45, 2.55, 17.00, NULL),
('بروست', 'صحن سمك عادي', 14.45, 2.55, 17.00, NULL),
('بروست', 'صحن زينجر', 14.45, 2.55, 17.00, NULL),
('بروست', 'بروست جمبري عادي', 17.85, 3.15, 21.00, NULL),
('بروست', 'بروست جمبري حراق', 17.85, 3.15, 21.00, NULL),
('بروست', 'صحن استربس عادي', 14.45, 2.55, 17.00, NULL),
('بروست', 'صحن استربس حراق', 14.45, 2.55, 17.00, NULL),
('شاورما', 'عربي صغير', 10.20, 1.80, 12.00, NULL),
('شاورما', 'عربي وسط', 13.60, 2.40, 16.00, NULL),
('شاورما', 'عربي دبل', 15.30, 2.70, 18.00, NULL),
('شاورما', 'مبشور', 23.80, 4.20, 28.00, NULL),
('شاورما', 'عربي صغير جبن', 11.05, 1.95, 13.00, NULL),
('شاورما', 'عربي وسط جبن', 15.30, 2.70, 18.00, NULL),
('شاورما', 'عربي دبل جبن', 17.00, 3.00, 20.00, NULL),
('شاورما', 'شاورما صغير', 4.25, 0.75, 5.00, NULL),
('شاورما', 'شاورما صاروخ', 7.65, 1.35, 9.00, NULL),
('شاورما', 'باشكا', 17.00, 3.00, 20.00, NULL),
('شاورما', 'شاورما صغير جبن', 5.10, 0.90, 6.00, NULL),
('شاورما', 'شاورما صاروخ جبن', 8.50, 1.50, 10.00, NULL),
('شاورما', 'باشكا جبن', 18.70, 3.30, 22.00, NULL),
('شاورما', 'برجر بالشورما', 5.95, 1.05, 7.00, NULL),
('شاورما', 'برجر شاورما جبن', 6.80, 1.20, 8.00, NULL),
('كلوب هاوس', 'كلوب زينجر', 11.05, 1.95, 13.00, NULL),
('كلوب هاوس', 'كلوب فهيتا', 11.90, 2.10, 14.00, NULL),
('الفطائر', 'فطائر لبنة بالعسل', 10.20, 1.80, 12.00, NULL),
('الفطائر', 'فطائر جبن سائل', 10.20, 1.80, 12.00, NULL),
('الفطائر', 'فطائر لحم مفروم', 10.20, 1.80, 12.00, NULL),
('الفطائر', 'فطائر دجاج', 11.05, 1.95, 13.00, NULL),
('الفطائر', 'فطائر شاورما', 11.05, 1.95, 13.00, NULL),
('الفطائر', 'فطائر زعتر', 8.50, 1.50, 10.00, NULL),
('البطاطس', 'صحن بطاطس صغير', 2.55, 0.45, 3.00, NULL),
('البطاطس', 'صحن بطاطس وسط', 4.25, 0.75, 5.00, NULL),
('البطاطس', 'صحن بطاطس كبير', 8.50, 1.50, 10.00, NULL),
('البطاطس', 'تشيز فرايز بدون دجاج', 10.20, 1.80, 12.00, NULL),
('البطاطس', 'تشيكن فرايز', 15.30, 2.70, 18.00, NULL),
('البطاطس', 'بطاطس كريسبي وسط', 5.10, 0.90, 6.00, NULL),
('البطاطس', 'بطاطس كريسبي كبير', 8.50, 1.50, 10.00, NULL),
('البطاطس', 'بيتزا خضار مع صوص الرانش', 11.90, 2.10, 14.00, NULL),
('البطاطس', 'تشكن فرائز شاورما', 18.70, 3.30, 22.00, NULL);




CREATE TABLE `groups` (
  `idg` int(30) UNSIGNED NOT NULL,
  `groupName` varchar(250) DEFAULT NULL,
  `image` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `invoices` (
  `id` int(30) AUTO_INCREMENT PRIMARY KEY,
  `shiftId` int(30) UNSIGNED NOT NULL,
  `shiftSerial` int(30) UNSIGNED NOT NULL,
  `userId` int(30) UNSIGNED NOT NULL,
  `userName` varchar(250) DEFAULT NULL,
  `invoiceNumber` varchar(250) DEFAULT NULL,
  `invoiceType` varchar(250) DEFAULT NULL,
  `state`  INT(5) NOT NULL DEFAULT 1,
  `customerName` varchar(250) DEFAULT NULL,
  `branch` varchar(250) DEFAULT NULL,
  `footerText` varchar(250) DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `totalPrice` double DEFAULT NULL,
  `totalVat` double DEFAULT NULL,
  `finalPrice` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `invoice_items` (
  `id` int(30) UNSIGNED NOT NULL,
  `invoiceId` int(30) UNSIGNED NOT NULL,
  `itemId` int(30) UNSIGNED NOT NULL,
  `count` int(30) UNSIGNED DEFAULT NULL,
  `itemName` varchar(250) DEFAULT NULL,
  `commint` varchar(250) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `totalPrice` double DEFAULT NULL,
  `vat` double DEFAULT NULL,
  `finalPrice` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE `invoice_items` ADD `sectionPrint` INT(5) NOT NULL DEFAULT '1' AFTER `itemName`;

CREATE TABLE `users` (
  `id` int(30) AUTO_INCREMENT PRIMARY KEY,
  `userName` varchar(250) DEFAULT NULL,
  `password` varchar(250) DEFAULT NULL,
  `phone` varchar(250) DEFAULT NULL,
  `Permission` varchar(250) DEFAULT NULL,
  `branch` varchar(250) DEFAULT NULL,
  `userImage` varchar(250) DEFAULT NULL,
  `ceNumber` varchar(250) DEFAULT NULL,
  `taxNumber` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

insert into `users` (`id`, `userName`, `password`, `phone`, `Permission`, `branch`, `userImage`, `ceNumber`, `taxNumber`)
values 
(1, 'Hazem', 'admin@0.', '0538972172', 'admin', 'مدى الشام', NULL, '310483256200003', '11725955452'),
(2, 'محمد بشير', '000000', '0987654321', 'user', 'مدى الشام', 'mohamed.jpg', '310483256200003', '11725955452');
CREATE TABLE `customerName` (
  `id` int(30) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `customerName` varchar(250) DEFAULT NULL,
  `phone` varchar(250) DEFAULT NULL,
  `address` varchar(250) DEFAULT NULL,
  `priceDelivery` double DEFAULT NULL,
  `totapayment` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `serialshift` (
  `id` INT(30) AUTO_INCREMENT PRIMARY KEY,
  `serial` INT(30) NOT NULL,
  `userName` VARCHAR(250) DEFAULT NULL,
  `date` DATETIME DEFAULT NULL,
  `startCash` DOUBLE DEFAULT NULL,
  `endCash` DOUBLE DEFAULT NULL,
  `realCash` DOUBLE DEFAULT NULL,
  `defrecedCash` DOUBLE DEFAULT NULL,
  `state` INT(5) NOT NULL DEFAULT 1,
  `branch` VARCHAR(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- notUsed
-- Create the `shift` table to manage user shifts
CREATE TABLE `shift` (
  `id` INT(30) AUTO_INCREMENT PRIMARY KEY,
  `userName` VARCHAR(250) DEFAULT NULL,
  `date` DATETIME DEFAULT NULL,
  `startCash` DOUBLE DEFAULT NULL,
  `endCash` DOUBLE DEFAULT NULL,
  `realCash` DOUBLE DEFAULT NULL,
  `defrecedCash` DOUBLE DEFAULT NULL,
  `state` INT(5) NOT NULL DEFAULT 1,
  `branch` VARCHAR(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `rowMaterial` (
  `RMID` INT(30) AUTO_INCREMENT PRIMARY KEY,
  `RMName` VARCHAR(250) DEFAULT NULL,
  `unitL` varchar(30) NOT NULL,
  `fL2M` float UNSIGNED NOT NULL,
  `unitM` varchar(30) NOT NULL,
  `fM2S` float UNSIGNED NOT NULL,
  `unitS` varchar(30) NOT NULL,
  `mainGroup` varchar(255) NOT NULL DEFAULT 'ثلاجة',
  `subGroup` varchar(30) NOT NULL,
  `stock` float UNSIGNED NOT NULL,
  `profit` float UNSIGNED NOT NULL,
  `priceL` float UNSIGNED NOT NULL,
  `priceM` float UNSIGNED NOT NULL,
  `priceS` float UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;