<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_katalog_berhasil_dibuka(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Katalog Buku');
    }
}
