<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_currency_can_be_changed(): void
    {
        $response = $this->get('/currency/USD');

        $response->assertRedirect();
        $response->assertSessionHas('currency', 'USD');
    }

    public function test_catalog_page_returns_a_successful_response(): void
    {
        $response = $this->get('/katalog');

        $response->assertStatus(200);
    }
}
