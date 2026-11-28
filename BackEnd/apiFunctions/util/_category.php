<?php
//*************************************************************************************************
// FileName : _category.php
// FilePath : apiFunctions/util/
// Author   : Christian Marty
// Date		: 05.09.2026
// License  : MIT
// Website  : www.christian-marty.ch
//*************************************************************************************************
declare(strict_types=1);

namespace Category;

function getPath(int|null $classId, int|null $root = null) : string | \Error\Data
{
    if($classId === null) return "";

    global $database;

    $query = <<<STR
        SELECT 
            Id,
            ParentId,
            Name
        FROM manufacturerPart_class
    STR;
    $result = $database->query($query);
    if(\Error\checkError($result)){
        return $result;
    }

    $map = [];
    foreach ($result as $r)
    {
        $map[$r->Id] = $r;
    }

    $output = [];
    $nextId = $classId;
    $i = 0;
    while($nextId != null && $nextId != $root){
        $output[] = $map[$nextId]->Name;
        $nextId = $map[$nextId]->ParentId;
        $i++;
        if($i>100){
            return \Error\generic("Class path too deep");
        }
    }

    return implode(" → ",array_reverse($output));
}
