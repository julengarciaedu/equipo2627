<?php
declare(strict_types=1);

/** Agrupa la carta por categoría conservando el código como clave. */
function agruparPorCategoria(array $carta): array
{
    $grupos = [];
    foreach ($carta as $codigo => $producto) {
        $grupos[$producto['categoria']][$codigo] = $producto;
    }
    return $grupos;
}

//Escribe una función que agrupe los productos por categoría
//$grupos[“bebida caliente”][“C01”]=[“Café solo”, 1.20, …];
//$grupos[“bebida caliente”][“C02”]=…
/*
    string(3) "C01"
    array(4) { [0]=> string(9) "Cafe solo" [1]=> string(17) "Bebidas calientes" [2]=> float(1.2) [3]=> int(40) }
    string(3) "C02"
    array(4) { [0]=> string(14) "Cafe con leche" [1]=> string(17) "Bebidas calientes" [2]=> float(1.5) [3]=> int(40) }
    string(3) "F01"
    array(4) { [0]=> string(23) "Zumo de naranja natural" [1]=> string(14) "Bebidas frías" [2]=> float(2.8) [3]=> int(12) }
*/
/**
 * Versión alternativa resuelta en clase, no va solo el producto, sino el resto de los datos.
 */
function agruparPorCategoria_alt(array $carta): array{
    $grupo=[];
    foreach ($carta as $codigo => $valor){
        //$grupos[“bebida caliente”][“C01”]=[“Café solo”, 1.20, …];
        $grupo[$valor[1]][$codigo]=[$valor[0],$valor[2],$valor[3]];
    }

    return $grupo;
}

function estadoStock(int $stock): string
{
    return match (true) {
        $stock === 0 => 'Agotado',
        $stock < 5   => 'Últimas unidades',
        default      => 'Disponible',
    };
}

function claseStock(int $stock): string
{
    return match (estadoStock($stock)) {
        'Agotado'          => 'agotado',
        'Últimas unidades' => 'pocas',
        default            => 'disponible',
    };
}

/** Hora feliz: lunes a viernes de 16:00 a 17:59, -20 % en bebidas frías. */
// La ?int del parámetro indica tipo anulable (nullable type): acepta un int o null. 
// Es equivalente a escribir int|null, una sintaxis que existe desde PHP 8.0.
function esHoraFeliz(?int $momento = null): bool
{
    $momento ??= time();                       // fecha almacenada (timestamp, así que int)

    $diaSemana = (int) date('N', $momento);    // 1 = lunes … 7 = domingo
    $hora      = (int) date('G', $momento);    // 0 … 23, sin cero inicial

    return $diaSemana <= 5 && $hora >= 16 && $hora < 18;
}

function precioVigente(array $producto, ?int $momento = null): float
{
    if ($producto['categoria'] === 'Bebidas frías' && esHoraFeliz($momento)) {
        return round($producto['precio'] * 0.80, 2);
    }
    return $producto['precio'];
}

/** @param array<int, array{precio: float, cantidad: int}> $lineas */
function calcularTotal(array $lineas, float $iva = 0.10): float
{
    $base = 0.0;
    foreach ($lineas as $linea) {
        $base += $linea['precio'] * $linea['cantidad'];
    }
    return round($base * (1 + $iva), 2);
}

function formatearPrecio(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

function cafesConPresupuesto(float $presupuesto, float $precio): int
{
    if ($precio <= 0) {
        exit('El precio debe ser positivo');
    }
    $unidades = 0;
    $gastado = 0.0;
    while (round($gastado + $precio, 2) <= $presupuesto) {
        $gastado += $precio;
        $unidades++;
    }
    return $unidades;
}

/**
 * Función que exporta los datos de la carta a un fichero en formato txt
 * 
 */
function exportarCarta(array $carta):void{
    //$textoarchivo = "codigo,";
    $textoarchivo = "";
    $primeralinea = 'codigo,'.implode(',',array_keys($carta[0]));
    foreach($carta as $codigo => $producto) {
        /* foreach ($producto as $contenido){
            $textoarchivo .= $contenido.",";
            //$textoarchivo = $textoarchivo.$contenido.",";
        }
        $textoarchivo .= PHP_EOL; */
        $textoarchivo .= $codigo.','.implode(',',$producto).PHP_EOL;
    }
    file_put_contents("CartaExportada.txt", $primeralinea.PHP_EOL.$textoarchivo);
}

