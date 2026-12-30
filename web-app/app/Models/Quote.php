<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $guarded = ['id'];

    /** Calcula los importes en el servidor; nunca se confía en el total del navegador. */
    public static function price(array $spec): array
    {
        $p = config('pricing');
        $unit = $p['product'][$spec['product']] * $p['material'][$spec['material']] * $p['size'][$spec['size']]
            * $p['finish'][$spec['finish']] * $p['qty'][$spec['qty']];
        $subtotal = round($unit * $spec['qty'], 2);
        $shipping = $p['province'][$spec['province']];

        return ['unit_price' => round($unit, 4), 'subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $subtotal + $shipping];
    }
}
