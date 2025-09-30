<?php 
///////////////BOOTCAMP DIA 4 /////////////////////

 //programa un sistema que diga si un soldado aprovo la cantidad de puntos necesrios
 //para seguir en el campo de batalla!!!!

 //inicializacion de variables 
 $puntos= 78;
$nombreSoldado= "codallos gil laura sofia" ;

//uso la condision if para crear el sistema que decidira 
 if ($puntos > 70) {
    echo "EXLENTE!!" . $nombreSoldado . "conseguiste los puntos necesarios para cruzar a la siguiente mision!!" . "<br>";
} else { echo "NO LO LOGRASTE!! no acompletaste las puntos necesarios para seguir en el campo de batalla!!" . $nombreSoldado . "<br>";

 }

?> 