<?php

header("Content-Type: application/json");

$meals = [

    ["name"=>"Burger","price"=>5],
    ["name"=>"Pizza","price"=>8],
    ["name"=>"Pasta","price"=>7],
    ["name"=>"Shawarma","price"=>6]

];

echo json_encode($meals);

?>