<?php
$marks=82;
if($marks>=90 && $marks<=100){
    echo"GRADE A";
}
elseif($marks>=75 && $marks<=89){
    echo"GRADE B";
}
elseif($marks>=60 && $marks<=74){
    echo"GRADE C";
}
elseif($marks>=35 && $marks<=59){
    echo"GRADE D";
}
else{
    echo"Fail";
}
?>
