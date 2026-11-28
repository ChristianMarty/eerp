<?php
//*************************************************************************************************
// FileName : inventoryCategoryMigration.php
// FilePath : apiFunctions/process/
// Author   : Christian Marty
// Date		: 11.04.2026
// License  : MIT
// Website  : www.christian-marty.ch
//*************************************************************************************************
declare(strict_types=1);
global $database;
global $api;

require_once __DIR__ . "/../apiFunctions/document/_document.php";
require_once __DIR__ . "/../apiFunctions/externalApi/lmStudio.php";

$title = "Inventory Category Migration";
$description = "";
$parameter = null;

$query = <<<FIND
    SELECT 
       TABLE_NAME
    FROM 
       information_schema.TABLES 
    WHERE 
        TABLE_NAME = 'inventory_category';
FIND;
$result = $database->query($query);
if(count($result) == 0){
    $api->returnError("Inventory category migration already done");
}



$query = <<<STR
    SELECT 
           *
    FROM inventory_category
    ORDER BY 'ParentId' ASC
STR;
$result = $database->query($query);
\Error\checkErrorAndExit($result);


$dropConstraint = <<<DROPKEY
ALTER TABLE `inventory`
	DROP INDEX `FK_equipment_equipmentCategory`,
	DROP FOREIGN KEY `FK_inventory_inventoryCategories`;
DROPKEY;
$database->execute($dropConstraint);

$insertRootData = [];
$insertRootData['Name'] = 'Part';
$insertRootData['CreationUserId'] = 1;
$insertRootData['CreationDate'] = '2026-11-28 14:15:37';
$partRootId = $database->insert('manufacturerPart_class', $insertRootData, true);

$updateData = [];
$updateData['ParentId'] = $partRootId;
$database->update('manufacturerPart_class', $updateData, "ParentId IS NULL AND Id != $partRootId");

$insertRootData = [];
$insertRootData['Name'] = 'Inventory';
$insertRootData['CreationUserId'] = 1;
$insertRootData['CreationDate'] = '2026-11-28 14:15:37';
$inventoryRootId = $database->insert('manufacturerPart_class', $insertRootData, true);


$data = [];
foreach ($result as &$r)
{
    $id = $r->Id;
    $data[$id] = $r;
}

foreach ($data as &$r)
{
    if($r->ParentId == 0){
        $newParentId = $inventoryRootId;
    }else{
        $newParentId = $data[$r->ParentId]->NewId;
    }

    $insertData = [];
    $insertData['ParentId'] = $newParentId;
    $insertData['Name'] = $r->Name;
    $insertData['CreationUserId'] = $r->CreationUserId;
    $insertData['CreationDate'] = $r->CreationDate;

    $r->NewId = $database->insert('manufacturerPart_class', $insertData, true);

    $oldId = $r->Id;
    $updateData = [];
    $updateData['InventoryCategoryId'] = $r->NewId;
    $database->update('inventory', $updateData, "InventoryCategoryId = $oldId");
}

$addConstraint = <<<ADDKEY
ALTER TABLE `inventory`
	ADD INDEX `InventoryCategoryId` (`InventoryCategoryId`),
	ADD CONSTRAINT `FK_inventory_manufacturerPart_class` FOREIGN KEY (`InventoryCategoryId`) REFERENCES `manufacturerPart_class` (`Id`) ON UPDATE NO ACTION ON DELETE NO ACTION;

DROP TABLE inventory_category;
ADDKEY;
$database->execute($addConstraint);


$api->returnData($data);


