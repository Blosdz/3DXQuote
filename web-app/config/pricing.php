<?php

// Precios base (USD) y multiplicadores. Deben coincidir con los <option data-key> de la landing; QuoteTest lo verifica.
return [
    'product' => ['catalog' => 0.48, 'rigid-box' => 0.62, 'trifold' => 0.22, 'folder' => 0.38],
    'material' => ['couche-300' => 1.15, 'kraft-350' => 1.25, 'bristol-280' => 1.35, 'bond-120' => 1.00],
    'size' => ['a4' => 1.00, 'a5' => 0.80, 'letter' => 1.05, 'die-cut' => 1.30],
    'finish' => ['matte-uv' => 1.12, 'soft-touch' => 1.06, 'metallic' => 1.22, 'aqueous' => 1.00],
    'province' => ['capital' => 45, 'cordoba' => 85, 'santa-fe' => 95, 'mendoza' => 120, 'patagonia' => 145],
    // cantidad => multiplicador por volumen
    'qty' => [500 => 1.0, 1000 => 0.96, 2500 => 0.92, 5000 => 0.85, 10000 => 0.78],
];
