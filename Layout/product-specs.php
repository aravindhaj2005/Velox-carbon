<?php
/**
 * Centralized product specification data source for Velox Carbon.
 * Used by powdered.php, granular.php, pellet.php, products.php, index.php, and cleanair.php
 * so individual tables, individual charts, and the common comparison stay synchronized.
 */
$productParticleSizes = [
    'pac' => '2 mm',
    'gac' => '1 mm, 2 mm, 4 mm',
    'eac' => '3 mm',
];

$productSpecs = [
    'pac' => [
        'particle_size' => $productParticleSizes['pac'],
        'iodine' => '900 – 1150',
        'iodine_unit' => '900 – 1150 mg/g',
        'methylene_blue' => '180 – 260 mg/g',
        'apparent_density' => '0.38 – 0.48',
        'apparent_density_unit' => '0.38 – 0.48 g/cc',
        'ash_total' => '≤ 5.0%',
        'ash_soluble' => '≤ 2.5%',
        'moisture' => '≤ 5.0%',
        'phase' => 'Liquid Batch Dosing',
    ],
    'gac' => [
        'particle_size' => $productParticleSizes['gac'],
        'iodine' => '950 – 1150',
        'iodine_unit' => '950 – 1150 mg/g',
        'hardness' => '≥ 95%',
        'apparent_density' => '0.45 – 0.54',
        'apparent_density_unit' => '0.45 – 0.54 g/cc',
        'ash_total' => '≤ 4.0%',
        'moisture' => '≤ 5.0%',
        'phase' => 'Liquid & Vapor Columns',
    ],
    'eac' => [
        'particle_size' => $productParticleSizes['eac'],
        'iodine' => '900 – 1100',
        'iodine_unit' => '900 – 1100 mg/g',
        'ctc' => '55% – 70%',
        'hardness' => '≥ 95%',
        'apparent_density' => '0.46 – 0.55',
        'apparent_density_unit' => '0.46 – 0.55 g/cc',
        'ash_total' => '≤ 5.0%',
        'moisture' => '≤ 5.0%',
        'phase' => 'Gas, Air & Biogas',
    ],
];
