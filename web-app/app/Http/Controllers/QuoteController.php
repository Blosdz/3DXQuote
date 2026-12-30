<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s-]{6,30}$/'],
            'message' => ['nullable', 'string', 'max:1000'],
        ] + array_map(fn ($options) => ['required', Rule::in(array_keys($options))], config('pricing')));

        $quote = Quote::create($data + Quote::price($data));

        return response()->json([
            'number' => 'X3D-'.str_pad($quote->id, 5, '0', STR_PAD_LEFT),
            'total' => (float) $quote->total,
        ], 201);
    }
}
