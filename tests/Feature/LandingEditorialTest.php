<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingEditorialTest extends TestCase
{
    public function test_landing_page_shows_hero_visual_and_keeps_its_actions(): void
    {
        $response = $this->get('/')->assertOk();

        if (file_exists(public_path('images/GWK Bali.jpg'))) {
            $response->assertSee('has-image')->assertSee('Foto pilihan yang memperkenalkan kekayaan budaya Indonesia');
        } else {
            $response->assertSee('Ruang untuk cerita visual Nusantara')
                ->assertSee('public/images/landing-hero.jpg');
        }

        $response->assertSee('Jelajahi Budaya')
            ->assertSee('Tanya LokaAI');
    }
}
