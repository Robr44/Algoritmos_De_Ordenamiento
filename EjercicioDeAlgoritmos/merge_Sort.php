<?php
/**
 * Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort. 
 * Muestra la lista antes y después de aplicar el algoritmo.
 */

function mergeSort(array $words): array {      // Declarar la función principal que recibe arreglo de palabras y devuelve arreglo
    $n = count($words);         // Cuenta cuántos elementos hay
    if ($n <= 1) return $words; 

    $mid = intdiv($n, 2);    // Calcula el punto medio 
    $left  = array_slice($words, 0, $mid); // Toma la mitad izquierda 
    $right = array_slice($words, $mid);   // Toma la mitad derecha 

    $left  = mergeSort($left);      // Ordena recursivamente la mitad izquierda
    $right = mergeSort($right);   // Ordena recursivamente la mitad derecha

    return merge($left, $right);  // Fusiona ambas mitades ya ordenadas
}

function cmpAlpha(string $a, string $b): int {  // Función de comparación alfabética
    $na = mb_strtolower($a, 'UTF-8');    // Normaliza a minúsculas
    $nb = mb_strtolower($b, 'UTF-8');    // Normaliza a minúsculas (soporta UTF-8)
    return $na <=> $nb;  
}

function merge(array $left, array $right): array {         // Fusiona dos arreglos ya ordenados
    $res = [];    // Resultado donde iremos colocando en orden
    $i = $j = 0;  

    while ($i < count($left) && $j < count($right)) { // Mientras haya elementos en ambas mitades
        // Usamos <= para mantener la estabilidad
        if (cmpAlpha($left[$i], $right[$j]) <= 0) {     
            $res[] = $left[$i++];   
        } else {
            $res[] = $right[$j++];    
        }
    }

    // Añadimos los que hayan quedado de cualquiera de las dos mitades
    while ($i < count($left))  $res[] = $left[$i++];  // Resta de la izquierda
    while ($j < count($right)) $res[] = $right[$j++];  // Resta de la derecha

    return $res; // Devuelve la fusión ya ordenada
}

function imprimirArray(array $arr): void {  // imprimir con comillas cada palabra
    echo "[" . implode(", ", array_map(fn($s) => "\"$s\"", $arr)) . "]\n";
}

$palabras = ["Zapato", "anibal", "manzana", "Armando", "mango", "pera"]; // Arreglo 
echo "Merge Sort: \nAntes: "; 
imprimirArray($palabras);   // Imprime el arreglo original
$ordenadas = mergeSort($palabras);// Ordena con merge sort 
echo "Después: "; 
imprimirArray($ordenadas); // Imprime el resultado ordenado
