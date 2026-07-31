<?php

if (! function_exists('precio')) {
    /**
     * Formatea un monto con la moneda de la tienda: "$1,435.70 MXN".
     *
     * Se usa un formato explícito en lugar de Number::currency() porque ese
     * helper exige la extensión ext-intl, que no está habilitada en XAMPP.
     */
    function precio(float|int|string|null $monto, bool $conSufijo = true): string
    {
        $formateado = config('tienda.simbolo', '$').number_format((float) $monto, 2);

        return $conSufijo
            ? $formateado.' '.config('tienda.moneda', 'MXN')
            : $formateado;
    }
}
