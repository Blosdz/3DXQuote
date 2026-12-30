<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuoteTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = [
        'name' => 'Ana', 'company' => 'ACME', 'email' => 'ana@example.com', 'phone' => '+54 11 5555-0000',
        'product' => 'rigid-box', 'material' => 'kraft-350', 'size' => 'a4', 'finish' => 'matte-uv', 'qty' => 2500, 'province' => 'capital',
    ];

    public function test_guarda_la_cotizacion_con_el_precio_del_servidor(): void
    {
        $this->postJson('/cotizaciones', $this->valid + ['total' => 1])
            ->assertCreated()->assertJson(['number' => 'X3D-00001', 'total' => 2041.40]);
        $this->assertDatabaseHas('quotes', ['email' => 'ana@example.com', 'total' => 2041.40]);
    }

    public function test_rechaza_datos_invalidos(): void
    {
        $this->postJson('/cotizaciones', ['email' => 'x', 'product' => 'nope', 'phone' => 'abc'] + $this->valid)
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'product', 'phone']);
        $this->assertDatabaseCount('quotes', 0);
    }

    public function test_los_precios_de_la_landing_coinciden_con_el_servidor(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        foreach (config('pricing') as $field => $options) {
            preg_match('/<select id="q-'.$field.'".*?<\/select>/s', $html, $select);
            preg_match_all('/<option value="([\d.]+)"(?: data-key="([^"]+)")?/', $select[0], $m);
            $field === 'qty'
                ? $this->assertEquals(array_keys($options), $m[1])
                : $this->assertEquals($options, array_combine($m[2], $m[1]));
        }
    }
}
