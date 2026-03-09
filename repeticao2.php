<?php
/*
taboada com o while com todos opreadores logicos(+,-,*,/)
*/
echo "<br> taboada <br>";
$numero = 5;
$contador = 1;

echo "echo Tabuada do $numero:<br>";

while($contador<= 10){
    $resultado = $numero + $contador;
    
    echo " $numero + $contador = $resultado: <br>";
    $contador++;
}


?>