<?php

namespace Tests\Feature;

use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AuthenticationLayoutTest extends TestCase
{
    public function test_authentication_pages_have_the_overlay_hero_and_hide_the_site_footer(): void
    {
        foreach (['/login', '/register', '/lupa-password', '/reset-password/sample-token'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertDontSee('class="site-footer"', false)
                ->assertSee('auth-header')
                ->assertSee('auth-editorial-art')
                ->assertDontSee('brand-mark')
                ->assertDontSee('←');
        }
    }

    public function test_public_pages_keep_the_site_footer(): void
    {
        $this->get('/')->assertOk()->assertSee('class="site-footer"', false)->assertDontSee('brand-mark');
        $this->get('/tentang')->assertOk()->assertSee('class="site-footer"', false);
    }

    public function test_contribution_form_has_no_rendered_preview_before_file_selection(): void
    {
        $this->app['view']->share('errors', new ViewErrorBag());
        $response = $this->withoutMiddleware()->get('/dashboard/kontribusi')->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('<div data-image-preview-host></div>', $html);
        $this->assertStringContainsString('<template data-image-preview-template>', $html);
        $this->assertStringNotContainsString('<img src="" alt="Pratinjau foto yang dipilih"', $html);
    }

}
