<?php

namespace App\Support;

use Illuminate\Support\Str;

class ReferenceGenerator
{
    public static function make(string $prefix = ''): string
    {
        $suffix = Str::upper(Str::random(6));

        return $prefix === '' ? $suffix : "{$prefix}-{$suffix}";
    }
}
