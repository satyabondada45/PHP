<?php

$employees = [
    ["id"=>101, "name"=>"Satya", "salary"=>50000],
    ["id"=>102, "name"=>"Rahul", "salary"=>45000],
    ["id"=>103, "name"=>"Kiran", "salary"=>60000]
];
foreach($employees as $employee){
    echo "ID :".$employee["id"]."<br>";
    echo "Name :". $employee["name"]."<br>";
    echo "Salary :". $employee["salary"]."<br> <br>";
}


?>