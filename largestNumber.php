<?php
$numbers = [12, 45, 67, 23, 89, 34];
$largest=$numbers[0];
for($i=0;$i<count($numbers);$i++){
    if($numbers[$i]>$largest){
        $largest=$numbers[$i];
    }
}
echo "Largest :".$largest;
?>