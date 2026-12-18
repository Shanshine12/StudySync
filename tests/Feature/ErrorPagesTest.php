<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_unknown_page_shows_custom_404(): void
    {
        $this->get('/halaman-ngawur')
            ->assertNotFound()
            ->assertSee('Halamannya nggak ketemu.');
    }
}