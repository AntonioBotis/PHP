<?php

//B
for($i = 0; $i <= 20; $i++) {

    if($i % 2 == 0) {
        echo "$i este par<br>";
    } else {
        echo "$i este impar<br>";
    }
}

//C
$suma=0;
for($j = 1; $j <= 100; $j++) {
    $suma += $j;
}
echo "Suma numerelor de la 1 la 100 este $suma<br>";

//D

$studenti=[
    ["nume" => "Popescu",  "note" => [5, 7, 9]],
    ["nume" => "Marinescu",  "note" => [6, 8, 10]],
    ["nume" => "Ionescu",  "note" => [7, 8, 9]],
    ["nume" => "Gigel",  "note" => [9, 10, 10]],


];
foreach($studenti as $student) {
    $suma_note = array_sum($student["note"]);
    $numar_note = count($student["note"]);

    $medie = $suma_note / $numar_note;
    if($medie >= 5)
        echo "admis cu media" .$medie ;
    else "respins";

}