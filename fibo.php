<?php

//Alex Bascones

function fibonacci($numero)
{



    $arr = [0, 1];

    if (!is_int($numero)) {                 //Si el numero es con comas, dara error
        echo "El numero no es valido";
        return [];
    }

    if ($numero < 0 || $numero == 0) {      //Si el número es negativo o 0, dara error
        echo "El numero no es valido";
        return [];
    }
    if ($numero == 1) {                     //En caso de que sea 1, solo devolvera el primer numero (0)
        return [0];
    }

    for ($i = 2; $i < $numero; $i++) {              //Se empieza el bucle en 2 porque los dos primero numeros (0 y 1) ya estan definidos
        $arr[$i] = $arr[($i - 1)] + $arr[($i - 2)];  //En cada vuelta se calcula el siguiente numero, sumando los dos anteriores
    }

    return $arr;                            //Devuelve el array

}

$parametro = fibonacci(0);
?>