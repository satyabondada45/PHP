<?php
	$employees = [
    ["id"=>101, "name"=>"Satya", "salary"=>50000],
    ["id"=>102, "name"=>"Rahul", "salary"=>45000],
    ["id"=>103, "name"=>"Kiran", "salary"=>60000]
];
for($i=0;$i<count($employees);$i++){
	echo "ID :".$employees[$i]["id"]."<br>";
	echo "Name :".$employees[$i]["name"]."<br>";
	echo "Salary :".$employees[$i]["salary"]."<br> <br>";
}
?>