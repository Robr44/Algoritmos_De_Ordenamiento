<?php
/**
 * Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort.
 *  La lista puede contener duplicados y valores negativos. Asegúrate de manejar estos casos y muestra la lista antes 
 * y después de aplicar el algoritmo.
 */
function bubbleSort(array $nums): array {       // función que recibe un arreglo de números y devuelve un arreglo
    $n = count($nums);         // CalculaR el tamaño del arreglo
    if ($n <= 1) return $nums;

    // Recorre varias veces y el mayor lo desplaza hacia el frente
    for ($i = 0; $i < $n - 1; $i++) {  // Bucle for el cual controla el número de pasadas
        $huboIntercambio = false;   
        for ($j = 0; $j < $n - 1 - $i; $j++) {              // Bucle interno que compara pares 
            // Si el elemento actual es menor que el siguiente se intercambian de posicion
            if ($nums[$j] < $nums[$j + 1]) { // Compara elementos para orden descendente
                [$nums[$j], $nums[$j + 1]] =  // Intercambia los valores usando asignación por lista
                    [$nums[$j + 1], $nums[$j]];             
                $huboIntercambio = true;                    // Marca que hubo al menos un intercambio
            }
        }
     
        if (!$huboIntercambio) break;  // Rompe el bucle externo para evitar pasadas innecesarias
    }
    return $nums;   // Devuelve el arreglo ordenado en orden descendente
}

function imprimirArray(array $arr): void {   // Función auxiliar para imprimir arreglos
    echo "[" . implode(", ", $arr) . "]\n";           
}

$lista = [5, -3, 7, 7, 1, 9, -2, 0, 5];    // Arreglo de prueba con duplicados y negativos
echo "Bubble Sort: \nAntes: ";      
imprimirArray($lista);         // Imprime el arreglo original
$ordenada = bubbleSort($lista);  // Llama a la función para ordenar de forma descendente
echo "Después de arreglos: ";   
imprimirArray($ordenada);  // Imprime el arreglo ya ordenado
