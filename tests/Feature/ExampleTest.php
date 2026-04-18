<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_landing_page_renders_expected_sections(): void
    {
        $response = $this->get('/');

        $response
            ->assertStatus(200)
            ->assertSee('Luminea Skin')
            ->assertSee('Kulit Cerah &amp; Sehat dalam 7 Hari ✨', false)
            ->assertSee('Katalog')
            ->assertSee('Testimoni')
            ->assertSee('Konsultasi')
            ->assertSee('Diskon 30% + Free Ongkir Hari Ini');
    }
}
