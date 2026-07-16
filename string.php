<?php

$name="  Satya   ";
echo "String:".$name."<br>";
echo "String Length :".strlen($name)."<br>";
echo "Upper Case :".strtoupper($name)."<br>";
echo "lower Case :".strtolower($name)."<br>";
echo "Without Spaces :".trim($name)."<br>";
echo  "Replaced Name :".str_replace("Satya","Ramana",$name)."<br>";
?>