<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RutVerifier implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // quitar puntos y guión
        $rut = strtoupper(preg_replace('/[^0-9K]/', '', $value));

        // Debe tener al menos 9 caracteres (número + DV)
        if (strlen($rut) < 8) {
            $fail('El :attribute no es válido.');
            return;
        }

        $number = substr($rut, 0, -1);
        $dv_input = strtoupper(substr($value, -1));

        if (!ctype_digit($number)) {
            $fail('El :attribute no es válido.');
            return;
        }

        $reversed_number = array_reverse(str_split($number));

        // Multiplier inicia en 2 y termina en 7
        $suma = 0;
        $multiplier = 2;

        foreach ($reversed_number as $value) {
            $suma = $suma + ($value * $multiplier);
            $multiplier = $multiplier === 7 ? 2 : $multiplier + 1;
        }
        
        $dv = 11 - ($suma % 11);
        
        if ($dv === 10) $dv = 'K';

        // error_log($dv_input);
        // error_log($dv);
            
        if ($dv_input !== strval($dv)) {
            $fail('El :attribute no es válido.');
        }
    }
}
