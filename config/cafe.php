<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cafe experience
    |--------------------------------------------------------------------------
    |
    | Guest-facing settings shared by every cafe. Per-cafe values (name,
    | currency, opening hours, default locale) live in the cafes table.
    | Provider connection values stay in config/services.php under
    | "local_llm"; AI budgets are in config/assistant.php.
    |
    */

    'locales' => ['id', 'en', 'ja'],

    'default_locale' => 'id',
];
