<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Buang tag HTML dari field teks sebelum divalidasi (pertahanan XSS lapis input).
     */
    protected function clean(Request $request, array $fields): void
    {
        $request->merge(array_map(
            fn ($value) => is_string($value) ? strip_tags($value) : $value,
            $request->only($fields)
        ));
    }
}
