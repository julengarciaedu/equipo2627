<?php
declare(strict_types=1);

/**
 * Carta indexada por código. El array de PHP es una tabla hash: isset($carta['C02'])
 * cuesta O(1), mientras que con un array indexado habría que recorrerlo (O(n)) en cada búsqueda.
 */

function devolverCarta():array {
    return  [
        'C01' => ['nombre' => 'Café solo',               'categoria' => 'Bebidas calientes', 'precio' => 1.20, 'stock' => 40],
        'C02' => ['nombre' => 'Café con leche',          'categoria' => 'Bebidas calientes', 'precio' => 1.50, 'stock' => 35],
        'C03' => ['nombre' => 'Chocolate caliente',      'categoria' => 'Bebidas calientes', 'precio' => 2.20, 'stock' => 3],
        'F01' => ['nombre' => 'Zumo de naranja natural', 'categoria' => 'Bebidas frías',     'precio' => 2.80, 'stock' => 12],
        'F02' => ['nombre' => 'Limonada casera',         'categoria' => 'Bebidas frías',     'precio' => 2.50, 'stock' => 0],
        'B01' => ['nombre' => 'Croissant',               'categoria' => 'Bollería',          'precio' => 1.40, 'stock' => 20],
        'B02' => ['nombre' => 'Napolitana de chocolate', 'categoria' => 'Bollería',          'precio' => 1.60, 'stock' => 4],
        'B03' => ['nombre' => 'Bizcocho de yogur',       'categoria' => 'Bollería',          'precio' => 2.00, 'stock' => 8],
    ];
}

