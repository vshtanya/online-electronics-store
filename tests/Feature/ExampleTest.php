<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutVite();

        $this->get('/')->assertStatus(200);
    }

    public function test_static_blade_pages_are_available(): void
    {
        $this->get('/pages/about')->assertStatus(200);
        $this->get('/pages/contacts')->assertStatus(200);
    }
}