<?php

// 1. FUNCIÓN PARA GENERAR LA SERIE FIBONACCI

/**
 * Genera los primeros n términos de la serie Fibonacci
 * @param int $n - Número de términos a generar
 * @return array - Array con los términos de la serie Fibonacci
 */
function generarFibonacci($n) {
   
    if ($n <= 0) {
        return [];
    }
    
    
    if ($n == 1) {
        return [0];
    }
   
    $fibonacci = [0, 1];
    
    
    for ($i = 2; $i < $n; $i++) {
        
        $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }
    
    return $fibonacci;
}

// 2. FUNCIÓN PARA DETERMINAR SI UN NÚMERO ES PRIMO

/**
 * Determina si un número dado es primo
 * @param int $numero - Número a evaluar
 * @return bool - True si es primo, False si no lo es
 */
function esPrimo($numero) {
   
    if ($numero <= 1) {
        return false;
    }
    

    if ($numero == 2) {
        return true;
    }
    

    if ($numero % 2 == 0) {
        return false;
    }
    
    
    for ($i = 3; $i <= sqrt($numero); $i += 2) {
        if ($numero % $i == 0) {
            return false; 
        }
    }
    
    return true; 
}

// 3. FUNCIÓN PARA DETERMINAR SI UNA CADENA ES PALÍNDROMO

/**
 * Determina si una cadena es un palíndromo
 * @param string $cadena - Cadena a evaluar
 * @return bool - True si es palíndromo, False si no lo es
 */
function esPalindromo($cadena) {
    
    $cadenaLimpia = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $cadena));
    
    
    $longitud = strlen($cadenaLimpia);
    
    
    for ($i = 0; $i < $longitud / 2; $i++) {
        if ($cadenaLimpia[$i] != $cadenaLimpia[$longitud - $i - 1]) {
            return false; 
        }
    }
    
    return true; 
}


// INTERFAZ DE PRUEBAS INTERACTIVA


function mostrarMenu() {
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "         EJERCICIOS DE LÓGICA EN PHP\n";
    echo str_repeat("=", 50) . "\n";
    echo "1. Generar serie Fibonacci\n";
    echo "2. Verificar número primo\n";
    echo "3. Verificar palíndromo\n";
    echo "4. Ejecutar todas las pruebas\n";
    echo "5. Salir\n";
    echo str_repeat("=", 50) . "\n";
    echo "Selecciona una opción (1-5): ";
}

function probarFibonacci() {
    echo "\n--- SERIE FIBONACCI ---\n";
    echo "Ingresa el número de términos a generar: ";
    $terminos = intval(trim(fgets(STDIN)));
    
    if ($terminos <= 0) {
        echo "Error: Debes ingresar un número positivo.\n";
        return;
    }
    
    $resultado = generarFibonacci($terminos);
    echo "Los primeros $terminos términos de Fibonacci son:\n";
    echo implode(', ', $resultado) . "\n";
}

function probarPrimos() {
    echo "\n--- NÚMEROS PRIMOS ---\n";
    echo "Ingresa un número para verificar si es primo: ";
    $numero = intval(trim(fgets(STDIN)));
    
    $resultado = esPrimo($numero);
    echo "¿El número $numero es primo? " . ($resultado ? "SÍ" : "NO") . "\n";
}

function probarPalindromos() {
    echo "\n--- PALÍNDROMOS ---\n";
    echo "Ingresa una palabra o frase: ";
    $texto = trim(fgets(STDIN));
    
    $resultado = esPalindromo($texto);
    echo "¿'$texto' es palíndromo? " . ($resultado ? "SÍ" : "NO") . "\n";
}

function ejecutarTodasLasPruebas() {
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "           PRUEBAS AUTOMÁTICAS\n";
    echo str_repeat("=", 50) . "\n";
    
    echo "\n1. PRUEBAS FIBONACCI:\n";
    $pruebasFibonacci = [5, 8, 1, 10];
    foreach ($pruebasFibonacci as $n) {
        $resultado = generarFibonacci($n);
        echo "   Fibonacci($n): [" . implode(', ', $resultado) . "]\n";
    }
    
    echo "\n2. PRUEBAS NÚMEROS PRIMOS:\n";
    $pruebasPrimos = [2, 3, 7, 10, 13, 17, 20, 29, 1];
    foreach ($pruebasPrimos as $num) {
        $resultado = esPrimo($num) ? "SÍ" : "NO";
        echo "   ¿$num es primo? $resultado\n";
    }
    
    echo "\n3. PRUEBAS PALÍNDROMOS:\n";
    $pruebasPalindromos = [
        "ana",
        "reconocer", 
        "php",
        "A man a plan a canal Panama",
        "12321",
        "hola"
    ];
    foreach ($pruebasPalindromos as $texto) {
        $resultado = esPalindromo($texto) ? "SÍ" : "NO";
        echo "   ¿'$texto' es palíndromo? $resultado\n";
    }
}

// PROGRAMA PRINCIPAL


echo "Bienvenido a los Ejercicios de Lógica en PHP\n";

do {
    mostrarMenu();
    $opcion = trim(fgets(STDIN));
    
    switch ($opcion) {
        case '1':
            probarFibonacci();
            break;
        case '2':
            probarPrimos();
            break;
        case '3':
            probarPalindromos();
            break;
        case '4':
            ejecutarTodasLasPruebas();
            break;
        case '5':
            echo "\n¡Gracias por usar el programa! ¡Hasta luego!\n";
            exit(0);
        default:
            echo "\nOpción no válida. Por favor, selecciona 1-5.\n";
    }
    
    echo "\nPresiona Enter para continuar...";
    fgets(STDIN);
    
} while (true);

?>