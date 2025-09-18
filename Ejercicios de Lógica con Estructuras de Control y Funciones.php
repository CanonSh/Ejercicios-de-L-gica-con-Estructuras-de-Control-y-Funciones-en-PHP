<?php
/*
1.Problema de la serie Fibonacci:
Escribe una función llamada generar Fibonacci que reciba un número n como parámetro y genere los primeros n términos de la serie Fibonacci. La serie comienza con 0 y 1, y cada término subsiguiente es la suma de los dos anteriores.
*/

function generarFibonacci(int $numero){
    if ($numero <= 0) return [];

    // Inicializar primeros dos valores
    $serieFibonacci = [0];
    if ($numero > 1) {
        $serieFibonacci[] = 1;
    }
    //Empieza la secuencia de Fibonacci
    for ($i = 2; $i < $numero; $i++) {
        $serieFibonacci[$i] = $serieFibonacci[$i-1] + $serieFibonacci[$i-2];
    }
    return $serieFibonacci;
}
print_r(generarFibonacci(5));

/*2.Problema de números Primos:
Crea una función llamada esPrimo que determine si un número dado es primo o no. Un número primo es aquel que solo es divisible por 1 y por sí mismo.
*/

function esPrimo(int $numero){

    if ($numero<=1) return false;//1 no es primo y los negativos tampoco
    if ($numero===2) return true;//2 es el unico numero par que es primo
    if($numero%2==0) return false;//si es par y mayor que 2 no es primo

    //Evalua si es divisible por algun numero impar desde el 3 hasta el numero ingresado
    for($i=3; $i<$numero; $i+=2){
        if($numero % $i ===0) return false;
    }
    return true;// si no encontro ningun divisor, es primo

}
echo esPrimo(5) ? "Es primo\n" : "No es primo\n";

/*
3.Problema de Palíndromos:
Implementa una función llamada esPalindromo que determine si una cadena de texto dada es un palíndromo. Un palíndromo es una palabra, frase o secuencia que se lee igual en ambas direcciones.
*/

function esPalindromo(string $texto){

    $texto= str_replace(' ', '', strtoupper($texto)); // Elimina espacion y Convertie a mayusculas para evitar problemas con minusculas
    $arrayTexto= str_split($texto); // Convertir la cadena en un array de caracteres

    $arrayInvertido= array_reverse($arrayTexto); // Invertir el array
    return $arrayTexto === $arrayInvertido; // Comparar ambos arrays

}
echo esPalindromo("Ana") ? "Es palindromo\n" : "No es palindromo\n";

function esPalindromoFor(string $texto){
    $texto = str_replace(' ', '', strtoupper($texto)); // Elimina espacios y Convertie a mayusculas para evitar problemas con minusculas
    for ($i = 0; $i < strlen($texto) / 2; $i++) { //Evalua solo la mitad de la cadena
        if ($texto[$i] !== $texto[ strlen($texto) - 1 - $i]) { //evalua el caracter de la posicion del indice con su el opuesto, si alguno no coincide no es palindromo y retorna false
            return false;
        }
    }
    return true;
}

echo esPalindromo("Ana") ? "Es palindromo\n" : "No es palindromo\n";

//hice 2 porque se me olvido que era de estructuras de control y funciones
?>