<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Moneda de la tienda
    |--------------------------------------------------------------------------
    |
    | Moneda en la que se capturan los precios de `products.price` y en la que
    | se registran los pedidos. Todo el catálogo, el carrito y el checkout se
    | muestran con esta moneda.
    |
    */

    'moneda' => env('STORE_CURRENCY', 'MXN'),

    'simbolo' => env('STORE_CURRENCY_SYMBOL', '$'),

];
