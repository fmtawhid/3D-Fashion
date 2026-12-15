<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageControllerTest extends TestCase
{
    public function test_homepage_renders_blade_header_and_footer(): void
    {
        $this->get('http://localhost/')
            ->assertOk()
            ->assertSee('<header class="site-header">', false)
            ->assertSee('<footer class="site-footer">', false)
            ->assertDontSee('data-site-header', false)
            ->assertDontSee('data-site-footer', false)
            ->assertDontSee('assets/js/layout.js', false);
    }
}
