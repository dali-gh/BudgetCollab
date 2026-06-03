<?php

return [
    'currency' => env('BUDGET_CURRENCY', 'DT'),
    'warning_threshold' => env('BUDGET_WARNING_THRESHOLD', 80),
    'default_period' => 'mensuel',
    'default_categories' => [
        'Alimentation',
        'Transport',
        'Logement',
        'Santé',
        'Loisirs',
        'Études',
        'Services',
        'Revenu',
    ],
];
