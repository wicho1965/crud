<?php

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $telefono, string $mensaje = ''): ?string
    {
        if (! $telefono) {
            return null;
        }

        // Deja solo dígitos
        $numeros = preg_replace('/\D+/', '', $telefono);

        if ($numeros === '') {
            return null;
        }

        // Si es un celular chileno de 9 dígitos (ej: 912345678), antepone 56
        if (strlen($numeros) === 9 && str_starts_with($numeros, '9')) {
            $numeros = '56' . $numeros;
        }

        $url = 'https://wa.me/' . $numeros;

        if ($mensaje !== '') {
            $url .= '?text=' . urlencode($mensaje);
        }

        return $url;
    }
}
