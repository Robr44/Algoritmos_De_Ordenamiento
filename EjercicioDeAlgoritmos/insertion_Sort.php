<?php
/**
 * Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort.
 *  Muestra la lista antes y después de aplicar el algoritmo.
 */
function insertionSort(array $names): array {  // Declara función que recibe arreglo de nombres y devuelve arreglo
    $n = count($names);      // Obtiene la cantidad de elementos
    for ($i = 1; $i < $n; $i++) {       // Recorre desde el segundo elemento hasta el final
        $actual = $names[$i];       // Toma el elemento actual que vamos a insertar
        $j = $i - 1;        // Posición previa para comparar y desplazar

        // Mover elementos mayores alfabeticamente a una posición a la derecha
        while (       
            $j >= 0 &&  
            mb_strtolower($names[$j], 'UTF-8')  // Normaliza a minúsculas el nombre en posición $j
                > mb_strtolower($actual, 'UTF-8')  // Compara contra el elemento a insertar
        ) {
            $names[$j + 1] = $names[$j];   // Desplaza el elemento mayor una posición a la derecha
            $j--;        // Avanza hacia la izquierda
        }

        $names[$j + 1] = $actual;   // Coloca el elemento actual en la posición ordenada
    }
    return $names;  // Devuelve el arreglo ordenado ascendentemente
}

function imprimirNombres(array $arr): void {  // Función para imprimir con comillas
    echo "[" . implode(", ", array_map(fn($s) => "\"$s\"", $arr)) . "]\n";
}


$nombres = ["Sofía", "andrés", "María", "angel", "Beatriz", "beatriz"]; // Arreglo 
echo "Insertion Sort: \nAntes: "; 
imprimirNombres($nombres);  // Imprime el arreglo original
$ordenados = insertionSort($nombres);  // Ordena con Insertion Sort 
echo "Después: ";  
imprimirNombres($ordenados); // Imprime el resultado ordenado
