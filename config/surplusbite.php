<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SurplusBite Platform Configuration
    |--------------------------------------------------------------------------
    */

    'impact' => [
        // Kilograms of CO2 equivalent emissions saved per 1 kg of rescued food
        'co2_factor_per_kg' => env('IMPACT_CO2_FACTOR', 2.5),

        // Default estimated meals per kilogram if servings not explicitly provided
        'default_meals_per_kg' => env('IMPACT_MEALS_PER_KG', 2.2),
    ],

    'verification' => [
        // Roles requiring admin document verification before listing or claiming
        'required_roles' => ['donor', 'ngo'],
    ],

    'location' => [
        // Default radius in kilometers for map and search discovery
        'default_radius_km' => 15,
        'max_radius_km' => 50,
    ],
];
